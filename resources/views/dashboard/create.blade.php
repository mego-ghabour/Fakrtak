@extends('layouts.admin')

@section('title', 'إطلاق موقع جديد')
@section('page_title', 'إطلاق موقع جديد')
@section('page_subtitle', 'خطوات واضحة وسريعة لتدشين متجر أو موقع جديد مع التحقق المباشر من صحة البيانات والرابط.')

@section('breadcrumbs')
    <a href="{{ route('sites.index') }}" class="hover:text-[#39176E] transition">المواقع المنشأة</a>
    <i class="fa-solid fa-chevron-left text-[9px] text-[#64748B]"></i>
    <span class="text-[#01003A] font-bold">إطلاق موقع جديد</span>
@endsection

@section('header_actions')
    <button type="button" onclick="fillDemoData()" class="inline-flex items-center gap-1.5 bg-[#EFE4FF]/70 hover:bg-[#EFE4FF] border border-[#E2CEFF] text-[#39176E] text-xs font-bold px-3.5 h-9 rounded-xl transition">
        <i class="fa-solid fa-wand-magic-sparkles text-[#FD6903]"></i>
        <span>تعبئة بيانات تجريبية</span>
    </button>
    <a href="{{ route('sites.index') }}" class="inline-flex items-center gap-1.5 bg-white hover:bg-[#F6F9FF] border border-[#D4DFEC] text-[#51627A] hover:text-[#01003A] text-xs font-semibold px-3.5 h-9 rounded-xl transition">
        <i class="fa-solid fa-arrow-right"></i>
        <span>رجوع</span>
    </a>
@endsection

@section('content')
@php
    $currentThemeKey = old('theme', $selectedTheme ?? 'corporate');
    $currentTheme = $themes[$currentThemeKey] ?? reset($themes);
    $defaultPrimary = old('primary_color', $currentTheme['primary_color'] ?? '#39176E');
    $defaultSecondary = old('secondary_color', $currentTheme['secondary_color'] ?? '#FD6903');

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

    $hasStep3Err = $errors->hasAny(['phone', 'whatsapp', 'email', 'address', 'working_hours']);
    $hasStep2Err = $errors->hasAny(['tagline', 'hero_badge', 'hero_description', 'cta_text', 'cta_url', 'hero_image', 'hero_image_file', 'logo_file', 'favicon_file', 'primary_color', 'secondary_color']);
    $initialCreateStep = $hasStep3Err ? 3 : ($hasStep2Err ? 2 : 1);
@endphp

