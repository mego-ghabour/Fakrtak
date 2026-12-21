                    <!-- TAB: COMMERCE (السلة الذكية وكوبونات الخصم وحساب التوصيل) -->
                    @php $commerceCfg = $site->effective_commerce; @endphp
                    <div id="tab-commerce" class="tab-content hidden space-y-6">
                        <div class="rounded-2xl bg-gradient-to-l from-[#39176E] via-[#220B4F] to-[#01003A] text-white p-5 sm:p-6 shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 px-3 py-1 rounded-full text-[11px] font-bold">
                                        <span class="w-2 h-2 rounded-full bg-[#FD6903]"></span>
                                        <span>ميزة الطلبات الذكية للمتاجر</span>
                                    </div>
                                    <h3 class="text-lg font-extrabold">السلة المجمعة، كوبونات الخصم، وحساب التوصيل</h3>
                                    <p class="text-xs text-white/80">تُفعّل تلقائياً في كافة قوالب المنتجات لتمكين العميل من تجميع عدة أصناف وتطبيق كود الخصم وإرسال الفاتورة لواتساب.</p>
                                </div>
                                <a href="{{ $site->public_url }}" target="_blank" class="shrink-0 inline-flex items-center gap-1.5 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs px-4 py-2.5 rounded-xl transition">
                                    <span>تجربة السلة في المتجر</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                </a>
                            </div>
                        </div>

                        <form data-ajax-save="true" action="{{ route('tenant.site.update') }}" method="POST" class="space-y-6">
                            @csrf
                            <input type="hidden" name="business_name" value="{{ $site->business_name }}">
                            <input type="hidden" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}">
                            <input type="hidden" name="theme" value="{{ $site->theme }}">
                            <input type="hidden" name="has_commerce_settings" value="1">

                            <!-- Cart & Delivery Rules -->
                            <div class="bg-white border border-[#E4EEF0] rounded-2xl p-5 space-y-4">
                                <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#EFF3F8]">
                                    <div>
                                        <h4 class="text-sm font-bold text-[#01003A]">إعدادات السلة والتوصيل</h4>
                                        <p class="text-xs text-[#51627A]">تحكم بتفعيل السلة وتكلفة الشحن أو التوصيل المجاني.</p>
                                    </div>
                                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-[#39176E] bg-[#EFE4FF]/60 border border-[#E2CEFF] px-3.5 py-2 rounded-xl">
                                        <input type="checkbox" name="commerce_cart_enabled" value="1" {{ $commerceCfg['cart_enabled'] ? 'checked' : '' }} class="rounded border-[#D4DFEC]">
                                        <span>تفعيل السلة الذكية</span>
                                    </label>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#01003A] mb-1.5">رسوم التوصيل الافتراضية</label>
                                        <input type="number" step="0.5" min="0" name="commerce_delivery_fee" value="{{ $commerceCfg['delivery_fee'] }}" placeholder="0" class="w-full text-[13px] px-3.5 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-mono">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#01003A] mb-1.5">توصيل مجاني للطلبات فوق (اختياري)</label>
                                        <input type="number" step="1" min="0" name="commerce_free_delivery_over" value="{{ $commerceCfg['free_delivery_over'] }}" placeholder="مثال: 200" class="w-full text-[13px] px-3.5 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-mono">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#01003A] mb-1.5">العملة المعروضة</label>
                                        <input type="text" name="commerce_currency" value="{{ $commerceCfg['currency'] }}" placeholder="ر.س" class="w-full text-[13px] px-3.5 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                    </div>
                                </div>
                            </div>

                            <!-- Promo Coupons Builder -->
                            <div class="bg-white border border-[#E4EEF0] rounded-2xl p-5 space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#EFF3F8]">
                                    <div>
                                        <h4 class="text-sm font-bold text-[#01003A]">كوبونات وأكواد الخصم</h4>
                                        <p class="text-xs text-[#51627A]">أنشئ أكواد خصم بنسبة مئوية أو مبلغ ثابت يطبقها العميل داخل السلة.</p>
                                    </div>
                                    <button type="button" onclick="addCouponRow()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#EFE4FF] text-[#39176E] hover:bg-[#39176E] hover:text-white transition">
                                        <i class="fa-solid fa-plus text-[11px]"></i>
                                        <span>إضافة كوبون خصم</span>
                                    </button>
                                </div>

                                <div id="couponsRowsContainer" class="space-y-2.5">
                                    @forelse($commerceCfg['coupons'] as $cp)
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-xl border border-[#E4EEF0] bg-[#FAFBFD] items-center">
                                            <div class="sm:col-span-4">
                                                <input type="text" name="coupon_codes[]" value="{{ $cp['code'] }}" placeholder="WELCOME10" class="w-full text-xs px-3 py-2 rounded-lg border border-[#D4DFEC] bg-white font-mono uppercase dir-ltr text-left">
                                            </div>
                                            <div class="sm:col-span-3">
                                                <select name="coupon_types[]" class="w-full text-xs px-3 py-2 rounded-lg border border-[#D4DFEC] bg-white">
                                                    <option value="percent" {{ $cp['type'] === 'percent' ? 'selected' : '' }}>نسبة مئوية (%)</option>
                                                    <option value="fixed" {{ $cp['type'] === 'fixed' ? 'selected' : '' }}>مبلغ ثابت ({{ $commerceCfg['currency'] }})</option>
                                                </select>
                                            </div>
                                            <div class="sm:col-span-2">
                                                <input type="number" step="0.5" min="0" name="coupon_values[]" value="{{ $cp['value'] }}" placeholder="10" class="w-full text-xs px-3 py-2 rounded-lg border border-[#D4DFEC] bg-white font-mono">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <select name="coupon_actives[]" class="w-full text-xs px-3 py-2 rounded-lg border border-[#D4DFEC] bg-white">
                                                    <option value="1" {{ ($cp['active'] ?? true) ? 'selected' : '' }}>فعّال</option>
                                                    <option value="0" {{ !($cp['active'] ?? true) ? 'selected' : '' }}>معطل</option>
                                                </select>
                                            </div>
                                            <div class="sm:col-span-1 flex justify-end">
                                                <button type="button" onclick="this.closest('.grid').remove()" class="p-2 text-[#51627A] hover:text-rose-600" title="حذف الكوبون"><i class="fa-regular fa-trash-can text-xs"></i></button>
                                            </div>
                                        </div>
                                    @empty
                                        <div id="emptyCouponsHint" class="text-center py-6 border border-dashed border-[#D4DFEC] rounded-xl text-xs text-[#51627A]">
                                            لا توجد كوبونات خصم حالياً — اضغط «إضافة كوبون خصم» لإنشاء أول كود ترويجي (مثل <code class="font-mono font-bold text-[#39176E]">REFAK15</code>).
                                        </div>
                                    @endforelse
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-[#FD6903] hover:bg-[#E55D00] shadow-xs transition">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                        <span>حفظ إعدادات السلة والكوبونات</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
