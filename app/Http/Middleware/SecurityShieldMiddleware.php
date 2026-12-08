<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SecurityShieldMiddleware
{
    /**
     * Pola serangan umum: XSS, SQL Injection, Path Traversal, PHP Stream Wrapper
     */
    private array $maliciousPatterns = [
        '/(<\s*script\b[^>]*>|<\/\s*script\s*>)/i',
        '/(\bonerror\s*=|\bonload\s*=|\bonmouseover\s*=|\bjavascript\s*:)/i',
        '/(\bunion\s+all\s+select\b|\bunion\s+select\b|\bdrop\s+table\b|\btruncate\s+table\b|\binformation_schema\b)/i',
        '/(\.\.\/|\.\.\\\\|php:\/\/input|php:\/\/filter|phar:\/\/|expect:\/\/)/i',
        '/(\beval\s*\(|\bbase64_decode\s*\(|\bsystem\s*\(|\bpassthru\s*\(|\bshell_exec\s*\()/i',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Lapis 3: WAF Pemindai Input Berbahaya
        if ($this->containsMaliciousPayload($request->except(['_token', 'password', 'password_confirmation', 'file_excel', 'foto', 'berkas_baptis', 'berkas_sidi']))) {
            SecurityAuditLog::record('waf_blocked_request', 'critical', [
                'method' => $request->method(),
                'keys'   => array_keys($request->all()),
            ]);

            abort(403, 'Permintaan ditolak oleh Sistem Keamanan (Terdeteksi pola input tidak aman).');
        }

        // Lapis 7: Session User-Agent Binding Guard
        if (Auth::check() && $request->hasSession()) {
            $currentUaHash = hash('sha256', (string) $request->userAgent());
            $sessionUaHash = $request->session()->get('_sec_ua_hash');

            if (!$sessionUaHash) {
                $request->session()->put('_sec_ua_hash', $currentUaHash);
            } elseif (!hash_equals($sessionUaHash, $currentUaHash)) {
                SecurityAuditLog::record('session_ua_mismatch', 'critical', [
                    'user_id' => Auth::id(),
                ]);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', 'Sesi dihentikan otomatis demi keamanan karena perubahan perangkat/browser.');
            }
        }

        /** @var Response $response */
        $response = $next($request);

        // Lapis 1 & 2: HTTP Security Headers & Content Security Policy
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com https://cdnjs.cloudflare.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
            "font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com",
            "img-src 'self' data: blob: https://ui-avatars.com https://*",
            "connect-src 'self' https://unpkg.com https://cdn.jsdelivr.net",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }

    private function containsMaliciousPayload(array $data): bool
    {
        foreach ($data as $value) {
            if (is_array($value)) {
                if ($this->containsMaliciousPayload($value)) {
                    return true;
                }
            } elseif (is_string($value) && $value !== '') {
                foreach ($this->maliciousPatterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        return true;
                    }
                }
            }
        }
        return false;
    }
}
