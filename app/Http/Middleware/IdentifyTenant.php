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
        $host = strtolower($request->getHost());
        $cleanHost = preg_replace('/^www\./', '', $host);
        $mainDomain = strtolower((string) config('app.main_domain', 'fakrtak.com'));
        $mainDomain = preg_replace('/^www\./', '', $mainDomain);
        $isPlatformRoot = in_array($cleanHost, [$mainDomain, 'localhost', '127.0.0.1'], true);
        $tenant = null;

        // 1. Check Custom Domain match (e.g. www.clientdomain.com or clientdomain.com)
        if (!$isPlatformRoot && !str_ends_with($host, '.' . $mainDomain) && !str_ends_with($host, '.localhost')) {
            $tenant = Site::where('custom_domain', $host)
                ->orWhere('custom_domain', $cleanHost)
                ->orWhere('custom_domain', 'www.' . $cleanHost)
                ->first();
        }

        // 2. Check Subdomain match (e.g. "dr-noura.localhost" or "dr-noura.fakrtak.com")
        if (!$tenant && !$isPlatformRoot) {
            $subdomain = null;

            if (str_ends_with($host, '.' . $mainDomain)) {
                $subdomain = substr($host, 0, -(strlen($mainDomain) + 1));
            } elseif (str_ends_with($host, '.localhost')) {
                $subdomain = substr($host, 0, -strlen('.localhost'));
            } elseif (!filter_var($host, FILTER_VALIDATE_IP)) {
                $parts = explode('.', $host);
                if (count($parts) >= 3) {
                    $subdomain = $parts[0];
                }
            }

            $ignored = ['www', 'localhost', '127', 'admin', 'app', 'mail', 'api', 'fakrtak', 'fekrty'];
            if ($subdomain && !str_contains($subdomain, '.') && !in_array($subdomain, $ignored, true)) {
                $tenant = Site::where('subdomain', $subdomain)
                    ->orWhere('slug', $subdomain)
                    ->first();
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
