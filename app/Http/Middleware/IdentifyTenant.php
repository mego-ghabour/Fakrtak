<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Site;
use App\Services\ThemeManager;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $tenant = null;

        // 1. Check Custom Domain match (e.g. www.clientdomain.com or clientdomain.com)
        $cleanHost = preg_replace('/^www\./', '', $host);
        $tenant = Site::where('custom_domain', $host)
            ->orWhere('custom_domain', $cleanHost)
            ->orWhere('custom_domain', 'www.' . $cleanHost)
            ->first();

        // 2. Check Subdomain match (e.g. "dr-noura.localhost" or "dr-noura.fekrty.com")
        if (!$tenant) {
            $parts = explode('.', $host);
            if (count($parts) >= 2) {
                $subdomain = $parts[0];
                $ignored = ['www', 'localhost', '127', 'admin', 'app', 'mail', 'api'];
                if (!in_array($subdomain, $ignored) && !filter_var($host, FILTER_VALIDATE_IP)) {
                    $tenant = Site::where('subdomain', $subdomain)
                        ->orWhere('slug', $subdomain)
                        ->first();
                }
            }
        }

        // 3. Fallback for testing: query param ?tenant=slug
        if (!$tenant && $request->has('tenant')) {
            $tenant = Site::where('slug', $request->query('tenant'))->first();
        }

        // If a tenant site is identified
        if ($tenant) {
            app()->instance('currentTenant', $tenant);
            $request->attributes->set('tenant', $tenant);

            // Increment visitor views (deduplicated per session)
            $sessionKey = 'viewed_site_' . $tenant->id;
            if (!session()->has($sessionKey)) {
                $tenant->increment('views_count');
                session()->put($sessionKey, true);
            }

            // Check if site subscription is suspended or expired
            $canBypassSuspension = auth()->check() && (
                auth()->user()->isSuperAdmin() || auth()->id() === $tenant->user_id
            );

            if (($tenant->isSuspended() || !$tenant->is_published) && !$canBypassSuspension && !$request->has('preview_admin')) {
                return response()->view('themes.suspended', ['site' => $tenant]);
            }

            // If the user lands on the root path of the tenant domain/subdomain, render their website immediately!
            if ($request->is('/') || $request->path() === '/') {
                $viewName = ThemeManager::getView($tenant->theme);
                $allThemes = ThemeManager::all();
                return response()->view($viewName, [
                    'site' => $tenant,
                    'allThemes' => $allThemes,
                ]);
            }
        }

        return $next($request);
    }
}
