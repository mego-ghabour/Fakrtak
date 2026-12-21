                    <!-- TAB 8: SETTINGS & PIXELS (الإعدادات والدومين وأكواد التتبع) -->
                    <div id="tab-settings" class="tab-content hidden space-y-6">
                        <!-- Settings Quick Sub-navigation Pills -->
                        <div class="flex flex-wrap items-center gap-1.5 bg-[#f7f9fc] border border-[#e3e9f0] rounded-xl p-2">
                            <button type="button" onclick="filterSettingsSection('all', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#0f2537] text-white transition">عرض الكل</button>
                            <button type="button" onclick="filterSettingsSection('contact', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#4a6070] hover:text-[#0f2537] hover:bg-white transition">بيانات التواصل</button>
                            <button type="button" onclick="filterSettingsSection('social', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#4a6070] hover:text-[#0f2537] hover:bg-white transition">السوشيال ميديا</button>
                            <button type="button" onclick="filterSettingsSection('domains', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#4a6070] hover:text-[#0f2537] hover:bg-white transition">النطاقات والـ DNS</button>
                            <button type="button" onclick="switchTab('seo')" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#39176E] bg-[#EFE4FF]/65 hover:bg-[#EFE4FF] transition">استوديو SEO والواتساب ↗</button>
                            <button type="button" onclick="filterSettingsSection('pixels', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#4a6070] hover:text-[#0f2537] hover:bg-white transition">أكواد البيكسل</button>
                            <button type="button" onclick="filterSettingsSection('announcement', this)" class="settings-pill px-3 py-1.5 rounded-lg text-xs font-semibold text-[#4a6070] hover:text-[#0f2537] hover:bg-white transition">شريط الإعلانات</button>
                        </div>

                        <form data-ajax-save="true" action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <!-- Basic Store Identity -->
                            <div class="settings-section space-y-3" data-settings-group="contact">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">بيانات النشاط والتواصل</h3>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">اسم النشاط التجاري *</label>
                                        <input type="text" name="business_name" value="{{ $site->business_name }}" required class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">الشعار اللفظي (Tagline)</label>
                                        <input type="text" name="tagline" value="{{ $site->tagline }}" placeholder="خبرة تفوق التوقعات" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">رقم الواتساب المباشر للطلبات *</label>
                                        <input type="text" name="whatsapp" value="{{ $site->whatsapp }}" placeholder="+966500000000" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">رقم هاتف الاتصال</label>
                                        <input type="text" name="phone" value="{{ $site->phone }}" placeholder="+966500000000" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">البريد الإلكتروني للنشاط</label>
                                        <input type="email" name="email" value="{{ $site->email }}" placeholder="info@domain.com" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">المدينة / العنوان</label>
                                        <input type="text" name="address" value="{{ $site->address }}" placeholder="الرياض، المملكة العربية السعودية" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">ساعات العمل</label>
                                        <input type="text" name="working_hours" value="{{ $site->working_hours }}" placeholder="يومياً: 9 صباحاً - 11 مساءً" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">خريطة جوجل (رابط التضمين Embed URL أو كود iframe)</label>
                                        <input type="text" name="map_iframe" value="{{ $site->map_iframe }}" placeholder="https://www.google.com/maps/embed?..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                </div>

                                <input type="hidden" name="has_publish_settings" value="1">
                                <div class="pt-2">
                                    <label class="inline-flex items-center gap-2.5 cursor-pointer text-xs font-semibold text-[#0f2537]">
                                        <input type="checkbox" name="is_published" value="1" {{ $site->is_published ? 'checked' : '' }} class="rounded border-[#cfd9e3]">
                                        <span>الموقع منشور ومتاح للزوار (ألغِ التحديد لإيقاف الموقع مؤقتاً للصيانة)</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Social Media Links -->
                            <div class="settings-section border-t border-[#eff3f8] pt-6 space-y-3" data-settings-group="social">
                                <input type="hidden" name="has_social_links" value="1">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">حسابات التواصل الاجتماعي</h3>
                                    <p class="text-xs text-[#4a6070]">تظهر أيقونات حساباتك أسفل صفحات موقعك تلقائياً.</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">Instagram</label>
                                        <input type="url" name="social_instagram" value="{{ $site->social_links['instagram'] ?? '' }}" placeholder="https://instagram.com/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">Snapchat</label>
                                        <input type="url" name="social_snapchat" value="{{ $site->social_links['snapchat'] ?? '' }}" placeholder="https://snapchat.com/add/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">TikTok</label>
                                        <input type="url" name="social_tiktok" value="{{ $site->social_links['tiktok'] ?? '' }}" placeholder="https://tiktok.com/@..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">X (Twitter)</label>
                                        <input type="url" name="social_twitter" value="{{ $site->social_links['twitter'] ?? '' }}" placeholder="https://x.com/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">Facebook</label>
                                        <input type="url" name="social_facebook" value="{{ $site->social_links['facebook'] ?? '' }}" placeholder="https://facebook.com/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">LinkedIn</label>
                                        <input type="url" name="social_linkedin" value="{{ $site->social_links['linkedin'] ?? '' }}" placeholder="https://linkedin.com/company/..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">YouTube</label>
                                        <input type="url" name="social_youtube" value="{{ $site->social_links['youtube'] ?? '' }}" placeholder="https://youtube.com/@..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                </div>
                            </div>

                            <!-- Domains & Custom Domain Setup -->
                            <div class="settings-section border-t border-[#eff3f8] pt-6 space-y-4" data-settings-group="domains">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">النطاقات (Subdomain & Custom Domain)</h3>
                                    <p class="text-xs text-[#4a6070]">اربط دومينك الخاص أو استخدم النطاق الفرعي السريع المتاح مجاناً.</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">النطاق الفرعي المجاني (Subdomain)</label>
                                        <div class="flex items-center gap-1.5 dir-ltr">
                                            <input type="text" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono">
                                            <span class="text-xs text-[#4a6070] font-mono">.{{ config('app.main_domain', 'fakrtak.com') }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">الدومين الخاص (Custom Domain)</label>
                                        <div class="flex items-center gap-2">
                                            <input type="text" id="customDomainInput" name="custom_domain" value="{{ $site->custom_domain }}" placeholder="mycompany.com" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                            <button type="button" id="verifyDomainBtn" onclick="verifyCustomDomain()" class="px-3 py-2 rounded-lg text-xs font-semibold text-[#0f2537] bg-white border border-[#cfd9e3] hover:border-[#1f6fa8] hover:bg-[#f7f9fc] transition whitespace-nowrap shrink-0">
                                                فحص DNS
                                            </button>
                                        </div>
                                        <div id="dnsVerifyResult" class="hidden mt-2 text-xs px-3 py-2 rounded-lg border"></div>
                                    </div>
                                </div>

                                <!-- DNS Setup Helper Card -->
                                <div class="p-4 rounded-xl bg-[#f7f9fc] border border-[#e3e9f0] text-xs space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2 font-bold text-[#0f2537]">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-network-wired text-[#1f6fa8]"></i>
                                            <span>إرشادات ربط الدومين الخاص عبر مزود النطاق:</span>
                                        </span>
                                        <span class="text-xs px-2.5 py-0.5 rounded bg-[#dcfae5] text-[#04250e]">SSL تلقائي مجاني</span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 font-mono text-xs dir-ltr text-left">
                                        <div class="bg-white p-3 rounded-lg border border-[#e3e9f0] flex items-center justify-between gap-2">
                                            <div>
                                                <span class="text-[#4a6070] block text-[11px] font-sans">Type / Host:</span>
                                                <strong class="text-[#0f2537]">CNAME &bull; www</strong>
                                                <span class="text-[#4a6070] block text-[11px] font-sans mt-1">Points to:</span>
                                                <span class="text-[#047857] font-bold">{{ $site->subdomain ?? $site->slug }}.{{ config('app.main_domain', 'fakrtak.com') }}</span>
                                            </div>
                                            <button type="button" onclick="copyTextValue('{{ $site->subdomain ?? $site->slug }}.{{ config('app.main_domain', 'fakrtak.com') }}', 'تم نسخ قيمة CNAME')" class="p-2 rounded-lg border border-[#e3e9f0] text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc]" title="نسخ القيمة"><i class="fa-regular fa-copy"></i></button>
                                        </div>
                                        @php $serverIp = config('app.server_ip'); @endphp
                                        <div class="bg-white p-3 rounded-lg border border-[#e3e9f0] flex items-center justify-between gap-2">
                                            <div>
                                                <span class="text-[#4a6070] block text-[11px] font-sans">Type / Host:</span>
                                                <strong class="text-[#0f2537]">A Record &bull; @</strong>
                                                <span class="text-[#4a6070] block text-[11px] font-sans mt-1">Points to:</span>
                                                @if(!empty($serverIp))
                                                    <span class="text-[#047857] font-bold">{{ $serverIp }}</span>
                                                @else
                                                    <span class="text-[#4a6070] font-sans">يُفضّل استخدام CNAME أعلاه أو مراجعة الدعم لطلب الـ IP</span>
                                                @endif
                                            </div>
                                            @if(!empty($serverIp))
                                                <button type="button" onclick="copyTextValue('{{ $serverIp }}', 'تم نسخ عنوان الـ IP')" class="p-2 rounded-lg border border-[#e3e9f0] text-[#4a6070] hover:text-[#0f2537] hover:bg-[#f7f9fc]" title="نسخ الـ IP"><i class="fa-regular fa-copy"></i></button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shortcut Card to Dedicated SEO Studio Tab -->
                            <div class="settings-section border-t border-[#eff3f8] pt-6" data-settings-group="domains">
                                <div class="rounded-2xl border border-[#EFE4FF] bg-[#F6F9FF] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-0.5">
                                        <h3 class="text-xs font-bold text-[#39176E]">إعدادات السيو (SEO) ومعاينة Google وواتساب أصبحت في قسم مستقل</h3>
                                        <p class="text-[11px] text-[#51627A]">أدر العناوين الوصفية، الكلمات المفتاحية، Google Search Console، وخرائط الموقع من استوديو السيو مباشرة.</p>
                                    </div>
                                    <button type="button" onclick="switchTab('seo')" class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#39176E] hover:bg-[#01003A] text-white text-xs font-bold transition">
                                        <span>فتح استوديو SEO</span>
                                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Tracking Pixels -->
                            <div class="settings-section border-t border-[#eff3f8] pt-6 space-y-3" data-settings-group="pixels">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">أكواد التتبع وبيكسل الإعلانات (Pixels)</h3>
                                    <p class="text-xs text-[#4a6070]">أدخل معرّف البيكسل (ID) فقط، وسيقوم النظام بتضمين كود التتبع تلقائياً في صفحات موقعك.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">
                                            <i class="fa-brands fa-snapchat text-[#92400e]"></i> Snapchat Pixel ID
                                        </label>
                                        <input type="text" name="snapchat_pixel_id" value="{{ $site->snapchat_pixel_id }}" placeholder="XXXXXXXX-XXXX-..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">
                                            <i class="fa-brands fa-tiktok text-[#0f2537]"></i> TikTok Pixel ID
                                        </label>
                                        <input type="text" name="tiktok_pixel_id" value="{{ $site->tiktok_pixel_id }}" placeholder="CXXXXXXXXXXXXXXX" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">
                                            <i class="fa-brands fa-facebook text-[#1f6fa8]"></i> Meta (Facebook) Pixel ID
                                        </label>
                                        <input type="text" name="meta_pixel_id" value="{{ $site->meta_pixel_id }}" placeholder="123456789012345" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">
                                            <i class="fa-brands fa-google text-[#b91c1c]"></i> Google Analytics 4 (GA4)
                                        </label>
                                        <input type="text" name="google_analytics_id" value="{{ $site->google_analytics_id }}" placeholder="G-XXXXXXXXXX" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                </div>
                            </div>

                            <!-- Announcement / Promo Bar -->
                            <div class="settings-section border-t border-[#eff3f8] pt-6 space-y-3" data-settings-group="announcement">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">شريط العروض الترويجية والإعلانات (Announcement Bar)</h3>
                                    <p class="text-xs text-[#4a6070]">شريط إعلاني رفيع يظهر في أعلى كافة صفحات موقعك لإبراز الخصومات، التنبيهات، أو العروض الخاصة.</p>
                                </div>

                                <input type="hidden" name="has_announcement_settings" value="1">
                                <div class="border border-[#e3e9f0] rounded-xl p-4 bg-white space-y-4">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" name="announcement_enabled" value="1" {{ $site->hasAnnouncement() ? 'checked' : '' }} class="rounded border-[#cfd9e3]">
                                        <span class="text-xs font-semibold text-[#0f2537]">تفعيل ظهور الشريط الإعلاني في أعلى صفحات المتجر</span>
                                    </label>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-[#eff3f8]">
                                        <div>
                                            <label class="block text-xs font-semibold text-[#0f2537] mb-1">نص العرض أو الإعلان</label>
                                            <input type="text" name="announcement_text" value="{{ $site->getAnnouncementText() }}" placeholder="مثال: خصم 20% لفترة محدودة، اطلب الآن عبر واتساب مباشرة!" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-[#0f2537] mb-1">رابط التوجيه (اختياري)</label>
                                            <input type="url" name="announcement_link" value="{{ $site->getAnnouncementLink() }}" placeholder="https://wa.me/... أو رابط صفحة أخرى" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sticky bottom-3 z-20 bg-white border border-[#e3e9f0] rounded-xl px-4 py-3 flex items-center justify-between gap-3">
                                <span class="text-xs text-[#4a6070] hidden sm:inline">احفظ تعديلات الإعدادات والبيكسل والنطاقات لتطبيقها فوراً.</span>
                                <button type="submit" class="px-5 h-9 bg-[#0f2537] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition mr-auto">
                                    حفظ كافة الإعدادات
                                </button>
                            </div>
                        </form>
                    </div>

