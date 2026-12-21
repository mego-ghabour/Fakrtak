<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أنشئ موقعك الآن — رِفاك</title>
    <meta name="description" content="اختر نشاطك التجاري والقالب المناسب وأطلق موقعك الاحترافي في لحظات مع منصة رفاق مع ربط مباشر بواتساب وتهيئة SEO كاملة.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ route('register') }}">
    <meta property="og:locale" content="ar_SA">
    <meta property="og:type" content="website">
    <meta property="og:title" content="أنشئ موقعك الآن — منصة رِفاك">
    <meta property="og:description" content="أطلق موقعك التجاري الاحترافي خلال لحظات مع قوالب جاهزة وتهيئة لمحركات البحث.">
    <meta property="og:url" content="{{ route('register') }}">
    <link rel="icon" type="image/svg+xml" href="/images/refak/3e36cee1f19804f8.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Alexandria', 'IBM Plex Sans Arabic', 'system-ui', 'sans-serif'],
                        alexandria: ['Alexandria', 'IBM Plex Sans Arabic', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        refak: {
                            purple: '#39176E',
                            purpleSoft: '#EFE4FF',
                            navy: '#01003A',
                            orange: '#FD6903',
                            orangeHover: '#E55D00',
                            surface: '#F6F9FF',
                            border: '#E4EEF0',
                            muted: '#51627A',
                        }
                    }
                }
            }
        };
    </script>

    <style>
        html, body {
            font-family: 'Alexandria', 'IBM Plex Sans Arabic', system-ui, sans-serif;
            background-color: #F6F9FF;
            color: #01003A;
            overflow-x: clip;
        }

        .refak-hero-glow {
            background:
                radial-gradient(62% 85% at 50% 0%, rgba(169, 232, 255, 0.42) 0%, rgba(206, 239, 253, 0.2) 48%, rgba(246, 249, 255, 0) 100%),
                linear-gradient(180deg, #EEF6FF 0%, #F6F9FF 42%, #F6F9FF 100%);
        }

        .refak-card-shadow {
            box-shadow: 0 24px 64px -20px rgba(1, 0, 58, 0.1), 0 8px 24px -10px rgba(57, 23, 110, 0.06);
        }

        .refak-preview-panel {
            background: linear-gradient(155deg, #39176E 0%, #1B0946 48%, #01003A 100%);
            box-shadow: 0 28px 65px -20px rgba(1, 0, 58, 0.42);
        }

        @keyframes refakSlowSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .refak-ring-spin {
            animation: refakSlowSpin 48s linear infinite;
        }

        .step-panel {
            animation: stepFadeSlide 260ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes stepFadeSlide {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .activity-card[aria-pressed="true"] {
            border-color: #FD6903;
            background: linear-gradient(180deg, #FFF8F2 0%, #FFFFFF 100%);
            box-shadow: 0 12px 28px -12px rgba(253, 105, 3, 0.34);
        }

        .theme-card[aria-pressed="true"] {
            border-color: #39176E;
            box-shadow: 0 16px 34px -14px rgba(57, 23, 110, 0.35);
            background-color: #FAF6FF;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col refak-hero-glow antialiased selection:bg-refak-orange/20 selection:text-refak-navy">

@php
    $selectedActivityValue = old('business_type', $selectedActivity ?? 'restaurant');
    if (!array_key_exists($selectedActivityValue, $activities)) {
        $selectedActivityValue = array_key_first($activities) ?? 'restaurant';
    }

    $selectedThemeValue = old('theme', $selectedTheme ?? ($activities[$selectedActivityValue]['default_theme'] ?? 'restaurant'));
    if (!array_key_exists($selectedThemeValue, $themes)) {
        $selectedThemeValue = array_key_first($themes) ?? 'restaurant';
    }

    $hasStep3Errors = $errors->hasAny(['business_name', 'name', 'phone', 'email', 'subdomain', 'password', 'password_confirmation']);
    $hasStep1Errors = $errors->hasAny(['business_type', 'custom_activity_name']);
    $hasStep2Errors = $errors->has('theme');
    $initialStep = $hasStep3Errors ? 3 : ($hasStep2Errors ? 2 : ($hasStep1Errors ? 1 : 1));

    $mainDomain = config('app.main_domain', 'fakrtak.com');

    $themeImages = [
        'restaurant' => '/images/refak/73e249da17418b02.png',
        'realestate' => '/images/refak/b136b5db8861bd3a.png',
        'law' => '/images/refak/25d517c096615cff.png',
        'medical' => '/images/refak/814794ee584cb2ae.png',
        'fitness' => '/images/refak/8404b64539861929.png',
        'beauty' => '/images/refak/b1fc336921fb280c.png',
        'portfolio' => '/images/refak/01e3e4bfe29fb5b6.png',
        'tech' => '/images/refak/986a90fa13249b67.png',
        'services' => '/images/refak/aad4fb12361b3b87.png',
        'corporate' => '/images/refak/4b8ac3c01ac73e54.png',
        'sajed' => '/images/refak/4a36db63f46585a4.png',
    ];

    $activityMeta = [
        'restaurant' => ['desc' => 'منيو إلكتروني وطلبات واتساب فورية', 'badge' => 'الأكثر طلباً', 'icon' => 'M3 6h18M5 6v12a2 2 0 002 2h10a2 2 0 002-2V6M9 10v6M15 10v6'],
        'realestate' => ['desc' => 'عرض الوحدات والخرائط وطلبات المعاينة', 'badge' => 'عقاري', 'icon' => 'M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z'],
        'law' => ['desc' => 'حجز استشارات قانونية وتخصصات المكتب', 'badge' => 'رسمي', 'icon' => 'M12 3v18M5 7h14M6 7l-2.5 5a3 3 0 005 0L6 7zm12 0l-2.5 5a3 3 0 005 0L18 7zM8 21h8'],
        'beauty' => ['desc' => 'حجز جلسات التجميل وقائمة الباقات', 'badge' => 'جمالي', 'icon' => 'M12 3l2.2 4.8L19 10l-4.8 2.2L12 17l-2.2-4.8L5 10l4.8-2.2L12 3z'],
        'medical' => ['desc' => 'تعريف الأطباء وحجوزات العيادة والمواعيد', 'badge' => 'طبي', 'icon' => 'M12 4v16M4 12h16M7 3h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7a4 4 0 014-4z'],
        'fitness' => ['desc' => 'خطط الاشتراك وبرامج التدريب الشخصي', 'badge' => 'رياضي', 'icon' => 'M6 9v6M18 9v6M3 10.5v3M21 10.5v3M6 12h12'],
        'corporate' => ['desc' => 'واجهة شركات وخدمات وطلبات عروض أسعار', 'badge' => 'مؤسسي', 'icon' => 'M4 21V6a1 1 0 011-1h8a1 1 0 011 1v15M14 10h5a1 1 0 011 1v10M8 9h2M8 13h2M8 17h2M17 14h1'],
        'tech' => ['desc' => 'تطبيقات وحلول تقنية وتواصل مباشر', 'badge' => 'تقني', 'icon' => 'M8 9l-3 3 3 3M16 9l3 3-3 3M13.5 7l-3 10'],
        'portfolio' => ['desc' => 'معرض أعمال إبداعي وحجز مشاريع جديدة', 'badge' => 'إبداعي', 'icon' => 'M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1zm0 9l4-4 4 4 3-3 5 5'],
        'services' => ['desc' => 'خدمات فنية وطلبات صيانة وزيارات ميدانية', 'badge' => 'خدمي', 'icon' => 'M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z'],
        'retail' => ['desc' => 'كتالوج منتجات وسلة طلبات واتساب مرتبة', 'badge' => 'تجاري', 'icon' => 'M6 7h12l1 13H5L6 7zm3 0V5a3 3 0 016 0v2'],
        'other' => ['desc' => 'خصص اسم نشاطك لتهيئة الموقع والبيانات', 'badge' => 'مرن', 'icon' => 'M12 5v14M5 12h14'],
    ];
@endphp

<!-- Top Navigation (Matches Refak Landing Header) -->
<header class="sticky top-0 z-40 w-full bg-white/90 backdrop-blur-md border-b border-[#E4EEF0]">
    <div class="max-w-[1260px] mx-auto px-4 sm:px-6 lg:px-8 h-[64px] sm:h-[74px] flex items-center justify-between gap-2 sm:gap-4">
        <a href="{{ route('welcome') }}" class="flex items-center gap-2 group shrink-0" aria-label="منصة رفاق الرئيسية">
            <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-br from-refak-purple to-refak-navy flex items-center justify-center shadow-sm transition-transform duration-300 group-hover:scale-105">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </span>
            <span class="text-[19px] sm:text-[22px] font-extrabold text-refak-navy tracking-tight leading-[1.2]">REFAK</span>
        </a>

        <div class="hidden md:flex items-center gap-2 text-[13px] font-medium text-refak-muted bg-refak-surface border border-refak-border px-4 py-1.5 rounded-full">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>إعداد الموقع يستغرق أقل من دقيقة</span>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
            <a href="{{ route('welcome') }}" class="text-[12.5px] sm:text-[14px] font-semibold text-refak-muted hover:text-refak-navy px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-full transition-colors whitespace-nowrap">
                الرئيسية
            </a>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-[12.5px] sm:text-[14px] font-bold text-refak-purple bg-refak-purpleSoft hover:bg-[#e5d2ff] px-3.5 sm:px-5 py-2 rounded-full transition-colors whitespace-nowrap">
                <span>تسجيل الدخول</span>
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</header>

<main class="flex-1 max-w-[1260px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-14 lg:pt-9 lg:pb-16">
    <!-- Hero Heading -->
    <div class="text-center max-w-3xl mx-auto mb-7 lg:mb-9">
        <div class="inline-flex items-center gap-2 bg-white/95 border border-refak-border text-refak-purple text-[12px] sm:text-[13px] font-bold px-4 py-1.5 rounded-full shadow-xs mb-3.5">
            <span class="w-2 h-2 rounded-full bg-refak-orange"></span>
            <span>ابدأ موقعك الاحترافي في 3 خطوات سريعة</span>
        </div>
        <h1 class="text-[28px] sm:text-[38px] lg:text-[42px] font-extrabold text-refak-navy leading-[1.35] sm:leading-[1.3] tracking-tight">
            اختر نشاطك و<span class="text-refak-purple">أطلق موقعك</span> خلال لحظات
        </h1>
        <p class="mt-2.5 text-[14px] sm:text-[16px] text-refak-muted leading-[1.7] max-w-2xl mx-auto">
            نجهّز لك القالب المناسب والأقسام الجاهزة والربط مع واتساب تلقائياً، ويمكنك تعديل كل التفاصيل لاحقاً من لوحة التحكم.
        </p>
    </div>

    <!-- Main 2-Column Interactive Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- Right Column: Multi-Step Guided Form -->
        <div class="lg:col-span-7 xl:col-span-7 bg-white rounded-[28px] border border-refak-border refak-card-shadow overflow-hidden">

            <!-- Interactive Progress Stepper Header -->
            <div class="bg-[#FAFBFD] border-b border-refak-border px-3.5 sm:px-7 py-4 sm:py-5">
                <div class="grid grid-cols-3 gap-1.5 sm:gap-3" role="tablist" aria-label="خطوات إنشاء الموقع">
                    <button type="button" data-step-tab="1" onclick="goToStep(1)" class="step-tab group flex flex-col sm:flex-row items-center sm:justify-start gap-1.5 sm:gap-2.5 px-1.5 sm:px-3.5 py-2 sm:py-2.5 rounded-2xl border text-center sm:text-right transition-all min-w-0">
                        <span class="step-badge w-6 h-6 sm:w-7 sm:h-7 rounded-full flex items-center justify-center text-[12px] sm:text-[13px] font-extrabold shrink-0 transition-colors">1</span>
                        <div class="min-w-0 w-full">
                            <div class="step-title text-[11px] sm:text-[13px] font-bold leading-[1.35] truncate">نوع النشاط</div>
                            <div class="hidden sm:block text-[11px] text-refak-muted truncate">اختر مجال عملك</div>
                        </div>
                    </button>

                    <button type="button" data-step-tab="2" onclick="goToStep(2)" class="step-tab group flex flex-col sm:flex-row items-center sm:justify-start gap-1.5 sm:gap-2.5 px-1.5 sm:px-3.5 py-2 sm:py-2.5 rounded-2xl border text-center sm:text-right transition-all min-w-0">
                        <span class="step-badge w-6 h-6 sm:w-7 sm:h-7 rounded-full flex items-center justify-center text-[12px] sm:text-[13px] font-extrabold shrink-0 transition-colors">2</span>
                        <div class="min-w-0 w-full">
                            <div class="step-title text-[11px] sm:text-[13px] font-bold leading-[1.35] truncate">التصميم والقالب</div>
                            <div class="hidden sm:block text-[11px] text-refak-muted truncate">معاينة الواجهة</div>
                        </div>
                    </button>

                    <button type="button" data-step-tab="3" onclick="goToStep(3)" class="step-tab group flex flex-col sm:flex-row items-center sm:justify-start gap-1.5 sm:gap-2.5 px-1.5 sm:px-3.5 py-2 sm:py-2.5 rounded-2xl border text-center sm:text-right transition-all min-w-0">
                        <span class="step-badge w-6 h-6 sm:w-7 sm:h-7 rounded-full flex items-center justify-center text-[12px] sm:text-[13px] font-extrabold shrink-0 transition-colors">3</span>
                        <div class="min-w-0 w-full">
                            <div class="step-title text-[11px] sm:text-[13px] font-bold leading-[1.35] truncate">بيانات الإطلاق</div>
                            <div class="hidden sm:block text-[11px] text-refak-muted truncate">الرابط والحساب</div>
                        </div>
                    </button>
                </div>

                <!-- Slim Progress Bar -->
                <div class="mt-3.5 h-1.5 w-full bg-[#E9EEF6] rounded-full overflow-hidden">
                    <div id="wizardProgressBar" class="h-full bg-gradient-to-l from-refak-orange to-refak-purple rounded-full transition-all duration-300" style="width: 33.33%"></div>
                </div>
            </div>

            <!-- Mobile Compact Live Summary Strip (visible only below lg) -->
            <div class="lg:hidden bg-refak-purple text-white px-4 py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <img id="mobilePreviewThumb" src="{{ $themeImages[$selectedThemeValue] ?? '/images/refak/73e249da17418b02.png' }}" alt="معاينة القالب" class="w-12 h-9 object-cover rounded-lg border border-white/25 shrink-0">
                    <div class="min-w-0">
                        <div class="text-[11px] text-white/75 truncate">الإعداد الحالي لموقعك</div>
                        <div class="text-[13px] font-bold truncate">
                            <span id="mobilePreviewActivity">{{ $activities[$selectedActivityValue]['name'] ?? 'مطعم' }}</span>
                            <span class="text-white/50 mx-1">•</span>
                            <span id="mobilePreviewTheme">{{ $themes[$selectedThemeValue]['name'] ?? 'القالب المختار' }}</span>
                        </div>
                    </div>
                </div>
                <a id="mobileLiveDemoLink" href="/site/{{ $selectedThemeValue }}-demo" target="_blank" class="shrink-0 text-[11px] font-bold bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-full border border-white/20 transition-colors">
                    معاينة
                </a>
            </div>

            @if ($errors->any())
                <div class="mx-4 sm:mx-7 mt-5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl text-[13px]" role="alert">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                        <span>يرجى مراجعة البيانات التالية:</span>
                    </div>
                    <ul class="list-disc pr-5 space-y-0.5 text-[12.5px] leading-[1.6]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="registerForm" action="{{ route('register') }}" method="POST" class="p-4 sm:p-7" novalidate>
                @csrf

                <!-- Hidden/Synced Inputs ensuring full Laravel contract -->
                <input type="hidden" name="business_type" id="businessTypeInput" value="{{ $selectedActivityValue }}">
                <input type="hidden" name="theme" id="themeSelect" value="{{ $selectedThemeValue }}">

                <!-- ==================== STEP 1: ACTIVITY SELECTION ==================== -->
                <section id="stepPanel1" class="step-panel space-y-5" data-step="1">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-[19px] sm:text-[22px] font-extrabold text-refak-navy leading-[1.35]">ما هو مجال مشروعك أو نشاطك؟</h2>
                            <p class="text-[13px] text-refak-muted mt-1 leading-[1.6]">سنختار لك الأقسام والقالب الافتراضي الأنسب لنشاطك تلقائياً.</p>
                        </div>
                        <span class="text-[12px] font-bold text-refak-purple bg-refak-purpleSoft px-3 py-1 rounded-full">الخطوة 1 من 3</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3" role="radiogroup" aria-label="اختر نوع النشاط">
                        @foreach($activities as $aKey => $a)
                            @php
                                $meta = $activityMeta[$aKey] ?? ['desc' => 'تهيئة جاهزة لنشاطك', 'badge' => 'نشاط', 'icon' => 'M12 5v14M5 12h14'];
                                $isSelected = $selectedActivityValue === $aKey;
                            @endphp
                            <button
                                type="button"
                                value="{{ $aKey }}"
                                onclick="selectActivity('{{ $aKey }}')"
                                data-activity-card="{{ $aKey }}"
                                aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                                class="activity-card relative text-right rounded-2xl border border-[#DCE5F0] bg-white hover:border-refak-orange/60 hover:bg-[#FFFBF7] p-3 sm:p-3.5 transition-all duration-200 flex flex-col justify-between gap-2.5 group focus:outline-none focus:ring-2 focus:ring-refak-orange/40">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-refak-surface group-hover:bg-refak-orange/10 flex items-center justify-center text-refak-purple transition-colors shrink-0">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $meta['icon'] }}"/>
                                        </svg>
                                    </div>
                                    <span class="activity-check w-5 h-5 rounded-full border border-[#CBD5E1] flex items-center justify-center transition-all {{ $isSelected ? 'bg-refak-orange border-refak-orange text-white' : 'bg-white text-transparent' }}">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-[13.5px] sm:text-[14px] font-bold text-refak-navy leading-[1.35]">{{ $a['name'] }}</div>
                                    <div class="text-[11px] text-refak-muted leading-[1.45] mt-0.5 line-clamp-2">{{ $meta['desc'] }}</div>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <!-- Custom Activity Name (shown when 'other' selected) -->
                    <div id="otherActivityContainer" class="{{ $selectedActivityValue === 'other' ? '' : 'hidden' }} bg-refak-purpleSoft/55 border border-refak-purple/20 rounded-2xl p-4 transition-all">
                        <label for="customActivityInput" class="block text-[13px] font-bold text-refak-navy mb-2">
                            اكتب اسم نشاطك المخصص <span class="text-refak-orange">*</span>
                        </label>
                        <input
                            type="text"
                            id="customActivityInput"
                            name="custom_activity_name"
                            value="{{ old('custom_activity_name') }}"
                            placeholder="مثال: مكتب هندسي، مغسلة سيارات، مركز تدريب..."
                            class="w-full px-4 py-3 bg-white border border-[#D4DFEC] rounded-xl text-[14px] text-refak-navy focus:outline-none focus:border-refak-purple focus:ring-4 focus:ring-refak-purple/10 transition-all">
                        <p id="customActivityError" class="hidden text-[12px] text-rose-600 font-semibold mt-1.5">يرجى كتابة اسم نشاطك المخصص للمتابعة.</p>
                    </div>

                    <div class="pt-2 flex items-center justify-between gap-3">
                        <div class="text-[12px] text-refak-muted hidden sm:flex items-center gap-1.5">
                            <span class="font-semibold text-refak-navy">القالب المقترح:</span>
                            <span id="step1SuggestedTheme" class="font-bold text-refak-purple">{{ $themes[$selectedThemeValue]['name'] ?? '' }}</span>
                        </div>
                        <button type="button" onclick="validateStepAndNext(1)" class="w-full sm:w-auto sm:mr-auto inline-flex items-center justify-center gap-2 bg-refak-orange hover:bg-refak-orangeHover text-white font-bold text-[15px] px-7 py-3.5 rounded-full shadow-[0_14px_30px_-10px_rgba(253,105,3,0.6)] transition-all hover:-translate-y-0.5 active:translate-y-0">
                            <span>التالي: اختيار التصميم</span>
                            <svg class="w-4 h-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                    </div>
                </section>

                <!-- ==================== STEP 2: THEME SELECTION ==================== -->
                <section id="stepPanel2" class="step-panel hidden space-y-5" data-step="2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-[19px] sm:text-[22px] font-extrabold text-refak-navy leading-[1.35]">اختر تصميم واجهة موقعك</h2>
                            <p class="text-[13px] text-refak-muted mt-1 leading-[1.6]">تم ترشيح التصميم المتوافق مع نشاطك، ويمكنك اختيار أي تصميم آخر أو معاينته مباشرة.</p>
                        </div>
                        <span class="text-[12px] font-bold text-refak-purple bg-refak-purpleSoft px-3 py-1 rounded-full">الخطوة 2 من 3</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[470px] overflow-y-auto pl-1 pr-0.5 py-0.5">
                        @foreach($themes as $tKey => $t)
                            @php
                                $isThemeSelected = $selectedThemeValue === $tKey;
                                $thumb = $themeImages[$tKey] ?? '/images/refak/73e249da17418b02.png';
                                $isRecommended = ($activities[$selectedActivityValue]['default_theme'] ?? '') === $tKey;
                            @endphp
                            <div
                                data-theme-card="{{ $tKey }}"
                                aria-pressed="{{ $isThemeSelected ? 'true' : 'false' }}"
                                onclick="selectTheme('{{ $tKey }}')"
                                class="theme-card cursor-pointer rounded-2xl border border-[#DCE5F0] bg-white hover:border-refak-purple/50 p-3 transition-all duration-200 flex flex-col gap-2.5 group">
                                <div class="relative rounded-xl overflow-hidden bg-refak-surface border border-refak-border aspect-[16/10]">
                                    <img src="{{ $thumb }}" alt="{{ $t['name'] }}" loading="lazy" class="w-full h-full object-cover object-top transition-transform duration-300 group-hover:scale-[1.03]">
                                    <span
                                        data-recommended-badge="{{ $tKey }}"
                                        class="{{ $isRecommended ? '' : 'hidden' }} absolute top-2 right-2 bg-refak-orange text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow">
                                        مُرشّح لنشاطك
                                    </span>
                                    <span class="theme-check absolute top-2 left-2 w-6 h-6 rounded-full flex items-center justify-center shadow-sm transition-all {{ $isThemeSelected ? 'bg-refak-purple text-white scale-100' : 'bg-white/90 text-transparent scale-90' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-0.5">
                                    <div class="min-w-0">
                                        <div class="text-[13.5px] font-bold text-refak-navy truncate">{{ $t['name'] }}</div>
                                        <div class="text-[11px] text-refak-muted truncate">{{ $t['category'] }}</div>
                                    </div>
                                    <a
                                        href="/site/{{ $tKey }}-demo"
                                        target="_blank"
                                        onclick="event.stopPropagation();"
                                        class="shrink-0 inline-flex items-center gap-1 text-[11px] font-bold text-refak-purple hover:text-refak-orange bg-refak-purpleSoft/70 hover:bg-refak-orange/10 px-2.5 py-1.5 rounded-full transition-colors">
                                        <span>معاينة</span>
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-2 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                        <button type="button" onclick="goToStep(1)" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-[#D4DFEC] bg-white hover:bg-refak-surface text-refak-navy font-bold text-[14px] px-5 py-3 rounded-full transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                            <span>رجوع للنشاط</span>
                        </button>
                        <button type="button" onclick="validateStepAndNext(2)" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-refak-orange hover:bg-refak-orangeHover text-white font-bold text-[15px] px-7 py-3.5 rounded-full shadow-[0_14px_30px_-10px_rgba(253,105,3,0.6)] transition-all hover:-translate-y-0.5 active:translate-y-0">
                            <span>التالي: بيانات الإطلاق</span>
                            <svg class="w-4 h-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                    </div>
                </section>

                <!-- ==================== STEP 3: BUSINESS & ACCOUNT DETAILS ==================== -->
                <section id="stepPanel3" class="step-panel hidden space-y-4" data-step="3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-[19px] sm:text-[22px] font-extrabold text-refak-navy leading-[1.35]">أكمل بياناتك لإطلاق الموقع</h2>
                            <p class="text-[13px] text-refak-muted mt-1 leading-[1.6]">فور الإرسال سيتم إنشاء موقعك والدخول مباشرة للوحة التحكم.</p>
                        </div>
                        <span class="text-[12px] font-bold text-refak-purple bg-refak-purpleSoft px-3 py-1 rounded-full">الخطوة 3 من 3</span>
                    </div>

                    <div id="step3InlineAlert" class="hidden bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-2xl text-[12.5px] font-semibold"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="businessNameInput" class="block text-[13px] font-bold text-refak-navy mb-1.5">
                                <span id="businessNameLabel">اسم النشاط / المشروع</span> <span class="text-refak-orange">*</span>
                            </label>
                            <input
                                type="text"
                                id="businessNameInput"
                                name="business_name"
                                value="{{ old('business_name') }}"
                                required
                                placeholder="مثال: مطعم مذاق الشرق"
                                oninput="onBusinessNameInput(this.value)"
                                class="w-full px-4 py-3 bg-[#FAFBFD] border border-[#D4DFEC] rounded-2xl text-[14px] text-refak-navy placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-refak-purple focus:ring-4 focus:ring-refak-purple/10 transition-all">
                        </div>

                        <div>
                            <label for="ownerNameInput" class="block text-[13px] font-bold text-refak-navy mb-1.5">
                                اسمك الكامل <span class="text-refak-orange">*</span>
                            </label>
                            <input
                                type="text"
                                id="ownerNameInput"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="الاسم المسؤول عن الحساب"
                                class="w-full px-4 py-3 bg-[#FAFBFD] border border-[#D4DFEC] rounded-2xl text-[14px] text-refak-navy placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-refak-purple focus:ring-4 focus:ring-refak-purple/10 transition-all">
                        </div>

                        <div>
                            <label for="phoneInput" class="block text-[13px] font-bold text-refak-navy mb-1.5">
                                رقم الواتساب <span class="text-refak-orange">*</span>
                            </label>
                            <input
                                type="tel"
                                id="phoneInput"
                                name="phone"
                                value="{{ old('phone') }}"
                                required
                                dir="ltr"
                                placeholder="05XXXXXXXX"
                                class="w-full px-4 py-3 bg-[#FAFBFD] border border-[#D4DFEC] rounded-2xl text-[14px] text-left text-refak-navy placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-refak-purple focus:ring-4 focus:ring-refak-purple/10 transition-all">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="emailInput" class="block text-[13px] font-bold text-refak-navy mb-1.5">
                                البريد الإلكتروني <span class="text-refak-orange">*</span>
                            </label>
                            <input
                                type="email"
                                id="emailInput"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                dir="ltr"
                                placeholder="name@company.com"
                                class="w-full px-4 py-3 bg-[#FAFBFD] border border-[#D4DFEC] rounded-2xl text-[14px] text-left text-refak-navy placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-refak-purple focus:ring-4 focus:ring-refak-purple/10 transition-all">
                        </div>

                        <!-- Subdomain Live Preview Field -->
                        <div class="sm:col-span-2">
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="subdomainInput" class="text-[13px] font-bold text-refak-navy">
                                    رابط الموقع الفرعي
                                </label>
                                <span class="text-[11px] font-medium text-refak-muted">اختياري — يُنشأ تلقائياً إن تُرك فارغاً</span>
                            </div>
                            <div dir="ltr" class="flex items-stretch rounded-2xl border border-[#D4DFEC] bg-[#FAFBFD] focus-within:bg-white focus-within:border-refak-purple focus-within:ring-4 focus-within:ring-refak-purple/10 overflow-hidden transition-all">
                                <span class="inline-flex items-center px-3 sm:px-3.5 text-[12px] font-bold text-refak-purple bg-refak-purpleSoft/60 border-r border-[#D4DFEC] select-none">.{{ $mainDomain }}</span>
                                <input
                                    type="text"
                                    id="subdomainInput"
                                    name="subdomain"
                                    value="{{ old('subdomain') }}"
                                    placeholder="my-brand"
                                    oninput="onSubdomainInput(this.value)"
                                    class="w-full px-3.5 py-3 bg-transparent text-[14px] font-semibold text-refak-navy placeholder:text-slate-400 focus:outline-none text-left">
                            </div>
                            <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[11.5px]">
                                <span id="subdomainCheckBadge" class="font-semibold text-refak-muted">سيتم توليد رابط تلقائياً إذا تُرك فارغاً</span>
                                <span dir="ltr" id="subdomainLiveUrl" class="font-bold text-refak-purple bg-refak-surface border border-refak-border px-2.5 py-0.5 rounded-full truncate max-w-[70%]">
                                    https://{{ old('subdomain') ?: 'your-site' }}.{{ $mainDomain }}
                                </span>
                            </div>
                        </div>

                        <!-- Password & Strength -->
                        <div>
                            <label for="regPassword" class="block text-[13px] font-bold text-refak-navy mb-1.5">
                                كلمة المرور <span class="text-refak-orange">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="regPassword"
                                    name="password"
                                    required
                                    minlength="6"
                                    dir="ltr"
                                    placeholder="••••••••"
                                    oninput="evaluatePasswords()"
                                    class="w-full pl-11 pr-4 py-3 bg-[#FAFBFD] border border-[#D4DFEC] rounded-2xl text-[14px] text-left text-refak-navy placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-refak-purple focus:ring-4 focus:ring-refak-purple/10 transition-all">
                                <button type="button" onclick="togglePasswordVisibility('regPassword', 'eyeOpen1', 'eyeClosed1')" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-refak-purple p-1 transition-colors" aria-label="إظهار أو إخفاء كلمة المرور">
                                    <svg id="eyeOpen1" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="eyeClosed1" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-2 flex items-center gap-2">
                                <div class="flex-1 grid grid-cols-3 gap-1 h-1.5">
                                    <span id="pwBar1" class="rounded-full bg-slate-200 transition-colors"></span>
                                    <span id="pwBar2" class="rounded-full bg-slate-200 transition-colors"></span>
                                    <span id="pwBar3" class="rounded-full bg-slate-200 transition-colors"></span>
                                </div>
                                <span id="pwStrengthText" class="text-[11px] font-semibold text-refak-muted">6 أحرف على الأقل</span>
                            </div>
                        </div>

                        <div>
                            <label for="regPasswordConfirm" class="block text-[13px] font-bold text-refak-navy mb-1.5">
                                تأكيد كلمة المرور <span class="text-refak-orange">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="regPasswordConfirm"
                                    name="password_confirmation"
                                    required
                                    minlength="6"
                                    dir="ltr"
                                    placeholder="••••••••"
                                    oninput="evaluatePasswords()"
                                    class="w-full pl-11 pr-4 py-3 bg-[#FAFBFD] border border-[#D4DFEC] rounded-2xl text-[14px] text-left text-refak-navy placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-refak-purple focus:ring-4 focus:ring-refak-purple/10 transition-all">
                                <button type="button" onclick="togglePasswordVisibility('regPasswordConfirm', 'eyeOpen2', 'eyeClosed2')" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-refak-purple p-1 transition-colors" aria-label="إظهار أو إخفاء تأكيد كلمة المرور">
                                    <svg id="eyeOpen2" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="eyeClosed2" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                            <div id="pwMatchStatus" class="mt-2 text-[11px] font-semibold text-refak-muted min-h-[16px]"></div>
                        </div>
                    </div>

                    <div class="pt-3 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                        <button type="button" onclick="goToStep(2)" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-[#D4DFEC] bg-white hover:bg-refak-surface text-refak-navy font-bold text-[14px] px-5 py-3.5 rounded-full transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                            <span>تعديل التصميم</span>
                        </button>

                        <button id="submitRegisterBtn" type="submit" class="w-full sm:flex-1 inline-flex items-center justify-center gap-2.5 bg-refak-orange hover:bg-refak-orangeHover text-white font-bold text-[16px] px-8 py-4 rounded-full shadow-[0_18px_36px_-12px_rgba(253,105,3,0.7)] transition-all hover:-translate-y-0.5 active:translate-y-0">
                            <span>إنشاء الموقع والانتقال للوحة التحكم</span>
                            <svg class="w-5 h-5 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                    </div>
                </section>
            </form>

            <!-- Card Footer -->
            <div class="border-t border-refak-border bg-[#FAFBFD] px-5 sm:px-7 py-4 flex flex-wrap items-center justify-between gap-2 text-[13px] text-refak-muted">
                <span>لديك حساب مسبق في رِفاك؟</span>
                <a href="{{ route('login') }}" class="font-bold text-refak-purple hover:text-refak-orange transition-colors">
                    تسجيل الدخول إلى موقعك ←
                </a>
            </div>
        </div>

        <!-- Left Column: Sticky Live Preview & Trust Showcase -->
        <aside class="lg:col-span-5 xl:col-span-5 lg:sticky lg:top-6 space-y-5">
            <div class="refak-preview-panel rounded-[28px] p-5 sm:p-6 text-white relative overflow-hidden">
                <!-- Subtle Rotating Geometric Accent (from Refak design system) -->
                <img src="/images/refak/2ff4585f73f71e45.png" alt="" class="refak-ring-spin pointer-events-none select-none w-56 h-56 opacity-20 absolute -top-20 -left-20">

                <div class="relative z-10 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 bg-white/10 border border-white/15 px-3 py-1 rounded-full text-[11.5px] font-bold">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>معاينة فورية لإعداداتك</span>
                        </span>
                        <span id="previewActivityBadge" class="text-[11.5px] font-bold bg-refak-orange text-white px-3 py-1 rounded-full">
                            {{ $activities[$selectedActivityValue]['name'] ?? 'مطعم' }}
                        </span>
                    </div>

                    <!-- Browser Frame Live Mockup -->
                    <div class="rounded-2xl bg-[#0D0628] border border-white/15 overflow-hidden shadow-2xl">
                        <div class="bg-[#180E3C] px-3.5 py-2.5 flex items-center justify-between gap-2 border-b border-white/10">
                            <div class="flex items-center gap-1.5 shrink-0">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-400/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-300/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400/80"></span>
                            </div>
                            <div dir="ltr" id="previewBrowserUrl" class="bg-white/10 text-white/90 text-[11px] font-semibold px-3 py-1 rounded-full truncate max-w-[230px]">
                                {{ old('subdomain') ?: 'your-site' }}.{{ $mainDomain }}
                            </div>
                        </div>

                        <div class="relative aspect-[16/10] bg-slate-900 overflow-hidden">
                            <img
                                id="previewThemeScreenshot"
                                src="{{ $themeImages[$selectedThemeValue] ?? '/images/refak/73e249da17418b02.png' }}"
                                alt="معاينة تصميم الموقع"
                                class="w-full h-full object-cover object-top transition-all duration-300">
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#01003A] via-[#01003A]/85 to-transparent p-4">
                                <div class="flex items-end justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="text-[11px] text-white/70">اسم الموقع المباشر</div>
                                        <div id="previewBusinessName" class="text-[16px] font-extrabold text-white truncate">
                                            {{ old('business_name') ?: ($activities[$selectedActivityValue]['name'] ?? 'موقعك الجديد') }}
                                        </div>
                                    </div>
                                    <a id="previewThemeDemoBtn" href="/site/{{ $selectedThemeValue }}-demo" target="_blank" class="shrink-0 bg-white text-refak-navy hover:bg-refak-orange hover:text-white text-[11.5px] font-bold px-3.5 py-1.5 rounded-full transition-colors">
                                        فتح المعاينة ↗
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Starter Kit Summary -->
                    <div class="bg-white/10 border border-white/15 rounded-2xl p-4 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[12.5px] font-bold text-white">ما سيتم تجهيزه لك تلقائياً</span>
                            <span id="previewThemeLabel" class="text-[11.5px] font-semibold text-amber-200">{{ $themes[$selectedThemeValue]['name'] ?? '' }}</span>
                        </div>
                        <ul id="previewFeaturesList" class="space-y-1.5 text-[12px] text-white/85"></ul>
                    </div>

                    <!-- Refak Core Guarantees (Reusing official icons) -->
                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <div class="bg-white/8 border border-white/10 rounded-2xl p-2.5 text-center">
                            <img src="/images/refak/cce48a12af8adaf3.svg" alt="" class="w-6 h-6 mx-auto mb-1.5">
                            <div class="text-[11px] font-bold text-white">دفع لمرة واحدة</div>
                        </div>
                        <div class="bg-white/8 border border-white/10 rounded-2xl p-2.5 text-center">
                            <img src="/images/refak/620afe0b6660a371.svg" alt="" class="w-6 h-6 mx-auto mb-1.5">
                            <div class="text-[11px] font-bold text-white">طلبات واتساب</div>
                        </div>
                        <div class="bg-white/8 border border-white/10 rounded-2xl p-2.5 text-center">
                            <img src="/images/refak/d96ddfb9d6efec94.svg" alt="" class="w-6 h-6 mx-auto mb-1.5">
                            <div class="text-[11px] font-bold text-white">نطاق و SSL</div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</main>

<script>
const activitiesMap = @json($activities);
const themesMap = @json($themes);
const themeImagesMap = @json($themeImages);
const mainDomain = @json($mainDomain);

const activityPresets = {
    restaurant: { label: 'اسم المطعم أو الكافيه', placeholder: 'مثال: مطعم مذاق الشرق', features: ['منيو تفاعلي بالأصناف والأسعار', 'استلام الطلبات مباشرة على واتساب', 'تصميم متوافق مع الجوال والأجهزة'] },
    realestate: { label: 'اسم المكتب أو الشركة العقارية', placeholder: 'مثال: دار الإعمار العقارية', features: ['معرض العقارات والوحدات الجاهزة', 'نموذج طلب معاينة وحجز فوري', 'عرض المواقع والمزايا بشكل مرتب'] },
    law: { label: 'اسم مكتب المحاماة', placeholder: 'مثال: مكتب العدالة للمحاماة', features: ['عرض التخصصات والخدمات القانونية', 'حجز مواعيد الاستشارات بسهولة', 'واجهة رسمية تعزز الثقة'] },
    beauty: { label: 'اسم الصالون أو مركز التجميل', placeholder: 'مثال: لمسة جمال للتجميل', features: ['قائمة الخدمات والباقات والأسعار', 'تأكيد الحجوزات عبر واتساب', 'عرض الصور بأسلوب أنيق'] },
    medical: { label: 'اسم العيادة أو المركز الطبي', placeholder: 'مثال: عيادات الشفاء التخصصية', features: ['صفحة التخصصات والفريق الطبي', 'استقبال حجوزات المواعيد بسرعة', 'عرض ساعات العمل والموقع'] },
    fitness: { label: 'اسم النادي أو الأكاديمية الرياضية', placeholder: 'مثال: نادي القوة الرياضي', features: ['باقات العضوية والتدريب الشخصي', 'جدول البرامج والاشتراكات', 'ربط مباشر مع خدمة العملاء'] },
    corporate: { label: 'اسم الشركة أو المؤسسة', placeholder: 'مثال: رؤية الخليج للحلول المتكاملة', features: ['تعريف الشركة والخدمات والأعمال', 'استقبال طلبات عروض الأسعار', 'ملف مؤسسي أنيق وسريع'] },
    tech: { label: 'اسم المشروع أو الشركة التقنية', placeholder: 'مثال: سحابة للحلول الرقمية', features: ['عرض المنتجات والأنظمة الرقمية', 'طلبات تجربة وعروض مخصصة', 'واجهة حديثة سريعة الاستجابة'] },
    portfolio: { label: 'اسمك أو اسم الاستوديو', placeholder: 'مثال: استوديو أفق للتصميم', features: ['معرض أعمال بصري عالي الدقة', 'استقبال طلبات المشاريع الجديدة', 'روابط حسابات التواصل والسيرة'] },
    services: { label: 'اسم مركز أو شركة الخدمات', placeholder: 'مثال: الصيانة الذكية للمنازل', features: ['قائمة الخدمات المنزلية والفنية', 'طلبات زيارة ومعاينة فورية', 'ثقة وتواصل أسرع مع العملاء'] },
    retail: { label: 'اسم المتجر', placeholder: 'مثال: متجر الأصالة التجاري', features: ['عرض المنتجات والتصنيفات بوضوح', 'سلة ورسالة طلب مرتبة لواتساب', 'إدارة سهلة من لوحة التحكم'] },
    other: { label: 'اسم النشاط أو المشروع', placeholder: 'مثال: مشروع النخبة', features: ['أقسام مرنة قابلة للتعديل الكامل', 'نموذج تواصل وطلبات عبر واتساب', 'إطلاق فوري مع نطاق فرعي جاهز'] },
};

let currentStep = {{ $initialStep }};
let selectedActivity = @json($selectedActivityValue);
let selectedTheme = @json($selectedThemeValue);
let subdomainManuallyEdited = {{ old('subdomain') ? 'true' : 'false' }};

function goToStep(step) {
    currentStep = Math.max(1, Math.min(3, step));

    document.querySelectorAll('.step-panel').forEach((panel) => {
        panel.classList.toggle('hidden', Number(panel.dataset.step) !== currentStep);
    });

    document.querySelectorAll('.step-tab').forEach((tab) => {
        const s = Number(tab.dataset.stepTab);
        const badge = tab.querySelector('.step-badge');
        const title = tab.querySelector('.step-title');

        tab.classList.remove('border-refak-orange', 'bg-[#FFF8F2]', 'border-refak-purple/30', 'bg-refak-purpleSoft/45', 'border-[#DCE5F0]', 'bg-white');
        badge.classList.remove('bg-refak-orange', 'text-white', 'bg-emerald-500', 'bg-[#E9EEF6]', 'text-refak-muted');
        title.classList.remove('text-refak-navy', 'text-refak-purple', 'text-refak-muted');

        if (s === currentStep) {
            tab.classList.add('border-refak-orange', 'bg-[#FFF8F2]');
            badge.classList.add('bg-refak-orange', 'text-white');
            title.classList.add('text-refak-navy');
        } else if (s < currentStep) {
            tab.classList.add('border-refak-purple/30', 'bg-refak-purpleSoft/45');
            badge.classList.add('bg-emerald-500', 'text-white');
            title.classList.add('text-refak-purple');
        } else {
            tab.classList.add('border-[#DCE5F0]', 'bg-white');
            badge.classList.add('bg-[#E9EEF6]', 'text-refak-muted');
            title.classList.add('text-refak-muted');
        }
    });

    const progressMap = { 1: '33.33%', 2: '66.66%', 3: '100%' };
    document.getElementById('wizardProgressBar').style.width = progressMap[currentStep];
}

function validateStepAndNext(step) {
    if (step === 1 && selectedActivity === 'other') {
        const customInput = document.getElementById('customActivityInput');
        const err = document.getElementById('customActivityError');
        if (!customInput.value.trim()) {
            err.classList.remove('hidden');
            customInput.focus();
            return;
        }
        err.classList.add('hidden');
    }
    goToStep(step + 1);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function selectActivity(key) {
    selectedActivity = key;
    document.getElementById('businessTypeInput').value = key;

    document.querySelectorAll('.activity-card').forEach((card) => {
        const active = card.dataset.activityCard === key;
        card.setAttribute('aria-pressed', active ? 'true' : 'false');
        const check = card.querySelector('.activity-check');
        if (active) {
            check.classList.add('bg-refak-orange', 'border-refak-orange', 'text-white');
            check.classList.remove('bg-white', 'text-transparent');
        } else {
            check.classList.remove('bg-refak-orange', 'border-refak-orange', 'text-white');
            check.classList.add('bg-white', 'text-transparent');
        }
    });

    const otherContainer = document.getElementById('otherActivityContainer');
    const customInput = document.getElementById('customActivityInput');
    if (key === 'other') {
        otherContainer.classList.remove('hidden');
        customInput.required = true;
    } else {
        otherContainer.classList.add('hidden');
        customInput.required = false;
        document.getElementById('customActivityError').classList.add('hidden');
    }

    const defaultTheme = (activitiesMap[key] && activitiesMap[key].default_theme) ? activitiesMap[key].default_theme : 'corporate';
    if (themesMap[defaultTheme]) {
        selectTheme(defaultTheme);
    }

    document.querySelectorAll('[data-recommended-badge]').forEach((badge) => {
        badge.classList.toggle('hidden', badge.dataset.recommendedBadge !== defaultTheme);
    });

    updatePreviewPanel();
}

function selectTheme(key) {
    selectedTheme = key;
    document.getElementById('themeSelect').value = key;

    document.querySelectorAll('.theme-card').forEach((card) => {
        const active = card.dataset.themeCard === key;
        card.setAttribute('aria-pressed', active ? 'true' : 'false');
        const check = card.querySelector('.theme-check');
        if (active) {
            check.classList.add('bg-refak-purple', 'text-white', 'scale-100');
            check.classList.remove('bg-white/90', 'text-transparent', 'scale-90');
        } else {
            check.classList.remove('bg-refak-purple', 'text-white', 'scale-100');
            check.classList.add('bg-white/90', 'text-transparent', 'scale-90');
        }
    });

    updatePreviewPanel();
}

function onBusinessNameInput(val) {
    const cleanText = val.trim();
    const activityFallback = (activitiesMap[selectedActivity] && activitiesMap[selectedActivity].name) ? activitiesMap[selectedActivity].name : 'موقعك الجديد';
    document.getElementById('previewBusinessName').textContent = cleanText || activityFallback;

    if (!subdomainManuallyEdited) {
        const asciiSlug = cleanText
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        if (asciiSlug.length >= 2) {
            updateSubdomainDisplay(asciiSlug);
        } else {
            updateSubdomainDisplay('your-site');
        }
    }
}

let subdomainCheckTimer = null;
let subdomainIsAvailable = true;

function onSubdomainInput(val) {
    const normalized = val.toLowerCase().replace(/[^a-z0-9-]/g, '');
    const subInput = document.getElementById('subdomainInput');
    if (subInput.value !== normalized) {
        subInput.value = normalized;
    }
    subdomainManuallyEdited = normalized.length > 0;
    updateSubdomainDisplay(normalized || 'your-site');

    const badge = document.getElementById('subdomainCheckBadge');
    clearTimeout(subdomainCheckTimer);
    if (!normalized) {
        subdomainIsAvailable = true;
        if (badge) {
            badge.innerHTML = 'سيتم توليد رابط تلقائياً إذا تُرك فارغاً';
            badge.className = 'font-semibold text-refak-muted';
        }
        return;
    }

    if (badge) {
        badge.textContent = 'جاري التحقق من توفر الرابط...';
        badge.className = 'font-semibold text-refak-muted';
    }

    subdomainCheckTimer = setTimeout(async () => {
        try {
            const res = await fetch(`{{ route('api.check-subdomain') }}?subdomain=${encodeURIComponent(normalized)}`);
            const data = await res.json();
            subdomainIsAvailable = !!data.available;
            if (badge) {
                if (data.available) {
                    badge.textContent = data.message || 'الرابط متاح للحجز الفوري ✓';
                    badge.className = 'font-bold text-emerald-700';
                } else {
                    const sugHtml = data.suggestion
                        ? ` <button type="button" onclick="applySuggestedSubdomain('${data.suggestion}')" class="underline text-refak-purple mr-1">جرب ${data.suggestion}</button>`
                        : '';
                    badge.innerHTML = `<span class="text-rose-600 font-bold">${data.message || 'الرابط غير متاح'}</span>${sugHtml}`;
                }
            }
        } catch (err) {
            subdomainIsAvailable = true;
        }
    }, 320);
}

function applySuggestedSubdomain(suggestion) {
    const subInput = document.getElementById('subdomainInput');
    if (subInput) {
        subInput.value = suggestion;
        onSubdomainInput(suggestion);
    }
}

function updateSubdomainDisplay(slug) {
    const fullUrl = slug + '.' + mainDomain;
    document.getElementById('subdomainLiveUrl').textContent = 'https://' + fullUrl;
    document.getElementById('previewBrowserUrl').textContent = fullUrl;
}

function updatePreviewPanel() {
    const activityName = (activitiesMap[selectedActivity] && activitiesMap[selectedActivity].name) ? activitiesMap[selectedActivity].name : 'نشاطك';
    const themeName = (themesMap[selectedTheme] && themesMap[selectedTheme].name) ? themesMap[selectedTheme].name : 'القالب المختار';
    const themeImg = themeImagesMap[selectedTheme] || '/images/refak/73e249da17418b02.png';
    const preset = activityPresets[selectedActivity] || activityPresets.other;

    document.getElementById('previewActivityBadge').textContent = activityName;
    document.getElementById('previewThemeLabel').textContent = themeName;
    document.getElementById('step1SuggestedTheme').textContent = themeName;
    document.getElementById('previewThemeScreenshot').src = themeImg;
    document.getElementById('previewThemeDemoBtn').href = '/site/' + selectedTheme + '-demo';

    document.getElementById('mobilePreviewThumb').src = themeImg;
    document.getElementById('mobilePreviewActivity').textContent = activityName;
    document.getElementById('mobilePreviewTheme').textContent = themeName;
    document.getElementById('mobileLiveDemoLink').href = '/site/' + selectedTheme + '-demo';

    document.getElementById('businessNameLabel').textContent = preset.label;
    const bizInput = document.getElementById('businessNameInput');
    bizInput.placeholder = preset.placeholder;
    if (!bizInput.value.trim()) {
        document.getElementById('previewBusinessName').textContent = activityName;
    }

    const list = document.getElementById('previewFeaturesList');
    list.innerHTML = preset.features.map((feat) => `
        <li class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>${feat}</span>
        </li>
    `).join('');
}

function togglePasswordVisibility(inputId, openId, closedId) {
    const input = document.getElementById(inputId);
    const eyeOpen = document.getElementById(openId);
    const eyeClosed = document.getElementById(closedId);

    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        input.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
}

function evaluatePasswords() {
    const pw = document.getElementById('regPassword').value;
    const confirmPw = document.getElementById('regPasswordConfirm').value;

    const bar1 = document.getElementById('pwBar1');
    const bar2 = document.getElementById('pwBar2');
    const bar3 = document.getElementById('pwBar3');
    const strengthText = document.getElementById('pwStrengthText');

    [bar1, bar2, bar3].forEach((b) => b.className = 'rounded-full bg-slate-200 transition-colors');

    if (pw.length === 0) {
        strengthText.textContent = '6 أحرف على الأقل';
        strengthText.className = 'text-[11px] font-semibold text-refak-muted';
    } else if (pw.length < 6) {
        bar1.className = 'rounded-full bg-rose-500 transition-colors';
        strengthText.textContent = 'قصيرة جداً';
        strengthText.className = 'text-[11px] font-bold text-rose-600';
    } else {
        let score = 1;
        if (pw.length >= 8) score++;
        if (/[A-Za-z]/.test(pw) && /[0-9]/.test(pw)) score++;

        if (score === 1) {
            bar1.className = 'rounded-full bg-amber-400 transition-colors';
            strengthText.textContent = 'مقبولة';
            strengthText.className = 'text-[11px] font-bold text-amber-600';
        } else if (score === 2) {
            bar1.className = 'rounded-full bg-emerald-400 transition-colors';
            bar2.className = 'rounded-full bg-emerald-400 transition-colors';
            strengthText.textContent = 'جيدة';
            strengthText.className = 'text-[11px] font-bold text-emerald-600';
        } else {
            bar1.className = 'rounded-full bg-emerald-500 transition-colors';
            bar2.className = 'rounded-full bg-emerald-500 transition-colors';
            bar3.className = 'rounded-full bg-emerald-500 transition-colors';
            strengthText.textContent = 'قوية';
            strengthText.className = 'text-[11px] font-bold text-emerald-600';
        }
    }

    const matchStatus = document.getElementById('pwMatchStatus');
    if (!confirmPw) {
        matchStatus.textContent = '';
        matchStatus.className = 'mt-2 text-[11px] font-semibold text-refak-muted min-h-[16px]';
    } else if (pw === confirmPw) {
        matchStatus.textContent = 'كلمة المرور متطابقة ✓';
        matchStatus.className = 'mt-2 text-[11px] font-bold text-emerald-600 min-h-[16px]';
    } else {
        matchStatus.textContent = 'كلمة المرور غير متطابقة';
        matchStatus.className = 'mt-2 text-[11px] font-bold text-rose-600 min-h-[16px]';
    }
}

document.getElementById('registerForm').addEventListener('submit', function(e) {
    const alertBox = document.getElementById('step3InlineAlert');
    alertBox.classList.add('hidden');

    if (selectedActivity === 'other') {
        const customInput = document.getElementById('customActivityInput');
        if (!customInput.value.trim()) {
            e.preventDefault();
            goToStep(1);
            document.getElementById('customActivityError').classList.remove('hidden');
            customInput.focus();
            return;
        }
    }

    const requiredFields = [
        { id: 'businessNameInput', msg: 'يرجى إدخال اسم النشاط أو المشروع.' },
        { id: 'ownerNameInput', msg: 'يرجى إدخال اسمك الكامل.' },
        { id: 'phoneInput', msg: 'يرجى إدخال رقم الواتساب.' },
        { id: 'emailInput', msg: 'يرجى إدخال بريد إلكتروني صحيح.' },
    ];

    for (const f of requiredFields) {
        const el = document.getElementById(f.id);
        if (!el.value.trim() || !el.checkValidity()) {
            e.preventDefault();
            goToStep(3);
            alertBox.textContent = f.msg;
            alertBox.classList.remove('hidden');
            el.focus();
            return;
        }
    }

    const phoneVal = document.getElementById('phoneInput').value.replace(/[^0-9]/g, '');
    if (phoneVal.length < 8 || phoneVal.length > 16) {
        e.preventDefault();
        goToStep(3);
        alertBox.textContent = 'يرجى إدخال رقم واتساب صحيح (من 8 إلى 16 رقماً).';
        alertBox.classList.remove('hidden');
        document.getElementById('phoneInput').focus();
        return;
    }

    if (subdomainManuallyEdited && !subdomainIsAvailable) {
        e.preventDefault();
        goToStep(3);
        alertBox.textContent = 'رابط الموقع الفرعي غير متاح أو محجوز، يرجى اختيار رابط آخر.';
        alertBox.classList.remove('hidden');
        document.getElementById('subdomainInput').focus();
        return;
    }

    const pw = document.getElementById('regPassword');
    const confirmPw = document.getElementById('regPasswordConfirm');
    if (pw.value.length < 6) {
        e.preventDefault();
        goToStep(3);
        alertBox.textContent = 'كلمة المرور يجب أن تتكون من 6 أحرف على الأقل.';
        alertBox.classList.remove('hidden');
        pw.focus();
        return;
    }

    if (pw.value !== confirmPw.value) {
        e.preventDefault();
        goToStep(3);
        alertBox.textContent = 'تأكيد كلمة المرور غير مطابق.';
        alertBox.classList.remove('hidden');
        confirmPw.focus();
        return;
    }

    const submitBtn = document.getElementById('submitRegisterBtn');
    submitBtn.disabled = true;
    submitBtn.classList.add('opacity-80', 'cursor-wait');
    submitBtn.querySelector('span').textContent = 'جاري تجهيز موقعك...';
});

document.addEventListener('DOMContentLoaded', () => {
    selectActivity(selectedActivity);
    selectTheme(selectedTheme);
    goToStep(currentStep);
    const bizVal = document.getElementById('businessNameInput').value;
    if (bizVal) {
        onBusinessNameInput(bizVal);
    }
});
</script>
</body>
</html>
