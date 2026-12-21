                    <!-- TAB: SMART CART ORDERS (طلبات السلة والمبيعات) -->
                    @php
                        $oCounts = $orderStatusCounts ?? ['all' => 0, 'new' => 0, 'confirmed' => 0, 'preparing' => 0, 'delivered' => 0, 'cancelled' => 0];
                        $activeOrderStatus = $orderStatusFilter ?? request('order_status', 'all');
                        $activeOrderSearch = $orderSearch ?? request('order_search', '');
                        $currencyUnit = $site->effective_commerce['currency'] ?? 'ر.س';
                        $orderFilterTabs = array_merge(['all' => 'الكل'], \App\Models\Order::STATUSES);
                    @endphp
                    <div id="tab-orders" class="tab-content hidden space-y-6">
                        <!-- Top Sales KPIs Strip -->
                        <section class="bg-white border border-[#E4EEF0] rounded-2xl overflow-hidden shadow-[0_12px_34px_-22px_rgba(1,0,58,0.18)]">
                            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x lg:divide-x-reverse divide-[#EFF3F8]">
                                <div class="p-5 space-y-1.5">
                                    <span class="text-xs font-semibold text-[#51627A] block">إجمالي مبيعات السلة</span>
                                    <div id="ordersRevenueTotal" data-order-currency="{{ $currencyUnit }}" class="text-[26px] font-extrabold text-[#39176E] tabular-nums leading-none">
                                        {{ number_format($ordersRevenue ?? 0, 0) }} <span class="text-sm font-bold">{{ $currencyUnit }}</span>
                                    </div>
                                    <span class="text-[11px] text-[#51627A] block">باستثناء الطلبات الملغاة</span>
                                </div>
                                <div class="p-5 space-y-1.5">
                                    <span class="text-xs font-semibold text-[#51627A] block">طلبات جديدة بانتظار التأكيد</span>
                                    <div id="ordersNewCountKpi" class="text-[26px] font-extrabold text-[#FD6903] tabular-nums leading-none">
                                        {{ number_format($newOrdersCount ?? 0) }}
                                    </div>
                                    <span class="text-[11px] text-[#51627A] block">تُحفظ فور ضغط العميل على واتساب</span>
                                </div>
                                <div class="p-5 space-y-1.5">
                                    <span class="text-xs font-semibold text-[#51627A] block">إجمالي الطلبات المسجلة</span>
                                    <div class="text-[26px] font-extrabold text-[#01003A] tabular-nums leading-none">
                                        {{ number_format($totalOrdersCount ?? 0) }}
                                    </div>
                                    <span class="text-[11px] text-[#51627A] block">مرتبطة بحساب الكوبون والتوصيل</span>
                                </div>
                                <div class="p-5 space-y-1.5">
                                    <span class="text-xs font-semibold text-[#51627A] block">متوسط قيمة الطلب</span>
                                    <div id="ordersAvgValueKpi" data-order-currency="{{ $currencyUnit }}" class="text-[26px] font-extrabold text-[#01003A] tabular-nums leading-none">
                                        {{ number_format($avgOrderValue ?? 0, 0) }} <span class="text-sm font-bold text-[#51627A]">{{ $currencyUnit }}</span>
                                    </div>
                                    <button type="button" onclick="switchTab('commerce')" class="text-[11px] font-bold text-[#39176E] hover:text-[#FD6903] transition">ضبط الكوبونات والتوصيل &larr;</button>
                                </div>
                            </div>
                        </section>

                        <!-- Header Actions -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-bold text-[#01003A]">سجل طلبات السلة الذكية</h3>
                                <p class="text-xs text-[#51627A]">تُحسب الأسعار والكوبونات ورسوم التوصيل من الخادم وتُربط تلقائياً بمصدر الزيارة (UTM).</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('tenant.orders.export') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-[#01003A] bg-white border border-[#D4DFEC] hover:border-[#39176E] transition">
                                    <i class="fa-solid fa-file-excel text-emerald-600"></i>
                                    <span>تصدير المبيعات Excel</span>
                                </a>
                            </div>
                        </div>

                        <!-- Filter Pills & Search -->
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-white border border-[#E4EEF0] rounded-2xl p-3.5">
                            <div class="flex flex-wrap items-center gap-1.5" id="orderStatusFilterPills">
                                @foreach($orderFilterTabs as $oKey => $oLabel)
                                    @php
                                        $isOActive = $activeOrderStatus === $oKey;
                                        $oUrl = route('tenant.dashboard', array_filter([
                                            'order_status' => $oKey !== 'all' ? $oKey : null,
                                            'order_search' => $activeOrderSearch !== '' ? $activeOrderSearch : null,
                                        ])) . '#orders';
                                    @endphp
                                    <a href="{{ $oUrl }}"
                                       data-order-pill="{{ $oKey }}"
                                       data-order-label="{{ $oLabel }}"
                                       class="order-filter-pill px-3 h-8 inline-flex items-center rounded-xl text-xs font-bold transition tabular-nums {{ $isOActive ? 'bg-[#39176E] text-white' : 'bg-[#F6F9FF] border border-[#E4EEF0] text-[#51627A] hover:text-[#01003A]' }}">
                                        {{ $oLabel }} ({{ $oCounts[$oKey] ?? 0 }})
                                    </a>
                                @endforeach
                            </div>
                            <form action="{{ route('tenant.dashboard') }}#orders" method="GET" class="flex items-center gap-2 w-full lg:w-auto">
                                @if($activeOrderStatus !== 'all')
                                    <input type="hidden" name="order_status" value="{{ $activeOrderStatus }}">
                                @endif
                                <div class="relative flex-1 lg:w-64">
                                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-[#51627A]"></i>
                                    <input type="text" name="order_search" value="{{ $activeOrderSearch }}" placeholder="رقم الطلب، العميل، الجوال، الكوبون..." class="w-full h-8 text-xs bg-[#F6F9FF] border border-[#D4DFEC] rounded-xl pr-8 pl-3 text-[#01003A]">
                                </div>
                                <button type="submit" class="px-3.5 h-8 rounded-xl text-xs font-bold bg-[#39176E] hover:bg-[#01003A] text-white transition shrink-0">بحث</button>
                                @if($activeOrderSearch !== '' || $activeOrderStatus !== 'all')
                                    <a href="{{ route('tenant.dashboard') }}#orders" class="px-2.5 h-8 inline-flex items-center rounded-xl text-xs font-semibold bg-white border border-[#D4DFEC] text-[#51627A] hover:text-[#01003A]">إعادة</a>
                                @endif
                            </form>
                        </div>

                        <!-- Orders List -->
                        <div class="border border-[#E4EEF0] rounded-2xl overflow-hidden bg-white">
                            @if($orders instanceof \Illuminate\Pagination\AbstractPaginator ? $orders->isEmpty() : $orders->isEmpty())
                                <div class="py-12 px-6 text-center space-y-2">
                                    <div class="w-12 h-12 rounded-2xl bg-[#EFE4FF] text-[#39176E] mx-auto flex items-center justify-center">
                                        <i class="fa-solid fa-bag-shopping text-lg"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-[#01003A]">لا توجد طلبات سلة مسجلة حتى الآن</h4>
                                    <p class="text-xs text-[#51627A] max-w-md mx-auto">عندما يضيف زوار متجرك منتجات للسلة ويضغطون «إرسال الفاتورة عبر واتساب»، سيُحفظ الطلب هنا تلقائياً برقم فاتورة وتفاصيل الأصناف.</p>
                                </div>
                            @else
                                <!-- Mobile View -->
                                <div class="sm:hidden divide-y divide-[#EFF3F8]">
                                    @foreach($orders as $order)
                                        @php
                                            $srcMeta = \App\Models\SiteTrafficSource::sourceMeta($order->utm_source ?: 'direct');
                                            $orderPayload = [
                                                'order_number' => $order->order_number,
                                                'customer_name' => $order->customer_name ?: 'زائر المتجر',
                                                'customer_phone' => $order->customer_phone ?: '-',
                                                'customer_address' => $order->customer_address ?: '-',
                                                'items' => $order->items ?? [],
                                                'subtotal' => $order->subtotal,
                                                'discount_amount' => $order->discount_amount,
                                                'delivery_fee' => $order->delivery_fee,
                                                'total' => $order->total,
                                                'currency' => $order->currency,
                                                'coupon_code' => $order->coupon_code,
                                                'utm_label' => $srcMeta['label'],
                                                'utm_campaign' => $order->utm_campaign,
                                                'status_label' => $order->status_label,
                                                'status_badge_class' => $order->status_badge_class,
                                                'created_at' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : '-',
                                                'whatsapp_url' => $order->whatsapp_url,
                                            ];
                                        @endphp
                                        <div class="p-4 space-y-2.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <div class="min-w-0">
                                                    <span class="font-mono text-xs font-bold text-[#39176E]">{{ $order->order_number }}</span>
                                                    <span class="text-xs font-bold text-[#01003A] block truncate">{{ $order->customer_name ?: 'عميل متجر' }}</span>
                                                </div>
                                                <strong class="text-sm font-extrabold text-[#FD6903] tabular-nums">{{ number_format($order->total, 0) }} {{ $order->currency }}</strong>
                                            </div>
                                            <p class="text-xs text-[#51627A] line-clamp-2">{{ $order->items_summary }}</p>
                                            <div class="flex items-center justify-between gap-2">
                                                <select aria-label="حالة الطلب {{ $order->order_number }}"
                                                        data-order-status-url="{{ route('tenant.orders.status', $order->id) }}"
                                                        onchange="updateOrderStatusAjax(this)"
                                                        class="text-xs h-8 px-2.5 rounded-lg border border-[#D4DFEC] bg-white font-semibold text-[#01003A]">
                                                    @foreach(\App\Models\Order::STATUSES as $stK => $stV)
                                                        <option value="{{ $stK }}" {{ $order->status === $stK ? 'selected' : '' }}>{{ $stV }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="flex items-center gap-1.5">
                                                    <button type="button" onclick='openOrderDetailsModal(@json($orderPayload), this)' class="px-2.5 h-8 rounded-lg text-xs font-semibold bg-[#F6F9FF] border border-[#E4EEF0] text-[#01003A]">الفاتورة</button>
                                                    @if($order->whatsapp_url)
                                                        <a href="{{ $order->whatsapp_url }}" target="_blank" class="px-2.5 h-8 inline-flex items-center rounded-lg text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200">واتساب</a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Desktop Table -->
                                <div class="hidden sm:block overflow-x-auto">
                                    <table class="w-full text-right text-[13px] border-collapse">
                                        <thead>
                                            <tr class="border-b border-[#EFF3F8] bg-[#FAFBFD] text-xs text-[#51627A]">
                                                <th class="py-3 px-4 font-semibold">رقم الفاتورة</th>
                                                <th class="py-3 px-4 font-semibold">العميل والمصدر</th>
                                                <th class="py-3 px-4 font-semibold">الأصناف المطلوبة</th>
                                                <th class="py-3 px-4 font-semibold">الإجمالي</th>
                                                <th class="py-3 px-4 font-semibold">الحالة</th>
                                                <th class="py-3 px-4 font-semibold text-left">إجراء</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#EFF3F8]">
                                            @foreach($orders as $order)
                                                @php
                                                    $srcMeta = \App\Models\SiteTrafficSource::sourceMeta($order->utm_source ?: 'direct');
                                                    $orderPayload = [
                                                        'order_number' => $order->order_number,
                                                        'customer_name' => $order->customer_name ?: 'زائر المتجر',
                                                        'customer_phone' => $order->customer_phone ?: '-',
                                                        'customer_address' => $order->customer_address ?: '-',
                                                        'items' => $order->items ?? [],
                                                        'subtotal' => $order->subtotal,
                                                        'discount_amount' => $order->discount_amount,
                                                        'delivery_fee' => $order->delivery_fee,
                                                        'total' => $order->total,
                                                        'currency' => $order->currency,
                                                        'coupon_code' => $order->coupon_code,
                                                        'utm_label' => $srcMeta['label'],
                                                        'utm_campaign' => $order->utm_campaign,
                                                        'status_label' => $order->status_label,
                                                        'status_badge_class' => $order->status_badge_class,
                                                        'created_at' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : '-',
                                                        'whatsapp_url' => $order->whatsapp_url,
                                                    ];
                                                @endphp
                                                <tr class="hover:bg-[#F6F9FF]/60 transition">
                                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                                        <span class="font-mono text-xs font-bold text-[#39176E] bg-[#EFE4FF]/60 px-2.5 py-1 rounded-lg block w-fit">{{ $order->order_number }}</span>
                                                        <span class="text-[11px] text-[#51627A] mt-1 block tabular-nums">{{ $order->created_at ? $order->created_at->format('Y-m-d H:i') : '-' }}</span>
                                                    </td>
                                                    <td class="py-3.5 px-4">
                                                        <span class="font-bold text-[#01003A] block">{{ $order->customer_name ?: 'عميل متجر' }}</span>
                                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                                            @if($order->customer_phone)
                                                                <span class="text-[11px] font-mono text-[#51627A] dir-ltr">{{ $order->customer_phone }}</span>
                                                            @endif
                                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $srcMeta['badge'] }}">
                                                                <i class="{{ $srcMeta['icon'] }} text-[9px]"></i>
                                                                <span>{{ $srcMeta['label'] }}</span>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td class="py-3.5 px-4 max-w-[260px]">
                                                        <span class="text-xs text-[#01003A] font-medium line-clamp-2" title="{{ $order->items_summary }}">{{ $order->items_summary }}</span>
                                                        @if($order->coupon_code)
                                                            <span class="inline-flex items-center gap-1 mt-1 text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                                <i class="fa-solid fa-tag text-[9px]"></i> {{ $order->coupon_code }} (-{{ number_format($order->discount_amount, 0) }})
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                                        <strong class="text-sm font-extrabold text-[#01003A] tabular-nums">{{ number_format($order->total, 0) }} {{ $order->currency }}</strong>
                                                        @if($order->delivery_fee > 0)
                                                            <span class="text-[11px] text-[#51627A] block tabular-nums">شامل توصيل {{ number_format($order->delivery_fee, 0) }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                                        <select aria-label="تحديث حالة {{ $order->order_number }}"
                                                                data-order-status-url="{{ route('tenant.orders.status', $order->id) }}"
                                                                onchange="updateOrderStatusAjax(this)"
                                                                class="text-xs h-8 px-2.5 rounded-lg border border-[#D4DFEC] bg-white font-semibold text-[#01003A]">
                                                            @foreach(\App\Models\Order::STATUSES as $stK => $stV)
                                                                <option value="{{ $stK }}" {{ $order->status === $stK ? 'selected' : '' }}>{{ $stV }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td class="py-3.5 px-4 text-left whitespace-nowrap">
                                                        <div class="inline-flex items-center gap-1.5">
                                                            <button type="button" onclick='openOrderDetailsModal(@json($orderPayload), this)' class="px-2.5 h-8 rounded-lg text-xs font-semibold text-[#39176E] bg-[#EFE4FF]/50 hover:bg-[#EFE4FF] transition">عرض الفاتورة</button>
                                                            @if($order->whatsapp_url)
                                                                <a href="{{ $order->whatsapp_url }}" target="_blank" class="px-2.5 h-8 inline-flex items-center gap-1 rounded-lg text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 hover:opacity-90 transition">
                                                                    <i class="fa-brands fa-whatsapp"></i>
                                                                </a>
                                                            @endif
                                                            <form action="{{ route('tenant.orders.destroy', $order->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف الطلب', 'هل أنت متأكد من حذف الطلب رقم «{{ $order->order_number }}»؟')" class="p-2 text-[#51627A] hover:text-rose-600 rounded-lg transition" aria-label="حذف الطلب">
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
                                @if($orders instanceof \Illuminate\Pagination\AbstractPaginator && $orders->hasPages())
                                    <div class="px-4 py-3 border-t border-[#EFF3F8]">
                                        {{ $orders->fragment('orders')->links() }}
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
