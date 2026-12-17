<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $site->effective_og_title }}</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ $site->favicon_url }}">
    
    <!-- WhatsApp & Social Media Preview Cards (OpenGraph & Twitter Card) -->
    <meta name="description" content="{{ $site->effective_og_description }}">
    <meta property="og:title" content="{{ $site->effective_og_title }}">
    <meta property="og:description" content="{{ $site->effective_og_description }}">
    <meta property="og:image" content="{{ $site->effective_og_image_url }}">
    <meta property="og:image:secure_url" content="{{ $site->effective_og_image_url }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ $site->public_url }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site->business_name }}">
    <link rel="canonical" href="{{ $site->public_url }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $site->effective_og_title }}">
    <meta name="twitter:description" content="{{ $site->effective_og_description }}">
    <meta name="twitter:image" content="{{ $site->effective_og_image_url }}">

    <!-- Schema.org JSON-LD Structured Data for Google Rich Snippets -->
    @php
        $schemaTypes = [
            'restaurant' => 'Restaurant',
            'medical' => 'MedicalClinic',
            'law' => 'LegalService',
            'realestate' => 'RealEstateAgent',
            'beauty' => 'BeautySalon',
            'fitness' => 'ExerciseGym',
            'tech' => 'Organization',
            'services' => 'HomeAndConstructionBusiness',
            'corporate' => 'LocalBusiness',
            'portfolio' => 'ProfessionalService',
            'sajed' => 'Organization',
        ];
        $schemaType = $schemaTypes[$site->theme] ?? 'LocalBusiness';
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => $schemaType,
            'name' => $site->business_name,
            'description' => $site->effective_og_description,
            'url' => $site->public_url,
            'image' => $site->effective_og_image_url,
            'telephone' => $site->phone,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site->address,
                'addressCountry' => 'SA',
            ],
        ];
        if (!empty($site->logo_url)) {
            $jsonLd['logo'] = $site->logo_url;
        }
    @endphp
    <script type="application/ld+json">
    {!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>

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

    <!-- Social Links Bar (If configured by merchant and not rendered inside theme footer) -->
    @if($site->theme !== 'sajed' && !empty($site->social_links) && is_array($site->social_links))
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

    <!-- Conversion Event Helper & WhatsApp Ad Tracking -->
    <script>
        function trackConversion(eventName, params) {
            eventName = eventName || 'Contact';
            params = params || {};
            const currency = params.currency || 'SAR';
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

        // Auto-track WhatsApp Clicks and Product Ordering
        document.addEventListener('DOMContentLoaded', function() {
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
                        currency: 'SAR'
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
</body>
</html>
