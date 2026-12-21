                    <!-- TAB: HEADER, FOOTER, LINKS & SOCIAL SETTINGS -->
                    @php
                        $dashHeader = $site->effective_header;
                        $dashFooter = $site->effective_footer;
                    @endphp
                    <div id="tab-header-footer" class="tab-content hidden space-y-6">
                        <div class="bg-[#f7f9fc] border border-[#e3e9f0] rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <span class="text-[#4a6070]">يمكنك معاينة تغييرات الهيدر والفوتر بشكل فوري داخل المحرر المرئي.</span>
                            <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 font-bold text-[#1f6fa8] hover:text-[#0f2537] shrink-0">
                                <span>فتح المحرر المرئي</span>
                                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            </a>
                        </div>
                        <form data-ajax-save="true" action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <input type="hidden" name="has_header_settings" value="1">
                            <input type="hidden" name="has_footer_settings" value="1">
                            <input type="hidden" name="has_social_links" value="1">

                            <!-- Header Settings Card -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">إعدادات الهيدر والقائمة العلوية</h3>
                                    <p class="text-xs text-[#4a6070]">تحكم في شكل الهيدر، حجم الشعار، زر الإجراء، وروابط القائمة العلوية.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">نمط الهيدر</label>
                                        <select name="header_style" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                            <option value="light" {{ $dashHeader['style'] === 'light' ? 'selected' : '' }}>فاتح احترافي (Light)</option>
                                            <option value="dark" {{ $dashHeader['style'] === 'dark' ? 'selected' : '' }}>داكن فاخر (Dark)</option>
                                            <option value="accent" {{ $dashHeader['style'] === 'accent' ? 'selected' : '' }}>بلون الهوية (Accent)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">حجم الشعار</label>
                                        <select name="header_logo_size" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                            <option value="sm" {{ $dashHeader['logo_size'] === 'sm' ? 'selected' : '' }}>صغير</option>
                                            <option value="md" {{ $dashHeader['logo_size'] === 'md' ? 'selected' : '' }}>متوسط</option>
                                            <option value="lg" {{ $dashHeader['logo_size'] === 'lg' ? 'selected' : '' }}>كبير</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">نص زر الهيدر</label>
                                        <input type="text" name="header_cta_text" value="{{ $site->custom_fields['header']['cta_text'] ?? '' }}" placeholder="تواصل معنا" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">رابط زر الهيدر</label>
                                        <input type="text" name="header_cta_url" value="{{ $site->custom_fields['header']['cta_url'] ?? '' }}" placeholder="#contact أو https://..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-xs pt-2">
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_sticky" value="1" {{ $dashHeader['sticky'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>تثبيت الهيدر</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_top_bar" value="1" {{ $dashHeader['show_top_bar'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>الشريط العلوي</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_social" value="1" {{ $dashHeader['show_social'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>سوشيال الشريط</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_logo" value="1" {{ $dashHeader['show_logo'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>إظهار الشعار</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_brand_name" value="1" {{ $dashHeader['show_brand_name'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>اسم النشاط</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_tagline" value="1" {{ $dashHeader['show_tagline'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>الوصف المختصر</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_phone" value="1" {{ $dashHeader['show_phone'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>رقم الهاتف</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_cta" value="1" {{ $dashHeader['show_cta'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>زر الإجراء</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_section_links" value="1" {{ $dashHeader['show_section_links'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>روابط الأقسام</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="header_show_pages" value="1" {{ $dashHeader['show_pages'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>الصفحات التعريفية</span></label>
                                </div>

                                <div class="pt-3 border-t border-[#e3e9f0] space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-[#0f2537]">روابط الهيدر المخصصة</span>
                                        <button type="button" onclick="addDashLinkRow('dashHeaderLinks', 'header_link_labels[]', 'header_link_urls[]')" class="text-xs font-bold text-[#0f2537] bg-white border border-[#cfd9e3] px-3 py-1 rounded-lg hover:bg-slate-50">
                                            + إضافة رابط
                                        </button>
                                    </div>
                                    <div id="dashHeaderLinks" class="space-y-2">
                                        @foreach($dashHeader['links'] as $hl)
                                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                                <div class="sm:col-span-5"><input type="text" name="header_link_labels[]" value="{{ $hl['label'] }}" placeholder="اسم الرابط" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white"></div>
                                                <div class="sm:col-span-6"><input type="text" name="header_link_urls[]" value="{{ $hl['url'] }}" placeholder="#about أو https://..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left"></div>
                                                <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Settings & Links Card -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-4">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">إعدادات الفوتر، الشعار، واللينكات المخصصة</h3>
                                    <p class="text-xs text-[#4a6070]">تخصيص شامل لتصميم الفوتر، شعار الفوتر، أعمدة اللينكات، وبانر الدعوة.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">نمط الفوتر</label>
                                        <select name="footer_style" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                            <option value="dark" {{ $dashFooter['style'] === 'dark' ? 'selected' : '' }}>داكن تنفيذي (Dark)</option>
                                            <option value="light" {{ $dashFooter['style'] === 'light' ? 'selected' : '' }}>فاتح أنيق (Light)</option>
                                            <option value="brand" {{ $dashFooter['style'] === 'brand' ? 'selected' : '' }}>بلون الهوية الثانوي</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">حجم الشعار بالفوتر</label>
                                        <select name="footer_logo_size" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                            <option value="sm" {{ $dashFooter['logo_size'] === 'sm' ? 'selected' : '' }}>صغير</option>
                                            <option value="md" {{ $dashFooter['logo_size'] === 'md' ? 'selected' : '' }}>متوسط</option>
                                            <option value="lg" {{ $dashFooter['logo_size'] === 'lg' ? 'selected' : '' }}>كبير</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">نص حقوق الملكية</label>
                                        <input type="text" name="footer_copyright" value="{{ $site->custom_fields['footer']['copyright_text'] ?? '' }}" placeholder="جميع الحقوق محفوظة © {{ date('Y') }}" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="border border-[#e3e9f0] rounded-xl p-3 bg-white space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-semibold text-[#0f2537]">شعار خاص بالفوتر (اختياري)</span>
                                            @if(!empty($dashFooter['logo']))
                                                <label class="inline-flex items-center gap-1 text-[11px] text-[#c4242a] font-semibold cursor-pointer">
                                                    <input type="checkbox" name="remove_footer_logo" value="1" class="rounded border-[#cfd9e3]">
                                                    <span>إزالة</span>
                                                </label>
                                            @endif
                                        </div>
                                        <input type="text" name="footer_logo" value="{{ $dashFooter['logo'] }}" placeholder="رابط الشعار (أو يترك فارغاً لاستخدام الشعار الرئيسي)" class="w-full text-[13px] px-3 py-1.5 rounded-xl border border-[#D4DFEC] dir-ltr text-left">
                                        <div class="refak-dropzone border-2 border-dashed border-[#CBD5E1] hover:border-[#39176E] rounded-xl bg-[#FAFBFD] px-3 py-2 cursor-pointer transition flex items-center gap-2.5"
                                             data-dropzone-target="footerLogoFileInput"
                                             data-preview-img="footerLogoPreviewImg"
                                             data-meta-label="footerLogoFileMeta">
                                            <input type="file" id="footerLogoFileInput" name="footer_logo_file" accept="image/*" class="sr-only">
                                            <div class="w-9 h-9 rounded-lg bg-white border border-[#E4EEF0] flex items-center justify-center overflow-hidden shrink-0">
                                                <img id="footerLogoPreviewImg" src="{{ !empty($dashFooter['logo_url']) ? $dashFooter['logo_url'] : '' }}" alt="Footer Logo" class="{{ !empty($dashFooter['logo_url']) ? '' : 'hidden' }} max-h-full max-w-full object-contain">
                                                <i id="footerLogoPreviewImgFallback" class="{{ !empty($dashFooter['logo_url']) ? 'hidden' : '' }} fa-solid fa-cloud-arrow-up text-xs text-[#39176E]"></i>
                                            </div>
                                            <div class="min-w-0 flex-1 text-right">
                                                <span class="text-xs font-bold text-[#01003A] block">رفع شعار الفوتر أو سحبه هنا</span>
                                                <span id="footerLogoFileMeta" class="text-[11px] text-[#51627A] block truncate">PNG شفاف أو SVG</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">نبذة الفوتر التعريفية</label>
                                        <textarea name="footer_description" rows="3" placeholder="نبذة تعريفية تظهر تحت الشعار في الفوتر..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">{{ $site->custom_fields['footer']['description'] ?? '' }}</textarea>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs pt-1">
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_logo" value="1" {{ $dashFooter['show_logo'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>إظهار الشعار</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_social" value="1" {{ $dashFooter['show_social'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>أيقونات السوشيال</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_contact" value="1" {{ $dashFooter['show_contact'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>بيانات التواصل</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_pages" value="1" {{ $dashFooter['show_pages'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>الصفحات التعريفية</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_cta_strip" value="1" {{ $dashFooter['show_cta_strip'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>بانر دعوة الفوتر</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_newsletter" value="1" {{ $dashFooter['show_newsletter'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>نموذج تواصل سريع</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_payment_badges" value="1" {{ $dashFooter['show_payment_badges'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>شارات الدفع والثقة</span></label>
                                    <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" name="footer_show_back_to_top" value="1" {{ $dashFooter['show_back_to_top'] ? 'checked' : '' }} class="rounded border-[#cfd9e3]"><span>زر العودة للأعلى</span></label>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-3 border-t border-[#e3e9f0]">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#0f2537] mb-1">عنوان بانر الفوتر</label>
                                        <input type="text" name="footer_cta_title" value="{{ $site->custom_fields['footer']['cta_title'] ?? '' }}" placeholder="هل تبحث عن شريك موثوق؟" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#0f2537] mb-1">وصف بانر الفوتر</label>
                                        <input type="text" name="footer_cta_subtitle" value="{{ $site->custom_fields['footer']['cta_subtitle'] ?? '' }}" placeholder="تواصل معنا اليوم..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#0f2537] mb-1">نص زر بانر الفوتر</label>
                                        <input type="text" name="footer_cta_button_text" value="{{ $site->custom_fields['footer']['cta_button_text'] ?? '' }}" placeholder="تواصل عبر واتساب" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-[#0f2537] mb-1">عنوان التواصل السريع بالفوتر</label>
                                        <input type="text" name="footer_newsletter_title" value="{{ $site->custom_fields['footer']['newsletter_title'] ?? '' }}" placeholder="اشترك للحصول على أحدث العروض" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                </div>

                                <!-- Footer Link Columns -->
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-3 border-t border-[#e3e9f0]">
                                    <div class="bg-white border border-[#e3e9f0] rounded-xl p-4 space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <input type="text" name="footer_col1_title" value="{{ $site->custom_fields['footer']['col1_title'] ?? 'روابط سريعة' }}" placeholder="عنوان العمود الأول" class="text-xs font-bold px-3 py-1.5 rounded-lg border border-[#cfd9e3]">
                                            <button type="button" onclick="addDashLinkRow('dashFooterCol1', 'footer_col1_labels[]', 'footer_col1_urls[]')" class="text-xs font-bold text-[#0f2537] bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg shrink-0">+ إضافة لينك</button>
                                        </div>
                                        <div id="dashFooterCol1" class="space-y-2">
                                            @foreach($dashFooter['col1_links'] as $fl1)
                                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                                    <div class="sm:col-span-5"><input type="text" name="footer_col1_labels[]" value="{{ $fl1['label'] }}" placeholder="اسم الرابط" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                                    <div class="sm:col-span-6"><input type="text" name="footer_col1_urls[]" value="{{ $fl1['url'] }}" placeholder="#about أو https://..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] dir-ltr text-left"></div>
                                                    <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="bg-white border border-[#e3e9f0] rounded-xl p-4 space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <input type="text" name="footer_col2_title" value="{{ $site->custom_fields['footer']['col2_title'] ?? 'معلومات وروابط' }}" placeholder="عنوان العمود الثاني" class="text-xs font-bold px-3 py-1.5 rounded-lg border border-[#cfd9e3]">
                                            <button type="button" onclick="addDashLinkRow('dashFooterCol2', 'footer_col2_labels[]', 'footer_col2_urls[]')" class="text-xs font-bold text-[#0f2537] bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg shrink-0">+ إضافة لينك</button>
                                        </div>
                                        <div id="dashFooterCol2" class="space-y-2">
                                            @foreach($dashFooter['col2_links'] as $fl2)
                                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                                    <div class="sm:col-span-5"><input type="text" name="footer_col2_labels[]" value="{{ $fl2['label'] }}" placeholder="اسم الرابط" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3]"></div>
                                                    <div class="sm:col-span-6"><input type="text" name="footer_col2_urls[]" value="{{ $fl2['url'] }}" placeholder="#faq أو https://..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] dir-ltr text-left"></div>
                                                    <div class="sm:col-span-1 flex justify-end"><button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#526575] hover:text-[#c4242a]"><i class="fa-regular fa-trash-can text-xs"></i></button></div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Social Media Quick Access -->
                            <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#ffffff] space-y-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">حسابات التواصل الاجتماعي</h3>
                                    <p class="text-xs text-[#4a6070]">تظهر في الفوتر والشريط العلوي للهيدر تلقائياً.</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">Instagram</label>
                                        <input type="text" name="social_instagram" value="{{ $site->social_links['instagram'] ?? '' }}" placeholder="https://instagram.com/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">X (Twitter)</label>
                                        <input type="text" name="social_twitter" value="{{ $site->social_links['twitter'] ?? '' }}" placeholder="https://x.com/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">Snapchat</label>
                                        <input type="text" name="social_snapchat" value="{{ $site->social_links['snapchat'] ?? '' }}" placeholder="https://snapchat.com/add/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">TikTok</label>
                                        <input type="text" name="social_tiktok" value="{{ $site->social_links['tiktok'] ?? '' }}" placeholder="https://tiktok.com/@..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">Facebook</label>
                                        <input type="text" name="social_facebook" value="{{ $site->social_links['facebook'] ?? '' }}" placeholder="https://facebook.com/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">LinkedIn</label>
                                        <input type="text" name="social_linkedin" value="{{ $site->social_links['linkedin'] ?? '' }}" placeholder="https://linkedin.com/company/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">YouTube</label>
                                        <input type="text" name="social_youtube" value="{{ $site->social_links['youtube'] ?? '' }}" placeholder="https://youtube.com/@..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white dir-ltr text-left">
                                    </div>
                                </div>
                            </div>

                            <div class="sticky bottom-3 z-20 bg-white border border-[#e3e9f0] rounded-xl px-4 py-3 flex items-center justify-between gap-3">
                                <span class="text-xs text-[#4a6070] hidden sm:inline">احفظ تغييرات الهيدر والفوتر وروابط التواصل الاجتماعي.</span>
                                <button type="submit" class="px-5 py-2.5 bg-[#0f2537] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition mr-auto">
                                    حفظ إعدادات الهيدر والفوتر والروابط
                                </button>
                            </div>
                        </form>
                    </div>

