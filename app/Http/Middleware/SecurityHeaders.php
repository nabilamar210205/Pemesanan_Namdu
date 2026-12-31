<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Terapkan HTTP Security Headers berlapis untuk melindungi aplikasi dari
     * clickjacking, MIME-sniffing, XSS, information leakage, dan downgrade HTTPS.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Cegah clickjacking (hanya boleh di-embed oleh origin yang sama)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Cegah MIME-type sniffing oleh browser
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Batasi informasi Referer saat berpindah lintas origin
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Standar modern OWASP: matikan XSS Auditor legacy yang rentan bypass
        $response->headers->set('X-XSS-Protection', '0');

        // Isolasi browsing context ringan agar tetap aman
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        // Batasi policy lintas domain (Flash/PDF legacy)
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        // Batasi fitur hardware/browser berbahaya, namun tetap izinkan serial & bluetooth
        // untuk printer thermal di halaman Kasir (Web Serial API & Web Bluetooth API).
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(), payment=(), usb=(), serial=(self), bluetooth=(self)'
        );

        // Hapus header versi PHP jika masih terpasang
        $response->headers->remove('X-Powered-By');

        // Paksa HSTS hanya saat HTTPS aktif atau lingkungan production
        if ($request->isSecure() || app()->environment('production')) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        return $response;
    }
}
