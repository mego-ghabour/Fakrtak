                    <!-- TAB: DEDICATED SEO STUDIO (استوديو تحسين محركات البحث والظهور في جوجل والذكاء الاصطناعي) -->
                    @php $seoReport = $site->seo_score; @endphp
                    <div id="tab-seo" class="tab-content hidden space-y-6">
                        <!-- Hero SEO Readiness Header -->
                        <div class="rounded-2xl bg-gradient-to-l from-[#39176E] via-[#220B4F] to-[#01003A] text-white p-5 sm:p-6 shadow-sm">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="space-y-1.5">
                                    <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 px-3 py-1 rounded-full text-[11px] font-bold">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                        <span>استوديو محركات البحث والذكاء الاصطناعي (SEO + GEO)</span>
                                    </div>
                                    <h3 class="text-lg sm:text-xl font-extrabold leading-snug">جاهزية موقعك للظهور في Google وChatGPT</h3>
                                    <p class="text-xs text-white/80 max-w-2xl leading-relaxed">
                                        اضبط عنوان البحث، الوصف، الكلمات المفتاحية، ووسم توثيق Google Search Console لتحقيق أعلى ترتيب ومشاركة احترافية عبر واتساب.
                                    </p>
                                </div>

                                <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 shrink-0">
                                    <div class="bg-white/10 border border-white/15 rounded-2xl px-4 py-2.5 text-center min-w-[110px]">
                                        <span class="block text-[11px] text-white/75">درجة الجاهزية</span>
                                        <span class="text-2xl font-black tabular-nums {{ $seoReport['score'] >= 75 ? 'text-emerald-300' : 'text-amber-300' }}">{{ $seoReport['score'] }}%</span>
                                    </div>
                                    <button type="button" onclick="generateFullSiteSeo(this)" class="inline-flex items-center gap-2 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs px-4 py-3 rounded-xl shadow transition">
                                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                                        <span>توليد السيو الشامل ذكياً</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 8-Point SEO & E-E-A-T Audit Grid -->
                        <div class="bg-white border border-[#E4EEF0] rounded-2xl p-4 sm:p-5 space-y-3">
                            <div class="flex items-center justify-between">
                                <h4 class="text-xs font-bold text-[#01003A]">قائمة الفحص الفني وثقة محركات البحث (E-E-A-T Audit)</h4>
                                <span class="text-[11px] text-[#51627A]">انقر على أي عنصر ناقص لإكماله فوراً</span>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-[11.5px]">
                                @php
                                    $seoAuditItems = [
                                        ['key' => 'title', 'label' => 'عنوان SEO مناسب (10-75 حرفاً)', 'tab' => null],
                                        ['key' => 'description', 'label' => 'وصف تعريفي كامل (40-200 حرفاً)', 'tab' => null],
                                        ['key' => 'keywords', 'label' => 'كلمات مفتاحية مستهدفة', 'tab' => null],
                                        ['key' => 'image', 'label' => 'صورة مشاركة OG احترافية', 'tab' => null],
                                        ['key' => 'favicon', 'label' => 'أيقونة متصفح (Favicon)', 'tab' => 'branding'],
                                        ['key' => 'indexable', 'label' => 'السماح بأرشفة محركات البحث', 'tab' => null],
                                        ['key' => 'policies', 'label' => 'صفحة سياسة منشورة (خصوصية/استرجاع)', 'tab' => 'pages'],
                                        ['key' => 'contact', 'label' => 'بيانات اتصال/واتساب موثقة', 'tab' => 'settings'],
                                    ];
                                @endphp
                                @foreach($seoAuditItems as $item)
                                    @php $ok = $seoReport['checks'][$item['key']] ?? false; @endphp
                                    @if(!empty($item['tab']) && !$ok)
                                        <button type="button" onclick="switchTab('{{ $item['tab'] }}')" class="flex items-center justify-between gap-1.5 px-3 py-2.5 rounded-xl border bg-amber-50/75 border-amber-200 text-amber-900 hover:border-[#FD6903] text-right transition">
                                            <span class="flex items-center gap-1.5 min-w-0">
                                                <i class="fa-solid fa-circle-exclamation text-amber-500 shrink-0"></i>
                                                <span class="font-semibold truncate">{{ $item['label'] }}</span>
                                            </span>
                                            <i class="fa-solid fa-arrow-left text-[10px] shrink-0"></i>
                                        </button>
                                    @else
                                        <div class="flex items-center gap-1.5 px-3 py-2.5 rounded-xl border {{ $ok ? 'bg-emerald-50/70 border-emerald-200 text-emerald-900' : 'bg-amber-50/75 border-amber-200 text-amber-900' }}">
                                            <i class="fa-solid {{ $ok ? 'fa-circle-check text-emerald-600' : 'fa-circle-exclamation text-amber-500' }} shrink-0"></i>
                                            <span class="font-semibold truncate">{{ $item['label'] }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <form data-ajax-save="true" action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <input type="hidden" name="business_name" value="{{ $site->business_name }}">
                            <input type="hidden" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}">
                            <input type="hidden" name="theme" value="{{ $site->theme }}">
                            <input type="hidden" name="has_seo_settings" value="1">

                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                                <!-- Left Inputs (7 cols) -->
                                <div class="lg:col-span-7 bg-white border border-[#E4EEF0] rounded-2xl p-5 space-y-4">
                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <label class="text-xs font-bold text-[#01003A]">عنوان البحث والمشاركة (SEO & OG Title)</label>
                                            <button type="button" onclick="generateAICopy('og_title', 'ogTitleInput', this)" class="text-xs font-bold text-[#39176E] hover:text-[#FD6903] transition">
                                                توليد ذكي
                                            </button>
                                        </div>
                                        <input type="text" name="og_title" id="ogTitleInput" oninput="updateSocialPreview()" value="{{ $site->og_title ?? $site->business_name }}" placeholder="{{ $site->business_name }}" class="w-full text-[13px] px-3.5 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white">
                                        <div class="flex justify-between text-[11px] text-[#51627A] mt-1">
                                            <span>الطول المثالي في Google: 30 إلى 65 حرفاً</span>
                                            <span id="seoTitleCount" class="font-semibold">{{ mb_strlen($site->og_title ?? $site->business_name ?? '') }} حرف</span>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <label class="text-xs font-bold text-[#01003A]">الوصف التعريفي (Meta & OG Description)</label>
                                            <button type="button" onclick="generateAICopy('og_description', 'ogDescInput', this)" class="text-xs font-bold text-[#39176E] hover:text-[#FD6903] transition">
                                                توليد ذكي
                                            </button>
                                        </div>
                                        <textarea name="og_description" id="ogDescInput" oninput="updateSocialPreview()" rows="3" placeholder="اطلب الآن عبر واتساب مباشرة واستفد من عروضنا الحصرية..." class="w-full text-[13px] px-3.5 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white">{{ $site->og_description ?? $site->tagline }}</textarea>
                                        <div class="flex justify-between text-[11px] text-[#51627A] mt-1">
                                            <span>الطول المثالي في Google: 70 إلى 160 حرفاً</span>
                                            <span id="seoDescCount" class="font-semibold">{{ mb_strlen($site->og_description ?? $site->tagline ?? '') }} حرف</span>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <label class="text-xs font-bold text-[#01003A]">الكلمات المفتاحية (SEO Keywords)</label>
                                            <button type="button" onclick="generateAICopy('seo_keywords', 'seoKeywordsInput', this)" class="text-xs font-bold text-[#39176E] hover:text-[#FD6903] transition">
                                                اقتراح كلمات ذكية
                                            </button>
                                        </div>
                                        <input type="text" name="seo_keywords" id="seoKeywordsInput" value="{{ $site->seo_keywords }}" placeholder="مثال: مطعم بالرياض، وجبات طازجة، طلب واتساب..." class="w-full text-[13px] px-3.5 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white">
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                                        <div>
                                            <label class="block text-xs font-bold text-[#01003A] mb-1.5">رمز تحقق Google Search Console</label>
                                            <input type="text" name="google_site_verification" value="{{ $site->google_site_verification }}" placeholder="ألصق الكود أو وسم <meta> كامل" class="w-full text-[13px] px-3.5 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white font-mono dir-ltr">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-[#01003A] mb-1.5">صورة المشاركة (OG Image)</label>
                                            <div class="refak-dropzone border-2 border-dashed border-[#CBD5E1] hover:border-[#39176E] rounded-xl bg-[#FAFBFD] px-3.5 py-2.5 cursor-pointer transition flex items-center gap-3"
                                                 data-dropzone-target="seoOgFileInput"
                                                 data-preview-img="livePreviewImg"
                                                 data-meta-label="seoOgFileMeta">
                                                <input type="file" id="seoOgFileInput" name="og_image_file" accept="image/*" class="sr-only">
                                                <span class="w-9 h-9 rounded-xl bg-[#EFE4FF] text-[#39176E] flex items-center justify-center shrink-0">
                                                    <i class="fa-solid fa-image"></i>
                                                </span>
                                                <div class="min-w-0 text-right">
                                                    <span class="text-xs font-bold text-[#01003A] block truncate">اسحب صورة أو اضغط للاختيار</span>
                                                    <span id="seoOgFileMeta" class="text-[11px] text-[#51627A] block truncate">المقاس الموصى به 1200×630</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <label class="flex items-center gap-2.5 cursor-pointer text-xs font-bold text-[#01003A] bg-[#F6F9FF] border border-[#E4EEF0] rounded-xl px-3.5 py-3">
                                        <input type="checkbox" name="seo_indexable" value="1" {{ ($site->seo_indexable ?? true) ? 'checked' : '' }} class="rounded border-[#D4DFEC]">
                                        <span>السماح لمحركات البحث (Google / Bing / AI Search) بأرشفة الموقع وصفحاته تلقائياً</span>
                                    </label>

                                    <div class="pt-2 flex justify-end">
                                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-[#FD6903] hover:bg-[#E55D00] shadow-sm transition">
                                            <i class="fa-solid fa-floppy-disk"></i>
                                            <span>حفظ إعدادات السيو والمشاركة</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Right Simulators & Crawler URLs (5 cols) -->
                                <div class="lg:col-span-5 space-y-4">
                                    <!-- Google SERP Simulator -->
                                    <div class="bg-white border border-[#E4EEF0] rounded-2xl p-4 space-y-1.5">
                                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-[#51627A] mb-1">
                                            <i class="fa-brands fa-google text-[#39176E]"></i>
                                            <span>معاينة نتيجة البحث في Google:</span>
                                        </div>
                                        <div class="text-[11px] text-emerald-700 font-mono dir-ltr truncate">{{ $site->public_url }}</div>
                                        <div id="serpPreviewTitle" class="text-[15px] font-bold text-[#1a0dab] leading-snug line-clamp-1">
                                            {{ $site->effective_og_title }}
                                        </div>
                                        <p id="serpPreviewDesc" class="text-xs text-[#4d5156] leading-relaxed line-clamp-2">
                                            {{ $site->effective_og_description }}
                                        </p>
                                    </div>

                                    <!-- WhatsApp Card Simulator -->
                                    <div class="bg-white border border-[#E4EEF0] rounded-2xl p-4 space-y-2.5">
                                        <span class="text-xs text-[#51627A] font-bold block">معاينة بطاقة المشاركة على واتساب:</span>
                                        <div class="bg-[#F6F9FF] border border-[#E4EEF0] rounded-xl overflow-hidden">
                                            <div class="bg-[#EFE4FF]/50 aspect-[16/9] w-full overflow-hidden">
                                                <img id="livePreviewImg" src="{{ $site->effective_og_image_url }}" alt="Preview" class="w-full h-full object-cover">
                                            </div>
                                            <div class="p-3 space-y-1 bg-white">
                                                <h4 id="livePreviewTitle" class="text-xs font-bold text-[#01003A] line-clamp-1">
                                                    {{ $site->og_title ?? $site->business_name }}
                                                </h4>
                                                <p id="livePreviewDesc" class="text-xs text-[#51627A] line-clamp-2">
                                                    {{ $site->og_description ?? $site->tagline ?? 'تواصل معنا مباشرة عبر واتساب واستفد من خدماتنا.' }}
                                                </p>
                                                <span class="text-[11px] font-mono text-[#51627A] dir-ltr block pt-1">{{ $site->display_url }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Sitemap, Robots & LLMs.txt -->
                                    <div class="bg-white border border-[#E4EEF0] rounded-2xl p-4 space-y-2 text-xs">
                                        <div class="font-bold text-[#01003A]">ملفات الأرشفة والزحف التلقائية:</div>
                                        @foreach([
                                            ['label' => 'خريطة الموقع Sitemap.xml', 'url' => $site->sitemap_url],
                                            ['label' => 'ملف Robots.txt', 'url' => $site->robots_url],
                                            ['label' => 'ملف الذكاء الاصطناعي llms.txt', 'url' => $site->llms_url],
                                        ] as $crawlFile)
                                            <div class="flex items-center justify-between gap-2 bg-[#F6F9FF] border border-[#E4EEF0] rounded-xl px-3 py-2">
                                                <div class="min-w-0">
                                                    <span class="block text-[10px] font-bold text-[#51627A]">{{ $crawlFile['label'] }}</span>
                                                    <span class="font-mono text-[11px] text-[#01003A] dir-ltr block truncate">{{ $crawlFile['url'] }}</span>
                                                </div>
                                                <div class="flex items-center gap-2 shrink-0">
                                                    <a href="{{ $crawlFile['url'] }}" target="_blank" class="text-[11px] font-bold text-[#39176E] hover:text-[#FD6903]">فتح</a>
                                                    <button type="button" onclick="copyTextValue('{{ $crawlFile['url'] }}', 'تم نسخ الرابط بنجاح')" class="p-1 text-[#51627A] hover:text-[#01003A]" title="نسخ"><i class="fa-regular fa-copy"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
