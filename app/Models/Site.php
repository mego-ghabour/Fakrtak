<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Site extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'social_links' => 'array',
        'features' => 'array',
        'services' => 'array',
        'testimonials' => 'array',
        'gallery' => 'array',
        'section_toggles' => 'array',
        'section_order' => 'array',
        'custom_fields' => 'array',
        'is_published' => 'boolean',
        'seo_indexable' => 'boolean',
        'allow_custom_css' => 'boolean',
        'allow_custom_js' => 'boolean',
        'hide_platform_branding' => 'boolean',
        'expires_at' => 'datetime',
        'views_count' => 'integer',
        'whatsapp_clicks' => 'integer',
    ];

    protected static function booted(): void
    {
        $flushSiteCaches = static function (Site $site): void {
            \Illuminate\Support\Facades\Cache::forget('platform_sitemap_xml');
            $mainDomain = preg_replace('/^www\./', '', strtolower((string) config('app.main_domain', 'fakrtak.com')));
            $domains = array_filter([
                $site->custom_domain,
                $site->getOriginal('custom_domain'),
            ]);
            foreach ($domains as $d) {
                $clean = preg_replace('/^www\./', '', strtolower((string) $d));
                \Illuminate\Support\Facades\Cache::forget("tenant_host:{$clean}");
                \Illuminate\Support\Facades\Cache::forget("tenant_host:www.{$clean}");
            }
            $subs = array_filter([
                $site->subdomain,
                $site->slug,
                $site->getOriginal('subdomain'),
                $site->getOriginal('slug'),
            ]);
            foreach ($subs as $sub) {
                $s = strtolower((string) $sub);
                \Illuminate\Support\Facades\Cache::forget("tenant_sub:{$s}");
                \Illuminate\Support\Facades\Cache::forget("tenant_host:{$s}.{$mainDomain}");
            }
        };

        static::saved($flushSiteCaches);

        static::deleting(function (Site $site) use ($flushSiteCaches) {
            $flushSiteCaches($site);
            foreach (['logo', 'favicon', 'hero_image', 'about_image', 'og_image'] as $field) {
                self::deleteLocalAsset($site->{$field});
            }

            $footerLogo = $site->custom_fields['footer']['logo'] ?? null;
            self::deleteLocalAsset(is_string($footerLogo) ? $footerLogo : null);

            $partners = $site->custom_fields['partners']['items'] ?? [];
            if (is_array($partners)) {
                foreach ($partners as $partner) {
                    if (is_array($partner) && !empty($partner['logo'])) {
                        self::deleteLocalAsset((string) $partner['logo']);
                    }
                }
            }

            $customSections = $site->custom_fields['custom_sections'] ?? [];
            if (is_array($customSections)) {
                foreach ($customSections as $cs) {
                    if (is_array($cs) && !empty($cs['image'])) {
                        self::deleteLocalAsset((string) $cs['image']);
                    }
                }
            }

            if (is_array($site->gallery)) {
                foreach ($site->gallery as $entry) {
                    $path = is_array($entry) ? ($entry['path'] ?? '') : (string) $entry;
                    self::deleteLocalAsset($path);
                }
            }

            foreach ($site->products()->get(['id', 'image']) as $product) {
                self::deleteLocalAsset($product->image);
            }
        });
    }

    /**
     * Delete a locally stored public asset if it is a relative storage path
     */
    public static function deleteLocalAsset(?string $path): void
    {
        $path = trim((string) $path);
        if ($path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return;
        }
        Storage::disk('public')->delete($path);
    }

    /**
     * Tenant Owner Relationship
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Customer Inquiries / Leads
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class)->latest();
    }

    /**
     * Smart Cart Orders
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->latest();
    }

    /**
     * Daily aggregated analytics stats
     */
    public function dailyStats(): HasMany
    {
        return $this->hasMany(SiteDailyStat::class)->orderBy('date', 'asc');
    }

    /**
     * Daily UTM & Referral Traffic Sources
     */
    public function trafficSources(): HasMany
    {
        return $this->hasMany(SiteTrafficSource::class)->orderBy('date', 'asc');
    }

    /**
     * Record a daily analytics event ('views', 'whatsapp_clicks', 'leads_count')
     */
    public function recordDailyStat(string $metric): void
    {
        SiteDailyStat::record($this->id, $metric);
    }

    /**
     * Custom Static / Informational Pages
     */
    public function pages(): HasMany
    {
        return $this->hasMany(Page::class)->latest();
    }

    /**
     * Published pages only
     */
    public function publishedPages()
    {
        return $this->pages()->where('is_published', true);
    }

    /**
     * Products relationship
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('sort_order', 'asc')->orderBy('id', 'desc');
    }

    /**
     * Available products only
     */
    public function availableProducts()
    {
        return $this->products()->where('is_available', true);
    }

    /**
     * Check if a specific section is visible
     */
    public function isSectionVisible(string $section, bool $default = true): bool
    {
        if (empty($this->section_toggles) || !is_array($this->section_toggles)) {
            return $default;
        }

        if (array_key_exists($section, $this->section_toggles)) {
            return (bool) $this->section_toggles[$section];
        }

        // Normalize contact / contact_form alias across dashboard, controller, and themes
        $aliases = [
            'contact' => 'contact_form',
            'contact_form' => 'contact',
        ];
        if (isset($aliases[$section]) && array_key_exists($aliases[$section], $this->section_toggles)) {
            return (bool) $this->section_toggles[$aliases[$section]];
        }

        return $default;
    }

    /**
     * Check if a section is enabled (alias of isSectionVisible)
     */
    public function isSectionEnabled(string $section, bool $default = true): bool
    {
        return $this->isSectionVisible($section, $default);
    }

    /**
     * Default list of sections in order
     */
    public static function defaultSectionOrder(): array
    {
        return [
            'hero',
            'partners',
            'about',
            'stats',
            'features',
            'countdown',
            'products',
            'services',
            'process',
            'gallery',
            'testimonials',
            'faq',
            'cta',
            'contact',
            'map',
        ];
    }

    /**
     * Section definitions with Arabic labels and icons
     */
    public static function sectionDefinitions(): array
    {
        return [
            'hero' => [
                'name' => 'الواجهة الرئيسية والبانر الترحيبي',
                'en_name' => 'Hero Banner',
                'icon' => 'fa-rocket',
                'color' => 'bg-indigo-100 text-indigo-600',
            ],
            'partners' => [
                'name' => 'شركاء النجاح وشعارات العملاء (Swiper)',
                'en_name' => 'Partners & Clients Slider',
                'icon' => 'fa-handshake',
                'color' => 'bg-teal-100 text-teal-700',
            ],
            'about' => [
                'name' => 'من نحن وقصة العلامة التجارية',
                'en_name' => 'About & Brand Story',
                'icon' => 'fa-building-user',
                'color' => 'bg-sky-100 text-sky-600',
            ],
            'stats' => [
                'name' => 'الأرقام والإنجازات القياسية',
                'en_name' => 'Stats & Milestones',
                'icon' => 'fa-chart-line',
                'color' => 'bg-cyan-100 text-cyan-700',
            ],
            'features' => [
                'name' => 'مميزاتنا ولماذا تختارنا',
                'en_name' => 'Features & Badges',
                'icon' => 'fa-star',
                'color' => 'bg-amber-100 text-amber-600',
            ],
            'countdown' => [
                'name' => 'العرض المؤقت والعدّاد التنازلي',
                'en_name' => 'Countdown Flash Offer',
                'icon' => 'fa-hourglass-half',
                'color' => 'bg-rose-100 text-rose-700',
            ],
            'products' => [
                'name' => 'المنتجات والكتالوج المصور (مع طلب واتساب مباشر)',
                'en_name' => 'Products & Catalog',
                'icon' => 'fa-bag-shopping',
                'color' => 'bg-emerald-100 text-emerald-600',
            ],
            'services' => [
                'name' => 'الخدمات أو قائمة الأسعار',
                'en_name' => 'Services & Pricing',
                'icon' => 'fa-briefcase',
                'color' => 'bg-blue-100 text-blue-600',
            ],
            'process' => [
                'name' => 'آلية العمل وخطوات التنفيذ',
                'en_name' => 'How It Works',
                'icon' => 'fa-list-check',
                'color' => 'bg-orange-100 text-orange-600',
            ],
            'gallery' => [
                'name' => 'معرض الصور والأعمال',
                'en_name' => 'Photo Gallery',
                'icon' => 'fa-images',
                'color' => 'bg-pink-100 text-pink-600',
            ],
            'testimonials' => [
                'name' => 'آراء وتجارب العملاء',
                'en_name' => 'Client Testimonials',
                'icon' => 'fa-comments',
                'color' => 'bg-purple-100 text-purple-600',
            ],
            'faq' => [
                'name' => 'الأسئلة الشائعة والإجابات',
                'en_name' => 'FAQ Accordion',
                'icon' => 'fa-circle-question',
                'color' => 'bg-violet-100 text-violet-600',
            ],
            'cta' => [
                'name' => 'بانر العرض الخاص والدعوة للطلب',
                'en_name' => 'Promotional CTA Banner',
                'icon' => 'fa-bullhorn',
                'color' => 'bg-rose-100 text-rose-600',
            ],
            'contact' => [
                'name' => 'نموذج إرسال الرسائل والتواصل',
                'en_name' => 'Lead Contact Form',
                'icon' => 'fa-paper-plane',
                'color' => 'bg-emerald-100 text-emerald-600',
            ],
            'map' => [
                'name' => 'خريطة المقر الجغرافي',
                'en_name' => 'Google Map Embed',
                'icon' => 'fa-location-dot',
                'color' => 'bg-teal-100 text-teal-600',
            ],
        ];
    }

    /**
     * Effective Section Order (standard sections + any active custom:* sections)
     */
    public function getEffectiveSectionOrderAttribute(): array
    {
        $default = self::defaultSectionOrder();
        $customKeys = array_map(
            static fn ($sec) => 'custom:' . $sec['id'],
            $this->custom_sections
        );
        $allowed = array_merge($default, $customKeys);

        if (empty($this->section_order) || !is_array($this->section_order)) {
            return array_values(array_unique(array_merge($default, $customKeys)));
        }

        $order = array_values(array_intersect($this->section_order, $allowed));
        foreach ($allowed as $sec) {
            if (!in_array($sec, $order, true)) {
                $order[] = $sec;
            }
        }

        return $order;
    }

    /**
     * Get normalized custom dynamic sections created by the merchant in the Visual Editor
     */
    public function getCustomSectionsAttribute(): array
    {
        $raw = $this->custom_fields['custom_sections'] ?? [];
        if (!is_array($raw)) {
            return [];
        }

        $out = [];
        foreach ($raw as $item) {
            if (!is_array($item)) {
                continue;
            }
            $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($item['id'] ?? ''));
            if ($id === '') {
                continue;
            }
            $type = in_array(($item['type'] ?? 'split'), ['split', 'banner', 'video', 'highlights'], true)
                ? $item['type']
                : 'split';

            $bullets = [];
            foreach ((array) ($item['bullets'] ?? []) as $b) {
                $bStr = trim((string) $b);
                if ($bStr !== '') {
                    $bullets[] = $bStr;
                }
            }

            $out[] = [
                'id' => $id,
                'type' => $type,
                'visible' => array_key_exists('visible', $item) ? (bool) $item['visible'] : true,
                'badge' => trim((string) ($item['badge'] ?? '')),
                'title' => trim((string) ($item['title'] ?? '')),
                'subtitle' => trim((string) ($item['subtitle'] ?? '')),
                'content' => trim((string) ($item['content'] ?? '')),
                'button_text' => trim((string) ($item['button_text'] ?? '')),
                'button_url' => self::sanitizeNavUrl($item['button_url'] ?? '') ?? '',
                'image' => trim((string) ($item['image'] ?? '')),
                'image_url' => self::resolveImageUrl($item['image'] ?? null),
                'video_url' => trim((string) ($item['video_url'] ?? '')),
                'video_embed_url' => self::parseVideoEmbedUrl($item['video_url'] ?? ''),
                'layout' => ($item['layout'] ?? 'image_left') === 'image_right' ? 'image_right' : 'image_left',
                'theme_style' => in_array(($item['theme_style'] ?? 'light'), ['light', 'dark', 'brand'], true) ? $item['theme_style'] : 'light',
                'bullets' => array_slice($bullets, 0, 4),
            ];
        }

        return $out;
    }

    public function getCustomSectionByKey(string $sectionKey): ?array
    {
        if (!str_starts_with($sectionKey, 'custom:')) {
            return null;
        }
        $targetId = substr($sectionKey, 7);
        foreach ($this->custom_sections as $sec) {
            if ($sec['id'] === $targetId) {
                return $sec;
            }
        }
        return null;
    }

    /**
     * Parse YouTube or Vimeo link into a safe embed URL
     */
    public static function parseVideoEmbedUrl(?string $raw): ?string
    {
        $url = trim((string) $raw);
        if ($url === '') {
            return null;
        }

        if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        if (preg_match('#vimeo\.com/(?:video/)?(\d{6,12})#', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }

        return null;
    }

    /**
     * Get ordered sections helper
     */
    public function getOrderedSections(): array
    {
        return $this->effective_section_order;
    }

    /**
     * Check if the site subscription is suspended or expired
     */
    public function isSuspended(): bool
    {
        if ($this->subscription_status === 'suspended' || $this->subscription_status === 'expired') {
            return true;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return true;
        }

        return false;
    }

    /**
     * Check if the site subscription is specifically expired
     */
    public function isExpired(): bool
    {
        return $this->subscription_status === 'expired' || ($this->expires_at && $this->expires_at->isPast());
    }

    /**
     * Get rich subscription details & badge
     */
    public function getSubscriptionInfoAttribute(): array
    {
        $status = $this->subscription_status ?? 'active';
        $daysRemaining = null;
        $isExpiringSoon = false;

        if ($this->expires_at) {
            $now = Carbon::now();
            if ($this->expires_at->isPast()) {
                $status = 'expired';
                $daysRemaining = (int) $now->diffInDays($this->expires_at, false); // negative
            } else {
                $daysRemaining = (int) $now->diffInDays($this->expires_at, false);
                if ($daysRemaining <= 7) {
                    $isExpiringSoon = true;
                }
            }
        }

        if ($status === 'suspended') {
            return [
                'status' => 'suspended',
                'label' => 'موقوف مؤقتاً',
                'color' => 'red',
                'bg' => 'bg-[#ffedea] text-[#831c1e] border-[#f5c2ba]',
                'days_remaining' => $daysRemaining,
                'is_expiring_soon' => false,
            ];
        }

        if ($status === 'expired') {
            return [
                'status' => 'expired',
                'label' => 'منتهي الصلاحية',
                'color' => 'rose',
                'bg' => 'bg-[#ffedea] text-[#831c1e] border-[#f5c2ba]',
                'days_remaining' => $daysRemaining,
                'is_expiring_soon' => false,
            ];
        }

        if ($isExpiringSoon) {
            return [
                'status' => 'expiring',
                'label' => "ينتهي قريباً ({$daysRemaining} يوم)",
                'color' => 'amber',
                'bg' => 'bg-[#fffbeb] text-[#92400e] border-[#fde68a]',
                'days_remaining' => $daysRemaining,
                'is_expiring_soon' => true,
            ];
        }

        return [
            'status' => 'active',
            'label' => 'نشط ويعمل',
            'color' => 'emerald',
            'bg' => 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]',
            'days_remaining' => $daysRemaining,
            'is_expiring_soon' => false,
        ];
    }

    /**
     * Conversion rate calculation (WhatsApp Clicks + Leads / Views)
     */
    public function getConversionRateAttribute(): float
    {
        $views = max(1, (int) $this->views_count);
        $conversions = (int) $this->whatsapp_clicks + (int) $this->leads()->count();
        return round(($conversions / $views) * 100, 1);
    }

    /**
     * Check if custom announcement bar is enabled
     */
    public function hasAnnouncement(): bool
    {
        return !empty($this->custom_fields['announcement']['enabled'])
            && !empty($this->custom_fields['announcement']['text']);
    }

    public function getAnnouncementText(): ?string
    {
        return $this->custom_fields['announcement']['text'] ?? null;
    }

    public function getAnnouncementLink(): ?string
    {
        return self::sanitizeNavUrl($this->custom_fields['announcement']['link'] ?? null);
    }

    /**
     * Printable QR code URL
     */
    public function getQrCodeUrlAttribute(): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($this->public_url);
    }

    /**
     * Resolves uploaded image or direct URL
     */
    public function resolveImageUrl($path = null): string
    {
        if (is_array($path)) {
            $path = $path['path'] ?? $path['url'] ?? $path['image'] ?? null;
        }

        if (empty($path)) {
            return 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&fit=crop';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }

    /**
     * Resolves uploaded logo image or direct URL
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (empty($this->logo)) return null;
        if (str_starts_with($this->logo, 'http://') || str_starts_with($this->logo, 'https://')) {
            return $this->logo;
        }
        return asset('storage/' . $this->logo);
    }

    /**
     * Resolves Favicon URL
     */
    public function getFaviconUrlAttribute(): string
    {
        if (!empty($this->favicon)) {
            if (str_starts_with($this->favicon, 'http://') || str_starts_with($this->favicon, 'https://')) {
                return $this->favicon;
            }
            return asset('storage/' . $this->favicon);
        }
        return $this->logo_url ?? 'https://cdn-icons-png.flaticon.com/512/1006/1006771.png';
    }

    /**
     * Resolves uploaded hero image or direct URL
     */
    public function getHeroImageUrlAttribute(): ?string
    {
        if (empty($this->hero_image)) return null;
        if (str_starts_with($this->hero_image, 'http://') || str_starts_with($this->hero_image, 'https://')) {
            return $this->hero_image;
        }
        return asset('storage/' . $this->hero_image);
    }

    /**
     * Resolves OpenGraph Image URL
     */
    public function getOgImageUrlAttribute(): ?string
    {
        if (empty($this->og_image)) return null;
        if (str_starts_with($this->og_image, 'http://') || str_starts_with($this->og_image, 'https://')) {
            return $this->og_image;
        }
        return asset('storage/' . $this->og_image);
    }

    /**
     * Effective OpenGraph Title
     */
    public function getEffectiveOgTitleAttribute(): string
    {
        if (!empty($this->og_title)) {
            return $this->og_title;
        }
        return $this->business_name . ($this->tagline ? ' - ' . $this->tagline : '');
    }

    /**
     * Effective OpenGraph Description
     */
    public function getEffectiveOgDescriptionAttribute(): string
    {
        if (!empty($this->og_description)) {
            return $this->og_description;
        }
        return $this->hero_description ?: ($this->about_text ?: ($this->tagline ?: 'موقع إلكتروني احترافي متكامل مدعوم من رفاق'));
    }

    /**
     * Effective OpenGraph Image URL (Full Absolute URL)
     */
    public function getEffectiveOgImageUrlAttribute(): string
    {
        if ($this->og_image_url) {
            return $this->og_image_url;
        }
        if ($this->hero_image_url) {
            return $this->hero_image_url;
        }
        if ($this->logo_url) {
            return $this->logo_url;
        }
        return 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1200&h=630&fit=crop';
    }

    /**
     * Effective SEO Keywords string
     */
    public function getEffectiveSeoKeywordsAttribute(): string
    {
        if (!empty($this->seo_keywords)) {
            return $this->seo_keywords;
        }

        $parts = array_filter([
            $this->business_name,
            $this->tagline,
            $this->address,
        ]);

        return implode('، ', $parts);
    }

    /**
     * Whether search engines are allowed to index this site
     */
    public function isSeoIndexable(): bool
    {
        $flag = $this->seo_indexable === null ? true : (bool) $this->seo_indexable;

        return $flag && $this->is_published && !$this->isSuspended();
    }

    /**
     * Dynamic XML Sitemap URL for this site
     */
    public function getSitemapUrlAttribute(): string
    {
        if (!empty($this->custom_domain) || config('app.tenant_url_mode', 'path') === 'subdomain') {
            return rtrim($this->public_url, '/') . '/sitemap.xml';
        }

        return url("/site/{$this->slug}/sitemap.xml");
    }

    /**
     * Dynamic Robots.txt URL for this site
     */
    public function getRobotsUrlAttribute(): string
    {
        if (!empty($this->custom_domain) || config('app.tenant_url_mode', 'path') === 'subdomain') {
            return rtrim($this->public_url, '/') . '/robots.txt';
        }

        return url("/site/{$this->slug}/robots.txt");
    }

    /**
     * Dynamic llms.txt URL for AI search engines (ChatGPT / Perplexity)
     */
    public function getLlmsUrlAttribute(): string
    {
        if (!empty($this->custom_domain) || config('app.tenant_url_mode', 'path') === 'subdomain') {
            return rtrim($this->public_url, '/') . '/llms.txt';
        }

        return url("/site/{$this->slug}/llms.txt");
    }

    /**
     * Compute real-time SEO Health Score (0-100) and breakdown
     *
     * @return array{score: int, checks: array<string, bool>}
     */
    public function getSeoScoreAttribute(): array
    {
        $title = trim((string) $this->effective_og_title);
        $desc = trim((string) $this->effective_og_description);
        $titleLen = mb_strlen($title);
        $descLen = mb_strlen($desc);
        $hasPublishedPages = $this->relationLoaded('publishedPages')
            ? $this->publishedPages->isNotEmpty()
            : $this->publishedPages()->exists();

        $checks = [
            'title' => $titleLen >= 10 && $titleLen <= 75,
            'description' => $descLen >= 40 && $descLen <= 200,
            'keywords' => !empty(trim((string) $this->seo_keywords)),
            'image' => !empty($this->og_image) || !empty($this->hero_image) || !empty($this->logo),
            'favicon' => !empty($this->favicon) || !empty($this->logo),
            'indexable' => $this->isSeoIndexable(),
            'policies' => $hasPublishedPages,
            'contact' => (!empty($this->whatsapp) || !empty($this->phone)),
        ];

        $passed = count(array_filter($checks));
        $score = (int) round(($passed / count($checks)) * 100);

        return [
            'score' => $score,
            'checks' => $checks,
        ];
    }

    /**
     * Resolves Gallery item URLs
     *
     * @return array<int, array{path: string, url: string, caption: string|null}>
     */
    public function getGalleryItemsAttribute(): array
    {
        if (empty($this->gallery) || !is_array($this->gallery)) {
            return [];
        }

        $items = [];
        foreach ($this->gallery as $idx => $entry) {
            if (is_array($entry)) {
                $rawPath = $entry['path'] ?? $entry['url'] ?? $entry['image'] ?? '';
                $caption = $entry['caption'] ?? $entry['title'] ?? null;
            } else {
                $rawPath = (string) $entry;
                $caption = null;
            }

            if (empty($rawPath)) continue;

            $url = (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://'))
                ? $rawPath
                : asset('storage/' . $rawPath);

            $items[] = [
                'index' => $idx,
                'path' => $rawPath,
                'url' => $url,
                'caption' => $caption,
            ];
        }

        return $items;
    }

    /**
     * Human-readable Arabic subscription plan name
     */
    public function getPlanNameAttribute(): string
    {
        return match ($this->plan ?? 'lifetime') {
            'lifetime' => 'اشتراك دائم (مرة واحدة)',
            'basic' => 'الأساسية (Basic)',
            'pro' => 'الاحترافية (Pro)',
            'enterprise' => 'المتقدمة (Enterprise)',
            'free' => 'المجانية (Free)',
            default => 'اشتراك دائم (مرة واحدة)',
        };
    }

    /**
     * Clean phone number for tel: links
     */
    public function getCleanPhoneAttribute(): ?string
    {
        if (!$this->phone) return null;
        return preg_replace('/[^0-9+]/', '', $this->phone);
    }

    /**
     * Clean WhatsApp digits for API links (falls back to phone if whatsapp is empty)
     */
    public function getCleanWhatsappAttribute(): ?string
    {
        $source = $this->whatsapp ?: $this->phone;
        if (empty($source)) {
            return null;
        }
        $digits = preg_replace('/[^0-9]/', '', $source);
        return $digits !== '' ? $digits : null;
    }

    /**
     * Extract and sanitize Google Maps embed URL from raw URL or <iframe> snippet
     */
    public function getCleanMapIframeAttribute(): ?string
    {
        $raw = trim((string) ($this->map_iframe ?? ''));
        if ($raw === '') {
            return null;
        }

        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $matches)) {
            $url = trim($matches[1]);
        } else {
            $url = $raw;
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['https', 'http'], true) ? $url : null;
    }

    /**
     * Whatsapp direct link with pre-filled greeting
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        if (!$this->whatsapp) return null;
        $num = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if ($num === '') {
            return null;
        }
        $message = urlencode("مرحباً، أود الاستفسار بخصوص خدماتكم المعروضة على موقع {$this->business_name}");
        return "https://wa.me/{$num}?text={$message}";
    }

    /**
     * Get direct public URL
     */
    public function getPublicUrlAttribute(): string
    {
        $scheme = (request()->isSecure() || app()->isProduction()) ? 'https://' : 'http://';

        if (!empty($this->custom_domain)) {
            return $scheme . $this->custom_domain;
        }

        if (config('app.tenant_url_mode', 'path') !== 'subdomain') {
            return url('/site/' . $this->slug);
        }

        $sub = $this->subdomain ?? $this->slug;
        $host = request()->getHost();

        if (str_contains($host, 'localhost') || str_contains($host, '127.0.0.1')) {
            $port = request()->getPort();
            $portSuffix = ($port && $port != 80 && $port != 443) ? ":{$port}" : '';
            return "http://{$sub}.localhost{$portSuffix}";
        }

        return $scheme . "{$sub}." . config('app.main_domain', 'fakrtak.com');
    }

    /**
     * Get distinct product categories for this site
     */
    public function productCategories(): array
    {
        $cats = $this->products()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category')
            ->toArray();

        return array_values(array_unique(array_filter($cats)));
    }

    /**
     * Direct Path URL fallback
     */
    public function getPathUrlAttribute(): string
    {
        return url('/site/' . $this->slug);
    }

    /**
     * Short display URL/host without scheme for dashboards and previews
     */
    public function getDisplayUrlAttribute(): string
    {
        if (!empty($this->custom_domain)) {
            return $this->custom_domain;
        }

        $mainDomain = config('app.main_domain', 'fakrtak.com');

        if (config('app.tenant_url_mode', 'path') === 'subdomain') {
            $sub = $this->subdomain ?? $this->slug;
            return "{$sub}.{$mainDomain}";
        }

        return "{$mainDomain}/site/{$this->slug}";
    }

    /**
     * Get Arabic name of the business activity / sector
     */
    public function getBusinessTypeNameAttribute(): string
    {
        $type = $this->business_type ?: $this->theme;
        return \App\Services\BusinessActivityManager::getName($type);
    }

    /**
     * Get Arabic name of the design theme style
     */
    public function getThemeNameAttribute(): string
    {
        return \App\Services\ThemeManager::getName($this->theme);
    }

    /**
     * Accessible contrasting text color (#0f172a or #ffffff) for the site's primary color
     */
    public function getPrimaryContrastTextAttribute(): string
    {
        $hex = ltrim((string) ($this->primary_color ?: '#0f172a'), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (strlen($hex) !== 6 || !ctype_xdigit($hex)) {
            return '#ffffff';
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

        return $luminance > 0.42 ? '#0f172a' : '#ffffff';
    }

    /**
     * Theme visual tokens and layout variant for shared extra-section partials
     */
    public function getThemeSkinAttribute(): array
    {
        $skins = [
            'corporate' => [
                'is_dark' => false,
                'surface' => 'bg-white',
                'alt_surface' => 'bg-[#f8fafc]',
                'card' => 'bg-[#f8fafc]',
                'card_alt' => 'bg-white',
                'text' => 'text-slate-950',
                'muted' => 'text-slate-600',
                'border' => 'border-slate-200',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-xl',
                'btn_radius' => 'rounded-lg',
                'cta_bg' => 'bg-slate-950 text-white',
                'cta_muted' => 'text-slate-300',
                'stats_bg' => 'bg-slate-950 text-white',
                'about_variant' => 'split-architectural',
                'gallery_variant' => 'grid',
            ],
            'restaurant' => [
                'is_dark' => false,
                'surface' => 'bg-[#faf6f0]',
                'alt_surface' => 'bg-[#efe6d9]',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#faf6f0]',
                'text' => 'text-[#221812]',
                'muted' => 'text-[#5c4b40]',
                'border' => 'border-[#e6dcd0]',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-2xl',
                'btn_radius' => 'rounded-full',
                'cta_bg' => 'bg-[#221812] text-[#faf6f0]',
                'cta_muted' => 'text-[#d6c9ba]',
                'stats_bg' => 'bg-[#291d16] text-[#faf6f0]',
                'about_variant' => 'bistro-frame',
                'gallery_variant' => 'featured',
            ],
            'baantepa' => [
                'is_dark' => false,
                'surface' => 'bg-[#FFF8F3]',
                'alt_surface' => 'bg-[#FBF2E8]',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#FFF8F3]',
                'text' => 'text-[#29251F]',
                'muted' => 'text-[#5C4B40]',
                'border' => 'border-[#EAE0D5]',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-3xl',
                'btn_radius' => 'rounded-full',
                'cta_bg' => 'bg-[#D63C16] text-white',
                'cta_muted' => 'text-white/90',
                'stats_bg' => 'bg-[#29251F] text-[#FFF8F3]',
                'about_variant' => 'bistro-frame',
                'gallery_variant' => 'featured',
            ],
            'realestate' => [
                'is_dark' => false,
                'surface' => 'bg-white',
                'alt_surface' => 'bg-[#f4f5f7]',
                'card' => 'bg-[#f4f5f7]',
                'card_alt' => 'bg-white',
                'text' => 'text-slate-950',
                'muted' => 'text-slate-600',
                'border' => 'border-slate-200',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-2xl',
                'btn_radius' => 'rounded-lg',
                'cta_bg' => 'bg-[#0f172a] text-white',
                'cta_muted' => 'text-slate-300',
                'stats_bg' => 'bg-[#0f172a] text-white',
                'about_variant' => 'panorama',
                'gallery_variant' => 'featured',
            ],
            'law' => [
                'is_dark' => false,
                'surface' => 'bg-[#f6f4ef]',
                'alt_surface' => 'bg-white',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#f6f4ef]',
                'text' => 'text-[#161513]',
                'muted' => 'text-[#4a463f]',
                'border' => 'border-[#dfd9cd]',
                'accent_text' => 'text-[#92400e]',
                'radius' => 'rounded-xl',
                'btn_radius' => 'rounded-lg',
                'cta_bg' => 'bg-[#0e1015] text-white',
                'cta_muted' => 'text-zinc-300',
                'stats_bg' => 'bg-[#0e1015] text-white',
                'about_variant' => 'editorial-dossier',
                'gallery_variant' => 'grid',
            ],
            'medical' => [
                'is_dark' => false,
                'surface' => 'bg-white',
                'alt_surface' => 'bg-[#f3f9f8]',
                'card' => 'bg-[#f3f9f8]',
                'card_alt' => 'bg-white',
                'text' => 'text-[#0f2926]',
                'muted' => 'text-[#3b5450]',
                'border' => 'border-[#d5e8e4]',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-2xl',
                'btn_radius' => 'rounded-xl',
                'cta_bg' => 'bg-[#0f2926] text-white',
                'cta_muted' => 'text-teal-100',
                'stats_bg' => 'bg-[#134e4a] text-white',
                'about_variant' => 'clinical-card',
                'gallery_variant' => 'grid',
            ],
            'dental' => [
                'is_dark' => false,
                'surface' => 'bg-white',
                'alt_surface' => 'bg-[#F7FBFF]',
                'card' => 'bg-[#F7FBFF]',
                'card_alt' => 'bg-white',
                'text' => 'text-[#0F172A]',
                'muted' => 'text-[#5D6279]',
                'border' => 'border-[#E2E8F0]',
                'accent_text' => 'text-[#1565F5]',
                'radius' => 'rounded-3xl',
                'btn_radius' => 'rounded-full',
                'cta_bg' => 'bg-[#1565F5] text-white',
                'cta_muted' => 'text-blue-100',
                'stats_bg' => 'bg-[#041A46] text-white',
                'about_variant' => 'clinical-card',
                'gallery_variant' => 'grid',
            ],
            'qafila' => [
                'is_dark' => true,
                'surface' => 'bg-[#12062B]',
                'alt_surface' => 'bg-[#1b0b3d]',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#D6FF3D]',
                'text' => 'text-[#160A33]',
                'muted' => 'text-[#5A4E7A]',
                'border' => 'border-[#DDD5F2]',
                'accent_text' => 'text-[#6B34FF]',
                'radius' => 'rounded-2xl',
                'btn_radius' => 'rounded-full',
                'cta_bg' => 'bg-[#6B34FF] text-white',
                'cta_muted' => 'text-[#EDE6FF]',
                'stats_bg' => 'bg-[#12062B] text-white',
                'about_variant' => 'sharp-dark',
                'gallery_variant' => 'grid',
            ],
            'ayar' => [
                'is_dark' => false,
                'surface' => 'bg-white',
                'alt_surface' => 'bg-[#E4ECE9]',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#E4ECE9]',
                'text' => 'text-[#0C2223]',
                'muted' => 'text-[#48605F]',
                'border' => 'border-[#C9D6D2]',
                'accent_text' => 'text-[#0B3B3C]',
                'radius' => 'rounded-lg',
                'btn_radius' => 'rounded-md',
                'cta_bg' => 'bg-[#0B3B3C] text-white',
                'cta_muted' => 'text-[#CFE0DC]',
                'stats_bg' => 'bg-[#072829] text-white',
                'about_variant' => 'sharp-dark',
                'gallery_variant' => 'grid',
            ],
            'ters' => [
                'is_dark' => false,
                'surface' => 'bg-white',
                'alt_surface' => 'bg-[#F0EFF0]',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#FFC90A]',
                'text' => 'text-[#1C0709]',
                'muted' => 'text-[#6B4B4E]',
                'border' => 'border-[#DDD8D9]',
                'accent_text' => 'text-[#E1101F]',
                'radius' => 'rounded-md',
                'btn_radius' => 'rounded',
                'cta_bg' => 'bg-[#E1101F] text-white',
                'cta_muted' => 'text-[#F0D4D6]',
                'stats_bg' => 'bg-[#3D0408] text-white',
                'about_variant' => 'sharp-dark',
                'gallery_variant' => 'grid',
            ],
            'madar' => [
                'is_dark' => false,
                'surface' => 'bg-[#F6F5F1]',
                'alt_surface' => 'bg-white',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#0F7A54]',
                'text' => 'text-[#12211B]',
                'muted' => 'text-[#56635D]',
                'border' => 'border-[#E2E4DE]',
                'accent_text' => 'text-[#0F7A54]',
                'radius' => 'rounded-3xl',
                'btn_radius' => 'rounded-full',
                'cta_bg' => 'bg-[#0F7A54] text-white',
                'cta_muted' => 'text-emerald-100',
                'stats_bg' => 'bg-[#06120D] text-white',
                'about_variant' => 'editorial',
                'gallery_variant' => 'grid',
            ],
            'basma' => [
                'is_dark' => false,
                'surface' => 'bg-[#F3F7F2]',
                'alt_surface' => 'bg-[#CDEADD]',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#0B4A3D]',
                'text' => 'text-[#0A2A22]',
                'muted' => 'text-[#46625A]',
                'border' => 'border-[#0B4A3D]/15',
                'accent_text' => 'text-[#0B4A3D]',
                'radius' => 'rounded-3xl',
                'btn_radius' => 'rounded-full',
                'cta_bg' => 'bg-[#04291F] text-white',
                'cta_muted' => 'text-[#CFE8DD]',
                'stats_bg' => 'bg-[#04291F] text-white',
                'about_variant' => 'clinical-card',
                'gallery_variant' => 'grid',
            ],
            'fitness' => [
                'is_dark' => true,
                'surface' => 'bg-[#0b0b0e]',
                'alt_surface' => 'bg-[#121216]',
                'card' => 'bg-[#16161c]',
                'card_alt' => 'bg-[#121216]',
                'text' => 'text-white',
                'muted' => 'text-zinc-300',
                'border' => 'border-zinc-800',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-none',
                'btn_radius' => 'rounded-none',
                'cta_bg' => 'bg-primary text-white',
                'cta_muted' => 'text-white/90',
                'stats_bg' => 'bg-[#121216] text-white',
                'about_variant' => 'sharp-dark',
                'gallery_variant' => 'grid',
            ],
            'beauty' => [
                'is_dark' => false,
                'surface' => 'bg-[#fdf7f6]',
                'alt_surface' => 'bg-[#f5e9e6]',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#fdf7f6]',
                'text' => 'text-[#2a151c]',
                'muted' => 'text-[#5e414b]',
                'border' => 'border-[#eddcd9]',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-3xl',
                'btn_radius' => 'rounded-full',
                'cta_bg' => 'bg-[#4c0519] text-[#fdf7f6]',
                'cta_muted' => 'text-rose-100',
                'stats_bg' => 'bg-[#2a151c] text-[#fdf7f6]',
                'about_variant' => 'arched',
                'gallery_variant' => 'featured',
            ],
            'portfolio' => [
                'is_dark' => false,
                'surface' => 'bg-[#f5f4f0]',
                'alt_surface' => 'bg-white',
                'card' => 'bg-white',
                'card_alt' => 'bg-[#f5f4f0]',
                'text' => 'text-[#141414]',
                'muted' => 'text-[#4d4a43]',
                'border' => 'border-[#e2dfd7]',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-none',
                'btn_radius' => 'rounded-none',
                'cta_bg' => 'bg-[#141414] text-[#f5f4f0]',
                'cta_muted' => 'text-stone-300',
                'stats_bg' => 'bg-[#141414] text-[#f5f4f0]',
                'about_variant' => 'editorial-dossier',
                'gallery_variant' => 'featured',
            ],
            'tech' => [
                'is_dark' => true,
                'surface' => 'bg-[#060b14]',
                'alt_surface' => 'bg-[#0c1424]',
                'card' => 'bg-[#0d1526]',
                'card_alt' => 'bg-[#060b14]',
                'text' => 'text-white',
                'muted' => 'text-slate-300',
                'border' => 'border-[#1e2d4a]',
                'accent_text' => 'text-cyan-300',
                'radius' => 'rounded-2xl',
                'btn_radius' => 'rounded-xl',
                'cta_bg' => 'bg-[#0d1526] text-white',
                'cta_muted' => 'text-slate-300',
                'stats_bg' => 'bg-[#0c1424] text-white',
                'about_variant' => 'sharp-dark',
                'gallery_variant' => 'grid',
            ],
            'services' => [
                'is_dark' => false,
                'surface' => 'bg-white',
                'alt_surface' => 'bg-[#f7f8fa]',
                'card' => 'bg-[#f7f8fa]',
                'card_alt' => 'bg-white',
                'text' => 'text-zinc-950',
                'muted' => 'text-zinc-600',
                'border' => 'border-zinc-200',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-xl',
                'btn_radius' => 'rounded-xl',
                'cta_bg' => 'bg-[#18181b] text-white',
                'cta_muted' => 'text-zinc-300',
                'stats_bg' => 'bg-[#18181b] text-white',
                'about_variant' => 'split-architectural',
                'gallery_variant' => 'grid',
            ],
            'sajed' => [
                'is_dark' => false,
                'surface' => 'bg-white',
                'alt_surface' => 'bg-[#f6f8f7]',
                'card' => 'bg-[#f6f8f7]',
                'card_alt' => 'bg-white',
                'text' => 'text-[#0b1117]',
                'muted' => 'text-slate-600',
                'border' => 'border-[#e2e7e5]',
                'accent_text' => 'text-primary',
                'radius' => 'rounded-2xl',
                'btn_radius' => 'rounded-xl',
                'cta_bg' => 'bg-[#0b1117] text-white',
                'cta_muted' => 'text-slate-300',
                'stats_bg' => 'bg-[#0b1117] text-white',
                'about_variant' => 'split-architectural',
                'gallery_variant' => 'featured',
            ],
        ];

        return $skins[$this->theme] ?? $skins['corporate'];
    }

    /**
     * Stats items (custom or sector-aware defaults)
     */
    public function getEffectiveStatsAttribute(): array
    {
        $custom = $this->custom_fields['stats'] ?? null;
        if (is_array($custom) && count($custom) > 0) {
            return $custom;
        }

        $sector = $this->business_type ?: $this->theme;
        if ($sector === 'baantepa') {
            $sector = 'restaurant';
        } elseif (in_array($sector, ['dental', 'basma'], true)) {
            $sector = 'medical';
        } elseif (in_array($sector, ['qafila', 'ayar', 'ters', 'madar'], true)) {
            $sector = 'services';
        }
        $defaults = [
            'restaurant' => [
                ['value' => '+25', 'label' => 'صنفاً طازجاً يومياً'],
                ['value' => '4.9/5', 'label' => 'تقييم ضيوفنا الكرام'],
                ['value' => '25 دقيقة', 'label' => 'متوسط تجهيز الطلب'],
                ['value' => '100%', 'label' => 'مكونات بلدية مختارة'],
            ],
            'realestate' => [
                ['value' => '+320', 'label' => 'وحدة سكنية وتجارية'],
                ['value' => '15 سنة', 'label' => 'خبرة في السوق العقاري'],
                ['value' => '98%', 'label' => 'رضا المستثمرين والعملاء'],
                ['value' => 'مرخص', 'label' => 'وساطة معتمدة برخصة فال'],
            ],
            'law' => [
                ['value' => '+450', 'label' => 'قضية وعقد تم إنجازها'],
                ['value' => '18 عاماً', 'label' => 'خبرة في الترافع والاستشارات'],
                ['value' => '100%', 'label' => 'سرية وموثوقية تامة'],
                ['value' => '24 ساعة', 'label' => 'استجابة للاستشارات العاجلة'],
            ],
            'medical' => [
                ['value' => '+12,000', 'label' => 'مراجع تم علاجه بنجاح'],
                ['value' => '99%', 'label' => 'نسبة رضا المرضى'],
                ['value' => '+10', 'label' => 'عيادات وتخصصات دقيقة'],
                ['value' => '100%', 'label' => 'معايير تعقيم رقمية'],
            ],
            'fitness' => [
                ['value' => '24/7', 'label' => 'ساعات عمل مفتوحة'],
                ['value' => '+120', 'label' => 'جهازاً رياضياً حديثاً'],
                ['value' => '+25', 'label' => 'مدرباً معتمداً دولياً'],
                ['value' => '+3,500', 'label' => 'مشترك نشط في النادي'],
            ],
            'beauty' => [
                ['value' => '+8,000', 'label' => 'عميلة سعيدة بخدماتنا'],
                ['value' => '100%', 'label' => 'منتجات أصلية وآمنة'],
                ['value' => '+15', 'label' => 'خبيرة تجميل وعناية'],
                ['value' => 'VIP', 'label' => 'أجنحة خاصة للعرائس'],
            ],
            'portfolio' => [
                ['value' => '+500', 'label' => 'جلسة ومشروع إنتاجي'],
                ['value' => '4K / 8K', 'label' => 'دقة تصوير سينمائية'],
                ['value' => '48 ساعة', 'label' => 'تسليم أولي سريع'],
                ['value' => '+90', 'label' => 'علامة تجارية وثقت بنا'],
            ],
            'tech' => [
                ['value' => '99.9%', 'label' => 'استقرار وجاهزية سحابية'],
                ['value' => '+1,400', 'label' => 'منشأة تستخدم أنظمتنا'],
                ['value' => '256-bit', 'label' => 'تشفير وأمان للبيانات'],
                ['value' => '24/7', 'label' => 'دعم فني وتقني فوري'],
            ],
            'services' => [
                ['value' => '35 دقيقة', 'label' => 'متوسط وصول الفني'],
                ['value' => '6 أشهر', 'label' => 'ضمان شامل على الصيانة'],
                ['value' => '+4,200', 'label' => 'طلب صيانة منفذ'],
                ['value' => '24/7', 'label' => 'استجابة للطوارئ'],
            ],
        ];

        return $defaults[$sector] ?? [
            ['value' => '+150', 'label' => 'مشروعاً وخدمة منجزة'],
            ['value' => '+12 عاماً', 'label' => 'خبرة عملية متراكمة'],
            ['value' => '98%', 'label' => 'نسبة رضا العملاء'],
            ['value' => '100%', 'label' => 'التزام بمعايير الجودة'],
        ];
    }

    /**
     * Process / How-It-Works steps (custom or sector-aware defaults)
     */
    public function getEffectiveProcessAttribute(): array
    {
        $custom = $this->custom_fields['process'] ?? null;
        if (is_array($custom) && count($custom) > 0) {
            return $custom;
        }

        $sector = $this->business_type ?: $this->theme;
        if ($sector === 'baantepa') {
            $sector = 'restaurant';
        } elseif (in_array($sector, ['dental', 'basma'], true)) {
            $sector = 'medical';
        } elseif (in_array($sector, ['qafila', 'ayar', 'ters', 'madar'], true)) {
            $sector = 'services';
        }
        $defaults = [
            'restaurant' => [
                ['title' => 'تصفح المنيو واختر أطباقك', 'description' => 'استعرض القائمة المصورة وأضف الأصناف المفضلة إلى سلتك بضغطة زر.'],
                ['title' => 'أرسل طلبك عبر واتساب', 'description' => 'يصل طلبك مجمّعاً بالأسعار والعنوان أو رقم الطاولة مباشرة للمطبخ.'],
                ['title' => 'تحضير طازج على الفحم', 'description' => 'يبدأ الطهاة بتحضير وجبتك فورياً من أجود المكونات الطازجة.'],
                ['title' => 'توصيل ساخن أو ضيافة بالمقر', 'description' => 'استلم طلبك ساخناً في وقت قياسي أو استمتع بالجلسات العائلية.'],
            ],
            'medical' => [
                ['title' => 'اختر التخصص أو الباقة', 'description' => 'استعرض العيادات والعروض الطبية المتاحة وحدد الخدمة المطلوبة.'],
                ['title' => 'احجز موعدك إلكترونياً', 'description' => 'سجل بياناتك والوقت المناسب ليتم تأكيد الموعد دون انتظار.'],
                ['title' => 'التشخيص والعلاج الرقمي', 'description' => 'فحص دقيق بأحدث الأجهزة الرقمية وخطة علاج واضحة وشفافة.'],
                ['title' => 'متابعة مستمرة بعد الزيارة', 'description' => 'نحرص على الاطمئنان على صحتك وتقديم الإرشادات الوقائية اللازمة.'],
            ],
            'law' => [
                ['title' => 'تقديم ملخص الاستشارة', 'description' => 'أرسل تفاصيل الموضوع أو المستندات عبر النموذج السري أو واتساب.'],
                ['title' => 'الدراسة القانونية الأولية', 'description' => 'يقوم المحامي المختص بمراجعة الأنظمة واللوائح ذات الصلة بقضيتك.'],
                ['title' => 'جلسة المشورة والاتفاق', 'description' => 'عقد جلسة حضورية أو عن بُعد لعرض الرأي القانوني وخطة العمل.'],
                ['title' => 'التنفيذ والتمثيل المحكم', 'description' => 'صياغة العقود أو الترافع أمام الجهات القضائية حتى إتمام المهمة.'],
            ],
            'services' => [
                ['title' => 'حدد نوع العطل أو الصيانة', 'description' => 'اختر الخدمة المطلوبة من القائمة أو تواصل معنا هاتفياً فوراً.'],
                ['title' => 'وصول الفني المختص سريعاً', 'description' => 'يتوجه أقرب فريق فني مجهز لموقعك خلال 30 إلى 45 دقيقة.'],
                ['title' => 'فحص وتسعير قبل التنفيذ', 'description' => 'توضيح التكلفة كاملة قبل بدء العمل مع اعتماد قطع غيار أصلية.'],
                ['title' => 'اختبار التشغيل وتسليم الضمان', 'description' => 'تجربة شاملة أمامك وتسليم فاتورة وضمان رسمي على الخدمة.'],
            ],
        ];

        return $defaults[$sector] ?? [
            ['title' => 'اختر الخدمة أو الباقة المناسبة', 'description' => 'تصفح الخيارات المتاحة وحدد ما يناسب احتياجك وميزانيتك بدقة.'],
            ['title' => 'تواصل فوري أو إرسال الطلب', 'description' => 'أرسل طلبك عبر النموذج المباشر أو بضغطة زر عبر واتساب.'],
            ['title' => 'تنفيذ احترافي وفق الجدول', 'description' => 'يباشر فريقنا المختص العمل مع إطلاعك على كل مرحلة خطوة بخطوة.'],
            ['title' => 'تسليم معتمد ومتابعة مستمرة', 'description' => 'نضمن جودة المخرجات النهائية مع دعم ومتابعة ما بعد الخدمة.'],
        ];
    }

    /**
     * FAQ items (custom or sector-aware defaults)
     */
    public function getEffectiveFaqsAttribute(): array
    {
        $custom = $this->custom_fields['faqs'] ?? null;
        if (is_array($custom) && count($custom) > 0) {
            return $custom;
        }

        $sector = $this->business_type ?: $this->theme;
        if ($sector === 'baantepa') {
            $sector = 'restaurant';
        } elseif (in_array($sector, ['dental', 'basma'], true)) {
            $sector = 'medical';
        } elseif (in_array($sector, ['qafila', 'ayar', 'ters', 'madar'], true)) {
            $sector = 'services';
        }
        $defaults = [
            'restaurant' => [
                ['question' => 'هل تتوفر جلسات خاصة للعائلات والأفراد؟', 'answer' => 'نعم، نوفر قسماً مستقلاً ومجهزاً للعائلات بخصوصية تامة، بالإضافة إلى صالة للأفراد وحجز طاولات مسبق.'],
                ['question' => 'كم يستغرق تجهيز وتوصيل الطلبات؟', 'answer' => 'تُحضر الطلبات فورياً وتستغرق عادة من 20 إلى 35 دقيقة حسب المنطقة وحجم الطلب.'],
                ['question' => 'هل جميع اللحوم والمكونات طازجة يومياً؟', 'answer' => 'نعم، نعتمد على اللحوم البلدية الطازجة والخضروات المنتقاة يومياً دون أي إضافات صناعية.'],
                ['question' => 'هل يمكن تجهيز طلبات المناسبات والبوفيهات؟', 'answer' => 'بالتأكيد، نوفر باقات ضيافة وولائم خاصة للمناسبات والشركات مع تنسيق مسبق عبر واتساب.'],
            ],
            'medical' => [
                ['question' => 'هل يلزم حجز موعد مسبق قبل الحضور للعيادة؟', 'answer' => 'يفضل الحجز المسبق عبر الموقع أو واتساب لضمان دخولك فوراً في وقتك المحدد دون انتظار.'],
                ['question' => 'ما هي إجراءات التعقيم المتبعة في العيادة؟', 'answer' => 'نطبق بروتوكولات تعقيم صارمة باستخدام أحدث أجهزة الأوتوكلاف والأدوات أحادية الاستخدام لكل مراجع.'],
                ['question' => 'هل تتوفر خطط تقسيط أو عروض على الجلسات؟', 'answer' => 'نعم، نوفر باقات موسمية مخفضة وخيارات دفع ميسرة لمختلف الإجراءات التجميلية والعلاجية.'],
                ['question' => 'كيف يتم تحديد الخطة العلاجية المناسبة لحالتي؟', 'answer' => 'يتم إجراء فحص سريري ورقمي شامل في الزيارة الأولى مع شرح كافة الخيارات والتكاليف بوضوح.'],
            ],
            'realestate' => [
                ['question' => 'هل جميع العقارات المعروضة مرخصة وموثقة؟', 'answer' => 'نعم، نعمل كوسيط عقاري معتمد برخصة فال ونتحقق من سلامة الصكوك والتراخيص لكافة الوحدات.'],
                ['question' => 'هل تساعدون في إجراءات التمويل البنكي؟', 'answer' => 'نعم، نقدم استشارات وحلولاً تمويلية بالتعاون مع البنوك المحلية لتسهيل تملك العقار.'],
                ['question' => 'كيف يمكنني حجز موعد لمعاينة العقار على الطبيعة؟', 'answer' => 'يمكنك اختيار العقار والضغط على زر المعاينة أو تعبئة نموذج الحجز لتنسيق الزيارة مع المستشار العقاري.'],
                ['question' => 'هل تشمل الوحدات ضمانات على البناء والتشطيبات؟', 'answer' => 'نعم، تأتي المشاريع الحديثة بضمانات معتمدة على الهيكل الإنشائي وأعمال السباكة والكهرباء والعزل.'],
            ],
        ];

        return $defaults[$sector] ?? [
            ['question' => 'كيف يمكنني طلب الخدمة أو الاستفسار عن الأسعار؟', 'answer' => 'يمكنك الضغط على زر واتساب بجانب أي باقة أو تعبئة نموذج التواصل السريع وسيتواصل معك فريقنا فوراً.'],
            ['question' => 'ما هي ساعات العمل الرسمية واستقبال الطلبات؟', 'answer' => $this->working_hours ?: 'نستقبل طلباتكم واستفساراتكم يومياً خلال ساعات العمل الرسمية، كما يمكنكم إرسال الطلبات الإلكترونية على مدار الساعة.'],
            ['question' => 'هل تقدمون ضماناً على جودة الخدمات والأعمال؟', 'answer' => 'نعم، نلتزم بتقديم أعلى معايير الجودة مع متابعة مستمرة وشفافية كاملة في كل خطوة.'],
            ['question' => 'هل يمكن تخصيص باقة حسب احتياج مشروعي؟', 'answer' => 'بالتأكيد، يسعدنا إعداد عرض مخصص يناسب متطلباتك وميزانيتك بعد فهم تفاصيل الطلب.'],
        ];
    }

    /**
     * CTA Banner content (custom or sector-aware defaults)
     */
    public function getEffectiveCtaAttribute(): array
    {
        $custom = $this->custom_fields['cta'] ?? [];
        $sector = $this->business_type ?: $this->theme;
        if ($sector === 'baantepa') {
            $sector = 'restaurant';
        } elseif (in_array($sector, ['dental', 'basma'], true)) {
            $sector = 'medical';
        } elseif (in_array($sector, ['qafila', 'ayar', 'ters', 'madar'], true)) {
            $sector = 'services';
        }

        $defaults = [
            'restaurant' => [
                'badge' => 'ضيافة وطلب مباشر',
                'title' => 'جاهز لتجربة مذاق لا يُنسى اليوم؟',
                'subtitle' => 'اطلب وجبتك الآن عبر واتساب أو احجز طاولتك مسبقاً لعائلتك وضيوفك.',
                'button_text' => 'اطلب الآن عبر واتساب',
            ],
            'medical' => [
                'badge' => 'رعاية صحية فورية',
                'title' => 'احجز استشارتك الطبية بخطوة واحدة',
                'subtitle' => 'فريقنا الطبي جاهز لاستقبالك والإجابة عن كافة استفساراتك وتنسيق أقرب موعد متاح.',
                'button_text' => 'تأكيد موعد الكشف الآن',
            ],
            'law' => [
                'badge' => 'استشارة قانونية سرية',
                'title' => 'احمِ أعمالك وحقوقك برأي قانوني محكم',
                'subtitle' => 'تواصل مع فريق المحامين والمستشارين لدينا للحصول على دراسة دقيقة لقضيتك أو عقودك.',
                'button_text' => 'اطلب استشارة سرية',
            ],
            'fitness' => [
                'badge' => 'ابدأ التحول اليوم',
                'title' => 'احجز حصتك التجريبية واكتشف الفرق',
                'subtitle' => 'انضم إلى مجتمعنا الرياضي واستفد من الباقات السنوية والموسمية بأفضل الأسعار.',
                'button_text' => 'اشترك أو احجز تجربة',
            ],
        ];

        $fallback = $defaults[$sector] ?? [
            'badge' => 'تواصل سريع ومباشر',
            'title' => 'هل لديك مشروع أو استفسار؟ دعنا نبدأ معاً اليوم',
            'subtitle' => 'فريق ' . $this->business_name . ' جاهز لمساعدتك وتقديم أفضل الحلول والأسعار المناسبة لاحتياجك.',
            'button_text' => $this->cta_text ?: 'تواصل معنا عبر واتساب',
        ];

        return [
            'badge' => !empty($custom['badge']) ? $custom['badge'] : $fallback['badge'],
            'title' => !empty($custom['title']) ? $custom['title'] : $fallback['title'],
            'subtitle' => !empty($custom['subtitle']) ? $custom['subtitle'] : $fallback['subtitle'],
            'button_text' => !empty($custom['button_text']) ? $custom['button_text'] : $fallback['button_text'],
        ];
    }

    /**
     * Sanitize custom navigation link URLs (allowing #anchors, /, http/https, tel:, mailto:)
     */
    public static function sanitizeNavUrl(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }
        if (str_starts_with($url, '#') || str_starts_with($url, '/')) {
            return $url;
        }
        if (preg_match('/^(https?:|tel:|mailto:)/i', $url)) {
            return $url;
        }
        if (str_contains($url, '.') && !preg_match('/^(javascript|data|vbscript):/i', $url)) {
            return 'https://' . ltrim($url, '/');
        }
        return null;
    }

    /**
     * Normalize a link list array from custom_fields
     *
     * @return array<int, array{label: string, url: string}>
     */
    protected static function normalizeCustomLinks($raw): array
    {
        if (!is_array($raw)) {
            return [];
        }
        $links = [];
        foreach ($raw as $item) {
            if (!is_array($item)) {
                continue;
            }
            $label = trim((string) ($item['label'] ?? ''));
            $url = self::sanitizeNavUrl($item['url'] ?? '');
            if ($label !== '' && $url !== null) {
                $links[] = [
                    'label' => $label,
                    'url' => $url,
                ];
            }
        }
        return $links;
    }

    /**
     * Effective Header Settings (custom_fields['header'] with sensible defaults)
     */
    public function getEffectiveHeaderAttribute(): array
    {
        $h = is_array($this->custom_fields['header'] ?? null) ? $this->custom_fields['header'] : [];

        $hStyle = $h['style'] ?? 'light';
        $hLogoSize = $h['logo_size'] ?? 'md';

        return [
            'style' => in_array($hStyle, ['light', 'dark', 'accent'], true) ? $hStyle : 'light',
            'sticky' => array_key_exists('sticky', $h) ? (bool) $h['sticky'] : true,
            'show_top_bar' => array_key_exists('show_top_bar', $h) ? (bool) $h['show_top_bar'] : true,
            'show_social' => array_key_exists('show_social', $h) ? (bool) $h['show_social'] : true,
            'show_logo' => array_key_exists('show_logo', $h) ? (bool) $h['show_logo'] : true,
            'logo_size' => in_array($hLogoSize, ['sm', 'md', 'lg'], true) ? $hLogoSize : 'md',
            'show_brand_name' => array_key_exists('show_brand_name', $h) ? (bool) $h['show_brand_name'] : true,
            'show_tagline' => array_key_exists('show_tagline', $h) ? (bool) $h['show_tagline'] : true,
            'show_phone' => array_key_exists('show_phone', $h) ? (bool) $h['show_phone'] : true,
            'show_cta' => array_key_exists('show_cta', $h) ? (bool) $h['show_cta'] : true,
            'cta_text' => !empty($h['cta_text']) ? $h['cta_text'] : ($this->cta_text ?: 'تواصل معنا'),
            'cta_url' => self::sanitizeNavUrl($h['cta_url'] ?? '') ?? '',
            'show_section_links' => array_key_exists('show_section_links', $h) ? (bool) $h['show_section_links'] : true,
            'show_pages' => array_key_exists('show_pages', $h) ? (bool) $h['show_pages'] : true,
            'links' => self::normalizeCustomLinks($h['links'] ?? []),
        ];
    }

    /**
     * Resolve Footer-specific Logo URL (falls back to main logo_url)
     */
    public function getFooterLogoUrlAttribute(): ?string
    {
        $raw = trim((string) ($this->custom_fields['footer']['logo'] ?? ''));
        if ($raw === '') {
            return $this->logo_url;
        }
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }
        return asset('storage/' . $raw);
    }

    /**
     * Effective Footer Settings (custom_fields['footer'] with sensible defaults)
     */
    public function getEffectiveFooterAttribute(): array
    {
        $f = is_array($this->custom_fields['footer'] ?? null) ? $this->custom_fields['footer'] : [];

        $fStyle = $f['style'] ?? 'dark';
        $fLogoSize = $f['logo_size'] ?? 'md';

        return [
            'style' => in_array($fStyle, ['dark', 'light', 'brand'], true) ? $fStyle : 'dark',
            'logo' => trim((string) ($f['logo'] ?? '')),
            'logo_url' => $this->footer_logo_url,
            'logo_size' => in_array($fLogoSize, ['sm', 'md', 'lg'], true) ? $fLogoSize : 'md',
            'show_logo' => array_key_exists('show_logo', $f) ? (bool) $f['show_logo'] : true,
            'description' => !empty($f['description'])
                ? $f['description']
                : ($this->tagline ?: ($this->hero_description ?: 'نقدم حلولاً وخدمات احترافية مصممة بعناية لتحقيق تطلعات عملائنا بأعلى معايير الجودة.')),
            'show_cta_strip' => array_key_exists('show_cta_strip', $f) ? (bool) $f['show_cta_strip'] : true,
            'cta_title' => !empty($f['cta_title']) ? $f['cta_title'] : 'هل تبحث عن شريك موثوق لمشروعك القادم؟',
            'cta_subtitle' => !empty($f['cta_subtitle']) ? $f['cta_subtitle'] : 'تواصل معنا اليوم واحصل على استشارة سريعة وعرض يناسب احتياجك.',
            'cta_button_text' => !empty($f['cta_button_text']) ? $f['cta_button_text'] : ($this->cta_text ?: 'تواصل عبر واتساب'),
            'cta_button_url' => self::sanitizeNavUrl($f['cta_button_url'] ?? '') ?? '',
            'show_social' => array_key_exists('show_social', $f) ? (bool) $f['show_social'] : true,
            'show_contact' => array_key_exists('show_contact', $f) ? (bool) $f['show_contact'] : true,
            'show_pages' => array_key_exists('show_pages', $f) ? (bool) $f['show_pages'] : true,
            'show_newsletter' => array_key_exists('show_newsletter', $f) ? (bool) $f['show_newsletter'] : true,
            'newsletter_title' => !empty($f['newsletter_title']) ? $f['newsletter_title'] : 'اشترك للحصول على أحدث العروض',
            'show_payment_badges' => array_key_exists('show_payment_badges', $f) ? (bool) $f['show_payment_badges'] : true,
            'show_back_to_top' => array_key_exists('show_back_to_top', $f) ? (bool) $f['show_back_to_top'] : true,
            'col1_title' => !empty($f['col1_title']) ? $f['col1_title'] : 'روابط سريعة',
            'col1_links' => self::normalizeCustomLinks($f['col1_links'] ?? []),
            'col2_title' => !empty($f['col2_title']) ? $f['col2_title'] : 'معلومات وروابط',
            'col2_links' => self::normalizeCustomLinks($f['col2_links'] ?? []),
            'copyright_text' => !empty($f['copyright_text'])
                ? $f['copyright_text']
                : ('جميع الحقوق محفوظة © ' . date('Y') . ' ' . $this->business_name),
        ];
    }

    /**
     * Effective Partners Slider (custom_fields['partners'] with clean defaults)
     */
    public function getEffectivePartnersAttribute(): array
    {
        $p = is_array($this->custom_fields['partners'] ?? null) ? $this->custom_fields['partners'] : [];
        $items = [];

        if (!empty($p['items']) && is_array($p['items'])) {
            foreach ($p['items'] as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $name = trim((string) ($item['name'] ?? ''));
                $logo = trim((string) ($item['logo'] ?? ''));
                $url = self::sanitizeNavUrl($item['url'] ?? '') ?? '';
                if ($name !== '' || $logo !== '') {
                    $logoUrl = null;
                    if ($logo !== '') {
                        $logoUrl = (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://'))
                            ? $logo
                            : asset('storage/' . $logo);
                    }
                    $items[] = [
                        'name' => $name ?: 'شريك نجاح',
                        'logo' => $logo,
                        'logo_url' => $logoUrl,
                        'url' => $url,
                    ];
                }
            }
        }

        if (empty($items)) {
            $items = [
                ['name' => 'مجموعة الأفق القابضة', 'logo' => '', 'logo_url' => null, 'url' => ''],
                ['name' => 'دار الإتقان للاستشارات', 'logo' => '', 'logo_url' => null, 'url' => ''],
                ['name' => 'رواد التقنية الحديثة', 'logo' => '', 'logo_url' => null, 'url' => ''],
                ['name' => 'مؤسسة التميز التجارية', 'logo' => '', 'logo_url' => null, 'url' => ''],
                ['name' => 'شركة البنيان للتطوير', 'logo' => '', 'logo_url' => null, 'url' => ''],
                ['name' => 'منصة نماء للأعمال', 'logo' => '', 'logo_url' => null, 'url' => ''],
            ];
        }

        return [
            'title' => !empty($p['title']) ? $p['title'] : 'شركاء النجاح والعملاء',
            'subtitle' => !empty($p['subtitle']) ? $p['subtitle'] : 'نفخر بثقة نخبة من المؤسسات والعلامات التجارية التي شاركتنا مسيرة النمو والنجاح.',
            'items' => $items,
        ];
    }

    /**
     * Effective Commerce Settings (Smart WhatsApp Cart, Delivery Fee & Promo Coupons)
     */
    public function getEffectiveCommerceAttribute(): array
    {
        $c = is_array($this->custom_fields['commerce'] ?? null) ? $this->custom_fields['commerce'] : [];

        $coupons = [];
        foreach ((array) ($c['coupons'] ?? []) as $cp) {
            if (!is_array($cp)) {
                continue;
            }
            $code = strtoupper(trim((string) ($cp['code'] ?? '')));
            $val = (float) ($cp['value'] ?? 0);
            $type = ($cp['type'] ?? 'percent') === 'fixed' ? 'fixed' : 'percent';
            if ($code !== '' && $val > 0) {
                $coupons[] = [
                    'code' => $code,
                    'type' => $type,
                    'value' => $type === 'percent' ? min(100, $val) : $val,
                    'active' => array_key_exists('active', $cp) ? (bool) $cp['active'] : true,
                ];
            }
        }

        return [
            'cart_enabled' => array_key_exists('cart_enabled', $c) ? (bool) $c['cart_enabled'] : true,
            'delivery_fee' => max(0.0, (float) ($c['delivery_fee'] ?? 0)),
            'free_delivery_over' => isset($c['free_delivery_over']) && $c['free_delivery_over'] !== '' && (float) $c['free_delivery_over'] > 0
                ? (float) $c['free_delivery_over']
                : null,
            'currency' => !empty($c['currency']) ? (string) $c['currency'] : 'ر.س',
            'coupons' => $coupons,
        ];
    }

    /**
     * ISO 4217 currency code mapped from merchant display currency
     */
    public function getCurrencyIsoCodeAttribute(): string
    {
        $raw = mb_strtolower(trim((string) ($this->effective_commerce['currency'] ?? 'ر.س')));

        return match (true) {
            str_contains($raw, 'ج.م') || str_contains($raw, 'جنيه') || $raw === 'egp' => 'EGP',
            str_contains($raw, 'د.إ') || str_contains($raw, 'درهم') || $raw === 'aed' => 'AED',
            str_contains($raw, 'د.ك') || $raw === 'kwd' => 'KWD',
            str_contains($raw, 'د.ب') || $raw === 'bhd' => 'BHD',
            str_contains($raw, 'ر.ق') || $raw === 'qar' => 'QAR',
            str_contains($raw, 'ر.ع') || $raw === 'omr' => 'OMR',
            str_contains($raw, 'د.أ') || $raw === 'jod' => 'JOD',
            str_contains($raw, '$') || str_contains($raw, 'دولار') || $raw === 'usd' => 'USD',
            str_contains($raw, '€') || str_contains($raw, 'يورو') || $raw === 'eur' => 'EUR',
            default => 'SAR',
        };
    }

    /**
     * Custom CSS stored in custom_fields (gated by allow_custom_css)
     */
    public function getCustomCssAttribute(): string
    {
        if ($this->allow_custom_css === false) {
            return '';
        }

        $css = trim((string) ($this->custom_fields['custom_css'] ?? ''));
        if ($css === '') {
            return '';
        }

        return str_ireplace(['</style', '<script'], ['', ''], $css);
    }

    /**
     * Custom JavaScript stored in custom_fields (strictly gated by allow_custom_js)
     */
    public function getCustomJsAttribute(): string
    {
        if ($this->allow_custom_js !== true) {
            return '';
        }

        $js = trim((string) ($this->custom_fields['custom_js'] ?? ''));
        if ($js === '') {
            return '';
        }

        $js = preg_replace('/^\s*<script[^>]*>/i', '', $js);
        $js = preg_replace('/<\/script>\s*$/i', '', (string) $js);

        return str_ireplace('</script', '<\/script', trim((string) $js));
    }

    /**
     * Effective Countdown Promotional Banner (custom_fields['countdown'] with dynamic defaults)
     */
    public function getEffectiveCountdownAttribute(): array
    {
        $c = is_array($this->custom_fields['countdown'] ?? null) ? $this->custom_fields['countdown'] : [];
        $defaultEnd = Carbon::now()->addDays(7)->setTime(23, 59)->format('Y-m-d\TH:i');

        return [
            'badge' => !empty($c['badge']) ? $c['badge'] : 'عرض موسمي لفترة محدودة',
            'title' => !empty($c['title']) ? $c['title'] : 'احصل على خصم 25% عند الطلب قبل انتهاء العدّاد',
            'subtitle' => !empty($c['subtitle']) ? $c['subtitle'] : 'اغتنم الفرصة واستفد من الباقات الحصرية لفترة محدودة جداً.',
            'end_at' => !empty($c['end_at']) ? $c['end_at'] : $defaultEnd,
            'button_text' => !empty($c['button_text']) ? $c['button_text'] : 'اغتنم العرض الآن',
            'button_url' => self::sanitizeNavUrl($c['button_url'] ?? '') ?? '',
            'discount_code' => trim((string) ($c['discount_code'] ?? 'SAJED25')),
        ];
    }
}
