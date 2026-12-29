<?php

namespace App\Http\Controllers;

use App\Mail\NewLeadNotification;
use App\Mail\NewOrderNotification;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Page;
use App\Models\Site;
use App\Models\SiteDailyStat;
use App\Models\SiteTrafficSource;
use App\Models\User;
use App\Services\BusinessActivityManager;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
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

        $expiringCutoff = now()->addDays(7);
        $siteStats = Site::selectRaw("
            COUNT(*) as total_sites,
            SUM(CASE WHEN subscription_status = 'active' THEN 1 ELSE 0 END) as active_sites,
            SUM(CASE WHEN subscription_status IN ('suspended', 'expired') THEN 1 ELSE 0 END) as suspended_sites,
            COALESCE(SUM(views_count), 0) as total_views,
            SUM(CASE WHEN subscription_status = 'active' AND expires_at IS NOT NULL AND expires_at <= ? THEN 1 ELSE 0 END) as expiring_sites
        ", [$expiringCutoff])->first();

        $totalSites = (int) ($siteStats->total_sites ?? 0);
        $activeSites = (int) ($siteStats->active_sites ?? 0);
        $suspendedSites = (int) ($siteStats->suspended_sites ?? 0);
        $totalViews = (int) ($siteStats->total_views ?? 0);
        $expiringSites = (int) ($siteStats->expiring_sites ?? 0);
        $totalLeads = Lead::count();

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

        $themeBreakdown = Site::selectRaw('theme, COUNT(*) as total')
            ->groupBy('theme')
            ->orderByDesc('total')
            ->limit(4)
            ->get();

        return view('dashboard.index', compact(
            'sites', 'themes', 'activities',
            'totalSites', 'activeSites', 'suspendedSites',
            'totalViews', 'totalLeads', 'expiringSites',
            'platformDailySeries', 'views7d', 'leads7d', 'themeBreakdown'
        ));
    }

    /**
     * Show form to create new site
     */
    public function create(Request $request)
    {
        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        $users = User::orderBy('name')->get(['id', 'name', 'email', 'role']);
        $selectedActivity = $request->query('business_type', 'corporate');
        $selectedTheme = $request->query('theme', 'corporate');

        return view('dashboard.create', compact('themes', 'activities', 'users', 'selectedActivity', 'selectedTheme'));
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

        $reserved = ['www', 'admin', 'app', 'api', 'mail', 'localhost', '127', 'fakrtak', 'fekrty', 'refak', 'dashboard', 'login', 'register'];

        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'business_name' => 'required|string|max:255',
            'business_type' => ['nullable', 'string', 'max:50', Rule::in(array_keys(BusinessActivityManager::all()))],
            'slug' => ['nullable', 'string', 'max:100', Rule::notIn($reserved), 'unique:sites,slug', 'unique:sites,subdomain'],
            'subdomain' => ['nullable', 'string', 'max:100', Rule::notIn($reserved), 'unique:sites,subdomain', 'unique:sites,slug'],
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
        ], [
            'slug.unique' => 'هذا المعرّف (Slug) مستخدم بالفعل في موقع آخر.',
            'subdomain.unique' => 'هذا النطاق الفرعي مستخدم بالفعل في موقع آخر.',
            'slug.not_in' => 'هذا المعرّف محجوز للنظام، يرجى اختيار اسم آخر.',
            'subdomain.not_in' => 'هذا النطاق الفرعي محجوز للنظام، يرجى اختيار اسم آخر.',
        ]);

        if (array_key_exists('cta_url', $validated)) {
            $validated['cta_url'] = Site::sanitizeNavUrl($validated['cta_url']);
        }
        foreach (['logo', 'hero_image', 'about_image'] as $imgField) {
            if (!empty($validated[$imgField]) && preg_match('/^(javascript|data|vbscript):/i', trim((string) $validated[$imgField]))) {
                $validated[$imgField] = null;
            }
        }

        if (empty($validated['slug']) && empty($validated['subdomain'])) {
            $baseSlug = Str::slug($validated['business_name']);
            if (empty($baseSlug) || in_array($baseSlug, $reserved, true)) {
                $baseSlug = 'site-' . Str::lower(Str::random(5));
            }
            $slug = $baseSlug;
            $attempt = 0;
            while (Site::where('slug', $slug)->orWhere('subdomain', $slug)->exists()) {
                $attempt++;
                $slug = $baseSlug . '-' . ($attempt < 4 ? $attempt : Str::lower(Str::random(4)));
            }
            $validated['slug'] = $slug;
            $validated['subdomain'] = $slug;
        } else {
            $chosen = Str::slug((string) (($validated['slug'] ?? null) ?: ($validated['subdomain'] ?? '')));
            if (empty($chosen) || in_array($chosen, $reserved, true)) {
                $chosen = 'site-' . Str::lower(Str::random(5));
            }
            $validated['slug'] = !empty($validated['slug']) ? Str::slug($validated['slug']) : $chosen;
            $validated['subdomain'] = !empty($validated['subdomain']) ? Str::slug($validated['subdomain']) : $chosen;
        }

        if ($request->boolean('remove_logo')) {
            $validated['logo'] = null;
        }
        if ($request->hasFile('logo_file')) {
            $validated['logo'] = $request->file('logo_file')->store('uploads/logos', 'public');
        }
        if ($request->hasFile('favicon_file')) {
            $validated['favicon'] = $request->file('favicon_file')->store('uploads/favicons', 'public');
        }
        if ($request->hasFile('hero_image_file')) {
            $validated['hero_image'] = $request->file('hero_image_file')->store('uploads/heroes', 'public');
        }

        $themeInfo = ThemeManager::get($validated['theme']);
        if (empty($validated['primary_color'])) {
            $validated['primary_color'] = $themeInfo['primary_color'] ?? '#39176E';
        }
        if (empty($validated['secondary_color'])) {
            $validated['secondary_color'] = $themeInfo['secondary_color'] ?? '#FD6903';
        }

        $validated['is_published'] = true;
        $validated['subscription_status'] = 'active';
        $validated['plan'] = 'lifetime';

        // Parse Services
        $services = [];
        if ($request->has('services_titles')) {
            $titles = (array) $request->input('services_titles', []);
            $descs = (array) $request->input('services_descs', []);
            $prices = (array) $request->input('services_prices', []);
            foreach ($titles as $idx => $title) {
                $cleanTitle = trim((string) $title);
                if ($cleanTitle !== '') {
                    $services[] = [
                        'title' => $cleanTitle,
                        'description' => trim((string) ($descs[$idx] ?? '')),
                        'price' => trim((string) ($prices[$idx] ?? '')),
                        'icon' => 'fa-check-circle',
                    ];
                }
            }
        }
        $validated['services'] = !empty($services) ? $services : null;

        $site = DB::transaction(fn () => Site::create($validated));

        return redirect()->route('sites.index')->with('success', "تم إنشاء موقع \"{$site->business_name}\" بنجاح!");
    }

    /**
     * Show edit form
     */
    public function edit(Site $site)
    {
        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        $users = User::orderBy('name')->get(['id', 'name', 'email', 'role']);
        return view('dashboard.edit', compact('site', 'themes', 'activities', 'users'));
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

        $reserved = ['www', 'admin', 'app', 'api', 'mail', 'localhost', '127', 'fakrtak', 'fekrty', 'refak', 'dashboard', 'login', 'register'];

        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'business_name' => 'required|string|max:255',
            'business_type' => ['nullable', 'string', 'max:50', Rule::in(array_keys(BusinessActivityManager::all()))],
            'slug' => [
                'required', 'string', 'max:100',
                Rule::notIn($reserved),
                Rule::unique('sites', 'slug')->ignore($site->id),
                Rule::unique('sites', 'subdomain')->ignore($site->id),
            ],
            'subdomain' => [
                'nullable', 'string', 'max:100',
                Rule::notIn($reserved),
                Rule::unique('sites', 'subdomain')->ignore($site->id),
                Rule::unique('sites', 'slug')->ignore($site->id),
            ],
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

        if (array_key_exists('cta_url', $validated)) {
            $validated['cta_url'] = Site::sanitizeNavUrl($validated['cta_url']);
        }
        foreach (['logo', 'hero_image', 'about_image'] as $imgField) {
            if (!empty($validated[$imgField]) && preg_match('/^(javascript|data|vbscript):/i', trim((string) $validated[$imgField]))) {
                $validated[$imgField] = null;
            }
        }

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
            $normalizeSocial = static function (string $val): string {
                $val = trim($val);
                if ($val === '' || preg_match('/^(javascript|data|vbscript):/i', $val)) {
                    return '';
                }
                if (!preg_match('/^https?:\/\//i', $val)) {
                    return 'https://' . ltrim($val, '/');
                }
                return $val;
            };

            $validated['social_links'] = array_filter([
                'instagram' => $normalizeSocial((string) $request->input('social_instagram', '')),
                'snapchat' => $normalizeSocial((string) $request->input('social_snapchat', '')),
                'tiktok' => $normalizeSocial((string) $request->input('social_tiktok', '')),
                'twitter' => $normalizeSocial((string) $request->input('social_twitter', '')),
                'facebook' => $normalizeSocial((string) $request->input('social_facebook', '')),
                'linkedin' => $normalizeSocial((string) $request->input('social_linkedin', '')),
                'youtube' => $normalizeSocial((string) $request->input('social_youtube', '')),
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
     * Super Admin: Store Control Room
     */
    public function adminShow(Site $site)
    {
        $site->load([
            'owner',
            'products' => fn($q) => $q->latest()->take(15),
            'leads' => fn($q) => $q->latest()->take(15),
            'pages' => fn($q) => $q->latest(),
        ])->loadCount(['products', 'leads', 'pages', 'orders']);
        $site->products->each->setRelation('site', $site);

        $users = User::orderBy('name')->get(['id', 'name', 'email', 'role', 'is_active']);
        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();

        $startDate = now()->subDays(6)->toDateString();
        $statsMap = SiteDailyStat::where('site_id', $site->id)
            ->where('date', '>=', $startDate)
            ->get()
            ->keyBy(fn($row) => $row->date instanceof \DateTimeInterface ? $row->date->format('Y-m-d') : substr((string) $row->date, 0, 10));

        $dailySeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $row = $statsMap->get($date);
            $dailySeries[] = [
                'date' => $date,
                'label' => now()->subDays($i)->format('m/d'),
                'views' => (int) ($row->views ?? 0),
                'leads' => (int) ($row->leads_count ?? 0),
                'whatsapp' => (int) ($row->whatsapp_clicks ?? 0),
            ];
        }

        $views7d = array_sum(array_column($dailySeries, 'views'));
        $leads7d = array_sum(array_column($dailySeries, 'leads'));
        $whatsapp7d = array_sum(array_column($dailySeries, 'whatsapp'));

        $trafficSummary = SiteTrafficSource::where('site_id', $site->id)
            ->where('date', '>=', now()->subDays(29)->toDateString())
            ->selectRaw('source, SUM(visits) as total_visits, SUM(orders_count) as total_orders, SUM(leads_count) as total_leads, SUM(revenue) as total_revenue')
            ->groupBy('source')
            ->orderByDesc('total_visits')
            ->limit(6)
            ->get();

        $ordersRevenue = (float) $site->orders()->where('status', '!=', 'cancelled')->sum('total');

        return view('dashboard.show', compact(
            'site',
            'users',
            'themes',
            'activities',
            'dailySeries',
            'views7d',
            'leads7d',
            'whatsapp7d',
            'trafficSummary',
            'ordersRevenue'
        ));
    }

    /**
     * Super Admin: Update store permissions, owner assignment, status & internal notes
     */
    public function updateAdminControls(Request $request, Site $site)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'subscription_status' => 'required|string|in:active,suspended,expired',
            'suspension_reason' => 'nullable|string|max:255',
            'admin_notes' => 'nullable|string|max:5000',
        ]);

        $status = $validated['subscription_status'];
        $site->update([
            'user_id' => $validated['user_id'] ?? null,
            'subscription_status' => $status,
            'suspension_reason' => $status === 'active' ? null : ($validated['suspension_reason'] ?? null),
            'is_published' => $request->boolean('is_published'),
            'allow_custom_css' => $request->boolean('allow_custom_css'),
            'allow_custom_js' => $request->boolean('allow_custom_js'),
            'hide_platform_branding' => $request->boolean('hide_platform_branding'),
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.sites.show', $site)
            ->with('success', "تم تحديث إعدادات وضوابط متجر «{$site->business_name}» بنجاح.");
    }

    /**
     * Super Admin: Clone an existing store with its products and pages
     */
    public function cloneSite(Site $site)
    {
        $baseSlug = Str::slug($site->slug . '-copy') ?: ('site-' . rand(100, 9999));
        $slug = $baseSlug;
        $counter = 1;
        while (Site::where('slug', $slug)->orWhere('subdomain', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $clone = $site->replicate([
            'views_count',
            'whatsapp_clicks',
            'custom_domain',
            'admin_notes',
        ]);
        $clone->business_name = $site->business_name . ' (نسخة)';
        $clone->slug = $slug;
        $clone->subdomain = $slug;
        $clone->custom_domain = null;
        $clone->views_count = 0;
        $clone->whatsapp_clicks = 0;
        $clone->admin_notes = "تم استنساخ هذا المتجر من الموقع #{$site->id} ({$site->business_name}).";
        $clone->save();

        foreach ($site->products as $product) {
            $clonedProduct = $product->replicate();
            $clonedProduct->site_id = $clone->id;
            $clonedProduct->save();
        }

        foreach ($site->pages as $page) {
            $clonedPage = $page->replicate();
            $clonedPage->site_id = $clone->id;
            $clonedPage->save();
        }

        return redirect()
            ->route('admin.sites.show', $clone)
            ->with('success', "تم استنساخ متجر «{$site->business_name}» إلى «{$clone->business_name}» بنجاح!");
    }

    /**
     * Super Admin: Impersonate the owner of a store for technical support
     */
    public function impersonateOwner(Request $request, Site $site)
    {
        if (!$site->owner) {
            return back()->withErrors(['owner' => 'لا يوجد تاجر مرتبط بهذا المتجر حالياً؛ اربطه بمستخدم أولاً.']);
        }

        return app(AdminUserController::class)->impersonate($request, $site->owner);
    }

    /**
     * Public View of Client Site
     */
    public function show(Request $request, $slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->first();
        if (!$site && $slug === 'baantepa-demo') {
            $site = $this->ensureBaantepaDemoSite();
        } elseif (!$site && $slug === 'dental-demo') {
            $site = $this->ensureDentalDemoSite();
        } elseif (!$site && $slug === 'qafila-demo') {
            $site = $this->ensureQafilaDemoSite();
        } elseif (!$site && $slug === 'ayar-demo') {
            $site = $this->ensureAyarDemoSite();
        } elseif (!$site && $slug === 'ters-demo') {
            $site = $this->ensureTersDemoSite();
        } elseif (!$site && $slug === 'madar-demo') {
            $site = $this->ensureMadarDemoSite();
        } elseif (!$site && $slug === 'basma-demo') {
            $site = $this->ensureBasmaDemoSite();
        }
        if (!$site) {
            abort(404);
        }

        $canBypass = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id);
        if (($site->isSuspended() || !$site->is_published) && !$canBypass) {
            return response()->view('themes.suspended', compact('site'));
        }

        $attr = SiteTrafficSource::detectFromRequest($request);
        $utmSessionKey = 'site_utm_' . ($site->id ?: $site->slug);
        if (!session()->has($utmSessionKey) || $attr['has_explicit_utm']) {
            session()->put($utmSessionKey, [
                'source' => $attr['source'],
                'medium' => $attr['medium'],
                'campaign' => $attr['campaign'],
            ]);
        }
        $storedAttr = session()->get($utmSessionKey, $attr);

        $sessionKey = 'viewed_site_' . ($site->id ?: $site->slug);
        $utmTrackKey = 'utm_tracked_' . ($site->id ?: $site->slug);
        $utmSignature = ($storedAttr['source'] ?? 'direct') . '|' . ($storedAttr['campaign'] ?? '');

        if ($site->exists) {
            if (!session()->has($sessionKey)) {
                $site->increment('views_count');
                $site->recordDailyStat('views');
                session()->put($sessionKey, true);

                SiteTrafficSource::recordEvent(
                    $site->id,
                    $storedAttr['source'] ?? 'direct',
                    $storedAttr['campaign'] ?? '',
                    'visits',
                    0.0,
                    $storedAttr['medium'] ?? null
                );
                session()->put($utmTrackKey, $utmSignature);
            } elseif ($attr['has_explicit_utm'] && session()->get($utmTrackKey) !== $utmSignature) {
                SiteTrafficSource::recordEvent(
                    $site->id,
                    $attr['source'],
                    $attr['campaign'],
                    'visits',
                    0.0,
                    $attr['medium']
                );
                session()->put($utmTrackKey, $utmSignature);
            }
        }

        $site->load(['availableProducts', 'publishedPages']);
        $site->availableProducts->each->setRelation('site', $site);
        $viewName = ThemeManager::getView($site->theme);
        $allThemes = ThemeManager::all();

        return view($viewName, compact('site', 'allThemes'));
    }

    /**
     * Auto-provision the Baan Tepa demo site if visited before seeding production DB.
     */
    protected function ensureBaantepaDemoSite(): Site
    {
        $attributes = [
            'slug' => 'baantepa-demo',
            'subdomain' => 'baantepa-demo',
            'plan' => 'lifetime',
            'business_type' => 'restaurant',
            'theme' => 'baantepa',
            'business_name' => 'مطعم بان تيبا',
            'tagline' => 'طعام شهي. لحظات لا تُنسى.',
            'hero_badge' => 'من المزرعة إلى المائدة',
            'hero_description' => 'اكتشف النكهات الجريئة والمكونات الطازجة وتجارب الطعام الاستثنائية في أجواء دافئة ومفعمة بالحياة.',
            'hero_image' => null,
            'cta_text' => 'استكشف القائمة',
            'cta_url' => '#products',
            'about_title' => 'جذور في التقاليد، وإبداع لليوم',
            'about_text' => null,
            'primary_color' => '#D63C16',
            'secondary_color' => '#29251F',
            'font_family' => 'Cairo',
            'phone' => '+66 2 123 4567',
            'whatsapp' => '+6621234567',
            'email' => 'reservations@baantepa.com',
            'address' => '561 طريق رامخامهينج، هوا ماك، بانج كابي، بانكوك 10240',
            'working_hours' => 'الأربعاء – الأحد: 5:00 مساءً – 11:00 مساءً',
            'is_published' => true,
            'subscription_status' => 'active',
        ];

        $owner = User::where('role', 'tenant_owner')->first() ?? User::first();
        if (!$owner) {
            return new Site($attributes);
        }

        $site = Site::firstOrCreate(
            ['slug' => 'baantepa-demo'],
            array_merge($attributes, ['user_id' => $owner->id])
        );

        if ($site->products()->count() === 0) {
            $dishes = [
                ['كاري السلطعون المقرمش', 'الأطباق الرئيسية', 24, 'الأكثر طلباً', 'سلطعون أزرق مطهو في صلصة الكاري الأصفر بالكركم العطري وأوراق التنبول.', 'images/themes/baantepa/dish-crab-curry.png'],
                ['ساتاي الواغيو المشوي', 'المشويات', 28, 'اختيار الشيف', 'أسياخ لحم الواغيو المشوية على اللهب مع صلصة الفول السوداني المحمص والخيار المخلل.', 'images/themes/baantepa/dish-wagyu-satay.png'],
                ['سلطة الروبيان والبوملي', 'السلطات', 20, 'الأكثر طلباً', 'قطع البوملي الحلوة مع الروبيان النهري المشوي وجوز الهند المحمص وتتبيلة الليمون والفلفل.', 'images/themes/baantepa/dish-shrimp-pomelo.png'],
                ['تارت المانجو الذهبي', 'الحلويات', 20, 'شائع', 'مانجو نام دوك ماي الحلوة فوق أرز جوز الهند الدافئ مع حبوب المونج المقرمشة.', 'images/themes/baantepa/dish-mango-tart.png'],
            ];
            foreach ($dishes as $idx => $dish) {
                $site->products()->create([
                    'name' => $dish[0],
                    'category' => $dish[1],
                    'price' => $dish[2],
                    'badge' => $dish[3],
                    'description' => $dish[4],
                    'image' => $dish[5],
                    'is_available' => true,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        return $site;
    }

    /**
     * Auto-provision the SMILES Dental Studio demo site if visited before seeding production DB.
     */
    protected function ensureDentalDemoSite(): Site
    {
        $attributes = [
            'slug' => 'dental-demo',
            'subdomain' => 'dental-demo',
            'plan' => 'lifetime',
            'business_type' => 'medical',
            'theme' => 'dental',
            'business_name' => 'SMILES',
            'tagline' => 'ابتسامتك تبدأ من عناية تستحقها',
            'hero_badge' => 'عناية شاملة بالأسنان',
            'hero_description' => 'في SMILES، نقدم لك رعاية متكاملة لأسنانك تجمع بين الخبرة الطبية والتقنيات الحديثة، لنمنحك تجربة مريحة وابتسامة صحية تثق بها.',
            'hero_image' => null,
            'cta_text' => 'احجز استشارة',
            'cta_url' => '#reservation',
            'about_title' => 'أكثر من 15 عامًا من الخبرة،',
            'about_text' => 'يقدم فريقنا الخبرة والاهتمام بالتفاصيل ونهجًا يضع المريض أولًا في كل موعد.',
            'primary_color' => '#1565F5',
            'secondary_color' => '#041A46',
            'font_family' => 'Cairo',
            'phone' => '(555) 123-4567',
            'whatsapp' => '+966500123456',
            'email' => 'hello@smilesdental.com',
            'address' => 'حي العليا، طريق الملك فهد، الرياض',
            'working_hours' => 'من الاثنين إلى الجمعة: 8:00 ص – 6:00 م',
            'is_published' => true,
            'subscription_status' => 'active',
        ];

        $owner = User::where('role', 'tenant_owner')->first() ?? User::first();
        if (!$owner) {
            return new Site($attributes);
        }

        return Site::firstOrCreate(
            ['slug' => 'dental-demo'],
            array_merge($attributes, ['user_id' => $owner->id])
        );
    }

    /**
     * Auto-provision the Qafila Logistics 3D demo site if visited before seeding production DB.
     */
    protected function ensureQafilaDemoSite(): Site
    {
        $attributes = [
            'slug' => 'qafila-demo',
            'subdomain' => 'qafila-demo',
            'plan' => 'lifetime',
            'business_type' => 'services',
            'theme' => 'qafila',
            'business_name' => 'قافلة',
            'tagline' => 'شحنتك ماشية، وعينك عليها',
            'hero_badge' => 'شحن ولوجستيات 3D',
            'hero_description' => 'نقل وتخزين وتوصيل بين مدن المملكة، بسعر تعرفه قبل ما تطلب.',
            'hero_image' => null,
            'cta_text' => 'احسب السعر',
            'cta_url' => '#quote',
            'about_title' => 'من المستودع إلى الباب',
            'about_text' => 'نقل بري، تخزين وتجهيز، توصيل لباب العميل، وتخليص جمركي عبر شبكة مدن المملكة.',
            'primary_color' => '#6B34FF',
            'secondary_color' => '#12062B',
            'font_family' => 'Cairo',
            'phone' => '0550123456',
            'whatsapp' => '+966550123456',
            'email' => 'info@qafila-demo.com',
            'address' => 'الرياض — حي السلي اللوجستي',
            'working_hours' => 'السبت – الخميس: 8:00 ص – 8:00 م',
            'is_published' => true,
            'subscription_status' => 'active',
        ];

        $owner = User::where('role', 'tenant_owner')->first() ?? User::first();
        if (!$owner) {
            return new Site($attributes);
        }

        return Site::firstOrCreate(
            ['slug' => 'qafila-demo'],
            array_merge($attributes, ['user_id' => $owner->id])
        );
    }

    /**
     * Auto-provision the Ayar Car Service demo site if visited before seeding production DB.
     */
    protected function ensureAyarDemoSite(): Site
    {
        $attributes = [
            'slug' => 'ayar-demo',
            'subdomain' => 'ayar-demo',
            'plan' => 'lifetime',
            'business_type' => 'services',
            'theme' => 'ayar',
            'business_name' => 'عيار',
            'tagline' => 'عدّاد سيارتك يقول لك وش تحتاج',
            'hero_badge' => 'صيانة سيارات متكاملة',
            'hero_description' => 'اكتب قراءة العداد، ونطلع لك الصيانة المستحقة. بعدها احجز أقرب فرع في الوقت اللي يناسبك.',
            'hero_image' => null,
            'cta_text' => 'اقرأ عدّادي',
            'cta_url' => '#odo',
            'about_title' => 'خدمات نعرف لها عيارها',
            'about_text' => 'السعر والمدة قدامك قبل الحجز، وما نبدّل قطعة قبل ما تشوفها وتوافق على سعرها.',
            'primary_color' => '#0B3B3C',
            'secondary_color' => '#F2A900',
            'font_family' => 'Cairo',
            'phone' => '0550789123',
            'whatsapp' => '+966550789123',
            'email' => 'booking@ayar-demo.com',
            'address' => 'طريق الملك فهد، الرياض',
            'working_hours' => 'يومياً: 8:00 ص – 11:00 م',
            'is_published' => true,
            'subscription_status' => 'active',
        ];

        $owner = User::where('role', 'tenant_owner')->first() ?? User::first();
        if (!$owner) {
            return new Site($attributes);
        }

        return Site::firstOrCreate(
            ['slug' => 'ayar-demo'],
            array_merge($attributes, ['user_id' => $owner->id])
        );
    }

    /**
     * Auto-provision the Ters Auto Parts demo site if visited before seeding production DB.
     */
    protected function ensureTersDemoSite(): Site
    {
        $attributes = [
            'slug' => 'ters-demo',
            'subdomain' => 'ters-demo',
            'plan' => 'lifetime',
            'business_type' => 'retail',
            'theme' => 'ters',
            'business_name' => 'تِرس',
            'tagline' => 'فكّ السيارة، واختر قطعتك',
            'hero_badge' => 'قطع غيار أصلية',
            'hero_description' => 'مرّر لتحت وشوف طقم العجلة قطعة قطعة، بالاسم والسعر.',
            'hero_image' => null,
            'cta_text' => 'قطع سيارتي',
            'cta_url' => '#fit',
            'about_title' => 'من الرف إلى بابك',
            'about_text' => 'قطع غيار سيارات بأرقامها الصحيحة وأسعارها الواضحة.',
            'primary_color' => '#E1101F',
            'secondary_color' => '#3D0408',
            'font_family' => 'Cairo',
            'phone' => '0550998877',
            'whatsapp' => '+966550998877',
            'email' => 'orders@ters-demo.com',
            'address' => 'الصناعية القديمة، الرياض',
            'working_hours' => 'يومياً: 8:00 ص – 10:00 م',
            'is_published' => true,
            'subscription_status' => 'active',
        ];

        $owner = User::where('role', 'tenant_owner')->first() ?? User::first();
        if (!$owner) {
            return new Site($attributes);
        }

        return Site::firstOrCreate(
            ['slug' => 'ters-demo'],
            array_merge($attributes, ['user_id' => $owner->id])
        );
    }

    /**
     * Auto-provision the Madar Home Services demo site if visited before seeding production DB.
     */
    protected function ensureMadarDemoSite(): Site
    {
        $attributes = [
            'slug' => 'madar-demo',
            'subdomain' => 'madar-demo',
            'plan' => 'lifetime',
            'business_type' => 'services',
            'theme' => 'madar',
            'business_name' => 'مدار',
            'tagline' => 'بيتك مرتاح.',
            'hero_badge' => 'صيانة وتنظيف منزلي في مدينتك',
            'hero_description' => 'احجز فني موثوق في دقيقة، بسعر واضح قبل ما يوصلك.',
            'hero_image' => null,
            'cta_text' => 'احجز الآن',
            'cta_url' => '#book-now',
            'about_title' => 'ثلاث خطوات وخلصنا',
            'about_text' => 'خدمات صيانة وتنظيف منزلي، بفنيين موثوقين وأسعار معلنة.',
            'primary_color' => '#0F7A54',
            'secondary_color' => '#F4C95D',
            'font_family' => 'Cairo',
            'phone' => '9200 00000',
            'whatsapp' => '+966550112233',
            'email' => 'care@madar-demo.com',
            'address' => 'حي الورود، الرياض',
            'working_hours' => 'السبت إلى الخميس',
            'is_published' => true,
            'subscription_status' => 'active',
        ];

        $owner = User::where('role', 'tenant_owner')->first() ?? User::first();
        if (!$owner) {
            return new Site($attributes);
        }

        return Site::firstOrCreate(
            ['slug' => 'madar-demo'],
            array_merge($attributes, ['user_id' => $owner->id])
        );
    }

    /**
     * Auto-provision the Basma Dental Clinic demo site if visited before seeding production DB.
     */
    protected function ensureBasmaDemoSite(): Site
    {
        $attributes = [
            'slug' => 'basma-demo',
            'subdomain' => 'basma-demo',
            'plan' => 'lifetime',
            'business_type' => 'medical',
            'theme' => 'basma',
            'business_name' => 'بسمة',
            'tagline' => 'ابتسامتك تبدأ من خطة واضحة',
            'hero_badge' => 'عناية متخصصة بالأسنان',
            'hero_description' => 'كشف وتصوير رقمي، ثم خطة علاج مكتوبة بمراحلها وتكلفتها قبل ما نبدأ.',
            'hero_image' => null,
            'cta_text' => 'احجز',
            'cta_url' => '#book',
            'about_title' => 'زيارتك الأولى، خطوة بخطوة',
            'about_text' => 'كل خدمة تبدأ بكشف، وتستلم تكلفتها النهائية مكتوبة قبل الموافقة.',
            'primary_color' => '#04291F',
            'secondary_color' => '#FF7A66',
            'font_family' => 'Cairo',
            'phone' => '0110000000',
            'whatsapp' => '+966550445566',
            'email' => 'hello@basma-demo.com',
            'address' => 'طريق الملك عبدالله، الرياض',
            'working_hours' => 'السبت إلى الخميس، 10 صباحًا إلى 10 مساءً',
            'is_published' => true,
            'subscription_status' => 'active',
        ];

        $owner = User::where('role', 'tenant_owner')->first() ?? User::first();
        if (!$owner) {
            return new Site($attributes);
        }

        return Site::firstOrCreate(
            ['slug' => 'basma-demo'],
            array_merge($attributes, ['user_id' => $owner->id])
        );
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

        $page = $site->pages()
            ->where('slug', $page_slug)
            ->when(!$canBypass, fn ($q) => $q->where('is_published', true))
            ->firstOrFail();
        $site->load('publishedPages');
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
            if ($request->expectsJson()) {
                return response()->json([
                    'id' => 0,
                    'message' => 'شكراً لتواصلك معنا! تم استلام رسالتك بنجاح.',
                ]);
            }
            return back()->with('lead_success', 'شكراً لتواصلك معنا! تم استلام رسالتك بنجاح.');
        }

        if ($request->filled('car') && !$request->filled('name')) {
            $request->merge(['name' => trim((string) $request->input('car'))]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:100',
            'service' => 'nullable|string|max:255',
            'service_requested' => 'nullable|string|max:255',
            'from' => 'nullable|string|max:100',
            'to' => 'nullable|string|max:100',
            'kg' => 'nullable|numeric|min:1|max:500000',
            'type' => 'nullable|string|max:100',
            'estimated_price' => 'nullable|numeric|min:0',
            'car' => 'nullable|string|max:120',
            'branch' => 'nullable|string|max:120',
            'doctor' => 'nullable|string|max:120',
            'note' => 'nullable|string|max:500',
            'date' => 'nullable|date',
            'day' => 'nullable|date',
            'time' => 'nullable|string|max:80',
            'appointment_date' => 'nullable|date',
            'appointment_time' => 'nullable|string|max:50',
            'message' => 'nullable|string|max:2000',
        ]);

        $service = !empty($validated['service']) ? $validated['service'] : ($validated['service_requested'] ?? null);
        if (empty($service) && !empty($validated['from']) && !empty($validated['to'])) {
            $weightPart = !empty($validated['kg']) ? " ({$validated['kg']} كجم" . (!empty($validated['type']) ? " - {$validated['type']}" : '') . ')' : '';
            $pricePart = isset($validated['estimated_price']) && $validated['estimated_price'] !== '' ? " | السعر التقديري: {$validated['estimated_price']} ر.س" : '';
            $service = "شحن: {$validated['from']} ← {$validated['to']}{$weightPart}{$pricePart}";
        }
        $appointmentDate = $validated['appointment_date'] ?? ($validated['day'] ?? ($validated['date'] ?? null));
        $appointmentTime = $validated['appointment_time'] ?? ($validated['time'] ?? null);
        $leadMessage = $validated['message'] ?? null;
        if (empty($leadMessage) && (!empty($validated['car']) || !empty($validated['branch']) || !empty($validated['doctor']) || !empty($validated['note']))) {
            $leadMessage = trim(implode(' — ', array_filter([
                !empty($validated['car']) ? 'السيارة: ' . $validated['car'] : null,
                !empty($validated['branch']) ? 'الفرع: ' . $validated['branch'] : null,
                !empty($validated['doctor']) ? 'الطبيب: ' . $validated['doctor'] : null,
                !empty($validated['note']) ? $validated['note'] : null,
            ])));
        }
        $utm = session()->get('site_utm_' . $site->id) ?? SiteTrafficSource::detectFromRequest($request);

        $lead = $site->leads()->create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'service' => $service,
            'appointment_date' => $appointmentDate,
            'appointment_time' => $appointmentTime,
            'message' => $leadMessage,
            'status' => 'new',
            'utm_source' => $utm['source'] ?? 'direct',
            'utm_campaign' => $utm['campaign'] ?? '',
        ]);

        $site->recordDailyStat('leads_count');
        SiteTrafficSource::recordEvent(
            $site->id,
            $utm['source'] ?? 'direct',
            $utm['campaign'] ?? '',
            'leads_count',
            0.0,
            $utm['medium'] ?? null
        );

        // Send Instant Email Notification to Merchant / Site Owner
        try {
            $ownerEmail = $site->owner?->email ?? $site->email;
            if (!empty($ownerEmail)) {
                Mail::to($ownerEmail)->send(new NewLeadNotification($site, $lead));
            }
        } catch (\Throwable $e) {
            Log::warning("Could not dispatch lead email notification: " . $e->getMessage());
        }

        if ($request->expectsJson()) {
            $waDigits = preg_replace('/\D/', '', (string) ($site->whatsapp ?: $site->phone ?: ''));
            $waText = rawurlencode("السلام عليكم، أرغب بتأكيد الطلب رقم {$lead->id}" . ($lead->service ? ": {$lead->service}" : ''));
            return response()->json([
                'success' => true,
                'id' => $lead->id,
                'data' => ['ref' => $lead->id],
                'message' => "شكراً لك يا {$lead->name}! تم استلام طلبك بنجاح وسيتواصل معك فريق العمل قريباً.",
                'whatsapp' => $waDigits ? "https://wa.me/{$waDigits}?text={$waText}" : null,
            ], 201);
        }

        return back()->with('lead_success', "شكراً لك يا {$lead->name}! تم استلام طلبك بنجاح وسيتواصل معك فريق العمل قريباً.");
    }

    /**
     * Store Smart Cart Order into Database (server-calculated prices, coupons & delivery + UTM attribution)
     */
    public function storeOrder(Request $request, $slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();

        $canBypass = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id);
        if (($site->isSuspended() || !$site->is_published) && !$canBypass) {
            return response()->json(['message' => 'هذا الموقع متوقف حالياً عن استقبال الطلبات.'], 403);
        }

        $validated = $request->validate([
            'items' => 'required|array|min:1|max:50',
            'items.*.id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1|max:99',
            'coupon_code' => 'nullable|string|max:50',
            'customer_name' => 'nullable|string|max:150',
            'customer_phone' => 'nullable|string|max:50',
            'customer_address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        $requestedItems = collect($validated['items']);
        $products = $site->availableProducts()
            ->whereIn('id', $requestedItems->pluck('id')->unique()->all())
            ->get()
            ->keyBy('id');

        $orderItems = [];
        $subtotal = 0.0;
        foreach ($requestedItems as $row) {
            $product = $products->get((int) $row['id']);
            if (!$product) {
                continue;
            }
            $qty = max(1, min(99, (int) $row['qty']));
            $unitPrice = max(0.0, (float) $product->effective_price);
            $lineTotal = round($unitPrice * $qty, 2);
            $subtotal += $lineTotal;
            $orderItems[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $unitPrice,
                'qty' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        if (empty($orderItems)) {
            return response()->json(['message' => 'المنتجات المحددة غير متوفرة حالياً.'], 422);
        }

        $commerce = $site->effective_commerce;
        $appliedCouponCode = null;
        $discountAmount = 0.0;
        $rawCoupon = strtoupper(trim((string) ($validated['coupon_code'] ?? '')));

        if ($rawCoupon !== '') {
            foreach ($commerce['coupons'] as $cp) {
                if (($cp['active'] ?? true) && $cp['code'] === $rawCoupon) {
                    $appliedCouponCode = $cp['code'];
                    if ($cp['type'] === 'percent') {
                        $discountAmount = round($subtotal * ($cp['value'] / 100), 2);
                    } else {
                        $discountAmount = round(min($subtotal, (float) $cp['value']), 2);
                    }
                    break;
                }
            }
        }

        $afterDiscount = max(0.0, round($subtotal - $discountAmount, 2));
        $deliveryFee = 0.0;
        if ($commerce['cart_enabled']) {
            $freeOver = $commerce['free_delivery_over'];
            $deliveryFee = ($freeOver !== null && $afterDiscount >= $freeOver)
                ? 0.0
                : (float) $commerce['delivery_fee'];
        }

        $total = round($afterDiscount + $deliveryFee, 2);
        $utm = session()->get('site_utm_' . $site->id) ?? SiteTrafficSource::detectFromRequest($request);
        $orderNumber = 'RFK-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));

        $order = $site->orders()->create([
            'order_number' => $orderNumber,
            'customer_name' => isset($validated['customer_name']) ? trim($validated['customer_name']) ?: null : null,
            'customer_phone' => isset($validated['customer_phone']) ? trim($validated['customer_phone']) ?: null : null,
            'customer_address' => isset($validated['customer_address']) ? trim($validated['customer_address']) ?: null : null,
            'items' => $orderItems,
            'subtotal' => round($subtotal, 2),
            'discount_amount' => $discountAmount,
            'delivery_fee' => round($deliveryFee, 2),
            'total' => $total,
            'currency' => $commerce['currency'] ?? 'ر.س',
            'coupon_code' => $appliedCouponCode,
            'utm_source' => $utm['source'] ?? 'direct',
            'utm_campaign' => $utm['campaign'] ?? '',
            'status' => 'new',
            'notes' => isset($validated['notes']) ? trim($validated['notes']) ?: null : null,
        ]);

        SiteTrafficSource::recordEvent(
            $site->id,
            $utm['source'] ?? 'direct',
            $utm['campaign'] ?? '',
            'orders_count',
            $total,
            $utm['medium'] ?? null
        );

        try {
            $ownerEmail = $site->owner?->email ?? $site->email;
            if (!empty($ownerEmail)) {
                Mail::to($ownerEmail)->send(new NewOrderNotification($site, $order));
            }
        } catch (\Throwable $e) {
            Log::warning("Could not dispatch order email notification: " . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'subtotal' => $order->subtotal,
            'discount_amount' => $order->discount_amount,
            'delivery_fee' => $order->delivery_fee,
            'total' => $order->total,
            'currency' => $order->currency,
        ], 201);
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
     * Build XML sitemap response from URL entries
     */
    protected function buildSitemapResponse(array $urls)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8') . '</loc>';
            $xml .= '<lastmod>' . $u['lastmod'] . '</lastmod>';
            $xml .= '<priority>' . $u['priority'] . '</priority>';
            $xml .= '</url>';
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    /**
     * Collect SEO URLs for a specific tenant site
     */
    protected function collectSiteSitemapUrls(Site $site): array
    {
        if (!$site->isSeoIndexable()) {
            return [];
        }

        $urls = [
            [
                'loc' => $site->public_url,
                'lastmod' => $site->updated_at?->toAtomString() ?? now()->toAtomString(),
                'priority' => '1.0',
            ],
        ];

        foreach ($site->publishedPages()->get() as $page) {
            $urls[] = [
                'loc' => $page->url,
                'lastmod' => $page->updated_at?->toAtomString() ?? now()->toAtomString(),
                'priority' => '0.8',
            ];
        }

        return $urls;
    }

    /**
     * Dynamic sitemap.xml for SEO (platform or active subdomain/custom-domain tenant)
     */
    public function sitemap()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;

        if ($tenant) {
            return $this->buildSitemapResponse($this->collectSiteSitemapUrls($tenant));
        }

        $xml = Cache::remember('platform_sitemap_xml', 600, function () {
            $urls = [
                ['loc' => url('/'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0'],
                ['loc' => route('register'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
                ['loc' => route('login'), 'lastmod' => now()->toAtomString(), 'priority' => '0.7'],
            ];

            $publicSites = Site::with('publishedPages')
                ->where('is_published', true)
                ->where('subscription_status', 'active')
                ->where(function ($q) {
                    $q->whereNull('seo_indexable')->orWhere('seo_indexable', true);
                })
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->latest()
                ->take(500)
                ->get();

            foreach ($publicSites as $site) {
                foreach ($this->collectSiteSitemapUrls($site) as $entry) {
                    $urls[] = $entry;
                }
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>';
            $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            foreach ($urls as $u) {
                $out .= '<url>';
                $out .= '<loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8') . '</loc>';
                $out .= '<lastmod>' . $u['lastmod'] . '</lastmod>';
                $out .= '<priority>' . $u['priority'] . '</priority>';
                $out .= '</url>';
            }
            $out .= '</urlset>';

            return $out;
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    /**
     * Dedicated XML Sitemap for path-based subscriber site (/site/{slug}/sitemap.xml)
     */
    public function siteSitemap(string $slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();

        return $this->buildSitemapResponse($this->collectSiteSitemapUrls($site));
    }

    /**
     * Dedicated robots.txt for path-based subscriber site (/site/{slug}/robots.txt)
     */
    public function siteRobots(string $slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();

        $content = "User-agent: *\n";
        if ($site->isSeoIndexable()) {
            $content .= "Allow: /\n";
            $content .= "Sitemap: " . $site->sitemap_url . "\n";
        } else {
            $content .= "Disallow: /\n";
        }

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }

    /**
     * Dynamic robots.txt
     */
    public function robots()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;

        $content = "User-agent: *\n";
        if ($tenant && !$tenant->isSeoIndexable()) {
            $content .= "Disallow: /\n";
            return response($content, 200, ['Content-Type' => 'text/plain']);
        }

        $content .= "Allow: /\n";
        $content .= "Disallow: /admin\n";
        $content .= "Disallow: /dashboard\n";
        if (!$tenant) {
            $content .= "Disallow: /home-old\n";
        }
        $content .= "Sitemap: " . ($tenant ? $tenant->sitemap_url : url('/sitemap.xml')) . "\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }

    /**
     * Build clean Markdown llms.txt profile for a tenant site
     */
    protected function formatSiteLlmsMarkdown(Site $site): string
    {
        $lines = [
            "# {$site->business_name}",
            "",
            "> {$site->effective_og_description}",
            "",
            "- Website: {$site->public_url}",
            "- Category: {$site->business_type_name}",
        ];

        if (!empty($site->phone)) {
            $lines[] = "- Phone: {$site->phone}";
        }
        if (!empty($site->whatsapp)) {
            $lines[] = "- WhatsApp: {$site->whatsapp}";
        }
        if (!empty($site->address)) {
            $lines[] = "- Address: {$site->address}";
        }
        if (!empty($site->working_hours)) {
            $lines[] = "- Hours: {$site->working_hours}";
        }

        $products = $site->availableProducts()->take(25)->get();
        if ($products->isNotEmpty()) {
            $lines[] = "";
            $lines[] = "## Products & Offerings";
            foreach ($products as $prod) {
                $price = number_format((float) ($prod->effective_price ?? $prod->price ?? 0), 0);
                $lines[] = "- {$prod->name} ({$price} SAR)" . (!empty($prod->description) ? ": {$prod->description}" : '');
            }
        }

        $pages = $site->publishedPages()->get();
        if ($pages->isNotEmpty()) {
            $lines[] = "";
            $lines[] = "## Policies & Pages";
            foreach ($pages as $pg) {
                $lines[] = "- [{$pg->title}]({$pg->url})";
            }
        }

        return implode("\n", $lines) . "\n";
    }

    /**
     * Dedicated /llms.txt for AI crawlers (Platform or Tenant Host)
     */
    public function llms()
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
        if ($tenant) {
            return response($this->formatSiteLlmsMarkdown($tenant), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
        }

        $lines = [
            "# Refak | منصة رفاق",
            "",
            "> منصة عربية متكاملة لإنشاء وإطلاق المواقع التجارية والقوالب الجاهزة مع ربط الواتساب وتهيئة محركات البحث بدون برمجة.",
            "",
            "## Main Links",
            "- [Home](" . url('/') . ")",
            "- [Create Site](" . route('register') . ")",
            "- [Sitemap](" . url('/sitemap.xml') . ")",
            "",
            "## Featured Published Sites",
        ];

        $publicSites = Site::where('is_published', true)
            ->where('subscription_status', 'active')
            ->where(function ($q) {
                $q->whereNull('seo_indexable')->orWhere('seo_indexable', true);
            })
            ->latest()
            ->take(50)
            ->get();

        foreach ($publicSites as $s) {
            $lines[] = "- [{$s->business_name}]({$s->public_url}) — {$s->business_type_name}";
        }

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * Per-site /site/{slug}/llms.txt
     */
    public function siteLlms(string $slug)
    {
        $site = Site::where('slug', $slug)->orWhere('subdomain', $slug)->firstOrFail();

        return response($this->formatSiteLlmsMarkdown($site), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
