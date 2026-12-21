@extends('layouts.admin')

@section('title', 'إدارة المواقع والعملاء')
@section('page_title', 'المواقع المنشأة')
@section('page_subtitle')
    {{ number_format($totalSites) }} موقع مسجل بالمنصة &middot; {{ number_format($activeSites ?? $totalSites) }} نشط حالياً{{ ($expiringSites ?? 0) > 0 ? ' · ' . $expiringSites . ' ينتهي قريباً' : '' }}
@endsection

@section('content')
@php
    $activeCount = (int) ($activeSites ?? $totalSites);
    $suspendedCount = (int) ($suspendedSites ?? 0);
    $totalCount = max(1, (int) $totalSites);
    $activeRate = $totalSites > 0 ? round(($activeCount / $totalCount) * 100) : 0;

    $pulseSeries = $platformDailySeries ?? [];
    $maxPulseViews = !empty($pulseSeries) ? max(1, ...array_map(fn ($d) => (int) $d['views'], $pulseSeries)) : 1;
    $maxPulseActions = !empty($pulseSeries) ? max(1, ...array_map(fn ($d) => (int) ($d['whatsapp_clicks'] + $d['leads_count']), $pulseSeries)) : 1;
    $pulseMax = max(4, $maxPulseViews, $maxPulseActions);
    // Round top tick cleanly above max
    $tickStep = max(1, (int) ceil($pulseMax / 4));
    $pulseCeiling = $tickStep * 4;
@endphp

