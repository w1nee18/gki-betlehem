<?php

namespace App\Providers;

use App\Models\SecurityAuditLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.default');
        Model::preventLazyLoading(! $this->app->isProduction());

        // Lapis 14: Eloquent Strictness
        Model::preventSilentlyDiscardingAttributes(!app()->isProduction());

        // Lapis 13: Kebijakan Password Kuat
        Password::defaults(function () {
            return Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers();
        });

        // Lapis 4 & 5: Rate Limiting Login, OTP, Migrasi, & Global
        RateLimiter::for('login', function (Request $request) {
            $email = strtolower((string) $request->input('email'));
            return Limit::perMinute(5)->by($email . '|' . $request->ip());
        });

        RateLimiter::for('otp', function (Request $request) {
            return Limit::perMinute(3)->by(($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('migrasi-upload', function (Request $request) {
            return Limit::perMinute(10)->by(($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('global-web', function (Request $request) {
            return Limit::perMinute(150)->by($request->user()?->id ?: $request->ip());
        });

        // Lapis 15: Listener Audit Keamanan Otomatis
        Event::listen(Login::class, function (Login $event) {
            SecurityAuditLog::record('auth_login_success', 'info', [
                'email' => $event->user->email ?? null,
            ], $event->user->id ?? null);
        });

        Event::listen(Failed::class, function (Failed $event) {
            SecurityAuditLog::record('auth_login_failed', 'warning', [
                'email' => $event->credentials['email'] ?? null,
            ], $event->user?->id);
        });

        Event::listen(Logout::class, function (Logout $event) {
            SecurityAuditLog::record('auth_logout', 'info', [], $event->user?->id);
        });
    }
}
