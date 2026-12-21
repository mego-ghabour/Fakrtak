<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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

        // 1. Check Custom Domain match (cached by host to handle high traffic cleanly)
        if (!$isPlatformRoot && !str_ends_with($host, '.' . $mainDomain) && !str_ends_with($host, '.localhost')) {
            $tenantId = Cache::remember("tenant_host:{$cleanHost}", 120, function () use ($host, $cleanHost) {
                return Site::where('custom_domain', $host)
                    ->orWhere('custom_domain', $cleanHost)
                    ->orWhere('custom_domain', 'www.' . $cleanHost)
                    ->value('id');
            });
            $tenant = $tenantId ? Site::find($tenantId) : null;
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
                $tenantId = Cache::remember("tenant_sub:{$subdomain}", 120, function () use ($subdomain) {
                    return Site::where('subdomain', $subdomain)
                        ->orWhere('slug', $subdomain)
                        ->value('id');
                });
                $tenant = $tenantId ? Site::find($tenantId) : null;
            }
        }

        // 3. Fallback for testing: query param ?tenant=slug (skip on platform auth/admin/dashboard routes)
        $isPlatformPath = $request->is(
            'login', 'register', 'logout', 'forgot-password', 'reset-password*',
            'dashboard', 'dashboard/*', 'admin', 'admin/*', 'up'
        );
        if (!$tenant && !$isPlatformPath && $request->has('tenant')) {
            $tenant = Site::where('slug', $request->query('tenant'))->first();
        }

        // If a tenant site is identified
        if ($tenant) {
            app()->instance('currentTenant', $tenant);
            $request->attributes->set('tenant', $tenant);

            // Check if site subscription is suspended or expired
            $canBypassSuspension = auth()->check() && (
                auth()->user()->isSuperAdmin() || auth()->id() === $tenant->user_id
            );

            if (($tenant->isSuspended() || !$tenant->is_published) && !$canBypassSuspension) {
                return response()->view('themes.suspended', ['site' => $tenant]);
            }

            // Increment visitor views on GET requests (deduplicated per session)
            if ($request->isMethod('get')) {
                $sessionKey = 'viewed_site_' . $tenant->id;
                if (!session()->has($sessionKey)) {
                    $tenant->increment('views_count');
                    $tenant->recordDailyStat('views');
                    session()->put($sessionKey, true);
                }
            }

            // If the user lands on the root path of the tenant domain/subdomain, render their website immediately!
            if ($request->is('/') || $request->path() === '/') {
                $tenant->load(['availableProducts', 'publishedPages']);
                $tenant->availableProducts->each->setRelation('site', $tenant);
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
