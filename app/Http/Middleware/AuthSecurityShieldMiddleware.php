<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;

class AuthSecurityShieldMiddleware
{
    private array $disposableDomains = [
        'mailinator.com', 'yopmail.com', 'guerrillamail.com', 'tempmail.com',
        '10minutemail.com', 'trashmail.com', 'fakeinbox.com', 'sharklasers.com',
        'getnada.com', 'dispostable.com', 'maildrop.cc', 'throwawaymail.com',
    ];

    private array $weakPasswords = [
        '123456', '12345678', '123456789', 'password', 'password123',
        'qwerty123', 'admin123', 'admin1234', 'gkibetlehem', 'betlehem123',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $ip = (string) $request->ip();
        $ua = (string) $request->userAgent();

        // Lapis 6: Cek apakah IP sedang diblokir akibat aktivitas mencurigakan
        if (Cache::has("auth_ip_ban:{$ip}")) {
            return $this->reject($request, 'ip_banned_active', 'Akses autentikasi dari IP Anda ditangguhkan sementara karena aktivitas mencurigakan.');
        }

        if ($request->isMethod('POST')) {
            // Lapis 4: Validasi integritas User-Agent & blokir skrip CLI/Scraper
            if ($ua === '' || preg_match('/(curl|wget|python-requests|httpclient|go-http-client|scrapy|bot|spider)/i', $ua)) {
                return $this->reject($request, 'auth_bot_user_agent', 'Permintaan ditolak oleh sistem keamanan peramban.', true);
            }

            // Lapis 5: Validasi Same-Origin / Referer
            $host = $request->getHost();
            $origin = parse_url((string) $request->header('Origin'), PHP_URL_HOST);
            $referer = parse_url((string) $request->header('Referer'), PHP_URL_HOST);
            if (($origin && $origin !== $host) || (!$origin && $referer && $referer !== $host)) {
                return $this->reject($request, 'auth_cross_origin_blocked', 'Sumber permintaan tidak valid.', true);
            }

            // Lapis 1: Dual Honeypot Trap
            if ($request->filled('website_url') || $request->filled('company_website')) {
                return $this->reject($request, 'auth_honeypot_triggered', 'Aktivitas otomatis terdeteksi. Permintaan diblokir.', true);
            }

            // Lapis 2: Validasi Timestamp Terenkripsi (Anti-Instant Bot Submit)
            $tsToken = (string) $request->input('_auth_ts', '');
            if ($tsToken === '') {
                return $this->reject($request, 'auth_missing_timestamp', 'Token sesi formulir tidak ditemukan. Silakan muat ulang halaman.');
            }
            try {
                $loadedAt = (int) Crypt::decryptString($tsToken);
                $elapsed = time() - $loadedAt;
                $minSeconds = $request->routeIs('register.*') ? 3 : 1;

                if ($elapsed < $minSeconds) {
                    return $this->reject($request, 'auth_too_fast_submit', 'Pengiriman formulir terlalu cepat. Silakan periksa kembali data Anda.');
                }
                if ($elapsed > 2700) {
                    return $this->reject($request, 'auth_form_expired', 'Halaman formulir telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.');
                }
            } catch (\Throwable $e) {
                return $this->reject($request, 'auth_invalid_timestamp', 'Token keamanan formulir tidak valid. Silakan muat ulang halaman.', true);
            }

            // Lapis 3: Validasi Token Interaksi Browser
            $fp = (string) $request->input('_browser_fp', '');
            if (strlen($fp) < 16) {
                return $this->reject($request, 'auth_missing_browser_fp', 'Verifikasi keamanan peramban gagal. Pastikan JavaScript aktif.');
            }

            // Lapis 12: Bersihkan karakter kontrol tak terlihat & normalisasi input
            $cleanInput = [];
            foreach (['email', 'username', 'nama', 'nik', 'no_hp'] as $field) {
                if ($request->has($field) && is_string($request->input($field))) {
                    $val = preg_replace('/[\x00-\x1F\x7F\x{200B}-\x{200D}\x{FEFF}]/u', '', $request->input($field));
                    $cleanInput[$field] = trim((string) $val);
                }
            }
            if (!empty($cleanInput)) {
                $request->merge($cleanInput);
            }

            // Lapis 7: Progressive Lockout pada Login
            if ($request->routeIs('login.post')) {
                $emailKey = strtolower((string) $request->input('email'));
                $lockKey = 'auth_lockout:' . sha1($emailKey . '|' . $ip);
                if (Cache::has($lockKey)) {
                    $until = (int) Cache::get($lockKey);
                    $wait = max(1, (int) ceil(($until - time()) / 60));
                    return back()->withInput($request->only('email'))
                        ->with('error', "Terlalu banyak percobaan masuk gagal. Akun dikunci sementara selama {$wait} menit demi keamanan.");
                }

                // Lapis 6: Deteksi Password Spraying (1 IP mencoba > 8 email berbeda dalam 15 menit)
                $sprayKey = "auth_spray_emails:{$ip}";
                $emails = Cache::get($sprayKey, []);
                if ($emailKey !== '' && !in_array($emailKey, $emails, true)) {
                    $emails[] = $emailKey;
                    Cache::put($sprayKey, $emails, now()->addMinutes(15));
                    if (count($emails) > 8) {
                        Cache::put("auth_ip_ban:{$ip}", true, now()->addMinutes(30));
                        return $this->reject($request, 'auth_password_spraying_ban', 'Terlalu banyak percobaan dengan akun berbeda. IP diblokir sementara 30 menit.', true);
                    }
                }
            }

            // Lapis 8, 9, 10, 11: Pertahanan Khusus Halaman Register
            if ($request->routeIs('register.post')) {
                // Lapis 8: Batasi flood registrasi per IP (maks 5x per 15 menit)
                $regFloodKey = "auth_reg_flood:{$ip}";
                $regAttempts = (int) Cache::get($regFloodKey, 0) + 1;
                Cache::put($regFloodKey, $regAttempts, now()->addMinutes(15));
                if ($regAttempts > 5) {
                    return $this->reject($request, 'auth_register_flood', 'Terlalu banyak percobaan pendaftaran dari perangkat Anda. Silakan coba lagi 15 menit lagi.', true);
                }

                // Lapis 9: Blokir Disposable Email
                $email = strtolower((string) $request->input('email'));
                $domain = substr(strrchr($email, '@') ?: '', 1);
                if ($domain !== '' && in_array($domain, $this->disposableDomains, true)) {
                    SecurityAuditLog::record('auth_disposable_email_blocked', 'warning', ['email' => $email]);
                    return back()->withInput($request->except(['password', 'password_confirmation']))
                        ->withErrors(['email' => 'Gunakan alamat email pribadi yang aktif dan permanen (email sementara tidak diizinkan).']);
                }

                // Lapis 10: Validasi Ketat Format NIK 16 Digit
                $nik = (string) $request->input('nik');
                if ($nik !== '' && !preg_match('/^[0-9]{16}$/', $nik)) {
                    return back()->withInput($request->except(['password', 'password_confirmation']))
                        ->withErrors(['nik' => 'NIK wajib terdiri dari tepat 16 digit angka sesuai KTP.']);
                }

                // Lapis 11: Tolak Password Lemah atau Identik dengan Identitas
                $pass = (string) $request->input('password');
                $passLower = strtolower($pass);
                if (
                    in_array($passLower, $this->weakPasswords, true) ||
                    ($email !== '' && $passLower === $email) ||
                    ($nik !== '' && str_contains($passLower, $nik))
                ) {
                    return back()->withInput($request->except(['password', 'password_confirmation']))
                        ->withErrors(['password' => 'Kata sandi terlalu mudah ditebak atau mengandung data pribadi Anda. Gunakan kombinasi huruf besar, huruf kecil, dan angka yang unik.']);
                }
            }
        }

        /** @var Response $response */
        $response = $next($request);

        // Lapis 7 (Lanjutan): Catat kegagalan login untuk Progressive Exponential Lockout
        if ($request->isMethod('POST') && $request->routeIs('login.post')) {
            $emailKey = strtolower((string) $request->input('email'));
            $failKey = 'auth_fail_count:' . sha1($emailKey . '|' . $ip);
            $lockKey = 'auth_lockout:' . sha1($emailKey . '|' . $ip);

            if ($request->session()->has('errors') || $request->session()->has('error')) {
                $fails = (int) Cache::get($failKey, 0) + 1;
                Cache::put($failKey, $fails, now()->addHours(1));

                if ($fails >= 12) {
                    Cache::put($lockKey, time() + 3600, now()->addMinutes(60));
                    SecurityAuditLog::record('auth_progressive_lockout_60m', 'critical', ['email' => $emailKey, 'fails' => $fails]);
                } elseif ($fails >= 8) {
                    Cache::put($lockKey, time() + 900, now()->addMinutes(15));
                    SecurityAuditLog::record('auth_progressive_lockout_15m', 'warning', ['email' => $emailKey, 'fails' => $fails]);
                } elseif ($fails >= 5) {
                    Cache::put($lockKey, time() + 120, now()->addMinutes(2));
                    SecurityAuditLog::record('auth_progressive_lockout_2m', 'warning', ['email' => $emailKey, 'fails' => $fails]);
                }
            } else {
                Cache::forget($failKey);
                Cache::forget($lockKey);
            }
        }

        // Lapis 18: Larang browser menyimpan cache halaman autentikasi
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }

    private function reject(Request $request, string $event, string $message, bool $banIp = false): Response
    {
        SecurityAuditLog::record($event, $banIp ? 'critical' : 'warning', [
            'route' => $request->route()?->getName(),
            'email' => $request->input('email'),
        ]);

        if ($banIp) {
            Cache::put('auth_ip_ban:' . $request->ip(), true, now()->addMinutes(30));
        }

        return back()
            ->withInput($request->except(['password', 'password_confirmation', '_auth_ts', '_browser_fp']))
            ->with('error', $message);
    }
}
