                    <!-- TAB 7: PAGES (الصفحات المخصصة والسياسات بالذكاء الاصطناعي) -->
                    <div id="tab-pages" class="tab-content hidden space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-[#0f2537]">الصفحات المخصصة والسياسات القانونية</h3>
                                <p class="text-xs text-[#4a6070]">أنشئ أي عدد من الصفحات (سياسة الخصوصية، الاستبدال والاسترجاع، الشروط والأحكام، أو أي صفحة مخصصة) مع تهيئة SEO كاملة.</p>
                            </div>
                        </div>

                        <!-- Create Page with AI Helpers -->
                        <div class="border border-[#e3e9f0] rounded-xl p-5 bg-[#f7f9fc] space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#e3e9f0]">
                                <span class="text-xs font-bold text-[#0f2537]">إنشاء صفحة جديدة</span>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-xs text-[#4a6070] ml-1">توليد قالب جاهز:</span>
                                    <button type="button" onclick="generateAIPage('privacy_policy', 'pageContentInput', this)" class="px-2.5 py-1 rounded-lg bg-white border border-[#cfd9e3] hover:bg-[#eef6fc] text-xs font-medium text-[#0f2537] transition">
                                        سياسة الخصوصية
                                    </button>
                                    <button type="button" onclick="generateAIPage('refund_policy', 'pageContentInput', this)" class="px-2.5 py-1 rounded-lg bg-white border border-[#cfd9e3] hover:bg-[#eef6fc] text-xs font-medium text-[#0f2537] transition">
                                        الاستبدال والاسترجاع
                                    </button>
                                    <button type="button" onclick="generateAIPage('shipping_policy', 'pageContentInput', this)" class="px-2.5 py-1 rounded-lg bg-white border border-[#cfd9e3] hover:bg-[#eef6fc] text-xs font-medium text-[#0f2537] transition">
                                        الشحن والتوصيل
                                    </button>
                                    <button type="button" onclick="generateAIPage('terms_conditions', 'pageContentInput', this)" class="px-2.5 py-1 rounded-lg bg-white border border-[#cfd9e3] hover:bg-[#eef6fc] text-xs font-medium text-[#0f2537] transition">
                                        الشروط والأحكام
                                    </button>
                                    <button type="button" onclick="generateAIPage('about_page', 'pageContentInput', this)" class="px-2.5 py-1 rounded-lg bg-white border border-[#cfd9e3] hover:bg-[#eef6fc] text-xs font-medium text-[#0f2537] transition">
                                        من نحن
                                    </button>
                                </div>
                            </div>

                            <form action="{{ route('tenant.pages.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="has_page_placement" value="1">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">عنوان الصفحة *</label>
                                        <input type="text" name="title" id="pageTitleInput" required placeholder="مثال: سياسة الاستبدال والاسترجاع" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#0f2537] mb-1">الرابط المباشر (Slug)</label>
                                        <input type="text" name="slug" id="pageSlugInput" placeholder="refund-policy (اختياري)" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white font-mono dir-ltr">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-[#0f2537] mb-1">محتوى الصفحة *</label>
                                    <textarea name="content" id="pageContentInput" rows="5" required placeholder="اكتب محتوى الصفحة أو انقر على أي زر من القوالب الجاهزة أعلاه..." class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-white leading-relaxed"></textarea>
                                </div>

                                <!-- SEO Settings for Custom Page -->
                                <div class="bg-white border border-[#e3e9f0] rounded-xl p-3.5 space-y-3">
                                    <div class="flex items-center gap-1.5 text-xs font-bold text-[#0f2537]">
                                        <i class="fa-solid fa-magnifying-glass-chart text-[#1f6fa8]"></i>
                                        <span>إعدادات السيو (SEO) للصفحة</span>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#4a6070] mb-1">عنوان محركات البحث (Meta Title)</label>
                                            <input type="text" name="meta_title" id="pageMetaTitleInput" placeholder="يُترك فارغاً لاستخدام عنوان الصفحة" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-[#4a6070] mb-1">الكلمات المفتاحية (Keywords)</label>
                                            <input type="text" name="seo_keywords" id="pageSeoKeywordsInput" placeholder="سياسة الاسترجاع، شروط الاستبدال..." class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="block text-[11px] font-semibold text-[#4a6070] mb-1">وصف محركات البحث (Meta Description)</label>
                                            <input type="text" name="meta_description" id="pageMetaDescInput" maxlength="255" placeholder="وصف مختصر يظهر في نتائج بحث جوجل (يُستخلص تلقائياً إن تُرك فارغاً)" class="w-full text-xs px-3 py-2 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                    <div class="flex flex-wrap items-center gap-4 text-xs text-[#0f2537]">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_published" value="1" checked class="rounded border-[#cfd9e3]">
                                            <span>نشر الصفحة فوراً</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="show_in_footer" value="1" checked class="rounded border-[#cfd9e3]">
                                            <span>عرض في أسفل الموقع (Footer)</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="show_in_nav" value="1" checked class="rounded border-[#cfd9e3]">
                                            <span>عرض في القائمة العلوية</span>
                                        </label>
                                    </div>
                                    <button type="submit" class="px-5 py-2.5 bg-[#0f2537] hover:bg-[#1f6fa8] text-white font-semibold text-xs rounded-lg transition mr-auto">
                                        حفظ ونشر الصفحة
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Existing Pages List -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-[#0f2537]">الصفحات المخصصة ({{ $pages->count() }})</h4>
                            @if($pages->count() > 0)
                                <div class="border border-[#e3e9f0] rounded-xl overflow-x-auto bg-white">
                                    <table class="w-full text-right text-xs">
                                        <thead>
                                            <tr class="border-b border-[#eff3f8] text-[#4a6070]">
                                                <th class="py-3 px-4 font-semibold">العنوان</th>
                                                <th class="py-3 px-4 font-semibold">الرابط</th>
                                                <th class="py-3 px-4 font-semibold">SEO</th>
                                                <th class="py-3 px-4 font-semibold">الحالة</th>
                                                <th class="py-3 px-4 font-semibold text-left">إجراء</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#eff3f8]">
                                            @foreach($pages as $page)
                                                <tr class="hover:bg-[#f7f9fc]">
                                                    <td class="py-3 px-4 font-bold text-[#0f2537]">{{ $page->title }}</td>
                                                    <td class="py-3 px-4 font-mono text-xs text-[#4a6070] dir-ltr text-right">/p/{{ $page->slug }}</td>
                                                    <td class="py-3 px-4">
                                                        @if(!empty($page->meta_description) || !empty($page->meta_title))
                                                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-[#eef6fc] text-[#1f6fa8]">مهيأة ✓</span>
                                                        @else
                                                            <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-600">تلقائي</span>
                                                        @endif
                                                    </td>
                                                    <td class="py-3 px-4">
                                                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $page->is_published ? 'bg-[#dcfae5] text-[#04250e]' : 'bg-[#eef6fc] text-[#0f2537]' }}">
                                                            {{ $page->is_published ? 'منشور' : 'مسودة' }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 px-4 text-left whitespace-nowrap">
                                                        <div class="inline-flex items-center gap-1.5">
                                                            @if($page->is_published)
                                                                <a href="{{ $page->url }}" target="_blank" class="px-2 py-1 rounded-md text-[11px] font-semibold text-[#0f2537] bg-[#f7f9fc] border border-[#e3e9f0] hover:border-[#1f6fa8] transition" title="معاينة الصفحة">
                                                                    معاينة
                                                                </a>
                                                            @endif
                                                            <button type="button" onclick="copyTextValue('{{ $page->url }}', 'تم نسخ رابط الصفحة بنجاح')" class="text-[#4a6070] hover:text-[#1f6fa8] p-1.5 rounded hover:bg-[#eef6fc] text-xs transition" title="نسخ رابط الصفحة" aria-label="نسخ رابط الصفحة">
                                                                <i class="fa-regular fa-copy"></i>
                                                            </button>
                                                            <button type="button"
                                                                    onclick='openEditPageModal(@json($page))'
                                                                    class="text-[#4a6070] hover:text-[#0f2537] p-1.5 rounded hover:bg-[#eef6fc] text-xs transition"
                                                                    title="تعديل الصفحة" aria-label="تعديل الصفحة">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                            </button>
                                                            <form action="{{ route('tenant.pages.destroy', $page->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف الصفحة', 'هل أنت متأكد من حذف صفحة «{{ addslashes($page->title) }}»؟')" class="text-[#4a6070] hover:text-[#b91c1c] p-1.5 rounded hover:bg-[#ffedea] transition" title="حذف الصفحة" aria-label="حذف الصفحة">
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
                            @else
                                <div class="text-center py-8 text-xs text-[#4a6070] border border-dashed border-[#cfd9e3] rounded-xl">
                                    لا توجد صفحات مخصصة بعد. استخدم أزرار التوليد الجاهزة أعلاه لإنشاء سياسة الخصوصية أو الاسترجاع في ثوانٍ.
                                </div>
                            @endif
                        </div>
                    </div>