<div class="space-y-6">

    <!-- Executive KPI Strip (Refak Visual Identity) -->
    <section class="bg-white border border-[#E4EEF0] rounded-2xl overflow-hidden shadow-[0_12px_34px_-22px_rgba(1,0,58,0.16)]" aria-label="ملخص مؤشرات المنصة">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x lg:divide-x-reverse divide-[#EFF3F8]">
            <div class="p-5 flex flex-col justify-between gap-2">
                <span class="text-[13px] font-medium text-[#51627A]">إجمالي المواقع المنشأة</span>
                <span class="text-[28px] font-extrabold text-[#01003A] tabular-nums leading-none">{{ number_format($totalSites) }}</span>
                <span class="text-xs text-[#64748B]">موقع مسجل بالمنصة</span>
            </div>

            <div class="p-5 flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[13px] font-medium text-[#51627A]">المواقع النشطة حالياً</span>
                    <span class="text-xs font-bold text-emerald-700 tabular-nums">{{ $activeRate }}%</span>
                </div>
                <span class="text-[28px] font-extrabold text-[#39176E] tabular-nums leading-none">{{ number_format($activeCount) }}</span>
                <div class="w-full h-1.5 bg-[#EFE4FF] rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-l from-[#FD6903] to-[#39176E] rounded-full transition-[width]" style="width: {{ $activeRate }}%"></div>
                </div>
            </div>

            <div class="p-5 flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[13px] font-medium text-[#51627A]">المواقع المجمدة / المنتهية</span>
                    @if(($expiringSites ?? 0) > 0)
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#fffbeb] text-[#92400e] border border-[#fde68a] tabular-nums whitespace-nowrap">{{ $expiringSites }} ينتهي قريباً</span>
                    @endif
                </div>
                <span class="text-[28px] font-extrabold {{ ($suspendedCount + ($expiringSites ?? 0)) > 0 ? 'text-[#FD6903]' : 'text-[#01003A]' }} tabular-nums leading-none">{{ number_format($suspendedCount) }}</span>
                <span class="text-xs text-[#64748B]">{{ $suspendedCount === 0 ? 'جميع المواقع تعمل بنشاط' : 'تحتاج مراجعة أو تفعيل' }}</span>
            </div>

            <div class="p-5 flex flex-col justify-between gap-2">
                <span class="text-[13px] font-medium text-[#51627A]">تفاعل المنصة الكلي</span>
                <div class="flex items-baseline gap-2">
                    <span class="text-[28px] font-extrabold text-[#01003A] tabular-nums leading-none">{{ number_format($totalViews ?? 0) }}</span>
                    <span class="text-xs font-bold text-[#FD6903] tabular-nums">{{ number_format($totalLeads ?? 0) }} طلب</span>
                </div>
                <div class="flex items-center justify-between text-xs text-[#64748B]">
                    <span>زيارة عبر {{ count($themes) }} ثيم</span>
                    <a href="#themes-catalog" class="font-bold text-[#39176E] hover:text-[#FD6903] transition">كتالوج الثيمات &larr;</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Analytical Overview Row: 7-Day Platform Pulse SVG Chart (8 cols) + Top Themes Usage (4 cols) -->
    @if(!empty($pulseSeries))
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch" aria-label="تحليلات نشاط المنصة">
            <!-- 7-Day Interactive SVG Chart -->
            <div class="lg:col-span-8 bg-white border border-[#e3e9f0] rounded-xl p-5 flex flex-col justify-between gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-[15px] font-bold text-[#0f2537]">نبض نشاط المنصة (آخر 7 أيام)</h2>
                        <p id="adminPulseReadout" class="text-xs text-[#4a6070] mt-0.5">
                            إجمالي الأسبوع: <strong class="text-[#0f2537] tabular-nums">{{ number_format($views7d ?? 0) }}</strong> زيارة و <strong class="text-[#1f6fa8] tabular-nums">{{ number_format($leads7d ?? 0) }}</strong> طلب عميل
                        </p>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-[#51627A] shrink-0">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-sm bg-[#39176E] inline-block"></span>
                            <span>الزيارات</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-0.5 bg-[#FD6903] inline-block"></span>
                            <span>الطلبات والواتساب</span>
                        </span>
                    </div>
                </div>

                @php
                    $svgW = 680;
                    $svgH = 164;
                    $padL = 36;
                    $padR = 16;
                    $padT = 12;
                    $padB = 26;
                    $plotW = $svgW - $padL - $padR;
                    $plotH = $svgH - $padT - $padB;
                    $barBand = $plotW / max(1, count($pulseSeries));
                    $barW = min(32, max(12, round($barBand * 0.42)));
                    $actionLinePts = [];
                    foreach ($pulseSeries as $idx => $day) {
                        $cx = round($padL + ($barBand * $idx) + ($barBand / 2), 1);
                        $act = (int) ($day['whatsapp_clicks'] + $day['leads_count']);
                        $ay = round($padT + $plotH - (($act / $pulseCeiling) * $plotH), 1);
                        $actionLinePts[] = "{$cx},{$ay}";
                    }
                    $actionPolyline = implode(' ', $actionLinePts);
                @endphp

                <div class="w-full relative" id="adminPulseWrap">
                    <div id="adminPulseTooltip" class="pointer-events-none opacity-0 transition-opacity duration-100 absolute top-1 z-20 bg-white border border-[#cfd9e3] shadow-sm rounded-lg px-2.5 py-1.5 text-xs text-[#0f2537] whitespace-nowrap"></div>
                    <svg id="adminPulseSvg" viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full h-44 overflow-visible" role="img" aria-label="رسم بياني لنبض المنصة خلال آخر 7 أيام">
                        <!-- 5 Horizontal Gridlines & Y-Axis Round Ticks -->
                        @for($t = 0; $t <= 4; $t++)
                            @php
                                $tickVal = $t * $tickStep;
                                $gy = round($padT + $plotH - (($t / 4) * $plotH), 1);
                            @endphp
                            <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $svgW - $padR }}" y2="{{ $gy }}" stroke="{{ $t === 0 ? '#cfd9e3' : '#eff3f8' }}" stroke-width="1"/>
                            <text x="{{ $padL - 8 }}" y="{{ $gy + 4 }}" text-anchor="end" font-size="11" fill="#526575" class="tabular-nums">{{ $tickVal }}</text>
                        @endfor

                        <!-- Crosshair Guide (shown on hover) -->
                        <line id="adminPulseCrosshair" x1="0" y1="{{ $padT }}" x2="0" y2="{{ $padT + $plotH }}" stroke="#39176E" stroke-width="1" stroke-dasharray="3 3" opacity="0" class="pointer-events-none"/>

                        <!-- Daily Views Bars -->
                        @foreach($pulseSeries as $idx => $day)
                            @php
                                $cx = round($padL + ($barBand * $idx) + ($barBand / 2), 1);
                                $vVal = (int) $day['views'];
                                $vH = $vVal > 0 ? max(3, round(($vVal / $pulseCeiling) * $plotH, 1)) : 0;
                                $vY = round($padT + $plotH - $vH, 1);
                                $aVal = (int) ($day['whatsapp_clicks'] + $day['leads_count']);
                                $aY = round($padT + $plotH - (($aVal / $pulseCeiling) * $plotH), 1);
                            @endphp
                            @if($vH > 0)
                                <rect x="{{ $cx - ($barW / 2) }}" y="{{ $vY }}" width="{{ $barW }}" height="{{ $vH }}" rx="3" fill="#39176E"/>
                            @else
                                <rect x="{{ $cx - ($barW / 2) }}" y="{{ $padT + $plotH - 2 }}" width="{{ $barW }}" height="2" fill="#EFE4FF"/>
                            @endif

                            <!-- X Axis Date Label -->
                            <text x="{{ $idx === 0 ? max($padL + 14, $cx) : ($idx === count($pulseSeries) - 1 ? min($svgW - $padR - 14, $cx) : $cx) }}" y="{{ $svgH - 6 }}" text-anchor="middle" font-size="11" fill="#526575" class="tabular-nums">{{ $day['label'] }}</text>

                            <!-- Hover Target -->
                            <rect x="{{ $padL + ($barBand * $idx) }}" y="{{ $padT }}" width="{{ $barBand }}" height="{{ $plotH }}" fill="transparent" class="cursor-pointer"
                                  onmouseenter="updateAdminPulse('{{ $day['date'] }}', {{ $vVal }}, {{ (int) $day['whatsapp_clicks'] }}, {{ (int) $day['leads_count'] }}, {{ $cx }}, {{ $aY }}, {{ $svgW }})"
                                  onmouseleave="resetAdminPulse()"/>
                        @endforeach

                        <!-- Actions Trend Line (Straight 2px segments in Refak Orange) -->
                        @if($actionPolyline !== '')
                            <polyline points="{{ $actionPolyline }}" fill="none" stroke="#FD6903" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round" class="pointer-events-none"/>
                            @foreach($pulseSeries as $idx => $day)
                                @php
                                    $cx = round($padL + ($barBand * $idx) + ($barBand / 2), 1);
                                    $aVal = (int) ($day['whatsapp_clicks'] + $day['leads_count']);
                                    $aY = round($padT + $plotH - (($aVal / $pulseCeiling) * $plotH), 1);
                                @endphp
                                <circle cx="{{ $cx }}" cy="{{ $aY }}" r="3" fill="#ffffff" stroke="#0f2537" stroke-width="1.8" class="pointer-events-none"/>
                            @endforeach
                        @endif

                        <circle id="adminPulseHoverDot" cx="0" cy="0" r="4.5" fill="#1f6fa8" stroke="#ffffff" stroke-width="2" opacity="0" class="pointer-events-none"/>
                    </svg>
                </div>
            </div>

            <!-- Top Themes Usage Breakdown (Matches height cleanly) -->
            <div class="lg:col-span-4 bg-white border border-[#e3e9f0] rounded-xl p-5 flex flex-col justify-between gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-[15px] font-bold text-[#0f2537]">توزيع القوالب الأكثر استخداماً</h2>
                    <span class="text-xs text-[#526575] tabular-nums">{{ count($themes) }} ثيم</span>
                </div>

                @php
                    $breakdownItems = ($themeBreakdown ?? collect());
                    $maxThemeCount = max(1, (int) ($breakdownItems->max('total') ?? 1));
                @endphp

                <div class="space-y-3.5 my-auto">
                    @forelse($breakdownItems as $tbIdx => $tb)
                        @php
                            $tMeta = $themes[$tb->theme] ?? ['name' => $tb->theme, 'style_name' => $tb->theme, 'primary_color' => '#1f6fa8'];
                            $pct = round(($tb->total / $maxThemeCount) * 100);
                            $sharePct = $totalSites > 0 ? round(($tb->total / $totalSites) * 100) : 0;
                        @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-[13px]">
                                <span class="font-medium text-[#0f2537] flex items-center gap-2 truncate">
                                    <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $tMeta['primary_color'] }}"></span>
                                    <span class="truncate">{{ $tMeta['style_name'] ?? $tMeta['name'] }}</span>
                                </span>
                                <span class="tabular-nums text-[#4a6070] shrink-0">
                                    <strong class="text-[#0f2537]">{{ $tb->total }}</strong>
                                    <span class="text-[#526575]">({{ $sharePct }}%)</span>
                                </span>
                            </div>
                            <div class="w-full h-1.5 bg-[#eff3f8] rounded-full overflow-hidden">
                                <div class="h-full rounded-full {{ $tbIdx === 0 ? 'bg-[#1f6fa8]' : 'bg-[#94a9bc]' }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#526575] py-6 text-center">لا توجد بيانات قوالب مسجلة بعد.</p>
                    @endforelse
                </div>

                <div class="pt-3 border-t border-[#eff3f8] flex items-center justify-between text-[13px]">
                    <span class="text-[#526575]">حصة المواقع النشطة</span>
                    <a href="{{ route('admin.users.index') }}" class="font-semibold text-[#1f6fa8] hover:text-[#0f2537] transition">دليل التجار &larr;</a>
                </div>
            </div>
        </section>
    @endif

    <!-- Search, Filter & View Switcher Toolbar -->
    <section class="bg-white border border-[#e3e9f0] rounded-xl p-3.5" aria-label="تصفية المواقع">
        <form action="{{ route('sites.index') }}" method="GET" class="flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-3">
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-[#526575] text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث باسم الموقع أو الرابط أو الهاتف..." class="w-full h-9 text-[13px] bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg pr-8 pl-3 text-[#0f2537] placeholder-[#526575]">
                </div>

                <select name="business_type" onchange="this.form.submit()" class="w-full h-9 text-[13px] bg-white border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
                    <option value="all">كل الأنشطة التجارية</option>
                    @foreach($activities ?? [] as $aKey => $aVal)
                        <option value="{{ $aKey }}" {{ request('business_type') == $aKey ? 'selected' : '' }}>
                            {{ $aVal['name'] }}
                        </option>
                    @endforeach
                </select>

                <select name="theme" onchange="this.form.submit()" class="w-full h-9 text-[13px] bg-white border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
                    <option value="all">كل قوالب التصميم ({{ count($themes) }})</option>
                    @foreach($themes as $tKey => $tVal)
                        <option value="{{ $tKey }}" {{ request('theme') == $tKey ? 'selected' : '' }}>
                            {{ $tVal['style_name'] ?? $tVal['name'] }}
                        </option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" class="w-full h-9 text-[13px] bg-white border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>كل الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>النشطة فقط</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>المجمدة فقط</option>
                </select>
            </div>

            <div class="flex flex-wrap items-center justify-between xl:justify-end gap-2 shrink-0">
                <div class="flex items-center gap-2">
                    <button type="submit" class="h-9 bg-[#0f2537] hover:bg-[#1f6fa8] text-white text-[13px] font-semibold px-4 rounded-lg transition">
                        تطبيق التصفية
                    </button>
                    @if(request()->hasAny(['search', 'theme', 'status', 'business_type']))
                        <a href="{{ route('sites.index') }}" class="h-9 inline-flex items-center text-[13px] font-semibold text-[#0f2537] bg-[#f7f9fc] hover:bg-[#eef6fc] px-3 rounded-lg border border-[#cfd9e3] transition">
                            إعادة تعيين
                        </a>
                    @endif
                </div>

                <!-- View Mode Toggle (Table vs Cards) -->
                <div class="inline-flex items-center bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg p-0.5 h-9" role="group" aria-label="طريقة العرض">
                    <button type="button" id="viewBtnTable" onclick="setAdminSitesView('table')" class="h-7 px-2.5 rounded-md text-[13px] font-semibold transition flex items-center gap-1.5 bg-white text-[#0f2537]">
                        <i class="fa-solid fa-table-list text-[11px]"></i>
                        <span>جدول</span>
                    </button>
                    <button type="button" id="viewBtnGrid" onclick="setAdminSitesView('grid')" class="h-7 px-2.5 rounded-md text-[13px] font-semibold transition flex items-center gap-1.5 text-[#4a6070] hover:text-[#0f2537]">
                        <i class="fa-solid fa-grip text-[11px]"></i>
                        <span>بطاقات</span>
                    </button>
                </div>
            </div>
        </form>
    </section>

    <!-- Sites List Header -->
    <div class="flex items-baseline justify-between">
        <div>
            <h2 class="text-[16px] font-bold text-[#0f2537]">مواقع المنصة ({{ $sites->total() }})</h2>
            <p class="text-xs text-[#4a6070]">إدارة مباشرة لروابط النطاقات، التبديل الفوري للثيمات، والتحكم في حالة كل موقع</p>
        </div>
    </div>

    @if($sites->count() > 0)
        <!-- VIEW 1: SCANNABLE EXECUTIVE TABLE (Desktop Table + Mobile Two-Line List) -->
        <div id="adminSitesTableView" class="bg-white border border-[#e3e9f0] rounded-xl overflow-hidden">
            <!-- Mobile Two-Line Site List (<sm) -->
            <div class="sm:hidden divide-y divide-[#eff3f8]">
                @foreach($sites as $site)
                    @php
                        $themeInfo = $themes[$site->theme] ?? ['name' => $site->theme, 'style_name' => $site->theme, 'primary_color' => $site->primary_color ?? '#0f2537'];
                        $sub = $site->subscription_info;
                    @endphp
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if($site->logo_url)
                                    <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="w-9 h-9 rounded-lg object-cover border border-[#e3e9f0] shrink-0 bg-white">
                                @else
                                    <div class="w-9 h-9 rounded-lg text-white font-bold text-xs flex items-center justify-center shrink-0" style="background-color: {{ $site->primary_color ?? $themeInfo['primary_color'] }}">
                                        {{ mb_substr($site->business_name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('admin.sites.show', $site->id) }}" class="text-[13px] font-bold text-[#0f2537] block truncate">{{ $site->business_name }}</a>
                                    <span class="text-xs text-[#4a6070] block truncate">{{ $site->owner->name ?? 'المدير' }} &middot; {{ $site->business_type_name }}</span>
                                </div>
                            </div>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border shrink-0 {{ $sub['bg'] }}">{{ $sub['label'] }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="text-[#526575] tabular-nums">{{ number_format($site->views_count ?? 0) }} زيارة &middot; {{ number_format($site->leads_count ?? 0) }} طلب</span>
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.sites.show', $site->id) }}" class="px-2.5 h-7 inline-flex items-center rounded-md bg-[#0f2537] text-white font-semibold">إدارة</a>
                                <a href="{{ route('sites.show', $site->slug) }}" target="_blank" class="px-2.5 h-7 inline-flex items-center rounded-md bg-white border border-[#cfd9e3] text-[#0f2537]">معاينة</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-right text-[13px] border-collapse">
                    <thead>
                        <tr class="border-b border-[#e3e9f0] text-xs font-medium text-[#4a6070]">
                            <th class="py-3 px-4 font-medium">الموقع والنطاق</th>
                            <th class="py-3 px-3 font-medium">المالك والنشاط</th>
                            <th class="py-3 px-3 font-medium">القالب</th>
                            <th class="py-3 px-3 font-medium text-left">الزيارات / الطلبات</th>
                            <th class="py-3 px-3 font-medium">الحالة</th>
                            <th class="py-3 px-4 font-medium text-left">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eff3f8]">
                        @foreach($sites as $site)
                            @php
                                $themeInfo = $themes[$site->theme] ?? [
                                    'name' => $site->theme,
                                    'style_name' => $site->theme,
                                    'category' => 'عام',
                                    'primary_color' => $site->primary_color ?? '#0f2537'
                                ];
                                $sub = $site->subscription_info;
                                $domainText = $site->display_url;
                            @endphp
                            <tr class="hover:bg-[#f7f9fc] transition">
                                <!-- Identity & Domain -->
                                <td class="py-3 px-4 min-w-[230px]">
                                    <div class="flex items-center gap-3">
                                        @if($site->logo_url)
                                            <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="w-9 h-9 rounded-lg object-cover border border-[#e3e9f0] shrink-0 bg-white">
                                        @else
                                            <div class="w-9 h-9 rounded-lg text-white font-bold text-xs flex items-center justify-center shrink-0" style="background-color: {{ $site->primary_color ?? $themeInfo['primary_color'] }}">
                                                {{ mb_substr($site->business_name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.sites.show', $site->id) }}" class="font-semibold text-[#0f2537] hover:text-[#1f6fa8] block truncate max-w-[210px] transition" title="{{ $site->business_name }}">
                                                {{ $site->business_name }}
                                            </a>
                                            <div class="flex items-center gap-1.5 mt-0.5 text-xs text-[#526575]">
                                                <span class="font-mono text-[11px] dir-ltr truncate max-w-[165px]">{{ $domainText }}</span>
                                                <button type="button" onclick="copyAdminDomain('{{ $site->public_url }}')" class="text-[#526575] hover:text-[#1f6fa8] shrink-0 transition" title="نسخ رابط الموقع" aria-label="نسخ رابط الموقع">
                                                    <i class="fa-regular fa-copy text-[11px]"></i>
                                                </button>
                                                @if($site->custom_domain)
                                                    <span class="text-[#157f4b] font-mono text-[11px] dir-ltr truncate max-w-[100px]">{{ $site->custom_domain }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Owner + Business Type (Stacked 2-line cell) -->
                                <td class="py-3 px-3 min-w-[155px]">
                                    <div class="font-medium text-[#0f2537] text-[13px] truncate max-w-[165px]">{{ $site->owner->name ?? 'المدير' }}</div>
                                    <div class="text-xs text-[#526575] truncate max-w-[165px] mt-0.5" title="{{ $site->business_type_name }}">{{ $site->business_type_name }}</div>
                                </td>

                                <!-- Quick Theme Switch -->
                                <td class="py-3 px-3">
                                    <select aria-label="تبديل قالب {{ $site->business_name }}"
                                            data-switch-url="{{ route('sites.switch-theme', [$site->id, 'PLACEHOLDER']) }}"
                                            onchange="switchAdminSiteTheme(this)"
                                            class="h-8 text-[13px] bg-white border border-[#cfd9e3] text-[#0f2537] px-2 rounded-lg w-[142px]">
                                        @foreach($themes as $tKey => $tVal)
                                            <option value="{{ $tKey }}" {{ $site->theme == $tKey ? 'selected' : '' }}>
                                                {{ $tVal['style_name'] ?? $tVal['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <!-- Tabular Views / Leads -->
                                <td class="py-3 px-3 text-left whitespace-nowrap">
                                    <div class="tabular-nums text-[13px]">
                                        <span class="font-semibold text-[#0f2537]" title="إجمالي الزيارات">{{ number_format($site->views_count ?? 0) }}</span>
                                        <span class="text-[#526575] mx-0.5">/</span>
                                        <span class="font-semibold {{ ($site->leads_count ?? 0) > 0 ? 'text-[#1f6fa8]' : 'text-[#526575]' }}" title="إجمالي الطلبات">{{ number_format($site->leads_count ?? 0) }}</span>
                                    </div>
                                </td>

                                <!-- Status Badge + Quick Toggle -->
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $sub['bg'] }}">
                                            {{ $sub['label'] }}
                                        </span>
                                        <form action="{{ route('sites.toggle-status', $site->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="text-[11px] font-medium px-2 py-0.5 rounded-md border border-[#e3e9f0] bg-[#f7f9fc] hover:bg-[#eef6fc] text-[#4a6070] hover:text-[#0f2537] transition"
                                                    title="{{ $site->isSuspended() ? 'تفعيل الموقع' : 'تجميد الموقع مؤقتاً' }}">
                                                {{ $site->isSuspended() ? 'تفعيل' : 'تجميد' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="py-3 px-4 text-left whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.sites.show', $site->id) }}" class="inline-flex items-center gap-1 px-2.5 h-7 rounded-md bg-[#0f2537] hover:bg-[#1f6fa8] text-white text-[13px] font-semibold transition" title="غرفة تحكم المتجر">
                                            <span>إدارة</span>
                                        </a>
                                        <a href="{{ route('sites.show', $site->slug) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 h-7 rounded-md bg-white border border-[#cfd9e3] hover:bg-[#f7f9fc] text-[#0f2537] text-[13px] font-medium transition" title="زيارة الموقع">
                                            <span>معاينة</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-[#526575]"></i>
                                        </a>
                                        <a href="{{ route('sites.edit', $site->id) }}" class="w-7 h-7 inline-flex items-center justify-center text-[#4a6070] hover:text-[#0f2537] hover:bg-[#eff4f9] rounded-md transition" title="تعديل بيانات الموقع" aria-label="تعديل">
                                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                                        </a>
                                        <form action="{{ route('sites.destroy', $site->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmAdminAction(this.closest('form'), 'حذف الموقع نهائياً', 'هل أنت متأكد من حذف موقع «{{ addslashes($site->business_name) }}» وكل بياناته؟')" class="w-7 h-7 inline-flex items-center justify-center text-[#4a6070] hover:text-[#c4242a] hover:bg-[#ffedea] rounded-md transition" title="حذف الموقع" aria-label="حذف">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- VIEW 2: CLEAN CARDS GRID -->
        <div id="adminSitesGridView" class="hidden grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($sites as $site)
                @php
                    $themeInfo = $themes[$site->theme] ?? [
                        'name' => $site->theme,
                        'category' => 'عام',
                        'primary_color' => $site->primary_color ?? '#0f2537'
                    ];
                    $sub = $site->subscription_info;
                @endphp
                <div class="bg-white rounded-xl border border-[#e3e9f0] hover:border-[#cfd9e3] transition flex flex-col justify-between overflow-hidden">
                    <div class="h-1 w-full" style="background-color: {{ $site->primary_color ?? $themeInfo['primary_color'] }}"></div>

                    <div class="p-4 border-b border-[#eff3f8] flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.sites.show', $site->id) }}" class="font-bold text-[#0f2537] hover:text-[#1f6fa8] text-sm truncate block transition" title="{{ $site->business_name }}">
                                {{ $site->business_name }}
                            </a>
                            <div class="flex items-center gap-1.5 mt-1">
                                <span class="text-xs font-mono text-[#526575] dir-ltr truncate">{{ $site->display_url }}</span>
                            </div>
                            @if($site->custom_domain)
                                <div class="text-xs font-mono text-[#157f4b] dir-ltr font-semibold mt-0.5">
                                    {{ $site->custom_domain }}
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col items-end gap-1.5 shrink-0">
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $sub['bg'] }}">
                                {{ $sub['label'] }}
                            </span>
                            <form action="{{ route('sites.toggle-status', $site->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-[11px] font-medium px-2 py-0.5 rounded-md border border-[#e3e9f0] bg-[#f7f9fc] hover:bg-[#eef6fc] text-[#4a6070] transition">
                                    {{ $site->isSuspended() ? 'تفعيل' : 'تجميد' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3 text-xs">
                        <p class="text-[#4a6070] line-clamp-2 leading-relaxed">
                            {{ $site->tagline ?? $site->hero_description ?? 'موقع تعريفي متكامل مع دعم واتساب ومعلومات التواصل.' }}
                        </p>

                        <div class="space-y-2 pt-3 border-t border-[#eff3f8]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#526575]">المالك</span>
                                <span class="font-semibold text-[#0f2537] truncate">{{ $site->owner->name ?? 'المدير' }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#526575]">النشاط</span>
                                <span class="font-semibold text-[#0f2537] truncate max-w-[180px]">{{ $site->business_type_name }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#526575]">الزيارات / الطلبات</span>
                                <span class="font-semibold text-[#0f2537] tabular-nums">{{ number_format($site->views_count ?? 0) }} / {{ number_format($site->leads_count ?? 0) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 bg-[#f7f9fc] border-t border-[#e3e9f0] space-y-2">
                        <form action="{{ route('sites.switch-theme', [$site->id, 'PLACEHOLDER']) }}" method="POST">
                            @csrf
                            <select onchange="if(this.value){ this.form.action = this.form.action.replace('PLACEHOLDER', this.value); this.form.submit(); }" class="w-full h-8 text-xs bg-white border border-[#cfd9e3] text-[#0f2537] px-2.5 rounded-lg">
                                @foreach($themes as $tKey => $tVal)
                                    <option value="{{ $tKey }}" {{ $site->theme == $tKey ? 'selected' : '' }}>
                                        القالب: {{ $tVal['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('admin.sites.show', $site->id) }}" class="inline-flex items-center gap-1.5 bg-[#0f2537] hover:bg-[#1f6fa8] text-white text-xs font-semibold px-3 h-8 rounded-lg transition whitespace-nowrap">
                                <i class="fa-solid fa-sliders text-[11px]"></i>
                                <span>إدارة المتجر</span>
                            </a>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('sites.show', $site->slug) }}" target="_blank" class="px-2.5 h-8 inline-flex items-center text-xs font-medium text-[#0f2537] bg-white border border-[#cfd9e3] hover:bg-[#eef6fc] rounded-lg transition">
                                    معاينة
                                </a>
                                <a href="{{ route('sites.edit', $site->id) }}" class="px-2.5 h-8 inline-flex items-center text-xs font-medium text-[#0f2537] bg-white border border-[#cfd9e3] hover:bg-[#eef6fc] rounded-lg transition">
                                    تعديل
                                </a>
                                <form action="{{ route('sites.destroy', $site->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmAdminAction(this.closest('form'), 'حذف الموقع نهائياً', 'هل أنت متأكد من حذف موقع «{{ addslashes($site->business_name) }}»؟')" class="w-8 h-8 inline-flex items-center justify-center text-[#4a6070] hover:text-[#c4242a] bg-white border border-[#cfd9e3] hover:border-[#f5c2ba] rounded-lg transition" title="حذف الموقع" aria-label="حذف الموقع">
                                        <i class="fa-regular fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $sites->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center border border-dashed border-[#cfd9e3]">
            <div class="w-12 h-12 bg-[#eef6fc] border border-[#dceefb] text-[#1f6fa8] rounded-xl flex items-center justify-center mx-auto mb-3 text-lg">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <h3 class="text-sm font-bold text-[#0f2537]">لا توجد مواقع مطابقة للبحث</h3>
            <p class="text-xs text-[#4a6070] mt-1 max-w-sm mx-auto">لم نعثر على أي موقع يطابق شروط التصفية الحالية. يمكنك إلغاء عوامل التصفية أو إنشاء موقع جديد.</p>
            <div class="mt-4 flex items-center justify-center gap-3">
                <a href="{{ route('sites.index') }}" class="text-xs text-[#0f2537] bg-white border border-[#cfd9e3] hover:bg-[#f7f9fc] font-semibold px-4 py-2 rounded-lg transition">
                    عرض كل المواقع
                </a>
                <a href="{{ route('sites.create') }}" class="inline-flex items-center gap-1.5 bg-[#0f2537] hover:bg-[#1f6fa8] text-white font-semibold text-xs px-4 py-2 rounded-lg transition">
                    <i class="fa-solid fa-plus"></i>
                    <span>إنشاء موقع جديد</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Catalog of all Platform Themes -->
    <section id="themes-catalog" class="pt-8 border-t border-[#e3e9f0] space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-[16px] font-bold text-[#0f2537]">كتالوج الثيمات الجاهزة ({{ count($themes) }} ثيم)</h2>
                <p class="text-xs text-[#4a6070]">اختر أي ثيم للبدء مباشرة بإنشاء موقع مخصص لنشاط عميلك</p>
            </div>
            <span class="text-xs bg-[#eef6fc] text-[#0f3d5e] border border-[#dceefb] px-3 py-1 rounded-md font-semibold self-start sm:self-auto">
                محرك موحد يدعم كافة القطاعات
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($themes as $themeKey => $theme)
                <div class="bg-white rounded-xl border border-[#e3e9f0] hover:border-[#cfd9e3] transition flex flex-col justify-between overflow-hidden">
                    <div class="h-1 w-full" style="background-color: {{ $theme['primary_color'] }}"></div>
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $theme['primary_color'] }}"></span>
                                    <h3 class="font-bold text-[#0f2537] text-[13px] truncate">{{ $theme['name'] }}</h3>
                                </div>
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-[#eff4f9] text-[#4a6070] shrink-0">
                                    {{ $theme['badge'] ?? $theme['category'] }}
                                </span>
                            </div>
                            <span class="text-[11px] font-mono text-[#526575] block mb-2 dir-ltr text-right">{{ $theme['english_name'] }}</span>
                            <p class="text-[13px] text-[#4a6070] line-clamp-2 leading-relaxed">
                                {{ $theme['description'] }}
                            </p>
                            @if(!empty($theme['suitable_for']))
                                <div class="mt-3 pt-2.5 border-t border-[#eff3f8] flex flex-wrap gap-1.5">
                                    @foreach(array_slice($theme['suitable_for'], 0, 3) as $act)
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-[#f7f9fc] text-[#0f2537] border border-[#e3e9f0]">{{ $act }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-[#eff3f8]">
                            <a href="{{ route('sites.create', ['theme' => $themeKey]) }}" class="w-full h-8 inline-flex items-center justify-center gap-1.5 text-[13px] font-semibold px-3 rounded-lg bg-[#f7f9fc] hover:bg-[#0f2537] text-[#0f2537] hover:text-white border border-[#e3e9f0] transition">
                                <span>استخدم هذا الثيم</span>
                                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    function updateAdminPulse(date, views, wa, leads, cx, ay, svgW) {
        const el = document.getElementById('adminPulseReadout');
        if (el) {
            el.innerHTML = `<span class="font-mono text-[#0f2537] font-semibold">${date}</span> — <strong class="text-[#0f2537] tabular-nums">${views}</strong> زيارة &middot; <strong class="text-[#1f6fa8] tabular-nums">${wa}</strong> واتساب &middot; <strong class="text-[#157f4b] tabular-nums">${leads}</strong> طلب نموذج`;
        }
        const line = document.getElementById('adminPulseCrosshair');
        const dot = document.getElementById('adminPulseHoverDot');
        const tip = document.getElementById('adminPulseTooltip');
        const wrap = document.getElementById('adminPulseWrap');
        if (line && cx != null) {
            line.setAttribute('x1', cx);
            line.setAttribute('x2', cx);
            line.setAttribute('opacity', '0.65');
        }
        if (dot && cx != null && ay != null) {
            dot.setAttribute('cx', cx);
            dot.setAttribute('cy', ay);
            dot.setAttribute('opacity', '1');
        }
        if (tip && wrap && cx != null && svgW) {
            tip.innerHTML = `<div class="font-mono font-semibold text-[#0f2537] dir-ltr">${date}</div><div class="mt-0.5 tabular-nums"><strong class="text-[#0f2537]">${views}</strong> زيارة &middot; <strong class="text-[#1f6fa8]">${wa}</strong> واتساب &middot; <strong class="text-[#157f4b]">${leads}</strong> طلب</div>`;
            tip.classList.remove('opacity-0');
            const pct = Math.max(0.08, Math.min(0.92, cx / svgW));
            const leftPx = Math.max(4, Math.min(wrap.clientWidth - tip.offsetWidth - 4, (pct * wrap.clientWidth) - (tip.offsetWidth / 2)));
            tip.style.left = `${leftPx}px`;
        }
    }

    function resetAdminPulse() {
        const el = document.getElementById('adminPulseReadout');
        if (el) {
            el.innerHTML = `إجمالي الأسبوع: <strong class="text-[#0f2537] tabular-nums">{{ number_format($views7d ?? 0) }}</strong> زيارة و <strong class="text-[#1f6fa8] tabular-nums">{{ number_format($leads7d ?? 0) }}</strong> طلب عميل`;
        }
        document.getElementById('adminPulseCrosshair')?.setAttribute('opacity', '0');
        document.getElementById('adminPulseHoverDot')?.setAttribute('opacity', '0');
        const tip = document.getElementById('adminPulseTooltip');
        if (tip) tip.classList.add('opacity-0');
    }

    function setAdminSitesView(mode) {
        const tableEl = document.getElementById('adminSitesTableView');
        const gridEl = document.getElementById('adminSitesGridView');
        const btnTable = document.getElementById('viewBtnTable');
        const btnGrid = document.getElementById('viewBtnGrid');
        if (!tableEl || !gridEl) return;

        if (mode === 'grid') {
            tableEl.classList.add('hidden');
            gridEl.classList.remove('hidden');
            gridEl.classList.add('grid');
            btnGrid?.classList.add('bg-white', 'text-[#0f2537]');
            btnGrid?.classList.remove('text-[#4a6070]');
            btnTable?.classList.remove('bg-white', 'text-[#0f2537]');
            btnTable?.classList.add('text-[#4a6070]');
        } else {
            gridEl.classList.add('hidden');
            gridEl.classList.remove('grid');
            tableEl.classList.remove('hidden');
            btnTable?.classList.add('bg-white', 'text-[#0f2537]');
            btnTable?.classList.remove('text-[#4a6070]');
            btnGrid?.classList.remove('bg-white', 'text-[#0f2537]');
            btnGrid?.classList.add('text-[#4a6070]');
        }
        localStorage.setItem('fekrty_admin_sites_view', mode);
    }

    function copyAdminDomain(url) {
        navigator.clipboard.writeText(url).then(() => {
            if (typeof showAdminToast === 'function') showAdminToast('تم نسخ رابط الموقع بنجاح');
        });
    }

    async function switchAdminSiteTheme(selectEl) {
        const theme = selectEl.value;
        const urlTemplate = selectEl.getAttribute('data-switch-url');
        if (!theme || !urlTemplate) return;
        const url = urlTemplate.replace('PLACEHOLDER', encodeURIComponent(theme));
        selectEl.disabled = true;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();
            if (res.ok && data.success) {
                if (typeof showAdminToast === 'function') showAdminToast(data.message || 'تم تغيير القالب بنجاح');
            } else {
                if (typeof showAdminToast === 'function') showAdminToast('تعذر تغيير القالب، حاول مرة أخرى', 'error');
            }
        } catch (e) {
            if (typeof showAdminToast === 'function') showAdminToast('حدث خطأ في الاتصال أثناء تغيير القالب', 'error');
        } finally {
            selectEl.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const saved = localStorage.getItem('fekrty_admin_sites_view') || 'table';
        setAdminSitesView(saved);
    });
</script>
@endsection
