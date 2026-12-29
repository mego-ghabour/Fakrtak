<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>منصة فكرتي | أطلق موقع نشاطك التجاري واستقبل طلبات الواتساب مباشرة</title>
    <meta name="description" content="منصة فكرتي (Fekrty WaaS) — أطلق موقع نشاطك التجاري في 5 دقائق مع 11 قالباً متخصصاً وربط مباشر بواتساب، باشتراك دائم لمرة واحدة فقط.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ground: #ffffff;
            --surface-alt: #f5f7fa;
            --navy: #103040;
            --navy-deep: #0b222e;
            --navy-card: #163d50;
            --ink: #0f2430;
            --ink-body: #1c313d;
            --ink-muted: #425661;
            --brand-blue: #1f6fa8;
            --brand-blue-dark: #185886;
            --brand-orange: #c25700;
            --brand-orange-dark: #a34800;
            --brand-orange-bright: #ff9d3b;
            --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
            --ease-expo: cubic-bezier(0.16, 1, 0.3, 1);
            --ease-soft: cubic-bezier(0.33, 1, 0.68, 1);
        }

        html {
            scroll-behavior: smooth;
            overflow-x: clip;
        }
        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--ground);
            color: var(--ink);
            font-size: 16px;
            line-height: 1.6;
            overflow-x: clip;
        }
        ::selection { background-color: var(--navy); color: #ffffff; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* 5-step cohesive typographic scale */
        .t-display { font-size: clamp(27px, 4.4vw, 46px); line-height: 1.24; letter-spacing: -0.02em; }
        .t-heading { font-size: clamp(22px, 2.2vw, 32px); line-height: 1.25; letter-spacing: -0.015em; }
        .t-subhead { font-size: clamp(18px, 1.5vw, 20px); line-height: 1.38; }
        .t-body    { font-size: 16px; line-height: 1.65; }
        .t-small   { font-size: 14px; line-height: 1.5; }

        .btn-orange {
            background-color: var(--brand-orange);
            color: #ffffff;
            transition: background-color 180ms ease, transform 140ms var(--ease-out);
        }
        .btn-orange:hover { background-color: var(--brand-orange-dark); transform: translateY(-1px); }
        .btn-orange:active { transform: scale(0.98); }

        .btn-blue {
            background-color: var(--brand-blue);
            color: #ffffff;
            transition: background-color 180ms ease, transform 140ms var(--ease-out);
        }
        .btn-blue:hover { background-color: var(--brand-blue-dark); transform: translateY(-1px); }
        .btn-blue:active { transform: scale(0.98); }

        .btn-navy {
            background-color: var(--navy);
            color: #ffffff;
            transition: background-color 180ms ease, transform 140ms var(--ease-out);
        }
        .btn-navy:hover { background-color: var(--navy-deep); transform: translateY(-1px); }
        .btn-navy:active { transform: scale(0.98); }

        .btn-surface {
            background-color: var(--surface-alt);
            color: var(--ink);
            transition: background-color 180ms ease, transform 140ms var(--ease-out);
        }
        .btn-surface:hover { background-color: #e6ecf2; transform: translateY(-1px); }

        /* Signature Move: Masked 2-Line Headline Reveal */
        .hero-line-clip {
            display: block;
            overflow: hidden;
            padding-bottom: 0.12em;
        }
        .hero-line-inner {
            display: inline-block;
            animation: maskedLineRise 850ms var(--ease-expo) both;
        }
        .hero-line-inner.delay-2 {
            animation-delay: 110ms;
        }
        @keyframes maskedLineRise {
            from { opacity: 0; transform: translateY(105%); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-fade-in {
            animation: fadeSlideUp 700ms var(--ease-out) 200ms both;
        }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .drift-photo {
            animation: slowPhotoDrift 18s var(--ease-soft) infinite alternate;
        }
        @keyframes slowPhotoDrift {
            from { transform: scale(1); }
            to { transform: scale(1.045); }
        }

        /* Non-blocking scroll lift (always visible at opacity 1, smooth upward settle) */
        .reveal-item {
            transition: transform 550ms var(--ease-out), background-color 200ms ease;
        }
        .reveal-item.will-settle {
            transform: translateY(14px);
        }
        .reveal-item.is-visible {
            transform: translateY(0);
        }

        .card-lift {
            transition: transform 220ms var(--ease-out), background-color 220ms ease;
        }
        .card-lift:hover {
            transform: translateY(-3px);
        }

        .photo-zoom img {
            transition: transform 500ms var(--ease-soft);
        }
        .photo-zoom:hover img {
            transform: scale(1.04);
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-line-inner, .hero-fade-in, .drift-photo, .reveal-item, .card-lift, .photo-zoom img {
                animation: none !important;
                transition: none !important;
                transform: none !important;
                opacity: 1 !important;
            }
        }
    </style>
</head>
<body class="antialiased">

    <!-- 1. Clean Top Navigation Bar -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-[#edf2f7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-14 sm:h-20 flex items-center justify-between gap-2 sm:gap-4">
            <a href="/" class="flex items-center gap-2 sm:gap-2.5 shrink-0" aria-label="منصة فكرتي الرئيسية">
                <i class="fa-solid fa-layer-group text-xl sm:text-2xl text-[#1f6fa8]"></i>
                <span class="flex flex-col">
                    <span class="text-[17px] sm:text-[20px] font-black text-[#103040] leading-none">فكرتي</span>
                    <span class="hidden sm:block text-[13px] font-bold text-[#b85000] leading-none mt-1">إطلاق المواقع السريعة</span>
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-7 t-body font-bold text-[#0f2430]">
                <a href="#capabilities" class="hover:text-[#1f6fa8] transition">المميزات</a>
                <a href="#workflow" class="hover:text-[#1f6fa8] transition">كيف يعمل؟</a>
                <a href="#themes" class="hover:text-[#1f6fa8] transition">القوالب الحية الـ 11</a>
                <a href="#pricing" class="hover:text-[#1f6fa8] transition">الاشتراك الدائم</a>
                <a href="#faq" class="hover:text-[#1f6fa8] transition">الأسئلة الشائعة</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ auth()->user()->isSuperAdmin() ? route('sites.index') : route('tenant.dashboard') }}" class="btn-blue inline-flex items-center gap-1.5 sm:gap-2 font-bold text-xs sm:text-[14px] px-3.5 py-2 sm:px-5 sm:py-2.5 rounded-lg">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>لوحة التحكم</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center text-xs sm:text-[14px] font-bold text-[#103040] hover:text-[#1f6fa8] border border-[#dce4ec] sm:border-0 px-3 py-1.5 sm:px-3 sm:py-2 rounded-lg transition">
                        دخول التاجر
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex btn-orange items-center gap-2 font-extrabold t-small px-5 py-2.5 rounded-lg whitespace-nowrap">
                        <span>أطلق موقعك الآن</span>
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                    </a>
                @endauth
                <button type="button" id="mobileMenuBtn" onclick="toggleMobileMenu()" aria-label="فتح القائمة" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#f5f7fa] text-[#103040] hover:bg-[#e6ecf2] border border-[#e2e8f0] transition">
                    <i class="fa-solid fa-bars text-sm" id="mobileMenuIcon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Collapsible Navigation Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden border-t border-[#edf2f7] bg-white px-4 py-4 space-y-3 shadow-lg">
            <nav class="grid grid-cols-2 gap-2 text-[13px] font-bold text-[#103040]">
                <a href="#capabilities" onclick="toggleMobileMenu(false)" class="px-3 py-2.5 rounded-xl bg-[#f5f7fa] hover:bg-[#e6ecf2] flex items-center justify-between">
                    <span>المميزات</span>
                    <i class="fa-solid fa-chevron-left text-[10px] text-[#425661]"></i>
                </a>
                <a href="#workflow" onclick="toggleMobileMenu(false)" class="px-3 py-2.5 rounded-xl bg-[#f5f7fa] hover:bg-[#e6ecf2] flex items-center justify-between">
                    <span>كيف يعمل؟</span>
                    <i class="fa-solid fa-chevron-left text-[10px] text-[#425661]"></i>
                </a>
                <a href="#themes" onclick="toggleMobileMenu(false)" class="px-3 py-2.5 rounded-xl bg-[#f5f7fa] hover:bg-[#e6ecf2] flex items-center justify-between">
                    <span>القوالب الـ 11</span>
                    <i class="fa-solid fa-chevron-left text-[10px] text-[#425661]"></i>
                </a>
                <a href="#pricing" onclick="toggleMobileMenu(false)" class="px-3 py-2.5 rounded-xl bg-[#f5f7fa] hover:bg-[#e6ecf2] flex items-center justify-between">
                    <span>الاشتراك الدائم</span>
                    <i class="fa-solid fa-chevron-left text-[10px] text-[#425661]"></i>
                </a>
                <a href="#faq" onclick="toggleMobileMenu(false)" class="px-3 py-2.5 rounded-xl bg-[#f5f7fa] hover:bg-[#e6ecf2] col-span-2 flex items-center justify-between">
                    <span>الأسئلة الشائعة</span>
                    <i class="fa-solid fa-chevron-left text-[10px] text-[#425661]"></i>
                </a>
            </nav>
            @guest
                <div class="pt-1">
                    <a href="{{ route('register') }}" class="btn-orange block w-full text-center font-extrabold text-sm py-3 rounded-xl">أطلق موقعك الآن في 5 دقائق</a>
                </div>
            @endguest
        </div>
    </header>

    <!-- 2. Hero Section (Two-column RTL Split matching fkretk.com) -->
    <section class="bg-white pt-6 pb-10 sm:py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 items-center">
                <!-- Right Column: 2-Line Headline + Full-Ink Copy + Refined Dual CTAs -->
                <div class="lg:col-span-6 space-y-4 sm:space-y-6 text-right">
                    <h1 class="t-display font-black text-[#103040]">
                        <span class="hero-line-clip"><span class="hero-line-inner">أطلق موقع نشاطك</span></span>
                        <span class="hero-line-clip"><span class="hero-line-inner delay-2">بطلبات واتساب مباشرة</span></span>
                    </h1>

                    <p class="hero-fade-in text-[14.5px] sm:text-[16px] leading-[1.7] text-[#1c313d] max-w-xl">
                        منصة فكرتي تمنح منشأتك موقعاً متكاملاً خلال 5 دقائق عبر 11 قالباً متخصصاً وربط مباشر بواتساب، باشتراك دائم لمرة واحدة فقط بدون باقات أو رسوم شهرية.
                    </p>

                    <div class="hero-fade-in grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 pt-1">
                        <a href="{{ route('register') }}" class="btn-orange inline-flex items-center justify-center gap-2 font-extrabold text-[13.5px] sm:text-[16px] px-3.5 sm:px-7 py-3 sm:py-3.5 rounded-xl whitespace-nowrap">
                            <i class="fa-solid fa-rocket text-xs sm:text-sm"></i>
                            <span>أطلق موقعك الآن</span>
                        </a>
                        <a href="#themes" class="btn-surface border border-[#dce4ec] inline-flex items-center justify-center gap-2 font-bold text-[13.5px] sm:text-[16px] px-3.5 sm:px-7 py-3 sm:py-3.5 rounded-xl whitespace-nowrap">
                            <i class="fa-solid fa-layer-group text-xs sm:text-sm text-[#1f6fa8]"></i>
                            <span>القوالب الحية الـ 11</span>
                        </a>
                    </div>

                    <div class="hero-fade-in grid grid-cols-3 gap-2 sm:gap-4 pt-1 sm:pt-2">
                        <div class="bg-[#f5f7fa] border border-[#e8edf2] rounded-xl p-2.5 sm:p-4 text-center sm:text-right flex flex-col justify-center">
                            <span class="block text-[15px] sm:text-[20px] font-black text-[#103040] tabular-nums whitespace-nowrap">10</span>
                            <span class="block text-[11.5px] sm:text-[14px] font-semibold text-[#1c313d] mt-0.5">قطاعات حية</span>
                        </div>
                        <div class="bg-[#f5f7fa] border border-[#e8edf2] rounded-xl p-2.5 sm:p-4 text-center sm:text-right flex flex-col justify-center">
                            <span class="block text-[15px] sm:text-[20px] font-black text-[#1f6fa8] tabular-nums whitespace-nowrap">5 دقائق</span>
                            <span class="block text-[11.5px] sm:text-[14px] font-semibold text-[#1c313d] mt-0.5">زمن الإطلاق</span>
                        </div>
                        <div class="bg-[#f5f7fa] border border-[#e8edf2] rounded-xl p-2.5 sm:p-4 text-center sm:text-right flex flex-col justify-center">
                            <span class="block text-[15px] sm:text-[20px] font-black text-[#b85000] whitespace-nowrap">مرة واحدة</span>
                            <span class="block text-[11.5px] sm:text-[14px] font-semibold text-[#1c313d] mt-0.5">اشتراك دائم</span>
                        </div>
                    </div>
                </div>

                <!-- Left Column: Framed Business Photo + Live Product Interface Fragment -->
                <div class="lg:col-span-6 space-y-3 sm:space-y-4">
                    <div class="relative rounded-2xl overflow-hidden bg-[#103040] aspect-[16/10] photo-zoom">
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1200&q=85"
                             alt="فريق عمل يطلق موقعاً تجارياً عبر منصة فكرتي"
                             class="w-full h-full object-cover drift-photo">
                    </div>

                    <!-- Real Product UI Fragment (data-ui preserves interface styling) -->
                    <div data-ui class="bg-[#f5f7fa] rounded-2xl p-2.5 sm:p-4 grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 border border-[#e2e8f0]">
                        <div class="bg-white rounded-xl p-3 sm:p-3.5 flex items-center justify-between gap-3 border border-[#e8edf2]">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <i class="fa-brands fa-whatsapp text-xl text-[#103040] shrink-0"></i>
                                <div class="min-w-0">
                                    <span class="block text-[13px] sm:text-[14px] font-bold text-[#103040]">طلب واتساب مباشر</span>
                                    <span class="block text-xs sm:text-[13.5px] text-[#425661] truncate">صينية مشويات · 179 ر.س</span>
                                </div>
                            </div>
                            <span class="text-xs sm:text-[13px] font-bold text-[#1f6fa8] bg-[#eef6fc] px-2.5 py-1 rounded-md shrink-0">جاهز</span>
                        </div>
                        <div class="bg-white rounded-xl p-3 sm:p-3.5 flex items-center justify-between gap-3 border border-[#e8edf2]">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <i class="fa-solid fa-globe text-xl text-[#b85000] shrink-0"></i>
                                <div class="min-w-0">
                                    <span class="block text-[13px] sm:text-[14px] font-bold text-[#103040]">رابط متجرك المباشر</span>
                                    <span class="block text-xs sm:text-[13.5px] text-[#425661] truncate dir-ltr">{{ config('app.tenant_url_mode', 'path') === 'subdomain' ? 'store.' . config('app.main_domain', 'fakrtak.com') : config('app.main_domain', 'fakrtak.com') . '/site/store' }}</span>
                                </div>
                            </div>
                            <span class="text-xs sm:text-[13px] font-bold text-[#103040] bg-[#f5f7fa] px-2.5 py-1 rounded-md shrink-0">نشط</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Business Sectors Quick Launch Strip -->
    <section class="bg-[#f5f7fa] py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-6 sm:space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 sm:gap-4">
                <div class="space-y-2">
                    <h2 class="t-heading font-black text-[#103040]">قطاعات تجارية جاهزة للعمل</h2>
                    <p class="text-[15px] sm:text-[16px] text-[#1c313d]">اختر قطاع نشاطك التجاري ليبدأ موقعك بمنتجات وأقسام وتصميم جاهز فوراً.</p>
                </div>
                <a href="{{ route('register') }}" class="t-small font-bold text-[#1f6fa8] hover:text-[#103040] inline-flex items-center gap-1.5 shrink-0">
                    <span>عرض جميع الأنشطة في التسجيل</span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>

            @php
                $heroActivities = [
                    ['key' => 'restaurant', 'name' => 'مطاعم وكافيهات', 'tag' => 'منيو · سلة واتساب', 'icon' => 'fa-utensils', 'color' => '#b85000'],
                    ['key' => 'realestate', 'name' => 'عقارات ومشاريع', 'tag' => 'وحدات · معاينة', 'icon' => 'fa-city', 'color' => '#1f6fa8'],
                    ['key' => 'law', 'name' => 'محاماة واستشارات', 'tag' => 'استشارة · حجز', 'icon' => 'fa-scale-balanced', 'color' => '#103040'],
                    ['key' => 'beauty', 'name' => 'صالونات وتجميل', 'tag' => 'جلسات · مواعيد', 'icon' => 'fa-wand-magic-sparkles', 'color' => '#9f2847'],
                    ['key' => 'medical', 'name' => 'عيادات طبية', 'tag' => 'تخصصات · كشف', 'icon' => 'fa-stethoscope', 'color' => '#0f766e'],
                    ['key' => 'fitness', 'name' => 'أندية رياضية', 'tag' => 'عضويات · تدريب', 'icon' => 'fa-dumbbell', 'color' => '#15803d'],
                    ['key' => 'corporate', 'name' => 'شركات ومقاولات', 'tag' => 'مشاريع · عروض', 'icon' => 'fa-briefcase', 'color' => '#1f6fa8'],
                    ['key' => 'tech', 'name' => 'تقنية وبرمجيات', 'tag' => 'أنظمة · باقات', 'icon' => 'fa-code', 'color' => '#103040'],
                    ['key' => 'portfolio', 'name' => 'مصورين ومستقلين', 'tag' => 'أعمال · تعاقد', 'icon' => 'fa-palette', 'color' => '#b85000'],
                    ['key' => 'services', 'name' => 'خدمات وصيانة', 'tag' => 'طوارئ · تسعير', 'icon' => 'fa-screwdriver-wrench', 'color' => '#0e7490'],
                ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5 sm:gap-3">
                @foreach($heroActivities as $act)
                    <a href="{{ route('register', ['theme' => $act['key']]) }}" class="reveal-item card-lift bg-white border border-[#e6ecf2] rounded-xl p-3 sm:p-4 flex items-center gap-2.5 sm:gap-3 group">
                        <i class="fa-solid {{ $act['icon'] }} text-lg shrink-0" style="color: {{ $act['color'] }}"></i>
                        <span class="min-w-0">
                            <span class="block text-[12.5px] sm:text-[14px] leading-snug font-bold text-[#103040] group-hover:text-[#1f6fa8] transition">{{ $act['name'] }}</span>
                            <span class="block text-[11px] sm:text-[12.5px] text-[#425661] mt-0.5">{{ $act['tag'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Dark Navy Capabilities Matrix (#103040 — Composed Split + Structured Rows) -->
    <section id="capabilities" class="bg-[#103040] text-white py-12 sm:py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <!-- Right Intro Column -->
                <div class="lg:col-span-4 space-y-5 sm:space-y-6 text-right">
                    <h2 class="t-heading font-black text-white">أدوات تشغيل موقعك ومبيعاتك</h2>
                    <p class="text-[15px] sm:text-[16px] text-[#e2e8f0]">
                        منصة موحّدة تجمع السرعة، التصميم الاحترافي، واستقبال الطلبات في مكان واحد بدون تشتيت أو أدوات متفرقة.
                    </p>
                    <div class="bg-[#163d50] rounded-xl p-5 sm:p-6 space-y-4">
                        <span class="block t-subhead font-black text-[#ff9d3b]">جاهز خلال دقائق</span>
                        <p class="t-small text-[#e2e8f0]">سجّل منشأتك وفعّل جميع هذه الأدوات مباشرة من لوحة تحكم عربية واحدة.</p>
                        <a href="{{ route('register') }}" class="btn-orange w-full inline-flex items-center justify-center gap-2 font-extrabold t-small px-6 py-3 rounded-lg">
                            <span>ابدأ ببناء موقعك الآن</span>
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                    </div>
                </div>

                <!-- Left Capabilities List (Clean Editorial Rows without icon-card grid) -->
                @php
                    $capabilities = [
                        ['area' => 'المبيعات', 'title' => 'طلبات واتساب مباشرة', 'desc' => 'زر طلب لكل منتج أو خدمة يفتح محادثة واتساب جاهزة باسم الصنف وسعره.'],
                        ['area' => 'التصميم', 'title' => 'محرر مرئي مباشر', 'desc' => 'عدّل النصوص والألوان والأقسام وشاهد التغيير على موقعك مباشرة بدون مبرمج.'],
                        ['area' => 'القطاعات', 'title' => '11 قالباً متخصصاً', 'desc' => 'بدّل بين قوالب المطاعم، العيادات، العقارات، الشركات، وثيم ساجد بضغطة زر واحدة.'],
                        ['area' => 'النطاقات', 'title' => 'نطاق مخصص وشهادة SSL', 'desc' => 'رابط فوري على المنصة أو ربط دومينك الخاص بأمان كامل وتفعيل تلقائي.'],
                        ['area' => 'الإعلانات', 'title' => 'ربط بيكسلات التتبع', 'desc' => 'ربط مباشر مع Meta و TikTok و Snapchat و Google Analytics لقياس الحملات.'],
                        ['area' => 'العملاء', 'title' => 'سجل طلبات وحجوزات', 'desc' => 'استقبل استفسارات النماذج وحجوزات المواعيد مع إمكانية التصدير إلى Excel.'],
                        ['area' => 'الترويج', 'title' => 'رمز QR وشريط عروض', 'desc' => 'باركود جاهز للطباعة على الطاولات والفواتير مع شريط إعلانات علوي متحكم به.'],
                        ['area' => 'المحتوى', 'title' => 'صفحات تعريفية غير محدودة', 'desc' => 'أنشئ صفحات مخصصة مثل سياسة الخصوصية أو من نحن أو تفاصيل البرامج بسهولة.'],
                    ];
                @endphp

                <div class="lg:col-span-8 bg-white text-[#0f2430] rounded-2xl overflow-hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 divide-y divide-[#edf2f7]">
                    @foreach($capabilities as $idx => $cap)
                        <div class="reveal-item px-4 py-3.5 sm:px-6 sm:py-5 grid grid-cols-1 md:grid-cols-12 gap-1 sm:gap-2 md:gap-6 items-baseline text-right bg-white">
                            <span class="md:col-span-2 text-[11.5px] sm:text-[13px] font-extrabold text-[#b85000]">{{ $cap['area'] }}</span>
                            <h3 class="md:col-span-4 text-[16px] sm:text-[18px] font-extrabold text-[#103040]">{{ $cap['title'] }}</h3>
                            <p class="md:col-span-6 text-[13.5px] sm:text-[15.5px] leading-relaxed text-[#425661]">{{ $cap['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Alternating Zig-Zag Workflow & Value Rows (matching fkretk.com) -->
    <section id="workflow" class="bg-white py-12 sm:py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-12 sm:space-y-16 lg:space-y-20">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-2 text-right">
                    <h2 class="t-heading font-black text-[#103040]">من القطاع إلى استقبال الطلبات</h2>
                    <p class="text-[15px] sm:text-[16px] text-[#1c313d]">تجربة عمل واضحة تنقل نشاطك من الفكرة إلى موقع منشور في خطوات مترابطة.</p>
                </div>
            </div>

            <!-- Zig-Zag Row 1 -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-4 sm:space-y-5 text-right">
                    <h3 class="t-heading font-black text-[#103040]">كتالوج منتجات بطلب واتساب فوري</h3>
                    <p class="text-[15px] sm:text-[16px] text-[#1c313d]">
                        اعرض أصنافك وخدماتك بالصور والأسعار والعروض المخفضة مع تصنيفات سريعة، ليرسل الزائر طلبه مباشرة إلى رقم الواتساب الخاص بمنشأتك.
                    </p>
                    <ul class="space-y-2.5 sm:space-y-3 text-[15px] sm:text-[16px] font-semibold text-[#0f2430]">
                        <li class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>سلة طلبات مجمعة للمطاعم والمتاجر في رسالة واحدة</span></li>
                        <li class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>إخفاء أو إظهار أي منتج أو قسم بضغطة زر واحدة</span></li>
                        <li class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>تتبع تلقائي لعدد الزيارات ونقرات الطلب عبر لوحة التحكم</span></li>
                    </ul>
                    <div class="pt-1 sm:pt-2">
                        <a href="{{ route('register') }}" class="btn-blue w-full sm:w-auto inline-flex items-center justify-center gap-2 font-bold t-small px-6 py-3 rounded-lg">
                            <span>أنشئ كتالوجك الآن</span>
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 grid grid-cols-2 gap-2.5 sm:gap-3">
                    <div class="rounded-xl overflow-hidden aspect-[4/3] h-full photo-zoom">
                        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=85" alt="عرض قائمة المنتجات والمطاعم" class="w-full h-full object-cover">
                    </div>
                    <div class="bg-[#c25700] text-white rounded-xl p-4 sm:p-6 min-h-[126px] flex flex-col justify-between">
                        <i class="fa-brands fa-whatsapp text-xl sm:text-2xl"></i>
                        <div>
                            <span class="block text-base sm:text-[20px] font-black">تحويل فوري</span>
                            <span class="block text-xs sm:text-[14px] mt-1 leading-snug">رسالة طلب منسقة بالصنف والسعر</span>
                        </div>
                    </div>
                    <div class="bg-[#1f6fa8] text-white rounded-xl p-4 sm:p-6 min-h-[126px] flex flex-col justify-between">
                        <i class="fa-solid fa-boxes-stacked text-xl sm:text-2xl"></i>
                        <div>
                            <span class="block text-base sm:text-[20px] font-black">أصناف غير محدودة</span>
                            <span class="block text-xs sm:text-[14px] mt-1 leading-snug">تصنيفات مرنة وشارات عروض مميزة</span>
                        </div>
                    </div>
                    <div class="rounded-xl overflow-hidden aspect-[4/3] h-full photo-zoom">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=800&q=85" alt="استقبال الطلبات من الجوال" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Zig-Zag Row 2 (Reversed) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-6 order-2 lg:order-1 grid grid-cols-2 gap-2.5 sm:gap-3">
                    <div class="bg-[#103040] text-white rounded-xl p-4 sm:p-6 min-h-[126px] flex flex-col justify-between">
                        <i class="fa-solid fa-sliders text-xl sm:text-2xl text-[#ff9d3b]"></i>
                        <div>
                            <span class="block text-base sm:text-[20px] font-black">تحكم كامل بالأقسام</span>
                            <span class="block text-xs sm:text-[14px] text-[#e2e8f0] mt-1 leading-snug">إعادة ترتيب وإظهار أو إخفاء أي قسم</span>
                        </div>
                    </div>
                    <div class="rounded-xl overflow-hidden aspect-[4/3] h-full photo-zoom">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=85" alt="لوحة تحكم وإدارة المتجر" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-xl overflow-hidden aspect-[4/3] h-full photo-zoom">
                        <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=800&q=85" alt="تخصيص الهوية البصرية للمشروع" class="w-full h-full object-cover">
                    </div>
                    <div class="bg-[#f5f7fa] text-[#103040] rounded-xl p-4 sm:p-6 min-h-[126px] flex flex-col justify-between">
                        <i class="fa-solid fa-palette text-xl sm:text-2xl text-[#1f6fa8]"></i>
                        <div>
                            <span class="block text-base sm:text-[20px] font-black">هوية علامتك</span>
                            <span class="block text-xs sm:text-[14px] text-[#1c313d] mt-1 leading-snug">الشعار والألوان والخطوط بمرونة تامة</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 order-1 lg:order-2 space-y-4 sm:space-y-5 text-right">
                    <h3 class="t-heading font-black text-[#103040]">لوحة تحكم ومحرر مرئي بدون كود</h3>
                    <p class="text-[15px] sm:text-[16px] text-[#1c313d]">
                        أدر كل تفاصيل موقعك من جوالك أو حاسوبك؛ غيّر النصوص الترحيبية، حدّث أوقات الدوام، وارفع شعارك وصور معرض الأعمال في لحظات.
                    </p>
                    <ul class="space-y-2.5 sm:space-y-3 text-[15px] sm:text-[16px] font-semibold text-[#0f2430]">
                        <li class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>تخصيص الهيدر والفوتر وروابط التواصل الاجتماعي</span></li>
                        <li class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>معاينة حية للتغييرات قبل الحفظ النهائي</span></li>
                        <li class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>خريطة الموقع ونماذج حجز المواعيد والطلبات</span></li>
                    </ul>
                    <div class="pt-1 sm:pt-2">
                        <a href="{{ route('register') }}" class="btn-orange w-full sm:w-auto inline-flex items-center justify-center gap-2 font-bold t-small px-6 py-3 rounded-lg">
                            <span>جرّب المحرر بنفسك</span>
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Dark Navy Interactive Themes Showcase (#103040 - The Live Thing!) -->
    <section id="themes" class="bg-[#103040] text-white py-12 sm:py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-6 sm:space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-2 text-right">
                    <h2 class="t-heading font-black text-white">القوالب الحية للمنصة</h2>
                    <p class="text-[15px] sm:text-[16px] text-[#e2e8f0]">اختر أي قطاع أو قالب لمعاينة مواصفاته وفتح النموذج الحي أو إطلاق موقعك به مباشرة.</p>
                </div>
            </div>

            @php
                $themeList = [
                    ['key' => 'restaurant', 'name' => 'مطاعم وكافيهات', 'icon' => 'fa-utensils'],
                    ['key' => 'baantepa', 'name' => 'مطاعم بان تيبا الفاخر', 'icon' => 'fa-utensils'],
                    ['key' => 'medical', 'name' => 'عيادات طبية', 'icon' => 'fa-stethoscope'],
                    ['key' => 'dental', 'name' => 'عيادات الأسنان SMILES', 'icon' => 'fa-tooth'],
                    ['key' => 'basma', 'name' => 'بسمة لطب الأسنان', 'icon' => 'fa-face-smile-beam'],
                    ['key' => 'law', 'name' => 'مكاتب محاماة', 'icon' => 'fa-scale-balanced'],
                    ['key' => 'services', 'name' => 'صيانة وخدمات', 'icon' => 'fa-wrench'],
                    ['key' => 'madar', 'name' => 'مدار للصيانة المنزلية', 'icon' => 'fa-house-circle-check'],
                    ['key' => 'ayar', 'name' => 'عيار لصيانة السيارات', 'icon' => 'fa-car'],
                    ['key' => 'ters', 'name' => 'تِرس لقطع الغيار 3D', 'icon' => 'fa-gears'],
                    ['key' => 'qafila', 'name' => 'شحن ولوجستيات 3D', 'icon' => 'fa-truck-fast'],
                    ['key' => 'realestate', 'name' => 'عقارات ومشاريع', 'icon' => 'fa-city'],
                    ['key' => 'fitness', 'name' => 'أندية رياضية', 'icon' => 'fa-dumbbell'],
                    ['key' => 'beauty', 'name' => 'صالونات وتجميل', 'icon' => 'fa-spa'],
                    ['key' => 'corporate', 'name' => 'شركات ومؤسسات', 'icon' => 'fa-briefcase'],
                    ['key' => 'tech', 'name' => 'تقنية وبرمجيات', 'icon' => 'fa-code'],
                    ['key' => 'portfolio', 'name' => 'مستقلين ومصممين', 'icon' => 'fa-palette'],
                    ['key' => 'sajed', 'name' => 'ساجد بريميوم', 'icon' => 'fa-award'],
                ];
            @endphp

            <!-- Interactive Theme Selector Tabs (Single swipeable row on mobile) -->
            <div class="flex overflow-x-auto no-scrollbar pb-1 sm:pb-0 sm:flex-wrap items-center justify-start gap-2 snap-x" id="themePillsContainer">
                @foreach($themeList as $idx => $t)
                    <button type="button"
                            onclick="selectThemeTab('{{ $t['key'] }}')"
                            id="pill-{{ $t['key'] }}"
                            class="theme-pill shrink-0 snap-start whitespace-nowrap px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-lg t-small font-bold transition flex items-center gap-2 cursor-pointer {{ $idx === 0 ? 'bg-[#c25700] text-white' : 'bg-[#1a3f52] text-[#e2e8f0] hover:bg-[#235068]' }}">
                        <i class="fa-solid {{ $t['icon'] }}"></i>
                        <span>{{ $t['name'] }}</span>
                    </button>
                @endforeach
            </div>

            <!-- Interactive Preview Panel (no eyebrow above heading) -->
            <div class="bg-white text-[#0f2430] rounded-xl p-4 sm:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 items-center">
                    <div class="lg:col-span-6 order-2 lg:order-1 space-y-4 sm:space-y-5 text-right">
                        <h3 id="themeTitle" class="t-heading font-black text-[#103040]">
                            ثيم المطاعم والكافيهات الذكي
                        </h3>

                        <p id="themeDesc" class="text-[15px] sm:text-[16px] text-[#1c313d]">
                            قائمة طعام رقمية تفاعلية تعرض الوجبات والمشروبات مع صورها وأسعارها، مع زر طلب فوري يحول العميل لمحادثة واتساب مجهزة بتفاصيل الصنف.
                        </p>

                        <div class="p-3.5 sm:p-4 rounded-xl bg-[#f5f7fa] t-small text-[#0f2430]">
                            <span class="text-[#1c313d] font-bold">القطاع والأنشطة:</span>
                            <span id="themeSuitable" class="font-bold mr-1">المطاعم والمشويات، الكافيهات، الحلويات والتموين</span>
                        </div>

                        <div class="space-y-2 sm:space-y-2.5 t-small font-semibold text-[#0f2430]" id="themeFeatures">
                            <div class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>كتالوج وجبات وأطباق مصورة مع أسعار واضحة</span></div>
                            <div class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>طلب مباشر بالواتساب وتحديد عنوان التوصيل</span></div>
                            <div class="flex items-start gap-2.5"><i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>نموذج حجز طاولات واستقبال المناسبات</span></div>
                        </div>

                        <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 pt-1 sm:pt-2">
                            <a id="themeLaunchBtn" href="{{ route('register', ['theme' => 'restaurant']) }}" class="btn-orange inline-flex items-center justify-center gap-1.5 sm:gap-2 font-extrabold text-xs sm:text-[14px] px-3 sm:px-6 py-3 rounded-xl whitespace-nowrap">
                                <i class="fa-solid fa-bolt"></i>
                                <span>أطلق بهذا القالب</span>
                            </a>
                            <a id="themeDemoLink" href="/site/restaurant-demo" target="_blank" class="btn-navy inline-flex items-center justify-center gap-1.5 sm:gap-2 font-bold text-xs sm:text-[14px] px-3 sm:px-5 py-3 rounded-xl whitespace-nowrap">
                                <span>معاينة حية</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-6 order-1 lg:order-2">
                        <div class="rounded-xl overflow-hidden bg-[#f5f7fa] aspect-[16/10] sm:aspect-[4/3] photo-zoom">
                            <img id="themeImage" src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=85" alt="معاينة القالب المختار" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3 Featured Live Demos Strip (Compact media rows on mobile, 3-col grid on tablet+) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-5">
                <a href="/site/restaurant-demo" target="_blank" class="card-lift bg-white text-[#0f2430] rounded-2xl overflow-hidden flex items-center gap-3 p-2.5 md:block md:p-0">
                    <div class="w-24 sm:w-28 md:w-full aspect-[4/3] md:aspect-[16/10] rounded-xl md:rounded-none overflow-hidden shrink-0">
                        <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=800&q=80" alt="نموذج حي لقطاع المطاعم" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0 md:p-5 flex items-center justify-between gap-2.5">
                        <div class="min-w-0">
                            <span class="block text-[14px] sm:text-[16px] font-extrabold text-[#103040] truncate">نموذج المطاعم والكافيهات</span>
                            <span class="block text-xs sm:text-[14px] text-[#425661] mt-0.5 truncate">منيو مصور وسلة واتساب</span>
                        </div>
                        <span class="text-xs sm:text-[14px] font-bold text-[#1f6fa8] shrink-0">معاينة &larr;</span>
                    </div>
                </a>

                <a href="/site/medical-demo" target="_blank" class="card-lift bg-white text-[#0f2430] rounded-2xl overflow-hidden flex items-center gap-3 p-2.5 md:block md:p-0">
                    <div class="w-24 sm:w-28 md:w-full aspect-[4/3] md:aspect-[16/10] rounded-xl md:rounded-none overflow-hidden shrink-0">
                        <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=800&q=80" alt="نموذج حي للعيادات الطبية" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0 md:p-5 flex items-center justify-between gap-2.5">
                        <div class="min-w-0">
                            <span class="block text-[14px] sm:text-[16px] font-extrabold text-[#103040] truncate">نموذج العيادات الطبية</span>
                            <span class="block text-xs sm:text-[14px] text-[#425661] mt-0.5 truncate">تخصصات وحجز مواعيد كشف</span>
                        </div>
                        <span class="text-xs sm:text-[14px] font-bold text-[#1f6fa8] shrink-0">معاينة &larr;</span>
                    </div>
                </a>

                <a href="/site/realestate-demo" target="_blank" class="card-lift bg-white text-[#0f2430] rounded-2xl overflow-hidden flex items-center gap-3 p-2.5 md:block md:p-0">
                    <div class="w-24 sm:w-28 md:w-full aspect-[4/3] md:aspect-[16/10] rounded-xl md:rounded-none overflow-hidden shrink-0">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" alt="نموذج حي للعقارات" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0 md:p-5 flex items-center justify-between gap-2.5">
                        <div class="min-w-0">
                            <span class="block text-[14px] sm:text-[16px] font-extrabold text-[#103040] truncate">نموذج العقارات والمشاريع</span>
                            <span class="block text-xs sm:text-[14px] text-[#425661] mt-0.5 truncate">وحدات مصورة وطلب معاينة</span>
                        </div>
                        <span class="text-xs sm:text-[14px] font-bold text-[#1f6fa8] shrink-0">معاينة &larr;</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- 7. Comparison Table (Mobile Cards + Desktop Table) -->
    <section id="comparison" class="bg-white py-12 sm:py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-6 sm:space-y-10">
            <div class="space-y-2 text-right">
                <h2 class="t-heading font-black text-[#103040]">فكرتي مقارنة بالتطوير التقليدي</h2>
                <p class="text-[15px] sm:text-[16px] text-[#1c313d]">اختصر أسابيع الانتظار والتكاليف التأسيسية المرتفعة واحصل على موقع يعمل فوراً.</p>
            </div>

            @php
                $comparisonRows = [
                    ['label' => 'وقت الإطلاق الفعلي', 'fekrty' => '5 دقائق فقط', 'traditional' => 'من 4 إلى 8 أسابيع', 'highlight' => false],
                    ['label' => 'نظام الاشتراك والتكلفة', 'fekrty' => 'اشتراك دائم لمرة واحدة فقط (بدون رسوم شهرية)', 'traditional' => 'من 5,000 إلى 25,000 ر.س مع صيانة دورية', 'highlight' => true],
                    ['label' => 'تعديل المنتجات والمحتوى', 'fekrty' => 'لوحة تحكم فورية وسهلة من جوالك', 'traditional' => 'فتح تذاكر دعم وانتظار المبرمج', 'highlight' => false],
                    ['label' => 'نظام الطلب المباشر عبر واتساب', 'fekrty' => 'مدمج ومجهز تلقائياً لكل صنف', 'traditional' => 'يتطلب ربطاً إضافياً وتكلفة مستقلة', 'highlight' => false],
                    ['label' => 'الاستضافة السحابية وشهادة SSL', 'fekrty' => 'مشمولة ومفعلة تلقائياً', 'traditional' => 'رسوم خوادم واستضافة سنوية منفصلة', 'highlight' => false],
                ];
            @endphp

            <!-- Mobile Unified Comparison Sheet -->
            <div class="md:hidden rounded-2xl overflow-hidden border border-[#e2e8f0] bg-white divide-y divide-[#edf2f7]">
                <div class="bg-[#103040] text-white px-4 py-3 flex items-center justify-between text-xs font-extrabold">
                    <span>منصة فكرتي</span>
                    <span class="text-[#cbd5e1] font-semibold">مقابل الوكالات</span>
                </div>
                @foreach($comparisonRows as $row)
                    <div class="p-3.5 space-y-2">
                        <span class="block text-xs font-extrabold text-[#425661]">{{ $row['label'] }}</span>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="p-2.5 rounded-xl bg-[#f0f7fc] border border-[#d6e9f8]">
                                <span class="block text-[11px] font-bold text-[#1f6fa8] mb-0.5">فكرتي</span>
                                <span class="block text-[12.5px] font-extrabold leading-snug {{ $row['highlight'] ? 'text-[#b85000]' : 'text-[#103040]' }}">{{ $row['fekrty'] }}</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-[#f8fafc] border border-[#edf2f7]">
                                <span class="block text-[11px] font-semibold text-[#64748b] mb-0.5">التقليدي</span>
                                <span class="block text-[12.5px] leading-snug text-[#425661]">{{ $row['traditional'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop Comparison Table -->
            <div class="hidden md:block overflow-x-auto rounded-xl bg-[#f5f7fa]">
                <table class="w-full text-right t-body border-collapse">
                    <thead>
                        <tr class="bg-[#103040] text-white">
                            <th class="p-5 font-extrabold">المعيار والميزة</th>
                            <th class="p-5 font-black bg-[#1f6fa8] text-white">منصة فكرتي</th>
                            <th class="p-5 font-bold text-[#e2e8f0]">الشركات ووكالات البرمجة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comparisonRows as $idx => $row)
                            <tr class="{{ $idx % 2 === 1 ? 'bg-[#f5f7fa]' : 'bg-white' }}">
                                <td class="p-5 font-bold text-[#103040]">{{ $row['label'] }}</td>
                                <td class="p-5 font-extrabold {{ $row['highlight'] ? 'text-[#b85000]' : ($idx === 0 ? 'text-[#1f6fa8]' : 'text-[#103040]') }}">{{ $row['fekrty'] }}</td>
                                <td class="p-5 text-[#1c313d]">{{ $row['traditional'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 8. Unified One-Time Subscription Section (NO monthly plans, NO tiers, NO eyebrow) -->
    <section id="pricing" class="bg-[#f5f7fa] py-12 sm:py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-6 sm:space-y-10">
            <div class="space-y-2 text-right">
                <h2 class="t-heading font-black text-[#103040]">اشتراك دائم لمرة واحدة</h2>
                <p class="text-[15px] sm:text-[16px] text-[#1c313d]">اشتراك لمرة واحدة فقط — بدون باقات أو رسوم شهرية متكررة.</p>
            </div>

            <div class="bg-[#103040] text-white rounded-xl p-5 sm:p-12 space-y-6 sm:space-y-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5 sm:gap-6">
                    <div class="space-y-2">
                        <h3 class="t-heading font-black text-white">دفع لمرة واحدة / تواصل للتفعيل</h3>
                        <p class="text-[15px] sm:text-[16px] text-[#e2e8f0] max-w-xl">
                            النظام الشامل الموحّد يمنحك تفعيلاً دائماً مدى الحياة مع كافة القوالب والخصائص بدون قيود على المنتجات أو الزيارات.
                        </p>
                    </div>
                    <div class="w-full md:w-auto shrink-0">
                        <a href="{{ route('register') }}" class="btn-orange w-full md:w-auto inline-flex items-center justify-center gap-2 font-extrabold text-[15px] sm:text-[16px] px-6 sm:px-7 py-3.5 sm:py-4 rounded-lg text-center">
                            <span>أطلق موقعك الآن وتواصل للتفعيل</span>
                            <i class="fa-solid fa-arrow-left shrink-0"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                    <div class="bg-[#163d50] rounded-xl p-3 sm:p-4 flex items-center gap-2 sm:gap-3">
                        <i class="fa-solid fa-circle-check text-[#ff9d3b] shrink-0 text-sm"></i>
                        <span class="text-xs sm:text-[14px] font-semibold leading-snug">جميع القوالب الـ 11 متاحة</span>
                    </div>
                    <div class="bg-[#163d50] rounded-xl p-3 sm:p-4 flex items-center gap-2 sm:gap-3">
                        <i class="fa-solid fa-circle-check text-[#ff9d3b] shrink-0 text-sm"></i>
                        <span class="text-xs sm:text-[14px] font-semibold leading-snug">منتجات وخدمات غير محدودة</span>
                    </div>
                    <div class="bg-[#163d50] rounded-xl p-3 sm:p-4 flex items-center gap-2 sm:gap-3">
                        <i class="fa-solid fa-circle-check text-[#ff9d3b] shrink-0 text-sm"></i>
                        <span class="text-xs sm:text-[14px] font-semibold leading-snug">ربط نطاق مخصص مع SSL</span>
                    </div>
                    <div class="bg-[#163d50] rounded-xl p-3 sm:p-4 flex items-center gap-2 sm:gap-3">
                        <i class="fa-solid fa-circle-check text-[#ff9d3b] shrink-0 text-sm"></i>
                        <span class="text-xs sm:text-[14px] font-semibold leading-snug">بيكسلات الإعلانات ورمز QR</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Open FAQ Section (Interactive Accordion on Mobile + 2-Column Grid on Desktop) -->
    <section id="faq" class="bg-white py-12 sm:py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-6 sm:space-y-12">
            <div class="space-y-2 text-right">
                <h2 class="t-heading font-black text-[#103040]">الأسئلة الشائعة حول المنصة</h2>
                <p class="text-[15px] sm:text-[16px] text-[#1c313d]">إجابات واضحة ومباشرة عن طريقة الإطلاق، ربط النطاق، ونظام الاشتراك.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-6">
                <details open class="reveal-item group bg-[#f5f7fa] border border-[#e6ecf2] rounded-2xl p-4 sm:p-6">
                    <summary class="list-none cursor-pointer flex items-center justify-between gap-3 text-[16px] sm:text-[19px] font-extrabold text-[#103040]">
                        <span>هل أحتاج إلى مبرمج لإدارة الموقع؟</span>
                        <i class="fa-solid fa-chevron-down text-xs text-[#425661] transition group-open:rotate-180 shrink-0"></i>
                    </summary>
                    <p class="text-[14.5px] sm:text-[16px] leading-relaxed text-[#1c313d] pt-2.5">
                        إطلاقاً. المنصة صُممت لأصحاب الأنشطة التجارية؛ يمكنك تعديل النصوص، تغيير الأسعار، إضافة المنتجات، وضبط الألوان من لوحة تحكم عربية سهلة عبر جوالك.
                    </p>
                </details>

                <details class="reveal-item group bg-[#f5f7fa] border border-[#e6ecf2] rounded-2xl p-4 sm:p-6">
                    <summary class="list-none cursor-pointer flex items-center justify-between gap-3 text-[16px] sm:text-[19px] font-extrabold text-[#103040]">
                        <span>كيف تصلني طلبات الزوار؟</span>
                        <i class="fa-solid fa-chevron-down text-xs text-[#425661] transition group-open:rotate-180 shrink-0"></i>
                    </summary>
                    <p class="text-[14.5px] sm:text-[16px] leading-relaxed text-[#1c313d] pt-2.5">
                        عند نقر العميل على أي صنف أو خدمة تُفتح له محادثة واتساب معك تلقائياً تحتوي على اسم الطلب وسعره، كما تُحفظ رسائل النماذج والمواعيد في لوحة التحكم.
                    </p>
                </details>

                <details class="reveal-item group bg-[#f5f7fa] border border-[#e6ecf2] rounded-2xl p-4 sm:p-6">
                    <summary class="list-none cursor-pointer flex items-center justify-between gap-3 text-[16px] sm:text-[19px] font-extrabold text-[#103040]">
                        <span>هل يمكنني ربط دوميني الخاص؟</span>
                        <i class="fa-solid fa-chevron-down text-xs text-[#425661] transition group-open:rotate-180 shrink-0"></i>
                    </summary>
                    <p class="text-[14.5px] sm:text-[16px] leading-relaxed text-[#1c313d] pt-2.5">
                        نعم، يمكنك استخدام الرابط المباشر على المنصة أو ربط أي نطاق مخصص تمتلكه من تبويب الإعدادات مع تفعيل شهادة الأمان SSL تلقائياً.
                    </p>
                </details>

                <details class="reveal-item group bg-[#f5f7fa] border border-[#e6ecf2] rounded-2xl p-4 sm:p-6">
                    <summary class="list-none cursor-pointer flex items-center justify-between gap-3 text-[16px] sm:text-[19px] font-extrabold text-[#103040]">
                        <span>هل يوجد اشتراك شهري أو باقات؟</span>
                        <i class="fa-solid fa-chevron-down text-xs text-[#425661] transition group-open:rotate-180 shrink-0"></i>
                    </summary>
                    <p class="text-[14.5px] sm:text-[16px] leading-relaxed text-[#1c313d] pt-2.5">
                        لا، يتم الاشتراك حالياً لمرة واحدة فقط وبنظام موحّد يشمل جميع المميزات بدون أي باقات مقيدة أو رسوم شهرية متكررة، ويمكنك التواصل لإتمام التفعيل الدائم.
                    </p>
                </details>
            </div>
        </div>
    </section>

    <!-- 10. Split Launch & Team Band (matching fkretk.com pre-footer section) -->
    <section class="bg-[#f5f7fa] py-12 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="bg-white rounded-2xl p-5 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
                <div class="lg:col-span-7 space-y-4 sm:space-y-5 text-right">
                    <h2 class="t-heading font-black text-[#103040]">جاهز لإطلاق موقع نشاطك اليوم؟</h2>
                    <p class="text-[14.5px] sm:text-[16px] leading-relaxed text-[#1c313d] max-w-xl">
                        سجّل بيانات منشأتك في خطوة واحدة، اختر القالب المناسب لقطاعك، واحصل على رابطك المباشر لاستقبال طلبات العملاء خلال دقائق.
                    </p>
                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 pt-1">
                        <a href="{{ route('register') }}" class="btn-orange inline-flex items-center justify-center gap-2 font-extrabold text-[13.5px] sm:text-[16px] px-3 sm:px-7 py-3 sm:py-3.5 rounded-xl whitespace-nowrap">
                            <i class="fa-solid fa-rocket text-xs sm:text-sm"></i>
                            <span>أطلق موقعك الآن</span>
                        </a>
                        <a href="{{ route('login') }}" class="btn-surface border border-[#dce4ec] inline-flex items-center justify-center gap-2 font-bold text-[13.5px] sm:text-[16px] px-3 sm:px-6 py-3 sm:py-3.5 rounded-xl whitespace-nowrap">
                            <span>دخول التاجر</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-xl overflow-hidden aspect-[16/10] sm:aspect-[4/3] photo-zoom">
                        <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=900&q=85" alt="فريق دعم وإطلاق مواقع العملاء" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. Dark Navy Footer (#103040 matching fkretk.com) -->
    <footer class="bg-[#103040] text-white py-10 sm:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-8 sm:space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                <div class="md:col-span-5 space-y-3 text-right">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-layer-group text-2xl text-[#60b5f7]"></i>
                        <span class="t-subhead font-black">منصة فكرتي</span>
                    </div>
                    <p class="t-small text-[#e2e8f0] max-w-sm">
                        منصة متكاملة لإطلاق مواقع الأنشطة التجارية وربطها مباشرة بطلبات الواتساب في دقائق وبنظام اشتراك دائم لمرة واحدة.
                    </p>
                </div>

                <div class="md:col-span-7 grid grid-cols-2 gap-6 sm:gap-8">
                    <div class="space-y-3 text-right">
                        <h4 class="t-small font-extrabold text-[#ff9d3b]">روابط سريعة</h4>
                        <ul class="space-y-2 t-small text-[#e2e8f0]">
                            <li><a href="#capabilities" class="hover:text-white transition">مميزات المنصة</a></li>
                            <li><a href="#themes" class="hover:text-white transition">القوالب الحية الـ 11</a></li>
                            <li><a href="#pricing" class="hover:text-white transition">نظام الاشتراك الدائم</a></li>
                            <li><a href="#faq" class="hover:text-white transition">الأسئلة الشائعة</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3 text-right">
                        <h4 class="t-small font-extrabold text-[#ff9d3b]">ابدأ الآن</h4>
                        <ul class="space-y-2 t-small text-[#e2e8f0]">
                            <li><a href="{{ route('register') }}" class="hover:text-white transition">إنشاء موقع جديد</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">تسجيل دخول التاجر</a></li>
                            <li><a href="/site/restaurant-demo" target="_blank" class="hover:text-white transition">معاينة قالب المطاعم</a></li>
                            <li><a href="/site/corporate-demo" target="_blank" class="hover:text-white transition">معاينة قالب الشركات</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="pt-4 bg-[#0b222e] rounded-xl px-4 sm:px-5 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-right t-small text-[#e2e8f0]">
                <span>جميع الحقوق محفوظة &copy; {{ date('Y') }} منصة فكرتي</span>
                <span>نظام إطلاق المواقع السريعة والطلب عبر واتساب</span>
            </div>
        </div>
    </footer>

    <script>
        const themesData = {
            restaurant: {
                title: 'ثيم المطاعم والكافيهات الذكي',
                suitable: 'المطاعم والمشويات، الكافيهات، الحلويات والتموين',
                desc: 'قائمة طعام رقمية تفاعلية تعرض الوجبات والمشروبات مع صورها وأسعارها، مع زر طلب فوري يحول العميل لمحادثة واتساب مجهزة بتفاصيل الصنف.',
                features: [
                    'كتالوج وجبات وأطباق مصورة مع أسعار واضحة',
                    'طلب مباشر بالواتساب وتحديد عنوان التوصيل',
                    'نموذج حجز طاولات واستقبال المناسبات'
                ],
                image: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/restaurant-demo'
            },
            medical: {
                title: 'ثيم العيادات والمراكز الطبية التخصصية',
                suitable: 'العيادات الطبية، الأسنان والجلدية، المختبرات والتأهيل',
                desc: 'تصميم عيادات نظيف وموثوق يركز على تخصصات الأطباء، مع نظام حجز كشف طبي فوري وتأكيد المواعيد عبر واتساب.',
                features: [
                    'عرض تخصصات الأطباء والكوادر الاستشارية',
                    'عروض الكشف والفحوصات الطبية مع الأسعار',
                    'نموذج حجز استشارة ومواعيد كشف سريع'
                ],
                image: 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/medical-demo'
            },
            dental: {
                title: 'ثيم عيادات الأسنان سمايلز (SMILES Dental)',
                suitable: 'عيادات ومراكز طب الأسنان، تقويم وزراعة الأسنان، تجميل الابتسامة',
                desc: 'ثيم متخصص لعيادات الأسنان يبرز الخدمات العلاجية والتجميلية، أداة مقارنة الابتسامة قبل وبعد التفاعلية، الأطباء، والباقات.',
                features: [
                    'مقارنة حالات الابتسامة قبل وبعد التفاعلية',
                    'عرض الخدمات العلاجية والتجميلية وأطباء العيادة',
                    'بطاقات الأسعار والباقات ونموذج حجز المواعيد'
                ],
                image: "{{ \App\Services\LandingAsset::refak('theme-dental.png') }}",
                demo: '/site/dental-demo'
            },
            baantepa: {
                title: 'ثيم مطاعم بان تيبا الفاخر (Baan Tepa)',
                suitable: 'المطاعم الفاخرة، تجارب التذوق، الكافيهات والمطابخ العالمية',
                desc: 'واجهة مطاعم فاخرة مستوحاة من التجربة البصرية الراقية مع قائمة الطعام التفاعلية وسلة الطلبات عبر واتساب.',
                features: [
                    'قائمة طعام مصورة بتفاصيل المكونات والأسعار',
                    'سلة طلبات تفاعلية مرتبطة بالواتساب',
                    'حجز طاولات وقسم قصة المطعم والشيف'
                ],
                image: "{{ \App\Services\LandingAsset::refak('theme-baantepa.png') }}",
                demo: '/site/baantepa-demo'
            },
            law: {
                title: 'ثيم مكاتب المحاماة والاستشارات القانونية',
                suitable: 'مكاتب المحاماة، الاستشارات المالية والإدارية، المكاتب التنفيذية',
                desc: 'مظهر مهيب ووقور يعكس الخبرة والهيبة القضائية، مع استعراض مجالات الترافع وطلب استشارة قانونية بسرية تامة.',
                features: [
                    'مجالات الترافع والقضايا التجارية والعمالية',
                    'عروض الاستشارات والعقود السنوية للمنشآت',
                    'طلب موعد استشارة قانونية سرية ومباشرة'
                ],
                image: 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/law-demo'
            },
            services: {
                title: 'ثيم الصيانة والخدمات المنزلية والفنيين',
                suitable: 'الصيانة المنزلية والتشغيل، التكييف والسباكة، التنظيف والنقل',
                desc: 'واجهة واضحة تركز على الاتصال الفوري وطلب الفنيين السريع لحالات الطوارئ مع تسعير شفاف وضمان معتمد.',
                features: [
                    'زر اتصال طوارئ سريع وطلب فني في أقل من 30 دقيقة',
                    'خدمات الصيانة والتركيبات المعتمدة بأسعار شفافة',
                    'ضمان الأعمال ومراجعات العملاء الحقيقية'
                ],
                image: 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/services-demo'
            },
            qafila: {
                title: 'ثيم قافلة للشحن والخدمات اللوجستية (Qafila 3D)',
                suitable: 'شركات الشحن والنقل البري، التخزين والتجهيز، التوصيل والتخليص الجمركي',
                desc: 'مشهد تفاعلي ثلاثي الأبعاد للشاحنة مع التمرير، حاسبة أسعار شحن فورية بين مدن المملكة، ونظام تتبع مراحل الشحنة.',
                features: [
                    'مشهد شاحنة ثلاثي الأبعاد يتفاعل مع التمرير وشبكة المدن',
                    'حاسبة أسعار فورية حسب المسار والوزن ونوع الشحن',
                    'تتبع مراحل الشحنة والربط الفوري بطلبات العملاء'
                ],
                image: "{{ \App\Services\LandingAsset::refak('theme-qafila.png') }}",
                demo: '/site/qafila-demo'
            },
            ayar: {
                title: 'ثيم عيار لصيانة السيارات (Ayar Auto)',
                suitable: 'مراكز صيانة السيارات السريعة، الميكانيكا والكهرباء، الزيوت والإطارات',
                desc: 'ثيم تفاعلي بعدّاد كيلومترات ميكانيكي يحدد الصيانة المستحقة تلقائياً مع جدول باقات مقارنة وفروع حسب المدينة ونموذج حجز موعد.',
                features: [
                    'عدّاد كيلومترات تفاعلي يحسب بنود الصيانة المستحقة',
                    'عرض الخدمات، جدول مقارنة الباقات، والفروع حسب المدينة',
                    'نظام حجز مواعيد الصيانة وتأكيد فوري عبر واتساب'
                ],
                image: "{{ \App\Services\LandingAsset::refak('theme-ayar.png') }}",
                demo: '/site/ayar-demo'
            },
            ters: {
                title: 'ثيم تِرس لقطع غيار السيارات (Ters Auto Parts)',
                suitable: 'متاجر قطع غيار السيارات، الجنوط والفرامل، قطع المحرك والإضاءة',
                desc: 'متجر قطع غيار تفاعلي يفتح طقم العجلة مع التمرير مع بحث برقم القطعة والسيارة ورقم الهيكل VIN وسلة بطيران القطعة.',
                features: [
                    'تفكيك طقم العجلة بالانتقال وحزام أقسام متحرك بالتمرير',
                    'اختيار الشركة والموديل والسنة مع إضاءة مصابيح السيارة',
                    'بحث ذكي وفحص رقم الهيكل 17 خانة وسلة طلبات تفاعلية'
                ],
                image: "{{ \App\Services\LandingAsset::refak('theme-ters.png') }}",
                demo: '/site/ters-demo'
            },
            madar: {
                title: 'ثيم مدار للصيانة والتنظيف المنزلي (Madar)',
                suitable: 'صيانة المكيفات، تنظيف الكنب والسجاد، السباكة والخدمات المنزلية',
                desc: 'تصميم خدمات منزلية بأسعار معلنة واضحة وحجز فوري بالمدينة واليوم والساعة مع باقات اشتراك وتقييمات.',
                features: [
                    'شريط حجز فوري من الواجهة مع ملخص السعر المباشر',
                    'عرض الخدمات والأسعار وخطوات العمل والباقات السنوية والشهرية',
                    'إرسال الحجوزات مباشرة للوحة التحكم أو واتساب'
                ],
                image: "{{ \App\Services\LandingAsset::refak('theme-madar.png') }}",
                demo: '/site/madar-demo'
            },
            basma: {
                title: 'ثيم بسمة لطب الأسنان التفاعلي (Basma Clinic)',
                suitable: 'عيادات ومراكز طب الأسنان، التقويم، الزراعة، التبييض، أسنان الأطفال',
                desc: 'ثيم عيادة أسنان فاخر بـ 5 مشاهد فيديو متدرجة ومخطط أسنان تفاعلي لتشخيص الأعراض ونموذج حجز موعد بالطبيب.',
                features: [
                    'قصة تفاعلية من 5 مراحل ومخطط أسنان لتشخيص الأعراض',
                    'عرض الأطباء والتخصصات وخدمات العيادة بأسعار واضحة',
                    'حجز موعد فوري باليوم والساعة والطبيب عبر المنصة'
                ],
                image: "{{ \App\Services\LandingAsset::refak('theme-basma.png') }}",
                demo: '/site/basma-demo'
            },
            realestate: {
                title: 'ثيم المكاتب والشركات العقارية',
                suitable: 'التطوير والوساطة العقارية، إدارة الأملاك، الديكور والأثاث',
                desc: 'معرض هندسي راقٍ لعرض الفلل والوحدات السكنية والتجارية، مع مواصفات كل عقار ونظام طلب معاينة ميدانية.',
                features: [
                    'بطاقات وحدات ومشاريع عقارية بمواصفات دقيقة',
                    'حجز مواعيد معاينة ميدانية عبر واتساب',
                    'توافق مع برامج التمويل العقاري والضمانات'
                ],
                image: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/realestate-demo'
            },
            fitness: {
                title: 'ثيم النوادي الرياضية واللياقة البدنية',
                suitable: 'الأندية الرياضية، المدربين الشخصيين، الأكاديميات الرياضية',
                desc: 'طاقة عالية ومظهر رياضي قوي يستعرض العضويات وحصص التدريب مع حجز حصة تجريبية.',
                features: [
                    'عرض العضويات وبرامج التدريب الخاص',
                    'حجز حصة تجريبية عبر واتساب',
                    'إبراز أجهزة النادي والمرافق والمدربين المعتمدين'
                ],
                image: 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/fitness-demo'
            },
            beauty: {
                title: 'ثيم صالونات التجميل والسبا والعناية',
                suitable: 'الصالونات ومراكز التجميل، السبا والعناية، العطور والأزياء',
                desc: 'أجواء استرخاء فاخرة تعرض جلسات العناية بالبشرة والشعر والمكياج، مع حجز موعد مسبق بسهولة.',
                features: [
                    'قائمة جلسات العناية والمكياج والسبا بأسعارها',
                    'طلب منتجات العناية الطبيعية المعتمدة بالواتساب',
                    'حجز موعد مسبق لضمان الخصوصية والراحة'
                ],
                image: 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/beauty-demo'
            },
            corporate: {
                title: 'ثيم الشركات والمؤسسات الرسمية',
                suitable: 'الشركات والمؤسسات، الاستشارات والمقاولات، التجارة والتجزئة',
                desc: 'هوية مؤسسية رسمية وموثوقة تعكس إنجازات الشركة، شركاء النجاح، والمشاريع المنجزة مع طلب عرض سعر.',
                features: [
                    'استعراض قطاعات الأعمال وخدمات الشركة',
                    'طلب عروض أسعار رسمية للشركات',
                    'عرض شركاء النجاح وسابقة الأعمال المعتمدة'
                ],
                image: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/corporate-demo'
            },
            tech: {
                title: 'ثيم الشركات التقنية والبرمجيات',
                suitable: 'شركات البرمجيات، التطبيقات، الحلول السحابية والرقمية',
                desc: 'طابع تقني دقيق مع استعراض مميزات التطبيق أو المنصة والربط مع أدوات المطورين وطلب العرض الحي.',
                features: [
                    'استعراض مزايا النظام ومقاييس الأداء الفني',
                    'عرض الأنظمة السحابية وتكامل الـ API',
                    'حجز جلسة عرض حي للمنصة'
                ],
                image: 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/tech-demo'
            },
            portfolio: {
                title: 'ثيم المستقلين والمصممين وصناع المحتوى',
                suitable: 'المصورين واستوديوهات الإنتاج، المصممين، وكالات الإبداع',
                desc: 'معرض بصري يركز على سابقة الأعمال ومشاريع الهوية والتصميم مع إمكانية التعاقد وبدء مشروع إبداعي جديد.',
                features: [
                    'معرض دراسات الحالة وأعمال الهوية البصرية',
                    'عرض خدمات التصميم وطلب مشروع مخصص',
                    'تواصل مرن وطلب مباشر عبر واتساب المصمم'
                ],
                image: 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/portfolio-demo'
            },
            sajed: {
                title: 'ثيم ساجد بريميوم الاحترافي (Sajed)',
                suitable: 'الشركات والمؤسسات، المتاجر، الاستشارات والمشاريع المتنوعة',
                desc: 'واجهة تنفيذية راقية بهيدر مرن وفوتر متعدد الأعمدة مع شريط شركاء النجاح والعدّاد التنازلي وتحكم كامل بالروابط والشعار.',
                features: [
                    'هيدر وفوتر احترافي قابل للتخصيص بالكامل',
                    'شريط شركاء النجاح التفاعلي وبانر العدّاد التنازلي',
                    'عرض متجاوب للباقات والخدمات والتواصل المباشر'
                ],
                image: 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=85',
                demo: '/site/sajed-demo'
            }
        };

        function toggleMobileMenu(forceState) {
            const menu = document.getElementById('mobileMenu');
            const icon = document.getElementById('mobileMenuIcon');
            const btn = document.getElementById('mobileMenuBtn');
            if (!menu) return;

            const shouldOpen = typeof forceState === 'boolean' ? forceState : menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !shouldOpen);
            if (icon) {
                icon.className = shouldOpen ? 'fa-solid fa-xmark text-base' : 'fa-solid fa-bars text-base';
            }
            if (btn) {
                btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            }
        }

        function selectThemeTab(themeKey) {
            const data = themesData[themeKey];
            if (!data) return;

            document.querySelectorAll('.theme-pill').forEach(btn => {
                btn.className = 'theme-pill shrink-0 snap-start whitespace-nowrap px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-lg t-small font-bold transition flex items-center gap-2 cursor-pointer bg-[#1a3f52] text-[#e2e8f0] hover:bg-[#235068]';
            });
            const activeBtn = document.getElementById('pill-' + themeKey);
            if (activeBtn) {
                activeBtn.className = 'theme-pill shrink-0 snap-start whitespace-nowrap px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-lg t-small font-bold transition flex items-center gap-2 cursor-pointer bg-[#c25700] text-white';
            }

            document.getElementById('themeTitle').textContent = data.title;
            document.getElementById('themeSuitable').textContent = data.suitable || '';
            document.getElementById('themeDesc').textContent = data.desc;
            document.getElementById('themeImage').src = data.image;
            document.getElementById('themeDemoLink').href = data.demo;
            document.getElementById('themeLaunchBtn').href = "{{ route('register') }}?theme=" + themeKey;

            const featuresContainer = document.getElementById('themeFeatures');
            featuresContainer.innerHTML = '';
            data.features.forEach(f => {
                const item = document.createElement('div');
                item.className = 'flex items-start gap-2.5';
                item.innerHTML = '<i class="fa-solid fa-circle-check text-[#b85000] mt-1 shrink-0"></i><span>' + f + '</span>';
                featuresContainer.appendChild(item);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.reveal-item');
            if ('IntersectionObserver' in window) {
                items.forEach(el => el.classList.add('will-settle'));
                const obs = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            entry.target.classList.remove('will-settle');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.05 });
                items.forEach((el, idx) => {
                    el.style.transitionDelay = ((idx % 4) * 60) + 'ms';
                    obs.observe(el);
                });
            }
        });
    </script>
</body>
</html>
