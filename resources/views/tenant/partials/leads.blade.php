                    <!-- TAB 5: LEADS (الطلبات والعملاء) -->
                    <div id="tab-leads" class="tab-content hidden space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-bold text-[#0f2537]">سجل طلبات واستفسارات العملاء</h3>
                                <p class="text-xs text-[#4a6070]">كل عميل قام بإرسال استفسار عبر نموذج الموقع أو طلب خدمة مسجل هنا.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('tenant.leads.export') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#0f2537] bg-white border border-[#cfd9e3] hover:bg-[#f7f9fc] transition" title="تنزيل ملف إكسل متوافق">
                                    <i class="fa-solid fa-file-excel text-[#047857]"></i>
                                    <span>تصدير إلى Excel</span>
                                </a>
                                <span class="text-xs font-bold px-3 py-2 rounded-lg bg-[#eef6fc] text-[#0f2537] tabular-nums">
                                    الإجمالي: <span id="leadsVisibleCount">{{ (int) ($totalLeadsCount ?? $site->leads()->count()) }}</span>
                                </span>
                            </div>
                        </div>

                        <!-- Leads Search & Status Filter Bar (Server-side across all pages + Live Pill Counts) -->
                        @php
                            $lCounts = $leadStatusCounts ?? ['all' => (int) ($totalLeadsCount ?? 0), 'new' => (int) ($newLeadsCount ?? 0), 'contacted' => 0, 'completed' => 0, 'cancelled' => 0];
                            $activeLeadStatus = $leadStatusFilter ?? request('lead_status', 'all');
                            $activeLeadSearch = $leadSearch ?? request('lead_search', '');
                            $leadFilterTabs = [
                                'all' => 'الكل',
                                'new' => 'جديد',
                                'contacted' => 'تم التواصل',
                                'completed' => 'مكتمل',
                                'cancelled' => 'ملغي',
                            ];
                        @endphp
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-white border border-[#e3e9f0] rounded-xl p-3">
                            <div class="flex flex-wrap items-center gap-1.5" id="leadStatusFilterPills">
                                @foreach($leadFilterTabs as $stKey => $stLabel)
                                    @php
                                        $isStActive = $activeLeadStatus === $stKey;
                                        $pillUrl = route('tenant.dashboard', array_filter([
                                            'lead_status' => $stKey !== 'all' ? $stKey : null,
                                            'lead_search' => $activeLeadSearch !== '' ? $activeLeadSearch : null,
                                        ])) . '#leads';
                                    @endphp
                                    <a href="{{ $pillUrl }}"
                                       data-lead-pill="{{ $stKey }}"
                                       data-lead-label="{{ $stLabel }}"
                                       class="lead-filter-pill px-3 h-8 inline-flex items-center rounded-lg text-xs font-semibold transition tabular-nums {{ $isStActive ? 'active bg-[#0f2537] text-white' : 'bg-[#f7f9fc] border border-[#e3e9f0] text-[#4a6070] hover:text-[#0f2537]' }}">
                                        {{ $stLabel }} ({{ $lCounts[$stKey] ?? 0 }})
                                    </a>
                                @endforeach
                            </div>
                            <form action="{{ route('tenant.dashboard') }}#leads" method="GET" class="flex items-center gap-2 w-full lg:w-auto">
                                @if($activeLeadStatus !== 'all')
                                    <input type="hidden" name="lead_status" value="{{ $activeLeadStatus }}">
                                @endif
                                <div class="relative flex-1 lg:w-64">
                                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-[#526575]"></i>
                                    <input type="text" id="leadSearchInput" name="lead_search" value="{{ $activeLeadSearch }}" oninput="filterLeads()" placeholder="ابحث بالاسم أو الهاتف أو الرسالة..." class="w-full h-8 text-xs bg-[#f7f9fc] border border-[#cfd9e3] rounded-lg pr-8 pl-3 text-[#0f2537]">
                                </div>
                                <button type="submit" class="px-3.5 h-8 rounded-lg text-xs font-semibold bg-[#0f2537] hover:bg-[#1f6fa8] text-white transition shrink-0">
                                    بحث
                                </button>
                                @if($activeLeadSearch !== '' || $activeLeadStatus !== 'all')
                                    <a href="{{ route('tenant.dashboard') }}#leads" class="px-2.5 h-8 inline-flex items-center rounded-lg text-xs font-semibold bg-white border border-[#cfd9e3] text-[#4a6070] hover:text-[#0f2537] transition shrink-0" title="إلغاء التصفية">
                                        إعادة
                                    </a>
                                @endif
                            </form>
                        </div>

                        <div class="border border-[#e3e9f0] rounded-xl overflow-hidden bg-white">
                            <!-- Mobile Two-Line Lead Rows (<sm) -->
                            <div class="sm:hidden divide-y divide-[#eff3f8]" id="leadsMobileBody">
                                @forelse($leads as $lead)
                                    @php
                                        $leadMobPayload = [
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
                                    <div class="lead-row p-4 space-y-2.5"
                                         data-status="{{ $lead->status ?? 'new' }}"
                                         data-search="{{ mb_strtolower($lead->name . ' ' . $lead->phone . ' ' . ($lead->service ?? '') . ' ' . ($lead->message ?? '')) }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <span class="text-[13px] font-bold text-[#0f2537] block truncate">{{ $lead->name }}</span>
                                                <span class="text-xs text-[#4a6070] block truncate">{{ $lead->service ?? $lead->message ?? 'استفسار عام' }}</span>
                                            </div>
                                            <select name="status"
                                                    aria-label="تحديث حالة {{ $lead->name }}"
                                                    data-status-url="{{ route('tenant.leads.status', $lead->id) }}"
                                                    onchange="updateLeadStatusAjax(this)"
                                                    class="text-xs h-8 px-2 rounded-lg border border-[#cfd9e3] bg-white font-semibold text-[#0f2537] shrink-0">
                                                <option value="new" {{ ($lead->status ?? 'new') === 'new' ? 'selected' : '' }}>جديد</option>
                                                <option value="contacted" {{ ($lead->status ?? '') === 'contacted' ? 'selected' : '' }}>تم التواصل</option>
                                                <option value="completed" {{ ($lead->status ?? '') === 'completed' ? 'selected' : '' }}>مكتمل</option>
                                                <option value="cancelled" {{ ($lead->status ?? '') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                            </select>
                                        </div>
                                        <div class="flex items-center justify-between gap-2 text-xs text-[#4a6070]">
                                            <span class="font-mono dir-ltr tabular-nums">{{ $lead->phone }}</span>
                                            <div class="inline-flex items-center gap-1.5">
                                                <button type="button" onclick='openLeadDetailsModal(@json($leadMobPayload))' class="px-2.5 h-7 rounded-md text-xs font-medium text-[#0f2537] bg-[#f7f9fc] border border-[#e3e9f0]">التفاصيل</button>
                                                @if($lead->phone)
                                                    <a href="{{ $leadMobPayload['whatsapp_url'] }}" target="_blank" class="px-2.5 h-7 inline-flex items-center rounded-md text-xs font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0]">واتساب</a>
                                                @endif
                                                <form action="{{ route('tenant.leads.destroy', $lead->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف سجل العميل', 'هل أنت متأكد من حذف طلب العميل «{{ addslashes($lead->name) }}»؟')" class="p-1.5 text-[#4a6070] hover:text-[#b91c1c] rounded-md" aria-label="حذف الطلب">
                                                        <i class="fa-regular fa-trash-can text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-10 text-center text-[13px] text-[#4a6070]">لا توجد طلبات عملاء حتى الآن.</div>
                                @endforelse
                            </div>

                            <!-- Desktop Table (sm+) -->
                            <div class="hidden sm:block overflow-x-auto">
                                <table class="w-full text-right text-[13px] border-collapse">
                                    <thead>
                                        <tr class="border-b border-[#e3e9f0] text-xs text-[#4a6070]">
                                            <th class="py-3 px-4 font-medium">اسم العميل</th>
                                            <th class="py-3 px-4 font-medium">رقم الهاتف</th>
                                            <th class="py-3 px-4 font-medium">الطلب / الاستفسار</th>
                                            <th class="py-3 px-4 font-medium">تاريخ الطلب</th>
                                            <th class="py-3 px-4 font-medium">الحالة</th>
                                            <th class="py-3 px-4 font-medium text-left">إجراء</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#eff3f8]" id="leadsTableBody">
                                        @forelse($leads as $lead)
                                            @php
                                                $leadRowPayload = [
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
                                            <tr class="lead-row hover:bg-[#f7f9fc] transition"
                                                data-status="{{ $lead->status ?? 'new' }}"
                                                data-search="{{ mb_strtolower($lead->name . ' ' . $lead->phone . ' ' . ($lead->service ?? '') . ' ' . ($lead->message ?? '')) }}">
                                                <td class="py-3.5 px-4 font-bold text-[#0f2537]">
                                                    <span>{{ $lead->name }}</span>
                                                    @if($lead->email)
                                                        <span class="block text-[11px] font-normal text-[#4a6070] dir-ltr text-right">{{ $lead->email }}</span>
                                                    @endif
                                                </td>
                                                <td class="py-3.5 px-4 dir-ltr text-right text-[#4a6070] tabular-nums">{{ $lead->phone }}</td>
                                                <td class="py-3.5 px-4 text-[#4a6070] max-w-sm">
                                                    <div class="font-bold text-[#0f2537] truncate max-w-[260px]">{{ $lead->service ?? $lead->message ?? 'استفسار عام' }}</div>
                                                    @if($lead->message && $lead->service)
                                                        <p class="text-[11px] text-[#4a6070] truncate max-w-[260px] mt-0.5">{{ $lead->message }}</p>
                                                    @endif
                                                    @if($lead->formatted_appointment)
                                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#92400e] bg-[#fffbeb] border border-[#fde68a] px-2 py-0.5 rounded-md mt-1">
                                                            <i class="fa-regular fa-calendar-check"></i>
                                                            <span>موعد: {{ $lead->formatted_appointment }}</span>
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="py-3.5 px-4 text-[#4a6070] text-xs tabular-nums whitespace-nowrap">{{ $lead->created_at ? $lead->created_at->diffForHumans() : '-' }}</td>
                                                <td class="py-3.5 px-4">
                                                    <select name="status"
                                                            aria-label="تحديث حالة {{ $lead->name }}"
                                                            data-status-url="{{ route('tenant.leads.status', $lead->id) }}"
                                                            onchange="updateLeadStatusAjax(this)"
                                                            class="text-xs py-1 px-2 rounded-lg border border-[#cfd9e3] bg-white font-semibold text-[#0f2537]">
                                                        <option value="new" {{ ($lead->status ?? 'new') === 'new' ? 'selected' : '' }}>جديد</option>
                                                        <option value="contacted" {{ ($lead->status ?? '') === 'contacted' ? 'selected' : '' }}>تم التواصل</option>
                                                        <option value="completed" {{ ($lead->status ?? '') === 'completed' ? 'selected' : '' }}>مكتمل</option>
                                                        <option value="cancelled" {{ ($lead->status ?? '') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                                    </select>
                                                </td>
                                                <td class="py-3.5 px-4 text-left whitespace-nowrap">
                                                    <div class="inline-flex items-center gap-1.5">
                                                        <button type="button" onclick='openLeadDetailsModal(@json($leadRowPayload))' class="px-2.5 py-1 rounded-md text-xs font-semibold text-[#0f2537] bg-[#f7f9fc] border border-[#e3e9f0] hover:bg-[#eef6fc] transition" title="عرض تفاصيل الرسالة">
                                                            التفاصيل
                                                        </button>
                                                        @if($lead->phone)
                                                            <a href="{{ $leadRowPayload['whatsapp_url'] }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0] hover:opacity-90 transition">
                                                                <i class="fa-brands fa-whatsapp"></i>
                                                                <span>واتساب</span>
                                                            </a>
                                                        @endif
                                                        <form action="{{ route('tenant.leads.destroy', $lead->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف سجل العميل', 'هل أنت متأكد من حذف طلب العميل «{{ addslashes($lead->name) }}»؟')" class="p-1.5 text-[#4a6070] hover:text-[#b91c1c] rounded-md hover:bg-[#ffedea] transition" title="حذف الطلب" aria-label="حذف الطلب">
                                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="py-12 text-center text-[#4a6070] text-xs">
                                                    لا توجد طلبات عملاء حتى الآن.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if(method_exists($leads, 'links'))
                            <div class="pt-2">
                                {{ $leads->fragment('leads')->links() }}
                            </div>
                        @endif
                    </div>

