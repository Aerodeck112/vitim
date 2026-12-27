<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Antete de securitate pe toate răspunsurile platformei: fără încadrare pe alte site-uri (clickjacking),
 * fără ghicirea tipului de fișier, HTTPS obligatoriu la următoarele vizite, fără <base> sau pluginuri injectate.
 * Scripturile widgetului se încarcă pe site-urile clienților ca fișiere, nu în cadre, deci regulile nu le afectează.
 */
final class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        if (! $headers->has('X-Frame-Options')) {
            $headers->set('X-Frame-Options', 'SAMEORIGIN');
        }
        if (! $headers->has('Content-Security-Policy')) {
            $headers->set('Content-Security-Policy', "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'");
        }
        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }
        // paginile cu date ale firmelor nu rămân în memoria browserului sau a unui proxy
        $cache = (string) $headers->get('Cache-Control');
        if ($request->user() !== null && ! str_contains($cache, 'public') && ! str_contains($cache, 'max-age')) {
            $headers->set('Cache-Control', 'no-store, private');
        }
        $headers->remove('X-Powered-By');
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }

        return $response;
    }
}
