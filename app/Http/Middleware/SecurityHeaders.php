<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan untuk seluruh halaman web.
 *
 * Lapisan ini mengurangi risiko clickjacking, MIME sniffing, kebocoran
 * alamat halaman lewat referrer, dan pemuatan sumber daya dari asal
 * yang tidak dikenal. Kebijakan konten masih mengizinkan gaya dan
 * skrip sebaris yang dipakai antarmuka saat ini, jadi batasnya dicatat
 * jujur di README dan diperketat bertahap bersama pemindahan skrip
 * sebaris ke berkas terpisah.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        if ($request->secure() || app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=63072000; includeSubDomains');
        }

        if ($request->is('logo-lembaga/*')) {
            // Logo SVG tidak boleh menjalankan skrip bila dibuka langsung.
            $response->headers->set('Content-Security-Policy', "default-src 'none'; sandbox");
            $response->headers->remove('X-Powered-By');
            return $response;
        }

        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'none'",
            "form-action 'self'",
            "script-src 'self' 'unsafe-inline'",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' data: https://fonts.gstatic.com",
            "img-src 'self' data: https:",
            "connect-src 'self'",
            "media-src 'self' data:",
            "worker-src 'self' blob:",
            "manifest-src 'self'",
            'upgrade-insecure-requests',
        ]));

        // Jangan umumkan versi PHP kepada pemindai otomatis.
        $response->headers->remove('X-Powered-By');
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }

        return $response;
    }
}
