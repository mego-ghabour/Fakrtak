<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $resolvedSeoTitle = View::hasSection('seo_title') ? trim((string) View::yieldContent('seo_title')) : $site->effective_og_title;
        $resolvedSeoDesc = View::hasSection('seo_description') ? trim((string) View::yieldContent('seo_description')) : $site->effective_og_description;
        $resolvedSeoKeywords = View::hasSection('seo_keywords') ? trim((string) View::yieldContent('seo_keywords')) : $site->effective_seo_keywords;
        $resolvedCanonicalUrl = View::hasSection('canonical_url') ? trim((string) View::yieldContent('canonical_url')) : $site->public_url;
        $resolvedOgType = View::hasSection('og_type') ? trim((string) View::yieldContent('og_type')) : 'website';
    @endphp
    <title>{{ $resolvedSeoTitle }}</title>
    <meta name="robots" content="{{ $site->isSeoIndexable() ? 'index, follow, max-image-preview:large, max-snippet:-1' : 'noindex, nofollow' }}">
    @if(!empty($site->google_site_verification))
        <meta name="google-site-verification" content="{{ $site->google_site_verification }}">
    @endif

    <!-- Favicon & Sitemap -->
    <meta name="theme-color" content="{{ $site->primary_color ?? '#39176E' }}">
    <link rel="icon" type="image/png" href="{{ $site->favicon_url }}">
    <link rel="canonical" href="{{ $resolvedCanonicalUrl }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ $site->sitemap_url }}">

    <!-- SEO & Social Preview Cards (OpenGraph & Twitter Card) -->
    <meta name="description" content="{{ $resolvedSeoDesc }}">
    @if(!empty($resolvedSeoKeywords))
        <meta name="keywords" content="{{ $resolvedSeoKeywords }}">
    @endif
    <meta property="og:locale" content="ar_SA">
    <meta property="og:title" content="{{ $resolvedSeoTitle }}">
    <meta property="og:description" content="{{ $resolvedSeoDesc }}">
    <meta property="og:image" content="{{ $site->effective_og_image_url }}">
    <meta property="og:image:secure_url" content="{{ $site->effective_og_image_url }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ $resolvedCanonicalUrl }}">
    <meta property="og:type" content="{{ $resolvedOgType }}">
    <meta property="og:site_name" content="{{ $site->business_name }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedSeoTitle }}">
    <meta name="twitter:description" content="{{ $resolvedSeoDesc }}">
    <meta name="twitter:image" content="{{ $site->effective_og_image_url }}">

    <!-- Schema.org JSON-LD Structured Data for Google Rich Snippets -->
    @hasSection('json_ld')
        @yield('json_ld')
    @else
        @php
            $schemaTypes = [
                'restaurant' => 'Restaurant',
                'baantepa' => 'Restaurant',
                'medical' => 'MedicalClinic',
                'dental' => 'Dentist',
                'basma' => 'Dentist',
                'law' => 'LegalService',
                'realestate' => 'RealEstateAgent',
                'beauty' => 'BeautySalon',
                'fitness' => 'ExerciseGym',
                'tech' => 'Organization',
                'services' => 'HomeAndConstructionBusiness',
                'madar' => 'HomeAndConstructionBusiness',
                'qafila' => 'MovingCompany',
                'ayar' => 'AutoRepair',
                'ters' => 'AutoPartsStore',
                'corporate' => 'LocalBusiness',
                'portfolio' => 'ProfessionalService',
                'sajed' => 'Organization',
            ];
            $schemaType = $schemaTypes[$site->theme] ?? 'LocalBusiness';
            $sameAsLinks = array_values(array_filter((array) ($site->social_links ?? []), fn ($u) => filter_var($u, FILTER_VALIDATE_URL)));
            $jsonLd = array_filter([
                '@context' => 'https://schema.org',
                '@type' => $schemaType,
                'name' => $site->business_name,
                'description' => $resolvedSeoDesc,
                'url' => $site->public_url,
                'image' => $site->effective_og_image_url,
                'logo' => $site->logo_url ?: null,
                'telephone' => $site->phone ?: ($site->whatsapp ?: null),
                'sameAs' => !empty($sameAsLinks) ? $sameAsLinks : null,
                'address' => !empty($site->address) ? [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $site->address,
                    'addressCountry' => 'SA',
                ] : null,
            ], fn ($v) => !is_null($v) && $v !== '');

            if ($site->relationLoaded('availableProducts') && $site->availableProducts->isNotEmpty()) {
                $offerItems = [];
                foreach ($site->availableProducts->take(10) as $prod) {
                    $offerItems[] = [
                        '@type' => 'Offer',
                        'priceCurrency' => $site->currency_iso_code,
                        'price' => (string) ($prod->effective_price ?? $prod->price ?? 0),
                        'itemOffered' => [
                            '@type' => 'Product',
                            'name' => $prod->name,
                            'description' => $prod->description ?: $prod->name,
                        ],
                    ];
                }
                if (!empty($offerItems)) {
                    $jsonLd['hasOfferCatalog'] = [
                        '@type' => 'OfferCatalog',
                        'name' => 'المنتجات والخدمات',
                        'itemListElement' => $offerItems,
                    ];
                }
            }
        @endphp
        <script type="application/ld+json">
        {!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
        @if($site->isSectionVisible('faq', true) && !empty($site->effective_faqs))
            @php
                $faqEntries = [];
                foreach ($site->effective_faqs as $fq) {
                    $qText = trim((string) ($fq['question'] ?? $fq['q'] ?? ''));
                    $aText = trim((string) ($fq['answer'] ?? $fq['a'] ?? ''));
                    if ($qText !== '' && $aText !== '') {
                        $faqEntries[] = [
                            '@type' => 'Question',
                            'name' => $qText,
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $aText,
                            ],
                        ];
                    }
                }
            @endphp
            @if(!empty($faqEntries))
                <script type="application/ld+json">
                {!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqEntries], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
                </script>
            @endif
        @endif
    @endif

    <!-- Google Arabic Fonts (Multi-Font Support) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;600;700;800;900&family=Almarai:wght@300;400;700;800&family=Cairo:wght@300;400;600;700;800;900&family=Changa:wght@400;600;700;800&family=IBM+Plex+Sans+Arabic:wght@300;400;600;700&family=Readex+Pro:wght@300;400;600;700&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: {{ $site->primary_color ?? '#0f172a' }}; /* taste-skill-ignore */
            --primary-text: {{ $site->primary_contrast_text ?? '#ffffff' }}; /* taste-skill-ignore */
            --secondary: {{ $site->secondary_color ?? '#334155' }}; /* taste-skill-ignore */
            --primary-soft: color-mix(in srgb, var(--primary) 12%, transparent);
            --primary-border: color-mix(in srgb, var(--primary) 28%, transparent);
            --gallery-bg: #ffffff;
            --gallery-card: #f8fafc;
            --gallery-text: #0f172a;
            --gallery-muted: #475569;
            --gallery-border: #e2e8f0;
        }
        body {
            font-family: '{{ $site->font_family ?? 'Cairo' }}', sans-serif;
            line-height: 1.65;
        }
        h1 {
            line-height: 1.38 !important;
        }
        h2, h3, h4 {
            line-height: 1.42 !important;
        }
        .dir-ltr {
            direction: ltr;
            unicode-bidi: embed;
            display: inline-block;
        }
        .bg-primary { background-color: var(--primary); color: var(--primary-text); }
        .text-primary { color: var(--primary); }
        .border-primary { border-color: var(--primary); }
        .bg-primary-soft { background-color: var(--primary-soft); color: var(--primary); }
        .border-primary-soft { border-color: var(--primary-border); }
        .hover\:bg-primary:hover { background-color: var(--primary); color: var(--primary-text); }
        .btn-primary {
            background-color: var(--primary);
            color: var(--primary-text);
            transition: filter 180ms ease, transform 160ms ease;
        }
        .btn-primary:hover { filter: brightness(0.92); }
        .btn-primary:active { transform: scale(0.98); }
        
        .bg-secondary { background-color: var(--secondary); }
        .text-secondary { color: var(--secondary); }

        /* Smooth button transitions */
        .btn-press:active {
            transform: scale(0.98);
        }
    </style>

    @yield('styles')

    @if($site->allow_custom_css && $site->custom_css !== '')
        <style id="merchant-custom-css">{!! $site->custom_css !!}</style>
    @endif

    <!-- Ad Pixels & Analytics Tracking -->
    @if(!empty($site->meta_pixel_id))
        <!-- Meta Pixel Code -->
        <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
        n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $site->meta_pixel_id }}');
        fbq('track', 'PageView');
        </script>
    @endif

    @if(!empty($site->snapchat_pixel_id))
        <!-- Snap Pixel Code -->
        <script type='text/javascript'>
        (function(e,t,n){if(e.snaptr)return;var a=e.snaptr=function()
        {a.handleRequest?a.handleRequest.apply(a,arguments):a.queue.push(arguments)};
        a.queue=[];var s='script';var r=t.createElement(s);r.async=!0;
        r.src=n;var m=t.getElementsByTagName(s)[0];
        m.parentNode.insertBefore(r,m);})(window,document,
        'https://sc-static.net/scevent.min.js');
        snaptr('init', '{{ $site->snapchat_pixel_id }}');
        snaptr('track', 'PAGE_VIEW');
        </script>
    @endif

    @if(!empty($site->tiktok_pixel_id))
        <!-- TikTok Pixel Code -->
        <script>
        !function (w, d, t) {
          w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e};ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,s=d.createElement("script");s.type="text/javascript",s.async=!0,s.src=i+"?sdkid="+e+"&lib="+t;var c=d.getElementsByTagName("script")[0];c.parentNode.insertBefore(s,c)};
          ttq.load('{{ $site->tiktok_pixel_id }}');
          ttq.page();
        }(window, document, 'ttq');
        </script>
    @endif

    @if(!empty($site->google_analytics_id))
        <!-- Google Analytics (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $site->google_analytics_id }}"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());
          gtag('config', '{{ $site->google_analytics_id }}');
        </script>
    @endif
