<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تصميم المتجر &middot; {{ $site->business_name }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Cairo:wght@400;500;600;700;800&family=Alexandria:wght@400;500;600;700&family=Readex+Pro:wght@400;500;600;700&family=Almarai:wght@400;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['IBM Plex Sans Arabic', 'Cairo', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'IBM Plex Sans Arabic', 'Cairo', sans-serif; -webkit-font-smoothing: antialiased; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f8fafc; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .theme-card.active { border-color: #0f172a; background-color: #f8fafc; }
    </style>
</head>
<body class="h-[100dvh] flex flex-col bg-slate-950 text-slate-100 overflow-hidden select-none" data-ui="editor">

    <!-- Top Studio Action Bar -->
    <header class="h-14 bg-slate-950 border-b border-slate-800 px-4 flex items-center justify-between z-30 shrink-0">
        <!-- Right: Brand & Dashboard Return -->
        <div class="flex items-center gap-3">
            <a href="{{ route('tenant.dashboard') }}" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800 transition" title="العودة للوحة التحكم">
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                <span class="hidden sm:inline">لوحة التحكم</span>
            </a>

            <span class="h-4 w-px bg-slate-800 hidden sm:inline-block"></span>

            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-white max-w-[140px] sm:max-w-[200px] truncate">{{ $site->business_name }}</span>
                <span class="text-[10px] px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700 hidden md:inline-block">
                    {{ $currentTheme['name'] ?? $site->theme }}
                </span>
            </div>
        </div>

        <!-- Center: Responsive Device Switcher -->
        <div class="flex items-center gap-1 bg-slate-900 border border-slate-800 p-1 rounded-lg">
            <button type="button" onclick="setDevice('desktop')" id="btnDeviceDesktop" class="px-3 py-1.5 rounded text-xs font-medium text-white bg-slate-800 flex items-center gap-1.5 transition" title="عرض شاشة الكمبيوتر (100%)">
                <i class="fa-solid fa-desktop text-xs"></i>
                <span class="hidden md:inline">كمبيوتر</span>
            </button>
            <button type="button" onclick="setDevice('tablet')" id="btnDeviceTablet" class="px-3 py-1.5 rounded text-xs font-medium text-slate-400 hover:text-white flex items-center gap-1.5 transition" title="عرض الأجهزة اللوحية (768px)">
                <i class="fa-solid fa-tablet-screen-button text-xs"></i>
                <span class="hidden md:inline">تابلت</span>
            </button>
            <button type="button" onclick="setDevice('mobile')" id="btnDeviceMobile" class="px-3 py-1.5 rounded text-xs font-medium text-slate-400 hover:text-white flex items-center gap-1.5 transition" title="عرض شاشات الجوال (390px)">
                <i class="fa-solid fa-mobile-screen-button text-xs"></i>
                <span class="hidden md:inline">جوال</span>
            </button>
            <span class="h-4 w-px bg-slate-800 mx-0.5"></span>
            <button type="button" onclick="reloadPreview()" class="p-1.5 text-slate-400 hover:text-white rounded hover:bg-slate-800 transition" title="إعادة تحميل المعاينة">
                <i class="fa-solid fa-rotate-right text-xs"></i>
            </button>
        </div>

        <!-- Left: Status & Primary Save Button -->
        <div class="flex items-center gap-3">
            <span id="saveStatus" class="text-[11px] text-slate-400 hidden lg:inline-flex items-center gap-1">
                <i class="fa-regular fa-circle-check text-emerald-400"></i>
                <span>جميع التعديلات محفوظة</span>
            </span>

            <a href="{{ $site->public_url }}" target="_blank" class="p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800 transition" title="فتح المتجر بنافذة مستقلة">
                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
            </a>

            <button type="button" id="saveBtn" onclick="saveEditor()" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs flex items-center gap-2 transition">
                <i class="fa-solid fa-floppy-disk text-xs"></i>
                <span>حفظ ونشر</span>
            </button>
        </div>
    </header>

    <!-- Mobile Editor Mode Bar (<sm) -->
    <div class="sm:hidden bg-slate-900 border-b border-slate-800 px-3 py-2 flex items-center justify-center gap-2 shrink-0">
        <button type="button" id="mobileModeEditBtn" onclick="setMobileEditorPane('edit')" class="flex-1 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-900 transition">
            <i class="fa-solid fa-sliders ml-1"></i> لوحة التعديل
        </button>
        <button type="button" id="mobileModePreviewBtn" onclick="setMobileEditorPane('preview')" class="flex-1 py-1.5 rounded-lg text-xs font-bold text-slate-300 bg-slate-800 transition">
            <i class="fa-solid fa-eye ml-1"></i> المعاينة الحية
        </button>
    </div>

    <!-- Main Studio Split View -->
    <div class="flex-1 flex overflow-hidden">

        <!-- Right Side: Visual Inspector Panel (390px) -->
        <aside id="editorInspectorPane" class="w-full sm:w-[380px] lg:w-[410px] bg-white text-slate-900 border-l border-slate-200 flex flex-col shrink-0 z-20 overflow-y-auto custom-scrollbar select-text">
            <!-- Inspector Quick Search -->
            <div class="px-5 pt-4 pb-2 sticky top-0 bg-white/95 backdrop-blur border-b border-slate-100 z-10">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-slate-400"></i>
                    <input type="text" id="editorQuickFilter" oninput="filterEditorSections(this.value)" placeholder="ابحث عن قسم (الألوان، الهيدر، الفوتر...)" class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg pr-8 pl-3 py-2 text-slate-800 focus:outline-none focus:border-[#1f6fa8]">
                </div>
            </div>
            <form id="editorForm" onsubmit="event.preventDefault(); saveEditor();" class="p-5 space-y-4">
                @csrf
                <input type="hidden" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}">
                <input type="hidden" name="theme" id="selectedThemeInput" value="{{ $site->theme }}">
                <input type="hidden" name="has_section_toggles" value="1">
                <input type="hidden" name="has_announcement_settings" value="1">
                <input type="hidden" name="has_extra_sections_content" value="1">
                <input type="hidden" name="has_countdown_settings" value="1">
                <input type="hidden" name="has_header_settings" value="1">
                <input type="hidden" name="has_footer_settings" value="1">
                <input type="hidden" name="has_social_links" value="1">

                <!-- Inspector Section 1: Themes & Specialty -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionTheme')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-shapes text-slate-600"></i>
                            <span>قالب وثيم المتجر</span>
                        </span>
                        <i id="icon-sectionTheme" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                    </button>
                    <div id="content-sectionTheme" class="p-4 space-y-3">
                        <p class="text-[11px] text-slate-500">اختر القالب الأنسب لنشاطك، يتم تطبيق التصميم والخطوط فوراً.</p>
                        <div class="grid grid-cols-1 gap-2">
                            @foreach($themes as $key => $thm)
                                <div onclick="selectTheme('{{ $key }}')" id="theme-card-{{ $key }}" class="theme-card p-3 rounded-lg border border-slate-200 cursor-pointer hover:border-slate-400 transition {{ $site->theme === $key ? 'active ring-1 ring-slate-900' : '' }}">
                                    <div class="flex items-center justify-between mb-1">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-6 h-6 rounded-md text-white flex items-center justify-center text-[11px] shrink-0" style="background-color: {{ $thm['primary_color'] ?? '#0f172a' }}">
                                                <i class="fa-solid {{ $thm['icon'] ?? 'fa-globe' }}"></i>
                                            </span>
                                            <span class="text-xs font-bold text-slate-900 truncate">{{ $thm['name'] }}</span>
                                        </div>
                                        @if($site->theme === $key)
                                            <i class="fa-solid fa-circle-check text-slate-900 text-xs shrink-0"></i>
                                        @endif
                                    </div>
                                    <span class="text-[11px] text-slate-500 block">{{ $thm['category'] ?? 'متعدد الاستخدامات' }}</span>
                                    @if(!empty($thm['suitable_label']))
                                        <div class="mt-1.5 pt-1.5 border-t border-slate-100 text-[11px] text-slate-700 leading-relaxed">
                                            <span class="font-semibold text-slate-900">مناسب لـ:</span>
                                            <span>{{ $thm['suitable_label'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 2: Colors & Typography -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionBranding')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-palette text-slate-600"></i>
                            <span>الألوان والخط العربي</span>
                        </span>
                        <i id="icon-sectionBranding" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                    </button>
                    <div id="content-sectionBranding" class="p-4 space-y-4">
                        <!-- Primary Color -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">اللون الرئيسي (Primary Color)</label>
                            <div class="flex items-center gap-2">
                                <input type="color" id="primaryColorPicker" value="{{ $site->primary_color ?? '#2563eb' }}" onchange="syncColorInput('primary', this.value)" class="w-9 h-9 rounded cursor-pointer border border-slate-200 p-0.5 bg-white shrink-0"> <!-- taste-skill-ignore -->
                                <input type="text" name="primary_color" id="primaryColorText" value="{{ $site->primary_color ?? '#2563eb' }}" oninput="syncColorPicker('primary', this.value)" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left"> <!-- taste-skill-ignore -->
                            </div>
                            <!-- Preset Swatches -->
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-[10px] text-slate-400">باليت مقترحة:</span>
                                <button type="button" onclick="applyPresetColor('#1e3a8a')" class="w-5 h-5 rounded-full bg-[#1e3a8a] border border-white" title="كحلي ملكي"></button>
                                <button type="button" onclick="applyPresetColor('#065f46')" class="w-5 h-5 rounded-full bg-[#065f46] border border-white" title="زمردي هادئ"></button>
                                <button type="button" onclick="applyPresetColor('#881337')" class="w-5 h-5 rounded-full bg-[#881337] border border-white" title="عودي فاخر"></button>
                                <button type="button" onclick="applyPresetColor('#0f172a')" class="w-5 h-5 rounded-full bg-[#0f172a] border border-white" title="فحمي داكن"></button>
                                <button type="button" onclick="applyPresetColor('#b45309')" class="w-5 h-5 rounded-full bg-[#b45309] border border-white" title="عسلي دافئ"></button>
                            </div>
                        </div>

                        <!-- Secondary Color -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">اللون الثانوي والتباين</label>
                            <div class="flex items-center gap-2">
                                <input type="color" id="secondaryColorPicker" value="{{ $site->secondary_color ?? '#0f172a' }}" onchange="syncColorInput('secondary', this.value)" class="w-9 h-9 rounded cursor-pointer border border-slate-200 p-0.5 bg-white shrink-0">
                                <input type="text" name="secondary_color" id="secondaryColorText" value="{{ $site->secondary_color ?? '#0f172a' }}" oninput="syncColorPicker('secondary', this.value)" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                            </div>
                        </div>

                        <!-- Arabic Font Family -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">نوع الخط العربي الأساسي</label>
                            <select name="font_family" id="fontFamilySelect" onchange="previewFont(this.value)" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 bg-white">
                                <option value="Cairo" {{ ($site->font_family ?? 'Cairo') == 'Cairo' ? 'selected' : '' }}>خط القاهرة (Cairo) - عصري وواضح</option>
                                <option value="IBM Plex Sans Arabic" {{ ($site->font_family ?? '') == 'IBM Plex Sans Arabic' ? 'selected' : '' }}>آي بي إم بلكس (IBM Plex Sans Arabic) - رقمي ومهني</option>
                                <option value="Alexandria" {{ ($site->font_family ?? '') == 'Alexandria' ? 'selected' : '' }}>خط الإسكندرية (Alexandria) - فخم ومناسب للمتاجر</option>
                                <option value="Readex Pro" {{ ($site->font_family ?? '') == 'Readex Pro' ? 'selected' : '' }}>خط ريدكس برو (Readex Pro) - تقني وجريء</option>
                                <option value="Almarai" {{ ($site->font_family ?? '') == 'Almarai' ? 'selected' : '' }}>خط المراعي (Almarai) - رسمي ومرتب</option>
                                <option value="Tajawal" {{ ($site->font_family ?? '') == 'Tajawal' ? 'selected' : '' }}>خط تجوال (Tajawal) - انسيابي ومريح للعين</option>
                                <option value="Changa" {{ ($site->font_family ?? '') == 'Changa' ? 'selected' : '' }}>خط شانجا (Changa) - جريء للمطاعم والرياضة</option>
                            </select>
                        </div>

                        <!-- Logo & Favicon -->
                        <div class="pt-2 border-t border-slate-100 space-y-3">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-xs font-semibold text-slate-700">الشعار الرئيسي (Logo)</label>
                                    @if($site->logo)
                                        <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-semibold cursor-pointer">
                                            <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-0">
                                            <span>حذف الشعار</span>
                                        </label>
                                    @endif
                                </div>
                                @if($site->logo)
                                    <div class="mb-2 p-2 rounded-lg border border-slate-200 bg-slate-50 flex items-center justify-center">
                                        <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-10 w-auto object-contain">
                                    </div>
                                @endif
                                <input type="text" name="logo" value="{{ $site->logo }}" placeholder="https://domain.com/logo.png" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                                <input type="file" name="logo_file" accept="image/*" class="w-full text-[11px] text-slate-500 mt-1">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 3: Announcement Bar -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionAnnouncement')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-bullhorn text-slate-600"></i>
                            <span>شريط العروض الترويجي العلوي</span>
                        </span>
                        <i id="icon-sectionAnnouncement" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                    </button>
                    <div id="content-sectionAnnouncement" class="p-4 space-y-3">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="announcement_enabled" value="1" {{ $site->hasAnnouncement() ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900 focus:ring-0">
                            <span class="text-xs font-semibold text-slate-800">تفعيل ظهور الشريط في أعلى المتجر</span>
                        </label>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">نص العرض أو التنبيه</label>
                            <input type="text" name="announcement_text" value="{{ $site->getAnnouncementText() }}" placeholder="مثال: خصم 20% بمناسبة الافتتاح، اطلب عبر واتساب الآن!" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">رابط الزر (اختياري)</label>
                            <input type="url" name="announcement_link" value="{{ $site->getAnnouncementLink() }}" placeholder="https://wa.me/..." class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 4: Hero & Headline -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionHero')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-window-maximize text-slate-600"></i>
                            <span>الواجهة الرئيسية (Hero Section)</span>
                        </span>
                        <i id="icon-sectionHero" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                    </button>
                    <div id="content-sectionHero" class="p-4 space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">اسم النشاط / المتجر</label>
                            <input type="text" name="business_name" id="heroBusinessName" value="{{ $site->business_name }}" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 font-bold">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">شارة البطل الترويجية (Hero Badge)</label>
                            <input type="text" name="hero_badge" value="{{ $site->hero_badge }}" placeholder="مثال: جودة مضمونة وسرعة في التوصيل" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-semibold text-slate-700">الشعار اللفظي (Tagline)</label>
                                <button type="button" onclick="generateAiText('tagline', 'heroTaglineInput', this)" class="text-[11px] font-semibold text-slate-700 hover:text-black">
                                    <i class="fa-solid fa-wand-magic-sparkles text-[10px]"></i> صياغة ذكية
                                </button>
                            </div>
                            <textarea name="tagline" id="heroTaglineInput" rows="2" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">{{ $site->tagline }}</textarea>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-semibold text-slate-700">الوصف الرئيسي للواجهة</label>
                                <button type="button" onclick="generateAiText('hero_description', 'heroDescInput', this)" class="text-[11px] font-semibold text-slate-700 hover:text-black">
                                    <i class="fa-solid fa-wand-magic-sparkles text-[10px]"></i> صياغة ذكية
                                </button>
                            </div>
                            <textarea name="hero_description" id="heroDescInput" rows="2" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">{{ $site->hero_description }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">نص زر الدعوة للطلب (CTA Button)</label>
                            <input type="text" name="cta_text" value="{{ $site->cta_text ?? 'تواصل معنا عبر واتساب' }}" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">رابط صورة الواجهة (Hero Image)</label>
                            <input type="text" name="hero_image" value="{{ $site->hero_image }}" placeholder="https://images.unsplash.com/..." class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                            <input type="file" name="hero_image_file" accept="image/*" class="w-full text-[11px] text-slate-500 mt-1">
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 5: Sections Organizer & Visibility -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionHierarchy')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-layer-group text-slate-600"></i>
                            <span>ترتيب الأقسام والظهور</span>
                        </span>
                        <i id="icon-sectionHierarchy" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                    </button>
                    <div id="content-sectionHierarchy" class="p-4 space-y-2">
                        <p class="text-[11px] text-slate-500 mb-2">استخدم الأسهم لإعادة ترتيب الأقسام، واضغط زر العين لإخفاء أي قسم.</p>
                        
                        <div id="editorSectionList" class="space-y-1.5">
                            @php
                                $orderedKeys = $site->getOrderedSections();
                                $sectionTitles = [
                                    'hero' => ['name' => 'الواجهة الرئيسية (Hero)', 'toggle' => null],
                                    'partners' => ['name' => 'شركاء النجاح والعملاء', 'toggle' => 'toggle_partners'],
                                    'about' => ['name' => 'من نحن وقصة العلامة', 'toggle' => 'toggle_about'],
                                    'stats' => ['name' => 'الأرقام والإنجازات', 'toggle' => 'toggle_stats'],
                                    'features' => ['name' => 'مميزات النشاط (Features)', 'toggle' => 'toggle_features'],
                                    'countdown' => ['name' => 'العرض المؤقت والعدّاد التنازلي', 'toggle' => 'toggle_countdown'],
                                    'products' => ['name' => 'المنتجات والكتالوج', 'toggle' => null],
                                    'services' => ['name' => 'الخدمات والباقات', 'toggle' => 'toggle_services'],
                                    'process' => ['name' => 'آلية العمل وخطوات الطلب', 'toggle' => 'toggle_process'],
                                    'gallery' => ['name' => 'معرض الأعمال والصور', 'toggle' => 'toggle_gallery'],
                                    'testimonials' => ['name' => 'آراء وتجارب العملاء', 'toggle' => 'toggle_testimonials'],
                                    'faq' => ['name' => 'الأسئلة الشائعة (FAQ)', 'toggle' => 'toggle_faq'],
                                    'cta' => ['name' => 'بانر العرض الخاص (CTA)', 'toggle' => 'toggle_cta'],
                                    'contact' => ['name' => 'نموذج التواصل السريع', 'toggle' => 'toggle_contact_form'],
                                    'map' => ['name' => 'خريطة الموقع الجغرافي', 'toggle' => 'toggle_map'],
                                ];
                            @endphp

                            @foreach($orderedKeys as $secKey)
                                @if(isset($sectionTitles[$secKey]))
                                    <div class="editor-section-item flex items-center justify-between p-2.5 rounded-lg border border-slate-200 bg-slate-50 text-xs" data-key="{{ $secKey }}">
                                        <input type="hidden" name="section_order[]" value="{{ $secKey }}">
                                        
                                        <div class="flex items-center gap-2">
                                            <span class="order-num w-5 h-5 rounded-full bg-slate-200 text-slate-700 text-[11px] font-bold flex items-center justify-center tabular-nums"></span>
                                            <span class="font-medium text-slate-800">{{ $sectionTitles[$secKey]['name'] }}</span>
                                        </div>

                                        <div class="flex items-center gap-1">
                                            @if($sectionTitles[$secKey]['toggle'])
                                                <label class="cursor-pointer px-1 text-slate-400 hover:text-slate-800" title="إخفاء / إظهار">
                                                    <input type="checkbox" name="{{ $sectionTitles[$secKey]['toggle'] }}" value="1" {{ $site->isSectionVisible(str_replace('toggle_', '', $sectionTitles[$secKey]['toggle'])) ? 'checked' : '' }} class="sr-only section-visibility-checkbox" onchange="toggleEyeIcon(this)">
                                                    <i class="fa-regular {{ $site->isSectionVisible(str_replace('toggle_', '', $sectionTitles[$secKey]['toggle'])) ? 'fa-eye text-emerald-600' : 'fa-eye-slash text-slate-400' }} text-xs eye-icon"></i>
                                                </label>
                                            @endif
                                            <button type="button" onclick="moveEditorSection(this, -1)" class="p-1 text-slate-400 hover:text-slate-800" title="تحريك لأعلى">
                                                <i class="fa-solid fa-chevron-up text-[10px]"></i>
                                            </button>
                                            <button type="button" onclick="moveEditorSection(this, 1)" class="p-1 text-slate-400 hover:text-slate-800" title="تحريك لأسفل">
                                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 6: About & Contact Info -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionContact')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-address-book text-slate-600"></i>
                            <span>من نحن وبيانات التواصل</span>
                        </span>
                        <i id="icon-sectionContact" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                    </button>
                    <div id="content-sectionContact" class="p-4 space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">عنوان قسم من نحن</label>
                            <input type="text" name="about_title" value="{{ $site->about_title ?? 'نبذة عن المتجر' }}" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">نص من نحن</label>
                            <textarea name="about_text" rows="3" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">{{ $site->about_text }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">صورة قسم من نحن (رابط أو رفع)</label>
                            <input type="text" name="about_image" value="{{ $site->about_image }}" placeholder="https://images.unsplash.com/..." class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                            <input type="file" name="about_image_file" accept="image/*" class="w-full text-[11px] text-slate-500 mt-1">
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">رقم الهاتف</label>
                                <input type="text" name="phone" value="{{ $site->phone }}" placeholder="0501234567" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">رقم الواتساب</label>
                                <input type="text" name="whatsapp" value="{{ $site->whatsapp }}" placeholder="966501234567" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">المدينة أو العنوان</label>
                            <input type="text" name="address" value="{{ $site->address }}" placeholder="الرياض، المملكة العربية السعودية" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">مواعيد وساعات العمل</label>
                            <input type="text" name="working_hours" value="{{ $site->working_hours }}" placeholder="يومياً من 9 صباحاً إلى 11 مساءً" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">خريطة جوجل (رابط التضمين أو كود iframe)</label>
                            <textarea name="map_iframe" rows="2" placeholder="https://www.google.com/maps/embed?..." class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200 dir-ltr text-left font-mono">{{ $site->map_iframe }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 7: Extra Sections CTA Banner -->
                @php $editorCta = $site->custom_fields['cta'] ?? []; @endphp
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionExtraCta')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-sparkles text-slate-600"></i>
                            <span>بانر العرض الخاص والمحتوى الإضافي</span>
                        </span>
                        <i id="icon-sectionExtraCta" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200"></i>
                    </button>
                    <div id="content-sectionExtraCta" class="p-4 space-y-3 hidden">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">عنوان البانر الترويجي</label>
                            <input type="text" name="cta_banner_title" value="{{ $editorCta['title'] ?? '' }}" placeholder="مثال: هل لديك مشروع؟ تواصل معنا اليوم" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">وصف البانر</label>
                            <textarea name="cta_banner_subtitle" rows="2" placeholder="وصف مختصر يشجع الزائر على الطلب..." class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">{{ $editorCta['subtitle'] ?? '' }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">الشارة المصغرة</label>
                                <input type="text" name="cta_banner_badge" value="{{ $editorCta['badge'] ?? '' }}" placeholder="عرض خاص" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">نص زر البانر</label>
                                <input type="text" name="cta_banner_button" value="{{ $editorCta['button_text'] ?? '' }}" placeholder="اطلب الآن" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-200">
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500 pt-1">لتخصيص أرقام الإحصائيات، خطوات العمل، وشركاء النجاح انتقل إلى تبويب «الخدمات وآراء العملاء» في لوحة التحكم.</p>
                    </div>
                </div>

                <!-- Inspector Section 7B: Countdown Flash Offer -->
                @php $editorCountdown = is_array($site->custom_fields['countdown'] ?? null) ? $site->custom_fields['countdown'] : []; @endphp
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionCountdown')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-hourglass-half text-slate-600"></i>
                            <span>العرض المؤقت والعدّاد التنازلي</span>
                        </span>
                        <i id="icon-sectionCountdown" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200" style="transform: rotate(180deg);"></i>
                    </button>
                    <div id="content-sectionCountdown" class="p-4 space-y-3 hidden">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">شارة العرض</label>
                                <input type="text" name="countdown_badge" value="{{ $editorCountdown['badge'] ?? '' }}" placeholder="عرض موسمي محدود" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">كود الخصم</label>
                                <input type="text" name="countdown_discount_code" value="{{ $editorCountdown['discount_code'] ?? '' }}" placeholder="SAVE25" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">عنوان العرض</label>
                            <input type="text" name="countdown_title" value="{{ $editorCountdown['title'] ?? '' }}" placeholder="خصم 25% قبل انتهاء العدّاد" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">وصف العرض</label>
                            <input type="text" name="countdown_subtitle" value="{{ $editorCountdown['subtitle'] ?? '' }}" placeholder="تفاصيل إضافية عن العرض..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">موعد الانتهاء</label>
                            <input type="datetime-local" name="countdown_end_at" value="{{ $editorCountdown['end_at'] ?? '' }}" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">نص الزر</label>
                                <input type="text" name="countdown_button_text" value="{{ $editorCountdown['button_text'] ?? '' }}" placeholder="اغتنم العرض الآن" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">رابط الزر</label>
                                <input type="text" name="countdown_button_url" value="{{ $editorCountdown['button_url'] ?? '' }}" placeholder="#contact" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 8: Header Customization -->
                @php
                    $edHeader = $site->effective_header;
                    $edFooter = $site->effective_footer;
                @endphp
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionHeader')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-bars-progress text-slate-600"></i>
                            <span>إعدادات الهيدر والقائمة العلوية</span>
                        </span>
                        <i id="icon-sectionHeader" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200" style="transform: rotate(180deg);"></i>
                    </button>
                    <div id="content-sectionHeader" class="p-4 space-y-3 hidden">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">نمط الهيدر</label>
                                <select name="header_style" class="w-full text-xs px-2.5 py-2 rounded-lg border border-slate-200 bg-white">
                                    <option value="light" {{ $edHeader['style'] === 'light' ? 'selected' : '' }}>فاتح احترافي (Light)</option>
                                    <option value="dark" {{ $edHeader['style'] === 'dark' ? 'selected' : '' }}>داكن فاخر (Dark)</option>
                                    <option value="accent" {{ $edHeader['style'] === 'accent' ? 'selected' : '' }}>بلون الهوية (Accent)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">حجم الشعار بالهيدر</label>
                                <select name="header_logo_size" class="w-full text-xs px-2.5 py-2 rounded-lg border border-slate-200 bg-white">
                                    <option value="sm" {{ $edHeader['logo_size'] === 'sm' ? 'selected' : '' }}>صغير</option>
                                    <option value="md" {{ $edHeader['logo_size'] === 'md' ? 'selected' : '' }}>متوسط (افتراضي)</option>
                                    <option value="lg" {{ $edHeader['logo_size'] === 'lg' ? 'selected' : '' }}>كبير</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_sticky" value="1" {{ $edHeader['sticky'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>تثبيت الهيدر (Sticky)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_top_bar" value="1" {{ $edHeader['show_top_bar'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>الشريط العلوي للمعلومات</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_social" value="1" {{ $edHeader['show_social'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>السوشيال بالشريط العلوي</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_logo" value="1" {{ $edHeader['show_logo'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>إظهار الشعار</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_brand_name" value="1" {{ $edHeader['show_brand_name'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>إظهار اسم النشاط</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_tagline" value="1" {{ $edHeader['show_tagline'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>إظهار الوصف المختصر</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_phone" value="1" {{ $edHeader['show_phone'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>إظهار رقم الهاتف</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_cta" value="1" {{ $edHeader['show_cta'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>إظهار زر الإجراء</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_section_links" value="1" {{ $edHeader['show_section_links'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>روابط الأقسام التلقائية</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="header_show_pages" value="1" {{ $edHeader['show_pages'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>روابط الصفحات التعريفية</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">نص زر الهيدر</label>
                                <input type="text" name="header_cta_text" value="{{ $site->custom_fields['header']['cta_text'] ?? '' }}" placeholder="تواصل معنا" class="w-full text-xs px-2.5 py-2 rounded-lg border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">رابط زر الهيدر</label>
                                <input type="text" name="header_cta_url" value="{{ $site->custom_fields['header']['cta_url'] ?? '' }}" placeholder="#contact أو https://..." class="w-full text-xs px-2.5 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                            </div>
                        </div>

                        <!-- Custom Header Links -->
                        <div class="pt-2 border-t border-slate-100 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-bold text-slate-800">روابط الهيدر المخصصة</label>
                                <button type="button" onclick="addNavLinkRow('headerLinksContainer', 'header_link_labels[]', 'header_link_urls[]')" class="text-[11px] font-bold text-emerald-700 hover:text-emerald-800">
                                    + إضافة رابط
                                </button>
                            </div>
                            <div id="headerLinksContainer" class="space-y-1.5">
                                @foreach($edHeader['links'] as $hl)
                                    <div class="flex items-center gap-1.5 nav-link-row">
                                        <input type="text" name="header_link_labels[]" value="{{ $hl['label'] }}" placeholder="اسم الرابط" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                                        <input type="text" name="header_link_urls[]" value="{{ $hl['url'] }}" placeholder="#about أو https://..." class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                                        <button type="button" onclick="this.closest('.nav-link-row').remove(); markUnsavedChanges();" class="text-rose-500 hover:text-rose-700 px-1.5 text-xs" title="حذف"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-[10px] text-slate-400">عند إضافة روابط مخصصة، تحل محل روابط الأقسام التلقائية في الهيدر.</p>
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 9: Footer Customization & Links -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionFooter')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-shoe-prints text-slate-600"></i>
                            <span>إعدادات الفوتر والروابط والشعار</span>
                        </span>
                        <i id="icon-sectionFooter" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200" style="transform: rotate(180deg);"></i>
                    </button>
                    <div id="content-sectionFooter" class="p-4 space-y-3 hidden">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">نمط الفوتر</label>
                                <select name="footer_style" class="w-full text-xs px-2.5 py-2 rounded-lg border border-slate-200 bg-white">
                                    <option value="dark" {{ $edFooter['style'] === 'dark' ? 'selected' : '' }}>داكن تنفيذي (Dark)</option>
                                    <option value="light" {{ $edFooter['style'] === 'light' ? 'selected' : '' }}>فاتح أنيق (Light)</option>
                                    <option value="brand" {{ $edFooter['style'] === 'brand' ? 'selected' : '' }}>بلون الهوية الثانوي</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">حجم الشعار بالفوتر</label>
                                <select name="footer_logo_size" class="w-full text-xs px-2.5 py-2 rounded-lg border border-slate-200 bg-white">
                                    <option value="sm" {{ $edFooter['logo_size'] === 'sm' ? 'selected' : '' }}>صغير</option>
                                    <option value="md" {{ $edFooter['logo_size'] === 'md' ? 'selected' : '' }}>متوسط</option>
                                    <option value="lg" {{ $edFooter['logo_size'] === 'lg' ? 'selected' : '' }}>كبير</option>
                                </select>
                            </div>
                        </div>

                        <!-- Footer Specific Logo -->
                        <div class="pt-2 border-t border-slate-100 space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-700">شعار خاص بالفوتر (اختياري)</label>
                                @if(!empty($edFooter['logo']))
                                    <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-semibold cursor-pointer">
                                        <input type="checkbox" name="remove_footer_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-0">
                                        <span>إزالة</span>
                                    </label>
                                @endif
                            </div>
                            <input type="text" name="footer_logo" value="{{ $edFooter['logo'] }}" placeholder="اتركه فارغاً لاستخدام الشعار الرئيسي" class="w-full text-xs px-2.5 py-2 rounded-lg border border-slate-200 dir-ltr text-left">
                            <input type="file" name="footer_logo_file" accept="image/*" class="w-full text-[11px] text-slate-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">نبذة الفوتر التعريفية</label>
                            <textarea name="footer_description" rows="2" placeholder="وصف مختصر يظهر أسفل الشعار في الفوتر..." class="w-full text-xs px-2.5 py-2 rounded-lg border border-slate-200">{{ $site->custom_fields['footer']['description'] ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show_logo" value="1" {{ $edFooter['show_logo'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>إظهار الشعار</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show_social" value="1" {{ $edFooter['show_social'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>أيقونات السوشيال</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show_contact" value="1" {{ $edFooter['show_contact'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>بيانات التواصل</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show_pages" value="1" {{ $edFooter['show_pages'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>الصفحات التعريفية</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show_cta_strip" value="1" {{ $edFooter['show_cta_strip'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>بانر دعوة الفوتر</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show_newsletter" value="1" {{ $edFooter['show_newsletter'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>نموذج تواصل سريع</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show_payment_badges" value="1" {{ $edFooter['show_payment_badges'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>شارات الدفع والثقة</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="footer_show_back_to_top" value="1" {{ $edFooter['show_back_to_top'] ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900">
                                <span>زر العودة للأعلى</span>
                            </label>
                        </div>

                        <!-- Footer CTA Banner Options -->
                        <div class="pt-2 border-t border-slate-100 space-y-2">
                            <span class="text-[11px] font-bold text-slate-800 block">إعدادات البانر العلوي بالفوتر</span>
                            <input type="text" name="footer_cta_title" value="{{ $site->custom_fields['footer']['cta_title'] ?? '' }}" placeholder="عنوان البانر (مثال: هل لديك مشروع؟)" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            <input type="text" name="footer_cta_subtitle" value="{{ $site->custom_fields['footer']['cta_subtitle'] ?? '' }}" placeholder="وصف مختصر تحت العنوان" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="footer_cta_button_text" value="{{ $site->custom_fields['footer']['cta_button_text'] ?? '' }}" placeholder="نص الزر" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                                <input type="text" name="footer_cta_button_url" value="{{ $site->custom_fields['footer']['cta_button_url'] ?? '' }}" placeholder="رابط الزر (اختياري)" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                            </div>
                        </div>

                        <!-- Footer Column 1 Links -->
                        <div class="pt-2 border-t border-slate-100 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <input type="text" name="footer_col1_title" value="{{ $site->custom_fields['footer']['col1_title'] ?? 'روابط سريعة' }}" placeholder="عنوان العمود الأول" class="w-1/2 text-xs font-bold px-2.5 py-1.5 rounded-lg border border-slate-200">
                                <button type="button" onclick="addNavLinkRow('footerCol1Container', 'footer_col1_labels[]', 'footer_col1_urls[]')" class="text-[11px] font-bold text-emerald-700 hover:text-emerald-800 shrink-0">
                                    + إضافة لينك
                                </button>
                            </div>
                            <div id="footerCol1Container" class="space-y-1.5">
                                @foreach($edFooter['col1_links'] as $fl1)
                                    <div class="flex items-center gap-1.5 nav-link-row">
                                        <input type="text" name="footer_col1_labels[]" value="{{ $fl1['label'] }}" placeholder="اسم الرابط" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                                        <input type="text" name="footer_col1_urls[]" value="{{ $fl1['url'] }}" placeholder="#about أو https://..." class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                                        <button type="button" onclick="this.closest('.nav-link-row').remove(); markUnsavedChanges();" class="text-rose-500 hover:text-rose-700 px-1.5 text-xs"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Footer Column 2 Links -->
                        <div class="pt-2 border-t border-slate-100 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <input type="text" name="footer_col2_title" value="{{ $site->custom_fields['footer']['col2_title'] ?? 'معلومات وروابط' }}" placeholder="عنوان العمود الثاني" class="w-1/2 text-xs font-bold px-2.5 py-1.5 rounded-lg border border-slate-200">
                                <button type="button" onclick="addNavLinkRow('footerCol2Container', 'footer_col2_labels[]', 'footer_col2_urls[]')" class="text-[11px] font-bold text-emerald-700 hover:text-emerald-800 shrink-0">
                                    + إضافة لينك
                                </button>
                            </div>
                            <div id="footerCol2Container" class="space-y-1.5">
                                @foreach($edFooter['col2_links'] as $fl2)
                                    <div class="flex items-center gap-1.5 nav-link-row">
                                        <input type="text" name="footer_col2_labels[]" value="{{ $fl2['label'] }}" placeholder="اسم الرابط" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                                        <input type="text" name="footer_col2_urls[]" value="{{ $fl2['url'] }}" placeholder="#faq أو https://..." class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                                        <button type="button" onclick="this.closest('.nav-link-row').remove(); markUnsavedChanges();" class="text-rose-500 hover:text-rose-700 px-1.5 text-xs"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-100 space-y-2">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">عنوان نموذج التواصل السريع بالفوتر</label>
                                <input type="text" name="footer_newsletter_title" value="{{ $site->custom_fields['footer']['newsletter_title'] ?? '' }}" placeholder="اشترك للحصول على أحدث العروض" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">نص حقوق الملكية</label>
                                <input type="text" name="footer_copyright" value="{{ $site->custom_fields['footer']['copyright_text'] ?? '' }}" placeholder="جميع الحقوق محفوظة © {{ date('Y') }} {{ $site->business_name }}" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inspector Section 10: Social Media Links -->
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white">
                    <button type="button" onclick="toggleAccordion('sectionSocial')" class="w-full p-4 flex items-center justify-between text-right bg-slate-50 hover:bg-slate-100 transition">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-900">
                            <i class="fa-solid fa-share-nodes text-slate-600"></i>
                            <span>روابط السوشيال ميديا</span>
                        </span>
                        <i id="icon-sectionSocial" class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform duration-200" style="transform: rotate(180deg);"></i>
                    </button>
                    <div id="content-sectionSocial" class="p-4 space-y-2.5 hidden">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Instagram</label>
                            <input type="text" name="social_instagram" value="{{ $site->social_links['instagram'] ?? '' }}" placeholder="https://instagram.com/..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">X (Twitter)</label>
                            <input type="text" name="social_twitter" value="{{ $site->social_links['twitter'] ?? '' }}" placeholder="https://x.com/..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Snapchat</label>
                            <input type="text" name="social_snapchat" value="{{ $site->social_links['snapchat'] ?? '' }}" placeholder="https://snapchat.com/add/..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">TikTok</label>
                            <input type="text" name="social_tiktok" value="{{ $site->social_links['tiktok'] ?? '' }}" placeholder="https://tiktok.com/@..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Facebook</label>
                            <input type="text" name="social_facebook" value="{{ $site->social_links['facebook'] ?? '' }}" placeholder="https://facebook.com/..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">LinkedIn</label>
                            <input type="text" name="social_linkedin" value="{{ $site->social_links['linkedin'] ?? '' }}" placeholder="https://linkedin.com/company/..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">YouTube</label>
                            <input type="text" name="social_youtube" value="{{ $site->social_links['youtube'] ?? '' }}" placeholder="https://youtube.com/@..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                        </div>
                    </div>
                </div>

                <!-- Sticky Floating Save Button in Inspector -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-2 transition">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>حفظ التعديلات ونشر المتجر</span>
                    </button>
                </div>
            </form>
        </aside>

        <!-- Center Stage: Interactive Live Canvas & Device Frame -->
        <main id="editorPreviewPane" class="hidden sm:flex flex-1 bg-slate-900 flex-col items-center justify-center p-3 lg:p-6 overflow-hidden relative">

            <!-- Device Dimension Badge -->
            <div class="absolute top-3 left-6 z-10 flex items-center gap-2">
                <span id="canvasDimensionBadge" class="text-[10px] font-medium text-slate-400 bg-slate-950/80 px-2.5 py-1 rounded-md border border-slate-800 tabular-nums">
                    العرض: 100% (شاشة كاملة)
                </span>
            </div>

            <!-- Viewport Container Frame -->
            <div id="viewportContainer" class="w-full h-full bg-white transition-[width,max-width,border-radius] duration-300 ease-out flex flex-col overflow-hidden">
                <iframe id="previewFrame" src="{{ route('sites.show', $site->slug) }}?preview=1&v={{ time() }}" class="w-full h-full border-0 bg-white" title="معاينة المتجر الحية"></iframe>
            </div>
        </main>
    </div>

    <!-- Toast Notification Overlay -->
    <div id="toastNotification" class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-4 py-3 rounded-xl border border-slate-700 text-xs font-semibold flex items-center gap-2.5 transform translate-y-20 opacity-0 transition-[transform,opacity] duration-300 pointer-events-none">
        <i id="toastIcon" class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
        <span id="toastMessage">تم حفظ التعديلات بنجاح!</span>
    </div>

    <!-- Client-side Interactive Logic -->
    <script>
        // Add dynamic link row for Header or Footer columns
        function addNavLinkRow(containerId, labelName, urlName) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'flex items-center gap-1.5 nav-link-row';
            row.innerHTML = `
                <input type="text" name="${labelName}" placeholder="اسم الرابط" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200">
                <input type="text" name="${urlName}" placeholder="#section أو https://..." class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-slate-200 dir-ltr text-left">
                <button type="button" onclick="this.closest('.nav-link-row').remove(); markUnsavedChanges();" class="text-rose-500 hover:text-rose-700 px-1.5 text-xs" title="حذف"><i class="fa-solid fa-xmark"></i></button>
            `;
            container.appendChild(row);
            markUnsavedChanges();
        }

        // Update Section Order Numbers
        function updateOrderNumbers() {
            document.querySelectorAll('#editorSectionList .editor-section-item').forEach((el, index) => {
                const badge = el.querySelector('.order-num');
                if (badge) badge.textContent = index + 1;
            });
        }
        updateOrderNumbers();

        // Move Sections Up / Down
        function moveEditorSection(btn, direction) {
            const item = btn.closest('.editor-section-item');
            if (!item) return;

            if (direction === -1) {
                const prev = item.previousElementSibling;
                if (prev) item.parentNode.insertBefore(item, prev);
            } else if (direction === 1) {
                const next = item.nextElementSibling;
                if (next) item.parentNode.insertBefore(next, item);
            }
            updateOrderNumbers();
            markUnsavedChanges();
        }

        // Toggle Eye Icon for Visibility
        function toggleEyeIcon(checkbox) {
            const icon = checkbox.closest('label').querySelector('.eye-icon');
            if (checkbox.checked) {
                icon.className = 'fa-regular fa-eye text-emerald-600 text-xs eye-icon';
            } else {
                icon.className = 'fa-regular fa-eye-slash text-slate-400 text-xs eye-icon';
            }
            markUnsavedChanges();
        }

        // Device Switcher
        function setDevice(device) {
            const container = document.getElementById('viewportContainer');
            const badge = document.getElementById('canvasDimensionBadge');
            const btnDesktop = document.getElementById('btnDeviceDesktop');
            const btnTablet = document.getElementById('btnDeviceTablet');
            const btnMobile = document.getElementById('btnDeviceMobile');

            // Reset active button states
            [btnDesktop, btnTablet, btnMobile].forEach(btn => {
                btn.className = 'px-3 py-1.5 rounded text-xs font-medium text-slate-400 hover:text-white flex items-center gap-1.5 transition';
            });

            if (device === 'desktop') {
                btnDesktop.className = 'px-3 py-1.5 rounded text-xs font-medium text-white bg-slate-800 flex items-center gap-1.5 transition';
                container.className = 'w-full h-full bg-white rounded-none border-0 transition-[width,max-width,border-radius] duration-300 ease-out flex flex-col overflow-hidden';
                badge.textContent = 'العرض: 100% (شاشة كمبيوتر)';
            } else if (device === 'tablet') {
                btnTablet.className = 'px-3 py-1.5 rounded text-xs font-medium text-white bg-slate-800 flex items-center gap-1.5 transition';
                container.className = 'w-[768px] max-w-full h-[94%] bg-white rounded-2xl border-4 border-slate-800 transition-[width,max-width,border-radius] duration-300 ease-out flex flex-col overflow-hidden';
                badge.textContent = 'العرض: 768px (تابلت)';
            } else if (device === 'mobile') {
                btnMobile.className = 'px-3 py-1.5 rounded text-xs font-medium text-white bg-slate-800 flex items-center gap-1.5 transition';
                container.className = 'w-[390px] max-w-full h-[94%] bg-white rounded-3xl border-4 border-slate-800 transition-[width,max-width,border-radius] duration-300 ease-out flex flex-col overflow-hidden';
                badge.textContent = 'العرض: 390px (جوال)';
            }
        }

        // Accordion Toggle
        function toggleAccordion(id) {
            const content = document.getElementById('content-' + id);
            const icon = document.getElementById('icon-' + id);
            if (!content || !icon) return;

            const isHidden = content.classList.contains('hidden');
            if (isHidden) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(0deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(180deg)';
            }
        }

        // Select Theme
        function selectTheme(themeKey) {
            document.getElementById('selectedThemeInput').value = themeKey;
            document.querySelectorAll('.theme-card').forEach(c => {
                c.classList.remove('active', 'ring-1', 'ring-slate-900');
            });
            const targetCard = document.getElementById('theme-card-' + themeKey);
            if (targetCard) {
                targetCard.classList.add('active', 'ring-1', 'ring-slate-900');
            }
            markUnsavedChanges();
        }

        // Color Syncing + Live Iframe CSS Variable Preview
        function applyLivePreviewThemeVars() {
            const frame = document.getElementById('previewFrame');
            const doc = frame?.contentDocument;
            if (!doc || !doc.documentElement) return;
            const p = document.getElementById('primaryColorText')?.value?.trim();
            const s = document.getElementById('secondaryColorText')?.value?.trim();
            if (p && /^#[0-9A-Fa-f]{6}$/.test(p)) {
                doc.documentElement.style.setProperty('--primary', p);
            }
            if (s && /^#[0-9A-Fa-f]{6}$/.test(s)) {
                doc.documentElement.style.setProperty('--secondary', s);
            }
        }

        function syncColorInput(type, hex) {
            document.getElementById(type + 'ColorText').value = hex;
            applyLivePreviewThemeVars();
            markUnsavedChanges();
        }
        function syncColorPicker(type, hex) {
            if (/^#[0-9A-Fa-f]{6}$/.test(hex)) {
                document.getElementById(type + 'ColorPicker').value = hex;
                applyLivePreviewThemeVars();
                markUnsavedChanges();
            }
        }
        function applyPresetColor(hex) {
            document.getElementById('primaryColorPicker').value = hex;
            document.getElementById('primaryColorText').value = hex;
            applyLivePreviewThemeVars();
            markUnsavedChanges();
        }

        // Live Font Preview inside Iframe
        function previewFont(font) {
            const frame = document.getElementById('previewFrame');
            const doc = frame?.contentDocument;
            if (doc && doc.body) {
                doc.body.style.fontFamily = `'${font}', sans-serif`;
            }
            markUnsavedChanges();
        }

        // Mobile Pane Switcher (Edit vs Live Preview)
        function setMobileEditorPane(mode) {
            const inspector = document.getElementById('editorInspectorPane');
            const preview = document.getElementById('editorPreviewPane');
            const editBtn = document.getElementById('mobileModeEditBtn');
            const prevBtn = document.getElementById('mobileModePreviewBtn');
            if (!inspector || !preview) return;

            if (mode === 'preview') {
                inspector.classList.add('hidden');
                inspector.classList.remove('flex');
                preview.classList.remove('hidden');
                preview.classList.add('flex');
                prevBtn.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-900 transition';
                editBtn.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold text-slate-300 bg-slate-800 transition';
            } else {
                preview.classList.add('hidden');
                preview.classList.remove('flex');
                inspector.classList.remove('hidden');
                inspector.classList.add('flex');
                editBtn.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-white text-slate-900 transition';
                prevBtn.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold text-slate-300 bg-slate-800 transition';
            }
        }

        // Filter Inspector Accordions
        function filterEditorSections(q) {
            const query = (q || '').trim().toLowerCase();
            document.querySelectorAll('#editorForm > div.border').forEach(card => {
                if (card.querySelector('#saveBtn') || card.querySelector('button[type="submit"]')) return;
                const heading = (card.querySelector('button span')?.textContent || '').toLowerCase();
                card.style.display = (!query || heading.includes(query)) ? '' : 'none';
            });
        }

        // Unsaved Changes Tracking & Protection
        let hasUnsavedChanges = false;
        window.addEventListener('beforeunload', function(e) {
            if (hasUnsavedChanges) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editorForm');
            form?.addEventListener('input', markUnsavedChanges);
            form?.addEventListener('change', markUnsavedChanges);
        });

        // Mark Unsaved Changes Status
        function markUnsavedChanges() {
            hasUnsavedChanges = true;
            const statusEl = document.getElementById('saveStatus');
            if (statusEl) {
                statusEl.innerHTML = '<span class="text-amber-400 flex items-center gap-1"><i class="fa-solid fa-circle-dot"></i><span>توجد تغييرات غير محفوظة</span></span>';
            }
        }

        // Reload Preview Iframe
        function reloadPreview() {
            const frame = document.getElementById('previewFrame');
            if (frame) {
                const url = new URL(frame.src);
                url.searchParams.set('v', Date.now());
                frame.src = url.toString();
            }
        }

        // Show Toast Notification (supports 'success' and 'error')
        let toastTimer = null;
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toastNotification');
            const msgEl = document.getElementById('toastMessage');
            const iconEl = document.getElementById('toastIcon');
            if (!toast || !msgEl) return;

            if (type === 'error') {
                toast.className = 'fixed bottom-5 right-5 z-50 bg-rose-950 text-rose-100 px-4 py-3 rounded-xl border border-rose-700 text-xs font-semibold flex items-center gap-2.5 transform transition-[transform,opacity] duration-300 pointer-events-none';
                if (iconEl) iconEl.className = 'fa-solid fa-circle-exclamation text-rose-400 text-sm';
            } else {
                toast.className = 'fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-4 py-3 rounded-xl border border-slate-700 text-xs font-semibold flex items-center gap-2.5 transform transition-[transform,opacity] duration-300 pointer-events-none';
                if (iconEl) iconEl.className = 'fa-solid fa-circle-check text-emerald-400 text-sm';
            }

            msgEl.textContent = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3400);
        }

        // Save Editor via AJAX
        async function saveEditor() {
            const form = document.getElementById('editorForm');
            const formData = new FormData(form);
            const saveBtn = document.getElementById('saveBtn');
            const statusEl = document.getElementById('saveStatus');

            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xs"></i><span>جاري النشر...</span>';
            statusEl.innerHTML = '<span class="text-slate-400 flex items-center gap-1"><i class="fa-solid fa-spinner fa-spin text-[10px]"></i><span>جاري مزامنة المتجر...</span></span>';

            try {
                const response = await fetch("{{ route('tenant.site.update') }}", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });

                const data = await response.json().catch(() => ({}));
                if (response.ok && data.success) {
                    hasUnsavedChanges = false;
                    statusEl.innerHTML = '<span class="text-emerald-400 flex items-center gap-1"><i class="fa-regular fa-circle-check"></i><span>تم الحفظ وتحديث المتجر</span></span>';
                    reloadPreview();
                    showToast('تم حفظ التعديلات وتحديث المتجر مباشرة!');
                } else {
                    const firstValidationError = data.errors ? Object.values(data.errors).flat()[0] : null;
                    statusEl.innerHTML = '<span class="text-rose-400 flex items-center gap-1"><i class="fa-solid fa-triangle-exclamation"></i><span>فشل الحفظ</span></span>';
                    showToast(firstValidationError || data.message || 'حدث خطأ أثناء الحفظ', 'error');
                }
            } catch (err) {
                statusEl.innerHTML = '<span class="text-rose-400 flex items-center gap-1"><i class="fa-solid fa-triangle-exclamation"></i><span>خطأ في الاتصال</span></span>';
                showToast('تعذر حفظ البيانات، يرجى التحقق من الاتصال والمحاولة مجدداً.', 'error');
            } finally {
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="fa-solid fa-floppy-disk text-xs"></i><span>حفظ ونشر</span>';
            }
        }

        // AI Copywriter Generation
        async function generateAiText(type, targetId, btn) {
            const businessName = document.getElementById('heroBusinessName').value || "{{ $site->business_name }}";
            const theme = document.getElementById('selectedThemeInput').value || "{{ $site->theme }}";

            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-[10px]"></i> جاري الصياغة...';
            btn.disabled = true;

            try {
                const response = await fetch("{{ route('tenant.ai.generate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        type: type,
                        business_name: businessName,
                        theme: theme
                    })
                });

                const data = await response.json();
                if (data.success && data.text) {
                    document.getElementById(targetId).value = data.text;
                    markUnsavedChanges();
                    showToast('تمت صياغة النص بنجاح — اضغط حفظ ونشر لتطبيقه.');
                } else {
                    showToast('تعذر توليد النص الذكي حالياً.', 'error');
                }
            } catch (err) {
                showToast('تعذر توليد النص الذكي حالياً.', 'error');
            } finally {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>
