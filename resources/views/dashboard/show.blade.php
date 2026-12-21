@extends('layouts.admin')

@section('title', 'إدارة متجر: ' . $site->business_name)
@section('page_title', 'غرفة تحكم المتجر: ' . $site->business_name)
@section('page_subtitle')
    {{ $site->business_type_name }} &middot; قالب {{ $themes[$site->theme]['style_name'] ?? $themes[$site->theme]['name'] ?? $site->theme }}
@endsection

@section('breadcrumbs')
    <a href="{{ route('sites.index') }}" class="hover:text-[#0f2537] transition">المواقع المنشأة</a>
    <i class="fa-solid fa-chevron-left text-[9px] text-[#526575]"></i>
    <span class="text-[#0f2537] font-semibold truncate max-w-[220px]">{{ $site->business_name }}</span>
@endsection

@section('header_actions')
    <a href="{{ route('sites.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-[#4a6070] hover:text-[#0f2537] bg-white border border-[#cfd9e3] px-3 h-9 rounded-lg transition">
        <i class="fa-solid fa-arrow-right text-[11px]"></i>
        <span>كل المواقع</span>
    </a>
    <a href="{{ route('sites.show', $site->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#39176E] bg-[#EFE4FF]/65 border border-[#E2CEFF] hover:bg-[#EFE4FF] px-3.5 h-9 rounded-xl transition">
        <span>زيارة المتجر</span>
        <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
    </a>
    <a href="{{ route('sites.edit', $site->id) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#01003A] bg-white border border-[#D4DFEC] hover:border-[#39176E] px-3.5 h-9 rounded-xl transition">
        <i class="fa-solid fa-pen-to-square text-[11px] text-[#51627A]"></i>
        <span>تعديل البيانات</span>
    </a>
    @if($site->owner && $site->owner->is_active)
        <form action="{{ route('admin.sites.impersonate', $site->id) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 bg-[#FD6903] hover:bg-[#E55D00] text-white text-xs font-bold px-4 h-9 rounded-xl shadow-xs transition">
                <i class="fa-solid fa-user-secret text-[11px]"></i>
                <span>الدخول كالتاجر</span>
            </button>
        </form>
    @endif
@endsection

@section('content')
@php
    $themeInfo = $themes[$site->theme] ?? ['name' => $site->theme, 'style_name' => $site->theme, 'primary_color' => '#103040'];
    $sub = $site->subscription_info;
    $maxBar = max(1, ...array_map(fn($d) => max($d['views'], $d['leads'] * 5), $dailySeries));
@endphp

