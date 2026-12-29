<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Site;
use App\Models\SiteTrafficSource;
use App\Services\AICopywriterService;
use App\Services\BusinessActivityManager;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortalController extends Controller
{
    /**
     * Resolve the active store for the authenticated merchant (supports multi-store switching)
     */
    protected function currentSite(): ?Site
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        $activeId = session('active_tenant_site_id');
        if ($activeId) {
            $selected = $user->sites()->where('id', $activeId)->first();
            if ($selected) {
                return $selected;
            }
            session()->forget('active_tenant_site_id');
        }

        return $user->site()->first();
    }

    /**
     * Switch active store in multi-store merchant session
     */
    public function switchSite(Request $request)
    {
        $validated = $request->validate([
            'site_id' => 'required|integer',
        ]);

        $target = Auth::user()->sites()->where('id', $validated['site_id'])->firstOrFail();
        session(['active_tenant_site_id' => $target->id]);

        return back()->with('success', "تم التبديل إلى متجر «{$target->business_name}».");
    }

    /**
     * Tenant Client Dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $site = $this->currentSite();
        $userSites = $user->sites()->orderBy('business_name')->get(['id', 'business_name', 'slug']);
        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        $leadStatusFilter = $request->query('lead_status', 'all');
        $leadSearch = trim((string) $request->query('lead_search', ''));
        $orderStatusFilter = $request->query('order_status', 'all');
        $orderSearch = trim((string) $request->query('order_search', ''));

        if ($site) {
            $site->loadMissing('publishedPages');
            $leadsQuery = $site->leads();
            if (in_array($leadStatusFilter, ['new', 'contacted', 'completed', 'cancelled'], true)) {
                $leadsQuery->where('status', $leadStatusFilter);
            }
            if ($leadSearch !== '') {
                $leadsQuery->where(function ($q) use ($leadSearch) {
                    $q->where('name', 'like', "%{$leadSearch}%")
                        ->orWhere('phone', 'like', "%{$leadSearch}%")
                        ->orWhere('email', 'like', "%{$leadSearch}%")
                        ->orWhere('service', 'like', "%{$leadSearch}%")
                        ->orWhere('message', 'like', "%{$leadSearch}%");
                });
            }
            $leads = $leadsQuery->paginate(10)->withQueryString();
            $recentLeads = ($leadStatusFilter === 'all' && $leadSearch === '' && $leads->currentPage() === 1)
                ? $leads->getCollection()->take(5)
                : $site->leads()->limit(5)->get();

            $ordersQuery = $site->orders();
            if (array_key_exists($orderStatusFilter, Order::STATUSES)) {
                $ordersQuery->where('status', $orderStatusFilter);
            }
            if ($orderSearch !== '') {
                $ordersQuery->where(function ($q) use ($orderSearch) {
                    $q->where('order_number', 'like', "%{$orderSearch}%")
                        ->orWhere('customer_name', 'like', "%{$orderSearch}%")
                        ->orWhere('customer_phone', 'like', "%{$orderSearch}%")
                        ->orWhere('coupon_code', 'like', "%{$orderSearch}%");
                });
            }
            $orders = $ordersQuery->paginate(15, ['*'], 'orders_page')->withQueryString();
        } else {
            $leads = collect();
            $recentLeads = collect();
            $orders = collect();
        }

        $pages = $site ? $site->pages()->latest()->get() : collect();
        $products = $site ? $site->products : collect();
        if ($site && $products->isNotEmpty()) {
            $products->each->setRelation('site', $site);
        }

        $rawLeadCounts = $site
            ? $site->leads()->reorder()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status')
            : collect();
        $newLeadsCount = (int) ($rawLeadCounts['new'] ?? 0);
        $contactedLeadsCount = (int) ($rawLeadCounts['contacted'] ?? 0);
        $completedLeadsCount = (int) ($rawLeadCounts['completed'] ?? 0);
        $cancelledLeadsCount = (int) ($rawLeadCounts['cancelled'] ?? 0);
        $totalLeadsCount = $site ? (int) $rawLeadCounts->sum() : 0;
        $leadStatusCounts = [
            'all' => $totalLeadsCount,
            'new' => $newLeadsCount,
            'contacted' => $contactedLeadsCount,
            'completed' => $completedLeadsCount,
            'cancelled' => $cancelledLeadsCount,
        ];

        $rawOrderStats = $site
            ? $site->orders()->reorder()->selectRaw('status, COUNT(*) as total_count, COALESCE(SUM(total), 0) as total_sum')->groupBy('status')->get()->keyBy('status')
            : collect();
        $newOrdersCount = (int) ($rawOrderStats->get('new')->total_count ?? 0);
        $confirmedOrdersCount = (int) ($rawOrderStats->get('confirmed')->total_count ?? 0);
        $preparingOrdersCount = (int) ($rawOrderStats->get('preparing')->total_count ?? 0);
        $deliveredOrdersCount = (int) ($rawOrderStats->get('delivered')->total_count ?? 0);
        $cancelledOrdersCount = (int) ($rawOrderStats->get('cancelled')->total_count ?? 0);
        $totalOrdersCount = $newOrdersCount + $confirmedOrdersCount + $preparingOrdersCount + $deliveredOrdersCount + $cancelledOrdersCount;
        $orderStatusCounts = [
            'all' => $totalOrdersCount,
            'new' => $newOrdersCount,
            'confirmed' => $confirmedOrdersCount,
            'preparing' => $preparingOrdersCount,
            'delivered' => $deliveredOrdersCount,
            'cancelled' => $cancelledOrdersCount,
        ];
        $ordersRevenue = round((float) $rawOrderStats->toBase()->filter(fn ($row, $status) => $status !== 'cancelled')->sum('total_sum'), 2);
        $activeOrdersCount = max(0, $totalOrdersCount - $cancelledOrdersCount);
        $avgOrderValue = $activeOrdersCount > 0 ? round($ordersRevenue / $activeOrdersCount, 2) : 0.0;

        // 14-Day Daily Analytics Series, Top Requested Services & 30-Day UTM Traffic Sources
        $dailySeries = [];
        $topServices = collect();
        $trafficSources = collect();
        $topCampaigns = collect();
        $trafficTotalVisits = 0;
        if ($site) {
            $startDate = now()->subDays(13)->toDateString();
            $statsByDate = $site->dailyStats()
                ->where('date', '>=', $startDate)
                ->get()
                ->keyBy(fn ($row) => substr((string) $row->date, 0, 10));

            for ($i = 13; $i >= 0; $i--) {
                $d = now()->subDays($i);
                $key = $d->toDateString();
                $row = $statsByDate->get($key);
                $dailySeries[] = [
                    'date' => $key,
                    'label' => $d->format('m/d'),
                    'views' => (int) ($row->views ?? 0),
                    'whatsapp_clicks' => (int) ($row->whatsapp_clicks ?? 0),
                    'leads_count' => (int) ($row->leads_count ?? 0),
                ];
            }

            $topServices = $site->leads()
                ->whereNotNull('service')
                ->where('service', '!=', '')
                ->selectRaw('service, COUNT(*) as total')
                ->groupBy('service')
                ->orderByDesc('total')
                ->limit(5)
                ->get();

            $utmStart = now()->subDays(29)->toDateString();
            $trafficSources = SiteTrafficSource::where('site_id', $site->id)
                ->where('date', '>=', $utmStart)
                ->selectRaw('source, SUM(visits) as visits, SUM(orders_count) as orders_count, SUM(leads_count) as leads_count, SUM(revenue) as revenue')
                ->groupBy('source')
                ->orderByDesc('visits')
                ->limit(8)
                ->get();
            $trafficTotalVisits = (int) $trafficSources->sum('visits');

            $topCampaigns = SiteTrafficSource::where('site_id', $site->id)
                ->where('date', '>=', $utmStart)
                ->where('campaign', '!=', '')
                ->selectRaw('campaign, source, SUM(visits) as visits, SUM(orders_count) as orders_count, SUM(leads_count) as leads_count, SUM(revenue) as revenue')
                ->groupBy('campaign', 'source')
                ->orderByDesc('visits')
                ->limit(5)
                ->get();
        }

        return view('tenant.dashboard', compact(
            'user', 'site', 'userSites', 'themes', 'activities',
            'leads', 'recentLeads', 'pages', 'products',
            'totalLeadsCount', 'newLeadsCount', 'leadStatusCounts',
            'leadStatusFilter', 'leadSearch',
            'orders', 'totalOrdersCount', 'newOrdersCount', 'orderStatusCounts',
            'orderStatusFilter', 'orderSearch', 'ordersRevenue', 'avgOrderValue',
            'dailySeries', 'topServices',
            'trafficSources', 'topCampaigns', 'trafficTotalVisits'
        ));
    }

    /**
     * Visual Website Editor Studio (تصميم المتجر)
     */
    public function editor()
    {
        $user = Auth::user();
        $site = $this->currentSite();

        if (!$site) {
            return redirect()->route('tenant.dashboard')->with('error', 'يرجى تدشين المتجر أولاً.');
        }

        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        $currentTheme = ThemeManager::get($site->theme);
        $products = $site->products;
        $products->each->setRelation('site', $site);
        $customSections = $site->custom_sections;

        return view('tenant.editor', compact('user', 'site', 'themes', 'activities', 'currentTheme', 'products', 'customSections'));
    }

    /**
     * Update Tenant's site details (Branding, Pixels, Favicon, Social, Contact, Maps)
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $site = $this->currentSite();

        if ($site) {
            if (!$request->filled('business_name')) {
                $request->merge(['business_name' => $site->business_name]);
            }
            if (!$request->filled('subdomain')) {
                $request->merge(['subdomain' => $site->subdomain ?? $site->slug]);
            } else {
                $normalizedSub = Str::slug((string) $request->input('subdomain'));
                $request->merge(['subdomain' => $normalizedSub]);
            }
            if (!$request->filled('theme')) {
                $request->merge(['theme' => $site->theme]);
            }
        }

        if (!$site) {
            if ($request->filled('subdomain')) {
                $request->merge(['subdomain' => Str::slug((string) $request->input('subdomain'))]);
            }

            $validated = $request->validate([
                'business_name' => 'required|string|max:255',
                'business_type' => ['nullable', 'string', 'max:50', Rule::in(array_keys(BusinessActivityManager::all()))],
                'subdomain' => 'nullable|string|max:100|unique:sites,subdomain|unique:sites,slug',
                'theme' => ['required', 'string', Rule::in(array_keys(ThemeManager::all()))],
                'phone' => 'nullable|string|max:50',
                'whatsapp' => 'nullable|string|max:50',
            ]);

            $subdomain = $validated['subdomain'] ?: Str::slug($validated['business_name']);
            if (empty($subdomain) || Site::where('slug', $subdomain)->orWhere('subdomain', $subdomain)->exists()) {
                $subdomain = 'site-' . rand(100, 9999);
            }

            $site = Site::create([
                'user_id' => $user->id,
                'business_name' => $validated['business_name'],
                'business_type' => $validated['business_type'] ?? 'general',
                'slug' => $subdomain,
                'subdomain' => $subdomain,
                'theme' => $validated['theme'],
                'phone' => $validated['phone'] ?? null,
                'whatsapp' => $validated['whatsapp'] ?? null,
                'subscription_status' => 'active',
                'plan' => 'lifetime',
                'expires_at' => null,
            ]);

            return redirect()->route('tenant.dashboard')->with('success', 'تم إنشاء موقعك بنجاح!');
        }

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'business_type' => ['nullable', 'string', 'max:50', Rule::in(array_keys(BusinessActivityManager::all()))],
            'subdomain' => [
                'required',
                'string',
                'max:100',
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
            'about_text' => 'nullable|string|max:5000',
            'about_image' => 'nullable|string|max:1000',
            'about_image_file' => 'nullable|image|max:5120',
            'logo' => 'nullable|string|max:1000',
            'logo_file' => 'nullable|image|max:3072',
            'footer_logo' => 'nullable|string|max:1000',
            'footer_logo_file' => 'nullable|image|max:3072',
            'favicon_file' => 'nullable|image|max:1024',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'font_family' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string|max:255',
            'working_hours' => 'nullable|string|max:100',
            'map_iframe' => 'nullable|string|max:2000',
            // Ad Pixels
            'meta_pixel_id' => 'nullable|string|max:100',
            'snapchat_pixel_id' => 'nullable|string|max:100',
            'tiktok_pixel_id' => 'nullable|string|max:100',
            'google_analytics_id' => 'nullable|string|max:100',
            // WhatsApp / OpenGraph Social Preview & SEO
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
            'og_image_file' => 'nullable|image|max:5120',
            'seo_keywords' => 'nullable|string|max:500',
            'google_site_verification' => 'nullable|string|max:255',
            'seo_indexable' => 'nullable|boolean',
            // Gallery files
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|max:5120',
            'partners_logo_files' => 'nullable|array',
            'partners_logo_files.*' => 'nullable|image|max:3072',
        ]);

        $validated['slug'] = $validated['subdomain'];

        // Sanitize URL-like fields against javascript:/data: schemes
        if (array_key_exists('cta_url', $validated)) {
            $validated['cta_url'] = Site::sanitizeNavUrl($validated['cta_url']);
        }
        foreach (['logo', 'footer_logo', 'hero_image', 'about_image'] as $imgField) {
            if (!empty($validated[$imgField])) {
                $rawImg = trim((string) $validated[$imgField]);
                if (preg_match('/^(javascript|data|vbscript):/i', $rawImg)) {
                    $validated[$imgField] = null;
                }
            }
        }

        if (!empty($validated['custom_domain'])) {
            $validated['custom_domain'] = strtolower(trim(preg_replace('#^https?://#', '', $validated['custom_domain'])));
        }

        // Sanitize pixel IDs to alphanumeric, dashes, and underscores only
        foreach (['meta_pixel_id', 'snapchat_pixel_id', 'tiktok_pixel_id', 'google_analytics_id'] as $px) {
            if (array_key_exists($px, $validated) && $validated[$px] !== null) {
                $cleaned = preg_replace('/[^A-Za-z0-9_-]/', '', trim($validated[$px]));
                $validated[$px] = $cleaned !== '' ? $cleaned : null;
            }
        }

        // Normalize Google Search Console verification token (accept either raw token or pasted <meta> tag)
        if (array_key_exists('google_site_verification', $validated)) {
            $rawGsc = trim((string) ($validated['google_site_verification'] ?? ''));
            if (preg_match('/content=["\']([^"\']+)["\']/i', $rawGsc, $m)) {
                $rawGsc = trim($m[1]);
            }
            $rawGsc = preg_replace('/[^A-Za-z0-9_-]/', '', $rawGsc);
            $validated['google_site_verification'] = $rawGsc !== '' ? $rawGsc : null;
        }

        if ($request->has('has_seo_settings')) {
            $validated['seo_indexable'] = $request->boolean('seo_indexable');
        }

        // File uploads (delete old local files when replaced or explicitly removed)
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

        if ($request->hasFile('about_image_file')) {
            Site::deleteLocalAsset($site->about_image);
            $path = $request->file('about_image_file')->store('uploads/about', 'public');
            $validated['about_image'] = $path;
        }

        if ($request->hasFile('og_image_file')) {
            Site::deleteLocalAsset($site->og_image);
            $path = $request->file('og_image_file')->store('uploads/og', 'public');
            $validated['og_image'] = $path;
        }

        // Handle Multi-Photo Gallery Upload
        if ($request->hasFile('gallery_files')) {
            $currentGallery = is_array($site->gallery) ? $site->gallery : [];
            foreach ($request->file('gallery_files') as $gFile) {
                $path = $gFile->store('uploads/galleries/' . $site->id, 'public');
                $currentGallery[] = [
                    'path' => $path,
                    'caption' => null,
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
            $validated['gallery'] = $currentGallery;
        }

        // Handle Section Visibility Toggles
        if ($request->has('has_section_toggles')) {
            $existingToggles = is_array($site->section_toggles) ? $site->section_toggles : [];
            $validated['section_toggles'] = array_merge($existingToggles, [
                'partners' => $request->boolean('toggle_partners'),
                'about' => $request->boolean('toggle_about'),
                'stats' => $request->boolean('toggle_stats'),
                'features' => $request->boolean('toggle_features'),
                'countdown' => $request->boolean('toggle_countdown'),
                'services' => $request->boolean('toggle_services'),
                'process' => $request->boolean('toggle_process'),
                'gallery' => $request->boolean('toggle_gallery'),
                'testimonials' => $request->boolean('toggle_testimonials'),
                'faq' => $request->boolean('toggle_faq'),
                'cta' => $request->boolean('toggle_cta'),
                'contact_form' => $request->boolean('toggle_contact_form'),
                'map' => $request->boolean('toggle_map'),
            ]);
        }

        // Handle Custom Fields (Announcement Bar & Extra Sections Content)
        $currentCustom = is_array($site->custom_fields) ? $site->custom_fields : [];
        $customModified = false;

        if ($request->has('has_announcement_settings')) {
            $currentCustom['announcement'] = [
                'enabled' => $request->boolean('announcement_enabled'),
                'text' => trim((string) $request->input('announcement_text', '')),
                'link' => Site::sanitizeNavUrl($request->input('announcement_link', '')) ?? '',
            ];
            $customModified = true;
        }

        if ($request->has('has_commerce_settings')) {
            $codes = (array) $request->input('coupon_codes', []);
            $types = (array) $request->input('coupon_types', []);
            $values = (array) $request->input('coupon_values', []);
            $actives = (array) $request->input('coupon_actives', []);

            $coupons = [];
            foreach ($codes as $idx => $rawCode) {
                $cleanCode = strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', trim((string) $rawCode)));
                $val = (float) ($values[$idx] ?? 0);
                $type = (($types[$idx] ?? 'percent') === 'fixed') ? 'fixed' : 'percent';
                if ($cleanCode !== '' && $val > 0) {
                    $coupons[] = [
                        'code' => $cleanCode,
                        'type' => $type,
                        'value' => $type === 'percent' ? min(100, $val) : $val,
                        'active' => isset($actives[$idx]) ? ((string) $actives[$idx] !== '0') : true,
                    ];
                }
            }

            $deliveryFee = max(0, (float) $request->input('commerce_delivery_fee', 0));
            $freeOverRaw = $request->input('commerce_free_delivery_over');
            $freeOver = ($freeOverRaw !== null && $freeOverRaw !== '' && (float) $freeOverRaw > 0)
                ? (float) $freeOverRaw
                : null;

            $currentCustom['commerce'] = [
                'cart_enabled' => $request->boolean('commerce_cart_enabled'),
                'delivery_fee' => $deliveryFee,
                'free_delivery_over' => $freeOver,
                'currency' => trim((string) $request->input('commerce_currency', 'ر.س')) ?: 'ر.س',
                'coupons' => $coupons,
            ];
            $customModified = true;
        }

        if ($request->has('has_header_settings')) {
            $hLabels = (array) $request->input('header_link_labels', []);
            $hUrls = (array) $request->input('header_link_urls', []);
            $headerLinks = [];
            foreach ($hLabels as $idx => $lbl) {
                $cleanLbl = trim((string) $lbl);
                $cleanUrl = Site::sanitizeNavUrl($hUrls[$idx] ?? '');
                if ($cleanLbl !== '' && $cleanUrl !== null) {
                    $headerLinks[] = ['label' => $cleanLbl, 'url' => $cleanUrl];
                }
            }

            $currentCustom['header'] = [
                'style' => in_array($request->input('header_style'), ['light', 'dark', 'accent'], true) ? $request->input('header_style') : 'light',
                'sticky' => $request->boolean('header_sticky'),
                'show_top_bar' => $request->boolean('header_show_top_bar'),
                'show_social' => $request->boolean('header_show_social'),
                'show_logo' => $request->boolean('header_show_logo'),
                'logo_size' => in_array($request->input('header_logo_size'), ['sm', 'md', 'lg'], true) ? $request->input('header_logo_size') : 'md',
                'show_brand_name' => $request->boolean('header_show_brand_name'),
                'show_tagline' => $request->boolean('header_show_tagline'),
                'show_phone' => $request->boolean('header_show_phone'),
                'show_cta' => $request->boolean('header_show_cta'),
                'cta_text' => trim((string) $request->input('header_cta_text', '')),
                'cta_url' => trim((string) $request->input('header_cta_url', '')),
                'show_section_links' => $request->boolean('header_show_section_links'),
                'show_pages' => $request->boolean('header_show_pages'),
                'links' => $headerLinks,
            ];
            $customModified = true;
        }

        if ($request->has('has_footer_settings') || $request->hasFile('footer_logo_file')) {
            $existingFooter = is_array($currentCustom['footer'] ?? null) ? $currentCustom['footer'] : [];

            $footerLogo = $request->filled('footer_logo')
                ? trim((string) $request->input('footer_logo'))
                : ($existingFooter['logo'] ?? '');
            if ($request->has('has_footer_settings') && $request->has('footer_logo') && !$request->filled('footer_logo')) {
                $footerLogo = '';
            }
            if ($request->boolean('remove_footer_logo')) {
                Site::deleteLocalAsset($existingFooter['logo'] ?? null);
                $footerLogo = '';
            }
            if ($request->hasFile('footer_logo_file')) {
                Site::deleteLocalAsset($existingFooter['logo'] ?? null);
                $footerLogo = $request->file('footer_logo_file')->store('uploads/logos', 'public');
            }

            if ($request->has('has_footer_settings')) {
                $parseLinks = static function (array $labels, array $urls): array {
                    $result = [];
                    foreach ($labels as $idx => $lbl) {
                        $cleanLbl = trim((string) $lbl);
                        $cleanUrl = Site::sanitizeNavUrl($urls[$idx] ?? '');
                        if ($cleanLbl !== '' && $cleanUrl !== null) {
                            $result[] = ['label' => $cleanLbl, 'url' => $cleanUrl];
                        }
                    }
                    return $result;
                };

                $col1Links = $parseLinks(
                    (array) $request->input('footer_col1_labels', []),
                    (array) $request->input('footer_col1_urls', [])
                );
                $col2Links = $parseLinks(
                    (array) $request->input('footer_col2_labels', []),
                    (array) $request->input('footer_col2_urls', [])
                );

                $currentCustom['footer'] = [
                    'style' => in_array($request->input('footer_style'), ['dark', 'light', 'brand'], true) ? $request->input('footer_style') : 'dark',
                    'logo' => $footerLogo,
                    'logo_size' => in_array($request->input('footer_logo_size'), ['sm', 'md', 'lg'], true) ? $request->input('footer_logo_size') : 'md',
                    'show_logo' => $request->boolean('footer_show_logo'),
                    'description' => trim((string) $request->input('footer_description', '')),
                    'show_cta_strip' => $request->boolean('footer_show_cta_strip'),
                    'cta_title' => trim((string) $request->input('footer_cta_title', '')),
                    'cta_subtitle' => trim((string) $request->input('footer_cta_subtitle', '')),
                    'cta_button_text' => trim((string) $request->input('footer_cta_button_text', '')),
                    'cta_button_url' => trim((string) $request->input('footer_cta_button_url', '')),
                    'show_social' => $request->boolean('footer_show_social'),
                    'show_contact' => $request->boolean('footer_show_contact'),
                    'show_pages' => $request->boolean('footer_show_pages'),
                    'show_newsletter' => $request->boolean('footer_show_newsletter'),
                    'newsletter_title' => trim((string) $request->input('footer_newsletter_title', '')),
                    'show_payment_badges' => $request->boolean('footer_show_payment_badges'),
                    'show_back_to_top' => $request->boolean('footer_show_back_to_top'),
                    'col1_title' => trim((string) $request->input('footer_col1_title', '')),
                    'col1_links' => $col1Links,
                    'col2_title' => trim((string) $request->input('footer_col2_title', '')),
                    'col2_links' => $col2Links,
                    'copyright_text' => trim((string) $request->input('footer_copyright', '')),
                ];
            } else {
                $currentCustom['footer'] = array_merge($existingFooter, ['logo' => $footerLogo]);
            }
            $customModified = true;
        }

        if ($request->has('has_extra_sections_content')) {
            // Stats items
            if ($request->has('stats_present') || $request->has('stats_values')) {
                $stats = [];
                $vals = (array) $request->input('stats_values', []);
                $labels = (array) $request->input('stats_labels', []);
                foreach ($vals as $idx => $val) {
                    $cleanVal = trim((string) $val);
                    $cleanLabel = trim((string) ($labels[$idx] ?? ''));
                    if ($cleanVal !== '' && $cleanLabel !== '') {
                        $stats[] = ['value' => $cleanVal, 'label' => $cleanLabel];
                    }
                }
                $currentCustom['stats'] = $stats;
            }

            // Process steps
            if ($request->has('process_present') || $request->has('process_titles')) {
                $process = [];
                $titles = (array) $request->input('process_titles', []);
                $descs = (array) $request->input('process_descs', []);
                foreach ($titles as $idx => $title) {
                    $cleanTitle = trim((string) $title);
                    if ($cleanTitle !== '') {
                        $process[] = [
                            'title' => $cleanTitle,
                            'description' => trim((string) ($descs[$idx] ?? '')),
                        ];
                    }
                }
                $currentCustom['process'] = $process;
            }

            // FAQs
            if ($request->has('faq_present') || $request->has('faq_questions')) {
                $faqs = [];
                $questions = (array) $request->input('faq_questions', []);
                $answers = (array) $request->input('faq_answers', []);
                foreach ($questions as $idx => $q) {
                    $cleanQ = trim((string) $q);
                    $cleanA = trim((string) ($answers[$idx] ?? ''));
                    if ($cleanQ !== '' && $cleanA !== '') {
                        $faqs[] = ['question' => $cleanQ, 'answer' => $cleanA];
                    }
                }
                $currentCustom['faqs'] = $faqs;
            }

            // CTA Banner
            if ($request->hasAny(['cta_banner_badge', 'cta_banner_title', 'cta_banner_subtitle', 'cta_banner_button'])) {
                $currentCustom['cta'] = [
                    'badge' => trim((string) $request->input('cta_banner_badge', '')),
                    'title' => trim((string) $request->input('cta_banner_title', '')),
                    'subtitle' => trim((string) $request->input('cta_banner_subtitle', '')),
                    'button_text' => trim((string) $request->input('cta_banner_button', '')),
                ];
            }

            $customModified = true;
        }

        // Partners & Clients Slider (Swiper)
        if ($request->has('has_partners_settings') || $request->hasAny(['partners_title', 'partners_names'])) {
            $oldPartnerLogos = array_values(array_filter(array_map(
                static fn ($item) => is_array($item) ? trim((string) ($item['logo'] ?? '')) : '',
                (array) ($currentCustom['partners']['items'] ?? [])
            )));

            $pNames = (array) $request->input('partners_names', []);
            $pLogos = (array) $request->input('partners_logos', []);
            $pUrls = (array) $request->input('partners_urls', []);
            $pFiles = $request->file('partners_logo_files', []);

            $partnerItems = [];
            $keptLogos = [];
            $maxRows = max(count($pNames), count($pLogos), is_array($pFiles) ? count($pFiles) : 0);
            for ($idx = 0; $idx < $maxRows; $idx++) {
                $cleanName = trim((string) ($pNames[$idx] ?? ''));
                $cleanLogo = trim((string) ($pLogos[$idx] ?? ''));
                $cleanUrl = Site::sanitizeNavUrl($pUrls[$idx] ?? '') ?? '';

                if (isset($pFiles[$idx]) && $pFiles[$idx] && $pFiles[$idx]->isValid()) {
                    $cleanLogo = $pFiles[$idx]->store('uploads/partners/' . $site->id, 'public');
                }

                if ($cleanName !== '' || $cleanLogo !== '') {
                    if ($cleanLogo !== '') {
                        $keptLogos[] = $cleanLogo;
                    }
                    $partnerItems[] = [
                        'name' => $cleanName ?: 'شريك نجاح',
                        'logo' => $cleanLogo,
                        'url' => $cleanUrl,
                    ];
                }
            }

            foreach ($oldPartnerLogos as $oldLogoPath) {
                if ($oldLogoPath !== '' && !in_array($oldLogoPath, $keptLogos, true)) {
                    Site::deleteLocalAsset($oldLogoPath);
                }
            }

            $currentCustom['partners'] = [
                'title' => trim((string) $request->input('partners_title', '')),
                'subtitle' => trim((string) $request->input('partners_subtitle', '')),
                'items' => $partnerItems,
            ];
            $customModified = true;
        }

        // Custom CSS & Custom JS (strictly gated by Admin Permissions)
        if ($request->has('has_custom_code_settings')) {
            if ($site->allow_custom_css && $request->has('custom_css')) {
                $rawCss = trim((string) $request->input('custom_css', ''));
                $rawCss = str_ireplace(['</style', '<script'], ['', ''], $rawCss);
                $currentCustom['custom_css'] = mb_substr($rawCss, 0, 20000);
                $customModified = true;
            }
            if ($site->allow_custom_js === true && $request->has('custom_js')) {
                $rawJs = trim((string) $request->input('custom_js', ''));
                $rawJs = preg_replace('/^\s*<script[^>]*>/i', '', $rawJs);
                $rawJs = preg_replace('/<\/script>\s*$/i', '', (string) $rawJs);
                $rawJs = str_ireplace('</script', '<\/script', trim((string) $rawJs));
                $currentCustom['custom_js'] = mb_substr($rawJs, 0, 20000);
                $customModified = true;
            }
        }

        // Countdown Flash Offer Banner
        if ($request->has('has_countdown_settings') || $request->hasAny(['countdown_title', 'countdown_end_at', 'countdown_discount_code'])) {
            $currentCustom['countdown'] = [
                'badge' => trim((string) $request->input('countdown_badge', '')),
                'title' => trim((string) $request->input('countdown_title', '')),
                'subtitle' => trim((string) $request->input('countdown_subtitle', '')),
                'end_at' => trim((string) $request->input('countdown_end_at', '')),
                'button_text' => trim((string) $request->input('countdown_button_text', '')),
                'button_url' => trim((string) $request->input('countdown_button_url', '')),
                'discount_code' => trim((string) $request->input('countdown_discount_code', '')),
            ];
            $customModified = true;
        }

        // Qafila 3D Logistics Full Theme Customization
        if ($request->boolean('has_qafila_settings')) {
            $qfInput = (array) $request->input('qafila', []);
            $rawAccent = trim((string) ($qfInput['accent_color'] ?? '#D6FF3D'));
            $accentHex = preg_match('/^#[0-9A-Fa-f]{6}$/', $rawAccent) ? strtoupper($rawAccent) : '#D6FF3D';
            $currentCustom['qafila'] = [
                'accent_color' => $accentHex,
                'nav_btn_text' => trim((string) ($qfInput['nav_btn_text'] ?? '')),
                'hero_secondary_text' => trim((string) ($qfInput['hero_secondary_text'] ?? '')),
                'slide2_title' => trim((string) ($qfInput['slide2_title'] ?? '')),
                'slide2_desc' => trim((string) ($qfInput['slide2_desc'] ?? '')),
                'slide3_title' => trim((string) ($qfInput['slide3_title'] ?? '')),
                'slide3_desc' => trim((string) ($qfInput['slide3_desc'] ?? '')),
                'slide4_title' => trim((string) ($qfInput['slide4_title'] ?? '')),
                'slide4_desc' => trim((string) ($qfInput['slide4_desc'] ?? '')),
                'slide4_btn' => trim((string) ($qfInput['slide4_btn'] ?? '')),
                'quote_title' => trim((string) ($qfInput['quote_title'] ?? '')),
                'quote_subtitle' => trim((string) ($qfInput['quote_subtitle'] ?? '')),
                'quote_want_btn' => trim((string) ($qfInput['quote_want_btn'] ?? '')),
                'rate_base' => is_numeric($qfInput['rate_base'] ?? null) ? (float) $qfInput['rate_base'] : 60,
                'rate_km' => is_numeric($qfInput['rate_km'] ?? null) ? (float) $qfInput['rate_km'] : 0.95,
                'rate_min' => is_numeric($qfInput['rate_min'] ?? null) ? (float) $qfInput['rate_min'] : 95,
                'cities_text' => trim((string) ($qfInput['cities_text'] ?? '')),
                'types_text' => trim((string) ($qfInput['types_text'] ?? '')),
                'services_title' => trim((string) ($qfInput['services_title'] ?? '')),
                'track_title' => trim((string) ($qfInput['track_title'] ?? '')),
                'track_hint' => trim((string) ($qfInput['track_hint'] ?? '')),
                'track_steps_text' => trim((string) ($qfInput['track_steps_text'] ?? '')),
                'footer_cta_title' => trim((string) ($qfInput['footer_cta_title'] ?? '')),
                'footer_cta_btn' => trim((string) ($qfInput['footer_cta_btn'] ?? '')),
            ];
            $customModified = true;
        }

        // Ayar Auto Maintenance Full Theme Customization
        if ($request->boolean('has_ayar_settings')) {
            $ayExisting = is_array($currentCustom['ayar'] ?? null) ? $currentCustom['ayar'] : [];
            $ayInput = (array) $request->input('ayar', []);
            $brImg = trim((string) ($ayInput['br_img'] ?? ($ayExisting['br_img'] ?? '')));
            if ($brImg !== '' && preg_match('/^\s*(javascript|data|vbscript):/i', $brImg)) {
                $brImg = '';
            }
            if ($request->hasFile('ayar_br_img_file') && $request->file('ayar_br_img_file')->isValid()) {
                Site::deleteLocalAsset($ayExisting['br_img'] ?? null);
                $brImg = $request->file('ayar_br_img_file')->store('uploads/sections', 'public');
            }

            $packages = [];
            foreach ((array) ($ayInput['packages'] ?? []) as $pkgIn) {
                if (!is_array($pkgIn)) continue;
                $pkgTitle = trim((string) ($pkgIn['title'] ?? ''));
                if ($pkgTitle === '') continue;
                $feats = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) ($pkgIn['features'] ?? '')) ?: [])));
                $packages[] = [
                    'title' => $pkgTitle,
                    'sub' => trim((string) ($pkgIn['sub'] ?? '')),
                    'price' => trim((string) ($pkgIn['price'] ?? '')),
                    'hot' => !empty($pkgIn['hot']),
                    'features' => $feats,
                ];
            }

            $currentCustom['ayar'] = [
                'hero_alt_btn' => trim((string) ($ayInput['hero_alt_btn'] ?? '')),
                'default_km' => is_numeric($ayInput['default_km'] ?? null) ? max(0, min(999999, (int) $ayInput['default_km'])) : 49000,
                'plan' => trim((string) ($ayInput['plan'] ?? '')),
                'sv_title' => trim((string) ($ayInput['sv_title'] ?? '')),
                'sv_text' => trim((string) ($ayInput['sv_text'] ?? '')),
                'vs_title' => trim((string) ($ayInput['vs_title'] ?? '')),
                'pk_title' => trim((string) ($ayInput['pk_title'] ?? '')),
                'packages' => $packages,
                'br_title' => trim((string) ($ayInput['br_title'] ?? '')),
                'br_img' => $brImg,
                'branches_text' => trim((string) ($ayInput['branches_text'] ?? '')),
                'fq_title' => trim((string) ($ayInput['fq_title'] ?? '')),
                'bk_title' => trim((string) ($ayInput['bk_title'] ?? '')),
                'bk_text' => trim((string) ($ayInput['bk_text'] ?? '')),
            ];
            $customModified = true;
        }

        // SMILES Dental Studio Full Theme Customization
        if ($request->boolean('has_dental_settings')) {
            $dnExisting = is_array($currentCustom['dental'] ?? null) ? $currentCustom['dental'] : [];
            $dnInput = (array) $request->input('dental', []);

            $dnServices = [];
            $srvFiles = (array) $request->file('dental_srv_files', []);
            foreach ((array) ($dnInput['services'] ?? []) as $i => $row) {
                if (!is_array($row)) continue;
                $t = trim((string) ($row['title'] ?? ''));
                if ($t === '') continue;
                $prev = $dnExisting['services'][$i]['image'] ?? null;
                $dnServices[] = [
                    'title' => $t,
                    'desc' => trim((string) ($row['desc'] ?? '')),
                    'details' => trim((string) ($row['details'] ?? '')),
                    'image' => $this->resolveEditorImageInput($row['image'] ?? null, $prev, $srvFiles[$i] ?? null, 'uploads/dental'),
                ];
            }

            $dnBa = [];
            $baBeforeFiles = (array) $request->file('dental_ba_before_files', []);
            $baAfterFiles = (array) $request->file('dental_ba_after_files', []);
            foreach ((array) ($dnInput['transformations'] ?? []) as $i => $row) {
                if (!is_array($row)) continue;
                $t = trim((string) ($row['title'] ?? ''));
                if ($t === '') continue;
                $dnBa[] = [
                    'title' => $t,
                    'subtitle' => trim((string) ($row['subtitle'] ?? '')),
                    'before' => $this->resolveEditorImageInput($row['before'] ?? null, $dnExisting['transformations'][$i]['before'] ?? null, $baBeforeFiles[$i] ?? null, 'uploads/dental'),
                    'after' => $this->resolveEditorImageInput($row['after'] ?? null, $dnExisting['transformations'][$i]['after'] ?? null, $baAfterFiles[$i] ?? null, 'uploads/dental'),
                ];
            }

            $dnDoctors = [];
            $docFiles = (array) $request->file('dental_doc_files', []);
            foreach ((array) ($dnInput['doctors'] ?? []) as $i => $row) {
                if (!is_array($row)) continue;
                $n = trim((string) ($row['name'] ?? ''));
                if ($n === '') continue;
                $dnDoctors[] = [
                    'name' => $n,
                    'role' => trim((string) ($row['role'] ?? '')),
                    'bio' => trim((string) ($row['bio'] ?? '')),
                    'image' => $this->resolveEditorImageInput($row['image'] ?? null, $dnExisting['doctors'][$i]['image'] ?? null, $docFiles[$i] ?? null, 'uploads/dental'),
                ];
            }

            $dnArticles = [];
            $artFiles = (array) $request->file('dental_art_files', []);
            foreach ((array) ($dnInput['articles'] ?? []) as $i => $row) {
                if (!is_array($row)) continue;
                $t = trim((string) ($row['title'] ?? ''));
                if ($t === '') continue;
                $dnArticles[] = [
                    'tag' => trim((string) ($row['tag'] ?? '')),
                    'read_time' => trim((string) ($row['read_time'] ?? '')),
                    'title' => $t,
                    'body' => trim((string) ($row['body'] ?? '')),
                    'image' => $this->resolveEditorImageInput($row['image'] ?? null, $dnExisting['articles'][$i]['image'] ?? null, $artFiles[$i] ?? null, 'uploads/dental'),
                ];
            }

            $dnPackages = [];
            foreach ((array) ($dnInput['packages'] ?? []) as $row) {
                if (!is_array($row)) continue;
                $n = trim((string) ($row['name'] ?? ''));
                if ($n === '') continue;
                $feats = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) ($row['features'] ?? '')) ?: [])));
                $dnPackages[] = [
                    'name' => $n,
                    'subtitle' => trim((string) ($row['subtitle'] ?? '')),
                    'price' => trim((string) ($row['price'] ?? '0')),
                    'unit' => trim((string) ($row['unit'] ?? 'ر.س')),
                    'period' => trim((string) ($row['period'] ?? 'لكل زيارة')),
                    'features' => $feats,
                ];
            }

            $currentCustom['dental'] = [
                'cta_secondary_text' => trim((string) ($dnInput['cta_secondary_text'] ?? '')),
                'about_badge' => trim((string) ($dnInput['about_badge'] ?? '')),
                'services_badge' => trim((string) ($dnInput['services_badge'] ?? '')),
                'services_title' => trim((string) ($dnInput['services_title'] ?? '')),
                'services_subtitle' => trim((string) ($dnInput['services_subtitle'] ?? '')),
                'services' => $dnServices,
                'ba_badge' => trim((string) ($dnInput['ba_badge'] ?? '')),
                'ba_subtitle' => trim((string) ($dnInput['ba_subtitle'] ?? '')),
                'transformations' => $dnBa,
                'doctors_badge' => trim((string) ($dnInput['doctors_badge'] ?? '')),
                'doctors_subtitle' => trim((string) ($dnInput['doctors_subtitle'] ?? '')),
                'doctors' => $dnDoctors,
                'pricing_badge' => trim((string) ($dnInput['pricing_badge'] ?? '')),
                'pricing_title' => trim((string) ($dnInput['pricing_title'] ?? '')),
                'pricing_subtitle' => trim((string) ($dnInput['pricing_subtitle'] ?? '')),
                'packages' => $dnPackages,
                'blog_badge' => trim((string) ($dnInput['blog_badge'] ?? '')),
                'blog_subtitle' => trim((string) ($dnInput['blog_subtitle'] ?? '')),
                'articles' => $dnArticles,
                'cta_heart_image' => $this->resolveEditorImageInput($dnInput['cta_heart_image'] ?? null, $dnExisting['cta_heart_image'] ?? null, $request->file('dental_cta_file'), 'uploads/dental'),
                'footer_wordmark' => trim((string) ($dnInput['footer_wordmark'] ?? '')),
            ];
            $customModified = true;
        }

        // Baan Tepa Restaurant Full Theme Customization
        if ($request->boolean('has_baantepa_settings')) {
            $btExisting = is_array($currentCustom['baantepa'] ?? null) ? $currentCustom['baantepa'] : [];
            $btInput = (array) $request->input('baantepa', []);

            $btServices = [];
            foreach ((array) ($btInput['services'] ?? []) as $row) {
                if (!is_array($row)) continue;
                $t = trim((string) ($row['title'] ?? ''));
                if ($t !== '') $btServices[] = ['title' => $t, 'desc' => trim((string) ($row['desc'] ?? ''))];
            }

            $btWhy = [];
            foreach ((array) ($btInput['why_cards'] ?? []) as $row) {
                if (!is_array($row)) continue;
                $t = trim((string) ($row['title'] ?? ''));
                if ($t !== '') $btWhy[] = ['title' => $t, 'desc' => trim((string) ($row['desc'] ?? ''))];
            }

            $btTables = [];
            $povFiles = (array) $request->file('bt_pov_files', []);
            foreach ((array) ($btInput['floor_tables'] ?? []) as $i => $row) {
                if (!is_array($row)) continue;
                $lbl = trim((string) ($row['label'] ?? ''));
                if ($lbl === '') continue;
                $btTables[] = [
                    'num' => trim((string) ($row['num'] ?? sprintf('%02d', $i + 1))),
                    'label' => $lbl,
                    'zone' => trim((string) ($row['zone'] ?? '')),
                    'seats' => trim((string) ($row['seats'] ?? '')),
                    'desc' => trim((string) ($row['desc'] ?? '')),
                    'pov_img' => $this->resolveEditorImageInput($row['pov_img'] ?? null, $btExisting['floor_tables'][$i]['pov_img'] ?? null, $povFiles[$i] ?? null, 'uploads/baantepa'),
                ];
            }

            $btArticles = [];
            $btArtFiles = (array) $request->file('bt_art_files', []);
            foreach ((array) ($btInput['articles'] ?? []) as $i => $row) {
                if (!is_array($row)) continue;
                $t = trim((string) ($row['title'] ?? ''));
                if ($t === '') continue;
                $btArticles[] = [
                    'date' => trim((string) ($row['date'] ?? '')),
                    'tag' => trim((string) ($row['tag'] ?? '')),
                    'title' => $t,
                    'excerpt' => trim((string) ($row['excerpt'] ?? '')),
                    'body' => trim((string) ($row['body'] ?? '')),
                    'image' => $this->resolveEditorImageInput($row['image'] ?? null, $btExisting['articles'][$i]['image'] ?? null, $btArtFiles[$i] ?? null, 'uploads/baantepa'),
                ];
            }

            $currentCustom['baantepa'] = [
                'accent_gold' => preg_match('/^#[0-9A-Fa-f]{6}$/', (string) ($btInput['accent_gold'] ?? '')) ? strtoupper((string) $btInput['accent_gold']) : '#FDCF4D',
                'hero_secondary_text' => trim((string) ($btInput['hero_secondary_text'] ?? '')),
                'services_eyebrow' => trim((string) ($btInput['services_eyebrow'] ?? '')),
                'services_title' => trim((string) ($btInput['services_title'] ?? '')),
                'services_subtitle' => trim((string) ($btInput['services_subtitle'] ?? '')),
                'services' => $btServices,
                'why_eyebrow' => trim((string) ($btInput['why_eyebrow'] ?? '')),
                'why_title' => trim((string) ($btInput['why_title'] ?? '')),
                'why_cards' => $btWhy,
                'offer_badge' => trim((string) ($btInput['offer_badge'] ?? '')),
                'offer_title' => trim((string) ($btInput['offer_title'] ?? '')),
                'offer_desc' => trim((string) ($btInput['offer_desc'] ?? '')),
                'offer_price' => is_numeric($btInput['offer_price'] ?? null) ? (float) $btInput['offer_price'] : 58,
                'offer_old_price' => is_numeric($btInput['offer_old_price'] ?? null) ? (float) $btInput['offer_old_price'] : 72,
                'offer_btn' => trim((string) ($btInput['offer_btn'] ?? '')),
                'offer_image' => $this->resolveEditorImageInput($btInput['offer_image'] ?? null, $btExisting['offer_image'] ?? null, $request->file('bt_offer_file'), 'uploads/baantepa'),
                'explore_eyebrow' => trim((string) ($btInput['explore_eyebrow'] ?? '')),
                'explore_title' => trim((string) ($btInput['explore_title'] ?? '')),
                'explore_subtitle' => trim((string) ($btInput['explore_subtitle'] ?? '')),
                'floorplan_base' => $this->resolveEditorImageInput($btInput['floorplan_base'] ?? null, $btExisting['floorplan_base'] ?? null, $request->file('bt_floor_base_file'), 'uploads/baantepa'),
                'floor_tables' => $btTables,
                'blog_eyebrow' => trim((string) ($btInput['blog_eyebrow'] ?? '')),
                'blog_title' => trim((string) ($btInput['blog_title'] ?? '')),
                'articles' => $btArticles,
            ];
            $customModified = true;
        }

        // Ters Auto Parts Full Theme Customization
        if ($request->boolean('has_ters_settings')) {
            $trExisting = is_array($currentCustom['ters'] ?? null) ? $currentCustom['ters'] : [];
            $trInput = (array) $request->input('ters', []);
            $sunColor = preg_match('/^#[0-9A-Fa-f]{6}$/', (string) ($trInput['accent_sun'] ?? '')) ? strtoupper((string) $trInput['accent_sun']) : '#FFC90A';

            $trParts = [];
            foreach ((array) ($trInput['kit_parts'] ?? []) as $key => $row) {
                if (!is_array($row)) continue;
                $trParts[(string) $key] = [
                    'name' => trim((string) ($row['name'] ?? '')),
                    'price' => trim((string) ($row['price'] ?? '')),
                ];
            }

            $trProducts = [];
            $prodFiles = (array) $request->file('ters_prod_files', []);
            foreach ((array) ($trInput['products'] ?? []) as $i => $row) {
                if (!is_array($row)) continue;
                $n = trim((string) ($row['n'] ?? ''));
                if ($n === '') continue;
                $trProducts[] = [
                    'k' => preg_replace('/[^a-z0-9_-]/i', '', (string) ($row['k'] ?? 'part' . $i)) ?: ('part' . $i),
                    'c' => trim((string) ($row['c'] ?? 'brakes')),
                    'n' => $n,
                    's' => trim((string) ($row['s'] ?? 'TR-1000')),
                    'p' => is_numeric($row['p'] ?? null) ? (float) $row['p'] : 0,
                    'img' => $this->resolveEditorImageInput($row['img'] ?? null, $trExisting['products'][$i]['img'] ?? null, $prodFiles[$i] ?? null, 'uploads/ters'),
                ];
            }

            $currentCustom['ters'] = [
                'accent_sun' => $sunColor,
                'hero_line1' => trim((string) ($trInput['hero_line1'] ?? '')),
                'hero_line2' => trim((string) ($trInput['hero_line2'] ?? '')),
                'hero_secondary_text' => trim((string) ($trInput['hero_secondary_text'] ?? '')),
                'kit_title' => trim((string) ($trInput['kit_title'] ?? '')),
                'kit_btn' => trim((string) ($trInput['kit_btn'] ?? '')),
                'kit_parts' => $trParts,
                'shop_title' => trim((string) ($trInput['shop_title'] ?? '')),
                'products' => $trProducts,
                'fit_title' => trim((string) ($trInput['fit_title'] ?? '')),
                'cars_text' => trim((string) ($trInput['cars_text'] ?? '')),
                'ware_title' => trim((string) ($trInput['ware_title'] ?? '')),
                'ware_steps_text' => trim((string) ($trInput['ware_steps_text'] ?? '')),
                'ware_image' => $this->resolveEditorImageInput($trInput['ware_image'] ?? null, $trExisting['ware_image'] ?? null, $request->file('ters_ware_file'), 'uploads/ters'),
                'vin_title' => trim((string) ($trInput['vin_title'] ?? '')),
                'vin_subtitle' => trim((string) ($trInput['vin_subtitle'] ?? '')),
                'vin_btn' => trim((string) ($trInput['vin_btn'] ?? '')),
            ];
            $customModified = true;
        }

        // Madar Home Services Full Theme Customization
        if ($request->boolean('has_madar_settings')) {
            $mdInput = (array) $request->input('madar', []);
            $mdPlans = [];
            foreach ((array) ($mdInput['plans'] ?? []) as $row) {
                if (!is_array($row)) continue;
                $t = trim((string) ($row['title'] ?? ''));
                if ($t === '') continue;
                $feats = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) ($row['features'] ?? '')) ?: [])));
                $mdPlans[] = [
                    'title' => $t,
                    'price' => trim((string) ($row['price'] ?? '')),
                    'note' => trim((string) ($row['note'] ?? '')),
                    'best' => !empty($row['best']),
                    'features' => $feats,
                ];
            }
            $currentCustom['madar'] = [
                'hero_line1' => trim((string) ($mdInput['hero_line1'] ?? '')),
                'hero_line2' => trim((string) ($mdInput['hero_line2'] ?? '')),
                'cities_csv' => trim((string) ($mdInput['cities_csv'] ?? '')),
                'services_title' => trim((string) ($mdInput['services_title'] ?? '')),
                'services_em' => trim((string) ($mdInput['services_em'] ?? '')),
                'services_sub' => trim((string) ($mdInput['services_sub'] ?? '')),
                'steps_title' => trim((string) ($mdInput['steps_title'] ?? '')),
                'steps_em' => trim((string) ($mdInput['steps_em'] ?? '')),
                'steps_sub' => trim((string) ($mdInput['steps_sub'] ?? '')),
                'plans_title' => trim((string) ($mdInput['plans_title'] ?? '')),
                'plans_em' => trim((string) ($mdInput['plans_em'] ?? '')),
                'plans_sub' => trim((string) ($mdInput['plans_sub'] ?? '')),
                'plans' => $mdPlans,
                'book_title' => trim((string) ($mdInput['book_title'] ?? '')),
                'book_em' => trim((string) ($mdInput['book_em'] ?? '')),
                'book_sub' => trim((string) ($mdInput['book_sub'] ?? '')),
                'reviews_title' => trim((string) ($mdInput['reviews_title'] ?? '')),
                'reviews_em' => trim((string) ($mdInput['reviews_em'] ?? '')),
                'faq_title' => trim((string) ($mdInput['faq_title'] ?? '')),
                'faq_sub' => trim((string) ($mdInput['faq_sub'] ?? '')),
            ];
            $customModified = true;
        }

        // Basma Dental Clinic Full Theme Customization
        if ($request->boolean('has_basma_settings')) {
            $bmExisting = is_array($currentCustom['basma'] ?? null) ? $currentCustom['basma'] : [];
            $bmInput = (array) $request->input('basma', []);
            $bmDocs = [];
            $bmDocFiles = (array) $request->file('basma_doc_files', []);
            foreach ((array) ($bmInput['doctors'] ?? []) as $i => $row) {
                if (!is_array($row)) continue;
                $n = trim((string) ($row['name'] ?? ''));
                if ($n === '') continue;
                $bmDocs[] = [
                    'name' => $n,
                    'role' => trim((string) ($row['role'] ?? '')),
                    'days' => trim((string) ($row['days'] ?? '')),
                    'services' => trim((string) ($row['services'] ?? 'checkup')),
                    'image' => $this->resolveEditorImageInput($row['image'] ?? null, $bmExisting['doctors'][$i]['image'] ?? null, $bmDocFiles[$i] ?? null, 'uploads/basma'),
                ];
            }
            $currentCustom['basma'] = [
                'h1' => trim((string) ($bmInput['h1'] ?? '')),
                'p1' => trim((string) ($bmInput['p1'] ?? '')),
                'h2' => trim((string) ($bmInput['h2'] ?? '')),
                'p2' => trim((string) ($bmInput['p2'] ?? '')),
                'h3' => trim((string) ($bmInput['h3'] ?? '')),
                'p3' => trim((string) ($bmInput['p3'] ?? '')),
                'h4' => trim((string) ($bmInput['h4'] ?? '')),
                'p4' => trim((string) ($bmInput['p4'] ?? '')),
                'note' => trim((string) ($bmInput['note'] ?? '')),
                'case_title' => trim((string) ($bmInput['case_title'] ?? '')),
                'case_sub' => trim((string) ($bmInput['case_sub'] ?? '')),
                'svc_title' => trim((string) ($bmInput['svc_title'] ?? '')),
                'svc_sub' => trim((string) ($bmInput['svc_sub'] ?? '')),
                'visit_title' => trim((string) ($bmInput['visit_title'] ?? '')),
                'docs_title' => trim((string) ($bmInput['docs_title'] ?? '')),
                'doctors' => $bmDocs,
                'book_title' => trim((string) ($bmInput['book_title'] ?? '')),
                'faq_title' => trim((string) ($bmInput['faq_title'] ?? '')),
                'footer_cta' => trim((string) ($bmInput['footer_cta'] ?? '')),
                'license' => trim((string) ($bmInput['license'] ?? '')),
            ];
            $customModified = true;
        }

        if ($request->has('has_custom_sections')) {
            $oldCustomSections = collect($site->custom_fields['custom_sections'] ?? [])->keyBy('id');
            $rawSections = (array) $request->input('custom_sections', []);
            $uploadedFiles = (array) $request->file('custom_section_files', []);
            $savedSections = [];
            $keptIds = [];

            foreach ($rawSections as $secInput) {
                if (!is_array($secInput)) {
                    continue;
                }
                $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($secInput['id'] ?? ''));
                if ($id === '') {
                    continue;
                }
                $keptIds[] = $id;

                $existing = $oldCustomSections->get($id, []);
                $imageVal = trim((string) ($secInput['image'] ?? ($existing['image'] ?? '')));
                if ($imageVal !== '' && preg_match('/^\s*(javascript|data|vbscript):/i', $imageVal)) {
                    $imageVal = '';
                }

                $removeImg = !empty($secInput['remove_image']);
                if ($removeImg) {
                    Site::deleteLocalAsset($existing['image'] ?? null);
                    $imageVal = '';
                }

                if (isset($uploadedFiles[$id]) && $uploadedFiles[$id] && $uploadedFiles[$id]->isValid()) {
                    Site::deleteLocalAsset($existing['image'] ?? null);
                    $imageVal = $uploadedFiles[$id]->store('uploads/sections', 'public');
                }

                $rawBullets = (array) ($secInput['bullets'] ?? []);
                $cleanBullets = array_values(array_filter(array_map(fn ($b) => trim((string) $b), $rawBullets), fn ($b) => $b !== ''));

                $savedSections[] = [
                    'id' => $id,
                    'type' => in_array(($secInput['type'] ?? 'split'), ['split', 'banner', 'video', 'highlights'], true) ? $secInput['type'] : 'split',
                    'visible' => !empty($secInput['visible']),
                    'badge' => trim((string) ($secInput['badge'] ?? '')),
                    'title' => trim((string) ($secInput['title'] ?? '')),
                    'subtitle' => trim((string) ($secInput['subtitle'] ?? '')),
                    'content' => trim((string) ($secInput['content'] ?? '')),
                    'button_text' => trim((string) ($secInput['button_text'] ?? '')),
                    'button_url' => Site::sanitizeNavUrl($secInput['button_url'] ?? '') ?? '',
                    'image' => $imageVal,
                    'video_url' => Site::sanitizeNavUrl($secInput['video_url'] ?? '') ?? '',
                    'layout' => ($secInput['layout'] ?? 'image_left') === 'image_right' ? 'image_right' : 'image_left',
                    'theme_style' => in_array(($secInput['theme_style'] ?? 'light'), ['light', 'dark', 'brand'], true) ? $secInput['theme_style'] : 'light',
                    'bullets' => array_slice($cleanBullets, 0, 4),
                ];
            }

            // Clean up uploaded images belonging to deleted custom sections
            foreach ($oldCustomSections as $oldId => $oldSec) {
                if (!in_array((string) $oldId, $keptIds, true) && !empty($oldSec['image'])) {
                    Site::deleteLocalAsset((string) $oldSec['image']);
                }
            }

            $currentCustom['custom_sections'] = $savedSections;
            $customModified = true;
        }

        if ($customModified) {
            $validated['custom_fields'] = $currentCustom;
        }

        // Handle Section Reordering (Standard sections + custom:* dynamic sections)
        if ($request->has('section_order')) {
            $rawOrder = (array) $request->input('section_order', []);
            $customAllowed = array_map(
                static fn ($sec) => 'custom:' . $sec['id'],
                (array) ($currentCustom['custom_sections'] ?? [])
            );
            $validKeys = array_merge(Site::defaultSectionOrder(), $customAllowed);
            $filtered = array_values(array_unique(array_intersect($rawOrder, $validKeys)));
            if (!empty($filtered)) {
                $validated['section_order'] = $filtered;
            }
        }

        // Handle Site Publish Toggle (only when explicitly sent from Settings)
        if ($request->has('has_publish_settings')) {
            $validated['is_published'] = $request->boolean('is_published');
        }

        // Handle Services List Update
        if ($request->has('has_services_settings')) {
            $services = [];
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
            $validated['services'] = $services;
        }

        // Handle Testimonials List Update
        if ($request->has('has_testimonials_settings')) {
            $testimonials = [];
            $names = (array) $request->input('testimonials_names', []);
            $roles = (array) $request->input('testimonials_roles', []);
            $quotes = (array) $request->input('testimonials_quotes', []);
            foreach ($names as $idx => $name) {
                $cleanName = trim((string) $name);
                $cleanQuote = trim((string) ($quotes[$idx] ?? ''));
                if ($cleanName !== '' && $cleanQuote !== '') {
                    $testimonials[] = [
                        'name' => $cleanName,
                        'role' => trim((string) ($roles[$idx] ?? 'عميل')),
                        'quote' => $cleanQuote,
                        'rating' => 5,
                    ];
                }
            }
            $validated['testimonials'] = $testimonials;
        }

        // Social Media Links (only update when social form fields are submitted)
        if ($request->has('has_social_links') || $request->hasAny([
            'social_instagram', 'social_snapchat', 'social_tiktok',
            'social_twitter', 'social_facebook', 'social_linkedin', 'social_youtube',
        ])) {
            $normalizeSocial = static function (string $val): string {
                $val = trim($val);
                if ($val === '') {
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

        if ($request->expectsJson() || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم حفظ التعديلات ونشرها بنجاح!',
                'preview_url' => $site->public_url,
                'site' => [
                    'theme' => $site->theme,
                    'business_name' => $site->business_name,
                    'primary_color' => $site->primary_color,
                    'secondary_color' => $site->secondary_color,
                    'font_family' => $site->font_family,
                ],
            ]);
        }

        return redirect()->route('tenant.dashboard')->with('success', 'تم حفظ التعديلات بنجاح وتم تحديث موقعك المباشر!');
    }

    /**
     * AI Copywriter Generator Endpoint
     */
    public function generateAI(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'business_name' => 'required|string',
            'theme' => 'nullable|string',
        ]);

        $text = AICopywriterService::generate(
            $validated['type'],
            $validated['business_name'],
            $validated['theme'] ?? 'corporate'
        );

        return response()->json([
            'success' => true,
            'text' => $text,
        ]);
    }

    /**
     * Switch theme directly
     */
    public function switchTheme(Request $request, string $theme)
    {
        $site = $this->currentSite();
        if ($site && array_key_exists($theme, ThemeManager::all())) {
            $site->update(['theme' => $theme]);
        }
        return redirect()->route('tenant.dashboard')->with('success', 'تم تغيير ثيم موقعك بنجاح!');
    }

    /**
     * Store Custom Page
     */
    public function storePage(Request $request)
    {
        $site = $this->currentSite();
        if (!$site) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:120',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:500',
        ]);

        $rawSlug = trim((string) ($validated['slug'] ?? '')) !== '' ? $validated['slug'] : $validated['title'];
        $slug = Str::slug($rawSlug);
        if (empty($slug)) {
            $slug = 'page-' . substr(md5($validated['title'] . microtime(true)), 0, 6);
        }

        $finalSlug = $slug;
        $count = 1;
        while ($site->pages()->where('slug', $finalSlug)->exists()) {
            $finalSlug = "{$slug}-{$count}";
            $count++;
        }

        $site->pages()->create([
            'title' => $validated['title'],
            'slug' => $finalSlug,
            'meta_title' => $validated['meta_title'] ?? null,
            'content' => $validated['content'],
            'meta_description' => $validated['meta_description'] ?? null,
            'seo_keywords' => $validated['seo_keywords'] ?? null,
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : true,
            'show_in_nav' => $request->has('has_page_placement') ? $request->boolean('show_in_nav') : $request->boolean('show_in_nav', true),
            'show_in_footer' => $request->has('has_page_placement') ? $request->boolean('show_in_footer') : $request->boolean('show_in_footer', true),
        ]);

        return redirect()->route('tenant.dashboard')->with('success', 'تمت إضافة الصفحة التعريفية بنجاح!')->with('active_tab', 'pages');
    }

    /**
     * Update Custom Page
     */
    public function updatePage(Request $request, Page $page)
    {
        $site = $this->currentSite();
        if (!$site || $page->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بتعديل هذه الصفحة.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:120',
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:500',
        ]);

        $rawSlug = trim((string) ($validated['slug'] ?? '')) !== '' ? $validated['slug'] : $validated['title'];
        $slug = Str::slug($rawSlug);
        if (empty($slug)) {
            $slug = $page->slug;
        }

        $finalSlug = $slug;
        $count = 1;
        while ($site->pages()->where('slug', $finalSlug)->where('id', '!=', $page->id)->exists()) {
            $finalSlug = "{$slug}-{$count}";
            $count++;
        }

        $page->update([
            'title' => $validated['title'],
            'slug' => $finalSlug,
            'meta_title' => $validated['meta_title'] ?? null,
            'content' => $validated['content'],
            'meta_description' => $validated['meta_description'] ?? null,
            'seo_keywords' => $validated['seo_keywords'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'show_in_nav' => $request->boolean('show_in_nav', $page->show_in_nav ?? true),
            'show_in_footer' => $request->boolean('show_in_footer', $page->show_in_footer ?? true),
        ]);

        return redirect()->route('tenant.dashboard')->with('success', 'تم تحديث الصفحة التعريفية بنجاح!')->with('active_tab', 'pages');
    }

    /**
     * Export Leads to CSV (Excel Compatible with UTF-8 BOM)
     */
    public function exportLeads()
    {
        $site = $this->currentSite();
        if (!$site) abort(404);

        $leads = $site->leads()->latest()->get();
        $fileName = 'leads_' . $site->slug . '_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($leads) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Arabic text in Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['#', 'الاسم', 'الهاتف', 'البريد الإلكتروني', 'الخدمة / الطلب', 'موعد الحجز', 'الرسالة', 'الحالة', 'تاريخ الطلب']);

            foreach ($leads as $idx => $lead) {
                fputcsv($handle, [
                    $idx + 1,
                    $lead->name,
                    $lead->phone,
                    $lead->email ?? '-',
                    $lead->service ?? '-',
                    $lead->formatted_appointment ?? '-',
                    $lead->message ?? '-',
                    $lead->status ?? 'جديد',
                    $lead->created_at ? $lead->created_at->format('Y-m-d H:i') : '-',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Delete Custom Page
     */
    public function destroyPage(Page $page)
    {
        $site = $this->currentSite();
        if (!$site || $page->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بحذف هذه الصفحة.');
        }
        $page->delete();
        return redirect()->route('tenant.dashboard')->with('success', 'تم حذف الصفحة.')->with('active_tab', 'pages');
    }

    /**
     * Update Lead Status
     */
    public function updateLeadStatus(Request $request, Lead $lead)
    {
        $site = $this->currentSite();
        if (!$site || $lead->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بتعديل هذا الطلب.');
        }

        $validated = $request->validate([
            'status' => 'required|string|in:new,contacted,completed,cancelled',
        ]);

        $lead->update(['status' => $validated['status']]);

        if ($request->expectsJson() || $request->ajax()) {
            $allLeadsCount = $site->leads()->count();
            $newCount = $site->leads()->where('status', 'new')->count();
            return response()->json([
                'success' => true,
                'status' => $lead->status,
                'status_label' => $lead->status_label,
                'status_badge_class' => $lead->status_badge_class,
                'new_leads_count' => $newCount,
                'status_counts' => [
                    'all' => $allLeadsCount,
                    'new' => $newCount,
                    'contacted' => $site->leads()->where('status', 'contacted')->count(),
                    'completed' => $site->leads()->where('status', 'completed')->count(),
                    'cancelled' => $site->leads()->where('status', 'cancelled')->count(),
                ],
                'message' => 'تم تحديث حالة الطلب بنجاح.',
            ]);
        }

        return back()->with('success', 'تم تحديث حالة الطلب.')->with('active_tab', 'leads');
    }

    /**
     * Delete Lead
     */
    public function destroyLead(Lead $lead)
    {
        $site = $this->currentSite();
        if (!$site || $lead->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بحذف هذا الطلب.');
        }
        $lead->delete();
        return back()->with('success', 'تم حذف الطلب.')->with('active_tab', 'leads');
    }

    /**
     * Export Smart Cart Orders to CSV (Excel Compatible UTF-8 BOM)
     */
    public function exportOrders()
    {
        $site = $this->currentSite();
        if (!$site) abort(404);

        $orders = $site->orders()->latest()->get();
        $fileName = 'orders_' . $site->slug . '_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $safeCell = static function ($value): string {
            $str = (string) ($value ?? '');
            return preg_match('/^[=+\-@\t\r]/', $str) ? ("'" . $str) : $str;
        };

        $callback = function () use ($orders, $safeCell) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['رقم الطلب', 'العميل', 'الجوال', 'العنوان', 'المنتجات', 'المجموع الفرعي', 'الخصم', 'التوصيل', 'الإجمالي النهائي', 'العملة', 'الكوبون', 'المصدر (UTM)', 'الحالة', 'التاريخ']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $safeCell($order->order_number),
                    $safeCell($order->customer_name ?? '-'),
                    $safeCell($order->customer_phone ?? '-'),
                    $safeCell($order->customer_address ?? '-'),
                    $safeCell($order->items_summary),
                    $order->subtotal,
                    $order->discount_amount,
                    $order->delivery_fee,
                    $order->total,
                    $safeCell($order->currency ?? 'ر.س'),
                    $safeCell($order->coupon_code ?? '-'),
                    $safeCell($order->utm_source ?: 'direct'),
                    $safeCell($order->status_label),
                    $order->created_at ? $order->created_at->format('Y-m-d H:i') : '-',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Update Smart Cart Order Status
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $site = $this->currentSite();
        if (!$site || $order->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بتعديل هذا الطلب.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order->update(['status' => $validated['status']]);

        if ($request->expectsJson() || $request->ajax()) {
            $rawStats = $site->orders()
                ->reorder()
                ->selectRaw('status, COUNT(*) as total_count, COALESCE(SUM(total), 0) as total_sum')
                ->groupBy('status')
                ->get()
                ->keyBy('status');

            $newCount = (int) ($rawStats->get('new')->total_count ?? 0);
            $cancelledCount = (int) ($rawStats->get('cancelled')->total_count ?? 0);
            $allCount = (int) $rawStats->sum('total_count');
            $revenue = round((float) $rawStats->toBase()->filter(fn ($row, $status) => $status !== 'cancelled')->sum('total_sum'), 2);
            $activeCount = max(0, $allCount - $cancelledCount);
            $avgValue = $activeCount > 0 ? round($revenue / $activeCount, 2) : 0.0;

            return response()->json([
                'success' => true,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'status_badge_class' => $order->status_badge_class,
                'new_orders_count' => $newCount,
                'orders_revenue' => $revenue,
                'avg_order_value' => $avgValue,
                'currency' => $site->effective_commerce['currency'] ?? 'ر.س',
                'status_counts' => [
                    'all' => $allCount,
                    'new' => $newCount,
                    'confirmed' => (int) ($rawStats->get('confirmed')->total_count ?? 0),
                    'preparing' => (int) ($rawStats->get('preparing')->total_count ?? 0),
                    'delivered' => (int) ($rawStats->get('delivered')->total_count ?? 0),
                    'cancelled' => (int) ($rawStats->get('cancelled')->total_count ?? 0),
                ],
                'message' => 'تم تحديث حالة الطلب بنجاح.',
            ]);
        }

        return back()->with('success', 'تم تحديث حالة الطلب.')->with('active_tab', 'orders');
    }

    /**
     * Delete Smart Cart Order
     */
    public function destroyOrder(Order $order)
    {
        $site = $this->currentSite();
        if (!$site || $order->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بحذف هذا الطلب.');
        }

        $order->delete();
        return back()->with('success', 'تم حذف الطلب.')->with('active_tab', 'orders');
    }

    /**
     * Delete Single Gallery Photo
     */
    public function destroyGalleryPhoto(int $index)
    {
        $site = $this->currentSite();
        if (!$site) abort(404);

        $gallery = is_array($site->gallery) ? $site->gallery : [];
        if (isset($gallery[$index])) {
            $item = $gallery[$index];
            $path = is_array($item) ? ($item['path'] ?? '') : (string) $item;
            if (!empty($path) && !str_starts_with($path, 'http')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
            }
            unset($gallery[$index]);
            $site->update(['gallery' => array_values($gallery)]);
        }

        return redirect()->route('tenant.dashboard')->with('success', 'تم حذف الصورة من المعرض بنجاح.')->with('active_tab', 'gallery');
    }

    /**
     * Store Product
     */
    public function storeProduct(Request $request)
    {
        $site = $this->currentSite();
        if (!$site) abort(404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|max:5120',
        ]);

        $salePrice = !is_null($validated['sale_price'] ?? null)
            ? $validated['sale_price']
            : ($validated['discount_price'] ?? null);

        $imagePath = $validated['image'] ?? null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('uploads/products', 'public');
        }

        $site->products()->create([
            'name' => $validated['name'],
            'category' => !empty(trim($validated['category'] ?? '')) ? trim($validated['category']) : 'عام',
            'price' => $validated['price'],
            'sale_price' => $salePrice,
            'badge' => $validated['badge'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_available' => $request->has('is_available') ? $request->boolean('is_available') : true,
            'sort_order' => $site->products()->count() + 1,
        ]);

        return redirect()->route('tenant.dashboard')->with('success', 'تمت إضافة المنتج بنجاح إلى الكتالوج!')->with('active_tab', 'products');
    }

    /**
     * Update Product
     */
    public function updateProduct(Request $request, Product $product)
    {
        $site = $this->currentSite();
        if (!$site || $product->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بتعديل هذا المنتج.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'badge' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|string|max:1000',
            'image_file' => 'nullable|image|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $imagePath = $request->filled('image') ? $validated['image'] : $product->image;
        if ($request->hasFile('image_file')) {
            if (!empty($product->image) && !str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image_file')->store('uploads/products', 'public');
        }

        $product->update([
            'name' => $validated['name'],
            'category' => !empty(trim($validated['category'] ?? '')) ? trim($validated['category']) : ($product->category ?? 'عام'),
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'] ?? null,
            'badge' => $validated['badge'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available', $product->is_available),
            'sort_order' => $validated['sort_order'] ?? $product->sort_order,
        ]);

        return redirect()->route('tenant.dashboard')->with('success', 'تم تحديث بيانات المنتج بنجاح!')->with('active_tab', 'products');
    }

    /**
     * Toggle Product Availability
     */
    public function toggleProduct(Request $request, Product $product)
    {
        $site = $this->currentSite();
        if (!$site || $product->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بتعديل هذا المنتج.');
        }
        $product->update(['is_available' => !$product->is_available]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_available' => (bool) $product->is_available,
                'message' => $product->is_available ? 'تم تفعيل عرض المنتج في المتجر.' : 'تم إخفاء المنتج من المتجر.',
            ]);
        }

        return back()->with('success', 'تم تحديث حالة توفر المنتج.')->with('active_tab', 'products');
    }

    /**
     * Destroy Product
     */
    public function destroyProduct(Product $product)
    {
        $site = $this->currentSite();
        if (!$site || $product->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بحذف هذا المنتج.');
        }
        if (!empty($product->image) && !str_starts_with($product->image, 'http')) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('tenant.dashboard')->with('success', 'تم حذف المنتج من الكتالوج بنجاح.')->with('active_tab', 'products');
    }

    /**
     * Verify Custom Domain DNS configuration
     */
    public function verifyDomain(Request $request)
    {
        $site = $this->currentSite();
        if (!$site) {
            abort(404);
        }

        $domain = strtolower(trim((string) $request->input('domain', $site->custom_domain ?? '')));
        $domain = preg_replace('#^https?://#', '', $domain);
        $domain = explode('/', $domain)[0];

        if ($domain === '' || !filter_var('http://' . $domain, FILTER_VALIDATE_URL)) {
            return response()->json([
                'connected' => false,
                'message' => 'يرجى إدخال اسم نطاق صحيح أولاً (مثال: mycompany.com).',
            ], 422);
        }

        $expectedTarget = ($site->subdomain ?? $site->slug) . '.' . config('app.main_domain', 'fakrtak.com');
        $cnameRecords = @dns_get_record($domain, DNS_CNAME) ?: [];
        $wwwRecords = @dns_get_record('www.' . preg_replace('/^www\./', '', $domain), DNS_CNAME) ?: [];
        $aRecords = @dns_get_record($domain, DNS_A) ?: [];

        $matchedCname = false;
        foreach (array_merge($cnameRecords, $wwwRecords) as $rec) {
            $target = rtrim(strtolower((string) ($rec['target'] ?? '')), '.');
            if ($target !== '' && ($target === strtolower($expectedTarget) || str_ends_with($target, '.' . strtolower((string) config('app.main_domain', 'fakrtak.com'))))) {
                $matchedCname = true;
                break;
            }
        }

        $detectedIps = array_values(array_filter(array_map(fn ($r) => $r['ip'] ?? null, $aRecords)));

        if ($matchedCname) {
            return response()->json([
                'connected' => true,
                'message' => "النطاق {$domain} مربوط بنجاح عبر CNAME وجاهز للعمل.",
                'ips' => $detectedIps,
            ]);
        }

        if (!empty($detectedIps)) {
            return response()->json([
                'connected' => false,
                'has_a_record' => true,
                'ips' => $detectedIps,
                'message' => "النطاق يشير حالياً إلى IP (" . implode(', ', $detectedIps) . "). تأكد من مطابقته لعنوان السيرفر أو إضافة CNAME لـ {$expectedTarget}.",
            ]);
        }

        return response()->json([
            'connected' => false,
            'message' => "لم يتم العثور على سجلات DNS صالحة للنطاق {$domain} حتى الآن. قد يستغرق انتشار DNS من 10 دقائق حتى 24 ساعة.",
        ]);
    }

    /**
     * Update Tenant Account Profile & Password
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:50',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($validated['new_password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة.']);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? $user->phone;
        $user->save();

        return redirect()->route('tenant.dashboard')->with('success', 'تم تحديث بيانات حسابك بنجاح.')->with('active_tab', 'account');
    }

    /**
     * Safely resolve an editor image input (uploaded file replaces old local asset, or sanitized URL/path).
     */
    protected function resolveEditorImageInput(?string $url, ?string $existing, $uploadedFile, string $folder = 'uploads/themes'): string
    {
        $val = trim((string) ($url ?? ($existing ?? '')));
        if ($val !== '' && preg_match('/^\s*(javascript|data|vbscript):/i', $val)) {
            $val = '';
        }
        if ($uploadedFile && method_exists($uploadedFile, 'isValid') && $uploadedFile->isValid()) {
            Site::deleteLocalAsset($existing);
            $val = $uploadedFile->store($folder, 'public');
        }
        return $val;
    }
}
