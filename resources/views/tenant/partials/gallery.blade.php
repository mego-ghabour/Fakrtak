                    <!-- TAB 6: GALLERY (معرض الصور) -->
                    <div id="tab-gallery" class="tab-content hidden space-y-6">
                        <div>
                            <h3 class="text-sm font-bold text-[#0f2537]">معرض الصور والأعمال</h3>
                            <p class="text-xs text-[#4a6070]">ارفع صور أعمالك أو صور المنتجات لتعرض في قسم المعرض على موقعك.</p>
                        </div>

                        <!-- Drag and drop upload card -->
                        <form id="galleryDropForm" action="{{ route('tenant.site.update') }}" method="POST" enctype="multipart/form-data" class="border-2 border-dashed border-[#D4DFEC] hover:border-[#39176E] rounded-2xl p-8 text-center bg-white space-y-3 transition shadow-[0_10px_30px_-20px_rgba(1,0,58,0.12)]">
                            @csrf
                            <input type="hidden" name="business_name" value="{{ $site->business_name }}">
                            <input type="hidden" name="subdomain" value="{{ $site->subdomain ?? $site->slug }}">
                            <input type="hidden" name="theme" value="{{ $site->theme }}">
                            <div class="w-12 h-12 rounded-2xl bg-[#EFE4FF] text-[#39176E] flex items-center justify-center mx-auto text-xl">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-[#01003A] block">اسحب الصور وأفلتها هنا أو اخترها من جهازك</span>
                                <span class="text-xs text-[#51627A] block mt-0.5">يدعم JPG, PNG, WEBP (حتى 5 ميجابايت لكل صورة)</span>
                            </div>
                            <input type="file" id="galleryFilesInput" name="gallery_files[]" multiple accept="image/*" required onchange="previewGallerySelection(this)" class="sr-only">
                            <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                                <label for="galleryFilesInput" class="cursor-pointer inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#F6F9FF] border border-[#D4DFEC] hover:border-[#39176E] text-xs font-bold text-[#01003A] transition">
                                    <i class="fa-regular fa-images text-[#39176E]"></i>
                                    <span>اختيار صور</span>
                                </label>
                                <button type="submit" class="px-5 py-2 bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-xs rounded-xl transition">
                                    بدء رفع الصور
                                </button>
                            </div>
                            <div id="gallerySelectionInfo" class="hidden text-xs font-bold text-[#39176E]"></div>
                            <div id="galleryPreviewStrip" class="hidden flex flex-wrap items-center justify-center gap-2 pt-2"></div>
                        </form>

                        <!-- Existing Gallery Grid -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-[#0f2537]">الصور الحالية بالمعرض ({{ count($site->gallery_items) }})</h4>

                            @if(!empty($site->gallery_items))
                                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                                    @foreach($site->gallery_items as $photo)
                                        <div class="group relative rounded-xl overflow-hidden border border-[#e3e9f0] bg-[#f7f9fc] aspect-square">
                                            <img src="{{ $photo['url'] }}" alt="Gallery Image" class="w-full h-full object-cover">
                                            <form action="{{ route('tenant.gallery.destroy', $photo['index']) }}" method="POST" class="absolute top-1.5 left-1.5 opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDeleteForm(this.closest('form'), 'حذف الصورة', 'هل أنت متأكد من حذف هذه الصورة من المعرض؟')" class="w-7 h-7 bg-white text-[#b91c1c] hover:bg-[#ffedea] border border-[#e3e9f0] rounded-md text-xs flex items-center justify-center" title="حذف الصورة" aria-label="حذف الصورة">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-xs text-[#4a6070] border border-dashed border-[#cfd9e3] rounded-xl">
                                    لا توجد صور مضافة بالمعرض بعد.
                                </div>
                            @endif
                        </div>
                    </div>

