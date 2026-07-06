<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleIframeHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->remove('X-Frame-Options');

        $response->headers->set('Content-Security-Policy', "frame-ancestors 'self' https://*.myshopline.com");

        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }
}
