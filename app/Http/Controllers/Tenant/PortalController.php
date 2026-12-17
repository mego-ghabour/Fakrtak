<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Product;
use App\Models\Site;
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
     * Tenant Client Dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $site = $user->site;
        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        $leadStatusFilter = $request->query('lead_status', 'all');
        $leadSearch = trim((string) $request->query('lead_search', ''));

        if ($site) {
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
            $recentLeads = $site->leads()->limit(5)->get();
        } else {
            $leads = collect();
            $recentLeads = collect();
        }

        $pages = $site ? $site->pages()->latest()->get() : collect();
        $products = $site ? $site->products : collect();
        $totalLeadsCount = $site ? $site->leads()->count() : 0;
        $newLeadsCount = $site ? $site->leads()->where('status', 'new')->count() : 0;
        $leadStatusCounts = [
            'all' => $totalLeadsCount,
            'new' => $newLeadsCount,
            'contacted' => $site ? $site->leads()->where('status', 'contacted')->count() : 0,
            'completed' => $site ? $site->leads()->where('status', 'completed')->count() : 0,
            'cancelled' => $site ? $site->leads()->where('status', 'cancelled')->count() : 0,
        ];

        // 14-Day Daily Analytics Series & Top Requested Services
        $dailySeries = [];
        $topServices = collect();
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
        }

        return view('tenant.dashboard', compact(
            'user', 'site', 'themes', 'activities',
            'leads', 'recentLeads', 'pages', 'products',
            'totalLeadsCount', 'newLeadsCount', 'leadStatusCounts',
            'leadStatusFilter', 'leadSearch',
            'dailySeries', 'topServices'
        ));
    }

    /**
     * Visual Website Editor Studio (تصميم المتجر)
     */
    public function editor()
    {
        $user = Auth::user();
        $site = $user->site;

        if (!$site) {
            return redirect()->route('tenant.dashboard')->with('error', 'يرجى تدشين المتجر أولاً.');
        }

        $themes = ThemeManager::all();
        $activities = BusinessActivityManager::all();
        $currentTheme = ThemeManager::get($site->theme);
        $products = $site->products;

        return view('tenant.editor', compact('user', 'site', 'themes', 'activities', 'currentTheme', 'products'));
    }

    /**
     * Update Tenant's site details (Branding, Pixels, Favicon, Social, Contact, Maps)
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $site = $user->site;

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
            // WhatsApp / OpenGraph Social Preview
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
            'og_image_file' => 'nullable|image|max:5120',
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
            if ($request->has('stats_values')) {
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
            if ($request->has('process_titles')) {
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
            if ($request->has('faq_questions')) {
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
            $pNames = (array) $request->input('partners_names', []);
            $pLogos = (array) $request->input('partners_logos', []);
            $pUrls = (array) $request->input('partners_urls', []);
            $pFiles = $request->file('partners_logo_files', []);

            $partnerItems = [];
            $maxRows = max(count($pNames), count($pLogos), is_array($pFiles) ? count($pFiles) : 0);
            for ($idx = 0; $idx < $maxRows; $idx++) {
                $cleanName = trim((string) ($pNames[$idx] ?? ''));
                $cleanLogo = trim((string) ($pLogos[$idx] ?? ''));
                $cleanUrl = Site::sanitizeNavUrl($pUrls[$idx] ?? '') ?? '';

                if (isset($pFiles[$idx]) && $pFiles[$idx] && $pFiles[$idx]->isValid()) {
                    $cleanLogo = $pFiles[$idx]->store('uploads/partners/' . $site->id, 'public');
                }

                if ($cleanName !== '' || $cleanLogo !== '') {
                    $partnerItems[] = [
                        'name' => $cleanName ?: 'شريك نجاح',
                        'logo' => $cleanLogo,
                        'url' => $cleanUrl,
                    ];
                }
            }

            $currentCustom['partners'] = [
                'title' => trim((string) $request->input('partners_title', '')),
                'subtitle' => trim((string) $request->input('partners_subtitle', '')),
                'items' => $partnerItems,
            ];
            $customModified = true;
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

        if ($customModified) {
            $validated['custom_fields'] = $currentCustom;
        }

        // Handle Section Reordering
        if ($request->has('section_order')) {
            $rawOrder = (array) $request->input('section_order', []);
            $validKeys = Site::defaultSectionOrder();
            $filtered = array_values(array_intersect($rawOrder, $validKeys));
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
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:100',
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:255',
        ]);

        $slug = Str::slug($validated['slug'] ?? $validated['title']);
        if (empty($slug)) {
            $slug = 'page-' . rand(100, 999);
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
            'content' => $validated['content'],
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => $request->has('is_published') ? $request->boolean('is_published') : true,
        ]);

        return redirect()->route('tenant.dashboard')->with('success', 'تمت إضافة الصفحة التعريفية بنجاح!')->with('active_tab', 'pages');
    }

    /**
     * Update Custom Page
     */
    public function updatePage(Request $request, Page $page)
    {
        $site = Auth::user()->site;
        if (!$site || $page->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بتعديل هذه الصفحة.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:100',
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:255',
        ]);

        $slug = Str::slug($validated['slug'] ?? $validated['title']);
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
            'content' => $validated['content'],
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('tenant.dashboard')->with('success', 'تم تحديث الصفحة التعريفية بنجاح!')->with('active_tab', 'pages');
    }

    /**
     * Export Leads to CSV (Excel Compatible with UTF-8 BOM)
     */
    public function exportLeads()
    {
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;
        if (!$site || $lead->site_id !== $site->id) {
            abort(403, 'غير مصرح لك بحذف هذا الطلب.');
        }
        $lead->delete();
        return back()->with('success', 'تم حذف الطلب.')->with('active_tab', 'leads');
    }

    /**
     * Delete Single Gallery Photo
     */
    public function destroyGalleryPhoto(int $index)
    {
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;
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
        $site = Auth::user()->site;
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
}
