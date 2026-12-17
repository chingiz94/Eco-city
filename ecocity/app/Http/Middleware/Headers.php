<?php

namespace App\Http\Middleware;

class Headers
{
    public function handle($request, $next)
    {
        $response = $next($request);
        $response->headers->add(['X-Frame-Options' => 'DENY', 'X-Content-Type-Options' => 'nosniff', 'Referrer-Policy' => 'strict-origin-when-cross-origin', 'Content-Security-Policy' => "default-src 'self'; script-src 'self'; object-src 'none'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'"]);

        return $response;
    }
}
