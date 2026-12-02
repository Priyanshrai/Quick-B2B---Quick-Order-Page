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

        if ($request->is('quick-order', 'quick-order/*')) {
            // Public storefront page: merchants embed this in their storefront,
            // which may run on ANY custom domain (e.g. www.fmshobby.uk).
            // Restricting frame-ancestors to *.myshopline.com blocks those stores.
            $response->headers->set('Content-Security-Policy', "frame-ancestors *");
            $response->headers->remove('X-Frame-Options');
        } else {
            // Admin / embedded app: only allow Shopline admin frames
            $response->headers->set('Content-Security-Policy', "frame-ancestors 'self' https://*.myshopline.com");
        }

        $response->headers->set('X-Content-Type-Options', 'nosniff');

        return $response;
    }
}
