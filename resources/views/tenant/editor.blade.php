<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تصميم المتجر وباني الصفحات &middot; {{ $site->business_name }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Cairo:wght@400;500;600;700;800&family=Alexandria:wght@400;500;600;700;800&family=Readex+Pro:wght@400;500;600;700&family=Almarai:wght@400;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['IBM Plex Sans Arabic', 'Cairo', 'sans-serif'],
                        display: ['Alexandria', 'IBM Plex Sans Arabic', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'IBM Plex Sans Arabic', 'Cairo', sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, .font-display { font-family: 'Alexandria', 'IBM Plex Sans Arabic', sans-serif; }
        .dir-ltr { direction: ltr; unicode-bidi: embed; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #F6F9FF; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #D4DFEC; border-radius: 999px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .theme-card.active { border-color: #39176E; background-color: #F6F9FF; box-shadow: 0 0 0 1px #39176E; }
        .studio-tab-btn.active { background-color: #FFFFFF; color: #39176E; box-shadow: 0 2px 8px -2px rgba(1, 0, 58, 0.14); font-weight: 700; }
        .editor-section-item.is-dragging { opacity: 0.45; border-style: dashed; border-color: #39176E; background-color: #EFE4FF; }
        .editor-section-item.drag-over-target { border-color: #FD6903; box-shadow: 0 -2px 0 0 #FD6903; }
        .refak-dropzone.is-dragover { border-color: #39176E !important; background-color: rgba(239, 228, 255, 0.35) !important; }
    </style>
</head>
<body class="h-[100dvh] flex flex-col bg-[#01003A] text-slate-100 overflow-hidden select-none" data-ui="editor">

    @php
        $orderedKeys = $site->getOrderedSections();
        $customSectionsList = $customSections ?? $site->custom_sections;
        $customSectionsMap = collect($customSectionsList)->keyBy(fn ($s) => 'custom:' . $s['id']);

        $sectionTitles = [
            'hero' => ['name' => 'الواجهة الرئيسية (Hero)', 'icon' => 'fa-window-maximize', 'toggle' => null, 'pinned' => true, 'anchor' => 'hero', 'inspector' => 'hero'],
            'partners' => ['name' => 'شركاء النجاح والعملاء', 'icon' => 'fa-handshake', 'toggle' => 'toggle_partners', 'pinned' => false, 'anchor' => 'partners', 'inspector' => 'partners'],
            'about' => ['name' => 'من نحن وقصة العلامة', 'icon' => 'fa-building-user', 'toggle' => 'toggle_about', 'pinned' => false, 'anchor' => 'about', 'inspector' => 'about'],
            'stats' => ['name' => 'الأرقام والإنجازات', 'icon' => 'fa-chart-line', 'toggle' => 'toggle_stats', 'pinned' => false, 'anchor' => 'stats', 'inspector' => 'stats'],
            'features' => ['name' => 'مميزات النشاط (Features)', 'icon' => 'fa-star', 'toggle' => 'toggle_features', 'pinned' => false, 'anchor' => 'features', 'inspector' => 'features'],
            'countdown' => ['name' => 'العدّاد التنازلي للعرض', 'icon' => 'fa-hourglass-half', 'toggle' => 'toggle_countdown', 'pinned' => false, 'anchor' => 'countdown', 'inspector' => 'countdown'],
            'products' => ['name' => 'المنتجات والكتالوج', 'icon' => 'fa-bag-shopping', 'toggle' => null, 'pinned' => true, 'anchor' => 'products', 'inspector' => 'products'],
            'services' => ['name' => 'الخدمات والباقات', 'icon' => 'fa-briefcase', 'toggle' => 'toggle_services', 'pinned' => false, 'anchor' => 'services', 'inspector' => 'services'],
            'process' => ['name' => 'آلية العمل وخطوات الطلب', 'icon' => 'fa-list-check', 'toggle' => 'toggle_process', 'pinned' => false, 'anchor' => 'process', 'inspector' => 'process'],
            'gallery' => ['name' => 'معرض الأعمال والصور', 'icon' => 'fa-images', 'toggle' => 'toggle_gallery', 'pinned' => false, 'anchor' => 'gallery', 'inspector' => 'gallery'],
            'testimonials' => ['name' => 'آراء وتجارب العملاء', 'icon' => 'fa-comments', 'toggle' => 'toggle_testimonials', 'pinned' => false, 'anchor' => 'testimonials', 'inspector' => 'testimonials'],
            'faq' => ['name' => 'الأسئلة الشائعة (FAQ)', 'icon' => 'fa-circle-question', 'toggle' => 'toggle_faq', 'pinned' => false, 'anchor' => 'faq', 'inspector' => 'faq'],
            'cta' => ['name' => 'بانر العرض الخاص (CTA)', 'icon' => 'fa-bullhorn', 'toggle' => 'toggle_cta', 'pinned' => false, 'anchor' => 'cta-banner', 'inspector' => 'cta'],
            'contact' => ['name' => 'نموذج التواصل السريع', 'icon' => 'fa-paper-plane', 'toggle' => 'toggle_contact_form', 'pinned' => false, 'anchor' => 'contact', 'inspector' => 'contact'],
            'map' => ['name' => 'خريطة الموقع الجغرافي', 'icon' => 'fa-location-dot', 'toggle' => 'toggle_map', 'pinned' => false, 'anchor' => 'map', 'inspector' => 'map'],
        ];

        $activeStandardKeys = [];
        $hiddenStandardKeys = [];
        foreach ($orderedKeys as $k) {
            if (str_starts_with($k, 'custom:')) {
                continue;
            }
            if (!isset($sectionTitles[$k])) {
                continue;
            }
            $tg = $sectionTitles[$k]['toggle'];
            $isVis = $tg ? $site->isSectionVisible(str_replace('toggle_', '', $tg)) : true;
            if ($isVis) {
                $activeStandardKeys[] = $k;
            } else {
                $hiddenStandardKeys[] = $k;
            }
        }

        $edHeader = $site->effective_header;
        $edFooter = $site->effective_footer;
        $editorCta = $site->custom_fields['cta'] ?? [];
        $editorCountdown = is_array($site->custom_fields['countdown'] ?? null) ? $site->custom_fields['countdown'] : [];
    @endphp

    <!-- Top Studio Bar (Refak Midnight Navy & Indigo) -->
    <header class="h-14 bg-[#01003A] border-b border-white/10 px-4 flex items-center justify-between shrink-0 z-30">
        <!-- Right: Back + Store Identity + Status -->
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('tenant.dashboard') }}" class="flex items-center gap-2 text-xs font-semibold text-white/80 hover:text-white transition px-2.5 py-1.5 rounded-lg hover:bg-white/10 shrink-0" title="العودة للوحة التحكم">
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                <span class="hidden sm:inline">لوحة التحكم</span>
            </a>

            <span class="h-4 w-px bg-white/15 hidden sm:inline-block"></span>

            <div class="flex items-center gap-2 min-w-0">
                <span class="font-display text-[13px] font-bold text-white max-w-[140px] sm:max-w-[200px] truncate">{{ $site->business_name }}</span>
                <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-[#39176E] text-[#EFE4FF] border border-white/15 hidden md:inline-block shrink-0">
                    {{ $currentTheme['name'] ?? $site->theme }}
                </span>
            </div>
        </div>

        <!-- Center: Responsive Device Switcher -->
        <div class="hidden sm:flex items-center gap-1 bg-white/5 border border-white/10 p-1 rounded-xl">
            <button type="button" onclick="setDevice('desktop')" id="btnDeviceDesktop" class="px-3 py-1.5 rounded-lg text-xs font-medium text-white bg-[#39176E] shadow-sm flex items-center gap-1.5 transition" title="عرض شاشة الكمبيوتر (100%)">
                <i class="fa-solid fa-desktop text-xs"></i>
                <span class="hidden md:inline">كمبيوتر</span>
            </button>
            <button type="button" onclick="setDevice('tablet')" id="btnDeviceTablet" class="px-3 py-1.5 rounded-lg text-xs font-medium text-white/65 hover:text-white flex items-center gap-1.5 transition" title="عرض الأجهزة اللوحية (768px)">
                <i class="fa-solid fa-tablet-screen-button text-xs"></i>
                <span class="hidden md:inline">تابلت</span>
            </button>
            <button type="button" onclick="setDevice('mobile')" id="btnDeviceMobile" class="px-3 py-1.5 rounded-lg text-xs font-medium text-white/65 hover:text-white flex items-center gap-1.5 transition" title="عرض شاشات الجوال (390px)">
                <i class="fa-solid fa-mobile-screen text-xs"></i>
                <span class="hidden md:inline">جوال</span>
            </button>
            <button type="button" onclick="reloadPreview()" class="px-2 py-1.5 rounded-lg text-xs text-white/60 hover:text-white transition" title="تحديث المعاينة الحية">
                <i class="fa-solid fa-rotate-right text-xs"></i>
            </button>
        </div>

        <!-- Left: Status, Auto-Save, Fullscreen, Live Store Link & Save CTA -->
        <div class="flex items-center gap-2 shrink-0">
            <span id="saveStatus" class="text-[11px] font-medium text-white/70 hidden xl:flex items-center gap-1.5">
                <span class="text-emerald-400 flex items-center gap-1"><i class="fa-regular fa-circle-check"></i><span>جميع التعديلات محفوظة</span></span>
            </span>

            <label class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-white/85 hover:text-white cursor-pointer transition" title="حفظ التعديلات تلقائياً بعد التوقف عن الكتابة">
                <input type="checkbox" id="autoSaveToggle" onchange="toggleAutoSave(this.checked)" class="rounded border-white/30 text-[#FD6903] focus:ring-0">
                <span>حفظ تلقائي</span>
            </label>

            <button type="button" id="btnFullscreenPreview" onclick="toggleFullscreenPreview()" class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white/5 border border-white/10 text-white/80 hover:text-white hover:bg-white/10 transition text-xs" title="وضع ملء الشاشة (إخفاء القائمة الجانبية)">
                <i class="fa-solid fa-expand text-[11px]"></i>
                <span class="hidden lg:inline text-[11px]">ملء الشاشة</span>
            </button>

            <a href="{{ $site->public_url }}" target="_blank" class="text-white/75 hover:text-white p-2 rounded-lg hover:bg-white/10 transition text-xs flex items-center gap-1" title="فتح المتجر في تبويب جديد">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span class="hidden xl:inline text-[11px]">زيارة المتجر</span>
            </a>

            <button type="button" id="saveBtn" onclick="saveEditor()" class="bg-[#FD6903] hover:bg-[#E55D00] text-white px-4 sm:px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-sm transition cursor-pointer" title="حفظ ونشر (Ctrl+S)">
                <i class="fa-solid fa-floppy-disk text-xs"></i>
                <span>حفظ ونشر</span>
            </button>
        </div>
    </header>

    <!-- Mobile Mode Bar -->
    <div class="sm:hidden bg-[#01003A] border-b border-white/10 px-3 py-2 flex items-center gap-2 shrink-0 z-20">
        <button type="button" id="mobileModeEditBtn" onclick="setMobileEditorPane('edit')" class="flex-1 py-1.5 rounded-lg text-xs font-bold bg-[#39176E] text-white transition">
            <i class="fa-solid fa-layer-group ml-1"></i> تحرير الأقسام
        </button>
        <button type="button" id="mobileModePreviewBtn" onclick="setMobileEditorPane('preview')" class="flex-1 py-1.5 rounded-lg text-xs font-bold text-white/75 bg-white/10 transition">
            <i class="fa-solid fa-eye ml-1"></i> المعاينة الحية
        </button>
    </div>

    <!-- Main Studio Workspace -->
    <div class="flex-1 flex overflow-hidden">

        <!-- Sidebar Inspector Panel -->
        <aside id="editorInspectorPane" class="w-full sm:w-[400px] lg:w-[420px] bg-white text-[#01003A] border-l border-[#E4EEF0] flex flex-col shrink-0 z-20">

            <!-- 4-Tab Studio Mode Switcher -->
            <div class="p-2.5 border-b border-[#E4EEF0] bg-[#F6F9FF] shrink-0">
                <div class="grid grid-cols-4 gap-1 bg-[#E9EFF8] p-1 rounded-2xl text-[11px] font-semibold text-[#51627A]">
                    <button type="button" onclick="switchStudioTab('sections')" data-studio-tab="sections" class="studio-tab-btn active py-2 px-1.5 rounded-xl flex items-center justify-center gap-1 transition">
                        <i class="fa-solid fa-layer-group text-[11px]"></i>
                        <span>الأقسام</span>
                    </button>
                    <button type="button" onclick="switchStudioTab('theme')" data-studio-tab="theme" class="studio-tab-btn py-2 px-1.5 rounded-xl flex items-center justify-center gap-1 transition">
                        <i class="fa-solid fa-palette text-[11px]"></i>
                        <span>المظهر</span>
                    </button>
                    <button type="button" onclick="switchStudioTab('header-footer')" data-studio-tab="header-footer" class="studio-tab-btn py-2 px-1.5 rounded-xl flex items-center justify-center gap-1 transition">
                        <i class="fa-solid fa-sliders text-[11px]"></i>
                        <span>الهيدر</span>
                    </button>
                    <button type="button" onclick="switchStudioTab('contact')" data-studio-tab="contact" class="studio-tab-btn py-2 px-1.5 rounded-xl flex items-center justify-center gap-1 transition">
                        <i class="fa-solid fa-share-nodes text-[11px]"></i>
                        <span>التواصل</span>
                    </button>
                </div>
            </div>

            <!-- Unified Form wrapping all Studio Tabs -->
            <form id="editorForm" class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-4">
                @csrf
                <input type="hidden" name="theme" id="selectedThemeInput" value="{{ $site->theme }}">
                <input type="hidden" name="has_section_toggles" value="1">
                <input type="hidden" name="has_announcement_settings" value="1">
                <input type="hidden" name="has_extra_sections_content" value="1">
                <input type="hidden" name="has_countdown_settings" value="1">
                <input type="hidden" name="has_header_settings" value="1">
                <input type="hidden" name="has_footer_settings" value="1">
                <input type="hidden" name="has_social_links" value="1">
                <input type="hidden" name="has_custom_sections" value="1">

                <!-- ========================================================= -->
                <!-- TAB 1: SECTIONS PAGE BUILDER + FOCUSED INSPECTOR          -->
                <!-- ========================================================= -->
                <div id="studio-tab-sections" class="studio-tab-panel space-y-4">

                    <!-- Mode A: Active Sections Overview List -->
                    <div id="sectionsOverviewMode" class="space-y-4">
                        <!-- Add Section Primary Action -->
                        <div class="p-3.5 rounded-2xl bg-gradient-to-l from-[#39176E] to-[#01003A] text-white space-y-2.5 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-xs font-extrabold font-display">ترتيب الأقسام والظهور</h2>
                                    <p class="text-[11px] text-white/75">اسحب لإعادة الترتيب، أو أضف واحذف أي قسم بسهولة</p>
                                </div>
                                <span id="activeSectionsCountBadge" class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white/15 text-white tabular-nums shrink-0"></span>
                            </div>
                            <button type="button" onclick="openSectionLibraryModal()" id="openSectionLibraryBtn"
                                    class="w-full py-2.5 px-4 rounded-xl bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                                <i class="fa-solid fa-plus text-xs"></i>
                                <span>إضافة قسم جديد للموقع</span>
                            </button>
                        </div>

                        <!-- Quick Filter inside Sections -->
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-[#51627A]"></i>
                            <input type="text" id="sectionSearchInput" oninput="filterSectionCards(this.value)"
                                   placeholder="ابحث عن قسم لتعديله..."
                                   class="w-full h-9 text-xs bg-[#F6F9FF] border border-[#D4DFEC] rounded-xl pr-8 pl-3 text-[#01003A] placeholder-[#51627A] focus:outline-none focus:border-[#39176E]">
                        </div>

                        <!-- Active Visible Sections List (Drag & Drop + Reorder + Edit + Delete) -->
                        <div id="editorSectionList" class="space-y-2">
                            @foreach($orderedKeys as $secKey)
                                @if(str_starts_with($secKey, 'custom:'))
                                    @php $cSec = $customSectionsMap->get($secKey); @endphp
                                    @if($cSec)
                                        @php
                                            $cTypeLabel = match($cSec['type'] ?? 'split') {
                                                'banner' => 'بانر ترويجي',
                                                'video' => 'فيديو تعريفي',
                                                'highlights' => 'بطاقات مميزات',
                                                default => 'نص وصورة',
                                            };
                                            $cTypeIcon = match($cSec['type'] ?? 'split') {
                                                'banner' => 'fa-bullhorn',
                                                'video' => 'fa-circle-play',
                                                'highlights' => 'fa-table-cells-large',
                                                default => 'fa-table-columns',
                                            };
                                        @endphp
                                        <div class="editor-section-item group flex items-center justify-between gap-2 p-2.5 rounded-2xl border border-[#E2CEFF] bg-[#FAF7FF] hover:border-[#39176E] transition"
                                             draggable="true"
                                             data-key="{{ $secKey }}"
                                             data-custom-id="{{ $cSec['id'] }}"
                                             data-anchor="custom-sec-{{ $cSec['id'] }}">
                                            <input type="hidden" name="section_order[]" value="{{ $secKey }}">

                                            <div class="flex items-center gap-2 min-w-0 flex-1 cursor-pointer" onclick="openSectionInspector('{{ $secKey }}')">
                                                <span class="drag-handle cursor-grab active:cursor-grabbing text-[#39176E]/50 hover:text-[#39176E] px-1 shrink-0" title="اسحب لتغيير الترتيب">
                                                    <i class="fa-solid fa-grip-vertical text-xs"></i>
                                                </span>
                                                <span class="order-num w-5 h-5 rounded-full bg-[#39176E] text-white text-[10px] font-bold flex items-center justify-center tabular-nums shrink-0"></span>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <i class="fa-solid {{ $cTypeIcon }} text-[11px] text-[#39176E] shrink-0"></i>
                                                        <span class="section-display-title text-xs font-bold text-[#01003A] truncate">{{ $cSec['title'] ?: $cTypeLabel }}</span>
                                                    </div>
                                                    <span class="inline-block text-[10px] font-bold text-[#39176E] bg-[#EFE4FF] px-1.5 py-0.2 rounded mt-0.5">قسم مخصص &middot; {{ $cTypeLabel }}</span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-1 shrink-0">
                                                <button type="button" onclick="openSectionInspector('{{ $secKey }}')" class="px-2 py-1 rounded-lg text-[11px] font-bold bg-white border border-[#D4DFEC] text-[#39176E] hover:bg-[#39176E] hover:text-white transition" title="تعديل محتوى القسم">تعديل</button>
                                                <button type="button" onclick="scrollToPreviewSection('custom-sec-{{ $cSec['id'] }}')" class="p-1.5 text-[#51627A] hover:text-[#39176E]" title="معاينة في الصفحة"><i class="fa-solid fa-crosshairs text-[11px]"></i></button>
                                                <button type="button" onclick="moveEditorSection(this, -1)" class="p-1 text-[#51627A] hover:text-[#01003A]" title="لأعلى"><i class="fa-solid fa-chevron-up text-[10px]"></i></button>
                                                <button type="button" onclick="moveEditorSection(this, 1)" class="p-1 text-[#51627A] hover:text-[#01003A]" title="لأسفل"><i class="fa-solid fa-chevron-down text-[10px]"></i></button>
                                                <button type="button" onclick="duplicateCustomSection('{{ $cSec['id'] }}')" class="p-1.5 text-[#51627A] hover:text-[#39176E]" title="نسخ القسم"><i class="fa-regular fa-clone text-[11px]"></i></button>
                                                <button type="button" onclick="removeCustomSection(this, '{{ $cSec['id'] }}')" class="p-1.5 text-[#51627A] hover:text-rose-600" title="حذف القسم نهائياً"><i class="fa-regular fa-trash-can text-[11px]"></i></button>
                                            </div>
                                        </div>
                                    @endif
                                @elseif(isset($sectionTitles[$secKey]) && in_array($secKey, $activeStandardKeys, true))
                                    @php $meta = $sectionTitles[$secKey]; @endphp
                                    <div class="editor-section-item group flex items-center justify-between gap-2 p-2.5 rounded-2xl border border-[#E4EEF0] bg-white hover:border-[#39176E] transition"
                                         draggable="true"
                                         data-key="{{ $secKey }}"
                                         data-anchor="{{ $meta['anchor'] }}">
                                        <input type="hidden" name="section_order[]" value="{{ $secKey }}">
                                        @if($meta['toggle'])
                                            <input type="checkbox" name="{{ $meta['toggle'] }}" value="1" checked class="sr-only section-visibility-checkbox">
                                        @endif

                                        <div class="flex items-center gap-2 min-w-0 flex-1 cursor-pointer" onclick="openSectionInspector('{{ $secKey }}')">
                                            <span class="drag-handle cursor-grab active:cursor-grabbing text-slate-300 hover:text-[#39176E] px-1 shrink-0" title="اسحب لتغيير الترتيب">
                                                <i class="fa-solid fa-grip-vertical text-xs"></i>
                                            </span>
                                            <span class="order-num w-5 h-5 rounded-full bg-[#EFE4FF] text-[#39176E] text-[10px] font-bold flex items-center justify-center tabular-nums shrink-0"></span>
                                            <i class="fa-solid {{ $meta['icon'] }} text-xs text-[#39176E] shrink-0"></i>
                                            <span class="section-display-title text-xs font-bold text-[#01003A] truncate">{{ $meta['name'] }}</span>
                                        </div>

                                        <div class="flex items-center gap-1 shrink-0">
                                            <button type="button" onclick="openSectionInspector('{{ $secKey }}')" class="px-2 py-1 rounded-lg text-[11px] font-bold bg-[#F6F9FF] border border-[#E4EEF0] text-[#39176E] hover:bg-[#39176E] hover:text-white transition" title="تعديل القسم">تعديل</button>
                                            <button type="button" onclick="scrollToPreviewSection('{{ $meta['anchor'] }}')" class="p-1.5 text-[#51627A] hover:text-[#39176E]" title="انتقال للقسم في المعاينة"><i class="fa-solid fa-crosshairs text-[11px]"></i></button>
                                            <button type="button" onclick="moveEditorSection(this, -1)" class="p-1 text-[#51627A] hover:text-[#01003A]" title="تحريك لأعلى"><i class="fa-solid fa-chevron-up text-[10px]"></i></button>
                                            <button type="button" onclick="moveEditorSection(this, 1)" class="p-1 text-[#51627A] hover:text-[#01003A]" title="تحريك لأسفل"><i class="fa-solid fa-chevron-down text-[10px]"></i></button>
                                            @if(!$meta['pinned'])
                                                <button type="button" onclick="removeStandardSection(this, '{{ $secKey }}')" class="p-1.5 text-[#51627A] hover:text-rose-600" title="حذف القسم من الصفحة"><i class="fa-regular fa-trash-can text-[11px]"></i></button>
                                            @else
                                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-[#F6F9FF] text-[#51627A] font-semibold" title="قسم أساسي">أساسي</span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <!-- Hidden / Removed Standard Sections Tray -->
                        <div id="hiddenSectionsWrapper" class="pt-3 border-t border-[#EFF3F8] {{ empty($hiddenStandardKeys) ? 'hidden' : '' }}">
                            <button type="button" onclick="document.getElementById('hiddenSectionsList').classList.toggle('hidden')" class="w-full flex items-center justify-between text-xs font-bold text-[#51627A] hover:text-[#01003A] py-1.5">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-regular fa-eye-slash text-xs"></i>
                                    <span>أقسام محذوفة / غير معروضة (<span id="hiddenSectionsCount">{{ count($hiddenStandardKeys) }}</span>)</span>
                                </span>
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </button>
                            <div id="hiddenSectionsList" class="mt-2 space-y-1.5">
                                @foreach($hiddenStandardKeys as $hKey)
                                    @php $hMeta = $sectionTitles[$hKey]; @endphp
                                    <div class="editor-hidden-item flex items-center justify-between gap-2 p-2.5 rounded-xl border border-dashed border-[#D4DFEC] bg-[#FAFBFD] text-xs"
                                         data-key="{{ $hKey }}"
                                         data-anchor="{{ $hMeta['anchor'] }}">
                                        <input type="hidden" name="section_order[]" value="{{ $hKey }}">
                                        @if($hMeta['toggle'])
                                            <input type="checkbox" name="{{ $hMeta['toggle'] }}" value="1" class="sr-only section-visibility-checkbox">
                                        @endif
                                        <div class="flex items-center gap-2 min-w-0">
                                            <i class="fa-solid {{ $hMeta['icon'] }} text-xs text-[#51627A]"></i>
                                            <span class="text-xs font-semibold text-[#51627A] truncate">{{ $hMeta['name'] }}</span>
                                        </div>
                                        <button type="button" onclick="restoreStandardSection('{{ $hKey }}')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition shrink-0">
                                            + إضافة
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Mode B: Focused Single-Section Inspector (Back button + targeted fields) -->
                    <div id="sectionInspectorMode" class="hidden space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-[#EFF3F8]">
                            <button type="button" onclick="closeSectionInspector()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-[#F6F9FF] border border-[#D4DFEC] text-[#01003A] hover:border-[#39176E] transition">
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                                <span>كل الأقسام</span>
                            </button>
                            <span id="focusedInspectorTitle" class="text-xs font-extrabold text-[#39176E] truncate max-w-[190px]">تعديل القسم</span>
                            <button type="button" id="focusedPreviewScrollBtn" class="p-2 rounded-xl bg-[#EFE4FF]/60 text-[#39176E] hover:bg-[#39176E] hover:text-white transition text-xs" title="الانتقال لهذا القسم في المعاينة">
                                <i class="fa-solid fa-crosshairs"></i>
                            </button>
                        </div>

                        <!-- Inspector: HERO -->
                        <div id="inspector-for-hero" class="section-inspector-panel hidden space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-[#01003A] mb-1">اسم النشاط / المتجر</label>
                                <input type="text" name="business_name" id="heroBusinessName" value="{{ $site->business_name }}" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-bold">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#01003A] mb-1">الشارة الترويجية (Hero Badge)</label>
                                <input type="text" name="hero_badge" value="{{ $site->hero_badge }}" placeholder="مثال: جودة مضمونة وسرعة في التوصيل" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-xs font-bold text-[#01003A]">العنوان الرئيسي الجذاب (Tagline)</label>
                                    <button type="button" onclick="generateAiText('tagline', 'heroTaglineInput', this)" class="text-[11px] font-bold text-[#39176E] hover:text-[#FD6903] transition">
                                        <i class="fa-solid fa-wand-magic-sparkles text-[10px]"></i> صياغة ذكية
                                    </button>
                                </div>
                                <textarea name="tagline" id="heroTaglineInput" rows="2" oninput="syncLiveHeroText('tagline', this.value)" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">{{ $site->tagline }}</textarea>
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-xs font-bold text-[#01003A]">الوصف الرئيسي للواجهة</label>
                                    <button type="button" onclick="generateAiText('hero_description', 'heroDescInput', this)" class="text-[11px] font-bold text-[#39176E] hover:text-[#FD6903] transition">
                                        <i class="fa-solid fa-wand-magic-sparkles text-[10px]"></i> صياغة ذكية
                                    </button>
                                </div>
                                <textarea name="hero_description" id="heroDescInput" rows="3" oninput="syncLiveHeroText('description', this.value)" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">{{ $site->hero_description }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#01003A] mb-1">نص زر الدعوة للطلب (CTA Button)</label>
                                <input type="text" name="cta_text" value="{{ $site->cta_text ?? 'تواصل معنا عبر واتساب' }}" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            </div>
                            <div class="space-y-2 pt-2 border-t border-[#EFF3F8]">
                                <label class="block text-xs font-bold text-[#01003A]">صورة الواجهة (Hero Image)</label>
                                <div class="refak-dropzone border-2 border-dashed border-[#D4DFEC] hover:border-[#39176E] rounded-2xl bg-[#FAFBFD] p-3 cursor-pointer transition flex items-center gap-3"
                                     data-dropzone-target="editorHeroFileInput"
                                     data-preview-img="editorHeroImgPreview"
                                     data-meta-label="editorHeroFileMeta">
                                    <input type="file" id="editorHeroFileInput" name="hero_image_file" accept="image/*" class="sr-only">
                                    <div class="w-14 h-14 rounded-xl bg-white border border-[#E4EEF0] flex items-center justify-center overflow-hidden shrink-0">
                                        <img id="editorHeroImgPreview" src="{{ $site->hero_image ? $site->hero_image_url : '' }}" alt="Hero" class="{{ $site->hero_image ? '' : 'hidden' }} w-full h-full object-cover">
                                        <i id="editorHeroImgPreviewFallback" class="fa-regular fa-image text-base text-[#39176E] {{ $site->hero_image ? 'hidden' : '' }}"></i>
                                    </div>
                                    <div class="min-w-0 flex-1 text-right">
                                        <span class="text-xs font-bold text-[#01003A] block">اسحب الصورة هنا أو اضغط للرفع</span>
                                        <span id="editorHeroFileMeta" class="text-[11px] text-[#51627A] block truncate">PNG, JPG, WEBP — أو أدخل الرابط أدناه</span>
                                    </div>
                                </div>
                                <input type="text" name="hero_image" value="{{ $site->hero_image }}" placeholder="https://images.unsplash.com/..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                            </div>
                        </div>

                        <!-- Inspector: ABOUT -->
                        <div id="inspector-for-about" class="section-inspector-panel hidden space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-[#01003A] mb-1">عنوان قسم من نحن</label>
                                <input type="text" name="about_title" value="{{ $site->about_title ?? 'نبذة عن المتجر' }}" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#01003A] mb-1">قصة النشاط وتفاصيله</label>
                                <textarea name="about_text" rows="4" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">{{ $site->about_text }}</textarea>
                            </div>
                            <div class="space-y-2 pt-2 border-t border-[#EFF3F8]">
                                <label class="block text-xs font-bold text-[#01003A]">صورة قسم من نحن</label>
                                <div class="refak-dropzone border-2 border-dashed border-[#D4DFEC] hover:border-[#39176E] rounded-2xl bg-[#FAFBFD] p-3 cursor-pointer transition flex items-center gap-3"
                                     data-dropzone-target="editorAboutFileInput"
                                     data-preview-img="editorAboutImgPreview"
                                     data-meta-label="editorAboutFileMeta">
                                    <input type="file" id="editorAboutFileInput" name="about_image_file" accept="image/*" class="sr-only">
                                    <div class="w-14 h-14 rounded-xl bg-white border border-[#E4EEF0] flex items-center justify-center overflow-hidden shrink-0">
                                        <img id="editorAboutImgPreview" src="{{ $site->about_image ? $site->about_image_url : '' }}" alt="About" class="{{ $site->about_image ? '' : 'hidden' }} w-full h-full object-cover">
                                        <i id="editorAboutImgPreviewFallback" class="fa-regular fa-image text-base text-[#39176E] {{ $site->about_image ? 'hidden' : '' }}"></i>
                                    </div>
                                    <div class="min-w-0 flex-1 text-right">
                                        <span class="text-xs font-bold text-[#01003A] block">اسحب صورة أو اضغط لاختيار ملف</span>
                                        <span id="editorAboutFileMeta" class="text-[11px] text-[#51627A] block truncate">أو الصق رابطاً مباشراً بالأسفل</span>
                                    </div>
                                </div>
                                <input type="text" name="about_image" value="{{ $site->about_image }}" placeholder="https://images.unsplash.com/..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                            </div>
                        </div>

                        <!-- Inspector: CTA BANNER -->
                        <div id="inspector-for-cta" class="section-inspector-panel hidden space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-[#01003A] mb-1">عنوان بانر العرض الخاص</label>
                                <input type="text" name="cta_banner_title" value="{{ $editorCta['title'] ?? '' }}" placeholder="مثال: هل لديك مشروع؟ تواصل معنا اليوم" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#01003A] mb-1">وصف البانر</label>
                                <textarea name="cta_banner_subtitle" rows="3" placeholder="وصف مختصر يشجع الزائر على الطلب..." class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">{{ $editorCta['subtitle'] ?? '' }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-xs font-bold text-[#01003A] mb-1">الشارة المصغرة</label>
                                    <input type="text" name="cta_banner_badge" value="{{ $editorCta['badge'] ?? '' }}" placeholder="عرض خاص" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#01003A] mb-1">نص زر البانر</label>
                                    <input type="text" name="cta_banner_button" value="{{ $editorCta['button_text'] ?? '' }}" placeholder="اطلب الآن" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                </div>
                            </div>
                        </div>

                        <!-- Inspector: COUNTDOWN -->
                        <div id="inspector-for-countdown" class="section-inspector-panel hidden space-y-3">
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">شارة العرض</label>
                                    <input type="text" name="countdown_badge" value="{{ $editorCountdown['badge'] ?? '' }}" placeholder="عرض موسمي محدود" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">كود الخصم</label>
                                    <input type="text" name="countdown_discount_code" value="{{ $editorCountdown['discount_code'] ?? '' }}" placeholder="SAVE25" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-mono dir-ltr text-left">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#01003A] mb-1">عنوان العرض</label>
                                <input type="text" name="countdown_title" value="{{ $editorCountdown['title'] ?? '' }}" placeholder="خصم 25% قبل انتهاء العدّاد" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#01003A] mb-1">وصف العرض</label>
                                <input type="text" name="countdown_subtitle" value="{{ $editorCountdown['subtitle'] ?? '' }}" placeholder="تفاصيل إضافية عن العرض..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#01003A] mb-1">موعد انتهاء العرض</label>
                                <input type="datetime-local" name="countdown_end_at" value="{{ $editorCountdown['end_at'] ?? '' }}" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">نص الزر</label>
                                    <input type="text" name="countdown_button_text" value="{{ $editorCountdown['button_text'] ?? '' }}" placeholder="اغتنم العرض الآن" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">رابط الزر</label>
                                    <input type="text" name="countdown_button_url" value="{{ $editorCountdown['button_url'] ?? '' }}" placeholder="#contact" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                                </div>
                            </div>
                        </div>

                        <!-- Inspector: INLINE LIST EDITORS (Stats, Process, FAQ, Services, Testimonials) -->
                        <div id="inspector-for-stats" class="section-inspector-panel hidden space-y-3">
                            <input type="hidden" name="stats_present" value="1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#01003A]">بطاقات الأرقام والإنجازات</span>
                                <button type="button" onclick="addEditorStatRow()" class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">+ إضافة رقم</button>
                            </div>
                            <div id="editorStatsContainer" class="space-y-2">
                                @foreach(($site->effective_stats ?? []) as $st)
                                    <div class="p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] grid grid-cols-12 gap-2 items-center">
                                        <input type="text" name="stats_values[]" value="{{ $st['value'] ?? '' }}" placeholder="+150" class="col-span-4 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold">
                                        <input type="text" name="stats_labels[]" value="{{ $st['label'] ?? '' }}" placeholder="مشروع منجز" class="col-span-7 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">
                                        <button type="button" onclick="this.closest('div').remove(); markUnsavedChanges();" class="col-span-1 text-[#51627A] hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div id="inspector-for-faq" class="section-inspector-panel hidden space-y-3">
                            <input type="hidden" name="faq_present" value="1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#01003A]">الأسئلة الشائعة (تُضاف لسيو Google)</span>
                                <button type="button" onclick="addEditorFaqRow()" class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">+ إضافة سؤال</button>
                            </div>
                            <div id="editorFaqContainer" class="space-y-2.5">
                                @foreach(($site->effective_faqs ?? []) as $fq)
                                    <div class="editor-inline-row p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] space-y-1.5 relative">
                                        <div class="flex items-center gap-2">
                                            <input type="text" name="faq_questions[]" value="{{ $fq['question'] ?? '' }}" placeholder="السؤال..." class="flex-1 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold">
                                            <button type="button" onclick="this.closest('.editor-inline-row').remove(); markUnsavedChanges();" class="text-[#51627A] hover:text-rose-600 px-1"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                        </div>
                                        <textarea name="faq_answers[]" rows="2" placeholder="الإجابة الواضحة..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">{{ $fq['answer'] ?? '' }}</textarea>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div id="inspector-for-services" class="section-inspector-panel hidden space-y-3">
                            <input type="hidden" name="has_services_settings" value="1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#01003A]">الخدمات والباقات المعروضة</span>
                                <button type="button" onclick="addEditorServiceRow()" class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">+ إضافة خدمة</button>
                            </div>
                            <div id="editorServicesContainer" class="space-y-2.5">
                                @foreach(($site->services ?? []) as $srv)
                                    <div class="editor-inline-row p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <input type="text" name="services_titles[]" value="{{ $srv['title'] ?? '' }}" placeholder="اسم الخدمة" class="flex-1 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold">
                                            <input type="text" name="services_prices[]" value="{{ $srv['price'] ?? '' }}" placeholder="السعر" class="w-20 text-xs px-2 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">
                                            <button type="button" onclick="this.closest('.editor-inline-row').remove(); markUnsavedChanges();" class="text-[#51627A] hover:text-rose-600 px-1"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                        </div>
                                        <input type="text" name="services_descs[]" value="{{ $srv['description'] ?? '' }}" placeholder="وصف مختصر..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div id="inspector-for-process" class="section-inspector-panel hidden space-y-3">
                            <input type="hidden" name="process_present" value="1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#01003A]">خطوات آلية العمل</span>
                                <button type="button" onclick="addEditorProcessRow()" class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">+ إضافة خطوة</button>
                            </div>
                            <div id="editorProcessContainer" class="space-y-2.5">
                                @foreach(($site->effective_process ?? []) as $pr)
                                    <div class="editor-inline-row p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <input type="text" name="process_titles[]" value="{{ $pr['title'] ?? '' }}" placeholder="عنوان الخطوة" class="flex-1 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold">
                                            <button type="button" onclick="this.closest('.editor-inline-row').remove(); markUnsavedChanges();" class="text-[#51627A] hover:text-rose-600 px-1"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                        </div>
                                        <input type="text" name="process_descs[]" value="{{ $pr['description'] ?? '' }}" placeholder="شرح مختصر..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div id="inspector-for-testimonials" class="section-inspector-panel hidden space-y-3">
                            <input type="hidden" name="has_testimonials_settings" value="1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#01003A]">آراء وتجارب العملاء</span>
                                <button type="button" onclick="addEditorTestimonialRow()" class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">+ إضافة رأي</button>
                            </div>
                            <div id="editorTestimonialsContainer" class="space-y-2.5">
                                @foreach(($site->testimonials ?? []) as $tm)
                                    <div class="editor-inline-row p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <input type="text" name="testimonials_names[]" value="{{ $tm['name'] ?? '' }}" placeholder="اسم العميل" class="flex-1 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold">
                                            <input type="text" name="testimonials_roles[]" value="{{ $tm['role'] ?? '' }}" placeholder="الصفة" class="w-24 text-xs px-2 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">
                                            <button type="button" onclick="this.closest('.editor-inline-row').remove(); markUnsavedChanges();" class="text-[#51627A] hover:text-rose-600 px-1"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                        </div>
                                        <textarea name="testimonials_quotes[]" rows="2" placeholder="نص التقييم..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">{{ $tm['quote'] ?? '' }}</textarea>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Inspector: Quick Redirect Helpers for Catalog/Gallery/Partners Sections -->
                        <div id="inspector-for-shortcut" class="section-inspector-panel hidden space-y-4">
                            <div class="p-4 rounded-2xl bg-[#F6F9FF] border border-[#E4EEF0] space-y-3 text-center">
                                <div class="w-11 h-11 rounded-2xl bg-[#EFE4FF] text-[#39176E] mx-auto flex items-center justify-center">
                                    <i class="fa-solid fa-cubes text-base"></i>
                                </div>
                                <div class="space-y-1">
                                    <h4 id="shortcutInspectorHeading" class="text-xs font-extrabold text-[#01003A]">إدارة محتوى هذا القسم</h4>
                                    <p id="shortcutInspectorDesc" class="text-[11px] text-[#51627A] leading-relaxed">يُدار محتوى هذا القسم من قوائم الكتالوج والبيانات المنظمة في لوحة التحكم، بينما يمكنك إخفاؤه أو سحبه لترتيبه هنا مباشرة.</p>
                                </div>
                                <a id="shortcutDashboardLink" href="{{ route('tenant.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#39176E] hover:bg-[#01003A] text-white transition">
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    <span id="shortcutDashboardLabel">إدارة العناصر في لوحة التحكم</span>
                                </a>
                            </div>
                        </div>

                        <!-- Dynamic Custom Section Inspectors Container -->
                        <div id="customSectionInspectorsContainer">
                            @foreach($customSectionsList as $cSec)
                                <div id="inspector-for-custom:{{ $cSec['id'] }}" class="section-inspector-panel custom-inspector-panel hidden space-y-3" data-custom-id="{{ $cSec['id'] }}">
                                    <input type="hidden" name="custom_sections[{{ $cSec['id'] }}][id]" value="{{ $cSec['id'] }}">
                                    <input type="hidden" name="custom_sections[{{ $cSec['id'] }}][visible]" value="1">

                                    <div class="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label class="block text-[11px] font-bold text-[#01003A] mb-1">نمط القسم</label>
                                            <select name="custom_sections[{{ $cSec['id'] }}][type]" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                                <option value="split" {{ ($cSec['type'] ?? '') === 'split' ? 'selected' : '' }}>نص وصورة</option>
                                                <option value="banner" {{ ($cSec['type'] ?? '') === 'banner' ? 'selected' : '' }}>بانر إعلاني</option>
                                                <option value="video" {{ ($cSec['type'] ?? '') === 'video' ? 'selected' : '' }}>فيديو تعريفي</option>
                                                <option value="highlights" {{ ($cSec['type'] ?? '') === 'highlights' ? 'selected' : '' }}>بطاقات مميزات</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-[#01003A] mb-1">لون الخلفية</label>
                                            <select name="custom_sections[{{ $cSec['id'] }}][theme_style]" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                                <option value="light" {{ ($cSec['theme_style'] ?? 'light') === 'light' ? 'selected' : '' }}>فاتح نظيف</option>
                                                <option value="dark" {{ ($cSec['theme_style'] ?? '') === 'dark' ? 'selected' : '' }}>داكن فخم</option>
                                                <option value="brand" {{ ($cSec['theme_style'] ?? '') === 'brand' ? 'selected' : '' }}>بلون الهوية الرئيسي</option>
                                            </select>
                                        </div>
                                    </div>

                                        <div class="grid grid-cols-2 gap-2.5">
                                            <div>
                                                <label class="block text-[11px] font-bold text-[#01003A] mb-1">الشارة المصغرة</label>
                                                <input type="text" name="custom_sections[{{ $cSec['id'] }}][badge]" value="{{ $cSec['badge'] }}" oninput="syncLiveCustomField('{{ $cSec['id'] }}', 'badge', this.value)" placeholder="جديد" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-[#01003A] mb-1">تموضع الصورة</label>
                                                <select name="custom_sections[{{ $cSec['id'] }}][layout]" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                                    <option value="image_left" {{ ($cSec['layout'] ?? 'image_left') === 'image_left' ? 'selected' : '' }}>صورة يسار / نص يمين</option>
                                                    <option value="image_right" {{ ($cSec['layout'] ?? '') === 'image_right' ? 'selected' : '' }}>صورة يمين / نص يسار</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-[#01003A] mb-1">عنوان القسم الرئيسي</label>
                                            <input type="text" name="custom_sections[{{ $cSec['id'] }}][title]" value="{{ $cSec['title'] }}" oninput="syncCustomCardTitle('{{ $cSec['id'] }}', this.value); syncLiveCustomField('{{ $cSec['id'] }}', 'title', this.value)" placeholder="عنوان القسم..." class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-bold">
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-[#01003A] mb-1">عنوان فرعي (اختياري)</label>
                                            <input type="text" name="custom_sections[{{ $cSec['id'] }}][subtitle]" value="{{ $cSec['subtitle'] }}" oninput="syncLiveCustomField('{{ $cSec['id'] }}', 'subtitle', this.value)" placeholder="جملة تعريفية قصيرة..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-bold text-[#01003A] mb-1">المحتوى والوصف</label>
                                            <textarea name="custom_sections[{{ $cSec['id'] }}][content]" rows="3" oninput="syncLiveCustomField('{{ $cSec['id'] }}', 'content', this.value)" placeholder="اكتب تفاصيل القسم هنا..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">{{ $cSec['content'] }}</textarea>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2.5">
                                            <div>
                                                <label class="block text-[11px] font-bold text-[#01003A] mb-1">نص الزر (اختياري)</label>
                                                <input type="text" name="custom_sections[{{ $cSec['id'] }}][button_text]" value="{{ $cSec['button_text'] }}" oninput="syncLiveCustomField('{{ $cSec['id'] }}', 'button_text', this.value)" placeholder="اطلب الآن" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                            </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-[#01003A] mb-1">رابط الزر</label>
                                            <input type="text" name="custom_sections[{{ $cSec['id'] }}][button_url]" value="{{ $cSec['button_url'] }}" placeholder="#contact أو https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-[#01003A] mb-1">رابط فيديو (YouTube / Vimeo - لنمط الفيديو)</label>
                                        <input type="text" name="custom_sections[{{ $cSec['id'] }}][video_url]" value="{{ $cSec['video_url'] }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                                    </div>

                                    <div class="space-y-1.5 pt-2 border-t border-[#EFF3F8]">
                                        <label class="block text-[11px] font-bold text-[#01003A]">صورة القسم (لنص وصورة)</label>
                                        <div class="refak-dropzone border-2 border-dashed border-[#D4DFEC] hover:border-[#39176E] rounded-2xl bg-[#FAFBFD] p-2.5 cursor-pointer transition flex items-center gap-3"
                                             data-dropzone-target="customSecFile_{{ $cSec['id'] }}"
                                             data-preview-img="customSecPrev_{{ $cSec['id'] }}"
                                             data-meta-label="customSecMeta_{{ $cSec['id'] }}">
                                            <input type="file" id="customSecFile_{{ $cSec['id'] }}" name="custom_section_files[{{ $cSec['id'] }}]" accept="image/*" class="sr-only">
                                            <div class="w-12 h-12 rounded-xl bg-white border border-[#E4EEF0] flex items-center justify-center overflow-hidden shrink-0">
                                                <img id="customSecPrev_{{ $cSec['id'] }}" src="{{ !empty($cSec['image_url']) ? $cSec['image_url'] : '' }}" alt="{{ $cSec['title'] }}" class="{{ !empty($cSec['image_url']) ? '' : 'hidden' }} w-full h-full object-cover">
                                                <i id="customSecPrev_{{ $cSec['id'] }}Fallback" class="fa-regular fa-image text-sm text-[#39176E] {{ !empty($cSec['image_url']) ? 'hidden' : '' }}"></i>
                                            </div>
                                            <div class="min-w-0 flex-1 text-right">
                                                <span class="text-xs font-bold text-[#01003A] block">اسحب أو اختر صورة للقسم</span>
                                                <span id="customSecMeta_{{ $cSec['id'] }}" class="text-[11px] text-[#51627A] block truncate">أو الصق رابط الصورة بالأسفل</span>
                                            </div>
                                        </div>
                                        <input type="text" name="custom_sections[{{ $cSec['id'] }}][image]" value="{{ $cSec['image'] }}" placeholder="https://images.unsplash.com/..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                                    </div>

                                    <div class="space-y-1.5 pt-2 border-t border-[#EFF3F8]">
                                        <label class="block text-[11px] font-bold text-[#01003A]">نقاط / بطاقات بارزة (حتى 4)</label>
                                        @for($bi = 0; $bi < 4; $bi++)
                                            <input type="text" name="custom_sections[{{ $cSec['id'] }}][bullets][]" value="{{ $cSec['bullets'][$bi] ?? '' }}" placeholder="نقطة أو ميزة {{ $bi + 1 }}" class="w-full text-xs px-3 py-1.5 rounded-lg border border-[#D4DFEC] bg-[#FAFBFD]">
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 2: THEME, COLORS STUDIO & TYPOGRAPHY                  -->
                <!-- ========================================================= -->
                <div id="studio-tab-theme" class="studio-tab-panel hidden space-y-5">
                    <!-- Colors & Typography -->
                    <div class="border border-[#E4EEF0] rounded-2xl p-4 bg-white space-y-4">
                        <div class="flex items-center justify-between border-b border-[#EFF3F8] pb-2.5">
                            <h3 class="text-xs font-extrabold text-[#01003A]">استوديو الألوان والخط العربي</h3>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#EFE4FF] text-[#39176E]">تطبيق فوري</span>
                        </div>

                        <!-- Curated Color Palettes -->
                        <div class="space-y-2">
                            <span class="text-[11px] font-semibold text-[#51627A] block">باليتات ألوان احترافية جاهزة:</span>
                            <div class="grid grid-cols-5 gap-2">
                                <button type="button" onclick="applyBrandPreset('#39176E', '#FD6903')" class="p-1.5 rounded-xl border border-[#E4EEF0] hover:border-[#39176E] flex items-center justify-center gap-1" title="أرجواني رفاق + برتقالي">
                                    <span class="w-4 h-4 rounded-full bg-[#39176E]"></span><span class="w-4 h-4 rounded-full bg-[#FD6903]"></span>
                                </button>
                                <button type="button" onclick="applyBrandPreset('#1e3a8a', '#0f172a')" class="p-1.5 rounded-xl border border-[#E4EEF0] hover:border-[#39176E] flex items-center justify-center gap-1" title="كحلي ملكي">
                                    <span class="w-4 h-4 rounded-full bg-[#1e3a8a]"></span><span class="w-4 h-4 rounded-full bg-[#0f172a]"></span>
                                </button>
                                <button type="button" onclick="applyBrandPreset('#065f46', '#10b981')" class="p-1.5 rounded-xl border border-[#E4EEF0] hover:border-[#39176E] flex items-center justify-center gap-1" title="زمردي فاخر">
                                    <span class="w-4 h-4 rounded-full bg-[#065f46]"></span><span class="w-4 h-4 rounded-full bg-[#10b981]"></span>
                                </button>
                                <button type="button" onclick="applyBrandPreset('#881337', '#be123c')" class="p-1.5 rounded-xl border border-[#E4EEF0] hover:border-[#39176E] flex items-center justify-center gap-1" title="عودي أنيق">
                                    <span class="w-4 h-4 rounded-full bg-[#881337]"></span><span class="w-4 h-4 rounded-full bg-[#be123c]"></span>
                                </button>
                                <button type="button" onclick="applyBrandPreset('#b45309', '#1c1917')" class="p-1.5 rounded-xl border border-[#E4EEF0] hover:border-[#39176E] flex items-center justify-center gap-1" title="عسلي دافئ">
                                    <span class="w-4 h-4 rounded-full bg-[#b45309]"></span><span class="w-4 h-4 rounded-full bg-[#1c1917]"></span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-[#01003A] mb-1">اللون الرئيسي</label>
                                <div class="flex items-center gap-1.5">
                                    <input type="color" id="primaryColorPicker" value="{{ $site->primary_color ?? '#39176E' }}" onchange="syncColorInput('primary', this.value)" class="w-9 h-9 rounded-lg cursor-pointer border border-[#D4DFEC] p-0.5 bg-white shrink-0">
                                    <input type="text" name="primary_color" id="primaryColorText" value="{{ $site->primary_color ?? '#39176E' }}" oninput="syncColorPicker('primary', this.value)" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] font-mono dir-ltr text-left">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#01003A] mb-1">اللون الثانوي</label>
                                <div class="flex items-center gap-1.5">
                                    <input type="color" id="secondaryColorPicker" value="{{ $site->secondary_color ?? '#01003A' }}" onchange="syncColorInput('secondary', this.value)" class="w-9 h-9 rounded-lg cursor-pointer border border-[#D4DFEC] p-0.5 bg-white shrink-0">
                                    <input type="text" name="secondary_color" id="secondaryColorText" value="{{ $site->secondary_color ?? '#01003A' }}" oninput="syncColorPicker('secondary', this.value)" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] font-mono dir-ltr text-left">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#01003A] mb-1">نوع الخط العربي الأساسي</label>
                            <select name="font_family" id="fontFamilySelect" onchange="previewFont(this.value)" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                <option value="Cairo" {{ ($site->font_family ?? 'Cairo') == 'Cairo' ? 'selected' : '' }}>خط القاهرة (Cairo) - عصري وواضح</option>
                                <option value="IBM Plex Sans Arabic" {{ ($site->font_family ?? '') == 'IBM Plex Sans Arabic' ? 'selected' : '' }}>آي بي إم بلكس (IBM Plex Sans Arabic) - رقمي ومهني</option>
                                <option value="Alexandria" {{ ($site->font_family ?? '') == 'Alexandria' ? 'selected' : '' }}>خط الإسكندرية (Alexandria) - فخم ومناسب للمتاجر</option>
                                <option value="Readex Pro" {{ ($site->font_family ?? '') == 'Readex Pro' ? 'selected' : '' }}>خط ريدكس برو (Readex Pro) - تقني وجريء</option>
                                <option value="Almarai" {{ ($site->font_family ?? '') == 'Almarai' ? 'selected' : '' }}>خط المراعي (Almarai) - رسمي ومرتب</option>
                                <option value="Tajawal" {{ ($site->font_family ?? '') == 'Tajawal' ? 'selected' : '' }}>خط تجوال (Tajawal) - انسيابي ومريح للعين</option>
                                <option value="Changa" {{ ($site->font_family ?? '') == 'Changa' ? 'selected' : '' }}>خط شانجا (Changa) - جريء للمطاعم والرياضة</option>
                            </select>
                        </div>

                        <!-- Logo -->
                        <div class="pt-3 border-t border-[#EFF3F8] space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-bold text-[#01003A]">الشعار الرئيسي (Logo)</label>
                                @if($site->logo)
                                    <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-semibold cursor-pointer">
                                        <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600">
                                        <span>حذف الشعار</span>
                                    </label>
                                @endif
                            </div>
                            <div class="refak-dropzone border-2 border-dashed border-[#D4DFEC] hover:border-[#39176E] rounded-2xl bg-[#FAFBFD] p-3 cursor-pointer transition flex items-center gap-3"
                                 data-dropzone-target="editorLogoFileInput"
                                 data-preview-img="editorLogoImgPreview"
                                 data-meta-label="editorLogoFileMeta">
                                <input type="file" id="editorLogoFileInput" name="logo_file" accept="image/*" class="sr-only">
                                <div class="w-12 h-12 rounded-xl bg-white border border-[#E4EEF0] flex items-center justify-center overflow-hidden shrink-0 p-1">
                                    <img id="editorLogoImgPreview" src="{{ $site->logo ? $site->logo_url : '' }}" alt="{{ $site->business_name }}" class="{{ $site->logo ? '' : 'hidden' }} w-full h-full object-contain">
                                    <i id="editorLogoImgPreviewFallback" class="fa-solid fa-stamp text-sm text-[#39176E] {{ $site->logo ? 'hidden' : '' }}"></i>
                                </div>
                                <div class="min-w-0 flex-1 text-right">
                                    <span class="text-xs font-bold text-[#01003A] block">اسحب أو اضغط لرفع الشعار</span>
                                    <span id="editorLogoFileMeta" class="text-[11px] text-[#51627A] block truncate">يفضل PNG بخلفية شفافة</span>
                                </div>
                            </div>
                            <input type="text" name="logo" value="{{ $site->logo }}" placeholder="https://domain.com/logo.png" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                        </div>
                    </div>

                    <!-- Theme Cards -->
                    <div class="border border-[#E4EEF0] rounded-2xl p-4 bg-white space-y-3">
                        <h3 class="text-xs font-extrabold text-[#01003A]">قالب وثيم المتجر</h3>
                        <div class="grid grid-cols-1 gap-2">
                            @foreach($themes as $key => $thm)
                                <div onclick="selectTheme('{{ $key }}')" id="theme-card-{{ $key }}" class="theme-card p-3 rounded-xl border border-[#E4EEF0] cursor-pointer hover:border-[#39176E] transition {{ $site->theme === $key ? 'active' : '' }}">
                                    <div class="flex items-center justify-between mb-1">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-6 h-6 rounded-lg text-white flex items-center justify-center text-[11px] shrink-0" style="background-color: {{ $thm['primary_color'] ?? '#39176E' }}">
                                                <i class="fa-solid {{ $thm['icon'] ?? 'fa-globe' }}"></i>
                                            </span>
                                            <span class="text-xs font-bold text-[#01003A] truncate">{{ $thm['name'] }}</span>
                                        </div>
                                        @if($site->theme === $key)
                                            <i class="fa-solid fa-circle-check text-[#39176E] text-xs shrink-0"></i>
                                        @endif
                                    </div>
                                    <span class="text-[11px] text-[#51627A] block">{{ $thm['category'] ?? 'متعدد الاستخدامات' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @php
                        $qfCfg = is_array($site->custom_fields['qafila'] ?? null) ? $site->custom_fields['qafila'] : [];
                        $qfDefaultCities = "الرياض | 24.71 | 46.68\nجدة | 21.49 | 39.19\nالدمام | 26.42 | 50.09\nالمدينة | 24.47 | 39.61\nتبوك | 28.38 | 36.57\nحائل | 27.52 | 41.69\nأبها | 18.22 | 42.5\nجازان | 16.89 | 42.55\nنجران | 17.49 | 44.13\nعرعر | 30.98 | 41.04";
                        $qfDefaultTypes = "عادية | 1 | 0\nسريعة | 1.6 | 0\nمبرّدة | 1.45 | 0";
                        $qfDefaultTrackSteps = "استلمنا الشحنة | وصلت مركز الفرز وأخذت رقمها.\nمحمّلة | مكانها محجوز على الشاحنة.\nعلى الطريق | السائق في طريقه لمدينة الوصول.\nخرجت للتوصيل | المندوب يتصل قبل وصوله.\nتم التسليم | يوصلك تأكيد باسم المستلم.";

                        $ayCfg = is_array($site->custom_fields['ayar'] ?? null) ? $site->custom_fields['ayar'] : [];
                        $ayDefaultPlan = "زيت المحرك والفلتر | 10000\nترصيص وتدوير الإطارات | 10000\nفلتر المكيف | 20000\nفحمات الفرامل | 40000\nالبطارية | 60000\nسائل التبريد | 80000";
                        $ayDefaultBranches = "الرياض | فرع العليا | طريق الملك فهد، الرياض | من 8 صباحًا إلى 11 مساءً\nالرياض | فرع الياسمين | طريق أنس بن مالك، الرياض | من 8 صباحًا إلى 11 مساءً\nالرياض | فرع الروضة | شارع خالد بن الوليد، الرياض | من 8 صباحًا إلى 11 مساءً\nجدة | فرع الروضة بجدة | شارع الأمير سلطان، جدة | من 8 صباحًا إلى 11 مساءً\nجدة | فرع أبحر | طريق الملك عبدالعزيز، جدة | من 8 صباحًا إلى 11 مساءً\nالدمام | فرع الشاطئ | طريق الخليج، الدمام | من 8 صباحًا إلى 11 مساءً\nالدمام | فرع الفيصلية | طريق الملك فهد، الدمام | من 8 صباحًا إلى 11 مساءً";
                        $ayPackagesEdit = is_array($ayCfg['packages'] ?? null) && count($ayCfg['packages']) > 0 ? $ayCfg['packages'] : [
                            ['title' => 'الباقة الأساسية', 'sub' => 'كل 10,000 كم', 'price' => '189 ر.س', 'hot' => false, 'features' => ['زيت المحرك والفلتر', 'فحص السوائل والبطارية']],
                            ['title' => 'الباقة الشاملة', 'sub' => 'كل 40,000 كم', 'price' => '649 ر.س', 'hot' => true, 'features' => ['زيت المحرك والفلتر', 'فحص السوائل والبطارية', 'ترصيص الإطارات', 'فحص الفرامل', 'فلتر المكيف وفلتر الهواء']],
                            ['title' => 'باقة السفر', 'sub' => 'قبل الطريق الطويل', 'price' => '249 ر.س', 'hot' => false, 'features' => ['فحص السوائل والبطارية', 'ترصيص الإطارات', 'فحص الفرامل', 'فحص الإطار الاحتياطي والأنوار']],
                        ];
                    @endphp

                    <!-- Qafila 3D Full Theme Studio Controls -->
                    <div id="qafilaThemeStudioBox" class="border-2 border-[#6B34FF]/30 rounded-2xl p-4 bg-[#FAF8FF] space-y-3 {{ $site->theme === 'qafila' ? '' : 'hidden' }}">
                        <input type="hidden" name="has_qafila_settings" value="1" {{ $site->theme === 'qafila' ? '' : 'disabled' }}>
                        <div class="flex items-center justify-between border-b border-[#DDD5F2] pb-2">
                            <h3 class="text-xs font-extrabold text-[#160A33]">تخصيص كامل ثيم قافلة 3D</h3>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#6B34FF] text-white">الشحن واللوجستيات</span>
                        </div>
                        <p class="text-[11px] text-[#5A4E7A]">الاسم والشعار ونص الشريحة الأولى تُعدّل من «الواجهة الرئيسية»، والخدمات من «الخدمات والباقات»، واللون الرئيسي/الخلفي من «استوديو الألوان».</p>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] font-bold text-[#160A33] mb-1">لون الليموني المضيء (Accent)</label>
                                <input type="text" name="qafila[accent_color]" value="{{ $qfCfg['accent_color'] ?? '#D6FF3D' }}" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#DDD5F2] bg-white font-mono dir-ltr text-left">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#160A33] mb-1">زر الهيدر العلوي</label>
                                <input type="text" name="qafila[nav_btn_text]" value="{{ $qfCfg['nav_btn_text'] ?? 'احسب السعر' }}" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#DDD5F2] bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#160A33] mb-1">نص الزر الثاني في الواجهة</label>
                            <input type="text" name="qafila[hero_secondary_text]" value="{{ $qfCfg['hero_secondary_text'] ?? 'تتبّع شحنة' }}" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#DDD5F2] bg-white">
                        </div>

                        <div class="space-y-2 pt-2 border-t border-[#DDD5F2]">
                            <span class="text-[11px] font-extrabold text-[#6B34FF] block">نصوص مشاهد الشاحنة ثلاثية الأبعاد (2 – 4)</span>
                            <input type="text" name="qafila[slide2_title]" value="{{ $qfCfg['slide2_title'] ?? 'كل متر في الشاحنة له شحنة' }}" placeholder="عنوان المشهد 2" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#DDD5F2] bg-white font-bold">
                            <input type="text" name="qafila[slide2_desc]" value="{{ $qfCfg['slide2_desc'] ?? 'نوزّع الحمولة على المساحة المتاحة، فتدفع على مكان بضاعتك بس.' }}" placeholder="وصف المشهد 2" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">
                            <input type="text" name="qafila[slide3_title]" value="{{ $qfCfg['slide3_title'] ?? 'تعرف وين وصلت عند كل محطة' }}" placeholder="عنوان المشهد 3" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#DDD5F2] bg-white font-bold">
                            <input type="text" name="qafila[slide3_desc]" value="{{ $qfCfg['slide3_desc'] ?? 'كل ما تعبر الشحنة نقطة، تتحدّث حالة شحنتك.' }}" placeholder="وصف المشهد 3" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">
                            <input type="text" name="qafila[slide4_title]" value="{{ $qfCfg['slide4_title'] ?? 'عشر مدن على شبكة وحدة' }}" placeholder="عنوان المشهد 4" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#DDD5F2] bg-white font-bold">
                            <input type="text" name="qafila[slide4_desc]" value="{{ $qfCfg['slide4_desc'] ?? 'من عرعر إلى جازان، ومن جدة إلى الدمام.' }}" placeholder="وصف المشهد 4" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">
                            <input type="text" name="qafila[slide4_btn]" value="{{ $qfCfg['slide4_btn'] ?? 'احسب سعر مسارك' }}" placeholder="زر المشهد 4" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">
                        </div>

                        <div class="space-y-2 pt-2 border-t border-[#DDD5F2]">
                            <span class="text-[11px] font-extrabold text-[#6B34FF] block">حاسبة الأسعار والمسارات والمدن</span>
                            <input type="text" name="qafila[quote_title]" value="{{ $qfCfg['quote_title'] ?? 'السعر قدامك قبل ما تطلب' }}" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#DDD5F2] bg-white font-bold">
                            <input type="text" name="qafila[quote_subtitle]" value="{{ $qfCfg['quote_subtitle'] ?? 'اختر المسار والوزن، والسعر يتغيّر معك مباشرة.' }}" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">
                            <div class="grid grid-cols-3 gap-1.5">
                                <div><label class="text-[10px] font-bold block">فتح مسار</label><input type="number" step="0.5" name="qafila[rate_base]" value="{{ $qfCfg['rate_base'] ?? 60 }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DDD5F2] bg-white dir-ltr"></div>
                                <div><label class="text-[10px] font-bold block">سعر الكيلو</label><input type="number" step="0.05" name="qafila[rate_km]" value="{{ $qfCfg['rate_km'] ?? 0.95 }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DDD5F2] bg-white dir-ltr"></div>
                                <div><label class="text-[10px] font-bold block">الحد الأدنى</label><input type="number" step="1" name="qafila[rate_min]" value="{{ $qfCfg['rate_min'] ?? 95 }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DDD5F2] bg-white dir-ltr"></div>
                            </div>
                            <input type="text" name="qafila[quote_want_btn]" value="{{ $qfCfg['quote_want_btn'] ?? 'اطلب بهذا السعر' }}" placeholder="زر إظهار الطلب" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">
                            <div>
                                <label class="block text-[10px] font-bold text-[#5A4E7A] mb-1">المدن وإحداثياتها (المدينة | lat | lng)</label>
                                <textarea name="qafila[cities_text]" rows="4" class="w-full text-[11px] px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white font-mono">{{ $qfCfg['cities_text'] ?? $qfDefaultCities }}</textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-[#5A4E7A] mb-1">أنواع الشحن (الاسم | معامل السعر | أيام إضافية)</label>
                                <textarea name="qafila[types_text]" rows="3" class="w-full text-[11px] px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white font-mono">{{ $qfCfg['types_text'] ?? $qfDefaultTypes }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-2 pt-2 border-t border-[#DDD5F2]">
                            <span class="text-[11px] font-extrabold text-[#6B34FF] block">الخدمات، تتبع الشحنة والفوتر</span>
                            <input type="text" name="qafila[services_title]" value="{{ $qfCfg['services_title'] ?? 'من المستودع إلى الباب' }}" placeholder="عنوان قسم الخدمات" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white font-bold">
                            <input type="text" name="qafila[track_title]" value="{{ $qfCfg['track_title'] ?? 'وين وصلت شحنتي؟' }}" placeholder="عنوان قسم التتبع" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white font-bold">
                            <input type="text" name="qafila[track_hint]" value="{{ $qfCfg['track_hint'] ?? 'جرّب الرقم QF-1024.' }}" placeholder="تلميح التتبع" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">
                            <div>
                                <label class="block text-[10px] font-bold text-[#5A4E7A] mb-1">مراحل تتبع الشحنة (المرحلة | الشرح)</label>
                                <textarea name="qafila[track_steps_text]" rows="4" class="w-full text-[11px] px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">{{ $qfCfg['track_steps_text'] ?? $qfDefaultTrackSteps }}</textarea>
                            </div>
                            <input type="text" name="qafila[footer_cta_title]" value="{{ $qfCfg['footer_cta_title'] ?? 'عندك شحنة؟ خلّها تمشي مع القافلة' }}" placeholder="عنوان دعوة الفوتر" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white font-bold">
                            <input type="text" name="qafila[footer_cta_btn]" value="{{ $qfCfg['footer_cta_btn'] ?? 'احسب السعر' }}" placeholder="زر الفوتر" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#DDD5F2] bg-white">
                        </div>
                    </div>

                    <!-- Ayar Car Service Full Theme Studio Controls -->
                    <div id="ayarThemeStudioBox" class="border-2 border-[#0B3B3C]/30 rounded-2xl p-4 bg-[#F4F8F7] space-y-3 {{ $site->theme === 'ayar' ? '' : 'hidden' }}">
                        <input type="hidden" name="has_ayar_settings" value="1" {{ $site->theme === 'ayar' ? '' : 'disabled' }}>
                        <div class="flex items-center justify-between border-b border-[#C9D6D2] pb-2">
                            <h3 class="text-xs font-extrabold text-[#0B3B3C]">تخصيص كامل ثيم عيار لصيانة السيارات</h3>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#0B3B3C] text-[#F2A900]">صيانة وتفاعلي</span>
                        </div>
                        <p class="text-[11px] text-[#48605F]">الألوان البترولي/الأصفر من «استوديو الألوان»، والصورة والعنوان من «الواجهة الرئيسية»، والخدمات والخطوات والأسئلة من تبويب «الأقسام».</p>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] font-bold text-[#0C2223] mb-1">قراءة العداد الافتراضية</label>
                                <input type="number" name="ayar[default_km]" value="{{ $ayCfg['default_km'] ?? 49000 }}" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#C9D6D2] bg-white dir-ltr">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#0C2223] mb-1">زر الواجهة الثانوي</label>
                                <input type="text" name="ayar[hero_alt_btn]" value="{{ $ayCfg['hero_alt_btn'] ?? 'كل الخدمات' }}" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#C9D6D2] bg-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#0C2223] mb-1">فترات صيانة العداد (الخدمة | الكيلومترات)</label>
                            <textarea name="ayar[plan]" rows="5" class="w-full text-[11px] px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white">{{ $ayCfg['plan'] ?? $ayDefaultPlan }}</textarea>
                        </div>

                        <div class="space-y-2 pt-2 border-t border-[#C9D6D2]">
                            <span class="text-[11px] font-extrabold text-[#0B3B3C] block">عناوين الأقسام</span>
                            <input type="text" name="ayar[sv_title]" value="{{ $ayCfg['sv_title'] ?? 'خدمات نعرف لها عيارها' }}" placeholder="عنوان الخدمات" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white font-bold">
                            <input type="text" name="ayar[sv_text]" value="{{ $ayCfg['sv_text'] ?? 'السعر والمدة قدامك قبل الحجز.' }}" placeholder="وصف الخدمات" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white">
                            <input type="text" name="ayar[vs_title]" value="{{ $ayCfg['vs_title'] ?? 'ما نبدّل قطعة قبل ما تشوفها وتوافق على سعرها' }}" placeholder="عنوان خطوات الزيارة" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white font-bold">
                            <input type="text" name="ayar[pk_title]" value="{{ $ayCfg['pk_title'] ?? 'ثلاث باقات، والفرق بينها واضح' }}" placeholder="عنوان الباقات" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white font-bold">
                        </div>

                        <div class="space-y-2 pt-2 border-t border-[#C9D6D2]">
                            <span class="text-[11px] font-extrabold text-[#0B3B3C] block">الباقات المقارنة</span>
                            @foreach($ayPackagesEdit as $pIdx => $pkgE)
                                <div class="p-2.5 rounded-xl border border-[#C9D6D2] bg-white space-y-1.5">
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <input type="text" name="ayar[packages][{{ $pIdx }}][title]" value="{{ $pkgE['title'] ?? '' }}" placeholder="اسم الباقة" class="text-xs px-2 py-1.5 rounded-lg border border-[#C9D6D2] font-bold">
                                        <input type="text" name="ayar[packages][{{ $pIdx }}][price]" value="{{ $pkgE['price'] ?? '' }}" placeholder="السعر" class="text-xs px-2 py-1.5 rounded-lg border border-[#C9D6D2]">
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="text" name="ayar[packages][{{ $pIdx }}][sub]" value="{{ $pkgE['sub'] ?? '' }}" placeholder="سطر فرعي (كل 10,000 كم)" class="flex-1 text-xs px-2 py-1 rounded-lg border border-[#C9D6D2]">
                                        <label class="inline-flex items-center gap-1 text-[11px] font-bold text-[#0B3B3C] shrink-0">
                                            <input type="checkbox" name="ayar[packages][{{ $pIdx }}][hot]" value="1" {{ !empty($pkgE['hot']) ? 'checked' : '' }} class="rounded">
                                            <span>مميزة</span>
                                        </label>
                                    </div>
                                    <textarea name="ayar[packages][{{ $pIdx }}][features]" rows="3" placeholder="بنود الباقة (كل بند بسطر)" class="w-full text-[11px] px-2 py-1 rounded-lg border border-[#C9D6D2]">{{ is_array($pkgE['features'] ?? null) ? implode("\n", $pkgE['features']) : ($pkgE['features'] ?? '') }}</textarea>
                                </div>
                            @endforeach
                        </div>

                        <div class="space-y-2 pt-2 border-t border-[#C9D6D2]">
                            <span class="text-[11px] font-extrabold text-[#0B3B3C] block">الفروع والأسئلة والحجز</span>
                            <input type="text" name="ayar[br_title]" value="{{ $ayCfg['br_title'] ?? 'أقرب فرع لك' }}" placeholder="عنوان الفروع" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white font-bold">
                            <input type="file" name="ayar_br_img_file" accept="image/*" class="w-full text-[11px]">
                            <input type="text" name="ayar[br_img]" value="{{ $ayCfg['br_img'] ?? '' }}" placeholder="رابط صورة الفروع (اختياري)" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white dir-ltr text-left font-mono">
                            <textarea name="ayar[branches_text]" rows="5" placeholder="المدينة | اسم الفرع | العنوان | ساعات العمل" class="w-full text-[11px] px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white">{{ $ayCfg['branches_text'] ?? $ayDefaultBranches }}</textarea>
                            <input type="text" name="ayar[fq_title]" value="{{ $ayCfg['fq_title'] ?? 'قبل ما تحجز' }}" placeholder="عنوان الأسئلة" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white font-bold">
                            <input type="text" name="ayar[bk_title]" value="{{ $ayCfg['bk_title'] ?? 'احجز موعدك' }}" placeholder="عنوان الحجز" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white font-bold">
                            <input type="text" name="ayar[bk_text]" value="{{ $ayCfg['bk_text'] ?? 'ست خانات وتنتهي. الدفع في الفرع بعد ما تستلم سيارتك.' }}" placeholder="وصف الحجز" class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-[#C9D6D2] bg-white">
                        </div>
                    </div>

                    @include('tenant.partials.theme_custom_boxes')

                    <!-- Custom CSS & JS (Admin-Permission Gated) -->
                    <div class="border border-[#E4EEF0] rounded-2xl p-4 bg-white space-y-3">
                        <div class="flex items-center justify-between border-b border-[#EFF3F8] pb-2">
                            <h3 class="text-xs font-extrabold text-[#01003A]">تخصيص الأكواد (CSS / JS)</h3>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#F6F9FF] text-[#51627A] border border-[#E4EEF0]">للمتقدمين</span>
                        </div>
                        <input type="hidden" name="has_custom_code_settings" value="1">

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[11px] font-bold text-[#01003A]">تنسيقات CSS مخصصة</label>
                                <span class="text-[10px] font-bold {{ $site->allow_custom_css ? 'text-emerald-700' : 'text-amber-700' }}">
                                    {{ $site->allow_custom_css ? 'مفعّل' : 'مقفل من الإدارة' }}
                                </span>
                            </div>
                            @if($site->allow_custom_css)
                                <textarea name="custom_css" rows="4" placeholder=".hero-title { letter-spacing: 0; }" class="w-full text-[11px] px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-mono dir-ltr text-left">{{ $site->custom_fields['custom_css'] ?? '' }}</textarea>
                            @else
                                <p class="text-[11px] text-[#51627A] bg-[#FAFBFD] border border-dashed border-[#D4DFEC] rounded-xl p-2.5">تم تعطيل CSS المخصص لهذا المتجر من قِبل إدارة المنصة.</p>
                            @endif
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[11px] font-bold text-[#01003A]">أكواد JavaScript مخصصة</label>
                                <span class="text-[10px] font-bold {{ $site->allow_custom_js ? 'text-emerald-700' : 'text-amber-700' }}">
                                    {{ $site->allow_custom_js ? 'مصرح به' : 'مقفل أمنياً' }}
                                </span>
                            </div>
                            @if($site->allow_custom_js)
                                <textarea name="custom_js" rows="4" placeholder="console.log('Custom Store Script');" class="w-full text-[11px] px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-mono dir-ltr text-left">{{ $site->custom_fields['custom_js'] ?? '' }}</textarea>
                            @else
                                <p class="text-[11px] text-[#51627A] bg-[#FAFBFD] border border-dashed border-[#D4DFEC] rounded-xl p-2.5">تشغيل JavaScript المخصص مقفل افتراضياً للحماية ويمكن تفعيله من إدارة المنصة.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 3: ANNOUNCEMENT, HEADER & FOOTER CUSTOMIZATION        -->
                <!-- ========================================================= -->
                <div id="studio-tab-header-footer" class="studio-tab-panel hidden space-y-4">
                    <!-- Announcement Bar -->
                    <div class="border border-[#E4EEF0] rounded-2xl p-4 bg-white space-y-3">
                        <h3 class="text-xs font-extrabold text-[#01003A]">شريط العروض الترويجي العلوي</h3>
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-[#01003A]">
                            <input type="checkbox" name="announcement_enabled" value="1" {{ $site->hasAnnouncement() ? 'checked' : '' }} class="rounded border-[#D4DFEC] text-[#39176E]">
                            <span>تفعيل ظهور الشريط أعلى المتجر</span>
                        </label>
                        <div>
                            <label class="block text-[11px] font-bold text-[#51627A] mb-1">نص العرض أو التنبيه</label>
                            <input type="text" name="announcement_text" value="{{ $site->getAnnouncementText() }}" placeholder="خصم 20% بمناسبة الافتتاح!" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#51627A] mb-1">رابط الزر (اختياري)</label>
                            <input type="url" name="announcement_link" value="{{ $site->getAnnouncementLink() }}" placeholder="https://wa.me/..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                        </div>
                    </div>

                    <!-- Header Options -->
                    <div class="border border-[#E4EEF0] rounded-2xl p-4 bg-white space-y-3">
                        <h3 class="text-xs font-extrabold text-[#01003A]">إعدادات الهيدر والقائمة العلوية</h3>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-bold text-[#51627A] mb-1">نمط الهيدر</label>
                                <select name="header_style" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                    <option value="light" {{ $edHeader['style'] === 'light' ? 'selected' : '' }}>فاتح احترافي (Light)</option>
                                    <option value="dark" {{ $edHeader['style'] === 'dark' ? 'selected' : '' }}>داكن فاخر (Dark)</option>
                                    <option value="accent" {{ $edHeader['style'] === 'accent' ? 'selected' : '' }}>بلون الهوية (Accent)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#51627A] mb-1">حجم الشعار</label>
                                <select name="header_logo_size" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                    <option value="sm" {{ $edHeader['logo_size'] === 'sm' ? 'selected' : '' }}>صغير</option>
                                    <option value="md" {{ $edHeader['logo_size'] === 'md' ? 'selected' : '' }}>متوسط</option>
                                    <option value="lg" {{ $edHeader['logo_size'] === 'lg' ? 'selected' : '' }}>كبير</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_sticky" value="1" {{ $edHeader['sticky'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>تثبيت الهيدر</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_top_bar" value="1" {{ $edHeader['show_top_bar'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>الشريط العلوي</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_social" value="1" {{ $edHeader['show_social'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>أيقونات السوشيال</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_logo" value="1" {{ $edHeader['show_logo'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>إظهار الشعار</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_brand_name" value="1" {{ $edHeader['show_brand_name'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>اسم النشاط</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_tagline" value="1" {{ $edHeader['show_tagline'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>الوصف المختصر</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_phone" value="1" {{ $edHeader['show_phone'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>رقم الهاتف</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_cta" value="1" {{ $edHeader['show_cta'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>زر الإجراء</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_section_links" value="1" {{ $edHeader['show_section_links'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>روابط الأقسام</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_pages" value="1" {{ $edHeader['show_pages'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>الصفحات التعريفية</span></label>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#EFF3F8]">
                            <input type="text" name="header_cta_text" value="{{ $site->custom_fields['header']['cta_text'] ?? '' }}" placeholder="نص زر الهيدر" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC]">
                            <input type="text" name="header_cta_url" value="{{ $site->custom_fields['header']['cta_url'] ?? '' }}" placeholder="#contact أو https://..." class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                        </div>
                        <div class="pt-2 border-t border-[#EFF3F8] space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-bold text-[#01003A]">روابط الهيدر المخصصة</label>
                                <button type="button" onclick="addNavLinkRow('headerLinksContainer', 'header_link_labels[]', 'header_link_urls[]')" class="text-[11px] font-bold text-[#39176E] hover:text-[#FD6903]">+ إضافة رابط</button>
                            </div>
                            <div id="headerLinksContainer" class="space-y-1.5">
                                @foreach($edHeader['links'] as $hl)
                                    <div class="flex items-center gap-1.5 nav-link-row">
                                        <input type="text" name="header_link_labels[]" value="{{ $hl['label'] }}" placeholder="اسم الرابط" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                                        <input type="text" name="header_link_urls[]" value="{{ $hl['url'] }}" placeholder="#about" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] dir-ltr text-left">
                                        <button type="button" onclick="this.closest('.nav-link-row').remove(); markUnsavedChanges();" class="text-rose-500 px-1.5 text-xs"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Footer Options -->
                    <div class="border border-[#E4EEF0] rounded-2xl p-4 bg-white space-y-3">
                        <h3 class="text-xs font-extrabold text-[#01003A]">إعدادات الفوتر والروابط</h3>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-bold text-[#51627A] mb-1">نمط الفوتر</label>
                                <select name="footer_style" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                    <option value="dark" {{ $edFooter['style'] === 'dark' ? 'selected' : '' }}>داكن تنفيذي (Dark)</option>
                                    <option value="light" {{ $edFooter['style'] === 'light' ? 'selected' : '' }}>فاتح أنيق (Light)</option>
                                    <option value="brand" {{ $edFooter['style'] === 'brand' ? 'selected' : '' }}>بلون الهوية الثانوي</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#51627A] mb-1">حجم شعار الفوتر</label>
                                <select name="footer_logo_size" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                    <option value="sm" {{ $edFooter['logo_size'] === 'sm' ? 'selected' : '' }}>صغير</option>
                                    <option value="md" {{ $edFooter['logo_size'] === 'md' ? 'selected' : '' }}>متوسط</option>
                                    <option value="lg" {{ $edFooter['logo_size'] === 'lg' ? 'selected' : '' }}>كبير</option>
                                </select>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label class="text-[11px] font-bold text-[#51627A]">شعار خاص بالفوتر (اختياري)</label>
                                @if(!empty($edFooter['logo']))
                                    <label class="inline-flex items-center gap-1 text-[11px] text-rose-600 font-semibold cursor-pointer">
                                        <input type="checkbox" name="remove_footer_logo" value="1" class="rounded border-slate-300 text-rose-600">
                                        <span>إزالة</span>
                                    </label>
                                @endif
                            </div>
                            <input type="text" name="footer_logo" value="{{ $edFooter['logo'] }}" placeholder="اتركه فارغاً لاستخدام الشعار الرئيسي" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                            <input type="file" name="footer_logo_file" accept="image/*" class="w-full text-[11px] text-[#51627A]">
                        </div>
                        <textarea name="footer_description" rows="2" placeholder="نبذة الفوتر التعريفية..." class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC]">{{ $site->custom_fields['footer']['description'] ?? '' }}</textarea>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_logo" value="1" {{ $edFooter['show_logo'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>الشعار</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_social" value="1" {{ $edFooter['show_social'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>السوشيال</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_contact" value="1" {{ $edFooter['show_contact'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>التواصل</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_pages" value="1" {{ $edFooter['show_pages'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>الصفحات</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_cta_strip" value="1" {{ $edFooter['show_cta_strip'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>بانر الفوتر</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_newsletter" value="1" {{ $edFooter['show_newsletter'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>نموذج سريع</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_payment_badges" value="1" {{ $edFooter['show_payment_badges'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>شارات الدفع</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_back_to_top" value="1" {{ $edFooter['show_back_to_top'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]"><span>عودة للأعلى</span></label>
                        </div>
                        <div class="pt-2 border-t border-[#EFF3F8] space-y-2">
                            <input type="text" name="footer_cta_title" value="{{ $site->custom_fields['footer']['cta_title'] ?? '' }}" placeholder="عنوان بانر الفوتر" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                            <input type="text" name="footer_cta_subtitle" value="{{ $site->custom_fields['footer']['cta_subtitle'] ?? '' }}" placeholder="وصف بانر الفوتر" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" name="footer_cta_button_text" value="{{ $site->custom_fields['footer']['cta_button_text'] ?? '' }}" placeholder="نص الزر" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                                <input type="text" name="footer_cta_button_url" value="{{ $site->custom_fields['footer']['cta_button_url'] ?? '' }}" placeholder="رابط الزر" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] dir-ltr text-left">
                            </div>
                        </div>
                        <div class="pt-2 border-t border-[#EFF3F8] space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <input type="text" name="footer_col1_title" value="{{ $site->custom_fields['footer']['col1_title'] ?? 'روابط سريعة' }}" class="w-1/2 text-xs font-bold px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                                <button type="button" onclick="addNavLinkRow('footerCol1Container', 'footer_col1_labels[]', 'footer_col1_urls[]')" class="text-[11px] font-bold text-[#39176E] shrink-0">+ إضافة</button>
                            </div>
                            <div id="footerCol1Container" class="space-y-1.5">
                                @foreach($edFooter['col1_links'] as $fl1)
                                    <div class="flex items-center gap-1.5 nav-link-row">
                                        <input type="text" name="footer_col1_labels[]" value="{{ $fl1['label'] }}" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                                        <input type="text" name="footer_col1_urls[]" value="{{ $fl1['url'] }}" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] dir-ltr text-left">
                                        <button type="button" onclick="this.closest('.nav-link-row').remove(); markUnsavedChanges();" class="text-rose-500 px-1.5 text-xs"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="pt-2 border-t border-[#EFF3F8] space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <input type="text" name="footer_col2_title" value="{{ $site->custom_fields['footer']['col2_title'] ?? 'معلومات وروابط' }}" class="w-1/2 text-xs font-bold px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                                <button type="button" onclick="addNavLinkRow('footerCol2Container', 'footer_col2_labels[]', 'footer_col2_urls[]')" class="text-[11px] font-bold text-[#39176E] shrink-0">+ إضافة</button>
                            </div>
                            <div id="footerCol2Container" class="space-y-1.5">
                                @foreach($edFooter['col2_links'] as $fl2)
                                    <div class="flex items-center gap-1.5 nav-link-row">
                                        <input type="text" name="footer_col2_labels[]" value="{{ $fl2['label'] }}" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                                        <input type="text" name="footer_col2_urls[]" value="{{ $fl2['url'] }}" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] dir-ltr text-left">
                                        <button type="button" onclick="this.closest('.nav-link-row').remove(); markUnsavedChanges();" class="text-rose-500 px-1.5 text-xs"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <input type="text" name="footer_newsletter_title" value="{{ $site->custom_fields['footer']['newsletter_title'] ?? '' }}" placeholder="عنوان نموذج التواصل بالفوتر" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                        <input type="text" name="footer_copyright" value="{{ $site->custom_fields['footer']['copyright_text'] ?? '' }}" placeholder="نص حقوق الملكية" class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- TAB 4: CONTACT, MAP & SOCIAL LINKS                        -->
                <!-- ========================================================= -->
                <div id="studio-tab-contact" class="studio-tab-panel hidden space-y-4">
                    <div class="border border-[#E4EEF0] rounded-2xl p-4 bg-white space-y-3">
                        <h3 class="text-xs font-extrabold text-[#01003A]">بيانات التواصل والمقر الجغرافي</h3>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-bold text-[#51627A] mb-1">رقم الهاتف</label>
                                <input type="text" name="phone" value="{{ $site->phone }}" placeholder="0501234567" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left font-mono">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#51627A] mb-1">رقم الواتساب</label>
                                <input type="text" name="whatsapp" value="{{ $site->whatsapp }}" placeholder="966501234567" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#51627A] mb-1">المدينة أو العنوان</label>
                            <input type="text" name="address" value="{{ $site->address }}" placeholder="الرياض، المملكة العربية السعودية" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#51627A] mb-1">ساعات العمل</label>
                            <input type="text" name="working_hours" value="{{ $site->working_hours }}" placeholder="يومياً من 9 صباحاً إلى 11 مساءً" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#51627A] mb-1">خريطة جوجل (رابط تضمين Embed)</label>
                            <textarea name="map_iframe" rows="2" placeholder="https://www.google.com/maps/embed?..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left font-mono">{{ $site->map_iframe }}</textarea>
                        </div>
                    </div>

                    <div class="border border-[#E4EEF0] rounded-2xl p-4 bg-white space-y-2.5">
                        <h3 class="text-xs font-extrabold text-[#01003A]">روابط السوشيال ميديا</h3>
                        <input type="text" name="social_instagram" value="{{ $site->social_links['instagram'] ?? '' }}" placeholder="Instagram URL" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                        <input type="text" name="social_twitter" value="{{ $site->social_links['twitter'] ?? '' }}" placeholder="X (Twitter) URL" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                        <input type="text" name="social_snapchat" value="{{ $site->social_links['snapchat'] ?? '' }}" placeholder="Snapchat URL" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                        <input type="text" name="social_tiktok" value="{{ $site->social_links['tiktok'] ?? '' }}" placeholder="TikTok URL" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                        <input type="text" name="social_facebook" value="{{ $site->social_links['facebook'] ?? '' }}" placeholder="Facebook URL" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                        <input type="text" name="social_linkedin" value="{{ $site->social_links['linkedin'] ?? '' }}" placeholder="LinkedIn URL" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                        <input type="text" name="social_youtube" value="{{ $site->social_links['youtube'] ?? '' }}" placeholder="YouTube URL" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                    </div>
                </div>

                <!-- Sticky Save Action inside Inspector -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs rounded-2xl flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>حفظ التعديلات ونشر المتجر</span>
                    </button>
                </div>
            </form>
        </aside>

        <!-- Center Stage: Interactive Live Canvas & Device Frame -->
        <main id="editorPreviewPane" class="hidden sm:flex flex-1 bg-[#080B24] flex-col items-center justify-center p-3 lg:p-6 overflow-hidden relative">
            <div class="absolute top-3 left-6 right-6 z-10 flex items-center justify-between pointer-events-none">
                <button type="button" id="exitFullscreenBtn" onclick="toggleFullscreenPreview()" class="hidden pointer-events-auto inline-flex items-center gap-1.5 bg-[#39176E] hover:bg-[#FD6903] text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-lg border border-white/15 transition">
                    <i class="fa-solid fa-compress text-[11px]"></i>
                    <span>إظهار المحرر (Esc)</span>
                </button>
                <span id="canvasDimensionBadge" class="text-[10px] font-medium text-white/75 bg-[#01003A]/90 px-2.5 py-1 rounded-lg border border-white/15 tabular-nums mr-auto">
                    العرض: 100% (شاشة كمبيوتر)
                </span>
            </div>

            <div id="viewportContainer" class="w-full h-full bg-white transition-[width,max-width,border-radius] duration-300 ease-out flex flex-col overflow-hidden">
                <iframe id="previewFrame" src="{{ route('sites.show', $site->slug) }}?preview=1&v={{ time() }}" class="w-full h-full border-0 bg-white" title="معاينة المتجر الحية"></iframe>
            </div>
        </main>
    </div>

    <!-- Section Library Modal -->
    @include('tenant.partials.editor_section_library', ['sectionTitles' => $sectionTitles])

    <!-- Toast Notification Overlay -->
    <div id="toastNotification" class="fixed bottom-5 right-5 z-[80] bg-[#01003A] text-white px-4 py-3 rounded-2xl border border-white/15 shadow-xl text-xs font-semibold flex items-center gap-2.5 transform translate-y-20 opacity-0 transition-[transform,opacity] duration-300 pointer-events-none">
        <i id="toastIcon" class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
        <span id="toastMessage">تم حفظ التعديلات بنجاح!</span>
    </div>

    <script>
        const sectionMetaMap = @json($sectionTitles);
        const dashboardShortcutMeta = {
            products: { title: 'إدارة المنتجات والكتالوج', desc: 'يوجد لديك {{ $products->count() }} منتج حالياً. يمكنك إضافة منتجات وتحديد الأسعار وكميات الخصم من لوحة المنتجات.', label: 'إدارة المنتجات في اللوحة', url: "{{ route('tenant.dashboard') }}#products" },
            gallery: { title: 'معرض الصور والأعمال', desc: 'ارفع صور أعمالك أو منتجاتك بالترتيب الذي تريده ليظهر فوراً داخل هذا القسم.', label: 'فتح معرض الصور', url: "{{ route('tenant.dashboard') }}#gallery" },
            services: { title: 'الخدمات والباقات', desc: 'أضف خدماتك أو باقاتك مع الأسعار والوصف بسهولة من تبويب الخدمات وآراء العملاء.', label: 'تعديل الخدمات', url: "{{ route('tenant.dashboard') }}#content" },
            partners: { title: 'شركاء النجاح والشعارات', desc: 'ارفع شعارات عملائك وشركائك ليظهر شريط الشعارات تلقائياً داخل متجرك.', label: 'إدارة شركاء النجاح', url: "{{ route('tenant.dashboard') }}#content" },
            stats: { title: 'الأرقام والإنجازات القياسية', desc: 'خصص بطاقات الإحصائيات الأربعة (+150 عميل، +10 سنوات...) من تبويب المحتوى.', label: 'تعديل الأرقام', url: "{{ route('tenant.dashboard') }}#content" },
            process: { title: 'آلية العمل وخطوات الطلب', desc: 'حدد خطوات العمل التي يمر بها العميل خطوة بخطوة.', label: 'تعديل خطوات العمل', url: "{{ route('tenant.dashboard') }}#content" },
            testimonials: { title: 'آراء وتجارب العملاء', desc: 'أضف تقييمات عملائك لتعزيز موثوقية متجرك.', label: 'إدارة آراء العملاء', url: "{{ route('tenant.dashboard') }}#content" },
            faq: { title: 'الأسئلة الشائعة (FAQ)', desc: 'أضف الأسئلة المتكررة وإجاباتها — وتُضاف تلقائياً إلى Schema جوجل لتحسين السيو!', label: 'تعديل الأسئلة الشائعة', url: "{{ route('tenant.dashboard') }}#content" },
            features: { title: 'مميزات النشاط (Features)', desc: 'يعرض هذا القسم ركائز التميز تلقائياً بناءً على نشاطك التجاري وهويتك البصرية.', label: 'مراجعة بيانات المتجر', url: "{{ route('tenant.dashboard') }}#overview" }
        };

        function escHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // 1. Studio 4-Tab Navigation
        function switchStudioTab(tabKey) {
            document.querySelectorAll('.studio-tab-panel').forEach(p => p.classList.add('hidden'));
            document.querySelectorAll('.studio-tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('studio-tab-' + tabKey)?.classList.remove('hidden');
            document.querySelector(`.studio-tab-btn[data-studio-tab="${tabKey}"]`)?.classList.add('active');
            if (tabKey === 'sections') {
                closeSectionInspector();
            }
        }

        // 2. Active Section Counters & Drag/Drop Bindings
        function updateSectionOrderNumbers() {
            const items = document.querySelectorAll('#editorSectionList .editor-section-item');
            items.forEach((el, idx) => {
                const badge = el.querySelector('.order-num');
                if (badge) badge.textContent = idx + 1;
            });
            const countBadge = document.getElementById('activeSectionsCountBadge');
            if (countBadge) countBadge.textContent = `${items.length} قسم مفعّل`;

            const hiddenItems = document.querySelectorAll('#hiddenSectionsList .editor-hidden-item');
            const hiddenCountEl = document.getElementById('hiddenSectionsCount');
            const hiddenWrap = document.getElementById('hiddenSectionsWrapper');
            if (hiddenCountEl) hiddenCountEl.textContent = hiddenItems.length;
            if (hiddenWrap) hiddenWrap.classList.toggle('hidden', hiddenItems.length === 0);

            syncLibraryModalStatuses();
        }

        let draggedSectionEl = null;
        function bindDragEvents(item) {
            if (!item || item.dataset.dragBound === '1') return;
            item.dataset.dragBound = '1';
            item.addEventListener('dragstart', function(e) {
                draggedSectionEl = item;
                item.classList.add('is-dragging');
                if (e.dataTransfer) {
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/plain', item.dataset.key || '');
                }
            });
            item.addEventListener('dragend', function() {
                item.classList.remove('is-dragging');
                document.querySelectorAll('#editorSectionList .editor-section-item').forEach(el => el.classList.remove('drag-over-target'));
                draggedSectionEl = null;
            });
            item.addEventListener('dragover', function(e) {
                e.preventDefault();
                if (!draggedSectionEl || draggedSectionEl === item) return;
                item.classList.add('drag-over-target');
            });
            item.addEventListener('dragleave', function() {
                item.classList.remove('drag-over-target');
            });
            item.addEventListener('drop', function(e) {
                e.preventDefault();
                item.classList.remove('drag-over-target');
                if (!draggedSectionEl || draggedSectionEl === item) return;
                const list = document.getElementById('editorSectionList');
                const rect = item.getBoundingClientRect();
                const insertAfter = (e.clientY - rect.top) > (rect.height / 2);
                if (insertAfter) {
                    list.insertBefore(draggedSectionEl, item.nextSibling);
                } else {
                    list.insertBefore(draggedSectionEl, item);
                }
                updateSectionOrderNumbers();
                markUnsavedChanges();
            });
        }

        function initAllSectionDrag() {
            document.querySelectorAll('#editorSectionList .editor-section-item').forEach(bindDragEvents);
            updateSectionOrderNumbers();
        }

        function moveEditorSection(btn, direction) {
            const item = btn.closest('.editor-section-item');
            if (!item) return;
            if (direction === -1 && item.previousElementSibling) {
                item.parentNode.insertBefore(item, item.previousElementSibling);
            } else if (direction === 1 && item.nextElementSibling) {
                item.parentNode.insertBefore(item.nextElementSibling, item);
            }
            updateSectionOrderNumbers();
            markUnsavedChanges();
        }

        function filterSectionCards(q) {
            const query = (q || '').trim().toLowerCase();
            document.querySelectorAll('#editorSectionList .editor-section-item').forEach(card => {
                const txt = (card.querySelector('.section-display-title')?.textContent || '').toLowerCase();
                card.style.display = (!query || txt.includes(query)) ? '' : 'none';
            });
        }

        // 3. Remove & Restore Standard Sections
        function removeStandardSection(btn, key) {
            const item = btn.closest('.editor-section-item');
            const meta = sectionMetaMap[key];
            if (!item || !meta) return;

            const hiddenCard = document.createElement('div');
            hiddenCard.className = 'editor-hidden-item flex items-center justify-between gap-2 p-2.5 rounded-xl border border-dashed border-[#D4DFEC] bg-[#FAFBFD] text-xs';
            hiddenCard.dataset.key = key;
            hiddenCard.dataset.anchor = meta.anchor || key;
            hiddenCard.innerHTML = `
                <input type="hidden" name="section_order[]" value="${escHtml(key)}">
                ${meta.toggle ? `<input type="checkbox" name="${escHtml(meta.toggle)}" value="1" class="sr-only section-visibility-checkbox">` : ''}
                <div class="flex items-center gap-2 min-w-0">
                    <i class="fa-solid ${escHtml(meta.icon || 'fa-layer-group')} text-xs text-[#51627A]"></i>
                    <span class="text-xs font-semibold text-[#51627A] truncate">${escHtml(meta.name)}</span>
                </div>
                <button type="button" onclick="restoreStandardSection('${escHtml(key)}')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition shrink-0">
                    + إضافة
                </button>
            `;
            document.getElementById('hiddenSectionsList').appendChild(hiddenCard);
            item.remove();
            updateSectionOrderNumbers();
            markUnsavedChanges();
            showToast('تم حذف القسم من الصفحة — يمكنك استعادته من مكتبة الأقسام');
        }

        function restoreStandardSection(key) {
            const hiddenCard = document.querySelector(`#hiddenSectionsList .editor-hidden-item[data-key="${key}"]`);
            const meta = sectionMetaMap[key];
            if (!meta) return;

            const activeCard = document.createElement('div');
            activeCard.className = 'editor-section-item group flex items-center justify-between gap-2 p-2.5 rounded-2xl border border-[#E4EEF0] bg-white hover:border-[#39176E] transition';
            activeCard.setAttribute('draggable', 'true');
            activeCard.dataset.key = key;
            activeCard.dataset.anchor = meta.anchor || key;
            activeCard.innerHTML = `
                <input type="hidden" name="section_order[]" value="${escHtml(key)}">
                ${meta.toggle ? `<input type="checkbox" name="${escHtml(meta.toggle)}" value="1" checked class="sr-only section-visibility-checkbox">` : ''}
                <div class="flex items-center gap-2 min-w-0 flex-1 cursor-pointer" onclick="openSectionInspector('${escHtml(key)}')">
                    <span class="drag-handle cursor-grab active:cursor-grabbing text-slate-300 hover:text-[#39176E] px-1 shrink-0" title="اسحب لتغيير الترتيب">
                        <i class="fa-solid fa-grip-vertical text-xs"></i>
                    </span>
                    <span class="order-num w-5 h-5 rounded-full bg-[#EFE4FF] text-[#39176E] text-[10px] font-bold flex items-center justify-center tabular-nums shrink-0"></span>
                    <i class="fa-solid ${escHtml(meta.icon || 'fa-layer-group')} text-xs text-[#39176E] shrink-0"></i>
                    <span class="section-display-title text-xs font-bold text-[#01003A] truncate">${escHtml(meta.name)}</span>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" onclick="openSectionInspector('${escHtml(key)}')" class="px-2 py-1 rounded-lg text-[11px] font-bold bg-[#F6F9FF] border border-[#E4EEF0] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">تعديل</button>
                    <button type="button" onclick="scrollToPreviewSection('${escHtml(meta.anchor || key)}')" class="p-1.5 text-[#51627A] hover:text-[#39176E]" title="معاينة"><i class="fa-solid fa-crosshairs text-[11px]"></i></button>
                    <button type="button" onclick="moveEditorSection(this, -1)" class="p-1 text-[#51627A] hover:text-[#01003A]" title="لأعلى"><i class="fa-solid fa-chevron-up text-[10px]"></i></button>
                    <button type="button" onclick="moveEditorSection(this, 1)" class="p-1 text-[#51627A] hover:text-[#01003A]" title="لأسفل"><i class="fa-solid fa-chevron-down text-[10px]"></i></button>
                    ${!meta.pinned ? `<button type="button" onclick="removeStandardSection(this, '${escHtml(key)}')" class="p-1.5 text-[#51627A] hover:text-rose-600" title="حذف القسم"><i class="fa-regular fa-trash-can text-[11px]"></i></button>` : ''}
                </div>
            `;

            if (hiddenCard) hiddenCard.remove();
            document.getElementById('editorSectionList').appendChild(activeCard);
            bindDragEvents(activeCard);
            updateSectionOrderNumbers();
            markUnsavedChanges();
            closeSectionLibraryModal();
            openSectionInspector(key);
            showToast('تمت إضافة القسم — اضغط حفظ ونشر ليظهر في المعاينة');
        }

        // 4. Add / Duplicate / Remove Unlimited Custom Sections
        const customTemplateDefaults = {
            split: { typeLabel: 'نص وصورة', icon: 'fa-table-columns', badge: 'مميز لنا', title: 'لماذا يثق بنا عملاؤنا؟', subtitle: 'تجربة مصممة لراحتك وجودة تليق بتوقعاتك', content: 'نحرص في كل تفاصيل عملنا على تقديم مستوى رفيع من الدقة والسرعة والاهتمام الشخصي بكل طلب.', button_text: 'اطلب خدمتك الآن', bullets: ['ضمان جودة معتمد', 'دعم سريع عبر واتساب', 'تنفيذ وتسليم في الموعد'] },
            banner: { typeLabel: 'بانر ترويجي', icon: 'fa-bullhorn', badge: 'عرض لفترة محدودة', title: 'احصل على خصم خاص لأول طلب عبر الموقع', subtitle: 'استفد من مزايا الباقات الحصرية اليوم', content: 'تواصل معنا مباشرة أو أضف طلبك للسلة وسيتم تطبيق العرض تلقائياً.', button_text: 'اغتنم العرض الآن', bullets: [] },
            video: { typeLabel: 'فيديو تعريفي', icon: 'fa-circle-play', badge: 'جولة تعريفية', title: 'تعرّف على خدماتنا عن قرب', subtitle: 'شاهد الفيديو التعريفي لأبرز منتجاتنا وتجهيزاتنا', content: 'نشاركك لمحة سريعة توضح جودة العمل وتفاصيل التجربة التي نقدمها لعملائنا.', button_text: '', bullets: [] },
            highlights: { typeLabel: 'بطاقات مميزات', icon: 'fa-table-cells-large', badge: 'خطوات واضحة', title: 'كيف نضمن لك أفضل نتيجة؟', subtitle: 'منهجية عمل منظمة من لحظة الطلب حتى التسليم', content: '', button_text: '', bullets: ['تواصل واستشارة مجانية لتحديد الاحتياج', 'تجهيز وتنفيذ بأعلى معايير الجودة', 'توصيل سريع ومتابعة مستمرة بعد البيع', 'ضمان رضا العميل واستبدال مرن'] }
        };

        function createCustomSectionCardAndInspector(id, data) {
            const secKey = 'custom:' + id;
            const tpl = customTemplateDefaults[data.type] || customTemplateDefaults.split;

            const card = document.createElement('div');
            card.className = 'editor-section-item group flex items-center justify-between gap-2 p-2.5 rounded-2xl border border-[#E2CEFF] bg-[#FAF7FF] hover:border-[#39176E] transition';
            card.setAttribute('draggable', 'true');
            card.dataset.key = secKey;
            card.dataset.customId = id;
            card.dataset.anchor = 'custom-sec-' + id;
            card.innerHTML = `
                <input type="hidden" name="section_order[]" value="${escHtml(secKey)}">
                <div class="flex items-center gap-2 min-w-0 flex-1 cursor-pointer" onclick="openSectionInspector('${escHtml(secKey)}')">
                    <span class="drag-handle cursor-grab active:cursor-grabbing text-[#39176E]/50 hover:text-[#39176E] px-1 shrink-0" title="اسحب لتغيير الترتيب">
                        <i class="fa-solid fa-grip-vertical text-xs"></i>
                    </span>
                    <span class="order-num w-5 h-5 rounded-full bg-[#39176E] text-white text-[10px] font-bold flex items-center justify-center tabular-nums shrink-0"></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5">
                            <i class="fa-solid ${escHtml(tpl.icon)} text-[11px] text-[#39176E] shrink-0"></i>
                            <span class="section-display-title text-xs font-bold text-[#01003A] truncate">${escHtml(data.title || tpl.typeLabel)}</span>
                        </div>
                        <span class="inline-block text-[10px] font-bold text-[#39176E] bg-[#EFE4FF] px-1.5 py-0.2 rounded mt-0.5">قسم مخصص &middot; ${escHtml(tpl.typeLabel)}</span>
                    </div>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" onclick="openSectionInspector('${escHtml(secKey)}')" class="px-2 py-1 rounded-lg text-[11px] font-bold bg-white border border-[#D4DFEC] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">تعديل</button>
                    <button type="button" onclick="scrollToPreviewSection('custom-sec-${escHtml(id)}')" class="p-1.5 text-[#51627A] hover:text-[#39176E]" title="معاينة"><i class="fa-solid fa-crosshairs text-[11px]"></i></button>
                    <button type="button" onclick="moveEditorSection(this, -1)" class="p-1 text-[#51627A] hover:text-[#01003A]" title="لأعلى"><i class="fa-solid fa-chevron-up text-[10px]"></i></button>
                    <button type="button" onclick="moveEditorSection(this, 1)" class="p-1 text-[#51627A] hover:text-[#01003A]" title="لأسفل"><i class="fa-solid fa-chevron-down text-[10px]"></i></button>
                    <button type="button" onclick="duplicateCustomSection('${escHtml(id)}')" class="p-1.5 text-[#51627A] hover:text-[#39176E]" title="نسخ"><i class="fa-regular fa-clone text-[11px]"></i></button>
                    <button type="button" onclick="removeCustomSection(this, '${escHtml(id)}')" class="p-1.5 text-[#51627A] hover:text-rose-600" title="حذف نهائياً"><i class="fa-regular fa-trash-can text-[11px]"></i></button>
                </div>
            `;

            const insp = document.createElement('div');
            insp.id = 'inspector-for-' + secKey;
            insp.className = 'section-inspector-panel custom-inspector-panel hidden space-y-3';
            insp.dataset.customId = id;
            const b = data.bullets || [];
            insp.innerHTML = `
                <input type="hidden" name="custom_sections[${escHtml(id)}][id]" value="${escHtml(id)}">
                <input type="hidden" name="custom_sections[${escHtml(id)}][visible]" value="1">
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-[#01003A] mb-1">نمط القسم</label>
                        <select name="custom_sections[${escHtml(id)}][type]" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            <option value="split" ${data.type === 'split' ? 'selected' : ''}>نص وصورة</option>
                            <option value="banner" ${data.type === 'banner' ? 'selected' : ''}>بانر إعلاني</option>
                            <option value="video" ${data.type === 'video' ? 'selected' : ''}>فيديو تعريفي</option>
                            <option value="highlights" ${data.type === 'highlights' ? 'selected' : ''}>بطاقات مميزات</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#01003A] mb-1">لون الخلفية</label>
                        <select name="custom_sections[${escHtml(id)}][theme_style]" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            <option value="light" ${(data.theme_style || 'light') === 'light' ? 'selected' : ''}>فاتح نظيف</option>
                            <option value="dark" ${data.theme_style === 'dark' ? 'selected' : ''}>داكن فخم</option>
                            <option value="brand" ${data.theme_style === 'brand' ? 'selected' : ''}>بلون الهوية الرئيسي</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-[#01003A] mb-1">الشارة المصغرة</label>
                        <input type="text" name="custom_sections[${escHtml(id)}][badge]" value="${escHtml(data.badge || '')}" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#01003A] mb-1">تموضع الصورة</label>
                        <select name="custom_sections[${escHtml(id)}][layout]" class="w-full text-xs px-2.5 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                            <option value="image_left" ${(data.layout || 'image_left') === 'image_left' ? 'selected' : ''}>صورة يسار / نص يمين</option>
                            <option value="image_right" ${data.layout === 'image_right' ? 'selected' : ''}>صورة يمين / نص يسار</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">عنوان القسم الرئيسي</label>
                    <input type="text" name="custom_sections[${escHtml(id)}][title]" value="${escHtml(data.title || '')}" oninput="syncCustomCardTitle('${escHtml(id)}', this.value); syncLiveCustomField('${escHtml(id)}', 'title', this.value)" class="w-full text-xs px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">عنوان فرعي (اختياري)</label>
                    <input type="text" name="custom_sections[${escHtml(id)}][subtitle]" value="${escHtml(data.subtitle || '')}" oninput="syncLiveCustomField('${escHtml(id)}', 'subtitle', this.value)" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">المحتوى والوصف</label>
                    <textarea name="custom_sections[${escHtml(id)}][content]" rows="3" oninput="syncLiveCustomField('${escHtml(id)}', 'content', this.value)" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">${escHtml(data.content || '')}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-bold text-[#01003A] mb-1">نص الزر (اختياري)</label>
                        <input type="text" name="custom_sections[${escHtml(id)}][button_text]" value="${escHtml(data.button_text || '')}" oninput="syncLiveCustomField('${escHtml(id)}', 'button_text', this.value)" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#01003A] mb-1">رابط الزر</label>
                        <input type="text" name="custom_sections[${escHtml(id)}][button_url]" value="${escHtml(data.button_url || '#contact')}" class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#01003A] mb-1">رابط فيديو (YouTube / Vimeo)</label>
                    <input type="text" name="custom_sections[${escHtml(id)}][video_url]" value="${escHtml(data.video_url || '')}" placeholder="https://www.youtube.com/watch?v=..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                </div>
                <div class="space-y-1.5 pt-2 border-t border-[#EFF3F8]">
                    <label class="block text-[11px] font-bold text-[#01003A]">صورة القسم (لنص وصورة)</label>
                    <div class="refak-dropzone border-2 border-dashed border-[#D4DFEC] hover:border-[#39176E] rounded-2xl bg-[#FAFBFD] p-2.5 cursor-pointer transition flex items-center gap-3"
                         data-dropzone-target="customSecFile_${escHtml(id)}"
                         data-preview-img="customSecPrev_${escHtml(id)}"
                         data-meta-label="customSecMeta_${escHtml(id)}">
                        <input type="file" id="customSecFile_${escHtml(id)}" name="custom_section_files[${escHtml(id)}]" accept="image/*" class="sr-only">
                        <div class="w-12 h-12 rounded-xl bg-white border border-[#E4EEF0] flex items-center justify-center overflow-hidden shrink-0">
                            <img id="customSecPrev_${escHtml(id)}" src="" alt="" class="hidden w-full h-full object-cover">
                            <i id="customSecPrev_${escHtml(id)}Fallback" class="fa-regular fa-image text-sm text-[#39176E]"></i>
                        </div>
                        <div class="min-w-0 flex-1 text-right">
                            <span class="text-xs font-bold text-[#01003A] block">اسحب أو اختر صورة للقسم</span>
                            <span id="customSecMeta_${escHtml(id)}" class="text-[11px] text-[#51627A] block truncate">أو الصق رابط الصورة بالأسفل</span>
                        </div>
                    </div>
                    <input type="text" name="custom_sections[${escHtml(id)}][image]" value="${escHtml(data.image || '')}" placeholder="https://images.unsplash.com/..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] dir-ltr text-left font-mono">
                </div>
                <div class="space-y-1.5 pt-2 border-t border-[#EFF3F8]">
                    <label class="block text-[11px] font-bold text-[#01003A]">نقاط / بطاقات بارزة (حتى 4)</label>
                    ${[0, 1, 2, 3].map(idx => `<input type="text" name="custom_sections[${escHtml(id)}][bullets][]" value="${escHtml(b[idx] || '')}" placeholder="نقطة أو ميزة ${idx + 1}" class="w-full text-xs px-3 py-1.5 rounded-lg border border-[#D4DFEC] bg-[#FAFBFD]">`).join('')}
                </div>
            `;

            document.getElementById('editorSectionList').appendChild(card);
            document.getElementById('customSectionInspectorsContainer').appendChild(insp);
            bindDragEvents(card);
            initEditorDropzones();
            updateSectionOrderNumbers();
            markUnsavedChanges();
            return secKey;
        }

        function addCustomSection(type) {
            const tpl = customTemplateDefaults[type] || customTemplateDefaults.split;
            const id = 'sec_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 6);
            const secKey = createCustomSectionCardAndInspector(id, {
                type: type,
                badge: tpl.badge,
                title: tpl.title,
                subtitle: tpl.subtitle,
                content: tpl.content,
                button_text: tpl.button_text,
                button_url: '#contact',
                theme_style: type === 'banner' ? 'brand' : 'light',
                layout: 'image_left',
                bullets: tpl.bullets
            });
            closeSectionLibraryModal();
            openSectionInspector(secKey);
            showToast('تمت إضافة القسم المخصص — عدّل النص ثم اضغط حفظ ونشر');
        }

        function duplicateCustomSection(sourceId) {
            const srcInsp = document.getElementById('inspector-for-custom:' + sourceId);
            if (!srcInsp) return;
            const getVal = (field) => srcInsp.querySelector(`[name="custom_sections[${sourceId}][${field}]"]`)?.value || '';
            const bullets = Array.from(srcInsp.querySelectorAll(`[name="custom_sections[${sourceId}][bullets][]"]`)).map(i => i.value);
            const newId = 'sec_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 5);
            const secKey = createCustomSectionCardAndInspector(newId, {
                type: getVal('type') || 'split',
                badge: getVal('badge'),
                title: (getVal('title') || 'قسم مخصص') + ' (نسخة)',
                subtitle: getVal('subtitle'),
                content: getVal('content'),
                button_text: getVal('button_text'),
                button_url: getVal('button_url'),
                video_url: getVal('video_url'),
                image: getVal('image'),
                theme_style: getVal('theme_style') || 'light',
                layout: getVal('layout') || 'image_left',
                bullets: bullets,
            });
            openSectionInspector(secKey);
            showToast('تم نسخ القسم بنجاح — اضغط حفظ ونشر لتثبيته');
        }

        function removeCustomSection(btn, id) {
            btn.closest('.editor-section-item')?.remove();
            document.getElementById('inspector-for-custom:' + id)?.remove();
            updateSectionOrderNumbers();
            markUnsavedChanges();
            closeSectionInspector();
            showToast('تم حذف القسم المخصص');
        }

        function syncCustomCardTitle(id, val) {
            const card = document.querySelector(`.editor-section-item[data-custom-id="${id}"] .section-display-title`);
            if (card) card.textContent = val.trim() || 'قسم مخصص';
        }

        // 5. Focused Single-Section Inspector
        const inlineListInspectorKeys = ['stats', 'faq', 'services', 'process', 'testimonials'];
        function openSectionInspector(secKey) {
            if (isFullscreenPreview) toggleFullscreenPreview();
            switchStudioTabRaw('sections');
            document.getElementById('sectionsOverviewMode').classList.add('hidden');
            document.getElementById('sectionInspectorMode').classList.remove('hidden');
            document.querySelectorAll('.section-inspector-panel').forEach(p => p.classList.add('hidden'));

            let anchor = secKey;
            let title = 'تعديل القسم';

            if (secKey.startsWith('custom:')) {
                const cPanel = document.getElementById('inspector-for-' + secKey);
                cPanel?.classList.remove('hidden');
                const cId = secKey.replace('custom:', '');
                anchor = 'custom-sec-' + cId;
                title = document.querySelector(`.editor-section-item[data-custom-id="${cId}"] .section-display-title`)?.textContent || 'تعديل قسم مخصص';
            } else if (secKey === 'hero' || secKey === 'about' || secKey === 'cta' || secKey === 'countdown' || inlineListInspectorKeys.includes(secKey)) {
                document.getElementById('inspector-for-' + secKey)?.classList.remove('hidden');
                anchor = sectionMetaMap[secKey]?.anchor || secKey;
                title = sectionMetaMap[secKey]?.name || secKey;
            } else if (secKey === 'contact' || secKey === 'map') {
                switchStudioTab('contact');
                scrollToPreviewSection(secKey);
                return;
            } else {
                const scPanel = document.getElementById('inspector-for-shortcut');
                const info = dashboardShortcutMeta[secKey] || { title: sectionMetaMap[secKey]?.name || secKey, desc: 'يُدار محتوى هذا القسم من لوحة تحكم المتجر.', label: 'فتح لوحة التحكم', url: "{{ route('tenant.dashboard') }}" };
                document.getElementById('shortcutInspectorHeading').textContent = info.title;
                document.getElementById('shortcutInspectorDesc').textContent = info.desc;
                document.getElementById('shortcutDashboardLink').href = info.url;
                document.getElementById('shortcutDashboardLabel').textContent = info.label;
                scPanel?.classList.remove('hidden');
                anchor = sectionMetaMap[secKey]?.anchor || secKey;
                title = info.title;
            }

            document.getElementById('focusedInspectorTitle').textContent = title;
            const scrollBtn = document.getElementById('focusedPreviewScrollBtn');
            if (scrollBtn) scrollBtn.onclick = () => scrollToPreviewSection(anchor);
            scrollToPreviewSection(anchor);
        }

        function switchStudioTabRaw(tabKey) {
            document.querySelectorAll('.studio-tab-panel').forEach(p => p.classList.add('hidden'));
            document.querySelectorAll('.studio-tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('studio-tab-' + tabKey)?.classList.remove('hidden');
            document.querySelector(`.studio-tab-btn[data-studio-tab="${tabKey}"]`)?.classList.add('active');
        }

        function closeSectionInspector() {
            document.getElementById('sectionInspectorMode')?.classList.add('hidden');
            document.getElementById('sectionsOverviewMode')?.classList.remove('hidden');
        }

        // 6. Section Library Modal
        function syncLibraryModalStatuses() {
            document.querySelectorAll('#libraryStandardSectionsGrid .library-std-btn').forEach(btn => {
                const key = btn.getAttribute('data-lib-key');
                const isActive = !!document.querySelector(`#editorSectionList .editor-section-item[data-key="${key}"]`);
                const badge = btn.querySelector('.lib-status-badge');
                if (!badge) return;
                if (isActive) {
                    badge.textContent = 'مُضاف';
                    badge.className = 'lib-status-badge text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 shrink-0';
                } else {
                    badge.textContent = '+ إضافة';
                    badge.className = 'lib-status-badge text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#EFE4FF] text-[#39176E] shrink-0';
                }
            });
        }

        function openSectionLibraryModal() {
            syncLibraryModalStatuses();
            const modal = document.getElementById('sectionLibraryModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeSectionLibraryModal() {
            const modal = document.getElementById('sectionLibraryModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function handleLibraryStandardAction(key) {
            const isActive = !!document.querySelector(`#editorSectionList .editor-section-item[data-key="${key}"]`);
            if (isActive) {
                closeSectionLibraryModal();
                openSectionInspector(key);
            } else {
                restoreStandardSection(key);
            }
        }

        // 7. Smooth Scroll & Flash Highlight inside Live Preview Iframe
        function scrollToPreviewSection(anchorId) {
            const frame = document.getElementById('previewFrame');
            const doc = frame?.contentDocument;
            if (!doc) return;
            const target = doc.getElementById(anchorId)
                || doc.querySelector(`[data-section="${anchorId}"]`)
                || (anchorId === 'hero' ? doc.querySelector('main section, section') : null);
            if (!target) return;
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            const prevOutline = target.style.outline;
            const prevOffset = target.style.outlineOffset;
            target.style.outline = '3px solid #FD6903';
            target.style.outlineOffset = '-3px';
            setTimeout(() => {
                target.style.outline = prevOutline;
                target.style.outlineOffset = prevOffset;
            }, 1600);
        }

        // 8. Device Switcher
        function setDevice(device) {
            const container = document.getElementById('viewportContainer');
            const badge = document.getElementById('canvasDimensionBadge');
            const btnDesktop = document.getElementById('btnDeviceDesktop');
            const btnTablet = document.getElementById('btnDeviceTablet');
            const btnMobile = document.getElementById('btnDeviceMobile');

            [btnDesktop, btnTablet, btnMobile].forEach(btn => {
                btn.className = 'px-3 py-1.5 rounded-lg text-xs font-medium text-white/65 hover:text-white flex items-center gap-1.5 transition';
            });

            if (device === 'desktop') {
                btnDesktop.className = 'px-3 py-1.5 rounded-lg text-xs font-medium text-white bg-[#39176E] shadow-sm flex items-center gap-1.5 transition';
                container.className = 'w-full h-full bg-white rounded-none border-0 transition-[width,max-width,border-radius] duration-300 ease-out flex flex-col overflow-hidden';
                badge.textContent = 'العرض: 100% (شاشة كمبيوتر)';
            } else if (device === 'tablet') {
                btnTablet.className = 'px-3 py-1.5 rounded-lg text-xs font-medium text-white bg-[#39176E] shadow-sm flex items-center gap-1.5 transition';
                container.className = 'w-[768px] max-w-full h-[94%] bg-white rounded-2xl border-4 border-[#01003A] transition-[width,max-width,border-radius] duration-300 ease-out flex flex-col overflow-hidden';
                badge.textContent = 'العرض: 768px (تابلت)';
            } else if (device === 'mobile') {
                btnMobile.className = 'px-3 py-1.5 rounded-lg text-xs font-medium text-white bg-[#39176E] shadow-sm flex items-center gap-1.5 transition';
                container.className = 'w-[390px] max-w-full h-[94%] bg-white rounded-3xl border-4 border-[#01003A] transition-[width,max-width,border-radius] duration-300 ease-out flex flex-col overflow-hidden';
                badge.textContent = 'العرض: 390px (جوال)';
            }
        }

        // 9. Colors, Fonts, Themes & Nav Links
        function toggleThemeStudioBoxes(themeKey) {
            const boxMap = {
                qafila: 'qafilaThemeStudioBox',
                ayar: 'ayarThemeStudioBox',
                dental: 'dentalThemeStudioBox',
                baantepa: 'baantepaThemeStudioBox',
                ters: 'tersThemeStudioBox',
                madar: 'madarThemeStudioBox',
                basma: 'basmaThemeStudioBox',
            };
            Object.entries(boxMap).forEach(([k, id]) => {
                const box = document.getElementById(id);
                if (!box) return;
                const active = themeKey === k;
                box.classList.toggle('hidden', !active);
                box.querySelectorAll('input, textarea, select').forEach(el => {
                    el.disabled = !active;
                });
            });
        }

        function selectTheme(themeKey) {
            document.getElementById('selectedThemeInput').value = themeKey;
            document.querySelectorAll('.theme-card').forEach(c => c.classList.remove('active'));
            document.getElementById('theme-card-' + themeKey)?.classList.add('active');
            toggleThemeStudioBoxes(themeKey);
            markUnsavedChanges();
        }

        function applyLivePreviewThemeVars() {
            const frame = document.getElementById('previewFrame');
            const doc = frame?.contentDocument;
            if (!doc || !doc.documentElement) return;
            const p = document.getElementById('primaryColorText')?.value?.trim();
            const s = document.getElementById('secondaryColorText')?.value?.trim();
            const root = doc.documentElement.style;
            if (p && /^#[0-9A-Fa-f]{6}$/.test(p)) {
                ['--primary', '--violet', '--petrol', '--dn-blue', '--red', '--brand', '--deep'].forEach(v => root.setProperty(v, p));
            }
            if (s && /^#[0-9A-Fa-f]{6}$/.test(s)) {
                ['--secondary', '--night', '--amber', '--wine', '--accent', '--coral'].forEach(v => root.setProperty(v, s));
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
        function applyBrandPreset(primary, secondary) {
            document.getElementById('primaryColorPicker').value = primary;
            document.getElementById('primaryColorText').value = primary;
            document.getElementById('secondaryColorPicker').value = secondary;
            document.getElementById('secondaryColorText').value = secondary;
            applyLivePreviewThemeVars();
            markUnsavedChanges();
            showToast('تم تطبيق الألوان في المعاينة — اضغط حفظ ونشر لتثبيتها');
        }
        function previewFont(font) {
            const doc = document.getElementById('previewFrame')?.contentDocument;
            if (doc && doc.body) doc.body.style.fontFamily = `'${font}', sans-serif`;
            markUnsavedChanges();
        }
        function addNavLinkRow(containerId, labelName, urlName) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'flex items-center gap-1.5 nav-link-row';
            row.innerHTML = `
                <input type="text" name="${labelName}" placeholder="اسم الرابط" class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC]">
                <input type="text" name="${urlName}" placeholder="#section أو https://..." class="w-1/2 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] dir-ltr text-left">
                <button type="button" onclick="this.closest('.nav-link-row').remove(); markUnsavedChanges();" class="text-rose-500 px-1.5 text-xs"><i class="fa-solid fa-xmark"></i></button>
            `;
            container.appendChild(row);
            markUnsavedChanges();
        }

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
                prevBtn.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-[#39176E] text-white transition';
                editBtn.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold text-white/75 bg-white/10 transition';
            } else {
                preview.classList.add('hidden');
                preview.classList.remove('flex');
                inspector.classList.remove('hidden');
                inspector.classList.add('flex');
                editBtn.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold bg-[#39176E] text-white transition';
                prevBtn.className = 'flex-1 py-1.5 rounded-lg text-xs font-bold text-white/75 bg-white/10 transition';
            }
        }

        // 10. Save, Auto-Save, Live Text Sync, Dropzones, Fullscreen & Toast
        let hasUnsavedChanges = false;
        let autoSaveEnabled = localStorage.getItem('refak_editor_autosave') === '1';
        let autoSaveTimer = null;
        let isSavingNow = false;
        let isFullscreenPreview = false;

        function toggleAutoSave(enabled) {
            autoSaveEnabled = !!enabled;
            localStorage.setItem('refak_editor_autosave', autoSaveEnabled ? '1' : '0');
            if (autoSaveEnabled) {
                showToast('تم تفعيل الحفظ التلقائي أثناء التعديل');
                if (hasUnsavedChanges) scheduleAutoSave();
            } else {
                if (autoSaveTimer) clearTimeout(autoSaveTimer);
                showToast('تم إيقاف الحفظ التلقائي');
            }
        }

        function scheduleAutoSave() {
            if (!autoSaveEnabled || isSavingNow) return;
            if (autoSaveTimer) clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                if (hasUnsavedChanges && !isSavingNow) {
                    saveEditor({ silent: true });
                }
            }, 1800);
        }

        function toggleFullscreenPreview() {
            const pane = document.getElementById('editorInspectorPane');
            const exitBtn = document.getElementById('exitFullscreenBtn');
            const topBtn = document.getElementById('btnFullscreenPreview');
            if (!pane) return;
            isFullscreenPreview = !isFullscreenPreview;
            if (isFullscreenPreview) {
                pane.classList.add('sm:hidden');
                exitBtn?.classList.remove('hidden');
                if (topBtn) topBtn.classList.add('bg-[#39176E]', 'text-white');
            } else {
                pane.classList.remove('sm:hidden');
                exitBtn?.classList.add('hidden');
                if (topBtn) topBtn.classList.remove('bg-[#39176E]', 'text-white');
            }
        }

        function syncLiveHeroText(field, val) {
            const doc = document.getElementById('previewFrame')?.contentDocument;
            if (!doc) return;
            const target = doc.querySelector(`[data-live-hero="${field}"]`);
            if (target && val.trim() !== '') target.textContent = val;
        }

        function syncLiveCustomField(secId, field, val) {
            const doc = document.getElementById('previewFrame')?.contentDocument;
            if (!doc) return;
            const secEl = doc.getElementById('custom-sec-' + secId);
            if (!secEl) return;
            const el = secEl.querySelector(`[data-live-field="${field}"]`);
            if (el) el.textContent = val;
        }

        function initEditorDropzones() {
            document.querySelectorAll('.refak-dropzone').forEach(zone => {
                if (zone.dataset.dzBound === '1') return;
                zone.dataset.dzBound = '1';
                const targetId = zone.getAttribute('data-dropzone-target');
                const prevId = zone.getAttribute('data-preview-img');
                const metaId = zone.getAttribute('data-meta-label');
                const input = document.getElementById(targetId) || zone.querySelector('input[type="file"]');
                if (!input) return;

                const previewFile = (file) => {
                    if (!file || !file.type.startsWith('image/')) return;
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        const img = document.getElementById(prevId);
                        const fb = document.getElementById(prevId + 'Fallback');
                        if (img) { img.src = ev.target.result; img.classList.remove('hidden'); }
                        if (fb) fb.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                    const metaEl = document.getElementById(metaId);
                    if (metaEl) metaEl.textContent = `${file.name} (${Math.max(1, Math.round(file.size / 1024))} KB)`;
                    markUnsavedChanges();
                };

                zone.addEventListener('click', (e) => { if (e.target !== input) input.click(); });
                input.addEventListener('change', () => { if (input.files?.[0]) previewFile(input.files[0]); });
                zone.addEventListener('dragover', (e) => { e.preventDefault(); zone.classList.add('is-dragover'); });
                zone.addEventListener('dragleave', () => zone.classList.remove('is-dragover'));
                zone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    zone.classList.remove('is-dragover');
                    const file = e.dataTransfer?.files?.[0];
                    if (file) {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        input.files = dt.files;
                        previewFile(file);
                    }
                });
            });
        }

        function addEditorStatRow() {
            const c = document.getElementById('editorStatsContainer');
            if (!c) return;
            const d = document.createElement('div');
            d.className = 'p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] grid grid-cols-12 gap-2 items-center';
            d.innerHTML = `<input type="text" name="stats_values[]" placeholder="+100" class="col-span-4 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold"><input type="text" name="stats_labels[]" placeholder="الوصف" class="col-span-7 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white"><button type="button" onclick="this.closest('div').remove(); markUnsavedChanges();" class="col-span-1 text-[#51627A] hover:text-rose-600"><i class="fa-regular fa-trash-can text-xs"></i></button>`;
            c.appendChild(d);
            markUnsavedChanges();
        }
        function addEditorFaqRow() {
            const c = document.getElementById('editorFaqContainer');
            if (!c) return;
            const d = document.createElement('div');
            d.className = 'editor-inline-row p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] space-y-1.5';
            d.innerHTML = `<div class="flex items-center gap-2"><input type="text" name="faq_questions[]" placeholder="السؤال..." class="flex-1 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold"><button type="button" onclick="this.closest('.editor-inline-row').remove(); markUnsavedChanges();" class="text-[#51627A] hover:text-rose-600 px-1"><i class="fa-regular fa-trash-can text-xs"></i></button></div><textarea name="faq_answers[]" rows="2" placeholder="الإجابة..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white"></textarea>`;
            c.appendChild(d);
            markUnsavedChanges();
        }
        function addEditorServiceRow() {
            const c = document.getElementById('editorServicesContainer');
            if (!c) return;
            const d = document.createElement('div');
            d.className = 'editor-inline-row p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] space-y-1.5';
            d.innerHTML = `<div class="flex items-center gap-2"><input type="text" name="services_titles[]" placeholder="اسم الخدمة" class="flex-1 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold"><input type="text" name="services_prices[]" placeholder="السعر" class="w-20 text-xs px-2 py-1.5 rounded-lg border border-[#D4DFEC] bg-white"><button type="button" onclick="this.closest('.editor-inline-row').remove(); markUnsavedChanges();" class="text-[#51627A] hover:text-rose-600 px-1"><i class="fa-regular fa-trash-can text-xs"></i></button></div><input type="text" name="services_descs[]" placeholder="وصف مختصر..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">`;
            c.appendChild(d);
            markUnsavedChanges();
        }
        function addEditorProcessRow() {
            const c = document.getElementById('editorProcessContainer');
            if (!c) return;
            const d = document.createElement('div');
            d.className = 'editor-inline-row p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] space-y-1.5';
            d.innerHTML = `<div class="flex items-center gap-2"><input type="text" name="process_titles[]" placeholder="عنوان الخطوة" class="flex-1 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold"><button type="button" onclick="this.closest('.editor-inline-row').remove(); markUnsavedChanges();" class="text-[#51627A] hover:text-rose-600 px-1"><i class="fa-regular fa-trash-can text-xs"></i></button></div><input type="text" name="process_descs[]" placeholder="شرح مختصر..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white">`;
            c.appendChild(d);
            markUnsavedChanges();
        }
        function addEditorTestimonialRow() {
            const c = document.getElementById('editorTestimonialsContainer');
            if (!c) return;
            const d = document.createElement('div');
            d.className = 'editor-inline-row p-2.5 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] space-y-1.5';
            d.innerHTML = `<div class="flex items-center gap-2"><input type="text" name="testimonials_names[]" placeholder="اسم العميل" class="flex-1 text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-bold"><input type="text" name="testimonials_roles[]" placeholder="الصفة" class="w-24 text-xs px-2 py-1.5 rounded-lg border border-[#D4DFEC] bg-white"><button type="button" onclick="this.closest('.editor-inline-row').remove(); markUnsavedChanges();" class="text-[#51627A] hover:text-rose-600 px-1"><i class="fa-regular fa-trash-can text-xs"></i></button></div><textarea name="testimonials_quotes[]" rows="2" placeholder="نص التقييم..." class="w-full text-xs px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white"></textarea>`;
            c.appendChild(d);
            markUnsavedChanges();
        }

        window.addEventListener('beforeunload', function(e) {
            if (hasUnsavedChanges) { e.preventDefault(); e.returnValue = ''; }
        });
        window.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
                e.preventDefault();
                saveEditor();
            } else if (e.key === 'Escape') {
                closeSectionLibraryModal();
                if (isFullscreenPreview) toggleFullscreenPreview();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            initAllSectionDrag();
            initEditorDropzones();
            const autoEl = document.getElementById('autoSaveToggle');
            if (autoEl) autoEl.checked = autoSaveEnabled;
            const form = document.getElementById('editorForm');
            form?.addEventListener('input', markUnsavedChanges);
            form?.addEventListener('change', markUnsavedChanges);
            form?.addEventListener('submit', function(e) {
                e.preventDefault();
                saveEditor();
            });
        });

        function markUnsavedChanges() {
            hasUnsavedChanges = true;
            const statusEl = document.getElementById('saveStatus');
            if (statusEl) {
                statusEl.innerHTML = '<span class="text-amber-300 flex items-center gap-1"><i class="fa-solid fa-circle-dot"></i><span>توجد تغييرات غير محفوظة</span></span>';
            }
            scheduleAutoSave();
        }

        function reloadPreview() {
            const frame = document.getElementById('previewFrame');
            if (frame) {
                const url = new URL(frame.src);
                url.searchParams.set('v', Date.now());
                frame.src = url.toString();
            }
        }

        let toastTimer = null;
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toastNotification');
            const msgEl = document.getElementById('toastMessage');
            const iconEl = document.getElementById('toastIcon');
            if (!toast || !msgEl) return;

            if (type === 'error') {
                toast.className = 'fixed bottom-5 right-5 z-[80] bg-rose-950 text-rose-100 px-4 py-3 rounded-2xl border border-rose-700 shadow-xl text-xs font-semibold flex items-center gap-2.5 transform transition-[transform,opacity] duration-300 pointer-events-none';
                if (iconEl) iconEl.className = 'fa-solid fa-circle-exclamation text-rose-400 text-sm';
            } else {
                toast.className = 'fixed bottom-5 right-5 z-[80] bg-[#01003A] text-white px-4 py-3 rounded-2xl border border-white/15 shadow-xl text-xs font-semibold flex items-center gap-2.5 transform transition-[transform,opacity] duration-300 pointer-events-none';
                if (iconEl) iconEl.className = 'fa-solid fa-circle-check text-emerald-400 text-sm';
            }

            msgEl.textContent = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.add('translate-y-20', 'opacity-0'), 3400);
        }

        async function saveEditor(opts = {}) {
            if (isSavingNow) return;
            isSavingNow = true;
            const silent = !!opts.silent;
            const form = document.getElementById('editorForm');
            const formData = new FormData(form);
            const saveBtn = document.getElementById('saveBtn');
            const statusEl = document.getElementById('saveStatus');

            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xs"></i><span>جاري النشر...</span>';
            if (statusEl) statusEl.innerHTML = '<span class="text-white/60 flex items-center gap-1"><i class="fa-solid fa-spinner fa-spin text-[10px]"></i><span>جاري مزامنة المتجر...</span></span>';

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
                    if (statusEl) statusEl.innerHTML = `<span class="text-emerald-400 flex items-center gap-1"><i class="fa-regular fa-circle-check"></i><span>${silent ? 'تم الحفظ تلقائياً' : 'تم الحفظ وتحديث المتجر'}</span></span>`;
                    reloadPreview();
                    if (!silent) showToast('تم حفظ التعديلات وتحديث المتجر مباشرة!');
                } else {
                    const firstValidationError = data.errors ? Object.values(data.errors).flat()[0] : null;
                    if (statusEl) statusEl.innerHTML = '<span class="text-rose-400 flex items-center gap-1"><i class="fa-solid fa-triangle-exclamation"></i><span>فشل الحفظ</span></span>';
                    showToast(firstValidationError || data.message || 'حدث خطأ أثناء الحفظ', 'error');
                }
            } catch (err) {
                if (statusEl) statusEl.innerHTML = '<span class="text-rose-400 flex items-center gap-1"><i class="fa-solid fa-triangle-exclamation"></i><span>خطأ في الاتصال</span></span>';
                showToast('تعذر حفظ البيانات، يرجى التحقق من الاتصال والمحاولة مجدداً.', 'error');
            } finally {
                isSavingNow = false;
                saveBtn.disabled = false;
                saveBtn.innerHTML = '<i class="fa-solid fa-floppy-disk text-xs"></i><span>حفظ ونشر</span>';
            }
        }

        async function generateAiText(type, targetId, btn) {
            const businessName = document.getElementById('heroBusinessName')?.value || "{{ $site->business_name }}";
            const theme = document.getElementById('selectedThemeInput')?.value || "{{ $site->theme }}";
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-[10px]"></i> جاري الصياغة...';
            btn.disabled = true;

            try {
                const response = await fetch("{{ route('tenant.ai.generate') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ type: type, business_name: businessName, theme: theme })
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
