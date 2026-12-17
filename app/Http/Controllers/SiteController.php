<?php

namespace App\Http\Controllers;

use App\Mail\NewLeadNotification;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Site;
use App\Models\SiteDailyStat;
use App\Services\BusinessActivityManager;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SiteController extends Controller
{
    /**
     * Dashboard: List all client sites
     */
    public function index(Request $request)
    {
        $query = Site::with('owner')->withCount('leads')->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('subdomain', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('business_type') && $request->business_type !== 'all') {
            $query->where('business_type', $request->business_type);
        }

        if ($request->filled('theme') && $request->theme !== 'all') {
            $query->where('theme', $request->theme);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'suspended') {
                $query->whereIn('subscription_status', ['suspended', 'expired']);
            } elseif ($request->status === 'active') {
                $query->where('subscription_status', 'active');
            }
        }

        $sites = $query->paginate(12)->withQueryString();
        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        $totalSites = Site::count();
        $activeSites = Site::where('subscription_status', 'active')->count();
        $suspendedSites = Site::whereIn('subscription_status', ['suspended', 'expired'])->count();
        $totalViews = (int) Site::sum('views_count');
        $totalLeads = Lead::count();
        $expiringSites = Site::where('subscription_status', 'active')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays(7))
            ->count();

        // 7-Day Platform Activity Series
        $sevenDaysAgo = now()->subDays(6)->toDateString();
        $rawDaily = SiteDailyStat::where('date', '>=', $sevenDaysAgo)
            ->selectRaw('date, SUM(views) as views, SUM(whatsapp_clicks) as whatsapp_clicks, SUM(leads_count) as leads_count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy(fn ($row) => substr((string) $row->date, 0, 10));

        $platformDailySeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $key = $d->toDateString();
            $row = $rawDaily->get($key);
            $platformDailySeries[] = [
                'date' => $key,
                'label' => $d->format('m/d'),
                'views' => (int) ($row->views ?? 0),
                'whatsapp_clicks' => (int) ($row->whatsapp_clicks ?? 0),
                'leads_count' => (int) ($row->leads_count ?? 0),
            ];
        }
        $views7d = array_sum(array_column($platformDailySeries, 'views'));
        $leads7d = array_sum(array_column($platformDailySeries, 'leads_count'));

        return view('dashboard.index', compact(
            'sites', 'themes', 'activities',
            'totalSites', 'activeSites', 'suspendedSites',
            'totalViews', 'totalLeads', 'expiringSites',
            'platformDailySeries', 'views7d', 'leads7d'
        ));
    }

    /**
     * Show form to create new site
     */
    public function create(Request $request)
    {
        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        $selectedActivity = $request->query('business_type', 'corporate');
        $selectedTheme = $request->query('theme', 'corporate');

        return view('dashboard.create', compact('themes', 'activities', 'selectedActivity', 'selectedTheme'));
    }

    /**
     * Store newly created site
     */
    public function store(Request $request)
    {
        if ($request->filled('slug')) {
            $request->merge(['slug' => Str::slug((string) $request->input('slug'))]);
        }
        if ($request->filled('subdomain')) {
            $request->merge(['subdomain' => Str::slug((string) $request->input('subdomain'))]);
        }

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'business_type' => ['nullable', 'string', 'max:50', Rule::in(array_keys(BusinessActivityManager::all()))],
            'slug' => 'nullable|string|max:100|unique:sites,slug',
            'subdomain' => 'nullable|string|max:100|unique:sites,subdomain',
            'theme' => ['required', 'string', Rule::in(array_keys(ThemeManager::all()))],
            'tagline' => 'nullable|string|max:500',
            'hero_badge' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_image' => 'nullable|string|max:1000',
            'hero_image_file' => 'nullable|image|max:5120',
            'cta_text' => 'nullable|string|max:255',
            'cta_url' => 'nullable|string|max:500',
            'about_title' => 'nullable|string|max:255',
            'about_text' => 'nullable|string',
            'about_image' => 'nullable|string|max:1000',
            'logo' => 'nullable|string|max:1000',
            'logo_file' => 'nullable|image|max:3072',
            'favicon_file' => 'nullable|image|max:1024',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'font_family' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string|max:255',
            'working_hours' => 'nullable|string|max:100',
            'map_iframe' => 'nullable|string',
        ]);

        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['business_name']);
            if (empty($baseSlug)) {
                $baseSlug = 'site-' . rand(100, 9999);
            }
            $slug = $baseSlug;
            $count = 1;
            while (Site::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$count}";
                $count++;
            }
            $validated['slug'] = $slug;
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }

        $validated['subdomain'] = $validated['subdomain'] ?? $validated['slug'];

        if ($request->boolean('remove_logo')) {
            $validated['logo'] = null;
        }
        if ($request->hasFile('logo_file')) {
            $path = $request->file('logo_file')->store('uploads/logos', 'public');
            $validated['logo'] = $path;
        }

        if ($request->hasFile('favicon_file')) {
            $path = $request->file('favicon_file')->store('uploads/favicons', 'public');
            $validated['favicon'] = $path;
        }

        if ($request->hasFile('hero_image_file')) {
            $path = $request->file('hero_image_file')->store('uploads/heroes', 'public');
            $validated['hero_image'] = $path;
        }

        $themeInfo = ThemeManager::get($validated['theme']);
        if (empty($validated['primary_color'])) {
            $validated['primary_color'] = $themeInfo['primary_color'] ?? '#2563eb';
        }
        if (empty($validated['secondary_color'])) {
            $validated['secondary_color'] = $themeInfo['secondary_color'] ?? '#0f172a';
        }

        // Parse Services
        $services = [];
        if ($request->has('services_titles')) {
            $titles = (array) $request->input('services_titles', []);
            $descs = (array) $request->input('services_descs', []);
            $prices = (array) $request->input('services_prices', []);
            foreach ($titles as $idx => $title) {
                if (!empty(trim($title))) {
                    $services[] = [
                        'title' => $title,
                        'description' => $descs[$idx] ?? '',
                        'price' => $prices[$idx] ?? '',
                        'icon' => 'fa-check-circle',
                    ];
                }
            }
        }
        $validated['services'] = !empty($services) ? $services : null;

        $site = Site::create($validated);

        return redirect()->route('sites.index')->with('success', "تم إنشاء موقع \"{$site->business_name}\" بنجاح!");
    }

    /**
     * Show edit form
     */
    public function edit(Site $site)
    {
        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        return view('dashboard.edit', compact('site', 'themes', 'activities'));
    }

    /**
     * Update existing site
     */
    public function update(Request $request, Site $site)
    {
        $normalizedSlug = Str::slug((string) $request->input('slug', $site->slug));
        $normalizedSubdomain = $request->filled('subdomain')
            ? Str::slug((string) $request->input('subdomain'))
            : $normalizedSlug;

        $request->merge([
            'slug' => $normalizedSlug,
            'subdomain' => $normalizedSubdomain,
        ]);

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'business_type' => ['nullable', 'string', 'max:50', Rule::in(array_keys(BusinessActivityManager::all()))],
            'slug' => 'required|string|max:100|unique:sites,slug,' . $site->id,
            'subdomain' => 'nullable|string|max:100|unique:sites,subdomain,' . $site->id,
            'custom_domain' => 'nullable|string|max:255|unique:sites,custom_domain,' . $site->id,
            'theme' => ['required', 'string', Rule::in(array_keys(ThemeManager::all()))],
            'tagline' => 'nullable|string|max:500',
            'hero_badge' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_image' => 'nullable|string|max:1000',
            'hero_image_file' => 'nullable|image|max:5120',
            'cta_text' => 'nullable|string|max:255',
            'cta_url' => 'nullable|string|max:500',
            'about_title' => 'nullable|string|max:255',
            'about_text' => 'nullable|string',
            'about_image' => 'nullable|string|max:1000',
            'logo' => 'nullable|string|max:1000',
            'logo_file' => 'nullable|image|max:3072',
            'favicon_file' => 'nullable|image|max:1024',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'font_family' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string|max:255',
            'working_hours' => 'nullable|string|max:100',
            'map_iframe' => 'nullable|string',
            'is_published' => 'nullable|boolean',
            'plan' => 'nullable|string|in:lifetime,free,basic,pro,enterprise',
            'subscription_status' => 'nullable|string|in:active,suspended,expired',
            'suspension_reason' => 'nullable|string|max:255',
            'expires_at' => 'nullable|date',
        ]);

        $validated['is_published'] = $request->boolean('is_published', true);

        if (!empty($validated['custom_domain'])) {
            $validated['custom_domain'] = strtolower(trim(preg_replace('#^https?://#', '', $validated['custom_domain'])));
        }

        if ($request->boolean('remove_logo')) {
            Site::deleteLocalAsset($site->logo);
            $validated['logo'] = null;
        }
        if ($request->hasFile('logo_file')) {
            Site::deleteLocalAsset($site->logo);
            $path = $request->file('logo_file')->store('uploads/logos', 'public');
            $validated['logo'] = $path;
        }

        if ($request->hasFile('favicon_file')) {
            Site::deleteLocalAsset($site->favicon);
            $path = $request->file('favicon_file')->store('uploads/favicons', 'public');
            $validated['favicon'] = $path;
        }

        if ($request->hasFile('hero_image_file')) {
            Site::deleteLocalAsset($site->hero_image);
            $path = $request->file('hero_image_file')->store('uploads/heroes', 'public');
            $validated['hero_image'] = $path;
        }

        // Parse Services
        $services = [];
        if ($request->has('services_titles')) {
            $titles = (array) $request->input('services_titles', []);
            $descs = (array) $request->input('services_descs', []);
            $prices = (array) $request->input('services_prices', []);
            foreach ($titles as $idx => $title) {
                if (!empty(trim($title))) {
                    $services[] = [
                        'title' => $title,
                        'description' => $descs[$idx] ?? '',
                        'price' => $prices[$idx] ?? '',
                        'icon' => 'fa-check-circle',
                    ];
                }
            }
        }
        $validated['services'] = !empty($services) ? $services : $site->services;

        if ($request->has('has_social_links') || $request->hasAny([
            'social_instagram', 'social_snapchat', 'social_tiktok',
            'social_twitter', 'social_facebook', 'social_linkedin', 'social_youtube',
        ])) {
            $validated['social_links'] = array_filter([
                'instagram' => trim((string) $request->input('social_instagram', '')),
                'snapchat' => trim((string) $request->input('social_snapchat', '')),
                'tiktok' => trim((string) $request->input('social_tiktok', '')),
                'twitter' => trim((string) $request->input('social_twitter', '')),
                'facebook' => trim((string) $request->input('social_facebook', '')),
                'linkedin' => trim((string) $request->input('social_linkedin', '')),
                'youtube' => trim((string) $request->input('social_youtube', '')),
            ]);
        }

        $site->update($validated);

        return redirect()->route('sites.index')->with('success', "تم تحديث موقع \"{$site->business_name}\" بنجاح!");
    }

    /**
     * Switch theme directly
     */
    public function switchTheme(Request $request, Site $site, string $theme)
    {
        if (array_key_exists($theme, ThemeManager::all())) {
            $site->update(['theme' => $theme]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'theme' => $site->theme,
                'theme_name' => ThemeManager::getName($site->theme),
                'message' => "تم تغيير قالب «{$site->business_name}» بنجاح!",
            ]);
        }

        if ($request->boolean('stay')) {
            return back()->with('success', "تم تغيير قالب موقع «{$site->business_name}» بنجاح!");
        }

        return redirect()->route('sites.show', $site->slug)->with('success', 'تم تغيير الثيم بنجاح!');
    }

    /**
     * Super Admin: Toggle site suspension status
     */
    public function toggleStatus(Site $site)
    {
        if ($site->subscription_status === 'suspended') {
            $site->update([
                'subscription_status' => 'active',
                'suspension_reason' => null,
            ]);
            $msg = "تم إلغاء تجميد وتفعيل موقع \"{$site->business_name}\" بنجاح!";
        } else {
            $site->update([
                'subscription_status' => 'suspended',
                'suspension_reason' => request('reason', 'الموقع متوقف مؤقتاً للتجديد والتحديث'),
            ]);
            $msg = "تم تجميد موقع \"{$site->business_name}\" وتحويله لشاشة التوقف.";
        }

        return back()->with('success', $msg);
    }

    /**
     * Delete site
     */
    public function destroy(Site $site)
    {
        $name = $site->business_name;
        $site->delete();
        return redirect()->route('sites.index')->with('success', "تم حذف موقع \"{$name}\" بنجاح.");
    }

    /**
     * Public View of Client Site
     */
    public function show($slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();
        
        $canBypass = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id);
        if (($site->isSuspended() || !$site->is_published) && !$canBypass) {
            return response()->view('themes.suspended', compact('site'));
        }

        $sessionKey = 'viewed_site_' . $site->id;
        if (!session()->has($sessionKey)) {
            $site->increment('views_count');
            $site->recordDailyStat('views');
            session()->put($sessionKey, true);
        }

        $site->load(['availableProducts', 'publishedPages']);
        $site->availableProducts->each->setRelation('site', $site);
        $viewName = ThemeManager::getView($site->theme);
        $allThemes = ThemeManager::all();

        return view($viewName, compact('site', 'allThemes'));
    }

    /**
     * Public View of Custom Static Page
     */
    public function showPage($slug, $page_slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();

        $canBypass = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id);
        if (($site->isSuspended() || !$site->is_published) && !$canBypass) {
            return response()->view('themes.suspended', compact('site'));
        }

        $page = $site->pages()->where('slug', $page_slug)->where('is_published', true)->firstOrFail();
        $allThemes = ThemeManager::all();

        return view('themes.page', compact('site', 'page', 'allThemes'));
    }

    /**
     * Handle Customer Lead Submission
     */
    public function submitLead(Request $request, $slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();

        $canBypass = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id);
        if (($site->isSuspended() || !$site->is_published) && !$canBypass) {
            abort(403, 'هذا الموقع متوقف حالياً عن استقبال الطلبات.');
        }

        // Silent Honeypot Anti-Spam Trap (hidden field filled only by bots)
        if ($request->filled('website_hp')) {
            return back()->with('lead_success', 'شكراً لتواصلك معنا! تم استلام رسالتك بنجاح.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:100',
            'service' => 'nullable|string|max:255',
            'service_requested' => 'nullable|string|max:255',
            'appointment_date' => 'nullable|date',
            'appointment_time' => 'nullable|string|max:50',
            'message' => 'nullable|string|max:2000',
        ]);

        $service = !empty($validated['service']) ? $validated['service'] : ($validated['service_requested'] ?? null);

        $lead = $site->leads()->create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'service' => $service,
            'appointment_date' => $validated['appointment_date'] ?? null,
            'appointment_time' => $validated['appointment_time'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'new',
        ]);

        $site->recordDailyStat('leads_count');

        // Send Instant Email Notification to Merchant / Site Owner
        try {
            $ownerEmail = $site->owner?->email ?? $site->email;
            if (!empty($ownerEmail)) {
                Mail::to($ownerEmail)->send(new NewLeadNotification($site, $lead));
            }
        } catch (\Throwable $e) {
            Log::warning("Could not dispatch lead email notification: " . $e->getMessage());
        }

        return back()->with('lead_success', "شكراً لك يا {$lead->name}! تم استلام طلبك بنجاح وسيتواصل معك فريق العمل قريباً.");
    }

    /**
     * Track WhatsApp Click and Redirect
     */
    public function trackWhatsapp($slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();

        $canBypass = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id);
        if (($site->isSuspended() || !$site->is_published) && !$canBypass) {
            return response()->view('themes.suspended', compact('site'));
        }

        $whatsappUrl = $site->whatsapp_url;
        if (empty($whatsappUrl)) {
            return redirect()->route('sites.show', $site->slug);
        }

        $site->increment('whatsapp_clicks');
        $site->recordDailyStat('whatsapp_clicks');

        return redirect()->away($whatsappUrl);
    }

    /**
     * Record WhatsApp click asynchronously (beacon) from direct wa.me / product links
     */
    public function trackWhatsappHit($slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();

        $canBypass = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id);
        if (($site->isSuspended() || !$site->is_published) && !$canBypass) {
            return response()->noContent(403);
        }

        if (!empty($site->clean_whatsapp)) {
            $site->increment('whatsapp_clicks');
            $site->recordDailyStat('whatsapp_clicks');
        }

        return response()->noContent();
    }

    /**
     * Dynamic sitemap.xml for SEO
     */
    public function sitemap()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;

        if ($tenant) {
            $urls = [
                ['loc' => $tenant->public_url, 'lastmod' => $tenant->updated_at?->toAtomString() ?? now()->toAtomString(), 'priority' => '1.0'],
            ];

            foreach ($tenant->publishedPages as $page) {
                $urls[] = [
                    'loc' => $page->url,
                    'lastmod' => $page->updated_at?->toAtomString() ?? now()->toAtomString(),
                    'priority' => '0.8',
                ];
            }
        } else {
            // Main platform sitemap
            $urls = [
                ['loc' => url('/'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0'],
                ['loc' => route('login'), 'lastmod' => now()->toAtomString(), 'priority' => '0.7'],
                ['loc' => route('register'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
            ];

            $publicSites = Site::where('is_published', true)
                ->where('subscription_status', 'active')
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->latest()
                ->take(500)
                ->get();
            foreach ($publicSites as $site) {
                $urls[] = [
                    'loc' => $site->public_url,
                    'lastmod' => $site->updated_at?->toAtomString() ?? now()->toAtomString(),
                    'priority' => '0.8',
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($u['loc']) . '</loc>';
            $xml .= '<lastmod>' . $u['lastmod'] . '</lastmod>';
            $xml .= '<priority>' . $u['priority'] . '</priority>';
            $xml .= '</url>';
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    /**
     * Dynamic robots.txt
     */
    public function robots()
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin\n";
        $content .= "Disallow: /dashboard\n";
        $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
