            <!-- Edit Product Modal -->
            <div id="editProductModal" class="fixed inset-0 z-50 bg-[#0f2537]/45 hidden items-center justify-center p-4">
                <div class="bg-white rounded-xl border border-[#e3e9f0] shadow-lg max-w-lg w-full p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#eff3f8] pb-3">
                        <h3 class="text-sm font-bold text-[#0f2537]">تعديل بيانات المنتج</h3>
                        <button type="button" onclick="closeEditProductModal()" class="text-[#526575] hover:text-[#0f2537]"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form id="editProductForm" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">اسم المنتج *</label>
                                <input type="text" name="name" id="editProdName" required class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">تصنيف المنتج (Category)</label>
                                <input type="text" name="category" id="editProdCategory" placeholder="مثال: مقبلات، مشاوي" class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">الشارة (Badge)</label>
                                <input type="text" name="badge" id="editProdBadge" placeholder="الأكثر طلباً" class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">السعر الأصلي *</label>
                                <input type="number" step="0.01" name="price" id="editProdPrice" required class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] font-mono">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">سعر الخصم</label>
                                <input type="number" step="0.01" name="sale_price" id="editProdSalePrice" class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] font-mono">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-[#01003A]">صورة المنتج</label>
                            <div class="refak-dropzone border-2 border-dashed border-[#CBD5E1] hover:border-[#39176E] rounded-xl bg-[#FAFBFD] p-2.5 cursor-pointer transition flex items-center gap-3"
                                 data-dropzone-target="editProdFileInput"
                                 data-preview-img="editProdImgPreview"
                                 data-meta-label="editProdFileMeta">
                                <input type="file" id="editProdFileInput" name="image_file" accept="image/*" class="sr-only">
                                <div class="w-11 h-11 rounded-lg bg-white border border-[#E4EEF0] flex items-center justify-center overflow-hidden shrink-0">
                                    <img id="editProdImgPreview" src="" alt="" class="hidden w-full h-full object-cover">
                                    <i id="editProdImgPreviewFallback" class="fa-solid fa-camera text-sm text-[#39176E]"></i>
                                </div>
                                <div class="min-w-0 flex-1 text-right">
                                    <span class="text-xs font-bold text-[#01003A] block">تغيير الصورة (سحب أو ضغط)</span>
                                    <span id="editProdFileMeta" class="text-[11px] text-[#51627A] block truncate">أو لصق رابط URL أدناه</span>
                                </div>
                            </div>
                            <input type="text" name="image" id="editProdImage" class="w-full h-9 text-xs px-3 rounded-xl border border-[#D4DFEC] bg-[#FAFBFD] font-mono dir-ltr">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#0f2537] mb-1">الوصف</label>
                            <textarea name="description" id="editProdDesc" rows="2" class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]"></textarea>
                        </div>
                        <label class="flex items-center gap-2 text-xs text-[#0f2537] cursor-pointer">
                            <input type="checkbox" name="is_available" id="editProdAvail" value="1" class="rounded border-[#cfd9e3]">
                            <span>متاح للعرض في المتجر</span>
                        </label>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="closeEditProductModal()" class="px-4 h-9 rounded-lg text-xs font-semibold text-[#4a6070] bg-[#f7f9fc] border border-[#e3e9f0] hover:bg-[#eff4f9]">إلغاء</button>
                            <button type="submit" class="px-5 h-9 rounded-lg text-xs font-semibold bg-[#0f2537] hover:bg-[#1f6fa8] text-white transition">حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edit Page Modal -->
            <div id="editPageModal" class="fixed inset-0 z-50 bg-[#0f2537]/45 hidden items-center justify-center p-4">
                <div class="bg-white rounded-xl border border-[#e3e9f0] shadow-lg max-w-lg w-full p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#eff3f8] pb-3">
                        <h3 class="text-sm font-bold text-[#0f2537]">تعديل الصفحة التعريفية</h3>
                        <button type="button" onclick="closeEditPageModal()" class="text-[#526575] hover:text-[#0f2537]"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form id="editPageForm" method="POST" class="space-y-3 max-h-[80vh] overflow-y-auto pl-1">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">عنوان الصفحة *</label>
                                <input type="text" name="title" id="editPageTitle" required class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#0f2537] mb-1">الرابط (Slug)</label>
                                <input type="text" name="slug" id="editPageSlug" class="w-full h-9 text-[13px] px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] font-mono dir-ltr">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#0f2537] mb-1">المحتوى *</label>
                            <textarea name="content" id="editPageContent" rows="5" required class="w-full text-[13px] px-3 py-2 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc] leading-relaxed"></textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 border-t border-[#eff3f8]">
                            <div>
                                <label class="block text-[11px] font-semibold text-[#4a6070] mb-1">عنوان SEO للصفحة (Meta Title)</label>
                                <input type="text" name="meta_title" id="editPageMetaTitle" class="w-full h-9 text-xs px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-[#4a6070] mb-1">الكلمات المفتاحية (Keywords)</label>
                                <input type="text" name="seo_keywords" id="editPageSeoKeywords" class="w-full h-9 text-xs px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-semibold text-[#4a6070] mb-1">وصف SEO (Meta Description)</label>
                                <input type="text" name="meta_description" id="editPageMetaDesc" maxlength="255" class="w-full h-9 text-xs px-3 rounded-lg border border-[#cfd9e3] bg-[#f7f9fc]">
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-xs text-[#0f2537]">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_published" id="editPagePublished" value="1" class="rounded border-[#cfd9e3]">
                                <span>منشورة للعامة</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="show_in_footer" id="editPageShowFooter" value="1" class="rounded border-[#cfd9e3]">
                                <span>عرض في الفوتر</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="show_in_nav" id="editPageShowNav" value="1" class="rounded border-[#cfd9e3]">
                                <span>عرض في القائمة</span>
                            </label>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="closeEditPageModal()" class="px-4 h-9 rounded-lg text-xs font-semibold text-[#4a6070] bg-[#f7f9fc] border border-[#e3e9f0] hover:bg-[#eff4f9]">إلغاء</button>
                            <button type="submit" class="px-5 h-9 rounded-lg text-xs font-semibold bg-[#0f2537] hover:bg-[#1f6fa8] text-white transition">حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lead Details Modal -->
            <div id="leadDetailsModal" class="fixed inset-0 z-[70] bg-[#0f2537]/45 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="bg-white rounded-xl border border-[#e3e9f0] shadow-lg max-w-md w-full p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#eff3f8] pb-3">
                        <div class="flex items-center gap-2">
                            <h3 id="leadDetailName" class="text-sm font-bold text-[#0f2537]">تفاصيل الطلب</h3>
                            <span id="leadDetailStatusBadge" class="text-[11px] font-semibold px-2 py-0.5 rounded-md border"></span>
                        </div>
                        <button type="button" onclick="closeLeadDetailsModal()" class="text-[#526575] hover:text-[#0f2537]" aria-label="إغلاق">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="space-y-3 text-xs">
                        <div class="grid grid-cols-2 gap-3 bg-[#f7f9fc] p-3 rounded-xl border border-[#e3e9f0]">
                            <div>
                                <span class="text-[#526575] block">رقم الهاتف</span>
                                <strong id="leadDetailPhone" class="text-[#0f2537] dir-ltr inline-block font-mono tabular-nums mt-0.5">-</strong>
                            </div>
                            <div>
                                <span class="text-[#526575] block">تاريخ الإرسال</span>
                                <strong id="leadDetailDate" class="text-[#0f2537] tabular-nums mt-0.5 block">-</strong>
                            </div>
                            <div id="leadDetailEmailWrap" class="col-span-2 hidden">
                                <span class="text-[#526575] block">البريد الإلكتروني</span>
                                <strong id="leadDetailEmail" class="text-[#0f2537] dir-ltr inline-block font-mono mt-0.5">-</strong>
                            </div>
                            <div id="leadDetailAppointmentWrap" class="col-span-2 hidden">
                                <span class="text-[#526575] block">موعد الحجز</span>
                                <strong id="leadDetailAppointment" class="text-[#b45309] mt-0.5 block">-</strong>
                            </div>
                        </div>
                        <div>
                            <span class="text-[#4a6070] block mb-1 font-semibold">الخدمة / الموضوع</span>
                            <div id="leadDetailService" class="text-[#0f2537] font-semibold bg-white border border-[#e3e9f0] rounded-lg px-3 py-2">-</div>
                        </div>
                        <div>
                            <span class="text-[#4a6070] block mb-1 font-semibold">نص الرسالة والتفاصيل</span>
                            <div id="leadDetailMessage" class="text-[#0f2537] leading-relaxed bg-white border border-[#e3e9f0] rounded-lg px-3 py-2.5 whitespace-pre-line min-h-[60px]">-</div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#eff3f8]">
                        <button type="button" onclick="closeLeadDetailsModal()" class="px-4 h-9 rounded-lg text-xs font-semibold text-[#4a6070] bg-[#f7f9fc] border border-[#e3e9f0] hover:bg-[#eff4f9] transition">إغلاق</button>
                        <a id="leadDetailWhatsappBtn" href="#" target="_blank" class="hidden inline-flex items-center gap-1.5 px-4 h-9 rounded-lg text-xs font-semibold text-[#04250e] bg-[#dcfae5] border border-[#a7f3d0] hover:opacity-90 transition">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>مراسلة عبر واتساب</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Order Invoice Details Modal -->
            <div id="orderDetailsModal" class="fixed inset-0 z-[70] bg-[#01003A]/45 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="bg-white rounded-2xl border border-[#E4EEF0] shadow-xl max-w-md w-full p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EFF3F8] pb-3">
                        <div class="flex items-center gap-2">
                            <span id="orderDetailNumber" class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-[#EFE4FF] text-[#39176E]"></span>
                            <span id="orderDetailStatusBadge" class="text-[11px] font-bold px-2 py-0.5 rounded-md border"></span>
                        </div>
                        <button type="button" onclick="closeOrderDetailsModal()" class="text-[#51627A] hover:text-[#01003A]" aria-label="إغلاق">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="space-y-3 text-xs">
                        <div class="grid grid-cols-2 gap-3 bg-[#F6F9FF] p-3 rounded-xl border border-[#E4EEF0]">
                            <div>
                                <span class="text-[#51627A] block">العميل</span>
                                <strong id="orderDetailCustomer" class="text-[#01003A] mt-0.5 block">-</strong>
                            </div>
                            <div>
                                <span class="text-[#51627A] block">رقم الجوال</span>
                                <strong id="orderDetailPhone" class="text-[#01003A] font-mono dir-ltr inline-block mt-0.5">-</strong>
                            </div>
                            <div>
                                <span class="text-[#51627A] block">العنوان / الملاحظة</span>
                                <strong id="orderDetailAddress" class="text-[#01003A] mt-0.5 block">-</strong>
                            </div>
                            <div>
                                <span class="text-[#51627A] block">مصدر الزيارة</span>
                                <strong id="orderDetailUtm" class="text-[#39176E] mt-0.5 block">-</strong>
                            </div>
                        </div>

                        <div>
                            <span class="text-[#51627A] font-semibold block mb-1.5">الأصناف المطلوبة</span>
                            <div id="orderDetailItems" class="divide-y divide-[#EFF3F8] border border-[#E4EEF0] rounded-xl px-3 bg-white max-h-44 overflow-y-auto"></div>
                        </div>

                        <div class="bg-[#FAFBFD] border border-[#E4EEF0] rounded-xl p-3 space-y-1.5">
                            <div class="flex justify-between text-[#51627A]"><span>المجموع الفرعي:</span><strong id="orderDetailSubtotal" class="tabular-nums">-</strong></div>
                            <div id="orderDetailDiscountWrap" class="hidden flex justify-between text-emerald-700 font-bold"><span>الخصم (<span id="orderDetailCoupon"></span>):</span><strong id="orderDetailDiscount" class="tabular-nums">-</strong></div>
                            <div class="flex justify-between text-[#51627A]"><span>التوصيل:</span><strong id="orderDetailDelivery" class="tabular-nums">-</strong></div>
                            <div class="flex justify-between pt-2 border-t border-[#E4EEF0] text-sm font-extrabold text-[#01003A]"><span>الإجمالي النهائي:</span><span id="orderDetailTotal" class="text-[#FD6903] tabular-nums">-</span></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#EFF3F8]">
                        <button type="button" onclick="closeOrderDetailsModal()" class="px-4 h-9 rounded-xl text-xs font-semibold text-[#51627A] bg-[#F6F9FF] border border-[#E4EEF0]">إغلاق</button>
                        <a id="orderDetailWhatsappBtn" href="#" target="_blank" class="hidden inline-flex items-center gap-1.5 px-4 h-9 rounded-xl text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 hover:opacity-90">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>متابعة عبر واتساب</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Accessible Confirmation Modal (Replaces native confirm()) -->
            <div id="confirmActionModal" class="fixed inset-0 z-[70] bg-[#0f2537]/45 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
                <div class="bg-white rounded-xl border border-[#e3e9f0] shadow-lg max-w-sm w-full p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#ffedea] text-[#c4242a] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 id="confirmModalTitle" class="text-sm font-bold text-[#0f2537]">تأكيد الإجراء</h3>
                            <p id="confirmModalMessage" class="text-xs text-[#4a6070] leading-relaxed">هل أنت متأكد من المتابعة؟</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeConfirmModal()" class="px-4 h-9 rounded-lg text-xs font-semibold text-[#4a6070] bg-[#f7f9fc] border border-[#e3e9f0] hover:bg-[#eff4f9] transition">إلغاء</button>
                        <button type="button" id="confirmModalSubmitBtn" class="px-4 h-9 rounded-lg text-xs font-semibold bg-[#c4242a] text-white hover:bg-[#991b1b] transition">تأكيد الحذف</button>
                    </div>
                </div>
            </div>

