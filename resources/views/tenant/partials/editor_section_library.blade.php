<!-- Refak Section Library Modal (+ إضافة قسم جديد) -->
<div id="sectionLibraryModal" class="fixed inset-0 z-[75] bg-[#01003A]/55 backdrop-blur-xs hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="sectionLibraryTitle">
    <div class="bg-white rounded-3xl border border-[#E4EEF0] shadow-2xl max-w-3xl w-full overflow-hidden flex flex-col max-h-[88vh]">
        <!-- Header -->
        <div class="px-6 py-4 bg-gradient-to-l from-[#39176E] to-[#01003A] text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center">
                    <i class="fa-solid fa-wand-magic-sparkles text-[#FD6903]"></i>
                </span>
                <div>
                    <h3 id="sectionLibraryTitle" class="text-sm font-extrabold font-display">مكتبة الأقسام الجاهزة والمخصصة</h3>
                    <p class="text-[11px] text-white/75">أضف قسماً مخصصاً جديداً أو أعد تفعيل أحد أقسام المتجر بنقرة واحدة</p>
                </div>
            </div>
            <button type="button" onclick="closeSectionLibraryModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition" aria-label="إغلاق">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="p-6 overflow-y-auto custom-scrollbar space-y-6 text-right">
            <!-- Group 1: Unlimited Custom Sections -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-extrabold text-[#01003A] flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#FD6903]"></span>
                        <span>أقسام مخصصة جديدة (غير محدودة)</span>
                    </h4>
                    <span class="text-[11px] text-[#51627A]">تُضاف فوراً لصفحتك وتُعدَّل بحرية كاملة</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button type="button" onclick="addCustomSection('split')" class="group text-right p-4 rounded-2xl border border-[#E4EEF0] hover:border-[#39176E] bg-[#F6F9FF]/60 hover:bg-[#EFE4FF]/35 transition flex items-start gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#EFE4FF] text-[#39176E] group-hover:bg-[#39176E] group-hover:text-white flex items-center justify-center shrink-0 transition">
                            <i class="fa-solid fa-table-columns text-sm"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <strong class="text-xs font-bold text-[#01003A] block">قسم نص وصورة مرن</strong>
                            <span class="text-[11px] text-[#51627A] block mt-0.5 leading-relaxed">عنوان وفقرة ونقاط مميزة مع صورة جانبية وزر دعوة للطلب.</span>
                        </div>
                    </button>

                    <button type="button" onclick="addCustomSection('banner')" class="group text-right p-4 rounded-2xl border border-[#E4EEF0] hover:border-[#39176E] bg-[#F6F9FF]/60 hover:bg-[#EFE4FF]/35 transition flex items-start gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#FFF0E5] text-[#FD6903] group-hover:bg-[#FD6903] group-hover:text-white flex items-center justify-center shrink-0 transition">
                            <i class="fa-solid fa-bullhorn text-sm"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <strong class="text-xs font-bold text-[#01003A] block">بانر عرض وإعلان عريض</strong>
                            <span class="text-[11px] text-[#51627A] block mt-0.5 leading-relaxed">شريط ترويجي مميز لعروض الموسم أو باقات الخدمة السريعة.</span>
                        </div>
                    </button>

                    <button type="button" onclick="addCustomSection('video')" class="group text-right p-4 rounded-2xl border border-[#E4EEF0] hover:border-[#39176E] bg-[#F6F9FF]/60 hover:bg-[#EFE4FF]/35 transition flex items-start gap-3">
                        <span class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 group-hover:bg-rose-600 group-hover:text-white flex items-center justify-center shrink-0 transition">
                            <i class="fa-brands fa-youtube text-sm"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <strong class="text-xs font-bold text-[#01003A] block">قسم فيديو تعريفي</strong>
                            <span class="text-[11px] text-[#51627A] block mt-0.5 leading-relaxed">تضمين احترافي لفيديو يوتيوب أو فيميو يعرّف بنشاطك أو منتجاتك.</span>
                        </div>
                    </button>

                    <button type="button" onclick="addCustomSection('highlights')" class="group text-right p-4 rounded-2xl border border-[#E4EEF0] hover:border-[#39176E] bg-[#F6F9FF]/60 hover:bg-[#EFE4FF]/35 transition flex items-start gap-3">
                        <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center shrink-0 transition">
                            <i class="fa-solid fa-table-cells-large text-sm"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <strong class="text-xs font-bold text-[#01003A] block">بطاقات مميزات وخطوات</strong>
                            <span class="text-[11px] text-[#51627A] block mt-0.5 leading-relaxed">شبكة بطاقات مرقمة لإبراز المزايا أو الضمانات أو الباقات.</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Group 2: Built-in Standard Store Sections -->
            <div class="space-y-3 pt-4 border-t border-[#EFF3F8]">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-extrabold text-[#01003A] flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#39176E]"></span>
                        <span>أقسام القالب القياسية</span>
                    </h4>
                    <span class="text-[11px] text-[#51627A]">أعد إضافتها بضغطة زر إذا كانت محذوفة أو انتقل لتعديلها مباشرة</span>
                </div>

                <div id="libraryStandardSectionsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                    @foreach($sectionTitles as $libKey => $libInfo)
                        <button type="button"
                                onclick="handleLibraryStandardAction('{{ $libKey }}')"
                                data-lib-key="{{ $libKey }}"
                                class="library-std-btn text-right p-3 rounded-xl border border-[#E4EEF0] hover:border-[#39176E] bg-white transition flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-[#F6F9FF] text-[#39176E] flex items-center justify-center text-xs shrink-0">
                                    <i class="fa-solid {{ $libInfo['icon'] ?? 'fa-layer-group' }}"></i>
                                </span>
                                <span class="text-xs font-bold text-[#01003A] truncate">{{ $libInfo['name'] }}</span>
                            </div>
                            <span class="lib-status-badge text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0"></span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-3.5 border-t border-[#EFF3F8] bg-[#F6F9FF] flex items-center justify-between text-xs text-[#51627A]">
            <span>يمكنك سحب الأقسام لإعادة ترتيبها في أي وقت</span>
            <button type="button" onclick="closeSectionLibraryModal()" class="px-4 py-2 rounded-xl font-bold bg-white border border-[#D4DFEC] text-[#01003A] hover:border-[#39176E] transition">إغلاق</button>
        </div>
    </div>
</div>