<div class="space-y-6">
    <!-- Top Store Summary & Quick Actions -->
    <div class="bg-white border border-[#E4EEF0] rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-[0_12px_32px_-22px_rgba(1,0,58,0.14)]">
        <div class="flex items-start gap-3.5 min-w-0">
            <div class="w-12 h-12 rounded-xl border border-[#e3e9f0] bg-[#f7f9fc] flex items-center justify-center shrink-0 overflow-hidden">
                @if($site->logo_url)
                    <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                @else
                    <i class="fa-solid fa-store text-lg" style="color: {{ $site->primary_color ?? $themeInfo['primary_color'] }}"></i>
                @endif
            </div>
            <div class="min-w-0 space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-bold text-[#0f2537] truncate">{{ $site->business_name }}</h2>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $sub['bg'] }}">
                        {{ $sub['label'] }}
                    </span>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $site->is_published ? 'bg-[#eef6fc] text-[#0f3d5e] border-[#dceefb]' : 'bg-[#eff4f9] text-[#4a6070] border-[#e3e9f0]' }}">
                        {{ $site->is_published ? 'منشور للعموم' : 'مسودة مخفية' }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#4a6070]">
                    <span class="dir-ltr font-mono text-[#1f6fa8]">{{ $site->display_url }}</span>
                    @if($site->custom_domain)
                        <span class="dir-ltr font-mono text-[#157f4b]">
                            {{ $site->custom_domain }} (دومين خاص)
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <!-- Quick Theme Switch -->
            <form action="{{ route('sites.switch-theme', [$site->id, 'PLACEHOLDER']) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="stay" value="1">
                <select onchange="if(this.value){ this.form.action = this.form.action.replace('PLACEHOLDER', this.value); this.form.submit(); }" aria-label="تغيير قالب المتجر" class="h-9 text-xs bg-white border border-[#cfd9e3] text-[#0f2537] font-semibold px-3 rounded-lg">
                    @foreach($themes as $tKey => $tVal)
                        <option value="{{ $tKey }}" {{ $site->theme === $tKey ? 'selected' : '' }}>
                            القالب: {{ $tVal['name'] }}
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Clone Site -->
            <form action="{{ route('admin.sites.clone', $site->id) }}" method="POST" class="inline">
                @csrf
                <button type="button" onclick="confirmAdminAction(this.closest('form'), 'استنساخ المتجر', 'سيتم إنشاء نسخة كاملة من «{{ addslashes($site->business_name) }}» مع جميع المنتجات والصفحات. هل تريد المتابعة؟')" class="h-9 inline-flex items-center gap-1.5 text-xs font-semibold text-[#0f2537] bg-white border border-[#cfd9e3] hover:border-[#1f6fa8] px-3 rounded-lg transition">
                    <i class="fa-regular fa-clone"></i>
                    <span>استنساخ المتجر</span>
                </button>
            </form>

            <!-- Toggle Suspension -->
            <form action="{{ route('sites.toggle-status', $site->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="h-9 inline-flex items-center gap-1.5 text-xs font-semibold px-3 rounded-lg border transition {{ $site->isSuspended() ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' : 'bg-[#fffbeb] text-[#92400e] border-[#fde68a]' }}">
                    <i class="fa-solid {{ $site->isSuspended() ? 'fa-play' : 'fa-pause' }}"></i>
                    <span>{{ $site->isSuspended() ? 'إلغاء التجميد' : 'تجميد سريع' }}</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Store Health KPIs (Unified divided strip) -->
    <div class="bg-white border border-[#e3e9f0] rounded-xl overflow-hidden">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x lg:divide-x-reverse divide-[#eff3f8]">
            <div class="p-5">
                <span class="text-xs font-medium text-[#4a6070]">إجمالي المشاهدات</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-[26px] font-bold text-[#0f2537] tabular-nums leading-none">{{ number_format($site->views_count) }}</span>
                    <span class="text-xs font-semibold text-[#1f6fa8] tabular-nums">آخر 7 أيام: {{ $views7d }}</span>
                </div>
            </div>
            <div class="p-5">
                <span class="text-xs font-medium text-[#4a6070]">نقرات واتساب</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-[26px] font-bold text-[#0f2537] tabular-nums leading-none">{{ number_format($site->whatsapp_clicks) }}</span>
                    <span class="text-xs font-semibold text-[#157f4b] tabular-nums">آخر 7 أيام: {{ $whatsapp7d }}</span>
                </div>
            </div>
            <div class="p-5">
                <span class="text-xs font-medium text-[#4a6070]">طلبات العملاء</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-[26px] font-bold text-[#0f2537] tabular-nums leading-none">{{ number_format($site->leads_count) }}</span>
                    <span class="text-xs font-semibold text-[#1f6fa8] tabular-nums">آخر 7 أيام: {{ $leads7d }}</span>
                </div>
            </div>
            <div class="p-5">
                <span class="text-xs font-medium text-[#4a6070]">المحتوى المنشور</span>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-[26px] font-bold text-[#0f2537] tabular-nums leading-none">{{ $site->products_count }}</span>
                    <span class="text-xs font-medium text-[#526575] tabular-nums">منتج &middot; {{ $site->pages_count }} صفحة</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 7-Day Store Telemetry Pulse -->
    <div class="bg-white border border-[#e3e9f0] rounded-xl p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h3 class="text-sm font-bold text-[#0f2537]">نبض أداء المتجر خلال آخر 7 أيام</h3>
                <p class="text-xs text-[#4a6070]">توزيع المشاهدات اليومية واستفسارات العملاء المسجلة لهذا المتجر</p>
            </div>
            <div class="flex items-center gap-4 text-xs text-[#4a6070]">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#1f6fa8]"></span>المشاهدات</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#0f2537]"></span>الطلبات</span>
            </div>
        </div>
        <div class="grid grid-cols-7 gap-2 sm:gap-3 items-end h-28 pt-2">
            @foreach($dailySeries as $point)
                @php
                    $vHeight = max(6, (int) round(($point['views'] / $maxBar) * 100));
                    $lHeight = $point['leads'] > 0 ? max(10, (int) round((($point['leads'] * 5) / $maxBar) * 100)) : 4;
                @endphp
                <div class="flex flex-col items-center gap-1.5 h-full justify-end">
                    <div class="w-full flex items-end justify-center gap-1 h-20">
                        <div class="w-2.5 sm:w-3.5 bg-[#1f6fa8] rounded-t transition-[width]" style="height: {{ $vHeight }}%" title="المشاهدات: {{ $point['views'] }}"></div>
                        <div class="w-2 sm:w-2.5 bg-[#0f2537] rounded-t transition-[width]" style="height: {{ $lHeight }}%" title="الطلبات: {{ $point['leads'] }}"></div>
                    </div>
                    <span class="text-[11px] font-medium text-[#526575] dir-ltr tabular-nums">{{ $point['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Phase 2: Orders & UTM Traffic Analytics Snapshot -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white border border-[#E4EEF0] rounded-2xl p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#01003A]">مصادر الزيارات (آخر 30 يوماً)</h3>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#EFE4FF] text-[#39176E] tabular-nums">تحليل UTM</span>
            </div>
            @if(isset($trafficSummary) && $trafficSummary->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($trafficSummary as $row)
                        @php $meta = \App\Models\SiteTrafficSource::sourceMeta($row->source); @endphp
                        <div class="flex items-center justify-between p-3 rounded-xl border border-[#EFF3F8] bg-[#F6F9FF]/60 text-xs">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border font-bold {{ $meta['badge'] }}">
                                <i class="{{ $meta['icon'] }} text-[10px]"></i>
                                <span>{{ $meta['label'] }}</span>
                            </span>
                            <div class="text-left tabular-nums">
                                <strong class="text-[#01003A] block">{{ number_format((int) $row->total_visits) }} زيارة</strong>
                                <span class="text-[11px] text-[#51627A]">{{ (int) $row->total_orders }} طلب &middot; {{ (int) $row->total_leads }} استفسار</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-[#51627A] py-3">لم يتم رصد زيارات بمصادر UTM لهذا المتجر خلال آخر 30 يوماً.</p>
            @endif
        </div>
        <div class="lg:col-span-4 bg-white border border-[#E4EEF0] rounded-2xl p-5 flex flex-col justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-[#01003A]">مبيعات السلة الذكية</h3>
                <p class="text-xs text-[#51627A] mt-0.5">طلبات السلة المسجلة لهذا المتجر</p>
            </div>
            <div class="p-4 rounded-xl bg-gradient-to-l from-[#39176E] to-[#01003A] text-white flex items-center justify-between">
                <div>
                    <span class="text-[11px] text-white/75 block">إجمالي المبيعات</span>
                    <strong class="text-xl font-extrabold tabular-nums">{{ number_format($ordersRevenue ?? 0, 0) }} {{ $site->effective_commerce['currency'] ?? 'ر.س' }}</strong>
                </div>
                <div class="text-left">
                    <span class="text-[11px] text-white/75 block">الطلبات</span>
                    <strong class="text-xl font-extrabold text-[#FD6903] tabular-nums">{{ number_format($site->orders_count ?? 0) }}</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Split: Admin Controls Form vs Store Moderation Overview -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Left (7 cols in RTL right side): Governance, Owner & Security Controls -->
        <div class="xl:col-span-7 bg-white border border-[#e3e9f0] rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-[#eff3f8] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#0f2537]">الضوابط الإدارية والصلاحيات الأمنية</h3>
                    <p class="text-xs text-[#4a6070]">حقول حصرية للإدارة العليا لا تظهر في لوحة التاجر</p>
                </div>
                <span class="text-[11px] font-mono font-semibold px-2.5 py-1 rounded-md bg-[#eef6fc] border border-[#dceefb] text-[#0f3d5e]">
                    ID #{{ $site->id }}
                </span>
            </div>

            <form action="{{ route('admin.sites.controls', $site->id) }}" method="POST" class="p-5 space-y-5">
                @csrf

                <!-- Owner & Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="ownerSelect" class="block text-xs font-semibold text-[#0f2537] mb-1.5">المالك (حساب التاجر)</label>
                        <select id="ownerSelect" name="user_id" class="w-full h-9 text-xs bg-white border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
                            <option value="">بدون مالك محدد (تحت إدارة المنصة)</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ (int) old('user_id', $site->user_id) === (int) $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} ({{ $u->email }}){{ !$u->is_active ? ' — معطل' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-[#526575] mt-1">يمكنك نقل ملكية المتجر لأي حساب تاجر مسجل.</p>
                    </div>

                    <div>
                        <label for="statusSelect" class="block text-xs font-semibold text-[#0f2537] mb-1.5">حالة التشغيل والاشتراك</label>
                        <select id="statusSelect" name="subscription_status" class="w-full h-9 text-xs bg-white border border-[#cfd9e3] rounded-lg px-3 text-[#0f2537]">
                            <option value="active" {{ old('subscription_status', $site->subscription_status) === 'active' ? 'selected' : '' }}>نشط (يعمل بالكامل)</option>
                            <option value="suspended" {{ old('subscription_status', $site->subscription_status) === 'suspended' ? 'selected' : '' }}>مجمد مؤقتاً (شاشة توقف)</option>
                            <option value="expired" {{ old('subscription_status', $site->subscription_status) === 'expired' ? 'selected' : '' }}>منتهي الصلاحية (شاشة توقف)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="suspensionReason" class="block text-xs font-semibold text-[#0f2537] mb-1.5">سبب التوقف / رسالة شاشة التجميد (إن وجد)</label>
                    <input id="suspensionReason" type="text" name="suspension_reason" value="{{ old('suspension_reason', $site->suspension_reason) }}" placeholder="مثال: المتجر متوقف مؤقتاً للمراجعة أو التجديد" class="w-full h-9 text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg px-3.5 text-[#0f2537]">
                </div>

                <!-- Security & Feature Permissions -->
                <div class="pt-3 border-t border-[#eff3f8] space-y-2.5">
                    <h4 class="text-xs font-bold text-[#0f2537]">صلاحيات الكود المخصص والظهور</h4>

                    <label class="flex items-start gap-3 p-3 rounded-lg bg-[#f7f9fc] border border-[#e3e9f0] cursor-pointer hover:border-[#cfd9e3] transition">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $site->is_published) ? 'checked' : '' }} class="mt-0.5 rounded border-[#cfd9e3] text-[#1f6fa8]">
                        <div class="text-xs">
                            <span class="font-semibold text-[#0f2537] block">نشر المتجر وإتاحته للزوار</span>
                            <span class="text-[#4a6070]">إلغاء التحديد يحوّل المتجر لوضع المسودة (لا يراه سوى التاجر والإدارة).</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3 rounded-lg bg-[#f7f9fc] border border-[#e3e9f0] cursor-pointer hover:border-[#cfd9e3] transition">
                        <input type="checkbox" name="allow_custom_css" value="1" {{ old('allow_custom_css', $site->allow_custom_css ?? true) ? 'checked' : '' }} class="mt-0.5 rounded border-[#cfd9e3] text-[#1f6fa8]">
                        <div class="text-xs">
                            <span class="font-semibold text-[#0f2537] block">السماح بتخصيص CSS في المحرر</span>
                            <span class="text-[#4a6070]">يُمكّن التاجر من إضافة تنسيقات CSS مخصصة لمتجره.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3 rounded-lg bg-[#fffbeb] border border-[#fde68a] cursor-pointer">
                        <input type="checkbox" name="allow_custom_js" value="1" {{ old('allow_custom_js', $site->allow_custom_js ?? false) ? 'checked' : '' }} class="mt-0.5 rounded border-[#cfd9e3] text-[#92400e]">
                        <div class="text-xs">
                            <span class="font-semibold text-[#92400e] block">السماح بتشغيل JavaScript مخصص (حساس أمنياً)</span>
                            <span class="text-[#78350f]">مقفل افتراضياً للحماية. فعّله فقط للمتاجر الموثوقة لإضافة أكواد تتبع أو برمجيات خاصة.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3 rounded-lg bg-[#f7f9fc] border border-[#e3e9f0] cursor-pointer hover:border-[#cfd9e3] transition">
                        <input type="checkbox" name="hide_platform_branding" value="1" {{ old('hide_platform_branding', $site->hide_platform_branding ?? false) ? 'checked' : '' }} class="mt-0.5 rounded border-[#cfd9e3] text-[#1f6fa8]">
                        <div class="text-xs">
                            <span class="font-semibold text-[#0f2537] block">إخفاء علامة «مدعوم من رفاق» (White-label)</span>
                            <span class="text-[#4a6070]">إزالة شارة المنصة من تذييل المتجر العام.</span>
                        </div>
                    </label>
                </div>

                <!-- Internal Admin Notes -->
                <div class="pt-3 border-t border-[#eff3f8]">
                    <label for="adminNotes" class="block text-xs font-semibold text-[#0f2537] mb-1.5">ملاحظات الإدارة الداخلية (سرية — لا يراها التاجر)</label>
                    <textarea id="adminNotes" name="admin_notes" rows="4" placeholder="سجل هنا ملاحظات الدعم الفني، تفاصيل الاتفاق مع العميل، أو تنبيهات المراجعة..." class="w-full text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg px-3.5 py-2.5 text-[#0f2537]">{{ old('admin_notes', $site->admin_notes) }}</textarea>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <span class="text-xs text-[#526575] tabular-nums">تاريخ الإنشاء: {{ $site->created_at?->format('Y/m/d H:i') }}</span>
                    <button type="submit" class="inline-flex items-center gap-2 bg-[#0f2537] hover:bg-[#1f6fa8] text-white text-xs font-semibold px-5 h-9 rounded-lg transition">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>حفظ الضوابط الإدارية</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right (5 cols in RTL left side): Read-Only Moderation Overview -->
        <div class="xl:col-span-5 space-y-5">
            <!-- Owner Snapshot -->
            <div class="bg-white border border-[#e3e9f0] rounded-xl p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold text-[#0f2537]">ملخص صاحب المتجر</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-[#1f6fa8] hover:underline">دليل التجار</a>
                </div>
                @if($site->owner)
                    <div class="flex items-center justify-between gap-3 p-3 rounded-lg bg-[#f7f9fc] border border-[#e3e9f0]">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-[#0f2537] truncate">{{ $site->owner->name }}</div>
                            <div class="text-[11px] text-[#4a6070] dir-ltr truncate text-right font-mono">{{ $site->owner->email }}</div>
                            @if($site->owner->phone)
                                <div class="text-[11px] text-[#526575] dir-ltr text-right font-mono">{{ $site->owner->phone }}</div>
                            @endif
                        </div>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border {{ $site->owner->is_active ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' : 'bg-[#ffedea] text-[#831c1e] border-[#f5c2ba]' }}">
                            {{ $site->owner->is_active ? 'حساب نشط' : 'حساب معطل' }}
                        </span>
                    </div>
                @else
                    <div class="text-xs text-[#4a6070] bg-[#f7f9fc] border border-dashed border-[#cfd9e3] rounded-lg p-3">
                        لا يوجد مالك مربوط بهذا المتجر حتى الآن. اختر مالكاً من القائمة لإتاحة لوحة التاجر له.
                    </div>
                @endif
            </div>

            <!-- Recent Leads (Read-Only Moderation) -->
            <div class="bg-white border border-[#e3e9f0] rounded-xl overflow-hidden">
                <div class="px-4 py-3 border-b border-[#eff3f8] flex items-center justify-between">
                    <h3 class="text-xs font-bold text-[#0f2537]">أحدث طلبات العملاء ({{ $site->leads_count }})</h3>
                    <span class="text-[11px] text-[#526575]">عرض للمراجعة فقط</span>
                </div>
                @if($site->leads->count() > 0)
                    <div class="divide-y divide-[#eff3f8] max-h-64 overflow-y-auto">
                        @foreach($site->leads as $lead)
                            <div class="p-3 flex items-start justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="font-semibold text-[#0f2537] truncate">{{ $lead->customer_name ?? $lead->name ?? 'عميل' }}</div>
                                    <div class="text-[11px] text-[#526575] dir-ltr text-right font-mono">{{ $lead->customer_phone ?? $lead->phone ?? '—' }}</div>
                                    @if(!empty($lead->message))
                                        <p class="text-[11px] text-[#4a6070] line-clamp-1 mt-0.5">{{ $lead->message }}</p>
                                    @endif
                                </div>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md border shrink-0 {{ $lead->status_badge_class }}">
                                    {{ $lead->status_label }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 text-xs text-[#526575] text-center">لا توجد استفسارات مسجلة لهذا المتجر بعد.</div>
                @endif
            </div>

            <!-- Products & Pages Overview -->
            <div class="bg-white border border-[#e3e9f0] rounded-xl overflow-hidden">
                <div class="px-4 py-3 border-b border-[#eff3f8] flex items-center justify-between">
                    <h3 class="text-xs font-bold text-[#0f2537]">المنتجات والصفحات</h3>
                    <span class="text-[11px] text-[#526575] tabular-nums">{{ $site->products_count }} منتج &middot; {{ $site->pages_count }} صفحة</span>
                </div>
                <div class="p-4 space-y-4">
                    @if($site->products->count() > 0)
                        <div class="space-y-2">
                            <span class="text-[11px] font-semibold text-[#526575] block">آخر المنتجات / الخدمات</span>
                            @foreach($site->products->take(5) as $prod)
                                <div class="flex items-center justify-between text-xs bg-[#f7f9fc] px-3 py-2 rounded-lg border border-[#e3e9f0]">
                                    <span class="font-medium text-[#0f2537] truncate">{{ $prod->name }}</span>
                                    <span class="text-[11px] text-[#4a6070] tabular-nums shrink-0">{{ $prod->price ? $prod->price . ' ر.س' : 'بدون سعر' }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-[#526575]">لا توجد منتجات مضافة حتى الآن.</p>
                    @endif

                    @if($site->pages->count() > 0)
                        <div class="pt-3 border-t border-[#eff3f8] space-y-2">
                            <span class="text-[11px] font-semibold text-[#526575] block">الصفحات المخصصة</span>
                            @foreach($site->pages as $p)
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-[#0f2537] font-medium truncate">{{ $p->title }}</span>
                                    <a href="{{ route('sites.page', [$site->slug, $p->slug]) }}" target="_blank" class="text-[11px] text-[#1f6fa8] hover:underline shrink-0">معاينة</a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
