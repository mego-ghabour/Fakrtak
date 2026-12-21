                    <!-- TAB 1: OVERVIEW (نظرة عامة ومؤشرات الأداء) -->
                    @php
                        $viewsCount = (int) ($site->views_count ?? 0);
                        $waClicks = (int) ($site->whatsapp_clicks ?? 0);
                        $leadsCount = (int) ($totalLeadsCount ?? $site->leads()->count());
                        $newLeadsBadgeCount = (int) ($newLeadsCount ?? $site->leads()->where('status', 'new')->count());
                        $productsCount = (int) $products->count();
                        $maxBar = max(1, $viewsCount, $waClicks, $leadsCount);
                        $viewsPct = round(($viewsCount / $maxBar) * 100);
                        $waPct = round(($waClicks / $maxBar) * 100);
                        $leadsPct = round(($leadsCount / $maxBar) * 100);
                        $waViewShare = $viewsCount > 0 ? round(($waClicks / $viewsCount) * 100, 1) : 0;
                        $leadViewShare = $viewsCount > 0 ? round(($leadsCount / $viewsCount) * 100, 1) : 0;
                        $overviewSeoScore = $site->seo_score['score'] ?? 0;
                        $hasPolicyPages = $site->publishedPages()->exists();
                        $readinessChecks = [
                            ['done' => !empty($site->whatsapp), 'label' => 'ربط رقم الواتساب لاستقبال الطلبات', 'tab' => 'settings'],
                            ['done' => $productsCount > 0, 'label' => "إضافة المنتجات للكتالوج ({$productsCount})", 'tab' => 'products'],
                            ['done' => $hasPolicyPages, 'label' => 'إضافة صفحات السياسات (الخصوصية/الاسترجاع)', 'tab' => 'pages'],
                            ['done' => $overviewSeoScore >= 75, 'label' => "تحسين السيو للظهور في جوجل ({$overviewSeoScore}%)", 'tab' => 'seo'],
                            ['done' => !empty($site->logo), 'label' => 'رفع شعار النشاط التجاري', 'tab' => 'branding'],
                        ];
                        $completedChecks = collect($readinessChecks)->where('done', true)->count();
                    @endphp
                    <div id="tab-overview" class="tab-content space-y-6">
                        @if($newLeadsBadgeCount > 0)
                            <div class="bg-[#eef6fc] border border-[#dceefb] rounded-xl px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2 text-[#0f3d5e] font-semibold">
                                    <i class="fa-solid fa-bell text-[#1f6fa8]"></i>
                                    <span>لديك <strong class="tabular-nums">{{ $newLeadsBadgeCount }}</strong> {{ $newLeadsBadgeCount === 1 ? 'طلب جديد بانتظار التواصل' : 'طلبات جديدة بانتظار التواصل' }} من عملاء متجرك.</span>
                                </div>
                                <button type="button" onclick="switchTab('leads')" class="inline-flex items-center gap-1.5 font-bold text-[#1f6fa8] hover:text-[#0f2537] self-start sm:self-auto shrink-0 transition">
                                    <span>مراجعة الطلبات الجديدة</span>
                                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                                </button>
                            </div>
                        @endif

                        <!-- Interactive KPI Strip (Refak Branded Cards) -->
                        <section class="bg-white border border-[#E4EEF0] rounded-2xl overflow-hidden shadow-[0_12px_34px_-22px_rgba(1,0,58,0.18)]" aria-label="ملخص أداء المتجر">
                            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x lg:divide-x-reverse divide-[#EFF3F8]">
                                <div class="p-5 flex flex-col justify-between gap-2">
                                    <span class="text-[12.5px] font-semibold text-[#51627A]">إجمالي الزيارات</span>
                                    <div class="text-[28px] font-extrabold text-[#01003A] tabular-nums leading-none">{{ number_format($viewsCount) }}</div>
                                    <a href="{{ $site->public_url }}" target="_blank" class="text-xs font-semibold text-[#39176E] hover:text-[#FD6903] inline-flex items-center gap-1 transition">
                                        <span>معاينة المتجر الحي</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>

                                <div class="p-5 flex flex-col justify-between gap-2">
                                    <span class="text-[12.5px] font-semibold text-[#51627A]">نقرات الواتساب</span>
                                    <div class="text-[28px] font-extrabold text-[#01003A] tabular-nums leading-none">{{ number_format($waClicks) }}</div>
                                    <button type="button" onclick="switchTab('settings')" class="text-right text-xs font-semibold text-[#51627A] hover:text-[#FD6903] transition">
                                        {{ $site->whatsapp ? 'ضبط رقم الطلبات ←' : 'أضف رقم الواتساب الآن ←' }}
                                    </button>
                                </div>

                                <div class="p-5 flex flex-col justify-between gap-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[12.5px] font-semibold text-[#51627A]">استفسارات النماذج</span>
                                        @if($newLeadsBadgeCount > 0)
                                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[#EFE4FF] text-[#39176E] tabular-nums whitespace-nowrap">{{ $newLeadsBadgeCount }} جديد</span>
                                        @endif
                                    </div>
                                    <div class="text-[28px] font-extrabold text-[#01003A] tabular-nums leading-none">{{ number_format($leadsCount) }}</div>
                                    <button type="button" onclick="switchTab('leads')" class="text-right text-xs font-bold text-[#39176E] hover:text-[#FD6903] transition">
                                        إدارة سجل العملاء &larr;
                                    </button>
                                </div>

                                <div class="p-5 flex flex-col justify-between gap-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[12.5px] font-semibold text-[#51627A]">جاهزية السيو (SEO)</span>
                                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $overviewSeoScore >= 75 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} tabular-nums">تحويل {{ $site->conversion_rate }}%</span>
                                    </div>
                                    <div class="text-[28px] font-extrabold text-[#FD6903] tabular-nums leading-none">{{ $overviewSeoScore }}%</div>
                                    <button type="button" onclick="switchTab('seo')" class="text-right text-xs font-bold text-[#39176E] hover:text-[#FD6903] transition">
                                        فتح استوديو SEO &larr;
                                    </button>
                                </div>
                            </div>
                        </section>

                        <!-- Balanced 2-Column Workspace Grid (8 cols Main Data + 4 cols Action Rail, aligned top & bottom) -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                            <!-- Main Column (8 cols) -->
                            <div class="lg:col-span-8 flex flex-col justify-between gap-6">
                                <!-- 14-Day Daily Performance SVG Chart (Zero gradients, crisp scale & axes) -->
                                @php
                                    $chartSeries = $dailySeries ?? [];
                                    $rawChartMax = !empty($chartSeries)
                                        ? max(1, ...array_map(fn ($d) => max($d['views'], $d['whatsapp_clicks'] + $d['leads_count']), $chartSeries))
                                        : 4;
                                    $chartStep = max(1, (int) ceil($rawChartMax / 4));
                                    $chartCeiling = $chartStep * 4;
                                    $views14d = array_sum(array_column($chartSeries, 'views'));
                                    $actions14d = array_sum(array_column($chartSeries, 'whatsapp_clicks')) + array_sum(array_column($chartSeries, 'leads_count'));
                                    $svgW = 660;
                                    $svgH = 176;
                                    $padL = 36;
                                    $padR = 14;
                                    $padT = 12;
                                    $padB = 26;
                                    $plotW = $svgW - $padL - $padR;
                                    $plotH = $svgH - $padT - $padB;
                                    $ptsCount = max(1, count($chartSeries));
                                    $stepX = $ptsCount > 1 ? ($plotW / ($ptsCount - 1)) : 0;
                                    $linePoints = [];
                                    foreach ($chartSeries as $idx => $d) {
                                        $x = round($padL + ($idx * $stepX), 1);
                                        $y = round($padT + $plotH - (($d['views'] / $chartCeiling) * $plotH), 1);
                                        $linePoints[] = "{$x},{$y}";
                                    }
                                    $polylineStr = implode(' ', $linePoints);
                                @endphp
                                <div class="bg-white border border-[#e3e9f0] rounded-xl p-5 space-y-4">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div>
                                            <h3 class="text-[15px] font-bold text-[#0f2537]">الأداء اليومي للمتجر (آخر 14 يوماً)</h3>
                                            <p id="chartHoverReadout" class="text-xs text-[#4a6070] mt-0.5">مرّر المؤشر على أي يوم لعرض التفاصيل الدقيقة للزيارات والطلبات.</p>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-4 text-xs font-semibold shrink-0">
                                            <span class="inline-flex items-center gap-1.5 text-[#39176E]">
                                                <span class="w-2.5 h-0.5 bg-[#39176E] inline-block"></span>
                                                <span class="tabular-nums">زيارات ({{ number_format($views14d) }})</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 text-[#FD6903]">
                                                <span class="w-2.5 h-2.5 rounded-sm bg-[#FD6903] inline-block"></span>
                                                <span class="tabular-nums">تفاعل وطلبات ({{ number_format($actions14d) }})</span>
                                            </span>
                                        </div>
                                    </div>

                                    @if(!empty($chartSeries))
                                        <div class="relative" id="tenantChartWrap">
                                            <div id="tenantChartTooltip" class="pointer-events-none opacity-0 transition-opacity duration-100 absolute top-1 z-20 bg-white border border-[#cfd9e3] shadow-sm rounded-lg px-2.5 py-1.5 text-xs text-[#0f2537] whitespace-nowrap"></div>
                                            <svg id="tenantChartSvg" viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full h-44 overflow-visible" role="img" aria-label="رسم بياني للأداء اليومي">
                                                <!-- 5 Horizontal Gridlines & Round Y Ticks -->
                                                @for($t = 0; $t <= 4; $t++)
                                                    @php
                                                        $tickVal = $t * $chartStep;
                                                        $gy = round($padT + $plotH - (($t / 4) * $plotH), 1);
                                                    @endphp
                                                    <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="{{ $t === 0 ? '#cfd9e3' : '#eff3f8' }}" stroke-width="1"/>
                                                    <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="11" fill="#526575" class="tabular-nums">{{ $tickVal }}</text>
                                                @endfor

                                                <!-- Crosshair Guide (shown on hover) -->
                                                <line id="tenantChartCrosshair" x1="0" y1="{{ $padT }}" x2="0" y2="{{ $padT + $plotH }}" stroke="#39176E" stroke-width="1" stroke-dasharray="3 3" opacity="0" class="pointer-events-none"/>

                                                <!-- Interactive Day Bars (Actions) -->
                                                @foreach($chartSeries as $idx => $day)
                                                    @php
                                                        $cx = round($padL + ($idx * $stepX), 1);
                                                        $aCount = $day['whatsapp_clicks'] + $day['leads_count'];
                                                        $barH = $aCount > 0 ? max(4, round(($aCount / $chartCeiling) * $plotH, 1)) : 0;
                                                        $barY = round($padT + $plotH - $barH, 1);
                                                    @endphp
                                                    @if($barH > 0)
                                                        <rect x="{{ $cx - 6 }}" y="{{ $barY }}" width="12" height="{{ $barH }}" rx="3" fill="#FD6903"/>
                                                    @endif
                                                @endforeach

                                                <!-- 2px Straight-Segment Line for Daily Views -->
                                                @if($polylineStr !== '')
                                                    <polyline points="{{ $polylineStr }}" fill="none" stroke="#39176E" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                @endif

                                                <!-- Hover Targets & X Labels (first anchored start, last anchored end to avoid touching Y-axis 0) -->
                                                @foreach($chartSeries as $idx => $day)
                                                    @php
                                                        $cx = round($padL + ($idx * $stepX), 1);
                                                        $vy = round($padT + $plotH - (($day['views'] / $chartCeiling) * $plotH), 1);
                                                        $isFirst = ($idx === 0);
                                                        $isLast = ($idx === count($chartSeries) - 1);
                                                    @endphp
                                                    <circle cx="{{ $cx }}" cy="{{ $vy }}" r="3" fill="#ffffff" stroke="#39176E" stroke-width="1.8"/>
                                                    @if($isFirst || $idx === 4 || $idx === 9 || $isLast)
                                                        <text x="{{ $isFirst ? $padL + 2 : ($isLast ? $svgW - $padR : $cx) }}" y="{{ $svgH - 6 }}" text-anchor="{{ $isFirst ? 'start' : ($isLast ? 'end' : 'middle') }}" font-size="11" fill="#526575" class="tabular-nums">{{ $day['label'] }}</text>
                                                    @endif
                                                    <rect x="{{ $cx - 18 }}" y="{{ $padT }}" width="36" height="{{ $plotH }}" fill="transparent" class="cursor-pointer"
                                                          onmouseenter="updateChartReadout('{{ $day['date'] }}', {{ $day['views'] }}, {{ $day['whatsapp_clicks'] }}, {{ $day['leads_count'] }}, {{ $cx }}, {{ $vy }}, {{ $svgW }})"
                                                          onmouseleave="resetChartReadout()"/>
                                                @endforeach

                                                <circle id="tenantChartHoverDot" cx="0" cy="0" r="4.5" fill="#FD6903" stroke="#ffffff" stroke-width="2" opacity="0" class="pointer-events-none"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <!-- Channel Share Summary (Single hairline-divided strip, no nested cards) -->
                                    <div class="pt-3 border-t border-[#eff3f8] grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x sm:divide-x-reverse divide-[#eff3f8] text-[13px]">
                                        <div class="py-2 sm:py-0 sm:pl-4 flex items-center justify-between">
                                            <span class="text-[#4a6070]">إجمالي الزيارات</span>
                                            <strong class="text-[#0f2537] tabular-nums">{{ number_format($viewsCount) }}</strong>
                                        </div>
                                        <div class="py-2 sm:py-0 sm:px-4 flex items-center justify-between">
                                            <span class="text-[#4a6070]">نقرات واتساب</span>
                                            <strong class="text-[#1f6fa8] tabular-nums">{{ number_format($waClicks) }} ({{ $waViewShare }}%)</strong>
                                        </div>
                                        <div class="py-2 sm:py-0 sm:pr-4 flex items-center justify-between">
                                            <span class="text-[#4a6070]">طلبات النماذج</span>
                                            <strong class="text-[#b45309] tabular-nums">{{ number_format($leadsCount) }} ({{ $leadViewShare }}%)</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Recent Leads Table (Desktop Table + Mobile Two-Line Rows) -->
                                <div class="border border-[#e3e9f0] rounded-xl overflow-hidden bg-white">
                                    <div class="px-5 py-4 border-b border-[#eff3f8] flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <h3 class="text-[15px] font-bold text-[#0f2537]">أحدث الاستفسارات وطلبات العملاء</h3>
                                            <p class="text-xs text-[#4a6070]">آخر العملاء المتواصلين عبر الموقع</p>
                                        </div>
                                        <button type="button" onclick="switchTab('leads')" class="text-[13px] font-semibold text-[#1f6fa8] hover:text-[#0f2537] transition whitespace-nowrap">
                                            عرض كافة الطلبات &larr;
                                        </button>
                                    </div>

                                    <!-- Mobile Two-Line List (<sm) -->
                                    <div class="sm:hidden divide-y divide-[#eff3f8]">
                                        @forelse(($recentLeads ?? $leads)->take(5) as $lead)
                                            @php
                                                $leadPayloadMob = [
                                                    'id' => $lead->id,
                                                    'name' => $lead->name,
                                                    'phone' => $lead->phone,
                                                    'email' => $lead->email,
                                                    'service' => $lead->service,
                                                    'message' => $lead->message,
                                                    'appointment' => $lead->formatted_appointment,
                                                    'status_label' => $lead->status_label,
                                                    'status_badge_class' => $lead->status_badge_class,
                                                    'created_at' => $lead->created_at ? $lead->created_at->format('Y-m-d H:i') : '-',
                                                    'whatsapp_url' => $lead->phone ? ('https://api.whatsapp.com/send?phone=' . preg_replace('/[^0-9]/', '', $lead->phone) . '&text=' . urlencode('مرحباً أخي ' . $lead->name . '، بخصوص استفسارك على ' . $site->business_name)) : null,
                                                ];
                                            @endphp
                                            <div class="p-4 space-y-2">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-[13px] font-bold text-[#0f2537] truncate">{{ $lead->name }}</span>
                                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border shrink-0 {{ $lead->status_badge_class }}">{{ $lead->status_label }}</span>
                                                </div>
                                                <div class="flex items-center justify-between gap-2 text-xs text-[#4a6070]">
                                                    <span class="truncate">{{ $lead->service ?? $lead->message ?? 'استفسار عام' }} &middot; <span class="font-mono dir-ltr inline-block">{{ $lead->phone }}</span></span>
                                                    <div class="inline-flex items-center gap-1.5 shrink-0">
                                                        <button type="button" onclick='openLeadDetailsModal(@json($leadPayloadMob))' class="px-2.5 h-7 rounded-md text-xs font-medium text-[#0f2537] bg-[#f7f9fc] border border-[#e3e9f0]">التفاصيل</button>
                                                        @if($lead->phone)
                                                            <a href="{{ $leadPayloadMob['whatsapp_url'] }}" target="_blank" class="px-2.5 h-7 inline-flex items-center rounded-md text-xs font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0]">واتساب</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="py-8 px-4 text-center text-[13px] text-[#526575]">
                                                لا توجد استفسارات جديدة مسجلة حالياً — شارك رابط متجرك لتبدأ باستقبال الطلبات.
                                            </div>
                                        @endforelse
                                    </div>

                                    <!-- Desktop Table (sm+) -->
                                    <div class="hidden sm:block overflow-x-auto">
                                        <table class="w-full text-right text-[13px] border-collapse">
                                            <thead>
                                                <tr class="border-b border-[#e3e9f0] text-xs text-[#4a6070]">
                                                    <th class="py-3 px-4 font-medium">العميل</th>
                                                    <th class="py-3 px-4 font-medium">رقم الهاتف</th>
                                                    <th class="py-3 px-4 font-medium">الخدمة / الطلب</th>
                                                    <th class="py-3 px-4 font-medium">الحالة</th>
                                                    <th class="py-3 px-4 font-medium text-left">تواصل</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-[#eff3f8]">
                                                @forelse(($recentLeads ?? $leads)->take(5) as $lead)
                                                    @php
                                                        $leadPayload = [
                                                            'id' => $lead->id,
                                                            'name' => $lead->name,
                                                            'phone' => $lead->phone,
                                                            'email' => $lead->email,
                                                            'service' => $lead->service,
                                                            'message' => $lead->message,
                                                            'appointment' => $lead->formatted_appointment,
                                                            'status_label' => $lead->status_label,
                                                            'status_badge_class' => $lead->status_badge_class,
                                                            'created_at' => $lead->created_at ? $lead->created_at->format('Y-m-d H:i') : '-',
                                                            'whatsapp_url' => $lead->phone ? ('https://api.whatsapp.com/send?phone=' . preg_replace('/[^0-9]/', '', $lead->phone) . '&text=' . urlencode('مرحباً أخي ' . $lead->name . '، بخصوص استفسارك على ' . $site->business_name)) : null,
                                                        ];
                                                    @endphp
                                                    <tr class="hover:bg-[#f7f9fc] transition">
                                                        <td class="py-3 px-4 font-semibold text-[#0f2537]">{{ $lead->name }}</td>
                                                        <td class="py-3 px-4 dir-ltr text-right font-mono text-xs text-[#4a6070] tabular-nums">{{ $lead->phone }}</td>
                                                        <td class="py-3 px-4 text-[#0f2537] truncate max-w-xs">{{ $lead->service ?? $lead->message ?? 'استفسار عام' }}</td>
                                                        <td class="py-3 px-4 whitespace-nowrap">
                                                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border {{ $lead->status_badge_class }}">
                                                                {{ $lead->status_label }}
                                                            </span>
                                                        </td>
                                                        <td class="py-3 px-4 text-left whitespace-nowrap">
                                                            <div class="inline-flex items-center gap-1.5">
                                                                <button type="button" onclick='openLeadDetailsModal(@json($leadPayload))' class="px-2.5 h-7 rounded-md text-xs font-medium text-[#0f2537] bg-[#f7f9fc] border border-[#e3e9f0] hover:bg-[#eef6fc] transition" title="عرض تفاصيل الطلب">
                                                                    التفاصيل
                                                                </button>
                                                                @if($lead->phone)
                                                                    <a href="{{ $leadPayload['whatsapp_url'] }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 h-7 rounded-md text-xs font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0] hover:opacity-90 transition">
                                                                        <i class="fa-brands fa-whatsapp"></i>
                                                                        <span>واتساب</span>
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="py-8 px-4 text-center text-[13px] text-[#526575]">
                                                            <span>لا توجد استفسارات جديدة مسجلة حالياً — شارك رابط متجرك لتبدأ باستقبال الطلبات.</span>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Side Rail (4 cols): Store Readiness (Accent Ladder) + QR & Instant Share -->
                            <div class="lg:col-span-4 flex flex-col justify-between gap-5">
                                <!-- Readiness Checklist (Refak Lavender Card) -->
                                @php $readinessPct = count($readinessChecks) > 0 ? round(($completedChecks / count($readinessChecks)) * 100) : 0; @endphp
                                <div class="bg-[#EFE4FF]/55 border border-[#DFC9FF] rounded-2xl p-4 space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-sm font-extrabold text-[#39176E]">جاهزية المتجر والسيو</h3>
                                        <span class="text-xs font-extrabold text-[#FD6903] tabular-nums">{{ $completedChecks }} من {{ count($readinessChecks) }}</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-white/80 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-l from-[#FD6903] to-[#39176E] rounded-full transition-[width]" style="width: {{ $readinessPct }}%"></div>
                                    </div>
                                    <ul class="space-y-1.5 text-[12.5px]">
                                        @foreach($readinessChecks as $chk)
                                            <li>
                                                <button type="button" onclick="switchTab('{{ $chk['tab'] }}')" class="w-full flex items-center justify-between gap-2 py-2 px-2.5 rounded-xl bg-white border border-[#E4EEF0] hover:border-[#39176E] text-right transition">
                                                    <span class="flex items-center gap-2 {{ $chk['done'] ? 'text-[#01003A] font-semibold' : 'text-[#51627A]' }}">
                                                        <i class="fa-solid {{ $chk['done'] ? 'fa-circle-check text-emerald-600' : 'fa-circle text-[#CBD5E1]' }}"></i>
                                                        <span>{{ $chk['label'] }}</span>
                                                    </span>
                                                    <i class="fa-solid fa-chevron-left text-[10px] text-[#51627A]"></i>
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <!-- QR & Share Toolkit -->
                                <div class="border border-[#e3e9f0] rounded-xl p-4 bg-white space-y-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $site->qr_code_url }}" alt="QR Code" class="w-14 h-14 rounded-lg border border-[#e3e9f0] bg-white p-1 shrink-0">
                                        <div class="space-y-1.5 flex-1 min-w-0">
                                            <h3 class="text-[13px] font-bold text-[#0f2537]">رمز QR ومشاركة المتجر</h3>
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <a href="{{ $site->qr_code_url }}" download="qr-{{ $site->slug }}.png" target="_blank" class="px-2.5 h-7 inline-flex items-center rounded-md text-xs font-semibold text-white bg-[#0f2537] hover:bg-[#1f6fa8] transition">
                                                    تحميل PNG
                                                </a>
                                                <button type="button" onclick="printQrCard('{{ $site->qr_code_url }}', '{{ addslashes($site->business_name) }}', '{{ $site->public_url }}')" class="px-2.5 h-7 inline-flex items-center rounded-md text-xs font-medium text-[#0f2537] bg-[#f7f9fc] border border-[#cfd9e3] hover:bg-[#eef6fc] transition">
                                                    طباعة ملصق
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-2 pt-2.5 border-t border-[#eff3f8]">
                                        <button type="button" onclick="copyStoreUrl('{{ $site->public_url }}')" class="w-full flex items-center justify-between px-3 h-8 rounded-lg text-xs text-[#0f2537] bg-[#f7f9fc] border border-[#cfd9e3] hover:bg-[#eef6fc] transition">
                                            <span class="truncate font-mono text-[11px] dir-ltr text-left">{{ $site->public_url }}</span>
                                            <i class="fa-regular fa-copy text-[#526575] shrink-0 mr-2"></i>
                                        </button>
                                        <div class="grid grid-cols-2 gap-2">
                                            <a href="https://api.whatsapp.com/send?text={{ urlencode('تفضل بزيارة متجرنا واطلب عبر واتساب مباشرة: ' . $site->public_url) }}" target="_blank" class="h-8 inline-flex items-center justify-center gap-1.5 px-2.5 rounded-lg text-[13px] font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0] hover:opacity-90 transition">
                                                <i class="fa-brands fa-whatsapp"></i>
                                                <span>واتساب</span>
                                            </a>
                                            <a href="https://twitter.com/intent/tweet?text={{ urlencode('تفضل بزيارة متجرنا: ' . $site->public_url) }}" target="_blank" class="h-8 inline-flex items-center justify-center gap-1.5 px-2.5 rounded-lg text-[13px] font-medium text-[#0f2537] bg-white border border-[#cfd9e3] hover:bg-[#f7f9fc] transition">
                                                <i class="fa-brands fa-x-twitter"></i>
                                                <span>X (تويتر)</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Phase 2 Analytics: Smart Cart Sales Snapshot & UTM Traffic Sources -->
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                            <!-- Traffic Sources & UTM Campaigns (7 cols) -->
                            <div class="lg:col-span-7 bg-white border border-[#E4EEF0] rounded-2xl p-5 flex flex-col justify-between gap-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h3 class="text-[15px] font-bold text-[#01003A]">مصادر الزيارات والحملات (UTM)</h3>
                                        <p class="text-xs text-[#51627A]">تحليل القنوات التسويقية وآخر 30 يوماً من الزيارات والتحويلات</p>
                                    </div>
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#EFE4FF] text-[#39176E] tabular-nums">
                                        {{ number_format($trafficTotalVisits ?? 0) }} زيارة مرصودة
                                    </span>
                                </div>

                                @if(isset($trafficSources) && $trafficSources->isNotEmpty())
                                    <div class="space-y-3">
                                        @php $tDenom = max(1, (int) ($trafficTotalVisits ?? 1)); @endphp
                                        @foreach($trafficSources as $srcRow)
                                            @php
                                                $sMeta = \App\Models\SiteTrafficSource::sourceMeta($srcRow->source);
                                                $sPct = min(100, (int) round(($srcRow->visits / $tDenom) * 100));
                                                $sConv = (int) $srcRow->orders_count + (int) $srcRow->leads_count;
                                            @endphp
                                            <div class="space-y-1.5">
                                                <div class="flex items-center justify-between gap-2 text-xs">
                                                    <span class="inline-flex items-center gap-2 font-bold text-[#01003A]">
                                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full border {{ $sMeta['badge'] }}">
                                                            <i class="{{ $sMeta['icon'] }} text-[10px]"></i>
                                                            <span>{{ $sMeta['label'] }}</span>
                                                        </span>
                                                    </span>
                                                    <div class="flex items-center gap-3 text-[11px] text-[#51627A] tabular-nums">
                                                        @if($sConv > 0)
                                                            <span class="font-semibold text-emerald-700">{{ $sConv }} تحول</span>
                                                        @endif
                                                        @if((float) $srcRow->revenue > 0)
                                                            <span class="font-bold text-[#39176E]">{{ number_format((float) $srcRow->revenue, 0) }} {{ $site->effective_commerce['currency'] ?? 'ر.س' }}</span>
                                                        @endif
                                                        <strong class="text-[#01003A]">{{ number_format((int) $srcRow->visits) }} ({{ $sPct }}%)</strong>
                                                    </div>
                                                </div>
                                                <div class="w-full h-1.5 rounded-full bg-[#EFF3F8] overflow-hidden">
                                                    <div class="h-full rounded-full transition-all duration-300" style="width: {{ max(4, $sPct) }}%; background-color: {{ $sMeta['bar'] }}"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="py-5 px-4 rounded-xl bg-[#F6F9FF] border border-dashed border-[#D4DFEC] text-center space-y-1">
                                        <p class="text-xs font-bold text-[#01003A]">لم تُرصد حملات خارجية بعد</p>
                                        <p class="text-[11px] text-[#51627A]">أنشئ رابطاً تتبعياً لحملاتك أدناه (Instagram / TikTok / Snapchat / Google) وسيظهر الأداء هنا فور أول زيارة.</p>
                                    </div>
                                @endif

                                @if(isset($topCampaigns) && $topCampaigns->isNotEmpty())
                                    <div class="pt-3 border-t border-[#EFF3F8] space-y-2">
                                        <span class="text-[11px] font-bold text-[#51627A] block">أبرز الحملات النشطة (utm_campaign)</span>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($topCampaigns as $camp)
                                                <span class="inline-flex items-center gap-1.5 text-[11px] px-2.5 py-1 rounded-lg bg-[#F6F9FF] border border-[#E4EEF0] text-[#01003A]">
                                                    <span class="font-mono font-bold text-[#39176E]">{{ $camp->campaign }}</span>
                                                    <span class="text-[#51627A]">({{ $camp->source }})</span>
                                                    <strong class="tabular-nums">{{ $camp->visits }} زيارة</strong>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Compact UTM Campaign Link Builder -->
                                <div class="pt-3 border-t border-[#EFF3F8] space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-[#01003A]">مولّد رابط الحملة التسويقية (UTM)</span>
                                        <span class="text-[11px] text-[#51627A]">للقياس الدقيق في الإعلانات</span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                                        <select id="utmGenSource" onchange="generateUtmLink('{{ $site->public_url }}')" class="sm:col-span-4 h-8 text-xs px-2.5 rounded-lg border border-[#D4DFEC] bg-[#FAFBFD] font-semibold">
                                            <option value="instagram">Instagram</option>
                                            <option value="tiktok">TikTok</option>
                                            <option value="snapchat">Snapchat</option>
                                            <option value="google">Google Ads</option>
                                            <option value="whatsapp">WhatsApp</option>
                                        </select>
                                        <input type="text" id="utmGenCampaign" oninput="generateUtmLink('{{ $site->public_url }}')" placeholder="اسم الحملة (مثال: ramadan_offer)" class="sm:col-span-5 h-8 text-xs px-2.5 rounded-lg border border-[#D4DFEC] bg-[#FAFBFD] font-mono dir-ltr text-left">
                                        <button type="button" onclick="copyUtmLink()" class="sm:col-span-3 h-8 px-3 rounded-lg text-xs font-bold bg-[#39176E] hover:bg-[#01003A] text-white transition">
                                            <i class="fa-regular fa-copy ml-1"></i>نسخ الرابط
                                        </button>
                                    </div>
                                    <input type="text" id="utmGenResult" readonly value="{{ $site->public_url }}?utm_source=instagram&utm_campaign=launch" class="w-full h-8 text-[11px] px-2.5 rounded-lg border border-[#EFF3F8] bg-[#F6F9FF] text-[#51627A] font-mono dir-ltr text-left">
                                </div>
                            </div>

                            <!-- Smart Cart Orders Snapshot (5 cols) -->
                            <div class="lg:col-span-5 bg-white border border-[#E4EEF0] rounded-2xl p-5 flex flex-col justify-between gap-4">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <div>
                                            <h3 class="text-[15px] font-bold text-[#01003A]">ملخص طلبات السلة</h3>
                                            <p class="text-xs text-[#51627A]">فواتير السلة المجمّعة المسجلة</p>
                                        </div>
                                        <button type="button" onclick="switchTab('orders')" class="text-xs font-bold text-[#39176E] hover:text-[#FD6903] transition">
                                            إدارة الطلبات &larr;
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl bg-gradient-to-l from-[#39176E] to-[#01003A] text-white">
                                        <div>
                                            <span class="text-[11px] text-white/75 block">إجمالي المبيعات</span>
                                            <strong class="text-lg font-extrabold tabular-nums">{{ number_format($ordersRevenue ?? 0, 0) }} {{ $site->effective_commerce['currency'] ?? 'ر.س' }}</strong>
                                        </div>
                                        <div>
                                            <span class="text-[11px] text-white/75 block">الطلبات / جديد</span>
                                            <strong class="text-lg font-extrabold tabular-nums">{{ number_format($totalOrdersCount ?? 0) }} <span class="text-xs text-[#FD6903]">({{ $newOrdersCount ?? 0 }} جديد)</span></strong>
                                        </div>
                                    </div>

                                    @if(isset($orders) && $orders->count() > 0)
                                        <div class="divide-y divide-[#EFF3F8] text-xs">
                                            @foreach($orders->take(3) as $miniOrder)
                                                <div class="py-2.5 flex items-center justify-between gap-2 first:pt-1">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-1.5">
                                                            <span class="font-mono font-bold text-[#39176E]">{{ $miniOrder->order_number }}</span>
                                                            <span class="text-[10px] px-1.5 py-0.5 rounded border {{ $miniOrder->status_badge_class }} font-bold">{{ $miniOrder->status_label }}</span>
                                                        </div>
                                                        <span class="text-[#51627A] truncate block mt-0.5">{{ $miniOrder->customer_name ?: 'عميل متجر' }} &middot; {{ $miniOrder->items_summary }}</span>
                                                    </div>
                                                    <strong class="text-[#01003A] tabular-nums shrink-0">{{ number_format($miniOrder->total, 0) }} {{ $miniOrder->currency }}</strong>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="py-6 text-center text-xs text-[#51627A] bg-[#F6F9FF] rounded-xl border border-dashed border-[#D4DFEC]">
                                            ستظهر أحدث طلبات السلة المرسلة عبر المتجر هنا تلقائياً.
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-[#EFF3F8] flex items-center justify-between text-xs">
                                    <button type="button" onclick="switchTab('orders')" class="px-3.5 py-2 rounded-xl font-bold bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">
                                        فتح سجل طلبات السلة
                                    </button>
                                    <button type="button" onclick="switchTab('commerce')" class="font-semibold text-[#51627A] hover:text-[#FD6903] transition">
                                        الكوبونات والتوصيل &larr;
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Row: Mini Catalog Snapshot + Top Requested Services -->
                        @if($products->isNotEmpty() || (isset($topServices) && $topServices->isNotEmpty()))
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                                @if($products->isNotEmpty())
                                    <div class="{{ (isset($topServices) && $topServices->isNotEmpty()) ? 'lg:col-span-8' : 'lg:col-span-12' }} border border-[#e3e9f0] rounded-xl p-5 bg-white space-y-3">
                                        <div class="flex items-center justify-between">
                                            <h3 class="text-sm font-bold text-[#0f2537]">منتجات الكتالوج ({{ $products->count() }})</h3>
                                            <button type="button" onclick="switchTab('products')" class="text-xs font-semibold text-[#1f6fa8] hover:text-[#0f2537] transition">
                                                إدارة الكل &larr;
                                            </button>
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 divide-y sm:divide-y-0 sm:divide-x sm:divide-x-reverse divide-[#eff3f8]">
                                            @foreach($products->take(3) as $miniProd)
                                                <div class="flex items-center justify-between gap-2.5 pt-3 sm:pt-0 sm:px-3 first:pt-0 first:pr-0 last:pl-0">
                                                    <div class="flex items-center gap-2.5 min-w-0">
                                                        @if($miniProd->image)
                                                            <img src="{{ $miniProd->image_url }}" alt="{{ $miniProd->name }}" class="w-10 h-10 rounded-lg object-cover border border-[#e3e9f0] shrink-0">
                                                        @else
                                                            <div class="w-10 h-10 rounded-lg bg-[#eff4f9] text-[#526575] flex items-center justify-center shrink-0">
                                                                <i class="fa-solid fa-box text-xs"></i>
                                                            </div>
                                                        @endif
                                                        <div class="min-w-0">
                                                            <span class="text-[13px] font-semibold text-[#0f2537] block truncate">{{ $miniProd->name }}</span>
                                                            <span class="text-xs text-[#526575] block truncate">{{ $miniProd->category ?? 'عام' }}</span>
                                                        </div>
                                                    </div>
                                                    <span class="text-[13px] font-bold text-[#0f2537] tabular-nums shrink-0">{{ number_format($miniProd->effective_price, 0) }} ر.س</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if(isset($topServices) && $topServices->isNotEmpty())
                                    <div class="{{ $products->isNotEmpty() ? 'lg:col-span-4' : 'lg:col-span-12' }} border border-[#e3e9f0] rounded-xl p-5 bg-white space-y-3">
                                        <h3 class="text-sm font-bold text-[#0f2537]">أكثر الخدمات والطلبات تكراراً</h3>
                                        <ul class="divide-y divide-[#eff3f8] text-xs">
                                            @foreach($topServices as $srv)
                                                <li class="flex items-center justify-between gap-2 py-2 first:pt-0 last:pb-0">
                                                    <span class="text-[#0f2537] font-medium truncate">{{ $srv->service }}</span>
                                                    <span class="px-2 py-0.5 rounded-md bg-[#eef6fc] text-[#1f6fa8] font-bold tabular-nums shrink-0">{{ $srv->total }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

