                    <!-- TAB 4: SECTIONS (ترتيب الأقسام) -->
                    <div id="tab-sections" class="tab-content hidden space-y-6">
                        <div class="bg-[#f7f9fc] border border-[#e3e9f0] rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <span class="text-[#4a6070]">يمكنك أيضاً ترتيب الأقسام ومعاينة النتيجة حياً داخل المحرر المرئي.</span>
                            <a href="{{ route('tenant.editor') }}" class="inline-flex items-center gap-1.5 font-bold text-[#1f6fa8] hover:text-[#0f2537] shrink-0">
                                <span>معاينة وتعديل في المحرر</span>
                                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            </a>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-[#0f2537]">محرك ترتيب وإظهار أقسام الموقع</h3>
                                <p class="text-xs text-[#4a6070]">تحكم بالترتيب التنازلي لظهور الأقسام في الصفحة الرئيسية، وقم بإخفاء أي قسم غير مرغوب فيه.</p>
                            </div>
                            <button type="button" onclick="resetDefaultSectionOrder()" class="text-xs font-semibold text-[#1f6fa8] hover:text-[#0f2537] self-start sm:self-auto">
                                إعادة الترتيب الافتراضي
                            </button>
                        </div>

                        <form data-ajax-save="true" action="{{ route('tenant.site.update') }}" method="POST">
                            @csrf
                            <input type="hidden" name="has_section_toggles" value="1">
                            <input type="hidden" name="business_name" value="{{ $site->business_name }}">
                            <input type="hidden" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}">
                            <input type="hidden" name="theme" value="{{ $site->theme }}">
                            <div id="sectionOrderList" class="space-y-2">
                                @php
                                    $allSections = $site->sectionDefinitions();
                                    $currentOrder = $site->effective_section_order;
                                @endphp

                                @foreach($currentOrder as $index => $secKey)
                                    @php
                                        $secInfo = $allSections[$secKey] ?? [
                                            'name' => $secKey,
                                            'en_name' => '',
                                            'icon' => 'fa-square'
                                        ];
                                        $toggleField = match($secKey) {
                                            'partners' => 'toggle_partners',
                                            'about' => 'toggle_about',
                                            'stats' => 'toggle_stats',
                                            'features' => 'toggle_features',
                                            'countdown' => 'toggle_countdown',
                                            'services' => 'toggle_services',
                                            'process' => 'toggle_process',
                                            'gallery' => 'toggle_gallery',
                                            'testimonials' => 'toggle_testimonials',
                                            'faq' => 'toggle_faq',
                                            'cta' => 'toggle_cta',
                                            'contact' => 'toggle_contact_form',
                                            'map' => 'toggle_map',
                                            default => null,
                                        };
                                        $isEnabled = $site->isSectionEnabled($secKey);
                                    @endphp
                                    <div class="section-order-item border border-[#e3e9f0] rounded-xl p-3.5 bg-white flex items-center justify-between gap-3 hover:border-[#cfd9e3] transition" data-key="{{ $secKey }}">
                                        <div class="flex items-center gap-3">
                                            <div class="flex flex-col gap-1 text-[#4a6070]">
                                                <button type="button" onclick="moveSectionItem(this, -1)" class="hover:text-[#0f2537] p-0.5" title="تحريك لأعلى" aria-label="تحريك لأعلى"><i class="fa-solid fa-chevron-up text-xs"></i></button>
                                                <button type="button" onclick="moveSectionItem(this, 1)" class="hover:text-[#0f2537] p-0.5" title="تحريك لأسفل" aria-label="تحريك لأسفل"><i class="fa-solid fa-chevron-down text-xs"></i></button>
                                            </div>

                                            <span class="order-badge w-6 h-6 rounded-md bg-[#eef6fc] text-[#0f2537] font-bold text-xs flex items-center justify-center tabular-nums">
                                                {{ $index + 1 }}
                                            </span>

                                            <i class="fa-solid {{ $secInfo['icon'] ?? 'fa-square' }} w-4 text-center text-[#4a6070] text-xs"></i>

                                            <div>
                                                <h4 class="text-xs font-bold text-[#0f2537]">{{ $secInfo['name'] ?? $secKey }}</h4>
                                                <p class="text-xs text-[#4a6070]">{{ $secInfo['en_name'] ?? '' }}</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-3">
                                            @if($toggleField)
                                                <label class="flex items-center gap-2 cursor-pointer text-xs text-[#0f2537] font-medium">
                                                    <input type="checkbox" name="{{ $toggleField }}" value="1" {{ $isEnabled ? 'checked' : '' }} class="rounded border-[#cfd9e3]">
                                                    <span>تفعيل القسم</span>
                                                </label>
                                            @else
                                                <span class="text-xs text-[#4a6070] font-semibold px-2.5 py-0.5 rounded bg-[#eef6fc]">أساسي</span>
                                            @endif
                                            <input type="hidden" name="section_order[]" value="{{ $secKey }}" class="section-order-input">
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-5 flex justify-end">
                                <button type="submit" class="px-5 py-2.5 bg-[#0f2537] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition">
                                    حفظ الترتيب والتفعيل
                                </button>
                            </div>
                        </form>
                    </div>

