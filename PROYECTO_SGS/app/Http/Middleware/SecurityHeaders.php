<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');       // no adivinar tipos MIME
        $response->headers->set('X-Frame-Options', 'DENY');                 // anti-clickjacking
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Las páginas del panel no deben quedar en caché (botón "Atrás" tras cerrar sesión)
        if ($request->is('admin/*')) {
            $response->headers->set('Cache-Control', 'no-store, private');
        }

        // HSTS: solo cuando ya se llegó por HTTPS
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // CSP: en local la desactivamos porque el servidor de Vite (npm run dev) usa otro puerto
        if (! app()->environment('local')) {
            $response->headers->set('Content-Security-Policy', implode('; ', [
                "default-src 'self'",
                "script-src 'self'",
                "style-src 'self'",
                "img-src 'self' data:",
                "font-src 'self'",
                "form-action 'self'",
                "frame-ancestors 'none'",
                "base-uri 'self'",
            ]));
        }

        return $response;
    }
}