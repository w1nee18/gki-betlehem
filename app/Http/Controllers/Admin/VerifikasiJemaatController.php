<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiJemaatRequest;
use App\Models\Jemaat;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\User;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class VerifikasiJemaatController extends Controller
{
    /**
     * Daftar akun jemaat yang terdaftar & form pendaftaran akun baru oleh Sekretaris.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', '');
        $search = $request->input('search', '');

        $query = Jemaat::with(['sektor', 'user'])
            ->whereNotNull('id_user')
            ->orderBy('updated_at', 'desc');

        if ($status !== '') {
            $query->where(function ($q) use ($status) {
                $q->where('status_akun', $status)
                  ->orWhere(function ($sub) use ($status) {
                      $sub->whereNull('status_akun')
                          ->where('status_keanggotaan', $status);
                  });
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $jemaatList = $query->paginate(15)->withQueryString();

        $totalAktif = Jemaat::whereNotNull('id_user')
            ->where(function ($q) {
                $q->where('status_akun', 'Aktif')
                  ->orWhere(function ($sub) {
                      $sub->whereNull('status_akun')->where('status_keanggotaan', 'Aktif');
                  });
            })->count();

        $totalBelumPunyaAkun = Jemaat::whereNull('id_user')
            ->where('status_keanggotaan', 'Aktif')
            ->count();

        $totalNonAktif = Jemaat::whereNotNull('id_user')
            ->whereIn('status_akun', ['Non-Aktif', 'Ditolak'])
            ->count();

        $jemaatTanpaAkun = Jemaat::with('sektor')
            ->whereNull('id_user')
            ->where('status_keanggotaan', 'Aktif')
            ->orderBy('nama')
            ->get();

        $sektorList = Sektor::orderBy('nama_wilayah')->get();

        return view('admin.verifikasi-jemaat.index', compact(
            'jemaatList',
            'status',
            'search',
            'totalAktif',
            'totalBelumPunyaAkun',
            'totalNonAktif',
            'jemaatTanpaAkun',
            'sektorList'
        ));
    }

    /**
     * Daftarkan akun jemaat baru secara langsung oleh Sekretaris (tanpa OTP, password default otomatis).
     */
    public function store(Request $request)
    {
        $mode = $request->input('mode_pendaftaran', 'existing');

        $rules = [
            'mode_pendaftaran' => 'required|in:existing,new',
            'email'            => 'required|email|max:150|unique:users,email',
            'no_hp'            => 'nullable|string|max:25',
        ];

        if ($mode === 'existing') {
            $rules['jemaat_id'] = 'required|exists:jemaat,id';
        } else {
            $rules = array_merge($rules, [
                'nama'          => 'required|string|max:150',
                'nik'           => 'nullable|string|digits:16|unique:jemaat,nik',
                'jenis_kelamin' => 'required|in:L,P',
                'tanggal_lahir' => 'nullable|date',
                'id_sektor'     => 'nullable|exists:sektor,id',
                'alamat'        => 'nullable|string|max:300',
            ]);
        }

        $validated = $request->validate($rules, [
            'email.unique'       => 'Alamat email ini sudah digunakan oleh akun lain.',
            'jemaat_id.required' => 'Silakan pilih data warga jemaat terlebih dahulu.',
            'nik.unique'         => 'NIK tersebut sudah terdaftar pada data jemaat.',
            'nik.digits'         => 'NIK harus terdiri dari tepat 16 digit angka.',
        ]);

        $roleJemaat = Role::where('nama_role', 'Jemaat')->firstOrFail();
        $defaultPassword = 'Gki@' . random_int(1000, 9999);

        $jemaat = DB::transaction(function () use ($mode, $validated, $roleJemaat, $defaultPassword) {
            if ($mode === 'existing') {
                $jemaat = Jemaat::findOrFail($validated['jemaat_id']);
                if ($jemaat->id_user) {
                    abort(422, 'Warga jemaat ini sudah memiliki akun aktif.');
                }
            } else {
                $jemaat = Jemaat::create([
                    'nama'               => $validated['nama'],
                    'nik'                => $validated['nik'] ?? null,
                    'jenis_kelamin'      => $validated['jenis_kelamin'],
                    'tanggal_lahir'      => $validated['tanggal_lahir'] ?? null,
                    'id_sektor'          => $validated['id_sektor'] ?? null,
                    'alamat'             => $validated['alamat'] ?? null,
                    'no_tlp'             => $validated['no_hp'] ?? null,
                    'email'              => $validated['email'],
                    'status_keanggotaan' => 'Aktif',
                    'tanggal_bergabung'  => now()->toDateString(),
                ]);
            }

            $baseUsername = Str::slug($jemaat->nama, '.');
            $username = $baseUsername . '.' . random_int(10, 99);
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . '.' . random_int(100, 999);
            }

            $user = User::create([
                'id_role'           => $roleJemaat->id,
                'nama'              => $jemaat->nama,
                'username'          => $username,
                'email'             => $validated['email'],
                'email_verified_at' => now(),
                'no_hp'             => $validated['no_hp'] ?? $jemaat->no_tlp,
                'alamat'            => $jemaat->alamat,
                'jenis_kelamin'     => $jemaat->jenis_kelamin,
                'password'          => Hash::make($defaultPassword),
            ]);

            $jemaat->update([
                'id_user'            => $user->id,
                'email'              => $validated['email'],
                'no_tlp'             => $validated['no_hp'] ?? $jemaat->no_tlp,
                'status_akun'        => 'Aktif',
                'status_keanggotaan' => 'Aktif',
            ]);

            return $jemaat;
        });

        try {
            $loginUrl = route('login');
            $pesanEmail = "Shalom {$jemaat->nama},\n\n"
                . "Akun portal jemaat GKI Betlehem DOK II Jayapura Anda telah berhasil didaftarkan oleh Sekretariat Gereja.\n\n"
                . "Email Login : {$validated['email']}\n"
                . "Password Sementara : {$defaultPassword}\n"
                . "Tautan Login : {$loginUrl}\n\n"
                . "Demi keamanan akun Anda, harap segera mengganti password sementara tersebut melalui menu Profil Saya setelah berhasil login.\n\n"
                . "Tuhan Yesus memberkati.\nSekretariat PHMJ GKI Betlehem DOK II Jayapura";

            Mail::raw($pesanEmail, function ($msg) use ($validated, $jemaat) {
                $msg->to($validated['email'], $jemaat->nama)
                    ->subject('Informasi Akun Jemaat - GKI Betlehem DOK II Jayapura');
            });
        } catch (\Throwable $e) {
            // Tetap lanjutkan proses meski SMTP belum aktif
        }

        Auth::user()->notify(new AdminNotification(
            title:   'Pendaftaran Akun Jemaat Baru',
            message: "Sekretaris mendaftarkan akun portal untuk jemaat {$jemaat->nama}.",
            icon:    '👤',
            url:     route('admin.verifikasi-jemaat.index'),
        ));

        return redirect()->route('admin.verifikasi-jemaat.index')
            ->with('success', "Akun jemaat atas nama {$jemaat->nama} berhasil dibuat dan langsung aktif!")
            ->with('akun_baru_kredensial', [
                'nama'     => $jemaat->nama,
                'email'    => $validated['email'],
                'password' => $defaultPassword,
            ]);
    }

    /**
     * Reset password akun jemaat menjadi password default baru oleh Sekretaris.
     */
    public function resetPassword(Jemaat $jemaat)
    {
        if (!$jemaat->user) {
            return back()->with('error', 'Jemaat ini belum memiliki akun login.');
        }

        $newDefaultPassword = 'Gki@' . random_int(1000, 9999);
        $jemaat->user->update([
            'password'          => Hash::make($newDefaultPassword),
            'email_verified_at' => $jemaat->user->email_verified_at ?? now(),
        ]);

        return redirect()->route('admin.verifikasi-jemaat.index')
            ->with('success', "Password sementara untuk {$jemaat->nama} berhasil diperbarui.")
            ->with('akun_baru_kredensial', [
                'nama'     => $jemaat->nama,
                'email'    => $jemaat->user->email,
                'password' => $newDefaultPassword,
            ]);
    }

    /**
     * Detail data akun jemaat.
     */
    public function show(Jemaat $jemaat)
    {
        $jemaat->load(['sektor', 'user']);

        return view('admin.verifikasi-jemaat.show', compact('jemaat'));
    }

    /**
     * Ubah status aktif/non-aktif akun jemaat.
     */
    public function verifikasi(VerifikasiJemaatRequest $request, Jemaat $jemaat)
    {
        $validated    = $request->validated();
        $targetStatus = $validated['status_akun'] ?? $validated['status_keanggotaan'] ?? 'Aktif';
        $catatan      = $validated['catatan'] ?? null;

        $jemaat->update([
            'status_akun'        => $targetStatus,
            'catatan_verifikasi' => $targetStatus !== 'Aktif' ? $catatan : null,
            'status_keanggotaan' => $jemaat->status_keanggotaan === 'Menunggu Verifikasi' ? 'Aktif' : $jemaat->status_keanggotaan,
        ]);

        if ($targetStatus === 'Aktif' && $jemaat->user && is_null($jemaat->user->email_verified_at)) {
            $jemaat->user->update(['email_verified_at' => now()]);
        }

        $statusLabel = $targetStatus === 'Aktif' ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.verifikasi-jemaat.index')
            ->with('success', "Status akun {$jemaat->nama} berhasil {$statusLabel}.");
    }
}