                    <!-- TAB 9: SERVICES, TESTIMONIALS & EXTRA SECTIONS CONTENT -->
                    <div id="tab-content" class="tab-content hidden space-y-6">
                        <form data-ajax-save="true" action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <input type="hidden" name="has_services_settings" value="1">
                            <input type="hidden" name="has_testimonials_settings" value="1">
                            <input type="hidden" name="has_extra_sections_content" value="1">
                            <input type="hidden" name="has_partners_settings" value="1">
                            <input type="hidden" name="has_countdown_settings" value="1">

                            <!-- Services List -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#0f2537]">قائمة الخدمات والباقات</h3>
                                        <p class="text-xs text-[#4a6070]">تظهر في قسم «الخدمات / الأسعار» على موقعك.</p>
                                    </div>
                                    <button type="button" onclick="addServiceRow()" class="px-3 py-1.5 rounded-lg bg-[#0f2537] text-white text-xs font-semibold hover:bg-[#1f6fa8] transition">
                                        + إضافة خدمة
                                    </button>
                                </div>

                                <div id="servicesRowsContainer" class="space-y-3">
                                    @php $siteServices = is_array($site->services) ? $site->services : []; @endphp
                                    @forelse($siteServices as $srv)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-4">
                                                <input type="text" name="services_titles[]" value="{{ $srv['title'] ?? '' }}" placeholder="اسم الخدمة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]">
                                            </div>
                                            <div class="sm:col-span-5">
                                                <input type="text" name="services_descs[]" value="{{ $srv['description'] ?? '' }}" placeholder="وصف مختصر للخدمة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <input type="text" name="services_prices[]" value="{{ $srv['price'] ?? '' }}" placeholder="السعر (اختياري)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]">
                                            </div>
                                            <div class="sm:col-span-1 flex justify-end">
                                                <button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="services_titles[]" placeholder="اسم الخدمة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-5"><input type="text" name="services_descs[]" placeholder="وصف مختصر للخدمة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-2"><input type="text" name="services_prices[]" placeholder="السعر" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Testimonials List -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#0f2537]">آراء وتجارب العملاء</h3>
                                        <p class="text-xs text-[#4a6070]">تزيد من ثقة الزوار عند استعراض موقعك.</p>
                                    </div>
                                    <button type="button" onclick="addTestimonialRow()" class="px-3 py-1.5 rounded-lg bg-[#0f2537] text-white text-xs font-semibold hover:bg-[#1f6fa8] transition">
                                        + إضافة رأي عميل
                                    </button>
                                </div>

                                <div id="testimonialsRowsContainer" class="space-y-3">
                                    @php $siteTestimonials = is_array($site->testimonials) ? $site->testimonials : []; @endphp
                                    @forelse($siteTestimonials as $tst)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-3">
                                                <input type="text" name="testimonials_names[]" value="{{ $tst['name'] ?? '' }}" placeholder="اسم العميل" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]">
                                            </div>
                                            <div class="sm:col-span-3">
                                                <input type="text" name="testimonials_roles[]" value="{{ $tst['role'] ?? '' }}" placeholder="الصفة / المدينة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]">
                                            </div>
                                            <div class="sm:col-span-5">
                                                <input type="text" name="testimonials_quotes[]" value="{{ $tst['quote'] ?? $tst['text'] ?? '' }}" placeholder="نص التقييم أو الشهادة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]">
                                            </div>
                                            <div class="sm:col-span-1 flex justify-end">
                                                <button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-3"><input type="text" name="testimonials_names[]" placeholder="اسم العميل" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-3"><input type="text" name="testimonials_roles[]" placeholder="الصفة / المدينة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-5"><input type="text" name="testimonials_quotes[]" placeholder="نص التقييم" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Stats & Milestones -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#0f2537]">الأرقام والإنجازات القياسية</h3>
                                        <p class="text-xs text-[#4a6070]">تظهر في شريط الإحصائيات (اتركها فارغة لاستخدام القيم الافتراضية المناسبة لنشاطك).</p>
                                    </div>
                                    <button type="button" onclick="addStatRow()" class="px-3 py-1.5 rounded-lg bg-[#0f2537] text-white text-xs font-semibold hover:bg-[#1f6fa8] transition">
                                        + إضافة رقم
                                    </button>
                                </div>
                                <div id="statsRowsContainer" class="space-y-3">
                                    @php $customStats = $site->custom_fields['stats'] ?? []; @endphp
                                    @forelse($customStats as $st)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="stats_values[]" value="{{ $st['value'] ?? '' }}" placeholder="الرقم (مثال: +150)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-7"><input type="text" name="stats_labels[]" value="{{ $st['label'] ?? '' }}" placeholder="الوصف (مثال: مشروع منجز بنجاح)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="stats_values[]" placeholder="الرقم (مثال: +150)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-7"><input type="text" name="stats_labels[]" placeholder="الوصف (مثال: مشروع منجز)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Process Steps -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#0f2537]">آلية العمل وخطوات الطلب</h3>
                                        <p class="text-xs text-[#4a6070]">خطوات واضحة تشرح للعميل كيف يبدأ معك (اتركها فارغة للافتراضي).</p>
                                    </div>
                                    <button type="button" onclick="addProcessRow()" class="px-3 py-1.5 rounded-lg bg-[#0f2537] text-white text-xs font-semibold hover:bg-[#1f6fa8] transition">
                                        + إضافة خطوة
                                    </button>
                                </div>
                                <div id="processRowsContainer" class="space-y-3">
                                    @php $customProcess = $site->custom_fields['process'] ?? []; @endphp
                                    @forelse($customProcess as $pr)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="process_titles[]" value="{{ $pr['title'] ?? '' }}" placeholder="عنوان الخطوة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-7"><input type="text" name="process_descs[]" value="{{ $pr['description'] ?? '' }}" placeholder="شرح مختصر للخطوة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-4"><input type="text" name="process_titles[]" placeholder="عنوان الخطوة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-7"><input type="text" name="process_descs[]" placeholder="شرح مختصر للخطوة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- FAQ Items -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#0f2537]">الأسئلة الشائعة (FAQ)</h3>
                                        <p class="text-xs text-[#4a6070]">أجب عن أسئلة عملائك المتكررة قبل تواصلهم (اتركها فارغة للافتراضي).</p>
                                    </div>
                                    <button type="button" onclick="addFaqRow()" class="px-3 py-1.5 rounded-lg bg-[#0f2537] text-white text-xs font-semibold hover:bg-[#1f6fa8] transition">
                                        + إضافة سؤال
                                    </button>
                                </div>
                                <div id="faqRowsContainer" class="space-y-3">
                                    @php $customFaqs = $site->custom_fields['faqs'] ?? []; @endphp
                                    @forelse($customFaqs as $fq)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-5"><input type="text" name="faq_questions[]" value="{{ $fq['question'] ?? '' }}" placeholder="السؤال" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-6"><input type="text" name="faq_answers[]" value="{{ $fq['answer'] ?? '' }}" placeholder="الإجابة الواضحة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-start">
                                            <div class="sm:col-span-5"><input type="text" name="faq_questions[]" placeholder="السؤال" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-6"><input type="text" name="faq_answers[]" placeholder="الإجابة الواضحة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Promotional CTA Banner -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">بانر العرض الخاص والدعوة للطلب (CTA)</h3>
                                    <p class="text-xs text-[#4a6070]">يظهر في قسم الدعوة لاتخاذ إجراء (اترك الحقول فارغة للافتراضي).</p>
                                </div>
                                @php $customCta = $site->custom_fields['cta'] ?? []; @endphp
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">العنوان المصغر</label>
                                        <input type="text" name="cta_banner_badge" value="{{ $customCta['badge'] ?? '' }}" placeholder="مثال: عرض خاص لفترة محدودة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">نص الزر</label>
                                        <input type="text" name="cta_banner_button" value="{{ $customCta['button_text'] ?? '' }}" placeholder="مثال: احصل على العرض عبر واتساب" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">العنوان الرئيسي للبانر</label>
                                        <input type="text" name="cta_banner_title" value="{{ $customCta['title'] ?? '' }}" placeholder="مثال: جاهز للبدء معنا اليوم؟" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">الوصف المختصر</label>
                                        <input type="text" name="cta_banner_subtitle" value="{{ $customCta['subtitle'] ?? '' }}" placeholder="تفاصيل مشجعة تدعو العميل للتواصل..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                </div>
                            </div>

                            <!-- Partners & Clients Slider -->
                            @php
                                $customPartners = is_array($site->custom_fields['partners'] ?? null) ? $site->custom_fields['partners'] : [];
                                $partnerRows = is_array($customPartners['items'] ?? null) ? $customPartners['items'] : [];
                            @endphp
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#0f2537]">شركاء النجاح وشعارات العملاء (Partners)</h3>
                                        <p class="text-xs text-[#4a6070]">يظهر كسلايدر متجاوب في موقعك (اترك القائمة فارغة لاستخدام القيم الافتراضية).</p>
                                    </div>
                                    <button type="button" onclick="addPartnerRow()" class="px-3 py-1.5 rounded-lg bg-[#0f2537] text-white text-xs font-semibold hover:bg-[#1f6fa8] transition shrink-0">
                                        + إضافة شريك
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">عنوان القسم</label>
                                        <input type="text" name="partners_title" value="{{ $customPartners['title'] ?? '' }}" placeholder="شركاء النجاح والعملاء" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">الوصف المختصر</label>
                                        <input type="text" name="partners_subtitle" value="{{ $customPartners['subtitle'] ?? '' }}" placeholder="نفخر بثقة نخبة من المؤسسات والعلامات التجارية..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                </div>

                                <div id="partnersRowsContainer" class="space-y-3">
                                    @forelse($partnerRows as $pt)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-center">
                                            <div class="sm:col-span-3">
                                                <input type="text" name="partners_names[]" value="{{ $pt['name'] ?? '' }}" placeholder="اسم الشريك أو العميل" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]">
                                            </div>
                                            <div class="sm:col-span-3">
                                                <input type="text" name="partners_logos[]" value="{{ $pt['logo'] ?? '' }}" placeholder="رابط الشعار (أو ارفع ملفاً)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] dir-ltr text-left">
                                            </div>
                                            <div class="sm:col-span-3">
                                                <input type="file" name="partners_logo_files[]" accept="image/*" class="w-full text-[11px] text-[#4a6070]">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <input type="text" name="partners_urls[]" value="{{ $pt['url'] ?? '' }}" placeholder="رابط الموقع (اختياري)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] dir-ltr text-left">
                                            </div>
                                            <div class="sm:col-span-1 flex justify-end">
                                                <button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 bg-white border border-[#e3e9f0] rounded-xl items-center">
                                            <div class="sm:col-span-3"><input type="text" name="partners_names[]" placeholder="اسم الشريك أو العميل" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                            <div class="sm:col-span-3"><input type="text" name="partners_logos[]" placeholder="رابط الشعار (أو ارفع ملفاً)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] dir-ltr text-left"></div>
                                            <div class="sm:col-span-3"><input type="file" name="partners_logo_files[]" accept="image/*" class="w-full text-[11px] text-[#4a6070]"></div>
                                            <div class="sm:col-span-2"><input type="text" name="partners_urls[]" placeholder="رابط الموقع (اختياري)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] dir-ltr text-left"></div>
                                            <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Countdown Flash Offer Banner -->
                            @php $customCountdown = is_array($site->custom_fields['countdown'] ?? null) ? $site->custom_fields['countdown'] : []; @endphp
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">العرض المؤقت والعدّاد التنازلي (Countdown Offer)</h3>
                                    <p class="text-xs text-[#4a6070]">بانر عدّاد تنازلي حي مع كود خصم قابل للنسخ (اترك الحقول فارغة لاستخدام القيم الافتراضية).</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">شارة العرض</label>
                                        <input type="text" name="countdown_badge" value="{{ $customCountdown['badge'] ?? '' }}" placeholder="مثال: عرض موسمي لفترة محدودة" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">كود الخصم</label>
                                        <input type="text" name="countdown_discount_code" value="{{ $customCountdown['discount_code'] ?? '' }}" placeholder="مثال: SAVE25" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">موعد انتهاء العدّاد</label>
                                        <input type="datetime-local" name="countdown_end_at" value="{{ $customCountdown['end_at'] ?? '' }}" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr text-left">
                                    </div>
                                    <div class="sm:col-span-2 lg:col-span-3">
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">عنوان العرض الرئيسي</label>
                                        <input type="text" name="countdown_title" value="{{ $customCountdown['title'] ?? '' }}" placeholder="مثال: احصل على خصم 25% عند الطلب قبل انتهاء العدّاد" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div class="sm:col-span-2 lg:col-span-3">
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">وصف العرض</label>
                                        <input type="text" name="countdown_subtitle" value="{{ $customCountdown['subtitle'] ?? '' }}" placeholder="تفاصيل إضافية عن العرض..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">نص زر العرض</label>
                                        <input type="text" name="countdown_button_text" value="{{ $customCountdown['button_text'] ?? '' }}" placeholder="مثال: اغتنم العرض الآن" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div class="sm:col-span-1 lg:col-span-2">
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">رابط الزر (اختياري)</label>
                                        <input type="text" name="countdown_button_url" value="{{ $customCountdown['button_url'] ?? '' }}" placeholder="#contact أو https://wa.me/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                </div>
                            </div>

                            <div class="sticky bottom-3 z-20 bg-white border border-[#e3e9f0] rounded-xl px-4 py-3 flex items-center justify-between gap-3">
                                <span class="text-xs text-[#4a6070] hidden sm:inline">تُطبق تحديثات الخدمات والتقييمات والأسئلة الشائعة مباشرة على موقعك.</span>
                                <button type="submit" class="px-5 h-9 bg-[#0f2537] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition mr-auto">
                                    حفظ كافة المحتويات والأقسام
                                </button>
                            </div>
                        </form>
                    </div>