</head>
<body class="bg-[#fcfdfd] text-[#131416] antialiased selection:bg-slate-900 selection:text-white">

    <!-- Merchant Announcement Bar (If configured by merchant) -->
    @if(isset($site) && $site->hasAnnouncement())
        <div class="bg-slate-900 text-white text-xs py-2 px-4 border-b border-slate-800 text-center font-medium">
            <div class="max-w-7xl mx-auto flex items-center justify-center gap-2">
                <i class="fa-solid fa-bullhorn text-amber-400 text-xs"></i>
                <span>{{ $site->getAnnouncementText() }}</span>
                @if($site->getAnnouncementLink())
                    <a href="{{ $site->getAnnouncementLink() }}" class="underline hover:text-amber-300 font-bold mr-1">تفاصيل العرض &larr;</a>
                @endif
            </div>
        </div>
    @endif

    <!-- Admin / Owner Quick-Test Bar (Visible only when logged in as admin or site owner) -->
    @if(auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id))
    <div class="bg-slate-900 text-white text-xs py-2 px-4 relative z-50 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full {{ $site->isSuspended() ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                <span class="font-bold">معاينة مباشرة:</span>
                <span class="text-slate-300 font-medium">{{ $site->business_name }}</span>
                @if($site->isSuspended())
                    <span class="px-2 py-0.5 rounded text-[10px] bg-red-500/20 text-red-400 font-bold border border-red-500/30">الموقع معلّق للزوار</span>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <div class="flex items-center gap-1.5">
                    <span class="text-slate-400">بدّل الثيم مباشرة:</span>
                    <form action="{{ auth()->user()->isSuperAdmin() ? route('sites.switch-theme', [$site->id, 'PLACEHOLDER']) : route('tenant.site.switch-theme', 'PLACEHOLDER') }}" method="POST" class="inline">
                        @csrf
                        <select onchange="if(this.value){ this.form.action = this.form.action.replace('PLACEHOLDER', this.value); this.form.submit(); }" class="bg-slate-800 text-slate-200 border border-slate-700 rounded-lg px-2 py-1 text-xs focus:outline-none">
                            @foreach($allThemes as $tKey => $tVal)
                                <option value="{{ $tKey }}" {{ $site->theme == $tKey ? 'selected' : '' }}>
                                    {{ $tVal['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('sites.edit', $site->id) }}" class="bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 px-2.5 py-1 rounded-lg font-semibold transition">
                        <i class="fa-solid fa-pen-to-square"></i> لوحة الإدارة
                    </a>
                @else
                    <a href="{{ route('tenant.dashboard') }}" class="bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 px-2.5 py-1 rounded-lg font-semibold transition">
                        <i class="fa-solid fa-gauge-high"></i> لوحة التحكم
                    </a>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Theme Specific Content -->
    @yield('content')

    <!-- Custom Published Pages & Policies Strip (ensures Privacy/Refund/Terms links appear across all 11 subscriber themes) -->
    @php
        $layoutShowPages = $site->effective_footer['show_pages'] ?? true;
        $footerCustomPages = $site->publishedPages->filter(fn ($p) => $p->show_in_footer ?? true);
    @endphp
    @if(!isset($page) && !in_array($site->theme, ['corporate', 'sajed', 'baantepa', 'dental', 'qafila', 'ayar', 'ters', 'madar', 'basma'], true) && $layoutShowPages && $footerCustomPages->isNotEmpty())
        <nav aria-label="الصفحات التعريفية والسياسات" class="bg-slate-900 text-slate-300 border-t border-slate-800 py-4 px-4">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs">
                <span class="text-slate-400 font-semibold">روابط مهمة:</span>
                @foreach($footerCustomPages as $customPage)
                    <a href="{{ $customPage->url }}" class="hover:text-white underline-offset-4 hover:underline transition">
                        {{ $customPage->title }}
                    </a>
                @endforeach
            </div>
        </nav>
    @endif

    <!-- Social Links Bar (If configured by merchant and not rendered inside theme footer) -->
    @if(!in_array($site->theme, ['sajed', 'baantepa', 'dental', 'qafila', 'ayar', 'ters', 'madar', 'basma'], true) && !empty($site->social_links) && is_array($site->social_links))
        @php
            $socialIcons = [
                'instagram' => ['icon' => 'fa-brands fa-instagram', 'label' => 'إنستغرام'],
                'snapchat' => ['icon' => 'fa-brands fa-snapchat', 'label' => 'سناب شات'],
                'tiktok' => ['icon' => 'fa-brands fa-tiktok', 'label' => 'تيك توك'],
                'twitter' => ['icon' => 'fa-brands fa-x-twitter', 'label' => 'إكس'],
                'facebook' => ['icon' => 'fa-brands fa-facebook-f', 'label' => 'فيسبوك'],
                'linkedin' => ['icon' => 'fa-brands fa-linkedin-in', 'label' => 'لينكدإن'],
                'youtube' => ['icon' => 'fa-brands fa-youtube', 'label' => 'يوتيوب'],
            ];
            $activeSocials = array_filter($site->social_links);
        @endphp
        @if(!empty($activeSocials))
            <div class="bg-slate-950 text-slate-300 border-t border-slate-900 py-4 px-4">
                <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-3">
                    <span class="text-xs text-slate-500 font-semibold">تابعنا عبر منصات التواصل:</span>
                    @foreach($activeSocials as $net => $url)
                        @if(isset($socialIcons[$net]) && filter_var($url, FILTER_VALIDATE_URL))
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $socialIcons[$net]['label'] }}"
                               class="w-8 h-8 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-300 hover:text-white flex items-center justify-center text-xs transition">
                                <i class="{{ $socialIcons[$net]['icon'] }}"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    <!-- Floating WhatsApp Button -->
    @if($site->whatsapp)
        <a href="{{ route('sites.whatsapp', $site->slug) }}" target="_blank" class="fixed bottom-6 left-6 z-40 bg-emerald-700 hover:bg-emerald-800 text-white w-12 h-12 rounded-full flex items-center justify-center shadow-md transition transform hover:scale-105 group" title="تواصل عبر واتساب">{{-- taste-skill-ignore --}}
            <i class="fa-brands fa-whatsapp text-2xl"></i>
            <span class="absolute right-14 bg-slate-900 text-white text-xs font-medium py-1 px-2.5 rounded-md whitespace-nowrap opacity-0 group-hover:opacity-100 transition pointer-events-none">
                تواصل عبر واتساب
            </span>
        </a>
    @endif

    <!-- Universal Smart WhatsApp Cart, Coupons & Delivery Calculator (across all non-restaurant product themes) -->
    @php
        $universalCommerce = $site->effective_commerce;
        $hasStoreProducts = $site->relationLoaded('availableProducts') ? $site->availableProducts->isNotEmpty() : $site->availableProducts()->exists();
        $enableUniversalCart = !isset($page) && !in_array($site->theme, ['restaurant', 'baantepa', 'dental', 'qafila', 'ayar', 'ters', 'madar', 'basma'], true) && ($universalCommerce['cart_enabled'] ?? true) && $hasStoreProducts;
    @endphp
    @if($enableUniversalCart)
        @php
            $cartCatalogPayload = ($site->relationLoaded('availableProducts') ? $site->availableProducts : $site->availableProducts()->get())
                ->map(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'price' => (float) ($p->effective_price ?? $p->price ?? 0),
                    'image' => $p->image_url,
                    'whatsapp_url' => $p->whatsapp_order_url,
                ])->values();
        @endphp
        <!-- Floating Cart Pill -->
        <div id="refakUniversalCartBar" class="fixed bottom-6 right-6 z-40 translate-y-28 opacity-0 pointer-events-none transition-all duration-300">
            <button type="button" onclick="openUniversalCartModal()" class="flex items-center gap-3 bg-[#01003A] hover:bg-[#39176E] text-white px-5 py-3 rounded-full shadow-2xl border border-white/15 transition">
                <span class="relative inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#FD6903] text-white font-black text-xs tabular-nums" id="refakCartCount">0</span>
                <div class="text-right leading-tight">
                    <span class="block text-[11px] text-white/75">سلة الطلبات</span>
                    <span id="refakCartTotalBar" class="text-xs font-extrabold tabular-nums">0 {{ $universalCommerce['currency'] }}</span>
                </div>
                <i class="fa-solid fa-bag-shopping text-sm text-[#FD6903]"></i>
            </button>
        </div>

        <!-- Cart Drawer / Modal -->
        <div id="refakUniversalCartModal" class="fixed inset-0 z-[70] bg-slate-950/65 backdrop-blur-xs hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="سلة المشتريات">
            <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
                <div class="px-6 py-4 bg-gradient-to-l from-[#39176E] to-[#01003A] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-cart-shopping text-[#FD6903]"></i>
                        <h3 class="font-extrabold text-sm">سلة الطلبات المجمعة — {{ $site->business_name }}</h3>
                    </div>
                    <button type="button" onclick="closeUniversalCartModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition" aria-label="إغلاق">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </div>

                <div class="p-5 overflow-y-auto space-y-4 flex-1">
                    <div id="refakCartItemsList" class="space-y-2.5"></div>

                    <!-- Promo Coupon Input -->
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-3.5 space-y-2">
                        <label for="refakCouponInput" class="block text-xs font-bold text-slate-800">هل لديك كود خصم؟</label>
                        <div class="flex items-center gap-2">
                            <input type="text" id="refakCouponInput" placeholder="أدخل الكود مثال: WELCOME10" class="flex-1 text-xs px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono uppercase dir-ltr text-left focus:outline-none focus:border-[#39176E]">
                            <button type="button" onclick="applyUniversalCoupon()" class="px-4 py-2 rounded-xl bg-[#39176E] hover:bg-[#01003A] text-white text-xs font-bold transition">تطبيق</button>
                        </div>
                        <p id="refakCouponFeedback" class="hidden text-[11px] font-bold"></p>
                    </div>

                    <!-- Totals Breakdown -->
                    <div class="border border-slate-200 rounded-2xl p-4 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>المجموع الفرعي:</span>
                            <strong id="refakCartSubtotal" class="tabular-nums">0</strong>
                        </div>
                        <div id="refakDiscountRow" class="hidden flex justify-between text-emerald-700 font-bold">
                            <span>الخصم (<span id="refakDiscountCodeLabel"></span>):</span>
                            <strong id="refakCartDiscountVal" class="tabular-nums">0</strong>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>رسوم التوصيل:</span>
                            <strong id="refakCartDelivery" class="tabular-nums">0</strong>
                        </div>
                        <div id="refakFreeDeliveryHint" class="hidden text-[11px] text-amber-700 bg-amber-50 px-2.5 py-1.5 rounded-lg font-semibold"></div>
                        <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-black text-[#01003A]">
                            <span>الإجمالي النهائي:</span>
                            <span id="refakCartGrandTotal" class="text-[#FD6903] tabular-nums">0</span>
                        </div>
                    </div>

                    <!-- Customer Quick Details -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                        <input type="text" id="refakCartCustomerName" placeholder="الاسم الكريم" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none">
                        <input type="text" id="refakCartCustomerPhone" placeholder="رقم الجوال (اختياري)" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none font-mono dir-ltr text-left">
                    </div>
                    <input type="text" id="refakCartCustomerAddress" placeholder="العنوان / الحي (اختياري)" class="w-full text-xs px-3 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none">
                    <div id="refakCartSavedBanner" class="hidden text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-2 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>تم حفظ الطلب رقمياً في لوحة المتجر وجارٍ فتح واتساب لإرسال الفاتورة...</span>
                    </div>
                </div>

                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    <button type="button" onclick="checkoutUniversalCartWhatsapp()" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm py-3.5 rounded-2xl shadow-sm transition">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>إرسال الفاتورة والطلب عبر واتساب</span>
                    </button>
                </div>
            </div>
        </div>

        <script>
        (function() {
            const productsCatalog = @json($cartCatalogPayload);
            const commerceConfig = @json($universalCommerce);
            const merchantWhatsapp = @json($site->clean_whatsapp ?? $site->clean_phone ?? '');
            const businessTitle = @json($site->business_name);
            const currency = commerceConfig.currency || 'ر.س';

            let uCart = [];
            let appliedCoupon = null;

            function findProductForLink(anchor) {
                const href = anchor.getAttribute('href') || '';
                const byUrl = productsCatalog.find(p => p.whatsapp_url === href);
                if (byUrl) return byUrl;
                const card = anchor.closest('article, [data-name], [data-product-name]');
                const title = card?.getAttribute('data-name') || card?.getAttribute('data-product-name') || card?.querySelector('h3,h4')?.textContent?.trim();
                if (!title) return null;
                return productsCatalog.find(p => p.name === title) || null;
            }

            window.addToUniversalCart = function(productId) {
                const prod = productsCatalog.find(p => p.id === productId);
                if (!prod) return;
                const existing = uCart.find(i => i.id === productId);
                if (existing) {
                    existing.qty += 1;
                } else {
                    uCart.push({ id: prod.id, name: prod.name, price: Number(prod.price || 0), image: prod.image, qty: 1 });
                }
                renderUniversalCart();
                const bar = document.getElementById('refakUniversalCartBar');
                if (bar) bar.classList.remove('translate-y-28', 'opacity-0', 'pointer-events-none');
            };

            window.updateUniversalCartQty = function(id, delta) {
                const item = uCart.find(i => i.id === id);
                if (!item) return;
                item.qty += delta;
                if (item.qty <= 0) {
                    uCart = uCart.filter(i => i.id !== id);
                }
                renderUniversalCart();
            };

            window.openUniversalCartModal = function() {
                const modal = document.getElementById('refakUniversalCartModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    renderUniversalCart();
                }
            };

            window.closeUniversalCartModal = function() {
                const modal = document.getElementById('refakUniversalCartModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            };

            window.applyUniversalCoupon = function() {
                const input = document.getElementById('refakCouponInput');
                const fb = document.getElementById('refakCouponFeedback');
                if (!input || !fb) return;
                const code = input.value.trim().toUpperCase();
                fb.classList.remove('hidden', 'text-emerald-700', 'text-rose-600');
                if (!code) {
                    appliedCoupon = null;
                    fb.classList.add('hidden');
                    renderUniversalCart();
                    return;
                }
                const match = (commerceConfig.coupons || []).find(c => c.active !== false && String(c.code).toUpperCase() === code);
                if (!match) {
                    appliedCoupon = null;
                    fb.textContent = 'كود الخصم غير صالح أو منتهي الصلاحية.';
                    fb.classList.add('text-rose-600');
                } else {
                    appliedCoupon = match;
                    const label = match.type === 'percent' ? (match.value + '%') : (match.value + ' ' + currency);
                    fb.textContent = 'تم تطبيق كود الخصم بنجاح (' + label + ') ✓';
                    fb.classList.add('text-emerald-700');
                }
                renderUniversalCart();
            };

            function computeCartTotals() {
                const subtotal = uCart.reduce((acc, i) => acc + (i.price * i.qty), 0);
                let discount = 0;
                if (appliedCoupon && subtotal > 0) {
                    discount = appliedCoupon.type === 'percent'
                        ? (subtotal * (Number(appliedCoupon.value) / 100))
                        : Number(appliedCoupon.value);
                    discount = Math.min(subtotal, discount);
                }
                const afterDiscount = Math.max(0, subtotal - discount);
                let delivery = Number(commerceConfig.delivery_fee || 0);
                const freeOver = commerceConfig.free_delivery_over ? Number(commerceConfig.free_delivery_over) : null;
                if (freeOver && subtotal >= freeOver) {
                    delivery = 0;
                }
                const grandTotal = afterDiscount + delivery;
                return { subtotal, discount, delivery, freeOver, grandTotal };
            }

            window.renderUniversalCart = function() {
                const totalCount = uCart.reduce((s, i) => s + i.qty, 0);
                const totals = computeCartTotals();

                const countEl = document.getElementById('refakCartCount');
                const barTotalEl = document.getElementById('refakCartTotalBar');
                const bar = document.getElementById('refakUniversalCartBar');
                if (countEl) countEl.textContent = totalCount;
                if (barTotalEl) barTotalEl.textContent = totals.grandTotal.toFixed(0) + ' ' + currency;

                if (totalCount === 0) {
                    if (bar) bar.classList.add('translate-y-28', 'opacity-0', 'pointer-events-none');
                    closeUniversalCartModal();
                    return;
                }

                const itemsContainer = document.getElementById('refakCartItemsList');
                if (itemsContainer) {
                    itemsContainer.innerHTML = uCart.map(item => `
                        <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <img src="${item.image}" alt="" class="w-11 h-11 rounded-xl object-cover shrink-0 bg-white border border-slate-200">
                                <div class="min-w-0">
                                    <strong class="block text-slate-900 truncate">${item.name}</strong>
                                    <span class="text-[#39176E] font-bold tabular-nums">${item.price} ${currency}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 bg-white border border-slate-200 px-2.5 py-1 rounded-xl shrink-0">
                                <button type="button" onclick="updateUniversalCartQty(${item.id}, -1)" class="font-bold text-slate-600 hover:text-rose-600 px-1">-</button>
                                <span class="font-extrabold text-slate-900 tabular-nums">${item.qty}</span>
                                <button type="button" onclick="updateUniversalCartQty(${item.id}, 1)" class="font-bold text-[#FD6903] hover:text-[#39176E] px-1">+</button>
                            </div>
                        </div>
                    `).join('');
                }

                document.getElementById('refakCartSubtotal').textContent = totals.subtotal.toFixed(0) + ' ' + currency;
                const discRow = document.getElementById('refakDiscountRow');
                if (totals.discount > 0 && appliedCoupon) {
                    discRow.classList.remove('hidden');
                    document.getElementById('refakDiscountCodeLabel').textContent = appliedCoupon.code;
                    document.getElementById('refakCartDiscountVal').textContent = '-' + totals.discount.toFixed(0) + ' ' + currency;
                } else {
                    discRow.classList.add('hidden');
                }
                document.getElementById('refakCartDelivery').textContent = totals.delivery === 0 ? 'مجاني' : (totals.delivery.toFixed(0) + ' ' + currency);
                const freeHint = document.getElementById('refakFreeDeliveryHint');
                if (totals.freeOver && totals.subtotal < totals.freeOver && totals.delivery > 0) {
                    const rem = (totals.freeOver - totals.subtotal).toFixed(0);
                    freeHint.textContent = 'أضف منتجات بقيمة ' + rem + ' ' + currency + ' للحصول على توصيل مجاني!';
                    freeHint.classList.remove('hidden');
                } else {
                    freeHint.classList.add('hidden');
                }
                document.getElementById('refakCartGrandTotal').textContent = totals.grandTotal.toFixed(0) + ' ' + currency;
            };

            window.checkoutUniversalCartWhatsapp = async function() {
                if (uCart.length === 0) return;
                const totals = computeCartTotals();
                const custName = (document.getElementById('refakCartCustomerName')?.value || '').trim();
                const custPhone = (document.getElementById('refakCartCustomerPhone')?.value || '').trim();
                const custAddr = (document.getElementById('refakCartCustomerAddress')?.value || '').trim();
                const checkoutBtn = document.querySelector('#refakUniversalCartModal button[onclick="checkoutUniversalCartWhatsapp()"]');
                const origBtnHtml = checkoutBtn ? checkoutBtn.innerHTML : '';
                if (checkoutBtn) {
                    checkoutBtn.disabled = true;
                    checkoutBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>جاري تسجيل الطلب...</span>';
                }

                let serverOrder = null;
                try {
                    const res = await fetch("{{ route('sites.orders.store', $site->slug) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            items: uCart.map(i => ({ id: i.id, qty: i.qty })),
                            coupon_code: appliedCoupon ? appliedCoupon.code : null,
                            customer_name: custName || null,
                            customer_phone: custPhone || null,
                            customer_address: custAddr || null
                        })
                    });
                    const data = await res.json().catch(() => ({}));
                    if (res.ok && data.success) {
                        serverOrder = data;
                    } else if (res.status === 403 || res.status === 422) {
                        alert(data.message || 'تعذر إتمام الطلب حالياً.');
                        if (checkoutBtn) { checkoutBtn.disabled = false; checkoutBtn.innerHTML = origBtnHtml; }
                        return;
                    }
                } catch (e) {}

                if (checkoutBtn) {
                    checkoutBtn.disabled = false;
                    checkoutBtn.innerHTML = origBtnHtml;
                }

                const finalSubtotal = serverOrder ? Number(serverOrder.subtotal) : totals.subtotal;
                const finalDiscount = serverOrder ? Number(serverOrder.discount_amount) : totals.discount;
                const finalDelivery = serverOrder ? Number(serverOrder.delivery_fee) : totals.delivery;
                const finalTotal = serverOrder ? Number(serverOrder.total) : totals.grandTotal;
                const finalCurrency = serverOrder?.currency || currency;

                let lines = [
                    'طلب جديد من متجر: ' + businessTitle,
                    ...(serverOrder?.order_number ? ['رقم الفاتورة: ' + serverOrder.order_number] : []),
                    '------------------------',
                ];
                uCart.forEach((i, idx) => {
                    lines.push(`${idx + 1}. ${i.name} × ${i.qty} = ${(i.price * i.qty).toFixed(0)} ${finalCurrency}`);
                });
                lines.push('------------------------');
                lines.push('المجموع الفرعي: ' + finalSubtotal.toFixed(0) + ' ' + finalCurrency);
                if (finalDiscount > 0 && appliedCoupon) {
                    lines.push('كود الخصم (' + appliedCoupon.code + '): -' + finalDiscount.toFixed(0) + ' ' + finalCurrency);
                }
                lines.push('التوصيل: ' + (finalDelivery === 0 ? 'مجاني' : finalDelivery.toFixed(0) + ' ' + finalCurrency));
                lines.push('الإجمالي النهائي: ' + finalTotal.toFixed(0) + ' ' + finalCurrency);
                if (custName) lines.push('الاسم: ' + custName);
                if (custPhone) lines.push('الجوال: ' + custPhone);
                if (custAddr) lines.push('العنوان: ' + custAddr);

                const savedBanner = document.getElementById('refakCartSavedBanner');
                if (savedBanner) {
                    savedBanner.classList.remove('hidden');
                    setTimeout(() => savedBanner.classList.add('hidden'), 4500);
                }

                if (typeof recordWhatsappClick === 'function') recordWhatsappClick();
                if (typeof trackConversion === 'function') trackConversion('Purchase', { value: finalTotal, name: 'Universal Cart Order' });

                const msg = encodeURIComponent(lines.join('\n'));
                const targetPhone = merchantWhatsapp.replace(/[^0-9]/g, '');
                const url = targetPhone
                    ? ('https://api.whatsapp.com/send?phone=' + targetPhone + '&text=' + msg)
                    : ('https://api.whatsapp.com/send?text=' + msg);
                window.open(url, '_blank', 'noopener,noreferrer');
            };

            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('a[href*="api.whatsapp.com"], a[href*="wa.me"]').forEach(function(anchor) {
                    const matchedProd = findProductForLink(anchor);
                    if (!matchedProd) return;
                    const parent = anchor.parentElement;
                    if (!parent || parent.querySelector('[data-universal-cart-add]')) return;
                    const addBtn = document.createElement('button');
                    addBtn.type = 'button';
                    addBtn.setAttribute('data-universal-cart-add', String(matchedProd.id));
                    const isFlexRow = parent.classList.contains('flex') && !parent.classList.contains('flex-col');
                    addBtn.className = isFlexRow
                        ? 'shrink-0 inline-flex items-center justify-center gap-1.5 border border-slate-300 bg-slate-50 hover:bg-[#39176E] hover:text-white hover:border-[#39176E] text-slate-800 text-xs font-bold py-3 px-3.5 rounded-xl transition'
                        : 'mt-2 w-full inline-flex items-center justify-center gap-1.5 border border-slate-300 bg-slate-50 hover:bg-[#39176E] hover:text-white hover:border-[#39176E] text-slate-800 text-xs font-bold py-2.5 px-3 rounded-xl transition';
                    addBtn.innerHTML = isFlexRow
                        ? '<i class="fa-solid fa-cart-plus"></i><span>للسلة</span>'
                        : '<i class="fa-solid fa-cart-plus"></i><span>أضف للسلة المجمعة</span>';
                    addBtn.addEventListener('click', function() { addToUniversalCart(matchedProd.id); });
                    parent.appendChild(addBtn);
                });
            });
        })();
        </script>
    @endif

    <!-- Conversion Event Helper & WhatsApp Ad Tracking -->
    <script>
        function trackConversion(eventName, params) {
            eventName = eventName || 'Contact';
            params = params || {};
            const currency = params.currency || '{{ $site->currency_iso_code }}';
            const value = parseFloat(params.value || 0);
            const contentName = params.name || '{{ addslashes($site->business_name) }}';

            // Meta Pixel (Facebook & Instagram)
            if (typeof fbq === 'function') {
                fbq('track', eventName, {
                    content_name: contentName,
                    value: value,
                    currency: currency
                });
            }

            // Snapchat Pixel
            if (typeof snaptr === 'function') {
                snaptr('track', eventName === 'Purchase' ? 'PURCHASE' : 'CUSTOM_EVENT_1', {
                    price: value,
                    currency: currency,
                    item_category: contentName
                });
            }

            // TikTok Pixel
            if (typeof ttq === 'object' && typeof ttq.track === 'function') {
                ttq.track(eventName === 'Purchase' ? 'CompletePayment' : 'Contact', {
                    content_name: contentName,
                    value: value,
                    currency: currency
                });
            }

            // Google Analytics 4 (GA4)
            if (typeof gtag === 'function') {
                gtag('event', eventName === 'Purchase' ? 'purchase' : 'generate_lead', {
                    content_name: contentName,
                    value: value,
                    currency: currency
                });
            }
        }

        function recordWhatsappClick() {
            fetch("{{ route('sites.whatsapp.hit', $site->slug) }}", {
                method: 'POST',
                keepalive: true,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            }).catch(function() {});
        }

        // Auto-track WhatsApp Clicks, SEO image alt & lazy-load enhancements
        document.addEventListener('DOMContentLoaded', function() {
            const siteFallbackAlt = @json($site->business_name);
            document.querySelectorAll('img').forEach(function(img, idx) {
                if (!img.getAttribute('alt') || img.getAttribute('alt').trim() === '') {
                    const card = img.closest('[data-product-name], article, section');
                    const fallback = card?.getAttribute('data-product-name')
                        || card?.querySelector('h1,h2,h3,h4')?.textContent?.trim()
                        || siteFallbackAlt;
                    img.setAttribute('alt', fallback);
                }
                if (idx > 2 && !img.hasAttribute('loading')) {
                    img.setAttribute('loading', 'lazy');
                    img.setAttribute('decoding', 'async');
                }
            });

            document.querySelectorAll('a[href*="whatsapp"], a[href*="wa.me"], a[href*="api.whatsapp.com"]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const href = btn.getAttribute('href') || '';
                    if (!href.includes('/whatsapp')) {
                        recordWhatsappClick();
                    }
                    const card = btn.closest('.menu-item-card, [data-product-price]');
                    let price = 0;
                    let name = 'WhatsApp Inquiry';
                    if (card) {
                        price = parseFloat(card.getAttribute('data-product-price') || 0);
                        name = card.getAttribute('data-product-name') || name;
                    }
                    trackConversion('Contact', {
                        value: price,
                        name: name,
                        currency: '{{ $site->currency_iso_code }}'
                    });
                });
            });

            @if(session('lead_success'))
                trackConversion('Lead', {
                    name: 'Lead Form Submission'
                });
            @endif

            @if(session('lead_success') || (isset($errors) && $errors->any()))
                const feedbackEl = document.querySelector('[data-lead-feedback]') || document.getElementById('contact');
                if (feedbackEl) {
                    setTimeout(function() {
                        feedbackEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 120);
                }
            @endif
        });
    </script>

    @if(request()->query('preview') == '1' && auth()->check() && (auth()->user()->isSuperAdmin() || auth()->id() === $site->user_id))
        <!-- Interactive Studio Preview Click-to-Edit Overlay & Navigation Guard -->
        <style>
            section[data-editor-resolved] { position: relative; transition: outline 120ms ease; }
            section[data-editor-resolved]:hover { outline: 2px dashed #39176E; outline-offset: -2px; }
            #refakPreviewEditPill {
                position: fixed;
                z-index: 9999;
                display: none;
                align-items: center;
                gap: 6px;
                background: #39176E;
                color: #ffffff;
                font-size: 11px;
                font-weight: 700;
                padding: 6px 12px;
                border-radius: 9999px;
                box-shadow: 0 8px 20px -4px rgba(1,0,58,0.45);
                cursor: pointer;
                border: 1.5px solid #FD6903;
            }
            #refakPreviewEditPill:hover { background: #FD6903; }
        </style>
        <button type="button" id="refakPreviewEditPill">
            <i class="fa-solid fa-pen-to-square"></i>
            <span id="refakPreviewEditLabel">تعديل القسم</span>
        </button>
        <script>
            (function() {
                if (window === window.parent) return;

                const sectionLabels = {
                    hero: 'تعديل الواجهة الرئيسية',
                    partners: 'تعديل شركاء النجاح',
                    about: 'تعديل من نحن',
                    stats: 'تعديل الإحصائيات',
                    features: 'تعديل المميزات',
                    countdown: 'تعديل العدّاد التنازلي',
                    products: 'تعديل المنتجات',
                    services: 'تعديل الخدمات',
                    process: 'تعديل آلية العمل',
                    gallery: 'تعديل معرض الصور',
                    testimonials: 'تعديل آراء العملاء',
                    faq: 'تعديل الأسئلة الشائعة',
                    cta: 'تعديل بانر العرض',
                    contact: 'تعديل التواصل',
                    map: 'تعديل الخريطة'
                };

                function resolveSectionKey(sec, idx) {
                    const explicit = sec.getAttribute('data-editor-section');
                    if (explicit) return explicit;
                    const id = (sec.id || '').toLowerCase();
                    if (id.startsWith('custom-sec-')) return 'custom:' + id.replace('custom-sec-', '');
                    if (id === 'cta-banner') return 'cta';
                    if (['hero', 'partners', 'about', 'stats', 'features', 'countdown', 'products', 'services', 'process', 'gallery', 'testimonials', 'faq', 'contact', 'map'].includes(id)) {
                        return id;
                    }
                    if (sec.querySelector('form[action*="/contact"]')) return 'contact';
                    if (sec.querySelector('iframe[src*="maps"]')) return 'map';
                    if (sec.querySelector('.sajed-partners-swiper')) return 'partners';
                    if (sec.querySelector('[data-product-name], [data-universal-cart-add]')) return 'products';
                    if (sec.querySelector('details')) return 'faq';
                    if (idx === 0) return 'hero';
                    const txt = (sec.textContent || '');
                    if (txt.includes('آراء') || txt.includes('عملاؤنا')) return 'testimonials';
                    if (txt.includes('الخدمات') || txt.includes('الباقات')) return 'services';
                    return null;
                }

                // Tag hero H1 / tagline / description / CTA cleanly for live text sync
                const firstSec = document.querySelector('main section, body > section');
                if (firstSec) {
                    const h1 = firstSec.querySelector('h1');
                    if (h1 && !h1.hasAttribute('data-live-hero')) h1.setAttribute('data-live-hero', 'tagline');
                    const p = firstSec.querySelector('h1 + p, p.text-base, p.text-lg');
                    if (p && !p.hasAttribute('data-live-hero')) p.setAttribute('data-live-hero', 'description');
                }

                const pill = document.getElementById('refakPreviewEditPill');
                const pillLabel = document.getElementById('refakPreviewEditLabel');
                let currentHoverKey = null;

                document.querySelectorAll('section').forEach((sec, idx) => {
                    const key = resolveSectionKey(sec, idx);
                    if (!key) return;
                    sec.setAttribute('data-editor-resolved', key);

                    sec.addEventListener('mouseenter', function() {
                        currentHoverKey = key;
                        pillLabel.textContent = sectionLabels[key] || 'تعديل القسم المخصص';
                        const r = sec.getBoundingClientRect();
                        pill.style.top = Math.max(10, Math.min(window.innerHeight - 44, r.top + 12)) + 'px';
                        pill.style.right = '16px';
                        pill.style.display = 'inline-flex';
                    });
                });

                document.addEventListener('mouseleave', function() {
                    if (pill) pill.style.display = 'none';
                });

                pill?.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (currentHoverKey && typeof window.parent?.openSectionInspector === 'function') {
                        window.parent.openSectionInspector(currentHoverKey);
                    }
                });

                // Prevent accidental full-page navigation inside Editor Preview
                document.addEventListener('click', function(e) {
                    const a = e.target.closest('a');
                    if (!a || a.id === 'refakPreviewEditPill') return;
                    const href = a.getAttribute('href') || '';
                    if (href.startsWith('#')) return;
                    e.preventDefault();
                    const sec = a.closest('section[data-editor-resolved]');
                    if (sec && typeof window.parent?.openSectionInspector === 'function') {
                        window.parent.openSectionInspector(sec.getAttribute('data-editor-resolved'));
                    }
                }, true);

                document.addEventListener('submit', function(e) {
                    e.preventDefault();
                }, true);
            })();
        </script>
    @endif
    @if(!$site->hide_platform_branding && !isset($page))
        <div id="refak-platform-badge" class="bg-slate-950 text-slate-400 border-t border-white/10 py-3 px-4 text-center text-[11px]">
            <span>مدعوم من </span>
            <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="text-white font-bold hover:underline">منصة رفاق</a>
        </div>
    @endif

    @if($site->allow_custom_js && $site->custom_js !== '')
        <script id="merchant-custom-js">{!! $site->custom_js !!}</script>
    @endif
</body>
</html>
