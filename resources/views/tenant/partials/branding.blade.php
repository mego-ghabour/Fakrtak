                    <!-- TAB 3: BRANDING (الهوية والمظهر والألوان والخطوط) -->
                    @php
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
                        $brandPrimary = $site->primary_color ?? '#39176E';
                        $brandSecondary = $site->secondary_color ?? '#FD6903';
                        $currentFont = $site->font_family ?? 'Cairo';
                        $colorPresets = [
                            ['name' => 'رِفاك الملكي', 'primary' => '#39176E', 'secondary' => '#FD6903'],
                            ['name' => 'تنفيذي أزرق', 'primary' => '#0F172A', 'secondary' => '#2563EB'],
                            ['name' => 'فاخر ذهبي', 'primary' => '#141414', 'secondary' => '#C59D5F'],
                            ['name' => 'زمردي طبي', 'primary' => '#065F46', 'secondary' => '#10B981'],
                            ['name' => 'وردي أنيق', 'primary' => '#881337', 'secondary' => '#F43F5E'],
                            ['name' => 'مطاعم دافئ', 'primary' => '#7C2D12', 'secondary' => '#F59E0B'],
                        ];
                    @endphp
                    <div id="tab-branding" class="tab-content hidden space-y-6">
                        <!-- Top Tip Banner -->
                        <div class="rounded-2xl bg-gradient-to-l from-[#EFE4FF]/80 via-[#F6F9FF] to-white border border-[#E2CEFF] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-[#39176E] text-white flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                                </span>
                                <div>
                                    <strong class="text-[#01003A] block font-bold">استوديو الهوية البصرية للمتجر</strong>
                                    <span class="text-[#51627A]">خصص القالب، باليت الألوان، الخطوط، والشعار بتجربة بصرية فورية.</span>
                                </div>
                            </div>
                            <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 font-bold text-white bg-[#39176E] hover:bg-[#01003A] px-4 py-2 rounded-xl transition shrink-0">
                                <span>فتح المحرر المرئي</span>
                                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            </a>
                        </div>

                        <form data-ajax-save="true" action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf

                            <!-- 1. Business Activity & Visual Theme Picker -->
                            <div class="bg-white border border-[#E4EEF0] rounded-2xl p-5 sm:p-6 space-y-5 shadow-[0_10px_30px_-20px_rgba(1,0,58,0.14)]">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#EFF3F8]">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#01003A]">نوع النشاط وقالب التصميم</h3>
                                        <p class="text-xs text-[#51627A] mt-0.5">اختر قطاع متجرك والقالب التصميمي المناسب — يمكنك التبديل في أي وقت دون فقدان البيانات.</p>
                                    </div>
                                    <div class="w-full sm:w-72 shrink-0">
                                        <select name="business_type" class="w-full text-[13px] font-semibold text-[#01003A] bg-[#F6F9FF] border border-[#D4DFEC] rounded-xl px-3.5 py-2.5 cursor-pointer">
                                            @foreach($activities ?? [] as $aKey => $a)
                                                <option value="{{ $aKey }}" {{ ($site->business_type ?? $site->theme) === $aKey ? 'selected' : '' }}>
                                                    {{ $a['name'] }} ({{ $a['category'] }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3.5">
                                    @foreach($themes as $themeKey => $t)
                                        @php $thumb = $themeImages[$themeKey] ?? '/images/refak/73e249da17418b02.png'; @endphp
                                        <label class="cursor-pointer group flex">
                                            <input type="radio" name="theme" value="{{ $themeKey }}" {{ $site->theme === $themeKey ? 'checked' : '' }} class="peer sr-only">
                                            <div class="w-full rounded-2xl border border-[#E4EEF0] peer-checked:border-[#39176E] peer-checked:ring-2 peer-checked:ring-[#39176E]/20 peer-checked:bg-[#FAF7FF] bg-white p-2.5 transition-all hover:border-[#39176E]/45 flex flex-col justify-between gap-2.5">
                                                <div class="relative aspect-[16/10] rounded-xl overflow-hidden bg-[#F6F9FF] border border-[#E4EEF0]">
                                                    <img src="{{ $thumb }}" alt="{{ $t['name'] }}" loading="lazy" class="w-full h-full object-cover object-top transition-transform duration-300 group-hover:scale-[1.03]">
                                                    <span class="absolute top-2 right-2 inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-xs text-[#01003A] text-[10px] font-bold px-2 py-0.5 rounded-full shadow-xs">
                                                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $t['primary_color'] ?? '#39176E' }}"></span>
                                                        <span>{{ $t['category'] }}</span>
                                                    </span>
                                                </div>
                                                <div class="px-1 pb-0.5 flex items-center justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <span class="font-bold text-xs text-[#01003A] block truncate">{{ $t['name'] }}</span>
                                                        @if(!empty($t['suitable_label']))
                                                            <span class="text-[11px] text-[#51627A] block truncate">{{ $t['suitable_label'] }}</span>
                                                        @endif
                                                    </div>
                                                    <span class="w-5 h-5 rounded-full border border-[#D4DFEC] peer-checked:border-[#39176E] flex items-center justify-center shrink-0 text-[10px] text-[#39176E]">
                                                        <i class="fa-solid fa-check opacity-0 peer-checked:opacity-100"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 2. Modern Color Studio & Typography Preview -->
                            <div class="bg-white border border-[#E4EEF0] rounded-2xl p-5 sm:p-6 space-y-5 shadow-[0_10px_30px_-20px_rgba(1,0,58,0.14)]">
                                <div class="pb-3 border-b border-[#EFF3F8]">
                                    <h3 class="text-sm font-bold text-[#01003A]">استوديو الألوان والخطوط</h3>
                                    <p class="text-xs text-[#51627A] mt-0.5">اختر من الباليتات المصممة جاهزة أو خصص ألوان علامتك التجارية وشاهد المعاينة الحية فوراً.</p>
                                </div>

                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                                    <!-- Left Controls (7 cols) -->
                                    <div class="lg:col-span-7 space-y-5">
                                        <!-- Curated 1-Click Color Palettes -->
                                        <div class="space-y-2">
                                            <span class="text-xs font-bold text-[#01003A] block">باليتات ألوان جاهزة (ضغطة واحدة)</span>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($colorPresets as $preset)
                                                    <button type="button"
                                                            onclick="applyBrandColorPreset('{{ $preset['primary'] }}', '{{ $preset['secondary'] }}')"
                                                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-[#E4EEF0] bg-[#F6F9FF] hover:bg-white hover:border-[#39176E] text-xs font-semibold text-[#01003A] transition shadow-2xs">
                                                        <span class="flex -space-x-1 space-x-reverse">
                                                            <span class="w-3.5 h-3.5 rounded-full border border-white shadow-2xs" style="background-color: {{ $preset['primary'] }}"></span>
                                                            <span class="w-3.5 h-3.5 rounded-full border border-white shadow-2xs" style="background-color: {{ $preset['secondary'] }}"></span>
                                                        </span>
                                                        <span>{{ $preset['name'] }}</span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Custom Color Swatch Cards -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                            <div class="p-3.5 rounded-2xl border border-[#E4EEF0] bg-[#FAFBFD] flex items-center gap-3">
                                                <input type="color" id="primaryColorPicker" name="primary_color" value="{{ $brandPrimary }}" oninput="syncColorHex('primaryColorPicker', 'primaryColorHex'); updateBrandLivePreview()" class="refak-color-swatch shrink-0">
                                                <div class="min-w-0 flex-1 space-y-1">
                                                    <label for="primaryColorHex" class="block text-[11px] font-bold text-[#51627A]">اللون الأساسي (Primary)</label>
                                                    <input type="text" id="primaryColorHex" dir="ltr" value="{{ $brandPrimary }}" oninput="syncColorPicker('primaryColorHex', 'primaryColorPicker'); updateBrandLivePreview()" maxlength="7" class="w-full text-xs font-bold px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-mono text-left uppercase">
                                                </div>
                                            </div>

                                            <div class="p-3.5 rounded-2xl border border-[#E4EEF0] bg-[#FAFBFD] flex items-center gap-3">
                                                <input type="color" id="secondaryColorPicker" name="secondary_color" value="{{ $brandSecondary }}" oninput="syncColorHex('secondaryColorPicker', 'secondaryColorHex'); updateBrandLivePreview()" class="refak-color-swatch shrink-0">
                                                <div class="min-w-0 flex-1 space-y-1">
                                                    <label for="secondaryColorHex" class="block text-[11px] font-bold text-[#51627A]">اللون الثانوي (Accent)</label>
                                                    <input type="text" id="secondaryColorHex" dir="ltr" value="{{ $brandSecondary }}" oninput="syncColorPicker('secondaryColorHex', 'secondaryColorPicker'); updateBrandLivePreview()" maxlength="7" class="w-full text-xs font-bold px-2.5 py-1.5 rounded-lg border border-[#D4DFEC] bg-white font-mono text-left uppercase">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Arabic Font Picker -->
                                        <div class="space-y-1.5">
                                            <label for="fontSelector" class="block text-xs font-bold text-[#01003A]">الخط العربي للموقع</label>
                                            <select name="font_family" id="fontSelector" onchange="previewSelectedFont(this.value)" class="w-full text-[13px] font-semibold px-3.5 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                                @php
                                                    $availableFonts = [
                                                        'Cairo' => 'خط كايرو (Cairo) - عصري ومتوازن',
                                                        'IBM Plex Sans Arabic' => 'آي بي إم بلكس (IBM Plex Sans) - رقمي ومهني',
                                                        'Alexandria' => 'الإسكندرية (Alexandria) - هندسي وفخم',
                                                        'Almarai' => 'المراعي (Almarai) - أنيق ومقروء',
                                                        'Tajawal' => 'تجوال (Tajawal) - واضح وبسيط',
                                                        'Readex Pro' => 'ريدكس برو (Readex Pro) - تقني حديث',
                                                        'Changa' => 'شانجا (Changa) - جريء للمطاعم والرياضة'
                                                    ];
                                                @endphp
                                                @foreach($availableFonts as $fontKey => $fontLabel)
                                                    <option value="{{ $fontKey }}" {{ $currentFont === $fontKey ? 'selected' : '' }}>
                                                        {{ $fontLabel }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Live Brand Card Preview (5 cols) -->
                                    <div class="lg:col-span-5 rounded-2xl border border-[#E4EEF0] bg-[#F6F9FF] p-4 space-y-3">
                                        <span class="text-[11px] font-bold text-[#51627A] block">معاينة تناسق الألوان والخط في موقعك:</span>
                                        <div id="fontPreviewBox" class="rounded-2xl bg-white border border-[#E4EEF0] overflow-hidden shadow-xs">
                                            <div id="brandLiveHeader" class="px-4 py-3 text-white flex items-center justify-between" style="background-color: {{ $brandPrimary }}">
                                                <span class="text-xs font-extrabold truncate" style="font-family: '{{ $currentFont }}', sans-serif;">{{ $site->business_name }}</span>
                                                <span id="brandLiveBadge" class="text-[10px] font-bold px-2.5 py-0.5 rounded-full text-white" style="background-color: {{ $brandSecondary }}">نشط</span>
                                            </div>
                                            <div class="p-4 space-y-3">
                                                <h4 id="fontPreviewSample" class="text-base font-extrabold text-[#01003A]" style="font-family: '{{ $currentFont }}', sans-serif;">
                                                    {{ $site->business_name }}
                                                </h4>
                                                <p id="fontPreviewSub" class="text-xs text-[#51627A] leading-relaxed" style="font-family: '{{ $currentFont }}', sans-serif;">
                                                    أفضل الحلول والمنتجات بجودة عالية وسرعة تواصل عبر واتساب.
                                                </p>
                                                <div class="flex items-center gap-2 pt-1">
                                                    <span id="brandLivePrimaryBtn" class="px-4 py-1.5 rounded-xl text-xs font-bold text-white" style="background-color: {{ $brandPrimary }}">اطلب الآن</span>
                                                    <span id="brandLiveSecondaryBtn" class="px-3 py-1.5 rounded-xl text-xs font-bold text-white" style="background-color: {{ $brandSecondary }}">تواصل</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Modern Drag & Drop Logo & Favicon Studio -->
                            <div class="bg-white border border-[#E4EEF0] rounded-2xl p-5 sm:p-6 space-y-4 shadow-[0_10px_30px_-20px_rgba(1,0,58,0.14)]">
                                <div class="pb-3 border-b border-[#EFF3F8]">
                                    <h3 class="text-sm font-bold text-[#01003A]">الشعار (Logo) وأيقونة المتصفح (Favicon)</h3>
                                    <p class="text-xs text-[#51627A] mt-0.5">اسحب الصورة وأفلتها داخل الإطار أو اضغط لاختيار ملف مع معاينة فورية.</p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <!-- Logo Dropzone -->
                                    <div class="rounded-2xl border border-[#E4EEF0] bg-[#FAFBFD] p-4 space-y-3">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-[#01003A]">شعار الموقع الرئيسي (Logo)</span>
                                            @if($site->logo)
                                                <label class="inline-flex items-center gap-1.5 text-[11px] text-rose-600 font-bold cursor-pointer bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-200">
                                                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-rose-300">
                                                    <span>حذف الشعار الحالي</span>
                                                </label>
                                            @endif
                                        </div>

                                        <div class="refak-dropzone border-2 border-dashed border-[#CBD5E1] hover:border-[#39176E] rounded-2xl bg-white p-4 text-center cursor-pointer transition group"
                                             data-dropzone-target="logoFileInput"
                                             data-preview-img="brandingLogoPreview"
                                             data-meta-label="logoFileMeta">
                                            <input type="file" id="logoFileInput" name="logo_file" accept="image/*" class="sr-only">
                                            <div class="flex flex-col items-center gap-2.5">
                                                <div class="w-20 h-20 rounded-2xl bg-[#F6F9FF] border border-[#E4EEF0] flex items-center justify-center overflow-hidden p-2">
                                                    <img id="brandingLogoPreview" src="{{ $site->logo ? $site->logo_url : '' }}" alt="Logo" class="{{ $site->logo ? '' : 'hidden' }} max-h-full max-w-full object-contain">
                                                    <i id="brandingLogoPreviewFallback" class="{{ $site->logo ? 'hidden' : '' }} fa-solid fa-cloud-arrow-up text-2xl text-[#39176E]/70 group-hover:scale-110 transition-transform"></i>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-[#01003A] block">اضغط لاختيار الشعار أو اسحبه هنا</span>
                                                    <span id="logoFileMeta" class="text-[11px] text-[#51627A] block mt-0.5">PNG شفاف أو SVG أو JPG — حتى 3 ميجابايت</span>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="text" name="logo" value="{{ $site->logo }}" placeholder="أو رابط مباشر للشعار (اختياري) https://..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-white dir-ltr text-left">
                                    </div>

                                    <!-- Favicon Dropzone -->
                                    <div class="rounded-2xl border border-[#E4EEF0] bg-[#FAFBFD] p-4 space-y-3">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-[#01003A]">أيقونة المتصفح (Favicon)</span>
                                            <span class="text-[11px] font-semibold text-[#39176E] bg-[#EFE4FF] px-2.5 py-0.5 rounded-full">مقاس مربع مثالي</span>
                                        </div>

                                        <div class="refak-dropzone border-2 border-dashed border-[#CBD5E1] hover:border-[#39176E] rounded-2xl bg-white p-4 text-center cursor-pointer transition group"
                                             data-dropzone-target="faviconFileInput"
                                             data-preview-img="brandingFaviconPreview"
                                             data-meta-label="faviconFileMeta">
                                            <input type="file" id="faviconFileInput" name="favicon_file" accept="image/*" class="sr-only">
                                            <div class="flex flex-col items-center gap-2.5">
                                                <div class="w-20 h-20 rounded-2xl bg-[#F6F9FF] border border-[#E4EEF0] flex items-center justify-center overflow-hidden p-3">
                                                    <img id="brandingFaviconPreview" src="{{ $site->favicon ? $site->favicon_url : '' }}" alt="Favicon" class="{{ $site->favicon ? '' : 'hidden' }} w-11 h-11 object-contain rounded-lg">
                                                    <i id="brandingFaviconPreviewFallback" class="{{ $site->favicon ? 'hidden' : '' }} fa-solid fa-icons text-2xl text-[#FD6903]/80 group-hover:scale-110 transition-transform"></i>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-[#01003A] block">اضغط لرفع أيقونة المتصفح أو اسحبها هنا</span>
                                                    <span id="faviconFileMeta" class="text-[11px] text-[#51627A] block mt-0.5">PNG أو ICO (64×64 أو 128×128) — تظهر في تبويب Google والمتصفح</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sticky bottom-3 z-20 bg-white/95 backdrop-blur-md border border-[#E4EEF0] rounded-2xl px-5 py-3.5 flex items-center justify-between gap-3 shadow-sm">
                                <span class="text-xs text-[#51627A] hidden sm:inline">احفظ المظهر لتطبيق الألوان والخط والشعار على موقعك مباشرة.</span>
                                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs rounded-xl shadow-xs transition mr-auto">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    <span>حفظ وتطبيق المظهر</span>
                                </button>
                            </div>
                        </form>
                    </div>
