@extends('layouts.admin')

@section('title', 'إدارة المواقع والعملاء')
@section('page_title', 'المواقع المنشأة')

@section('content')
@php
    $activeCount = (int) ($activeSites ?? $totalSites);
    $suspendedCount = (int) ($suspendedSites ?? 0);
    $totalCount = max(1, (int) $totalSites);
    $activeRate = $totalSites > 0 ? round(($activeCount / $totalCount) * 100) : 0;
@endphp

<div class="space-y-6">

    <!-- Executive KPI Strip (Type-led, 28px figures, 1px dividers) -->
    <div class="bg-white border border-[#e2e8f0] rounded-2xl overflow-hidden">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x lg:divide-x-reverse divide-[#edf2f7]">
            <div class="p-5 space-y-1">
                <span class="text-xs font-semibold text-[#475b66] block">إجمالي المواقع المنشأة</span>
                <span class="text-2xl sm:text-[28px] font-extrabold text-[#103040] tabular-nums block leading-tight">{{ number_format($totalSites) }}</span>
                <span class="text-xs text-[#475b66] block">موقع مسجل بالمنصة</span>
            </div>

            <div class="p-5 space-y-1">
                <span class="text-xs font-semibold text-[#475b66] block">المواقع النشطة حالياً</span>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl sm:text-[28px] font-extrabold text-[#1f6fa8] tabular-nums leading-tight">{{ number_format($activeCount) }}</span>
                    <span class="text-xs font-semibold text-[#047857] tabular-nums">{{ $activeRate }}%</span>
                </div>
                <div class="w-full h-1.5 bg-[#e6ecf2] rounded-full overflow-hidden mt-1">
                    <div class="h-full bg-[#1f6fa8] rounded-full" style="width: {{ $activeRate }}%"></div>
                </div>
            </div>

            <div class="p-5 space-y-1">
                <span class="text-xs font-semibold text-[#475b66] block">المواقع المجمدة / المنتهية</span>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl sm:text-[28px] font-extrabold {{ ($suspendedCount + ($expiringSites ?? 0)) > 0 ? 'text-[#c25700]' : 'text-[#103040]' }} tabular-nums leading-tight">{{ number_format($suspendedCount) }}</span>
                    @if(($expiringSites ?? 0) > 0)
                        <span class="text-[11px] font-semibold px-1.5 py-0.5 rounded bg-[#fffbeb] text-[#92400e] border border-[#fde68a] tabular-nums">{{ $expiringSites }} ينتهي قريباً</span>
                    @endif
                </div>
                <span class="text-xs text-[#475b66] block">{{ $suspendedCount === 0 ? 'جميع المواقع تعمل بنشاط' : 'تحتاج مراجعة أو تفعيل' }}</span>
            </div>

            <div class="p-5 space-y-1">
                <span class="text-xs font-semibold text-[#475b66] block">تفاعل المنصة الكلي</span>
                <div class="flex items-baseline gap-2.5">
                    <span class="text-2xl sm:text-[28px] font-extrabold text-[#103040] tabular-nums leading-tight">{{ number_format($totalViews ?? 0) }}</span>
                    <span class="text-xs font-semibold text-[#1f6fa8] tabular-nums">{{ number_format($totalLeads ?? 0) }} طلب</span>
                </div>
                <div class="flex items-center justify-between text-xs text-[#475b66]">
                    <span>زيارة عبر {{ count($themes) }} ثيم</span>
                    <a href="#themes-catalog" class="font-semibold text-[#1f6fa8] hover:text-[#103040]">الثيمات &larr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 7-Day Platform Pulse Strip -->
    @if(!empty($platformDailySeries))
        @php
            $maxAdminDay = max(1, ...array_map(fn ($d) => $d['views'] + $d['whatsapp_clicks'] + $d['leads_count'], $platformDailySeries));
        @endphp
        <div class="bg-white border border-[#e2e8f0] rounded-xl p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1 shrink-0">
                <div class="flex items-center gap-2">
                    <h2 class="text-xs font-bold text-[#103040]">نبض المنصة (آخر 7 أيام)</h2>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-[#f0f4f8] text-[#103040] tabular-nums">{{ number_format($views7d ?? 0) }} زيارة</span>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-[#e0f2fe] text-[#0369a1] tabular-nums">{{ number_format($leads7d ?? 0) }} طلب</span>
                </div>
                <p class="text-[11px] text-[#475b66]">إجمالي الزيارات والتفاعلات المسجلة يومياً عبر جميع مواقع المنصة.</p>
            </div>

            <div class="flex-1 grid grid-cols-7 gap-2 items-end h-16 max-w-2xl">
                @foreach($platformDailySeries as $day)
                    @php
                        $dayTotal = $day['views'] + $day['whatsapp_clicks'] + $day['leads_count'];
                        $hPct = $dayTotal > 0 ? max(14, round(($dayTotal / $maxAdminDay) * 100)) : 8;
                    @endphp
                    <div class="group flex flex-col items-center gap-1 h-full justify-end" title="{{ $day['date'] }}: {{ $day['views'] }} زيارة، {{ $day['whatsapp_clicks'] }} واتساب، {{ $day['leads_count'] }} طلب">
                        <div class="w-full max-w-[28px] rounded-t-md transition-all {{ $dayTotal > 0 ? 'bg-[#1f6fa8] group-hover:bg-[#103040]' : 'bg-[#e6ecf2]' }}" style="height: {{ $hPct }}%"></div>
                        <span class="text-[10px] text-[#475b66] tabular-nums dir-ltr">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Search, Filter & View Switcher Toolbar -->
    <div class="bg-[#f5f7fa] border border-[#e2e8f0] rounded-xl p-3.5">
        <form action="{{ route('sites.index') }}" method="GET" class="flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-3">
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                <!-- Search input -->
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-[#475b66] text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث باسم الموقع أو الرابط أو الهاتف..." class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg pr-8 pl-3 py-2 text-[#103040] placeholder-[#475b66]">
                </div>

                <!-- Activity Filter -->
                <select name="business_type" onchange="this.form.submit()" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040]">
                    <option value="all">كل الأنشطة التجارية</option>
                    @foreach($activities ?? [] as $aKey => $aVal)
                        <option value="{{ $aKey }}" {{ request('business_type') == $aKey ? 'selected' : '' }}>
                            {{ $aVal['name'] }}
                        </option>
                    @endforeach
                </select>

                <!-- Theme Filter -->
                <select name="theme" onchange="this.form.submit()" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040]">
                    <option value="all">كل قوالب التصميم ({{ count($themes) }})</option>
                    @foreach($themes as $tKey => $tVal)
                        <option value="{{ $tKey }}" {{ request('theme') == $tKey ? 'selected' : '' }}>
                            {{ $tVal['style_name'] ?? $tVal['name'] }}
                        </option>
                    @endforeach
                </select>

                <!-- Status Filter -->
                <select name="status" onchange="this.form.submit()" class="w-full text-xs bg-white border border-[#cbd5e1] rounded-lg px-3 py-2 text-[#103040]">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>كل الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>النشطة فقط</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>المجمدة فقط</option>
                </select>
            </div>

            <div class="flex flex-wrap items-center justify-between xl:justify-end gap-2 shrink-0">
                <div class="flex items-center gap-2">
                    <button type="submit" class="bg-[#103040] hover:bg-[#1f6fa8] text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                        تطبيق التصفية
                    </button>
                    @if(request()->hasAny(['search', 'theme', 'status', 'business_type']))
                        <a href="{{ route('sites.index') }}" class="text-xs font-semibold text-[#103040] bg-white hover:bg-[#e6ecf2] px-3 py-2 rounded-lg border border-[#cbd5e1] transition">
                            إعادة تعيين
                        </a>
                    @endif
                </div>

                <!-- View Mode Toggle (Table vs Cards) -->
                <div class="inline-flex items-center bg-white border border-[#cbd5e1] rounded-lg p-0.5" role="group" aria-label="طريقة العرض">
                    <button type="button" id="viewBtnTable" onclick="setAdminSitesView('table')" class="px-2.5 py-1.5 rounded-md text-xs font-semibold transition flex items-center gap-1.5 bg-[#e6ecf2] text-[#103040]">
                        <i class="fa-solid fa-table-list"></i>
                        <span>جدول</span>
                    </button>
                    <button type="button" id="viewBtnGrid" onclick="setAdminSitesView('grid')" class="px-2.5 py-1.5 rounded-md text-xs font-semibold transition flex items-center gap-1.5 text-[#475b66] hover:text-[#103040]">
                        <i class="fa-solid fa-grip"></i>
                        <span>بطاقات</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Sites List Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-sm font-bold text-[#103040]">مواقع المنصة ({{ $sites->total() }})</h2>
            <p class="text-xs text-[#475b66]">إدارة مباشرة لروابط النطاقات، التبديل الفوري للثيمات، والتحكم في حالة كل موقع</p>
        </div>
    </div>

    @if($sites->count() > 0)
        <!-- VIEW 1: SCANNABLE EXECUTIVE TABLE (Default for fast multi-site management) -->
        <div id="adminSitesTableView" class="border border-[#e2e8f0] rounded-xl overflow-hidden bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead>
                        <tr class="border-b border-[#edf2f7] text-[#475b66] bg-[#f8fafc]">
                            <th class="py-3 px-3 font-semibold">الموقع والمالك</th>
                            <th class="py-3 px-3 font-semibold">النشاط</th>
                            <th class="py-3 px-3 font-semibold">القالب (تبديل فوري)</th>
                            <th class="py-3 px-3 font-semibold text-center">الزيارات / الطلبات</th>
                            <th class="py-3 px-3 font-semibold">الحالة</th>
                            <th class="py-3 px-3 font-semibold text-left">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#edf2f7]">
                        @foreach($sites as $site)
                            @php
                                $themeInfo = $themes[$site->theme] ?? [
                                    'name' => $site->theme,
                                    'style_name' => $site->theme,
                                    'category' => 'عام',
                                    'primary_color' => $site->primary_color ?? '#103040'
                                ];
                                $sub = $site->subscription_info;
                                $domainText = $site->display_url;
                            @endphp
                            <tr class="hover:bg-[#f8fafc] transition">
                                <td class="py-3 px-3 max-w-[260px]">
                                    <div class="flex items-center gap-2.5">
                                        @if($site->logo_url)
                                            <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="w-8 h-8 rounded-lg object-cover border border-[#e2e8f0] shrink-0 bg-white">
                                        @else
                                            <div class="w-8 h-8 rounded-lg text-white font-bold text-xs flex items-center justify-center shrink-0" style="background-color: {{ $site->primary_color ?? $themeInfo['primary_color'] }}">
                                                {{ mb_substr($site->business_name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('sites.edit', $site->id) }}" class="font-bold text-[#103040] hover:text-[#1f6fa8] block truncate max-w-[205px]" title="{{ $site->business_name }}">
                                                {{ $site->business_name }}
                                            </a>
                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                <span class="text-[11px] text-[#475b66] dir-ltr truncate max-w-[155px]">{{ $domainText }}</span>
                                                <button type="button" onclick="copyAdminDomain('{{ $site->public_url }}')" class="text-[#475b66] hover:text-[#1f6fa8] shrink-0" title="نسخ رابط الموقع" aria-label="نسخ رابط الموقع">
                                                    <i class="fa-regular fa-copy text-[11px]"></i>
                                                </button>
                                            </div>
                                            <div class="flex items-center gap-2 mt-0.5 text-[11px] text-[#475b66]">
                                                <span class="truncate max-w-[130px]">المالك: <strong class="text-[#103040] font-medium">{{ $site->owner->name ?? 'المدير' }}</strong></span>
                                                @if($site->custom_domain)
                                                    <span class="text-[#047857] dir-ltr font-semibold truncate max-w-[105px]">{{ $site->custom_domain }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3 px-3 text-[#475b66] max-w-[135px]">
                                    <span class="block truncate" title="{{ $site->business_type_name }}">{{ $site->business_type_name }}</span>
                                </td>

                                <td class="py-3 px-3">
                                    <select aria-label="تبديل قالب {{ $site->business_name }}"
                                            data-switch-url="{{ route('sites.switch-theme', [$site->id, 'PLACEHOLDER']) }}"
                                            onchange="switchAdminSiteTheme(this)"
                                            class="text-xs bg-white border border-[#cbd5e1] text-[#103040] py-1.5 px-2 rounded-lg w-[140px]">
                                        @foreach($themes as $tKey => $tVal)
                                            <option value="{{ $tKey }}" {{ $site->theme == $tKey ? 'selected' : '' }}>
                                                {{ $tVal['style_name'] ?? $tVal['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2 tabular-nums">
                                        <span class="font-bold text-[#103040]" title="إجمالي الزيارات">{{ number_format($site->views_count ?? 0) }}</span>
                                        <span class="text-[#cbd5e1]">/</span>
                                        <span class="font-semibold {{ ($site->leads_count ?? 0) > 0 ? 'text-[#1f6fa8]' : 'text-[#475b66]' }}" title="إجمالي الطلبات">{{ number_format($site->leads_count ?? 0) }}</span>
                                    </div>
                                </td>

                                <td class="py-3 px-3 whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $sub['bg'] }}">
                                            {{ $sub['label'] }}
                                        </span>
                                        <form action="{{ route('sites.toggle-status', $site->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="text-[11px] font-semibold px-2 py-0.5 rounded-md border transition {{ $site->isSuspended() ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' : 'bg-[#fffbeb] text-[#92400e] border-[#fde68a]' }}"
                                                    title="{{ $site->isSuspended() ? 'تفعيل الموقع' : 'تجميد الموقع مؤقتاً' }}">
                                                {{ $site->isSuspended() ? 'تفعيل' : 'تجميد' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>

                                <td class="py-3 px-3 text-left whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('sites.show', $site->slug) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-[#f5f7fa] border border-[#e2e8f0] hover:border-[#1f6fa8] text-[#103040] font-semibold transition" title="زيارة الموقع">
                                            <span>معاينة</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                        </a>
                                        <a href="{{ route('sites.edit', $site->id) }}" class="p-1.5 text-[#475b66] hover:text-[#103040] hover:bg-[#e6ecf2] rounded-lg transition" title="تعديل بيانات الموقع" aria-label="تعديل">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('sites.destroy', $site->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmAdminAction(this.closest('form'), 'حذف الموقع نهائياً', 'هل أنت متأكد من حذف موقع «{{ addslashes($site->business_name) }}» وكل بياناته؟')" class="p-1.5 text-[#475b66] hover:text-[#b91c1c] hover:bg-[#ffedea] rounded-lg transition" title="حذف الموقع" aria-label="حذف">
                                                <i class="fa-regular fa-trash-can"></i>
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

        <!-- VIEW 2: CLEAN CARDS GRID (Zero icon-chips, non-clipping actions) -->
        <div id="adminSitesGridView" class="hidden grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($sites as $site)
                @php
                    $themeInfo = $themes[$site->theme] ?? [
                        'name' => $site->theme,
                        'category' => 'عام',
                        'primary_color' => $site->primary_color ?? '#103040'
                    ];
                    $sub = $site->subscription_info;
                @endphp
                <div class="bg-white rounded-xl border border-[#e2e8f0] hover:border-[#cbd5e1] transition flex flex-col justify-between overflow-hidden">
                    <div class="h-1 w-full" style="background-color: {{ $site->primary_color ?? $themeInfo['primary_color'] }}"></div>

                    <!-- Card Header -->
                    <div class="p-4 border-b border-[#edf2f7] flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="font-bold text-[#103040] text-sm truncate" title="{{ $site->business_name }}">
                                {{ $site->business_name }}
                            </h3>
                            <div class="flex items-center gap-1.5 mt-1">
                                <span class="text-xs text-[#475b66] dir-ltr truncate">{{ $site->display_url }}</span>
                            </div>
                            @if($site->custom_domain)
                                <div class="text-xs text-[#047857] dir-ltr font-semibold mt-0.5">
                                    {{ $site->custom_domain }}
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col items-end gap-1.5 shrink-0">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-md border {{ $sub['bg'] }}">
                                {{ $sub['label'] }}
                            </span>
                            <form action="{{ route('sites.toggle-status', $site->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-semibold px-2 py-0.5 rounded-md border transition {{ $site->isSuspended() ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' : 'bg-[#fffbeb] text-[#92400e] border-[#fde68a]' }}">
                                    {{ $site->isSuspended() ? 'تفعيل' : 'تجميد' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3 text-xs">
                        <p class="text-[#475b66] line-clamp-2 leading-relaxed">
                            {{ $site->tagline ?? $site->hero_description ?? 'موقع تعريفي متكامل مع دعم واتساب ومعلومات التواصل.' }}
                        </p>

                        <div class="space-y-2 pt-3 border-t border-[#edf2f7]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#475b66]">المالك:</span>
                                <span class="font-semibold text-[#103040] truncate">{{ $site->owner->name ?? 'المدير' }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#475b66]">النشاط:</span>
                                <span class="font-semibold text-[#103040] truncate max-w-[180px]">{{ $site->business_type_name }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#475b66]">القالب:</span>
                                <span class="font-semibold text-[#103040] inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full inline-block" style="background-color: {{ $themeInfo['primary_color'] }}"></span>
                                    <span>{{ $themeInfo['style_name'] ?? $themeInfo['name'] }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer Actions (Cleanly spaced, never overflows) -->
                    <div class="p-3 bg-[#f5f7fa] border-t border-[#e2e8f0] space-y-2">
                        <form action="{{ route('sites.switch-theme', [$site->id, 'PLACEHOLDER']) }}" method="POST">
                            @csrf
                            <select onchange="if(this.value){ this.form.action = this.form.action.replace('PLACEHOLDER', this.value); this.form.submit(); }" class="w-full text-xs bg-white border border-[#cbd5e1] text-[#103040] py-1.5 px-2.5 rounded-lg">
                                @foreach($themes as $tKey => $tVal)
                                    <option value="{{ $tKey }}" {{ $site->theme == $tKey ? 'selected' : '' }}>
                                        القالب: {{ $tVal['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('sites.show', $site->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-[#103040] hover:bg-[#1f6fa8] text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition whitespace-nowrap">
                                <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                                <span>زيارة الموقع</span>
                            </a>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('sites.edit', $site->id) }}" class="px-2.5 py-1.5 text-xs font-semibold text-[#103040] bg-white border border-[#cbd5e1] hover:bg-[#e6ecf2] rounded-lg transition">
                                    تعديل
                                </a>
                                <form action="{{ route('sites.destroy', $site->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmAdminAction(this.closest('form'), 'حذف الموقع نهائياً', 'هل أنت متأكد من حذف موقع «{{ addslashes($site->business_name) }}»؟')" class="p-1.5 text-[#475b66] hover:text-[#b91c1c] bg-white border border-[#cbd5e1] hover:border-[#f5c2ba] rounded-lg transition" title="حذف الموقع" aria-label="حذف الموقع">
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
        <div class="bg-[#f5f7fa] rounded-xl p-12 text-center border border-dashed border-[#cbd5e1]">
            <div class="w-12 h-12 bg-white border border-[#e2e8f0] text-[#475b66] rounded-xl flex items-center justify-center mx-auto mb-3 text-lg">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <h3 class="text-sm font-bold text-[#103040]">لا توجد مواقع مطابقة للبحث</h3>
            <p class="text-xs text-[#475b66] mt-1 max-w-sm mx-auto">لم نعثر على أي موقع يطابق شروط التصفية الحالية. يمكنك إلغاء عوامل التصفية أو إنشاء موقع جديد.</p>
            <div class="mt-4 flex items-center justify-center gap-3">
                <a href="{{ route('sites.index') }}" class="text-xs text-[#103040] bg-white border border-[#cbd5e1] hover:bg-[#e6ecf2] font-semibold px-4 py-2 rounded-lg transition">
                    عرض كل المواقع
                </a>
                <a href="{{ route('sites.create') }}" class="inline-flex items-center gap-1.5 bg-[#103040] hover:bg-[#1f6fa8] text-white font-semibold text-xs px-4 py-2 rounded-lg transition">
                    <i class="fa-solid fa-plus"></i>
                    <span>إنشاء موقع جديد</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Catalog of all Platform Themes (Zero icon-chips, clean top color stripe) -->
    <div id="themes-catalog" class="pt-6 border-t border-[#edf2f7] space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold text-[#103040]">كتالوج الثيمات الجاهزة ({{ count($themes) }} ثيم)</h2>
                <p class="text-xs text-[#475b66]">اختر أي ثيم للبدء مباشرة بإنشاء موقع مخصص لنشاط عميلك</p>
            </div>
            <span class="text-xs bg-[#f0f4f8] text-[#103040] px-3 py-1 rounded-md font-semibold self-start sm:self-auto">
                محرك موحد يدعم كافة القطاعات
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($themes as $themeKey => $theme)
                <div class="bg-white rounded-xl border border-[#e2e8f0] hover:border-[#cbd5e1] transition flex flex-col justify-between overflow-hidden">
                    <div class="h-1 w-full" style="background-color: {{ $theme['primary_color'] }}"></div>
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $theme['primary_color'] }}"></span>
                                    <h3 class="font-bold text-[#103040] text-xs truncate">{{ $theme['name'] }}</h3>
                                </div>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-[#f0f4f8] text-[#475b66] shrink-0">
                                    {{ $theme['badge'] ?? $theme['category'] }}
                                </span>
                            </div>
                            <span class="text-xs text-[#475b66] block mb-2 dir-ltr text-right">{{ $theme['english_name'] }}</span>
                            <p class="text-xs text-[#475b66] line-clamp-2 leading-relaxed">
                                {{ $theme['description'] }}
                            </p>
                            @if(!empty($theme['suitable_for']))
                                <div class="mt-3 pt-2.5 border-t border-[#edf2f7] flex flex-wrap gap-1.5">
                                    @foreach(array_slice($theme['suitable_for'], 0, 3) as $act)
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-[#f5f7fa] text-[#103040] border border-[#e2e8f0]">{{ $act }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-[#edf2f7]">
                            <a href="{{ route('sites.create', ['theme' => $themeKey]) }}" class="w-full inline-flex items-center justify-center gap-1.5 text-xs font-semibold py-2 px-3 rounded-lg bg-[#f5f7fa] hover:bg-[#103040] text-[#103040] hover:text-white border border-[#e2e8f0] transition">
                                <span>استخدم هذا الثيم</span>
                                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
            btnGrid?.classList.add('bg-[#e6ecf2]', 'text-[#103040]');
            btnGrid?.classList.remove('text-[#475b66]');
            btnTable?.classList.remove('bg-[#e6ecf2]', 'text-[#103040]');
            btnTable?.classList.add('text-[#475b66]');
        } else {
            gridEl.classList.add('hidden');
            gridEl.classList.remove('grid');
            tableEl.classList.remove('hidden');
            btnTable?.classList.add('bg-[#e6ecf2]', 'text-[#103040]');
            btnTable?.classList.remove('text-[#475b66]');
            btnGrid?.classList.remove('bg-[#e6ecf2]', 'text-[#103040]');
            btnGrid?.classList.add('text-[#475b66]');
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
