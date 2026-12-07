<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterJemaatRequest;
use App\Mail\EmailVerificationOtpMail;
use App\Models\EmailVerification;
use App\Models\Jemaat;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\User;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RegisterJemaatController extends Controller
{
    private const OTP_TTL_MINUTES = 15;
    private const RESEND_COOLDOWN_SECONDS = 60;

    /**
     * Tampilkan formulir registrasi mandiri untuk jemaat.
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $sektorList = Sektor::orderBy('nama_wilayah')->get();

        return view('auth.register', compact('sektorList'));
    }

    /**
     * Proses registrasi mandiri jemaat, simpan akun + status Menunggu Verifikasi,
     * lalu kirim kode OTP verifikasi ke email pendaftar.
     */
    public function register(RegisterJemaatRequest $request)
    {
        $validated = $request->validated();

        $roleJemaat = Role::where('nama_role', 'Jemaat')->firstOrCreate(['nama_role' => 'Jemaat']);
        $existingJemaat = Jemaat::where('nik', $validated['nik'])->firstOrFail();

        $username = $this->generateUniqueUsername(
            $validated['username'] ?? null,
            $validated['email'],
            $validated['nik']
        );

        $user = DB::transaction(function () use ($validated, $roleJemaat, $existingJemaat, $username) {
            $newUser = User::create([
                'id_role'           => $roleJemaat->id,
                'nama'              => substr($validated['nama'], 0, 50),
                'username'          => substr($username, 0, 50),
                'email'             => substr($validated['email'], 0, 50),
                'email_verified_at' => null,
                'password'          => Hash::make($validated['password']),
                'jenis_kelamin'     => $existingJemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                'no_hp'             => substr($validated['no_hp'], 0, 50),
                'alamat'            => substr($existingJemaat->alamat ?? '', 0, 50) ?: null,
            ]);

            $existingJemaat->update([
                'id_user'            => $newUser->id,
                'status_akun'        => 'Menunggu Verifikasi',
                'catatan_verifikasi' => null,
                'no_tlp'             => $existingJemaat->no_tlp ?: $validated['no_hp'],
                'email'              => $existingJemaat->email ?: $validated['email'],
            ]);

            return $newUser;
        });

        $mailSent = $this->issueAndSendOtp($user);

        Auth::login($user);

        $flashMsg = $mailSent
            ? 'Pendaftaran berhasil! Kode OTP telah dikirim ke email Anda. Silakan masukkan kode OTP untuk memverifikasi email.'
            : 'Pendaftaran berhasil, namun pengiriman email sedang terkendala. Silakan coba klik Kirim Ulang Kode OTP.';

        return redirect()->route('verification.notice')
            ->with($mailSent ? 'success' : 'error', $flashMsg);
    }

    /**
     * Tampilkan halaman verifikasi kode OTP email.
     */
    public function showVerifyEmailForm()
    {
        $user = Auth::user();

        if ($user->email_verified_at) {
            return $user->role?->nama_role === 'Jemaat'
                ? redirect()->route('jemaat.status')
                : redirect()->route('admin.dashboard');
        }

        $latestOtp = EmailVerification::where('id_user', $user->id)
            ->latest('id')
            ->first();

        $cooldownSeconds = 0;
        if ($latestOtp) {
            $elapsed = (int) now()->diffInSeconds($latestOtp->created_at, true);
            $cooldownSeconds = max(0, self::RESEND_COOLDOWN_SECONDS - $elapsed);
        }

        return view('auth.verify-email', [
            'email'           => $user->email,
            'cooldownSeconds' => $cooldownSeconds,
        ]);
    }

    /**
     * Validasi kode OTP email yang diinputkan jemaat.
     */
    public function verifyEmailOtp(Request $request)
    {
        $request->validate([
            'otp_code' => ['required', 'digits:6'],
        ], [
            'otp_code.required' => 'Kode OTP wajib diisi.',
            'otp_code.digits'   => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $user = Auth::user();

        if ($user->email_verified_at) {
            return redirect()->route('jemaat.status');
        }

        $verification = EmailVerification::where('id_user', $user->id)
            ->where('email', $user->email)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (!$verification || $verification->otp_code !== $request->input('otp_code')) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP tidak valid. Periksa kembali kode pada email Anda.',
            ]);
        }

        if ($verification->isExpired()) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP telah kedaluwarsa. Silakan klik Kirim Ulang Kode OTP.',
            ]);
        }

        DB::transaction(function () use ($verification, $user) {
            $now = now();
            $verification->update(['verified_at' => $now]);
            $user->update(['email_verified_at' => $now]);
        });

        // Kirim notifikasi ke Sekretaris setelah email terverifikasi
        $jemaat = $user->jemaat;
        $sekretarisUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Sekretaris'))->get();
        foreach ($sekretarisUsers as $sekretaris) {
            $sekretaris->notify(new AdminNotification(
                title:   'Pendaftaran Akun Jemaat Baru',
                message: "{$user->nama} (NIK: " . ($jemaat?->nik ?? '-') . ") telah memverifikasi email dan menunggu verifikasi Anda.",
                icon:    '👤',
                url:     route('admin.verifikasi-jemaat.index'),
            ));
        }

        return redirect()->route('jemaat.status')
            ->with('success', 'Email berhasil diverifikasi! Pendaftaran akun Anda kini sedang menunggu persetujuan Sekretaris Gereja.');
    }

    /**
     * Kirim ulang kode OTP verifikasi email.
     */
    public function resendEmailOtp()
    {
        $user = Auth::user();

        if ($user->email_verified_at) {
            return redirect()->route('jemaat.status');
        }

        $latestOtp = EmailVerification::where('id_user', $user->id)
            ->latest('id')
            ->first();

        if ($latestOtp) {
            $elapsed = (int) now()->diffInSeconds($latestOtp->created_at, true);
            if ($elapsed < self::RESEND_COOLDOWN_SECONDS) {
                $wait = self::RESEND_COOLDOWN_SECONDS - $elapsed;
                return back()->with('error', "Harap tunggu {$wait} detik sebelum mengirim ulang kode OTP.");
            }
        }

        $mailSent = $this->issueAndSendOtp($user);

        return back()->with(
            $mailSent ? 'success' : 'error',
            $mailSent
                ? 'Kode OTP baru telah dikirim ke alamat email Anda.'
                : 'Gagal mengirim ulang email OTP. Periksa konfigurasi email server atau coba lagi.'
        );
    }

    private function issueAndSendOtp(User $user): bool
    {
        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        EmailVerification::create([
            'id_user'    => $user->id,
            'email'      => $user->email,
            'otp_code'   => $otpCode,
            'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
        ]);

        try {
            Mail::to($user->email)->send(new EmailVerificationOtpMail(
                $user->nama,
                $otpCode,
                self::OTP_TTL_MINUTES
            ));
            return true;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email OTP verifikasi: ' . $e->getMessage(), [
                'id_user' => $user->id,
                'email'   => $user->email,
            ]);
            return false;
        }
    }

    private function generateUniqueUsername(?string $requestedUsername, string $email, string $nik): string
    {
        $baseUsername = !empty($requestedUsername)
            ? $requestedUsername
            : preg_replace('/[^a-zA-Z0-9_]/', '', strtolower(explode('@', $email)[0]));

        if (strlen($baseUsername) < 3) {
            $baseUsername = 'jemaat' . substr($nik, -4);
        }

        $username = $baseUsername;
        $counter  = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        return $username;
    }
}
