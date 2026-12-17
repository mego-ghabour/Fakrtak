@extends('layouts.admin')

@section('title', 'إطلاق موقع جديد')
@section('page_title', 'إطلاق موقع جديد')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('sites.index') }}" class="text-xs text-slate-500 hover:text-slate-900 flex items-center gap-1 font-bold">
                    <i class="fa-solid fa-arrow-right"></i> العودة للمواقع المنشأة
                </a>
            </div>
            <h2 class="text-xl font-black text-slate-900">إنشاء موقع إلكتروني في 5 دقائق</h2>
            <p class="text-xs text-slate-500 mt-0.5">اختر الثيم، أدخل بيانات نشاط عميلك، وانقر نشر ليصبح موقعه جاهزاً فوراً.</p>
        </div>

        <!-- Magic autofill button -->
        <button type="button" onclick="fillDemoData()" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-stone-950 px-4 py-2.5 rounded-xl text-xs font-bold transition">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            <span>تعبئة بيانات تجريبية سريعة</span>
        </button>
    </div>

    <form action="{{ route('sites.store') }}" method="POST" enctype="multipart/form-data" id="siteForm" class="space-y-6">
        @csrf

        <!-- STEP 1: Select Theme -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">1</span>
                    <h3 class="text-base font-bold text-slate-900">اختر قالب وثيم التصميم (11 قالباً وتصميماً حياً)</h3>
                </div>
                <span class="text-xs text-slate-400">يمكنك تبديل الثيم في أي وقت لاحقاً بضغطة زر</span>
            </div>

            <input type="hidden" name="theme" id="selectedThemeInput" value="{{ old('theme', $selectedTheme) }}">

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3" id="themesGrid">
                @foreach($themes as $key => $theme)
                    @php
                        $isSelected = (old('theme', $selectedTheme) === $key);
                    @endphp
                    <div onclick="selectTheme('{{ $key }}', '{{ $theme['primary_color'] }}', '{{ $theme['secondary_color'] }}')"
                         id="theme-card-{{ $key }}"
                         class="theme-card cursor-pointer rounded-xl p-3 border-2 transition relative flex flex-col justify-between text-right {{ $isSelected ? 'border-slate-900 bg-slate-50' : 'border-slate-200 hover:border-slate-300 bg-white' }}">
                        
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-sm" style="background-color: {{ $theme['primary_color'] }}">
                                <i class="fa-solid {{ $theme['icon'] }}"></i>
                            </span>
                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-700">
                                {{ $theme['badge'] ?? $theme['category'] }}
                            </span>
                        </div>

                        <div>
                            <h4 class="font-bold text-xs text-slate-900 leading-tight">{{ $theme['style_name'] ?? $theme['name'] }}</h4>
                            <span class="text-[10px] text-slate-500 block mt-0.5">{{ $theme['category'] }}</span>
                            @if(!empty($theme['suitable_label']))
                                <p class="text-[10px] text-slate-600 mt-1.5 leading-relaxed">
                                    <strong class="text-slate-800">مناسب لـ:</strong> {{ $theme['suitable_label'] }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[10px]">
                            <span class="text-slate-400">اللون المقترح</span>
                            <span class="w-3.5 h-3.5 rounded-full border border-slate-200" style="background-color: {{ $theme['primary_color'] }}"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- STEP 2: Basic Business Information & Branding -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">2</span>
                <h3 class="text-base font-bold text-slate-900">هوية النشاط والألوان والشعار</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">اسم النشاط أو الشركة <span class="text-rose-500">*</span></label>
                    <input type="text" name="business_name" id="business_name" value="{{ old('business_name') }}" required
                           placeholder="مثال: شركة آفاق للمقاولات العامة"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">نوع ونشاط المتجر (Business Activity)</label>
                    <select name="business_type" class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none bg-white">
                        @foreach($activities ?? [] as $aKey => $a)
                            <option value="{{ $aKey }}" {{ old('business_type', $selectedActivity ?? 'corporate') === $aKey ? 'selected' : '' }}>
                                {{ $a['name'] }} &mdash; ({{ $a['category'] }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">الرابط المخصص (Slug) <span class="text-slate-400 font-normal">(اختياري، يولد تلقائياً)</span></label>
                    <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden focus-within:border-slate-500">
                        <span class="bg-slate-100 text-slate-500 px-3 py-2.5 text-xs dir-ltr">/site/</span>
                        <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                               placeholder="afaq-contracting"
                               class="w-full text-sm px-3 py-2.5 focus:outline-none text-left dir-ltr">
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">الشعار اللفظي أو السلوجان (Tagline)</label>
                    <input type="text" name="tagline" id="tagline" value="{{ old('tagline') }}"
                           placeholder="مثال: ريادة وإتقان في البناء والتشييد بأعلى المعايير العالمية"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">رفع شعار الموقع (Logo)</label>
                    <input type="file" name="logo_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200 cursor-pointer border border-slate-200 rounded-xl p-1">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">اللون الرئيسي (Primary Color)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="primary_color" id="primary_color" value="{{ old('primary_color', '#0f172a') }}"
                               class="w-12 h-10 rounded-xl border border-slate-200 cursor-pointer p-0.5">
                        <input type="text" id="primary_color_text" value="{{ old('primary_color', '#0f172a') }}"
                               oninput="document.getElementById('primary_color').value = this.value"
                               class="w-32 text-xs border border-slate-200 rounded-xl px-3 py-2 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">اللون الثانوي (Secondary Color)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="secondary_color" id="secondary_color" value="{{ old('secondary_color', '#475569') }}"
                               class="w-12 h-10 rounded-xl border border-slate-200 cursor-pointer p-0.5">
                        <input type="text" id="secondary_color_text" value="{{ old('secondary_color', '#475569') }}"
                               oninput="document.getElementById('secondary_color').value = this.value"
                               class="w-32 text-xs border border-slate-200 rounded-xl px-3 py-2 focus:outline-none">
                    </div>
                </div>
            </div>
        </div>

        <!-- STEP 3: Hero Section & Call To Action -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">3</span>
                <h3 class="text-base font-bold text-slate-900">القسم الرئيسي (Hero Header)</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">الشارة الترويجية (Badge)</label>
                    <input type="text" name="hero_badge" id="hero_badge" value="{{ old('hero_badge') }}"
                           placeholder="مثال: الخيار الأول للشركات في المملكة"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">نص زر الإجراء (CTA Button)</label>
                    <input type="text" name="cta_text" id="cta_text" value="{{ old('cta_text', 'تواصل معنا الآن') }}"
                           placeholder="مثال: احجز موعدك / اطلب عرض سعر"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">الوصف الرئيسي في واجهة الموقع</label>
                    <textarea name="hero_description" id="hero_description" rows="2"
                              placeholder="فقرة تعريفية تشرح ما تقدمه المنشأة باختصار..."
                              class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">{{ old('hero_description') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">صورة الواجهة الرئيسية</label>
                    <input type="file" name="hero_image_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200 cursor-pointer border border-slate-200 rounded-xl p-1 mb-2">
                    <span class="text-[10px] text-slate-400 block mb-1">أو أدخل رابط صورة مباشرة من الإنترنت:</span>
                    <input type="url" name="hero_image" id="hero_image" value="{{ old('hero_image') }}"
                           placeholder="https://images.unsplash.com/..."
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left">
                </div>
            </div>
        </div>

        <!-- STEP 4: Services / Products -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">4</span>
                    <h3 class="text-base font-bold text-slate-900">الخدمات أو المنتجات</h3>
                </div>
                <button type="button" onclick="addServiceRow()" class="text-xs text-slate-800 hover:text-slate-900 font-bold flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> إضافة خدمة
                </button>
            </div>

            <div id="servicesContainer" class="space-y-3">
                <div class="service-row bg-slate-50 p-4 rounded-xl border border-slate-200 relative">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">عنوان الخدمة</label>
                            <input type="text" name="services_titles[]" placeholder="اسم الخدمة" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">السعر أو الملاحظة</label>
                            <input type="text" name="services_prices[]" placeholder="مثال: يبدأ من 100 ر.س" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">وصف موجز</label>
                            <input type="text" name="services_descs[]" placeholder="تفاصيل سريعة..." class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STEP 5: Contact & WhatsApp -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-4">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                <span class="w-6 h-6 rounded-md bg-slate-900 text-white text-xs font-bold flex items-center justify-center">5</span>
                <h3 class="text-base font-bold text-slate-900">بيانات التواصل والواتساب</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-brands fa-whatsapp text-emerald-600"></i> رقم الواتساب (مع كود الدولة)
                    </label>
                    <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}"
                           placeholder="966500000000"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-phone text-slate-700"></i> رقم الهاتف للاتصال
                    </label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                           placeholder="+966 50 000 0000"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left tabular-nums">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           placeholder="contact@business.sa"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none dir-ltr text-left">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">العنوان والموقع الجغرافي</label>
                    <input type="text" name="address" id="address" value="{{ old('address') }}"
                           placeholder="الرياض - حي العليا - طريق الملك فهد"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">ساعات العمل</label>
                    <input type="text" name="working_hours" id="working_hours" value="{{ old('working_hours') }}"
                           placeholder="السبت - الخميس: 9 ص - 9 م"
                           class="w-full text-sm border border-slate-200 rounded-xl px-3.5 py-2.5 focus:border-slate-500 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Submit Button Bar -->
        <div class="sticky bottom-4 z-20 bg-white border border-slate-200 p-4 rounded-2xl flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                <span class="text-xs font-bold text-slate-700">جاهز للنشر الفوري برابط مخصص</span>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('sites.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                    إلغاء
                </a>
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm px-8 py-3 rounded-xl transition">
                    <i class="fa-solid fa-rocket mr-1.5"></i> نشر الموقع في 5 دقائق
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function selectTheme(key, primary, secondary) {
        document.getElementById('selectedThemeInput').value = key;
        
        document.querySelectorAll('.theme-card').forEach(el => {
            el.classList.remove('border-slate-900', 'bg-slate-50');
            el.classList.add('border-slate-200', 'bg-white');
        });

        const activeCard = document.getElementById('theme-card-' + key);
        if (activeCard) {
            activeCard.classList.remove('border-slate-200', 'bg-white');
            activeCard.classList.add('border-slate-900', 'bg-slate-50');
        }

        document.getElementById('primary_color').value = primary;
        document.getElementById('primary_color_text').value = primary;
        document.getElementById('secondary_color').value = secondary;
        document.getElementById('secondary_color_text').value = secondary;
    }

    document.getElementById('primary_color').addEventListener('input', function() {
        document.getElementById('primary_color_text').value = this.value;
    });
    document.getElementById('secondary_color').addEventListener('input', function() {
        document.getElementById('secondary_color_text').value = this.value;
    });

    function addServiceRow(title = '', price = '', desc = '') {
        const container = document.getElementById('servicesContainer');
        const row = document.createElement('div');
        row.className = 'service-row bg-slate-50 p-4 rounded-xl border border-slate-200 relative';
        row.innerHTML = `
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">عنوان الخدمة</label>
                    <input type="text" name="services_titles[]" value="${title}" placeholder="اسم الخدمة" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">السعر أو الملاحظة</label>
                    <input type="text" name="services_prices[]" value="${price}" placeholder="مثال: يبدأ من 100 ر.س" class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">وصف موجز</label>
                    <input type="text" name="services_descs[]" value="${desc}" placeholder="تفاصيل سريعة..." class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 bg-white">
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-[10px] text-rose-500 hover:text-rose-700 font-semibold mt-2 inline-flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> حذف هذه الخدمة
            </button>
        `;
        container.appendChild(row);
    }

    function fillDemoData() {
        const selectedTheme = document.getElementById('selectedThemeInput').value;

        if (selectedTheme === 'restaurant') {
            document.getElementById('business_name').value = 'مطعم وكافيه ديوانية الأصالة';
            document.getElementById('slug').value = 'diwan-asala-' + Math.floor(Math.random() * 900 + 100);
            document.getElementById('tagline').value = 'مذاق القهوة العربية الأصيلة وأشهى المأكولات التراثية';
            document.getElementById('hero_badge').value = 'جلسات عائلية فاخرة';
            document.getElementById('hero_description').value = 'عيش تجربة الضيافة الأصيلة مع أشهى الأطباق المحضرة يومياً بكل حب وإتقان في أجواء تراثية دافئة.';
            document.getElementById('hero_image').value = 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80';
            document.getElementById('cta_text').value = 'احجز طاولتك الآن';
            document.getElementById('phone').value = '+966512348888';
            document.getElementById('whatsapp').value = '+966512348888';
            document.getElementById('email').value = 'info@asala-cafe.sa';
            document.getElementById('address').value = 'الرياض - طريق الأمير تركي الأول - مجمع حطين';
            document.getElementById('working_hours').value = 'يومياً: 6:00 ص - 1:00 ص';

            const container = document.getElementById('servicesContainer');
            container.innerHTML = '';
            addServiceRow('إفطار الأصالة الملكي', '85 ر.س', 'فول، فلافل، بيض بالفرن، أجبان فاخرة، مع شاي خادر');
            addServiceRow('قهوة عربية شقراء مع تمور ملكية', '45 ر.س', 'دلة قهوة بهيل وزعفران مع صحن خلاص وسكري فاخر');
            addServiceRow('مشويات مشكلة على الفحم', '120 ر.س', 'ريش، كباب، وشيش طاووق مع حمص وتبولة وخبز تنور');
        } else if (selectedTheme === 'medical') {
            document.getElementById('business_name').value = 'مجمع د. طارق لطب وجراحة العيون والليزك';
            document.getElementById('slug').value = 'dr-tariq-eyes-' + Math.floor(Math.random() * 900 + 100);
            document.getElementById('tagline').value = 'رؤية أوضح لحياة أفضل بأحدث تقنيات الفيمتو ليزك الألمانية';
            document.getElementById('hero_badge').value = 'فحص قاع العين وتصحيح النظر بدون ألم';
            document.getElementById('hero_description').value = 'نقدم أحدث الحلول الطبية وجراحات اليوم الواحد لتصحيح النظر والماء الأبيض والقرنية المخروطية بكوادر استشارية معتمدة.';
            document.getElementById('hero_image').value = 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80';
            document.getElementById('cta_text').value = 'احجز موعد الكشف عبر واتساب';
            document.getElementById('phone').value = '+966599887766';
            document.getElementById('whatsapp').value = '+966599887766';
            document.getElementById('email').value = 'care@drtariq-eyes.sa';
            document.getElementById('address').value = 'الرياض - طريق خريص - بجوار مدينة الملك فهد الطبية';
            document.getElementById('working_hours').value = 'السبت - الخميس: 9 ص - 9 م';

            const container = document.getElementById('servicesContainer');
            container.innerHTML = '';
            addServiceRow('عملية تصحيح النظر بالفيمتو سمايل', 'عرض 4500 ر.س', 'أحدث تقنية ألمانية بدون شق جراحي وعودة فورية للحياة الطبيعية');
            addServiceRow('الفحص الشامل لضغط وقاع العين', '250 ر.س', 'فحص بالكمبيوتر والذكاء الاصطناعي للكشف المبكر عن اعتلال الشبكية');
            addServiceRow('علاج جفاف العين بالضوء النبضي IRPL', '350 ر.س للجلسة', 'جلسات علاجية متطورة لتحفيز الغدد الدمعية بدون أدوية');
        } else {
            document.getElementById('business_name').value = 'شركة المدار المتطورة للحلول اللوجستية';
            document.getElementById('slug').value = 'almadar-logistics-' + Math.floor(Math.random() * 900 + 100);
            document.getElementById('tagline').value = 'شريكك الاستراتيجي في سلاسل الإمداد والشحن السريع بالمملكة';
            document.getElementById('hero_badge').value = 'تغطية شاملة لأكثر من 40 مدينة بالمملكة';
            document.getElementById('hero_description').value = 'نربط أعمالك بعملائك عبر أسطول نقل حديث وشبكة مستودعات مبردة ومجهزة بأحدث أنظمة التتبع الذكي والفوري للشحنات.';
            document.getElementById('hero_image').value = 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80';
            document.getElementById('cta_text').value = 'اطلب عرض سعر مخصص لشركتك';
            document.getElementById('phone').value = '+966920011223';
            document.getElementById('whatsapp').value = '+966500112233';
            document.getElementById('email').value = 'sales@almadar-logistics.sa';
            document.getElementById('address').value = 'جدة - المدينة الصناعية الثانية - مبنى الخدمات اللوجستية';
            document.getElementById('working_hours').value = 'خدمة العملاء: 24/7 على مدار الساعة';

            const container = document.getElementById('servicesContainer');
            container.innerHTML = '';
            addServiceRow('الشحن السريع بين المدن (B2B)', 'أسعار خاصة للمؤسسات', 'توصيل في أقل من 24 ساعة مع تأمين كامل وتتبع دقيق');
            addServiceRow('التخزين اللوجستي وإدارة المخزون', 'حسب المساحة الشهرية', 'مستودعات جافة ومبردة مجهزة بأنظمة ERP وكاميرات مراقبة');
            addServiceRow('التخليص الجمركي والشحن الدولي', 'استشارات مجانية', 'إنهاء المعاملات الجمركية في كافة الموانئ والمطارات بكفاءة');
        }
    }
</script>
@endsection
