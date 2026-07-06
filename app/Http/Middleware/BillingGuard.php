<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BillingGuard
{
    /**
     * Ensure shop has a valid subscription when billing is enabled.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!config('shopline.enable_billing') || !config('shopline.subscription_required')) {
            return $next($request);
        }

        $shop = $request->attributes->get('shop') ?? $request->get('currentShop');
        if (!$shop) {
            return redirect()->route('billing.required', $request->only('handle'));
        }

        $allowed = collect(explode(',', (string) config('shopline.billing_allowed_statuses', 'active,grace')))
            ->map(fn($s) => strtolower(trim($s)))
            ->filter()
            ->values();

        if (!in_array(strtolower((string) $shop->plan_status), $allowed->all(), true)) {
            return redirect()->route('billing.required', ['handle' => $shop->handle]);
        }

        return $next($request);
    }
}
