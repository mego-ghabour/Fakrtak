                    <!-- TAB 2: PRODUCTS (المنتجات والكتالوج المصغر) -->
                    @php
                        $activeProdCount = $products->where('is_available', true)->count();
                        $disabledProdCount = $products->where('is_available', false)->count();
                        $discountProdCount = $products->filter(fn ($p) => $p->has_discount)->count();
                    @endphp
                    <div id="tab-products" class="tab-content hidden space-y-6">
                        <!-- Products Quick Summary Strip -->
                        <div class="bg-white border border-[#E4EEF0] rounded-2xl grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x sm:divide-x-reverse divide-[#EFF3F8] shadow-[0_10px_28px_-20px_rgba(1,0,58,0.14)]">
                            <div class="p-4">
                                <span class="text-xs font-medium text-[#51627A] block">إجمالي الكتالوج</span>
                                <span class="text-xl font-extrabold font-display text-[#01003A] tabular-nums mt-0.5 block">{{ $products->count() }}</span>
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-medium text-[#51627A] block">متاح للطلب</span>
                                <span class="text-xl font-extrabold font-display text-emerald-700 tabular-nums mt-0.5 block">{{ $activeProdCount }}</span>
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-medium text-[#51627A] block">معطل / مخفي</span>
                                <span class="text-xl font-extrabold font-display text-amber-700 tabular-nums mt-0.5 block">{{ $disabledProdCount }}</span>
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-medium text-[#51627A] block">عليه عرض خصم</span>
                                <span class="text-xl font-extrabold font-display text-[#FD6903] tabular-nums mt-0.5 block">{{ $discountProdCount }}</span>
                            </div>
                        </div>

                        <!-- Add Product Inline Card -->
                        <div class="border border-[#E4EEF0] rounded-2xl bg-white overflow-hidden shadow-[0_10px_28px_-20px_rgba(1,0,58,0.12)]">
                            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#01003A]">إضافة منتج جديد إلى الكتالوج</h3>
                                    <p class="text-xs text-[#51627A]">يظهر المنتج مباشرة في صفحة الموقع مع زر الطلب عبر واتساب وإضافته للسلة.</p>
                                </div>
                                @if($products->count() > 0)
                                    <button type="button" onclick="toggleAddProductPanel()" id="toggleAddProductBtn" class="inline-flex items-center gap-1.5 px-4 h-9 rounded-xl text-xs font-bold text-white bg-[#FD6903] hover:bg-[#E55D00] transition shrink-0">
                                        <i class="fa-solid fa-plus text-[11px]"></i>
                                        <span>إضافة منتج جديد</span>
                                    </button>
                                @endif
                            </div>

                            <form id="addProductFormPanel" action="{{ route('tenant.products.store') }}" method="POST" enctype="multipart/form-data" class="px-5 pb-5 pt-4 border-t border-[#EFF3F8] bg-white space-y-4 {{ $products->count() > 0 ? 'hidden' : '' }}">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                                    <div>
                                        <label class="block text-xs font-bold text-[#01003A] mb-1">اسم المنتج / الخدمة *</label>
                                        <input type="text" name="name" required placeholder="مثال: باقة الاستشارات الهندسية" class="w-full text-[13px] px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#01003A] mb-1">تصنيف المنتج</label>
                                        <input type="text" name="category" placeholder="مثال: استشارات، مقبلات، فلل" list="categorySuggestions" class="w-full text-[13px] px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]">
                                        <datalist id="categorySuggestions">
                                            @foreach($site->productCategories() as $cat)
                                                <option value="{{ $cat }}">
                                            @endforeach
                                        </datalist>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#01003A] mb-1">السعر الأصلي (ر.س) *</label>
                                        <input type="number" step="0.01" name="price" required placeholder="150" class="w-full text-[13px] px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] tabular-nums">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#01003A] mb-1">سعر الخصم (اختياري)</label>
                                        <input type="number" step="0.01" name="sale_price" placeholder="99" class="w-full text-[13px] px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] tabular-nums">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                                    <div class="md:col-span-6">
                                        <label class="block text-xs font-bold text-[#01003A] mb-1">وصف مختصر للمنتج أو العرض</label>
                                        <textarea name="description" rows="3" placeholder="اكتب نبذة سريعة أو مواصفات العرض..." class="w-full text-[13px] px-3 py-2.5 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD]"></textarea>
                                    </div>
                                    <div class="md:col-span-6 space-y-2">
                                        <label class="block text-xs font-bold text-[#01003A]">صورة المنتج</label>
                                        <div class="refak-dropzone border-2 border-dashed border-[#CBD5E1] hover:border-[#39176E] rounded-2xl bg-[#FAFBFD] p-3 cursor-pointer transition flex items-center gap-3"
                                             data-dropzone-target="addProductImgInput"
                                             data-preview-img="addProductImgPreview"
                                             data-meta-label="addProductImgMeta">
                                            <input type="file" id="addProductImgInput" name="image_file" accept="image/*" class="sr-only">
                                            <div class="w-14 h-14 rounded-xl bg-white border border-[#E4EEF0] flex items-center justify-center overflow-hidden shrink-0">
                                                <img id="addProductImgPreview" src="" alt="معاينة" class="hidden w-full h-full object-cover">
                                                <i id="addProductImgPreviewFallback" class="fa-solid fa-camera text-lg text-[#39176E]/70"></i>
                                            </div>
                                            <div class="min-w-0 text-right flex-1">
                                                <span class="text-xs font-bold text-[#01003A] block">ارفع صورة المنتج أو اسحبها هنا</span>
                                                <span id="addProductImgMeta" class="text-[11px] text-[#51627A] block truncate">PNG, JPG, WEBP — حتى 5 ميجابايت</span>
                                            </div>
                                        </div>
                                        <input type="url" name="image" placeholder="أو رابط صورة مباشر URL..." class="w-full text-xs px-3 py-2 rounded-xl border border-[#D4DFEC] bg-white dir-ltr text-left">
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-[#01003A]">
                                        <input type="checkbox" name="is_available" value="1" checked class="rounded border-[#D4DFEC]">
                                        <span>تفعيل العرض فوراً في الصفحة الرئيسية</span>
                                    </label>
                                    <div class="flex items-center gap-2">
                                        @if($products->count() > 0)
                                            <button type="button" onclick="toggleAddProductPanel()" class="px-4 py-2 rounded-xl text-xs font-semibold text-[#51627A] hover:text-[#01003A] hover:bg-[#F6F9FF] transition">إلغاء</button>
                                        @endif
                                        <button type="submit" class="px-5 py-2.5 bg-[#39176E] hover:bg-[#01003A] text-white font-bold text-xs rounded-xl transition">
                                            حفظ وإضافة المنتج
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Current Products Grid with Live Search & Category Filter -->
                        <div class="space-y-4">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#0f2537]">
                                        المنتجات المعروضة حالياً (<span id="productsVisibleCount" class="tabular-nums">{{ $products->count() }}</span>)
                                    </h3>
                                    <p class="text-xs text-[#4a6070]">تظهر في قسم الكتالوج في موقعك مع زر طلب واتساب مباشر</p>
                                </div>

                                @if($products->count() > 0)
                                    <div class="flex flex-wrap items-center gap-2">
                                        <div class="relative w-full sm:w-56">
                                            <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-xs text-[#4a6070]"></i>
                                            <input type="text" id="productSearchInput" oninput="filterProducts()" placeholder="ابحث عن منتج..." class="w-full text-[13px] bg-white border border-[#cfd9e3] rounded-lg pr-8 pl-3 py-2 text-[#0f2537]">
                                        </div>
                                        <select id="productCategoryFilter" onchange="filterProducts()" class="text-xs bg-white border border-[#cfd9e3] rounded-lg px-3 py-2 text-[#0f2537]">
                                            <option value="all">كل التصنيفات</option>
                                            @foreach($site->productCategories() as $cat)
                                                <option value="{{ mb_strtolower($cat) }}">{{ $cat }}</option>
                                            @endforeach
                                        </select>
                                        <select id="productStatusFilter" onchange="filterProducts()" class="text-xs bg-white border border-[#cfd9e3] rounded-lg px-3 py-2 text-[#0f2537]">
                                            <option value="all">كل الحالات</option>
                                            <option value="active">نشط فقط</option>
                                            <option value="disabled">معطل فقط</option>
                                        </select>
                                    </div>
                                @endif
                            </div>

                            @if($products->count() > 0)
                                <div id="productsGridContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($products as $product)
                                        <div class="product-card border border-[#e3e9f0] rounded-xl p-4 bg-white space-y-3 flex flex-col justify-between hover:border-[#cfd9e3] transition"
                                             data-name="{{ mb_strtolower($product->name . ' ' . ($product->description ?? '')) }}"
                                             data-category="{{ mb_strtolower($product->category ?? 'عام') }}"
                                             data-status="{{ $product->is_available ? 'active' : 'disabled' }}">
                                            <div class="space-y-2">
                                                <div class="flex items-start justify-between gap-2">
                                                    <div>
                                                        <div class="flex items-center gap-1.5 flex-wrap">
                                                            <h4 class="text-xs font-bold text-[#0f2537]">{{ $product->name }}</h4>
                                                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-[#eef6fc] text-[#4a6070]">{{ $product->category ?? 'عام' }}</span>
                                                        </div>
                                                        <div class="flex items-baseline gap-2 mt-1.5">
                                                            <span class="text-sm font-bold text-[#0f2537] tabular-nums">{{ number_format($product->effective_price, 2) }} ر.س</span>
                                                            @if($product->has_discount)
                                                                <span class="text-xs text-[#4a6070] line-through tabular-nums">{{ number_format($product->price, 2) }}</span>
                                                                <span class="text-[11px] font-bold text-[#831c1e] bg-[#ffedea] px-1.5 py-0.5 rounded">خصم {{ $product->discount_percentage }}%</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if($product->image)
                                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-14 h-14 rounded-xl object-cover border border-[#e3e9f0] shrink-0">
                                                    @else
                                                        <div class="w-14 h-14 rounded-xl bg-[#f7f9fc] border border-[#e3e9f0] text-[#94a3b8] flex items-center justify-center shrink-0">
                                                            <i class="fa-solid fa-box text-base"></i>
                                                        </div>
                                                    @endif
                                                </div>

                                                @if($product->description)
                                                    <p class="text-xs text-[#4a6070] line-clamp-2">{{ $product->description }}</p>
                                                @endif
                                            </div>

                                            <div class="pt-3 border-t border-[#eff3f8] flex items-center justify-between gap-2 text-xs">
                                                <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#047857] hover:underline">
                                                    <i class="fa-brands fa-whatsapp"></i>
                                                    <span>تجربة الطلب</span>
                                                </a>

                                                <div class="flex items-center gap-1.5">
                                                    <button type="button"
                                                            onclick='openEditProductModal(@json($product))'
                                                            class="text-xs font-medium px-2.5 py-1 rounded-md bg-[#f7f9fc] border border-[#e3e9f0] text-[#0f2537] hover:bg-[#eef6fc] transition"
                                                            title="تعديل المنتج">
                                                        <i class="fa-regular fa-pen-to-square"></i> تعديل
                                                    </button>
                                                    <button type="button"
                                                            data-toggle-url="{{ route('tenant.products.toggle', $product->id) }}"
                                                            onclick="toggleProductAvailability(this)"
                                                            class="text-xs font-semibold px-2.5 py-1 rounded-md border transition {{ $product->is_available ? 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]' : 'bg-[#fffbeb] text-[#92400e] border-[#fde68a]' }}"
                                                            title="تغيير حالة التوفر">
                                                        {{ $product->is_available ? 'نشط' : 'معطل' }}
                                                    </button>
                                                    <form action="{{ route('tenant.products.destroy', $product->id) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف المنتج', 'هل أنت متأكد من حذف «{{ addslashes($product->name) }}» نهائياً؟')" class="text-[#4a6070] hover:text-[#b91c1c] p-1.5 rounded-md hover:bg-[#ffedea] transition" title="حذف المنتج" aria-label="حذف المنتج">
                                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div id="productsEmptyFilter" class="hidden text-center py-8 border border-dashed border-[#cfd9e3] rounded-xl text-xs text-[#4a6070]">
                                    لا توجد منتجات مطابقة لخيارات البحث الحالية.
                                </div>
                            @else
                                <div class="text-center py-10 border border-dashed border-[#cfd9e3] rounded-xl text-xs text-[#4a6070]">
                                    لم تقم بإضافة أي منتجات حتى الآن. استخدم النموذج أعلاه لإضافة أول منتج.
                                </div>
                            @endif
                        </div>
                    </div>

