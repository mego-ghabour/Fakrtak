<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>منصة رفاق | موقعك يستحق حضورًا رقميًا استثنائيًا</title>
    <meta name="description" content="منصة رفاق (Refak): أنشئ موقعك التجاري باحترافية، اختر التصميم المناسب لنشاطك، وتحكم في حضورك الرقمي بسهولة بدون برمجة.">
    <meta name="keywords" content="إنشاء موقع إلكتروني، تصميم موقع تجاري، منيو إلكتروني، منصة رفاق، موقع بدون برمجة، ربط واتساب، قوالب مواقع عربية">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

    <!-- Open Graph & Social Media Cards -->
    <meta property="og:locale" content="ar_SA">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Refak | منصة رفاق">
    <meta property="og:title" content="منصة رفاق | موقعك يستحق حضورًا رقميًا استثنائيًا">
    <meta property="og:description" content="منصة رفاق (Refak): أنشئ موقعك التجاري باحترافية، اختر التصميم المناسب لنشاطك، وتحكم في حضورك الرقمي بسهولة بدون برمجة.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/refak/84ea0b3bcab415ac.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="منصة رفاق | موقعك يستحق حضورًا رقميًا استثنائيًا">
    <meta name="twitter:description" content="أنشئ موقعك التجاري في دقائق بدون برمجة مع ربط واتساب وتهيئة SEO كاملة.">
    <meta name="twitter:image" content="{{ asset('images/refak/84ea0b3bcab415ac.png') }}">

    @php
        $platformSchemas = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'SoftwareApplication',
                'name' => 'منصة رفاق | Refak',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'inLanguage' => 'ar',
                'url' => url('/'),
                'description' => 'منصة عربية متكاملة لإنشاء وإطلاق المواقع التجارية والقوالب الجاهزة مع ربط الواتساب وتهيئة محركات البحث بدون برمجة.',
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'Refak | منصة رفاق',
                'url' => url('/'),
                'logo' => \App\Services\LandingAsset::refak('84ea0b3bcab415ac.png'),
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'هل أحتاج إلى خبرة برمجية لإنشاء موقعي على رفاق؟',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'لا، المنصة مصممة بالكامل بدون برمجة. اختر نشاطك والقالب المناسب وأضف منتجاتك وتواصل مع عملائك خلال دقائق.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'هل المواقع مهيأة لمحركات البحث (SEO) وتدعم الصفحات القانونية؟',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'نعم، كل موقع يُنشأ مع خريطة موقع Sitemap تلقائية، وبيانات منظمة Schema، وصفحات مخصصة لسياسة الخصوصية والاستبدال والاسترجاع.',
                        ],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($platformSchemas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;500;600;700;800;900&family=IBM+Plex+Sans+Arabic:wght@400;500;700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --refak-purple: #39176E;
            --refak-navy: #01003A;
            --refak-orange: #FD6903;
            --refak-orange-alt: #FF7201;
            --refak-surface: #F6F9FF;
            --refak-lavender: #EFE4FF;
            --refak-border: #E4EEF0;
            --ease-figma: cubic-bezier(0.22, 1, 0.36, 1);
        }

        html {
            scroll-behavior: smooth;
            overflow-x: clip;
        }

        body {
            font-family: 'Alexandria', 'IBM Plex Sans Arabic', sans-serif;
            background-color: #ffffff;
            color: var(--refak-navy);
            overflow-x: clip;
        }

        .font-ibm {
            font-family: 'IBM Plex Sans Arabic', 'Alexandria', sans-serif;
        }

        .font-inter {
            font-family: 'Inter', sans-serif;
        }

        /* Hero radial blue glow matching Figma 99:1922 */
        .hero-radial-bg {
            background-color: #ffffff;
            background-image: radial-gradient(ellipse 68% 68% at 24% 47%, rgba(56, 136, 199, 0.38) 0%, rgba(106, 166, 213, 0.24) 26%, rgba(156, 196, 227, 0.14) 50%, rgba(255, 255, 255, 0) 76%);
        }

        /* Hero Smart Animate Entrance (99:669 -> 99:1922, 0.8s ease-out) */
        @keyframes heroMockupDrop {
            0% { opacity: 0; transform: translateY(-220px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes heroSlideFromLeft {
            0% { opacity: 0; transform: translateX(-280px); }
            100% { opacity: 1; transform: translateX(0); }
        }

        @keyframes heroTextEnter {
            0% { opacity: 0; transform: translateX(64px); }
            100% { opacity: 1; transform: translateX(0); }
        }

        .hero-mockup-anim {
            animation: heroMockupDrop 0.8s ease-out both;
        }

        .hero-pill-1 {
            animation: heroSlideFromLeft 0.8s ease-out 0.04s both;
        }
        .hero-pill-2 {
            animation: heroSlideFromLeft 0.8s ease-out 0.1s both;
        }
        .hero-pill-3 {
            animation: heroSlideFromLeft 0.8s ease-out 0.16s both;
        }
        .hero-profit-anim {
            animation: heroSlideFromLeft 0.8s ease-out 0.08s both;
        }
        .hero-text-anim {
            animation: heroTextEnter 0.8s ease-out both;
        }

        /* Component 102 ("اكتشف المزيد") Smart Animate Hover (0.3s cubic-bezier(0,0,0.58,1)) */
        .cta-discover-btn {
            position: relative;
            overflow: hidden;
            transition: color 0.3s cubic-bezier(0, 0, 0.58, 1), box-shadow 0.3s ease;
        }
        .cta-discover-btn .cta-circle-fill {
            position: absolute;
            right: 0;
            top: 50%;
            width: 56px;
            height: 56px;
            border-radius: 9999px;
            background-color: #fd6903;
            transform: translateY(-50%);
            transition: width 0.3s cubic-bezier(0, 0, 0.58, 1);
            z-index: 0;
        }
        .cta-discover-btn:hover .cta-circle-fill {
            width: 100%;
        }
        .cta-discover-btn:hover .cta-label {
            color: #ffffff;
        }

        /* Template Marquee (99:963 -> 99:511, linear continuous loop) */
        @keyframes refakMarqueeLTR {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            gap: 20px;
            animation: refakMarqueeLTR 20s linear infinite;
        }
        @media (min-width: 640px) {
            .marquee-track {
                gap: 48px;
            }
        }
        .marquee-wrapper:hover .marquee-track {
            animation-play-state: paused;
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Tool rows Smart Animate Slide-In (99:854..859 -> 0.8s ease-out) */
        .tool-row .tool-slide-text,
        .tool-row .tool-slide-card {
            opacity: 0;
            transition: transform 0.8s ease-out, opacity 0.8s ease-out;
        }
        @media (max-width: 1023px) {
            .tool-row[data-reverse="0"] .tool-slide-text,
            .tool-row[data-reverse="1"] .tool-slide-text,
            .tool-row[data-reverse="0"] .tool-slide-card,
            .tool-row[data-reverse="1"] .tool-slide-card {
                transform: translateY(24px);
            }
        }
        @media (min-width: 1024px) {
            .tool-row[data-reverse="0"] .tool-slide-text { transform: translateX(220px); }
            .tool-row[data-reverse="0"] .tool-slide-card { transform: translateX(-220px); }
            .tool-row[data-reverse="1"] .tool-slide-text { transform: translateX(-220px); }
            .tool-row[data-reverse="1"] .tool-slide-card { transform: translateX(220px); }
        }

        .tool-row.is-visible .tool-slide-text,
        .tool-row.is-visible .tool-slide-card {
            opacity: 1;
            transform: translateX(0);
        }

        /* Bento & reveal cards */
        .reveal-card {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.65s var(--ease-figma), transform 0.65s var(--ease-figma);
        }
        .reveal-card.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Slow orbital rotation for Triangle Rings (99:867 & 99:1345 -> 99:2007) */
        @keyframes slowOrbit {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes ctaRingEaseOut {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .animate-orbit-slow {
            animation: slowOrbit 24s linear infinite;
        }
        .animate-orbit-cta {
            animation: ctaRingEaseOut 5s ease-out infinite;
        }

        /* FAQ smooth accordion */
        .faq-answer {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.28s ease-out;
        }
        .faq-item[data-open="true"] .faq-answer {
            grid-template-rows: 1fr;
        }
        .faq-item[data-open="true"] .faq-chevron {
            transform: rotate(180deg);
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-mockup-anim, .hero-pill-1, .hero-pill-2, .hero-pill-3, .hero-profit-anim, .hero-text-anim,
            .marquee-track, .animate-orbit-slow, .animate-orbit-cta {
                animation: none !important;
            }
            .tool-row .tool-slide-text, .tool-row .tool-slide-card, .reveal-card {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="antialiased selection:bg-[#39176e] selection:text-white">

    {{-- 1. Header (Figma 99:747 + Top Bar Screenshot) --}}
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-[#e4eef0]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 h-[66px] sm:h-[76px] flex items-center justify-between gap-3 sm:gap-4">
            {{-- Brand Logo (Right in RTL) --}}
            <a href="#home" class="flex items-center gap-2 sm:gap-2.5 shrink-0" aria-label="منصة رفاق الرئيسية">
                <img src="{{ \App\Services\LandingAsset::refak('3e36cee1f19804f8.svg') }}" alt="" class="w-5 h-5 sm:w-6 sm:h-6">
                <span class="font-bold text-[19px] sm:text-[22px] leading-[32px] text-[#01003a] tracking-tight">REFAK</span>
            </a>

            {{-- Center Nav Links --}}
            <nav class="hidden lg:flex items-center gap-8 text-[15px] leading-[24px] font-normal text-[#01003a]" aria-label="التنقل الرئيسي">
                <a href="#home" class="hover:text-[#fd6903] transition">الرئيسية</a>
                <a href="#services" class="hover:text-[#fd6903] transition">الخدمات</a>
                <a href="#workflow" class="hover:text-[#fd6903] transition">المنهجية</a>
                <a href="#results" class="hover:text-[#fd6903] transition">النتائج</a>
                <a href="#faq" class="hover:text-[#fd6903] transition">الأسئلة الشائعة</a>
            </nav>

            {{-- Action Button (Left in RTL matching Figma top bar) --}}
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ auth()->user()->isSuperAdmin() ? route('sites.index') : route('tenant.dashboard') }}"
                       class="bg-[#fd6903] hover:bg-[#e55d00] text-white font-medium text-[13px] sm:text-[15px] leading-[24px] px-4 sm:px-6 py-2 sm:py-2.5 rounded-[12px] sm:rounded-[14px] transition shadow-sm">
                        لوحة التحكم
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="bg-[#fd6903] hover:bg-[#e55d00] text-white font-medium text-[13px] sm:text-[15px] leading-[24px] px-4 sm:px-6 py-2 sm:py-2.5 rounded-[12px] sm:rounded-[14px] transition shadow-sm whitespace-nowrap">
                        احجز استشارة مجانية
                    </a>
                @endauth

                <button type="button" id="mobileMenuBtn" aria-label="فتح القائمة" aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl border border-[#e4eef0] text-[#01003a] hover:bg-[#f6f9ff] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-[#e4eef0] px-4 py-4 space-y-2 shadow-lg">
            <a href="#home" class="mobile-nav-link block px-4 py-2.5 rounded-xl bg-[#f6f9ff] text-[#01003a] font-medium text-sm">الرئيسية</a>
            <a href="#services" class="mobile-nav-link block px-4 py-2.5 rounded-xl bg-[#f6f9ff] text-[#01003a] font-medium text-sm">الخدمات</a>
            <a href="#workflow" class="mobile-nav-link block px-4 py-2.5 rounded-xl bg-[#f6f9ff] text-[#01003a] font-medium text-sm">المنهجية</a>
            <a href="#results" class="mobile-nav-link block px-4 py-2.5 rounded-xl bg-[#f6f9ff] text-[#01003a] font-medium text-sm">النتائج</a>
            <a href="#faq" class="mobile-nav-link block px-4 py-2.5 rounded-xl bg-[#f6f9ff] text-[#01003a] font-medium text-sm">الأسئلة الشائعة</a>
            @guest
                <div class="pt-2 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-xl border border-[#39176e] text-[#39176e] font-semibold text-sm">دخول التاجر</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-xl bg-[#fd6903] text-white font-semibold text-sm">ابدأ الآن</a>
                </div>
            @endguest
        </div>
    </header>

    {{-- 2. Hero Section (Figma 99:669 -> 99:1922 Animated Entrance) --}}
    <section id="home" class="hero-radial-bg relative overflow-hidden pt-7 pb-10 lg:py-10 lg:min-h-[810px] flex items-center">
        <div class="max-w-[1680px] w-full mx-auto px-4 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-6 items-center">

            {{-- Right Column (RTL): Headline + Subtitle + CTAs --}}
            <div class="lg:col-span-6 hero-text-anim text-center sm:text-right space-y-4 sm:space-y-6 z-10">
                <h1 class="font-extrabold text-[34px] sm:text-[48px] xl:text-[58px] 2xl:text-[72px] leading-[1.42] sm:leading-[1.43] tracking-[-0.03em] text-[#01003a]">
                    <span class="block sm:whitespace-nowrap">موقعك يستحق</span>
                    <span class="block sm:whitespace-nowrap">
                        <span>حضورًا رقميًا</span>
                        <span class="text-[#fd6903]">استثنائيًا.</span>
                    </span>
                </h1>

                <p class="font-normal text-[#01003a] text-[15px] sm:text-[19px] leading-[1.9] sm:leading-[2.2] max-w-[552px] mx-auto sm:mx-0">
                    أنشئ موقعك التجاري باحترافية، اختر التصميم المناسب لنشاطك، وتحكم في حضورك الرقمي بسهولة.
                </p>

                <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center sm:justify-start gap-3 sm:gap-4 pt-2">
                    {{-- Component 102: اكتشف المزيد --}}
                    <a href="{{ route('register') }}"
                       class="cta-discover-btn bg-white h-[52px] sm:h-[56px] w-full max-w-[290px] sm:w-[255px] rounded-[34px] shadow-[0_2px_10px_rgba(0,0,0,0.11)] inline-flex items-center justify-between pr-3 pl-6">
                        <span class="cta-circle-fill"></span>
                        <span class="relative z-10 w-10 h-10 flex items-center justify-center mr-1">
                            <img src="{{ \App\Services\LandingAsset::refak('93386c8208af17a1.svg') }}" alt="" class="w-4 h-4 -rotate-45">
                        </span>
                        <span class="cta-label relative z-10 font-semibold text-[16px] sm:text-[17px] leading-[17px] text-black mx-auto transition-colors">
                            اكتشف المزيد
                        </span>
                    </a>

                    {{-- Link [inline-flex]: اكتشف القوالب --}}
                    <a href="#themes"
                       class="h-[50px] sm:h-[56px] w-full max-w-[290px] sm:w-[217px] rounded-full border-[1.35px] border-[#39176e] text-[#39176e] hover:bg-[#39176e] hover:text-white transition duration-300 ease-out inline-flex items-center justify-center gap-3 font-bold text-[13px] leading-[30px] group">
                        <img src="{{ \App\Services\LandingAsset::refak('c1032b5b9d3589aa.svg') }}" alt="" class="w-[21px] h-[21px] group-hover:brightness-0 group-hover:invert transition">
                        <span>اكتشف القوالب</span>
                    </a>
                </div>
            </div>

            {{-- Left Column (RTL): Devices Mockup + 3 Orange Pills + Floating Profit Card --}}
            <div class="lg:col-span-6 space-y-4">
                <div class="relative w-full aspect-[870/685] max-w-[900px] mx-auto select-none" dir="ltr">
                    {{-- Devices (Laptop + Tablet + Phone) --}}
                    <div class="hero-mockup-anim absolute inset-[2%_6%] sm:inset-auto" style="left: 10.47%; top: 1.02%; width: 87.61%; height: 97.96%;">
                        <img src="{{ \App\Services\LandingAsset::refak('84ea0b3bcab415ac.png') }}" alt="واجهات منصة رفاق على اللابتوب والتابلت والجوال" class="w-full h-full object-contain pointer-events-none">
                    </div>

                    {{-- Floating Pill 1: موقعك بدون برمجة --}}
                    <div class="hero-pill-1 hidden sm:inline-flex absolute backdrop-blur-[16px] bg-[#f38922]/75 rounded-full shadow-[0_2px_6px_rgba(0,0,0,0.22)] items-center justify-between gap-2 pl-4 pr-0.5 py-0.5"
                         style="left: 69.89%; top: 27.74%; min-width: 26.66%; height: 6.8%;" dir="rtl">
                        <span class="font-bold text-white text-[10px] sm:text-xs xl:text-[13px] pr-3 whitespace-nowrap">موقعك بدون برمجة</span>
                        <img src="{{ \App\Services\LandingAsset::refak('ce166c91f0098e14.svg') }}" alt="" class="h-[100%] aspect-square shrink-0">
                    </div>

                    {{-- Floating Pill 2: قوالب احترافية جاهزة --}}
                    <div class="hero-pill-2 hidden sm:inline-flex absolute backdrop-blur-[16px] bg-[#f38922]/75 rounded-full shadow-[0_2px_6px_rgba(0,0,0,0.22)] items-center justify-between gap-2 pl-4 pr-0.5 py-0.5"
                         style="left: 64.83%; top: 37.66%; min-width: 26.66%; height: 6.8%;" dir="rtl">
                        <span class="font-bold text-white text-[10px] sm:text-xs xl:text-[13px] pr-3 whitespace-nowrap">قوالب احترافية جاهزة</span>
                        <img src="{{ \App\Services\LandingAsset::refak('bdd9d2cf96edfaff.svg') }}" alt="" class="h-[100%] aspect-square shrink-0">
                    </div>

                    {{-- Floating Pill 3: إدارة أعمالك بسهولة --}}
                    <div class="hero-pill-3 hidden sm:inline-flex absolute backdrop-blur-[16px] bg-[#f38922]/75 rounded-full shadow-[0_2px_6px_rgba(0,0,0,0.22)] items-center justify-between gap-2 pl-4 pr-0.5 py-0.5"
                         style="left: 11.95%; top: 84.09%; min-width: 26.66%; height: 6.8%;" dir="rtl">
                        <span class="font-bold text-white text-[10px] sm:text-xs xl:text-[13px] pr-3 whitespace-nowrap">إدارة أعمالك بسهولة</span>
                        <img src="{{ \App\Services\LandingAsset::refak('685687c5295db6c7.svg') }}" alt="" class="h-[100%] aspect-square shrink-0">
                    </div>

                    {{-- Floating Profit Card: أرباح متجرك الالكتروني --}}
                    <div class="hero-profit-anim hidden sm:block absolute" style="left: 3.33%; top: 12.96%; width: 29.66%; height: 33.48%;">
                        {{-- Frosted Outer Frame --}}
                        <div class="absolute backdrop-blur-[16px] bg-[#f38922]/20 rounded-[11px] shadow-[0_2px_8px_rgba(0,0,0,0.18)] p-2"
                             style="left: 10.1%; top: 12.87%; width: 89.9%; height: 74.28%;">
                            <div class="w-full h-full bg-white rounded-[10px] flex flex-col items-center justify-between pt-2.5 pb-1 px-2 text-center" dir="rtl">
                                <div>
                                    <p class="font-ibm font-bold text-[#132f44] text-[9px] sm:text-[11px] xl:text-[12.5px] leading-tight">أربــاح متجرك الالكتروني</p>
                                    <p class="font-ibm font-medium text-[#132f44] text-[7px] sm:text-[9px] xl:text-[10px] leading-tight mt-0.5">
                                        أربــــاح <span class="font-bold">33%</span> أكثر من الشهر الماضي
                                    </p>
                                </div>
                                <div class="relative w-[62%] aspect-square flex items-center justify-center -mb-2">
                                    <img src="{{ \App\Services\LandingAsset::refak('67eff58cc50d6ea1.svg') }}" alt="" class="w-[82%] h-auto">
                                    <span class="absolute font-extrabold text-[#132f44] text-xs sm:text-base xl:text-[20px] tracking-tight" style="top: 38%; left: 26%;">80%</span>
                                </div>
                            </div>
                        </div>
                        {{-- Orange Trending Up Circle Badge --}}
                        <div class="absolute bg-[#f38922] rounded-full shadow-[0_18px_30px_-4px_rgba(0,0,0,0.42)] flex items-center justify-center"
                             style="left: 0; top: 0; width: 28.85%; aspect-ratio: 1 / 1;">
                            <img src="{{ \App\Services\LandingAsset::refak('14d347f12fe2c1b7.svg') }}" alt="" class="w-[44%] h-[44%]">
                        </div>
                    </div>
                </div>

                {{-- Mobile-only clean pill badges & growth highlight (preserving exact Figma hero highlights without edge clipping) --}}
                <div class="sm:hidden flex flex-wrap items-center justify-center gap-2 pt-1">
                    <span class="inline-flex items-center gap-2 bg-[#f38922]/90 text-white font-bold text-xs px-3.5 py-1.5 rounded-full shadow-sm">
                        <img src="{{ \App\Services\LandingAsset::refak('ce166c91f0098e14.svg') }}" alt="" class="w-5 h-5">
                        <span>موقعك بدون برمجة</span>
                    </span>
                    <span class="inline-flex items-center gap-2 bg-[#f38922]/90 text-white font-bold text-xs px-3.5 py-1.5 rounded-full shadow-sm">
                        <img src="{{ \App\Services\LandingAsset::refak('bdd9d2cf96edfaff.svg') }}" alt="" class="w-5 h-5">
                        <span>قوالب احترافية جاهزة</span>
                    </span>
                    <span class="inline-flex items-center gap-2 bg-[#f38922]/90 text-white font-bold text-xs px-3.5 py-1.5 rounded-full shadow-sm">
                        <img src="{{ \App\Services\LandingAsset::refak('685687c5295db6c7.svg') }}" alt="" class="w-5 h-5">
                        <span>إدارة أعمالك بسهولة</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Purple Trust Strip (Figma 99:670) --}}
    @php
        $trustItems = [
            ['label' => '١٠ قوالب متخصصة', 'icon' => 'd6f031f0970d3ca3.svg'],
            ['label' => 'طلبات عبر واتساب', 'icon' => '620afe0b6660a371.svg'],
            ['label' => 'نطاق مخصص وSSL', 'icon' => 'd96ddfb9d6efec94.svg'],
            ['label' => 'دفع لمرة واحدة', 'icon' => 'cce48a12af8adaf3.svg'],
        ];
    @endphp
    <section class="bg-[#39176e] border-b border-[#e4eef0]">
        <div class="max-w-[1600px] mx-auto px-3 sm:px-8 py-2 sm:py-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-[#e4eef0]/20 lg:bg-transparent lg:divide-x lg:divide-x-reverse lg:divide-[#e4eef0]">
                @foreach($trustItems as $item)
                    <div class="bg-[#39176e] flex items-center justify-center gap-2 sm:gap-3.5 py-3.5 sm:py-5 px-2 sm:px-4">
                        <img src="{{ \App\Services\LandingAsset::refak($item['icon']) }}" alt="" loading="lazy" decoding="async" class="w-5 h-5 sm:w-[26px] sm:h-[26px] shrink-0">
                        <span class="font-semibold text-[#e4eef0] text-xs sm:text-[15px] leading-[24px] sm:leading-[27px] whitespace-nowrap">{{ $item['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Templates Showcase & Continuous Linear Marquee (Figma 99:703 + 99:688 + 99:963 -> 99:511) --}}
    @php
        $templateCategories = [
            ['key' => 'all', 'label' => 'الكل'],
            ['key' => 'restaurants', 'label' => 'المطاعم'],
            ['key' => 'clinics', 'label' => 'العيادات'],
            ['key' => 'auto', 'label' => 'السيارات وقطع الغيار'],
            ['key' => 'logistics', 'label' => 'الشحن واللوجستيات'],
            ['key' => 'realestate', 'label' => 'العقارات'],
            ['key' => 'professional', 'label' => 'الخدمات المهنية'],
            ['key' => 'fitness_beauty', 'label' => 'اللياقة والجمال'],
            ['key' => 'corporate_tech', 'label' => 'الشركات والتقنية'],
        ];

        $templateCards = [
            ['cat' => 'professional', 'tag' => 'مستقلين ومصممين', 'title' => 'نموذج مستقلين ومصممين', 'img' => '01e3e4bfe29fb5b6.png', 'href' => '/site/portfolio-demo'],
            ['cat' => 'clinics', 'tag' => 'عيادات طبية', 'title' => 'نموذج العيادات الطبية', 'img' => '814794ee584cb2ae.png', 'href' => '/site/medical-demo'],
            ['cat' => 'clinics', 'tag' => 'عيادات الأسنان • جديد', 'title' => 'نموذج عيادات الأسنان SMILES', 'img' => 'theme-dental.png', 'href' => '/site/dental-demo'],
            ['cat' => 'clinics', 'tag' => 'عيادات الأسنان • فيديو تفاعلي', 'title' => 'نموذج بسمة لطب الأسنان', 'img' => 'theme-basma.png', 'href' => '/site/basma-demo'],
            ['cat' => 'auto', 'tag' => 'صيانة السيارات • تفاعلي', 'title' => 'نموذج عيار لصيانة السيارات', 'img' => 'theme-ayar.png', 'href' => '/site/ayar-demo'],
            ['cat' => 'auto', 'tag' => 'قطع غيار السيارات • 3D', 'title' => 'نموذج تِرس لقطع غيار السيارات', 'img' => 'theme-ters.png', 'href' => '/site/ters-demo'],
            ['cat' => 'logistics', 'tag' => 'الشحن واللوجستيات • 3D', 'title' => 'نموذج قافلة للشحن واللوجستيات', 'img' => 'theme-qafila.png', 'href' => '/site/qafila-demo'],
            ['cat' => 'realestate', 'tag' => 'عقارات', 'title' => 'نموذج العقارات والمشاريع', 'img' => 'b136b5db8861bd3a.png', 'href' => '/site/realestate-demo'],
            ['cat' => 'restaurants', 'tag' => 'مطاعم وكافيهات', 'title' => 'نموذج مطاعم وكافيهات', 'img' => '73e249da17418b02.png', 'href' => '/site/restaurant-demo'],
            ['cat' => 'restaurants', 'tag' => 'مطاعم وكافيهات • جديد', 'title' => 'نموذج مطاعم بان تيبا الفاخر', 'img' => 'theme-baantepa.png', 'href' => '/site/baantepa-demo'],
            ['cat' => 'fitness_beauty', 'tag' => 'أندية رياضية', 'title' => 'نموذج أندية رياضية', 'img' => '8404b64539861929.png', 'href' => '/site/fitness-demo'],
            ['cat' => 'professional', 'tag' => 'صيانة', 'title' => 'نموذج الصيانات', 'img' => 'aad4fb12361b3b87.png', 'href' => '/site/services-demo'],
            ['cat' => 'professional', 'tag' => 'الصيانة المنزلية • جديد', 'title' => 'نموذج مدار للصيانة والتنظيف', 'img' => 'theme-madar.png', 'href' => '/site/madar-demo'],
            ['cat' => 'professional', 'tag' => 'مكاتب المحاماة', 'title' => 'نموذج مكاتب المحاماة', 'img' => '25d517c096615cff.png', 'href' => '/site/law-demo'],
            ['cat' => 'corporate_tech', 'tag' => 'تقنية وبرمجيات', 'title' => 'نموذج تقنية وبرمجيات', 'img' => '986a90fa13249b67.png', 'href' => '/site/tech-demo'],
            ['cat' => 'corporate_tech', 'tag' => 'شركات ومؤسسات', 'title' => 'نموذج شركات ومؤسسات', 'img' => '4b8ac3c01ac73e54.png', 'href' => '/site/corporate-demo'],
            ['cat' => 'fitness_beauty', 'tag' => 'العناية', 'title' => 'نموذج العناية والجمال', 'img' => 'b1fc336921fb280c.png', 'href' => '/site/beauty-demo'],
        ];
    @endphp
    <section id="themes" class="bg-white pt-12 sm:pt-16 lg:pt-24 pb-10 sm:pb-12 overflow-hidden">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-8 lg:px-14 space-y-5 sm:space-y-6 text-right">
            <div class="space-y-3 sm:space-y-4">
                <h2 class="font-extrabold text-[28px] sm:text-5xl lg:text-[68px] leading-[1.55] sm:leading-[1.55] lg:leading-[1.55] tracking-[-0.03em]">
                    <span class="text-[#01003a]">من أي مجال..</span>
                    <span class="text-[#fd6903]">اصنع حضورك.</span>
                </h2>
                <p class="font-normal text-[#01003a] text-[15px] sm:text-[20px] leading-[1.85] sm:leading-[39px]">
                    سبعة عشر قالباً حياً، لكل منها تصميم ومزايا تناسب طبيعة نشاطك.
                </p>
            </div>

            {{-- Filter Pills (horizontal snap strip on mobile, wrap on sm+) --}}
            <div class="flex overflow-x-auto no-scrollbar snap-x sm:flex-wrap items-center gap-2 sm:gap-2.5 pt-1 pb-1 sm:pb-0" id="templateFilterBar">
                @foreach($templateCategories as $idx => $cat)
                    <button type="button"
                            data-filter="{{ $cat['key'] }}"
                            class="tpl-filter-btn shrink-0 snap-start h-[44px] sm:h-[59px] px-4 sm:px-6 rounded-[10px] sm:rounded-[11px] text-[12.5px] sm:text-[13px] leading-[24px] sm:leading-[27px] font-semibold text-white whitespace-nowrap transition cursor-pointer {{ $idx === 0 ? 'bg-[#01003a]' : 'bg-[#39176e] hover:bg-[#4e2294]' }}">
                        {{ $cat['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Marquee Track (All mode - dir="ltr" ensures 100% seamless infinite loop) --}}
        <div id="marqueeMode" class="marquee-wrapper mt-8 sm:mt-12 overflow-hidden" dir="ltr">
            <div class="marquee-track">
                @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                    @foreach($templateCards as $card)
                        <div class="w-[290px] sm:w-[460px] lg:w-[500px] h-[300px] sm:h-[409px] bg-[#f6f9ff] border-[0.3px] border-[#2e58ed] rounded-[18px] sm:rounded-[20px] overflow-hidden flex flex-col justify-between shrink-0 shadow-sm hover:shadow-xl transition" dir="rtl">
                            <div class="px-4 sm:px-8 pt-4 sm:pt-6 flex-1 overflow-hidden">
                                <div class="w-full h-full rounded-t-[16px] sm:rounded-t-[20px] overflow-hidden bg-white shadow-sm">
                                    <img src="{{ \App\Services\LandingAsset::refak($card['img']) }}" alt="{{ $card['title'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
                                </div>
                            </div>
                            <div class="bg-[#39176e] border-t border-[#252f42] h-[76px] sm:h-[92px] px-4 sm:px-6 flex items-center justify-between shrink-0">
                                <div class="text-right min-w-0">
                                    <span class="block font-normal text-[#a8c5ff] text-[11px] sm:text-[12px] leading-[20px] sm:leading-[26px] truncate">{{ $card['tag'] }}</span>
                                    <span class="block font-bold text-white text-[15px] sm:text-[18px] leading-[24px] sm:leading-[32px] truncate">{{ $card['title'] }}</span>
                                </div>
                                <a href="{{ $card['href'] }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 sm:gap-2 text-[#a8c5ff] hover:text-white font-bold text-[11px] sm:text-[10px] leading-[26px] px-2.5 sm:px-3 py-2 rounded-lg transition shrink-0">
                                    <span>معاينة</span>
                                    <img src="{{ \App\Services\LandingAsset::refak('f14462155dd90b63.svg') }}" alt="" loading="lazy" decoding="async" class="w-3.5 h-3.5 sm:w-4 sm:h-4">
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>

        {{-- Filtered Grid Mode (when a specific category pill is selected) --}}
        <div id="filteredMode" class="hidden max-w-[1600px] mx-auto px-4 sm:px-8 lg:px-14 mt-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" id="filteredGrid">
                @foreach($templateCards as $card)
                    <div data-cat="{{ $card['cat'] }}"
                         class="filtered-card h-[390px] bg-[#f6f9ff] border-[0.5px] border-[#2e58ed]/40 rounded-[20px] overflow-hidden flex flex-col justify-between shadow-sm hover:shadow-xl transition">
                        <div class="px-7 pt-6 flex-1 overflow-hidden">
                            <div class="w-full h-full rounded-t-[20px] overflow-hidden bg-white shadow-sm">
                                <img src="{{ \App\Services\LandingAsset::refak($card['img']) }}" alt="{{ $card['title'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
                            </div>
                        </div>
                        <div class="bg-[#39176e] border-t border-[#252f42] h-[92px] px-6 flex items-center justify-between shrink-0">
                            <div class="text-right">
                                <span class="block text-[#a8c5ff] text-xs">{{ $card['tag'] }}</span>
                                <span class="block font-bold text-white text-[18px] mt-0.5">{{ $card['title'] }}</span>
                            </div>
                            <a href="{{ $card['href'] }}" target="_blank"
                               class="inline-flex items-center gap-2 text-[#a8c5ff] hover:text-white font-bold text-xs px-3 py-2 rounded-lg transition">
                                <span>معاينة</span>
                                <img src="{{ \App\Services\LandingAsset::refak('f14462155dd90b63.svg') }}" alt="" loading="lazy" decoding="async" class="w-4 h-4">
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Showcase / Globe Section (Figma 99:709) --}}
    <section class="bg-white pt-10 sm:pt-14 lg:pt-24 pb-0 overflow-hidden relative">
        <div class="max-w-[1680px] mx-auto px-4 sm:px-8 relative">
            {{-- Centered Display Headline --}}
            <div class="text-center space-y-1.5 sm:space-y-2 relative z-10 mb-5 sm:mb-6 lg:mb-0">
                <h2 class="font-extrabold text-[22px] sm:text-4xl lg:text-[48px] leading-[1.7] sm:leading-[1.8] lg:leading-[1.8] text-[#01003a]">
                    خلّي <span class="text-[#fd6903]">مشروعـــك</span> يلمع في السوق الرقمـــي<span class="text-[#fd6903]">!</span>
                </h2>
                <p class="font-extrabold text-[22px] sm:text-4xl lg:text-[48px] leading-[1.6] sm:leading-[1.7] lg:leading-[1.7] text-[#01003a]">
                    بلمسة من <span class="text-[#fd6903]">رفـــــــاق</span>
                </p>
            </div>

            {{-- Mobile Summary Cards Strip (shown < sm so trust + weekly growth stay crisp without crowding man/phone) --}}
            <div class="sm:hidden grid grid-cols-2 gap-3 mb-4">
                <div class="bg-[#f6f9ff] border border-[#e4eef0] rounded-2xl p-3 text-right">
                    <p class="font-bold text-[#01003a] text-xs mb-1.5">عملاء وثقوا بنا</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1">
                            <img src="{{ \App\Services\LandingAsset::refak('5cf7a4a13282603e.svg') }}" alt="" loading="lazy" decoding="async" class="w-4 h-4">
                            <span class="font-bold text-[#757575] text-sm">300+</span>
                        </div>
                        <div class="flex -space-x-2 space-x-reverse">
                            @foreach(['cde940a83539c5f4.png', '4836afe6d5b93dc7.png', '26dd022555162883.png'] as $av)
                                <img src="{{ \App\Services\LandingAsset::refak($av) }}" alt="" loading="lazy" decoding="async" class="w-6 h-6 rounded-full object-cover ring-2 ring-white">
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="bg-[#f6f9ff] border border-[#e4eef0] rounded-2xl p-3 text-left flex flex-col justify-between" dir="ltr">
                    <p class="font-bold text-[#01003a] text-xs">Weekly Growth</p>
                    <img src="{{ \App\Services\LandingAsset::refak('cf78d3ee69169630.svg') }}" alt="" loading="lazy" decoding="async" class="w-24 mx-auto my-1">
                    <div class="flex items-center justify-center gap-2 text-[10px] text-[#01003a] font-medium">
                        <span>12345</span>
                        <span class="text-[#fd6903] font-bold">2.4% ↑</span>
                    </div>
                </div>
            </div>

            {{-- Proportional Showcase Stage --}}
            <div class="relative w-full aspect-[1600/700] min-h-[300px] sm:min-h-[380px] max-w-[1600px] mx-auto" dir="ltr">
                {{-- Concentric Semi-Circle Orange Glow --}}
                <img src="{{ \App\Services\LandingAsset::refak('f2b106938bd932d4.svg') }}" alt="" loading="lazy" decoding="async" class="absolute left-1/2 -translate-x-1/2 bottom-0 w-[78%] max-w-[1280px] pointer-events-none">
                <img src="{{ \App\Services\LandingAsset::refak('c3e9049b4b53bafd.svg') }}" alt="" loading="lazy" decoding="async" class="absolute left-1/2 -translate-x-1/2 bottom-0 w-[73%] max-w-[1200px] pointer-events-none">

                {{-- Curved Arrows --}}
                <img src="{{ \App\Services\LandingAsset::refak('7d3a6ed5d902a57a.svg') }}" alt="" loading="lazy" decoding="async" class="hidden sm:block absolute rotate-180 w-[3.2%]" style="left: 16%; top: -4%;">
                <img src="{{ \App\Services\LandingAsset::refak('9a044f4995a7c347.svg') }}" alt="" loading="lazy" decoding="async" class="hidden sm:block absolute -scale-y-100 w-[3.2%]" style="right: 12%; top: 5%;">

                {{-- Left Card: Weekly Growth --}}
                <div class="hidden sm:flex absolute bg-white rounded-[21px] shadow-[0_12px_60px_-16px_rgba(0,0,0,0.16)] flex-col justify-between p-4 lg:p-5"
                     style="left: 5%; top: 6%; width: 18.5%; min-width: 185px; aspect-ratio: 284/202;">
                    <p class="font-bold text-[#01003a] text-xs lg:text-base text-left">Weekly Growth</p>
                    <img src="{{ \App\Services\LandingAsset::refak('cf78d3ee69169630.svg') }}" alt="" loading="lazy" decoding="async" class="w-[82%] mx-auto my-1">
                    <div class="flex items-center justify-center gap-4 text-[10px] lg:text-xs text-[#01003a] font-medium">
                        <span class="inline-flex items-center gap-1.5">
                            <img src="{{ \App\Services\LandingAsset::refak('7df896774c25985f.svg') }}" alt="" loading="lazy" decoding="async" class="w-3.5 h-3.5">
                            <span>12345</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <img src="{{ \App\Services\LandingAsset::refak('2f4466dc59c22930.svg') }}" alt="" loading="lazy" decoding="async" class="w-3.5 h-3.5">
                            <span>2.4%</span>
                            <img src="{{ \App\Services\LandingAsset::refak('8fcc19ff68e30bdd.svg') }}" alt="" loading="lazy" decoding="async" class="w-2 h-2 -rotate-90">
                        </span>
                    </div>
                </div>

                {{-- Right Card: عملاء وثقوا بنا --}}
                <div class="hidden sm:flex absolute bg-white rounded-[21px] shadow-[0_12px_60px_-16px_rgba(0,0,0,0.16)] flex-col justify-center p-4 lg:p-5"
                     style="right: 5%; top: 12%; width: 19%; min-width: 195px;">
                    <p class="font-bold text-[#01003a] text-xs lg:text-sm text-right mb-2.5" dir="rtl">عملاء وثقوا بنا</p>
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex -space-x-2.5">
                            @foreach(['cde940a83539c5f4.png', '4836afe6d5b93dc7.png', '26dd022555162883.png', '40db96f2f5235753.png', '2363c614ceb5b93b.png'] as $av)
                                <img src="{{ \App\Services\LandingAsset::refak($av) }}" alt="" loading="lazy" decoding="async" class="w-7 h-7 lg:w-9 lg:h-9 rounded-full object-cover ring-2 ring-white">
                            @endforeach
                        </div>
                        <div class="flex items-center gap-1">
                            <img src="{{ \App\Services\LandingAsset::refak('5cf7a4a13282603e.svg') }}" alt="" loading="lazy" decoding="async" class="w-5 h-5 lg:w-6 lg:h-6">
                            <span class="font-bold text-[#757575] text-sm lg:text-lg">300+</span>
                        </div>
                    </div>
                </div>

                {{-- Center Man Holding Phone + Phone Screen Overlay --}}
                <div class="absolute left-1/2 -translate-x-1/2 bottom-0 w-[76%] sm:w-[46%] max-w-[700px] aspect-square">
                    <img src="{{ \App\Services\LandingAsset::refak('eeb4540c50661832.png') }}" alt="رائد أعمال يعرض موقعه على منصة رفاق" loading="lazy" decoding="async" class="w-full h-full object-contain pointer-events-none">
                    <div class="absolute overflow-hidden rounded-[9px] -rotate-[0.7deg]" style="left: 25.1%; top: 30.3%; width: 13.1%; height: 27.4%;">
                        <img src="{{ \App\Services\LandingAsset::refak('b1fc336921fb280c.png') }}" alt="" loading="lazy" decoding="async" class="w-full h-auto object-cover">
                    </div>
                </div>

                {{-- Floating CTA Button: انشأ موقعك معنا --}}
                <a href="{{ route('register') }}"
                   class="absolute left-1/2 -translate-x-1/2 bottom-4 sm:bottom-14 bg-[#fd6903] hover:bg-[#e55d00] text-white font-medium text-sm sm:text-xl px-6 sm:px-9 py-2.5 sm:py-4 rounded-full shadow-[0_24px_26px_rgba(66,99,235,0.3)] transition transform hover:-translate-y-1 whitespace-nowrap">
                    انشأ موقعك معنا
                </a>
            </div>
        </div>
    </section>

    {{-- 6. Interactive Live Customizer (Figma 99:767) --}}
    <section class="bg-[#f6f9ff] py-16 lg:py-24 overflow-hidden">
        <div class="max-w-[1640px] mx-auto px-4 sm:px-8 lg:px-14 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Right Copy Block (RTL) --}}
            <div class="lg:col-span-5 text-right space-y-6">
                <h2 class="font-extrabold text-3xl sm:text-4xl xl:text-[50px] 2xl:text-[57px] tracking-[-0.03em]">
                    <span class="block text-[#01003a] leading-[1.54] sm:whitespace-nowrap">تحكم في موقعك..</span>
                    <span class="block text-[#fd6903] leading-[1.85] sm:whitespace-nowrap">بالطريقة التي تناسبك.</span>
                </h2>
                <p class="font-normal text-[#01003a] text-base sm:text-[21px] leading-[2.03]">
                    عدّل النصوص، اختر الألوان والخطوط، ورتّب أقسام موقعك بدون كتابة كود. شاهد تغييراتك قبل الحفظ.
                </p>
                <div class="pt-2">
                    <a href="{{ route('login') }}"
                       class="bg-[#fd6903] hover:bg-[#e55d00] text-white font-bold text-sm leading-[30px] px-7 py-4 rounded-full inline-flex items-center gap-3 shadow-md transition">
                        <span>دخول إلى المنصة</span>
                        <img src="{{ \App\Services\LandingAsset::refak('318e46221db98a10.svg') }}" alt="" loading="lazy" decoding="async" class="w-5 h-5">
                    </a>
                </div>
            </div>

            {{-- Left Interactive Browser + Phone Mockup --}}
            <div class="lg:col-span-7 relative pb-10 sm:pb-14">
                <div class="bg-white border-[1.5px] border-[#252f42] rounded-[21px] overflow-hidden shadow-[0_14px_75px_rgba(32,64,160,0.16)]">
                    {{-- Browser Top Bar --}}
                    <div class="bg-[#39176e] px-4 py-2.5 flex items-center justify-between border-b border-white/10" dir="ltr">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#f87f86]"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-[#edbf68]"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-white"></span>
                        </div>
                        <span class="bg-black/20 text-[#b5c2d8] font-inter text-xs sm:text-sm px-5 py-0.5 rounded-[6px]">refak.com</span>
                        <img src="{{ \App\Services\LandingAsset::refak('85b22a9add30662a.svg') }}" alt="" loading="lazy" decoding="async" class="w-4 h-4">
                    </div>

                    {{-- Customizer Sub-bar --}}
                    <div class="bg-[#efe4ff] px-5 py-3 flex items-center justify-between">
                        <span class="font-bold text-[#39176e] text-xs sm:text-sm">تخصيص الموقع</span>
                        <span class="border border-[#3a4e79] text-[#39176e] text-[11px] font-medium px-3.5 py-1 rounded-full">
                            عرض تفاعلي توضيحي
                        </span>
                    </div>

                    {{-- Customizer Body --}}
                    <div class="grid grid-cols-1 md:grid-cols-12 bg-white">
                        {{-- Right Controls Sidebar --}}
                        <div class="md:col-span-4 border-b md:border-b-0 md:border-l border-[#252f42]/20 p-4 sm:p-5 space-y-5 text-right">
                            <div>
                                <label for="customizerTitleInput" class="block font-semibold text-[#01003a] text-xs mb-2">عنوان الواجهة</label>
                                <input id="customizerTitleInput" type="text" value="العقارات والمشاريع"
                                       class="w-full bg-[#fd6903] text-white placeholder-white/80 font-semibold text-sm text-center rounded-[10px] py-3 px-3 outline-none focus:ring-2 focus:ring-[#39176e]">
                            </div>

                            <div>
                                <span class="block font-semibold text-[#01003a] text-xs mb-2">لون الهوية</span>
                                <div class="flex items-center gap-2.5" id="customizerSwatches">
                                    <button type="button" data-color="#0369a1" aria-label="أزرق داكن"
                                            class="swatch-btn w-12 h-12 rounded-[10px] border border-[#a8c5ff] flex items-center justify-center cursor-pointer transition">
                                        <span class="w-8 h-8 rounded-full bg-[#0369a1] flex items-center justify-center">
                                            <img src="{{ \App\Services\LandingAsset::refak('de87b02bd93f38f3.svg') }}" alt="" loading="lazy" decoding="async" class="swatch-check w-4 h-4">
                                        </span>
                                    </button>
                                    <button type="button" data-color="#2449ad" aria-label="أزرق ملكي"
                                            class="swatch-btn w-12 h-12 rounded-[10px] border border-transparent flex items-center justify-center cursor-pointer transition">
                                        <span class="w-8 h-8 rounded-full bg-[#2449ad] flex items-center justify-center">
                                            <img src="{{ \App\Services\LandingAsset::refak('de87b02bd93f38f3.svg') }}" alt="" loading="lazy" decoding="async" class="swatch-check hidden w-4 h-4">
                                        </span>
                                    </button>
                                    <button type="button" data-color="#77aecd" aria-label="أزرق سماوي"
                                            class="swatch-btn w-12 h-12 rounded-[10px] border border-transparent flex items-center justify-center cursor-pointer transition">
                                        <span class="w-8 h-8 rounded-full bg-[#77aecd] flex items-center justify-center">
                                            <img src="{{ \App\Services\LandingAsset::refak('de87b02bd93f38f3.svg') }}" alt="" loading="lazy" decoding="async" class="swatch-check hidden w-4 h-4">
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Left Desktop Site Preview --}}
                        <div class="md:col-span-8 p-4">
                            <div class="relative border border-[#252f42] rounded-[11px] overflow-hidden bg-[#faf6f0] aspect-[705/526]">
                                <img src="{{ \App\Services\LandingAsset::refak('b136b5db8861bd3a.png') }}" alt="معاينة واجهة الموقع" loading="lazy" decoding="async" class="w-full h-auto object-cover object-top">
                                {{-- Interactive Accent Ribbon (hidden until user edits title or switches swatch, keeping clean Figma rest state) --}}
                                <div id="livePreviewBanner" class="hidden absolute top-3 right-3 left-3 rounded-lg px-4 py-2 text-white text-xs sm:text-sm font-bold items-center justify-between shadow-md transition-colors duration-300" style="background-color: #0369a1;">
                                    <span id="livePreviewTitleText">العقارات والمشاريع</span>
                                    <span class="bg-white/20 px-2.5 py-0.5 rounded text-[11px]">معاينة حية</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Overlapping Bottom-Left Mobile Frame --}}
                <div class="hidden sm:block absolute left-2 lg:-left-8 bottom-0 w-[168px] h-[272px] bg-[#14243a] border-[5px] border-[#14243a] rounded-[21px] overflow-hidden shadow-[0_14px_32px_rgba(27,48,80,0.3)]">
                    <div id="liveMobileNotch" class="bg-[#b77070] h-3.5 flex items-center justify-center transition-colors duration-300">
                        <span class="w-7 h-1 rounded-full bg-[#14243a]"></span>
                    </div>
                    <div class="h-full overflow-hidden bg-[#faf7f1]">
                        <img src="{{ \App\Services\LandingAsset::refak('5c7d25e703734bcd.png') }}" alt="معاينة الجوال" loading="lazy" decoding="async" class="w-full h-auto object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Workflow 3 Steps (Figma 99:820) --}}
    @php
        $workflowSteps = [
            ['num' => '01', 'title' => 'اختر نشاطك وقالبك.', 'desc' => 'حدد القطاع واستعرض النموذج الحي قبل اختيار تصميم موقعك.'],
            ['num' => '02', 'title' => 'خصص موقعك وأضف بياناتك.', 'desc' => 'أضف شعارك ونصوصك ومنتجاتك، واضبط رقم واتساب النشاط.'],
            ['num' => '03', 'title' => 'انشر موقعك وابدأ استقبال عملائك.', 'desc' => 'شارك رابط موقعك ودع عملاءك يتصفحون خدماتك ويرسلون طلباتهم.'],
        ];
    @endphp
    <section id="workflow" class="bg-white border-y border-[#e0e7f1] py-12 sm:py-16 lg:py-24">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-8">
            <h2 class="text-center font-bold text-[#14243a] text-[26px] sm:text-5xl lg:text-[62px] leading-[1.65] sm:leading-[1.65] lg:leading-[1.65] mb-10 sm:mb-14 lg:mb-20">
                <span class="block">من رِفــــاق إلى موقعك.. في</span>
                <span class="block">خطوات بسيطة.</span>
            </h2>

            <div class="relative grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-10 lg:gap-12">
                {{-- Dashed Connector Line (Desktop) --}}
                <div class="hidden md:block absolute top-[40px] right-[16%] left-[16%] border-t-[1.5px] border-dashed border-[#a8b8ee] pointer-events-none"></div>

                @foreach($workflowSteps as $step)
                    <div class="reveal-card relative flex flex-col items-center text-center bg-[#f6f9ff] md:bg-transparent border border-[#e0e7f1] md:border-0 rounded-2xl p-6 md:p-0">
                        <div class="relative z-10 w-[68px] h-[68px] sm:w-[82px] sm:h-[82px] rounded-[20px] sm:rounded-[23px] bg-[#eef2ff] border-[1.5px] border-[#cad6fc] flex items-center justify-center mb-4 sm:mb-6">
                            <span class="font-bold text-[#3655db] text-[22px] sm:text-[26px] leading-[41px]">{{ $step['num'] }}</span>
                        </div>
                        <h3 class="font-black text-[#14243a] text-lg sm:text-[22px] leading-[1.7] sm:leading-[41px] mb-1.5">{{ $step['title'] }}</h3>
                        <p class="font-bold text-[#14243a] text-sm sm:text-[16.35px] leading-[1.9] sm:leading-[2.4] max-w-[390px]">
                            {{ $step['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. All Tools in One Place - 6 Alternating Animated Rows (Figma 99:849) --}}
    @include('landing.tools')

    {{-- 9. Bento 4-Card Feature Grid (Figma 99:964) --}}
    @include('landing.bento')

    {{-- 10. Who Are We (Figma 99:860) --}}
    @php
        $aboutTabs = [
            'vision' => [
                'label' => 'رؤيتنـــا',
                'text' => 'أن نكون الرفيق الرقمي الأول لأصحاب الأعمال، وأن نصنع مستقبلًا تصبح فيه التقنية وسيلة سهلة ومتاحة لكل مشروع يسعى للنمو والتميز.',
            ],
            'mission' => [
                'label' => 'مهمتنــا',
                'text' => 'تمكين أصحاب الأعمال من إطلاق مواقعهم الإلكترونية وإدارة منتجاتهم وخدماتهم والتواصل مع عملائهم، من خلال حلول رقمية متكاملة تجمع بين البساطة والابتكار والكفاءة.',
            ],
            'values' => [
                'label' => 'قيمنـــا',
                'text' => 'نؤمن بالبساطة في التجربة، والابتكار في الحلول، والشفافية في التعامل، والالتزام بالجودة، وبناء شراكات مستدامة تجعل نجاح عملائنا جزءًا من نجاحنا.',
            ],
        ];
    @endphp
    <section id="about" class="bg-[#f6f9ff] py-12 sm:py-16 lg:py-24 relative overflow-hidden">
        {{-- Right Edge Decorative Rotating Triangle Ring (matching Figma 99:867) --}}
        <div class="hidden xl:flex items-center justify-center absolute -right-[420px] top-1/2 -translate-y-1/2 w-[680px] h-[680px] pointer-events-none select-none">
            <img src="{{ \App\Services\LandingAsset::refak('2ff4585f73f71e45.png') }}" alt="" loading="lazy" decoding="async" class="w-[620px] h-[620px] opacity-15 animate-orbit-slow">
        </div>

        <div class="max-w-[1160px] mx-auto px-4 sm:px-8 relative z-10 text-right">
            <h2 class="font-extrabold text-[#39176e] text-3xl sm:text-5xl lg:text-[53px] leading-normal sm:leading-normal lg:leading-normal mb-4 sm:mb-5">من نحن ؟!</h2>
            <div class="font-normal text-[#01003a] text-[16px] sm:text-2xl lg:text-[31px] leading-[1.8] sm:leading-[1.65] lg:leading-[1.65] space-y-3 max-w-[960px] mb-8 sm:mb-12">
                <p>
                    رفاق منصة رقمية متكاملة، صُممت لتمكين رواد الأعمال وأصحاب المشاريع من بناء حضور رقمي احترافي بسهولة، من خلال حلول تقنية مبتكرة تساعدهم على إطلاق مواقعهم الإلكترونية وإدارة أعمالهم دون الحاجة إلى خبرة برمجية.
                </p>
                <p>
                    نؤمن بأن لكل مشروع فرصة للنمو، ونسعى لأن نكون رفيق نجاحك في كل خطوة من رحلتك الرقمية.
                </p>
            </div>

            {{-- 3 Interactive Tabs (99:1422 / 99:1431 / 99:1440 - ON_HOVER/CLICK 0.1s ease-out) --}}
            <div class="max-w-[960px] space-y-6 sm:space-y-8" id="aboutTabsGroup">
                <div class="grid grid-cols-3 gap-2.5 sm:gap-6">
                    @foreach($aboutTabs as $key => $tab)
                        <button type="button"
                                data-about-tab="{{ $key }}"
                                class="about-tab-btn py-3 sm:py-3.5 px-2 sm:px-6 rounded-[14px] sm:rounded-[19px] font-normal text-base sm:text-[40px] leading-normal text-white text-center transition duration-100 ease-out cursor-pointer bg-[#01003a] hover:bg-[#39176e]">
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>

                <div class="min-h-[84px] sm:min-h-[96px]">
                    @foreach($aboutTabs as $key => $tab)
                        <p data-about-panel="{{ $key }}"
                           class="about-tab-panel hidden font-normal text-[#01003a] text-[16px] sm:text-2xl lg:text-[31px] leading-[1.8] sm:leading-[1.65] lg:leading-[1.65] transition-opacity duration-150 ease-out">
                            {{ $tab['text'] }}
                        </p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 11. Ready CTA Banner (Figma 99:1333 + 99:1345 -> 99:2007) --}}
    <section class="bg-white py-10 sm:py-16 lg:py-28 px-4 sm:px-8 overflow-visible">
        <div class="max-w-[1200px] mx-auto relative">
            <div class="bg-[#01003a] rounded-[24px] sm:rounded-[28px] px-5 sm:px-14 py-9 sm:py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center relative overflow-visible">
                {{-- Right Copy & Buttons (RTL) --}}
                <div class="lg:col-span-7 text-center sm:text-right space-y-2 z-10">
                    <h2 class="font-semibold text-white text-[26px] sm:text-[40px] leading-[1.6] sm:leading-[2.1]">
                        جاهز تكون رفيق من رفاق؟
                    </h2>
                    <p class="font-medium text-white text-[15px] sm:text-[20px] leading-[1.7] sm:leading-[26px]">
                        انطلق بأعمالك نحو فرص جديدة للنمو والنجاح.
                    </p>
                    <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center sm:justify-start gap-3 sm:gap-6 pt-5 sm:pt-6">
                        <a href="/site/restaurant-demo" target="_blank"
                           class="w-full sm:w-auto bg-[#ff7201] hover:bg-[#e55d00] text-white font-normal text-[14px] leading-[22.4px] px-10 sm:px-12 h-[44px] inline-flex items-center justify-center rounded-full transition shadow-md">
                            اكتشف المتجر التجريبي
                        </a>
                        <a href="{{ route('register') }}"
                           class="w-full sm:w-auto bg-[#39176e] hover:bg-[#4e2294] border border-white text-white font-normal text-[14px] leading-[22.4px] px-10 sm:px-12 h-[44px] inline-flex items-center justify-center rounded-full transition">
                            تواصل مع فريقنا
                        </a>
                    </div>
                </div>

                {{-- Left Animated Graphic (99:1345 -> 99:2007, 5s ease-out) --}}
                <div class="lg:col-span-5 relative h-[240px] sm:h-[300px] flex items-center justify-center" dir="ltr">
                    <div class="relative lg:absolute lg:-left-6 w-[250px] sm:w-[440px] aspect-square flex items-center justify-center">
                        <img src="{{ \App\Services\LandingAsset::refak('6d3ecfb6d2cc166b.svg') }}" alt="" loading="lazy" decoding="async" class="absolute w-[75%] h-[75%] opacity-60 pointer-events-none">
                        <img src="{{ \App\Services\LandingAsset::refak('2d7f90340115c4cb.svg') }}" alt="" loading="lazy" decoding="async" class="absolute w-[84%] h-[84%] rotate-[165deg] pointer-events-none">
                        <img src="{{ \App\Services\LandingAsset::refak('2ff4585f73f71e45.png') }}" alt="" loading="lazy" decoding="async" class="absolute w-[95%] h-[95%] animate-orbit-cta pointer-events-none">
                        <img src="{{ \App\Services\LandingAsset::refak('2a39d46917aa7e60.png') }}" alt="رائد أعمال مع منصة رفاق" loading="lazy" decoding="async" class="relative z-10 w-[86%] h-auto rotate-[165deg] object-contain pointer-events-none">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 12. FAQ Section (Figma 99:1346) --}}
    @php
        $faqs = [
            [
                'q' => 'ما هي منصة رفاق وكيف تساعدني في تطوير أعمالي؟',
                'a' => 'رفاق هي منصة عربية متكاملة تتيح لك إطلاق موقع إلكتروني احترافي لنشاطك التجاري خلال دقائق، مع كتالوج منتجات وربط مباشر بطلبات واتساب بدون الحاجة لأي خبرة برمجية.',
            ],
            [
                'q' => 'هل أحتاج إلى خبرة برمجية لإنشاء موقعي؟',
                'a' => 'إطلاقاً. جميع الأدوات تعمل عبر محرر مرئي عربي بسيط؛ يمكنك تعديل النصوص والألوان والصور وإدارة المنتجات مباشرة من جوالك أو حاسوبك.',
            ],
            [
                'q' => 'ما هي منصة إنشاء المتاجر الإلكترونية في رفاق؟',
                'a' => 'توفر رفاق عشرة قوالب متخصصة لمختلف القطاعات (مطاعم، عيادات، عقارات، شركات، خدمات وغيرها) مع سلة طلبات ومحادثة واتساب فورية تتضمن تفاصيل الصنف وسعره.',
            ],
            [
                'q' => 'ما هي تكلفة إنشاء موقع إلكتروني عبر رفاق؟',
                'a' => 'يعتمد الاشتراك في رفاق على نظام دفع موحد لمرة واحدة بدون رسوم شهرية متكررة، ويمكنك التسجيل والتواصل مع فريقنا لمعرفة تفاصيل التفعيل والنطاق.',
            ],
            [
                'q' => 'هل يمكنني تجربة المنصة قبل الاشتراك؟',
                'a' => 'نعم، يمكنك استعراض القوالب الحية وتجربة المتجر التجريبي والتسجيل لاستكشاف لوحة التحكم والمحرر المرئي قبل إتمام التفعيل.',
            ],
        ];
    @endphp
    <section id="faq" class="bg-white py-16 lg:py-24 px-4 sm:px-8">
        <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            {{-- Right Intro Block (RTL) --}}
            <div class="lg:col-span-5 text-right space-y-5">
                <h2 class="font-extrabold text-[#01003a] text-4xl sm:text-[52px] leading-tight">
                    عندك سؤال؟
                </h2>
                <p class="text-[#39176e] text-base sm:text-xl leading-relaxed">
                    جمعنا لك أكثر الأسئلة شيوعاً لتتعرف على رفاق، وتبدأ رحلتك الرقمية بكل وضوح وثقة.
                </p>
                <div class="pt-2">
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center px-10 py-3.5 rounded-full border border-[#39176e]/40 text-[#39176e] hover:bg-[#39176e] hover:text-white font-semibold text-sm transition">
                        تواصل معنا
                    </a>
                </div>
            </div>

            {{-- Left Accordion Card --}}
            <div class="lg:col-span-7">
                <div class="bg-[#f6f9ff] rounded-[24px] p-6 sm:p-10 shadow-[0_12px_40px_rgba(1,0,58,0.05)] divide-y divide-[#e2e8f0]">
                    @foreach($faqs as $idx => $faq)
                        <div class="faq-item py-5 first:pt-1 last:pb-1" data-open="{{ $idx === 0 ? 'true' : 'false' }}">
                            <button type="button" class="faq-trigger w-full flex items-center justify-between gap-4 text-right cursor-pointer">
                                <span class="font-bold text-[#01003a] text-base sm:text-lg">{{ $faq['q'] }}</span>
                                <svg class="faq-chevron w-4 h-4 text-[#01003a] shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div class="faq-answer">
                                <div class="overflow-hidden">
                                    <p class="text-[#51627a] text-sm sm:text-base leading-relaxed pt-3">
                                        {{ $faq['a'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 13. Pricing Section (Figma 99:1313) --}}
    <section id="pricing" class="bg-white pb-20 lg:pb-28 px-4 sm:px-8">
        <div class="max-w-[1440px] mx-auto rounded-[28px] p-8 sm:p-14 lg:p-20 shadow-xl"
             style="background: linear-gradient(135deg, #39176e 0%, #2b0f57 60%, #220b47 100%);">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                {{-- Right Copy (RTL) --}}
                <div class="lg:col-span-6 text-right space-y-5">
                    <h2 class="font-extrabold text-3xl sm:text-5xl lg:text-[58px] leading-[1.35] sm:leading-[1.35] lg:leading-[1.35]">
                        <span class="block text-white">استثمار واحد..</span>
                        <span class="block text-[#fd6903]">وحضور رقمي</span>
                        <span class="block text-[#fd6903]">لمشروعك.</span>
                    </h2>
                    <p class="text-[#e4eef0] text-base sm:text-lg leading-relaxed max-w-[440px]">
                        اشتراك موحّد بدون رسوم شهرية متكرّرة. تواصل مع المنصة لمعرفة السعر وإتمام التفعيل.
                    </p>
                </div>

                {{-- Left Subscription Card --}}
                <div class="lg:col-span-6">
                    <div class="bg-white/[0.04] border border-white/15 rounded-[20px] p-6 sm:p-10 space-y-8">
                        <div class="text-right space-y-3">
                            <span class="inline-flex items-center gap-2 text-[#e4eef0]/90 text-xs sm:text-sm font-medium">
                                <svg class="w-4 h-4 text-[#fd6903]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.8 4.2L18 9l-4.2 1.8L12 15l-1.8-4.2L6 9l4.2-1.8L12 3z"/>
                                </svg>
                                <span>الاشتراك الدائم</span>
                            </span>
                            <h3 class="font-bold text-white text-2xl sm:text-4xl">دفع لمرة واحدة</h3>
                        </div>

                        <div class="border-t border-white/15 pt-6 space-y-6">
                            <p class="text-[#e4eef0]/85 text-sm sm:text-base leading-relaxed text-right">
                                للسعر وشروط الدعم وتكاليف تجديد النطاق برجاء التواصل مع خدمة عملاء المنصة قبل الدفع.
                            </p>
                            <a href="{{ route('register') }}"
                               class="w-full h-[54px] bg-[#fd6903] hover:bg-[#e55d00] text-white font-bold text-sm sm:text-base rounded-[12px] inline-flex items-center justify-center gap-3 transition shadow-lg">
                                <span>سجّل وتواصل للتفعيل</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 14. Footer (Figma 99:1388) --}}
    <footer class="bg-[#39176e] text-white">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-8 lg:px-14 py-12 lg:py-16">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 text-right">
                <div class="col-span-2 lg:col-span-1">
                    <a href="#home" class="inline-block font-extrabold text-2xl sm:text-3xl tracking-tight text-white mb-3 sm:mb-4">REFAK</a>
                    <p class="text-[#e4eef0]/85 text-sm leading-relaxed max-w-[260px]">
                        منصة عربية لإنشاء مواقع الأنشطة التجارية وإتاحة الطلب عبر واتساب.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold text-white text-base mb-5">استكشف المنصة</h4>
                    <ul class="space-y-3 text-sm text-[#e4eef0]/80">
                        <li><a href="#services" class="hover:text-white transition">المميزات</a></li>
                        <li><a href="#themes" class="hover:text-white transition">القوالب</a></li>
                        <li><a href="#pricing" class="hover:text-white transition">الأسعار</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white text-base mb-5">ابدأ مع فكرتي</h4>
                    <ul class="space-y-3 text-sm text-[#e4eef0]/80">
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">إنشاء موقع جديد</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">دخول التاجر</a></li>
                        <li><a href="#home" class="hover:text-white transition">الموقع الرسمي</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white text-base mb-5">المساعدة والتفعيل</h4>
                    <ul class="space-y-3 text-sm text-[#e4eef0]/80">
                        <li><a href="#faq" class="hover:text-white transition">الأسئلة الشائعة</a></li>
                        <li><a href="#pricing" class="hover:text-white transition">السعر وشروط التفعيل</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-white/15">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-8 lg:px-14 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm text-[#e4eef0]/80">
                <span>جميع الحقوق محفوظة &copy; {{ date('Y') }} منصة رفاق</span>
                <span>مواقع أعمال بدون برمجة</span>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile menu toggle
            const mobileBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    mobileBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                });
                mobileMenu.querySelectorAll('.mobile-nav-link').forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        mobileBtn.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // Template Category Filtering
            const filterBtns = document.querySelectorAll('.tpl-filter-btn');
            const marqueeMode = document.getElementById('marqueeMode');
            const filteredMode = document.getElementById('filteredMode');
            const filteredCards = document.querySelectorAll('.filtered-card');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const key = btn.dataset.filter;
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-[#01003a]');
                        b.classList.add('bg-[#39176e]');
                    });
                    btn.classList.remove('bg-[#39176e]');
                    btn.classList.add('bg-[#01003a]');

                    if (key === 'all') {
                        marqueeMode.classList.remove('hidden');
                        filteredMode.classList.add('hidden');
                    } else {
                        marqueeMode.classList.add('hidden');
                        filteredMode.classList.remove('hidden');
                        filteredCards.forEach(card => {
                            card.classList.toggle('hidden', card.dataset.cat !== key);
                        });
                    }
                });
            });

            // Interactive Live Customizer
            const titleInput = document.getElementById('customizerTitleInput');
            const titlePreview = document.getElementById('livePreviewTitleText');
            const bannerPreview = document.getElementById('livePreviewBanner');
            const mobileNotch = document.getElementById('liveMobileNotch');
            const swatchBtns = document.querySelectorAll('.swatch-btn');

            if (titleInput && titlePreview && bannerPreview) {
                titleInput.addEventListener('input', (e) => {
                    bannerPreview.classList.remove('hidden');
                    bannerPreview.classList.add('flex');
                    titlePreview.textContent = e.target.value.trim() || 'العقارات والمشاريع';
                });
            }

            swatchBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const color = btn.dataset.color;
                    swatchBtns.forEach(b => {
                        b.classList.remove('border-[#a8c5ff]');
                        b.classList.add('border-transparent');
                        const chk = b.querySelector('.swatch-check');
                        if (chk) chk.classList.add('hidden');
                    });
                    btn.classList.remove('border-transparent');
                    btn.classList.add('border-[#a8c5ff]');
                    const activeChk = btn.querySelector('.swatch-check');
                    if (activeChk) activeChk.classList.remove('hidden');

                    if (bannerPreview) {
                        bannerPreview.classList.remove('hidden');
                        bannerPreview.classList.add('flex');
                        bannerPreview.style.backgroundColor = color;
                    }
                    if (mobileNotch) mobileNotch.style.backgroundColor = color;
                });
            });

            // Who Are We Interactive Tabs (Vision / Mission / Values - matching Figma ON_HOVER/CLICK)
            const aboutGroup = document.getElementById('aboutTabsGroup');
            const aboutBtns = document.querySelectorAll('.about-tab-btn');
            const aboutPanels = document.querySelectorAll('.about-tab-panel');
            aboutBtns.forEach(btn => {
                const activate = () => {
                    const target = btn.dataset.aboutTab;
                    aboutBtns.forEach(b => {
                        b.classList.remove('bg-[#39176e]');
                        b.classList.add('bg-[#01003a]');
                    });
                    btn.classList.remove('bg-[#01003a]');
                    btn.classList.add('bg-[#39176e]');
                    aboutPanels.forEach(p => {
                        p.classList.toggle('hidden', p.dataset.aboutPanel !== target);
                    });
                };
                btn.addEventListener('click', activate);
                btn.addEventListener('mouseenter', activate);
            });
            if (aboutGroup) {
                aboutGroup.addEventListener('mouseleave', () => {
                    aboutBtns.forEach(b => {
                        b.classList.remove('bg-[#39176e]');
                        b.classList.add('bg-[#01003a]');
                    });
                    aboutPanels.forEach(p => p.classList.add('hidden'));
                });
            }

            // FAQ Accordion
            document.querySelectorAll('.faq-trigger').forEach(trigger => {
                trigger.addEventListener('click', () => {
                    const item = trigger.closest('.faq-item');
                    const isOpen = item.getAttribute('data-open') === 'true';
                    item.setAttribute('data-open', isOpen ? 'false' : 'true');
                });
            });

            // Scroll-triggered Smart Animate for Tool Rows & Bento Cards
            const animatedEls = document.querySelectorAll('.tool-row, .reveal-card');
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                animatedEls.forEach(el => io.observe(el));
            } else {
                animatedEls.forEach(el => el.classList.add('is-visible'));
            }
        });
    </script>
</body>
</html>
