<?php

namespace App\Providers;

use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS scheme in production or behind HTTPS proxy (Nginx / Cloudflare / ngrok)
        if (
            app()->environment('production') ||
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
        ) {
            URL::forceScheme('https');
        }

        // Kebijakan kekuatan password default (untuk pembuatan/reset/ganti password)
        Password::defaults(function () {
            $rule = Password::min(8);

            return app()->environment('production')
                ? $rule->letters()->numbers()
                : $rule;
        });

        // Rate Limiter berlapis untuk mencegah brute-force, spam, dan DoS ringan
        RateLimiter::for('login', function (Request $request) {
            $email = Str::transliterate(Str::lower((string) $request->input('email', '')));
            return [
                Limit::perMinute(10)->by($email . '|' . $request->ip()),
                Limit::perMinute(30)->by($request->ip()),
            ];
        });

        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('order-status', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('kasir-print', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('export', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        // Security Audit Logging untuk kegagalan login dan lockout
        Event::listen(Failed::class, function (Failed $event) {
            Log::warning('SECURITY: Login gagal', [
                'email' => $event->credentials['email'] ?? null,
                'ip' => request()->ip(),
                'user_agent' => Str::limit((string) request()->userAgent(), 200),
            ]);
        });

        Event::listen(Lockout::class, function (Lockout $event) {
            Log::warning('SECURITY: Akun/IP terkena lockout sementara karena terlalu banyak percobaan login', [
                'email' => $event->request->input('email'),
                'ip' => $event->request->ip(),
                'user_agent' => Str::limit((string) $event->request->userAgent(), 200),
            ]);
        });
    }
}