@if ($errors->any())
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-900 px-5 py-4 rounded-2xl text-xs space-y-1.5" role="alert">
        <div class="flex items-center gap-2 font-bold text-rose-800">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>يرجى مراجعة الأخطاء التالية قبل إتمام الإطلاق:</span>
        </div>
        <ul class="list-disc pr-5 space-y-0.5 text-[12px]">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Main 3-Step Wizard Form (8 cols) -->
    <div class="lg:col-span-8 bg-white border border-[#E4EEF0] rounded-2xl shadow-[0_14px_40px_-24px_rgba(1,0,58,0.18)] overflow-hidden">
        <!-- Stepper Header -->
        <div class="bg-[#FAFBFD] border-b border-[#E4EEF0] px-4 sm:px-6 py-4">
            <div class="grid grid-cols-3 gap-2 sm:gap-3" role="tablist">
                <button type="button" data-launch-tab="1" onclick="goToLaunchStep(1)" class="launch-tab flex items-center gap-2 px-3 py-2.5 rounded-xl border text-right transition">
                    <span class="launch-badge w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0">1</span>
                    <div class="min-w-0">
                        <span class="launch-title block text-xs font-bold truncate">الهوية والقالب</span>
                        <span class="hidden sm:block text-[11px] text-[#51627A] truncate">المالك والرابط والتصميم</span>
                    </div>
                </button>
                <button type="button" data-launch-tab="2" onclick="goToLaunchStep(2)" class="launch-tab flex items-center gap-2 px-3 py-2.5 rounded-xl border text-right transition">
                    <span class="launch-badge w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0">2</span>
                    <div class="min-w-0">
                        <span class="launch-title block text-xs font-bold truncate">الألوان والشعار</span>
                        <span class="hidden sm:block text-[11px] text-[#51627A] truncate">الهوية البصرية والنصوص</span>
                    </div>
                </button>
                <button type="button" data-launch-tab="3" onclick="goToLaunchStep(3)" class="launch-tab flex items-center gap-2 px-3 py-2.5 rounded-xl border text-right transition">
                    <span class="launch-badge w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0">3</span>
                    <div class="min-w-0">
                        <span class="launch-title block text-xs font-bold truncate">التواصل والإطلاق</span>
                        <span class="hidden sm:block text-[11px] text-[#51627A] truncate">الأرقام والخدمات الأولى</span>
                    </div>
                </button>
            </div>
            <div class="mt-3 h-1.5 bg-[#E4EEF0] rounded-full overflow-hidden">
                <div id="launchProgressBar" class="h-full bg-gradient-to-l from-[#FD6903] to-[#39176E] rounded-full transition-all duration-300" style="width: 33.33%"></div>
            </div>
        </div>

        <form id="adminLaunchForm" action="{{ route('sites.store') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6" novalidate>
            @csrf
            <input type="hidden" name="theme" id="selectedThemeInput" value="{{ $currentThemeKey }}">

            <div id="launchValidationAlert" class="hidden mb-4 bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-xl text-xs font-bold"></div>

            <!-- STEP 1: Identity, Owner, Subdomain & Theme -->
            <section class="launch-panel space-y-5" data-step="1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="business_name" class="block text-xs font-bold text-[#01003A] mb-1.5">
                            اسم النشاط التجاري <span class="text-[#FD6903]">*</span>
                        </label>
                        <input type="text" id="business_name" name="business_name" value="{{ old('business_name') }}" required placeholder="مثال: مطعم ديوانية الأصالة" oninput="syncLaunchPreview()" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A]">
                    </div>

                    <div>
                        <label for="user_id" class="block text-xs font-bold text-[#01003A] mb-1.5">ربط بحساب تاجر (اختياري)</label>
                        <select id="user_id" name="user_id" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3 py-2.5 text-[#01003A]">
                            <option value="">تحت إدارة المنصة مباشرة</option>
                            @foreach($users ?? [] as $u)
                                <option value="{{ $u->id }}" {{ (string) old('user_id') === (string) $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} ({{ $u->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="business_type" class="block text-xs font-bold text-[#01003A] mb-1.5">القطاع / النشاط</label>
                        <select id="business_type" name="business_type" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3 py-2.5 text-[#01003A]">
                            @foreach($activities as $aKey => $aVal)
                                <option value="{{ $aKey }}" {{ old('business_type', $selectedActivity ?? 'corporate') === $aKey ? 'selected' : '' }}>
                                    {{ $aVal['name'] ?? $aKey }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="subdomain" class="text-xs font-bold text-[#01003A]">النطاق الفرعي (Subdomain)</label>
                            <span id="launchSubStatus" class="text-[11px] font-semibold text-[#64748B]">يُنشأ تلقائياً إن تُرك فارغاً</span>
                        </div>
                        <input type="text" id="subdomain" name="subdomain" value="{{ old('subdomain') }}" dir="ltr" placeholder="asala-cafe" oninput="handleLaunchSubdomainInput(this.value)" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A] text-left font-mono">
                    </div>

                    <div>
                        <label for="slug" class="block text-xs font-bold text-[#01003A] mb-1.5">المعرّف المختصر (Slug)</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug') }}" dir="ltr" placeholder="يُطابق النطاق تلقائياً" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A] text-left font-mono">
                    </div>
                </div>

                <!-- Visual Theme Picker -->
                <div class="pt-3 border-t border-[#EFF3F8] space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold text-[#01003A]">اختر قالب التصميم <span class="text-[#FD6903]">*</span></label>
                        <span id="launchSelectedThemeBadge" class="text-[11px] font-bold bg-[#EFE4FF] text-[#39176E] px-2.5 py-1 rounded-full">{{ $currentTheme['name'] ?? '' }}</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-[340px] overflow-y-auto pl-1">
                        @foreach($themes as $tKey => $theme)
                            @php
                                $isSelected = $currentThemeKey === $tKey;
                                $pColor = $theme['primary_color'] ?? '#39176E';
                                $sColor = $theme['secondary_color'] ?? '#FD6903';
                                $thumb = $themeImages[$tKey] ?? '/images/refak/73e249da17418b02.png';
                            @endphp
                            <button type="button"
                                    id="theme-card-{{ $tKey }}"
                                    onclick="selectTheme('{{ $tKey }}', '{{ $pColor }}', '{{ $sColor }}', '{{ addslashes($theme['name']) }}', '{{ $thumb }}')"
                                    class="theme-card text-right rounded-2xl border p-2 transition relative {{ $isSelected ? 'border-[#39176E] bg-[#FAF7FF] ring-2 ring-[#39176E]/20' : 'border-[#E4EEF0] bg-white hover:border-[#39176E]/50' }}">
                                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-[#F6F9FF] mb-2 border border-[#E4EEF0]">
                                    <img src="{{ $thumb }}" alt="{{ $theme['name'] }}" loading="lazy" class="w-full h-full object-cover object-top">
                                </div>
                                <div class="flex items-center justify-between gap-1.5 px-1">
                                    <span class="text-xs font-bold text-[#01003A] truncate">{{ $theme['name'] }}</span>
                                    <span class="w-3 h-3 rounded-full shrink-0 border border-black/10" style="background-color: {{ $pColor }}"></span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 flex justify-end">
                    <button type="button" onclick="nextLaunchStep(1)" class="inline-flex items-center gap-2 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs px-6 py-3 rounded-xl shadow-xs transition">
                        <span>التالي: الألوان والشعار</span>
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    </button>
                </div>
            </section>

            <!-- STEP 2: Colors, Typography & Assets (All Optional with Smart Defaults) -->
            <section class="launch-panel hidden space-y-5" data-step="2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tagline" class="block text-xs font-bold text-[#01003A] mb-1.5">الشعار اللفظي (Tagline)</label>
                        <input type="text" id="tagline" name="tagline" value="{{ old('tagline') }}" placeholder="مثال: جودة وثقة منذ سنوات" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A]">
                    </div>
                    <div>
                        <label for="hero_badge" class="block text-xs font-bold text-[#01003A] mb-1.5">شارة الترحيب (Badge)</label>
                        <input type="text" id="hero_badge" name="hero_badge" value="{{ old('hero_badge') }}" placeholder="مثال: خدمة متميزة على مدار الساعة" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A]">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="hero_description" class="block text-xs font-bold text-[#01003A] mb-1.5">الوصف الترحيبي الرئيسي</label>
                        <textarea id="hero_description" name="hero_description" rows="2" placeholder="نبذة جذابة تظهر في مقدمة الموقع..." class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A]">{{ old('hero_description') }}</textarea>
                    </div>
                    <div>
                        <label for="cta_text" class="block text-xs font-bold text-[#01003A] mb-1.5">نص زر الدعوة للإجراء (CTA)</label>
                        <input type="text" id="cta_text" name="cta_text" value="{{ old('cta_text', 'تواصل معنا الآن') }}" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A]">
                    </div>
                    <div>
                        <label for="cta_url" class="block text-xs font-bold text-[#01003A] mb-1.5">رابط زر الإجراء (اختياري)</label>
                        <input type="text" id="cta_url" name="cta_url" value="{{ old('cta_url') }}" dir="ltr" placeholder="#contact أو https://..." class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A] text-left">
                    </div>
                </div>

                <!-- Colors & Font -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-[#EFF3F8]">
                    <div class="p-3 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] flex items-center gap-3">
                        <input type="color" id="primary_color" name="primary_color" value="{{ $defaultPrimary }}" class="w-10 h-10 rounded-full border border-[#D4DFEC] cursor-pointer shrink-0">
                        <div class="min-w-0 flex-1">
                            <span class="block text-[11px] font-bold text-[#51627A]">اللون الأساسي</span>
                            <input type="text" id="primary_color_text" dir="ltr" value="{{ $defaultPrimary }}" readonly class="w-full text-xs font-mono font-bold bg-white border border-[#D4DFEC] rounded-lg px-2 py-1 mt-0.5 text-left">
                        </div>
                    </div>
                    <div class="p-3 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] flex items-center gap-3">
                        <input type="color" id="secondary_color" name="secondary_color" value="{{ $defaultSecondary }}" class="w-10 h-10 rounded-full border border-[#D4DFEC] cursor-pointer shrink-0">
                        <div class="min-w-0 flex-1">
                            <span class="block text-[11px] font-bold text-[#51627A]">اللون الثانوي</span>
                            <input type="text" id="secondary_color_text" dir="ltr" value="{{ $defaultSecondary }}" readonly class="w-full text-xs font-mono font-bold bg-white border border-[#D4DFEC] rounded-lg px-2 py-1 mt-0.5 text-left">
                        </div>
                    </div>
                    <div>
                        <label for="font_family" class="block text-xs font-bold text-[#01003A] mb-1.5">الخط العربي</label>
                        <select id="font_family" name="font_family" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3 py-2.5 text-[#01003A]">
                            <option value="IBM Plex Sans Arabic" {{ old('font_family') === 'IBM Plex Sans Arabic' ? 'selected' : '' }}>IBM Plex Sans Arabic</option>
                            <option value="Cairo" {{ old('font_family') === 'Cairo' ? 'selected' : '' }}>Cairo</option>
                            <option value="Alexandria" {{ old('font_family') === 'Alexandria' ? 'selected' : '' }}>Alexandria</option>
                            <option value="Tajawal" {{ old('font_family') === 'Tajawal' ? 'selected' : '' }}>Tajawal</option>
                            <option value="Almarai" {{ old('font_family') === 'Almarai' ? 'selected' : '' }}>Almarai</option>
                        </select>
                    </div>
                </div>

                <!-- Image Files (Clean Cards) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-2 border-t border-[#EFF3F8]">
                    <div class="p-3 rounded-xl border border-dashed border-[#CBD5E1] bg-[#FAFBFD] space-y-1.5">
                        <label for="logo_file" class="block text-xs font-bold text-[#01003A]">الشعار (Logo)</label>
                        <input type="file" id="logo_file" name="logo_file" accept="image/*" class="w-full text-[11px] text-[#51627A]">
                    </div>
                    <div class="p-3 rounded-xl border border-dashed border-[#CBD5E1] bg-[#FAFBFD] space-y-1.5">
                        <label for="favicon_file" class="block text-xs font-bold text-[#01003A]">أيقونة المتصفح (Favicon)</label>
                        <input type="file" id="favicon_file" name="favicon_file" accept="image/*" class="w-full text-[11px] text-[#51627A]">
                    </div>
                    <div class="p-3 rounded-xl border border-dashed border-[#CBD5E1] bg-[#FAFBFD] space-y-1.5">
                        <label for="hero_image_file" class="block text-xs font-bold text-[#01003A]">صورة الواجهة (اختياري)</label>
                        <input type="file" id="hero_image_file" name="hero_image_file" accept="image/*" class="w-full text-[11px] text-[#51627A]">
                        <input type="text" id="hero_image" name="hero_image" value="{{ old('hero_image') }}" dir="ltr" placeholder="أو رابط https://..." class="w-full text-[11px] bg-white border border-[#D4DFEC] rounded-lg px-2.5 py-1 text-left">
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-between gap-3">
                    <button type="button" onclick="goToLaunchStep(1)" class="inline-flex items-center gap-2 border border-[#D4DFEC] bg-white hover:bg-[#F6F9FF] text-[#01003A] font-bold text-xs px-5 py-2.5 rounded-xl transition">
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        <span>رجوع</span>
                    </button>
                    <button type="button" onclick="nextLaunchStep(2)" class="inline-flex items-center gap-2 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs px-6 py-3 rounded-xl shadow-xs transition">
                        <span>التالي: بيانات التواصل</span>
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    </button>
                </div>
            </section>

            <!-- STEP 3: Contact Info, Services & Launch -->
            <section class="launch-panel hidden space-y-5" data-step="3">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-xs font-bold text-[#01003A] mb-1.5">رقم الهاتف</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" dir="ltr" placeholder="+9665XXXXXXXX" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A] text-left">
                    </div>
                    <div>
                        <label for="whatsapp" class="block text-xs font-bold text-[#01003A] mb-1.5">رقم الواتساب للطلبات</label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" dir="ltr" placeholder="+9665XXXXXXXX" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A] text-left">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold text-[#01003A] mb-1.5">البريد الإلكتروني للمتجر</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" dir="ltr" placeholder="info@example.com" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A] text-left">
                    </div>
                    <div>
                        <label for="working_hours" class="block text-xs font-bold text-[#01003A] mb-1.5">ساعات العمل</label>
                        <input type="text" id="working_hours" name="working_hours" value="{{ old('working_hours') }}" placeholder="السبت - الخميس: 9 ص - 10 م" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A]">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="block text-xs font-bold text-[#01003A] mb-1.5">العنوان</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="المدينة - الحي - الشارع" class="w-full text-[13px] bg-[#FAFBFD] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 text-[#01003A]">
                    </div>
                </div>

                <!-- Optional Initial Services -->
                <div class="pt-3 border-t border-[#EFF3F8] space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#01003A]">الخدمات / الباقات المعروضة (اختياري)</span>
                        <button type="button" onclick="addServiceRow()" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#39176E] bg-[#EFE4FF]/70 hover:bg-[#EFE4FF] px-3 py-1.5 rounded-xl transition">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                            <span>إضافة خدمة</span>
                        </button>
                    </div>
                    <div id="servicesContainer" class="space-y-3"></div>
                </div>

                <div class="pt-3 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                    <button type="button" onclick="goToLaunchStep(2)" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 border border-[#D4DFEC] bg-white hover:bg-[#F6F9FF] text-[#01003A] font-bold text-xs px-5 py-2.5 rounded-xl transition">
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        <span>رجوع</span>
                    </button>
                    <button type="submit" id="launchSubmitBtn" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-sm px-7 py-3 rounded-xl shadow-sm transition">
                        <i class="fa-solid fa-rocket text-xs"></i>
                        <span>إنشاء وإطلاق الموقع الآن</span>
                    </button>
                </div>
            </section>
        </form>
    </div>

    <!-- Live Launch Summary Card (4 cols) -->
    <aside class="lg:col-span-4 lg:sticky lg:top-6 bg-gradient-to-br from-[#39176E] via-[#1B0946] to-[#01003A] text-white rounded-2xl p-5 space-y-4 shadow-lg">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold bg-white/10 border border-white/15 px-3 py-1 rounded-full">معاينة ملخص الإطلاق</span>
            <span id="launchAsideThemeTag" class="text-[11px] font-bold bg-[#FD6903] text-white px-2.5 py-0.5 rounded-full">{{ $currentTheme['name'] ?? '' }}</span>
        </div>

        <div class="rounded-2xl overflow-hidden border border-white/15 bg-[#0D0628]">
            <div class="px-3 py-2 bg-[#180E3C] text-[11px] font-mono text-white/80 dir-ltr truncate" id="launchAsideUrl">
                https://your-site.{{ config('app.main_domain', 'fakrtak.com') }}
            </div>
            <div class="aspect-[16/10] relative">
                <img id="launchAsideThumb" src="{{ $themeImages[$currentThemeKey] ?? '/images/refak/73e249da17418b02.png' }}" alt="معاينة" class="w-full h-full object-cover object-top">
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#01003A] p-3">
                    <span class="text-[10px] text-white/70 block">اسم الموقع</span>
                    <strong id="launchAsideBizName" class="text-sm font-extrabold block truncate">{{ old('business_name') ?: 'موقع جديد على رِفاك' }}</strong>
                </div>
            </div>
        </div>

        <ul class="space-y-2 text-xs text-white/85">
            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-400"></i> <span>تفعيل فوري + باقة دائمة تلقائياً</span></li>
            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-400"></i> <span>فحص فوري لتوفر النطاق وعدم تكراره</span></li>
            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-400"></i> <span>حماية أمنية للروابط ومعرّفات الـ SEO</span></li>
        </ul>
    </aside>
</div>
@endsection

@section('scripts')
<script>
    let launchStep = {{ $initialCreateStep }};
    let subdomainAvailableState = true;
    let launchSubTimer = null;
    const mainDomain = @json(config('app.main_domain', 'fakrtak.com'));

    function goToLaunchStep(step) {
        launchStep = Math.max(1, Math.min(3, step));
        document.querySelectorAll('.launch-panel').forEach(p => {
            p.classList.toggle('hidden', Number(p.dataset.step) !== launchStep);
        });
        document.querySelectorAll('.launch-tab').forEach(tab => {
            const s = Number(tab.dataset.launchTab);
            const badge = tab.querySelector('.launch-badge');
            const title = tab.querySelector('.launch-title');
            tab.className = 'launch-tab flex items-center gap-2 px-3 py-2.5 rounded-xl border text-right transition';
            if (s === launchStep) {
                tab.classList.add('border-[#FD6903]', 'bg-[#FFF8F2]');
                badge.className = 'launch-badge w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 bg-[#FD6903] text-white';
                title.className = 'launch-title block text-xs font-bold truncate text-[#01003A]';
            } else if (s < launchStep) {
                tab.classList.add('border-[#E2CEFF]', 'bg-[#EFE4FF]/50');
                badge.className = 'launch-badge w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 bg-emerald-500 text-white';
                title.className = 'launch-title block text-xs font-bold truncate text-[#39176E]';
            } else {
                tab.classList.add('border-[#E4EEF0]', 'bg-white');
                badge.className = 'launch-badge w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 bg-[#EFF3F8] text-[#51627A]';
                title.className = 'launch-title block text-xs font-bold truncate text-[#51627A]';
            }
        });
        document.getElementById('launchProgressBar').style.width = ({ 1: '33.33%', 2: '66.66%', 3: '100%' })[launchStep];
    }

    function showLaunchValidation(msg) {
        const box = document.getElementById('launchValidationAlert');
        if (!box) return;
        box.textContent = msg;
        box.classList.remove('hidden');
    }

    function hideLaunchValidation() {
        document.getElementById('launchValidationAlert')?.classList.add('hidden');
    }

    function nextLaunchStep(step) {
        hideLaunchValidation();
        if (step === 1) {
            const biz = document.getElementById('business_name');
            if (!biz.value.trim() || biz.value.trim().length < 2) {
                showLaunchValidation('يرجى إدخال اسم النشاط التجاري (حرفان على الأقل).');
                biz.focus();
                return;
            }
            const subVal = document.getElementById('subdomain').value.trim();
            if (subVal && !subdomainAvailableState) {
                showLaunchValidation('يرجى اختيار نطاق فرعي متاح قبل المتابعة.');
                document.getElementById('subdomain').focus();
                return;
            }
        }
        goToLaunchStep(step + 1);
    }

    function syncLaunchPreview() {
        const name = document.getElementById('business_name').value.trim();
        document.getElementById('launchAsideBizName').textContent = name || 'موقع جديد على رِفاك';
    }

    function handleLaunchSubdomainInput(val) {
        const cleaned = val.toLowerCase().replace(/[^a-z0-9-]/g, '');
        const subInput = document.getElementById('subdomain');
        if (subInput.value !== cleaned) subInput.value = cleaned;

        const slugInput = document.getElementById('slug');
        if (slugInput && (!slugInput.value.trim() || slugInput.dataset.autoSynced === '1')) {
            slugInput.value = cleaned;
            slugInput.dataset.autoSynced = '1';
        }

        document.getElementById('launchAsideUrl').textContent = 'https://' + (cleaned || 'your-site') + '.' + mainDomain;

        const statusEl = document.getElementById('launchSubStatus');
        clearTimeout(launchSubTimer);
        if (!cleaned) {
            subdomainAvailableState = true;
            statusEl.textContent = 'يُنشأ تلقائياً إن تُرك فارغاً';
            statusEl.className = 'text-[11px] font-semibold text-[#64748B]';
            return;
        }
        statusEl.textContent = 'جاري فحص التوفر...';
        statusEl.className = 'text-[11px] font-semibold text-[#51627A]';
        launchSubTimer = setTimeout(async () => {
            try {
                const res = await fetch(`{{ route('api.check-subdomain') }}?subdomain=${encodeURIComponent(cleaned)}`);
                const data = await res.json();
                subdomainAvailableState = !!data.available;
                statusEl.textContent = data.message || '';
                statusEl.className = 'text-[11px] font-bold ' + (data.available ? 'text-emerald-700' : 'text-rose-600');
            } catch (e) {
                subdomainAvailableState = true;
            }
        }, 320);
    }

    document.getElementById('slug')?.addEventListener('input', function() {
        this.dataset.autoSynced = '0';
    });

    function selectTheme(key, primary, secondary, themeName, thumbUrl) {
        document.getElementById('selectedThemeInput').value = key;
        document.querySelectorAll('.theme-card').forEach(el => {
            el.classList.remove('border-[#39176E]', 'bg-[#FAF7FF]', 'ring-2', 'ring-[#39176E]/20');
            el.classList.add('border-[#E4EEF0]', 'bg-white');
        });
        const activeCard = document.getElementById('theme-card-' + key);
        if (activeCard) {
            activeCard.classList.remove('border-[#E4EEF0]', 'bg-white');
            activeCard.classList.add('border-[#39176E]', 'bg-[#FAF7FF]', 'ring-2', 'ring-[#39176E]/20');
        }
        document.getElementById('primary_color').value = primary;
        document.getElementById('primary_color_text').value = primary;
        document.getElementById('secondary_color').value = secondary;
        document.getElementById('secondary_color_text').value = secondary;
        if (themeName) {
            document.getElementById('launchSelectedThemeBadge').textContent = themeName;
            document.getElementById('launchAsideThemeTag').textContent = themeName;
        }
        if (thumbUrl) {
            document.getElementById('launchAsideThumb').src = thumbUrl;
        }
    }

    document.getElementById('primary_color').addEventListener('input', function() {
        document.getElementById('primary_color_text').value = this.value;
    });
    document.getElementById('secondary_color').addEventListener('input', function() {
        document.getElementById('secondary_color_text').value = this.value;
    });

    function addServiceRow(title = '', price = '', desc = '') {
        const container = document.getElementById('servicesContainer');
        const row = document.createElement('div');
        row.className = 'service-row bg-[#FAFBFD] p-3.5 rounded-xl border border-[#E4EEF0]';
        row.innerHTML = `
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">عنوان الخدمة</label>
                    <input type="text" name="services_titles[]" value="${title}" placeholder="اسم الخدمة" class="w-full text-xs border border-[#D4DFEC] rounded-lg px-3 py-2 bg-white text-[#01003A]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">السعر أو الملاحظة</label>
                    <input type="text" name="services_prices[]" value="${price}" placeholder="مثال: يبدأ من 100 ر.س" class="w-full text-xs border border-[#D4DFEC] rounded-lg px-3 py-2 bg-white text-[#01003A]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">وصف موجز</label>
                    <input type="text" name="services_descs[]" value="${desc}" placeholder="تفاصيل سريعة..." class="w-full text-xs border border-[#D4DFEC] rounded-lg px-3 py-2 bg-white text-[#01003A]">
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-[11px] text-rose-600 hover:underline font-semibold mt-2 inline-flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> حذف هذه الخدمة
            </button>
        `;
        container.appendChild(row);
    }

    document.getElementById('adminLaunchForm').addEventListener('submit', function(e) {
        hideLaunchValidation();
        const biz = document.getElementById('business_name');
        if (!biz.value.trim()) {
            e.preventDefault();
            goToLaunchStep(1);
            showLaunchValidation('يرجى إدخال اسم النشاط التجاري.');
            biz.focus();
            return;
        }
        const emailEl = document.getElementById('email');
        if (emailEl && emailEl.value.trim() && !emailEl.checkValidity()) {
            e.preventDefault();
            goToLaunchStep(3);
            showLaunchValidation('صيغة البريد الإلكتروني غير صحيحة.');
            emailEl.focus();
            return;
        }
        const btn = document.getElementById('launchSubmitBtn');
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-wait');
    });

    function fillDemoData() {
        const selectedTheme = document.getElementById('selectedThemeInput').value;
        const rand = Math.floor(Math.random() * 900 + 100);
        if (selectedTheme === 'restaurant') {
            document.getElementById('business_name').value = 'مطعم وكافيه ديوانية الأصالة';
            handleLaunchSubdomainInput('diwan-asala-' + rand);
            document.getElementById('tagline').value = 'مذاق القهوة العربية الأصيلة وأشهى المأكولات التراثية';
            document.getElementById('hero_badge').value = 'جلسات عائلية فاخرة';
            document.getElementById('hero_description').value = 'عيش تجربة الضيافة الأصيلة مع أشهى الأطباق المحضرة يومياً بكل حب وإتقان.';
            document.getElementById('cta_text').value = 'احجز طاولتك الآن';
            document.getElementById('phone').value = '+966512348888';
            document.getElementById('whatsapp').value = '+966512348888';
            document.getElementById('email').value = 'info@asala-cafe.sa';
            document.getElementById('address').value = 'الرياض - طريق الأمير تركي الأول';
            document.getElementById('working_hours').value = 'يومياً: 6:00 ص - 1:00 ص';
        } else {
            document.getElementById('business_name').value = 'شركة المدار المتطورة للحلول الحديثة';
            handleLaunchSubdomainInput('almadar-biz-' + rand);
            document.getElementById('tagline').value = 'شريكك الاستراتيجي في النمو والخدمات الاحترافية';
            document.getElementById('hero_badge').value = 'تغطية شاملة لأكثر من 40 مدينة';
            document.getElementById('hero_description').value = 'نقدم خدمات متكاملة وحلولاً مبتكرة تضمن أعلى جودة وسرعة إنجاز لعملائنا.';
            document.getElementById('cta_text').value = 'اطلب عرض سعر الآن';
            document.getElementById('phone').value = '+966500112233';
            document.getElementById('whatsapp').value = '+966500112233';
            document.getElementById('email').value = 'sales@almadar.sa';
            document.getElementById('address').value = 'جدة - طريق الملك عبدالعزيز';
            document.getElementById('working_hours').value = 'الأحد - الخميس: 9 ص - 6 م';
        }
        syncLaunchPreview();
    }

    document.addEventListener('DOMContentLoaded', () => {
        goToLaunchStep(launchStep);
        syncLaunchPreview();
    });
</script>
@endsection
