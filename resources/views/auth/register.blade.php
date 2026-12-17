<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إطلاق موقعك التجاري في 5 دقائق - منصة فكرتي WaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; }
        ::selection { background-color: #0f172a; color: #ffffff; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-10 px-4 selection:bg-slate-900 selection:text-white">

    <div class="max-w-2xl mx-auto space-y-6">
        <!-- Brand Header -->
        <div class="text-center space-y-2">
            <a href="/" class="inline-flex items-center gap-2 mb-2">
                <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center text-xl font-black">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </a>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900">أطلق موقع نشاطك التجاري في 5 دقائق</h1>
            <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                اختر نوع نشاطك، أدخل بياناتك، وسيتم تفعيل موقعك فوراً باشتراك دائم لمرة واحدة بدون باقات أو رسوم شهرية.
            </p>
        </div>

        @if(isset($errors) && $errors->any())
            <div class="bg-white border border-rose-300 text-rose-900 text-xs px-4 py-3 rounded-xl font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Registration & Provisioning Form -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 space-y-6">
            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf

                <!-- STEP 1: Choose Sector / Activity -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label for="activitySelect" class="block text-xs font-bold text-slate-800">
                            1. اختر نوع نشاطك التجاري:
                        </label>
                        <span class="text-[11px] text-slate-500 font-medium">لتجهيز نظام ومحتوى نشاطك المخصص</span>
                    </div>

                    <div class="relative">
                        <select name="business_type" id="activitySelect" onchange="onActivityChange(this.value, true)"
                                class="w-full text-xs sm:text-sm font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-4 py-3.5 pl-10 focus:border-slate-800 focus:ring-1 focus:ring-slate-800 focus:outline-none appearance-none cursor-pointer transition shadow-sm">
                            <optgroup label="الأنشطة والقطاعات التجارية">
                                @foreach($activities as $aKey => $a)
                                    @php
                                        $isChosen = old('business_type', $selectedActivity ?? 'restaurant') === $aKey;
                                    @endphp
                                    <option value="{{ $aKey }}" data-default-theme="{{ $a['default_theme'] ?? 'corporate' }}" {{ $isChosen ? 'selected' : '' }}>
                                        {{ $a['name'] }} &mdash; ({{ $a['category'] }})
                                    </option>
                                @endforeach
                            </optgroup>
                        </select>
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>

                    <!-- Additional input shown when 'other' is selected -->
                    <div id="otherActivityContainer" class="{{ old('business_type', $selectedActivity ?? '') === 'other' ? '' : 'hidden' }} space-y-2 p-3.5 rounded-xl border border-dashed border-amber-300 bg-amber-50/70 transition">
                        <label for="customActivityInput" class="block text-xs font-bold text-amber-900">
                            حدد نوع أو تخصص نشاطك التجاري:
                        </label>
                        <input type="text" name="custom_activity_name" id="customActivityInput" value="{{ old('custom_activity_name') }}"
                               placeholder="مثال: متجر عطور وبخور، مدرسة تدريب، ورشة نجارة وديكور..."
                               class="w-full text-xs sm:text-sm border border-amber-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-amber-600 focus:outline-none">
                        <p class="text-[11px] text-amber-700 leading-relaxed">سنقوم بتهيئة موقعك بنظام مرن يناسب تخصصك، مع إمكانية تعديل وتخصيص الأقسام والخدمات بالكامل لاحقاً من لوحة التحكم.</p>
                    </div>

                    <!-- Dynamic Activity Info Box -->
                    <div id="activityInfoBox" class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs text-slate-700 flex items-start gap-3 transition">
                        <div id="activityIconWrap" class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center text-xs shrink-0 mt-0.5">
                            <i id="activityInfoIcon" class="fa-solid fa-utensils"></i>
                        </div>
                        <div class="space-y-0.5 flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <strong id="activityInfoTitle" class="font-bold text-slate-900 text-xs">نظام المطاعم والكافيهات الذكي</strong>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-semibold">نشاط تجاري</span>
                            </div>
                            <p id="activityInfoDesc" class="text-[11px] text-slate-500 leading-relaxed">
                                يتضمن موقعك منيو تفاعلي بالصور والأسعار، تصنيفات أطعمة ومشروبات، حجز طاولات، ونظام طلب فوري بالواتساب.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Choose Store Design Theme (Independent from Activity!) -->
                <div class="space-y-3 pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <label for="themeSelect" class="block text-xs font-bold text-slate-800">
                            2. اختر قالب وثيم التصميم للمتجر:
                        </label>
                        <span class="text-[11px] text-slate-500 font-medium">الستايل البصري للموقع (يمكن تغييره بأي وقت)</span>
                    </div>

                    <div class="relative">
                        <select name="theme" id="themeSelect" onchange="onThemeChange(this.value)"
                                class="w-full text-xs sm:text-sm font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-4 py-3.5 pl-10 focus:border-slate-800 focus:ring-1 focus:ring-slate-800 focus:outline-none appearance-none cursor-pointer transition shadow-sm">
                            @foreach($themes as $tKey => $t)
                                @php
                                    $isThemeChosen = old('theme', $selectedTheme ?? 'restaurant') === $tKey;
                                @endphp
                                <option value="{{ $tKey }}" {{ $isThemeChosen ? 'selected' : '' }}>
                                    {{ $t['name'] }} &mdash; ({{ $t['category'] }})
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>

                    <div id="themeInfoBox" class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/60 text-xs text-slate-600 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span id="themeDescriptionText" class="text-[11px] leading-relaxed">تصميم متوازن، فخم واحترافي بأقسام منسقة ومساحات مريحة للعين وشريط تفاعلي متقدم.</span>
                            <span id="themeBadgeText" class="px-2 py-0.5 rounded text-[10px] bg-slate-200 text-slate-800 font-bold shrink-0 mr-2">عصري</span>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70 text-[11px] text-slate-700">
                            <strong class="text-slate-900">مناسب للأنشطة التالية:</strong>
                            <span id="themeSuitableText">الشركات والمؤسسات، الاستشارات والمقاولات، التجارة والتجزئة</span>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: Business & Personal Info -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <span class="block text-xs font-bold text-slate-800">
                        3. بيانات النشاط والتواصل:
                    </span>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label id="businessNameLabel" class="block text-xs font-bold text-slate-700 mb-1">اسم المطعم أو الكافيه <span class="text-rose-500">*</span></label>
                            <input type="text" name="business_name" id="businessNameInput" value="{{ old('business_name') }}" required
                                   placeholder="مثال: مطعم شواية الديرة"
                                   class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-slate-600 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">اسمك الكريم (المالك) <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   placeholder="مثال: فهد الدوسري"
                                   class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-slate-600 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">رقم الواتساب لاستقبال الطلبات <span class="text-rose-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required
                                   placeholder="0500000000"
                                   class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-slate-600 focus:outline-none dir-ltr text-left tabular-nums">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">البريد الإلكتروني للدخول <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="fahad@store.sa"
                                   class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                        </div>

                        <div class="sm:col-span-2">
                            <div class="flex items-center justify-between mb-1">
                                <label for="subdomainInput" class="block text-xs font-bold text-slate-700">رابط موقعك المختصر (Subdomain) <span class="text-slate-400 font-normal">(اختياري - بالإنجليزية)</span></label>
                                <span class="text-[11px] text-slate-400">يُنشأ تلقائياً إذا تُرك فارغاً</span>
                            </div>
                            <div class="flex items-center border border-slate-300 rounded-xl overflow-hidden focus-within:border-slate-700 bg-white dir-ltr">
                                <input type="text" name="subdomain" id="subdomainInput" value="{{ old('subdomain') }}"
                                       oninput="onSubdomainInput(this)"
                                       placeholder="my-business"
                                       class="w-full text-xs sm:text-sm px-3.5 py-2.5 focus:outline-none text-left font-mono">
                                <span class="bg-slate-50 border-r border-slate-200 text-slate-500 px-3 py-2.5 text-xs font-mono shrink-0">.{{ config('app.main_domain', 'fakrtak.com') }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">كلمة المرور <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input type="password" name="password" id="registerPassword" required
                                       placeholder="••••••••"
                                       class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 pr-10 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                                <button type="button" onclick="togglePasswordVisibility('registerPassword', 'regPassToggleIcon')" 
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition focus:outline-none cursor-pointer"
                                        title="إظهار / إخفاء كلمة المرور">
                                    <i id="regPassToggleIcon" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">تأكيد كلمة المرور <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="registerPasswordConfirm" required
                                       placeholder="••••••••"
                                       class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 pr-10 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                                <button type="button" onclick="togglePasswordVisibility('registerPasswordConfirm', 'regPassConfirmToggleIcon')" 
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition focus:outline-none cursor-pointer"
                                        title="إظهار / إخفاء كلمة المرور">
                                    <i id="regPassConfirmToggleIcon" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm py-3.5 rounded-xl transition">
                        <i class="fa-solid fa-rocket mr-1.5"></i> أطلق موقعي الآن (تفعيل دائم)
                    </button>
                    <p class="text-[11px] text-slate-400 text-center mt-2">
                        اشتراك موحّد لمرة واحدة بدون رسوم شهرية &bull; يمكنك تعديل أي معلومة في أي وقت
                    </p>
                </div>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                لديك حساب بالفعل؟ 
                <a href="{{ route('login') }}" class="font-bold text-slate-900 hover:underline">
                    تسجيل الدخول &larr;
                </a>
            </div>
        </div>

        <div class="text-center text-xs text-slate-400">
            <a href="/" class="hover:text-slate-600 transition">&larr; العودة للصفحة الرئيسية</a>
        </div>
    </div>

    <script>
        const activityData = {
            restaurant: {
                title: 'المطاعم والكافيهات والأغذية',
                icon: 'fa-utensils',
                desc: 'منيو تفاعلي بالأطباق والأسعار، تصنيفات أطعمة ومشروبات، حجز طاولات، ونظام طلب فوري بالواتساب.',
                label: 'اسم المطعم أو الكافيه',
                placeholder: 'مثال: مطعم شواية الديرة',
                defaultTheme: 'restaurant'
            },
            realestate: {
                title: 'العقارات والوساطة والمقاولات',
                icon: 'fa-city',
                desc: 'فلترة عقارات، بطاقات عروض بالمساحة والأسعار، طلبات معاينة بالواتساب، ورخصة فال العقارية.',
                label: 'اسم المكتب أو الشركة العقارية',
                placeholder: 'مثال: شركة دار النخبة العقارية',
                defaultTheme: 'realestate'
            },
            law: {
                title: 'المحاماة والاستشارات القانونية',
                icon: 'fa-scale-balanced',
                desc: 'تخصصات قانونية، حجز استشارات (حضوري/عن بعد)، فريق المستشارين، وصياغة العقود.',
                label: 'اسم مكتب المحاماة أو الشركة القانونية',
                placeholder: 'مثال: شركة العدالة للمحاماة والاستشارات',
                defaultTheme: 'law'
            },
            beauty: {
                title: 'صالونات التجميل والعناية والسبا',
                icon: 'fa-spa',
                desc: 'قائمة خدمات تجميلية، باقات العروس والسبا، وحجز المواعيد المسبقة لضمان الخصوصية.',
                label: 'اسم الصالون أو مركز التجميل',
                placeholder: 'مثال: مركز لمسة حرير للتجميل',
                defaultTheme: 'beauty'
            },
            medical: {
                title: 'العيادات والمراكز الطبية',
                icon: 'fa-user-doctor',
                desc: 'استعراض التخصصات الطبية، الأطباء، عروض جلسات العلاج، وحجز الكشوفات المباشرة.',
                label: 'اسم العيادة أو المركز الطبي',
                placeholder: 'مثال: عيادات النخبة لطب الأسنان',
                defaultTheme: 'medical'
            },
            fitness: {
                title: 'الأندية والصالات والمدربين الرياضيين',
                icon: 'fa-dumbbell',
                desc: 'باقات الاشتراكات (شهري/سنوي)، كباتن التدريب، وحجز الحصص الرياضية والاستفسار.',
                label: 'اسم النادي أو الصالة الرياضية',
                placeholder: 'مثال: نادي أبطال اللياقة FitPro',
                defaultTheme: 'fitness'
            },
            corporate: {
                title: 'الشركات والمؤسسات والتجارة العامة',
                icon: 'fa-building',
                desc: 'سابقة الأعمال، شركاء النجاح، قطاعات العمل، وطلب عروض الأسعار الرسمية B2B.',
                label: 'اسم الشركة أو المؤسسة',
                placeholder: 'مثال: شركة الرواد للاستشارات والتجارة',
                defaultTheme: 'corporate'
            },
            tech: {
                title: 'الشركات التقنية والبرمجيات وSaaS',
                icon: 'fa-laptop-code',
                desc: 'مزايا المنصة السحابية، باقات الاشتراك، تكامل الـ API، وطلب العرض الحي Live Demo.',
                label: 'اسم المنصة أو الحل التقني',
                placeholder: 'مثال: منصة سحاب السريعة',
                defaultTheme: 'tech'
            },
            portfolio: {
                title: 'المصورين والمستقلين وصناع المحتوى',
                icon: 'fa-palette',
                desc: 'ألبومات صور بصرية عالية الدقة، باقات التغطية والإنتاج، ونموذج التعاقد المباشر.',
                label: 'اسم المصور أو المستقل أو الاستوديو',
                placeholder: 'مثال: استوديو عدسة المحترف للتصوير',
                defaultTheme: 'portfolio'
            },
            services: {
                title: 'الخدمات الفنية والصيانة المنزلية',
                icon: 'fa-screwdriver-wrench',
                desc: 'خدمات الصيانة والتشغيل، باقات الفحص الدوري، وطلب الفني الفوري عبر واتساب.',
                label: 'اسم مؤسسة الخدمات أو الصيانة',
                placeholder: 'مثال: الفهد لخدمات الصيانة والتشغيل',
                defaultTheme: 'services'
            },
            retail: {
                title: 'المتاجر والتجزئة والمنتجات الاستهلاكية',
                icon: 'fa-store',
                desc: 'كتالوج منتجات بالصور والأسعار، تصنيفات البضائع، وطلب فوري واستفسار مباشر عبر الواتساب.',
                label: 'اسم المتجر أو النشاط التجاري',
                placeholder: 'مثال: متجر أصالة للتجارة والتجزئة',
                defaultTheme: 'corporate'
            },
            other: {
                title: 'نشاط تجاري عام ومخصص',
                icon: 'fa-briefcase',
                desc: 'واجهة مرنة وشاملة تناسب أي نشاط تجاري، تشمل استعراض الخدمات والمنتجات والتواصل الفوري.',
                label: 'اسم النشاط أو المشروع التجاري',
                placeholder: 'مثال: مؤسسة الأفق للأعمال التجارية',
                defaultTheme: 'corporate'
            }
        };

        const themeData = {
            corporate: {
                name: 'مودرن إكسكتيف (Modern Executive)',
                desc: 'تصميم متوازن، فخم واحترافي بأقسام منسقة ومساحات مريحة للعين ونموذج طلب عرض سعر رسمي.',
                badge: 'عصري رصين',
                suitable: 'الشركات والمؤسسات، الاستشارات والمقاولات، التجارة والتجزئة'
            },
            restaurant: {
                name: 'فايبرانت وورم (Vibrant & Warm)',
                desc: 'تصميم دافئ بألوان كريمية وإسبريسو مع منيو مصور، سلة طلب مجمعة عبر واتساب وحجز طاولات.',
                badge: 'تفاعلي وحيوي',
                suitable: 'المطاعم والمشويات، الكافيهات، الحلويات والتموين'
            },
            realestate: {
                name: 'جريد شوكيس (Grid Showcase)',
                desc: 'تصميم معماري مشرق واسع المساحات لعرض العقارات والمشاريع والوحدات بمواصفاتها وأسعارها.',
                badge: 'عرض شبكي',
                suitable: 'التطوير والوساطة العقارية، إدارة الأملاك، الديكور والأثاث'
            },
            law: {
                name: 'كلاسيك إيليت (Classic Luxury)',
                desc: 'طابع رسمي رفيع بالأوبسيديان والذهبي والعاجي، يبرز الثقة والتخصصات وحجز الاستشارات السرية.',
                badge: 'رسمي فخم',
                suitable: 'مكاتب المحاماة، الاستشارات المالية والإدارية، المكاتب التنفيذية'
            },
            medical: {
                name: 'كلين مينيمال (Clean Minimal)',
                desc: 'ألوان طبية هادئة ونقية مع مساحات بيضاء واسعة تركز على الوضوح المباشر وحجز المواعيد.',
                badge: 'نقي ومينيمال',
                suitable: 'العيادات الطبية، الأسنان والجلدية، المختبرات والتأهيل'
            },
            fitness: {
                name: 'ديناميك دارك (Dynamic Dark)',
                desc: 'طابع رياضي داكن عالي التباين يبرز الباقات، الاشتراكات الشهرية والسنوية، وحجز الحصص التجريبية.',
                badge: 'داكن جريء',
                suitable: 'الأندية الرياضية، المدربين الشخصيين، الأكاديميات الرياضية'
            },
            beauty: {
                name: 'سوفت إيليجانت (Soft Elegant)',
                desc: 'طابع أنثوي راقٍ بألوان عاجية ووردية ناعمة وانسيابية يبرز باقات العناية والسبا وحجز المواعيد.',
                badge: 'ناعم وانسيابي',
                suitable: 'الصالونات ومراكز التجميل، السبا والعناية، العطور والأزياء'
            },
            portfolio: {
                name: 'سينماتيك فيجوال (Cinematic Visual)',
                desc: 'تصميم جاليري تحريري يبرز الأعمال والصور بدقة عالية وباقات التغطية والإنتاج الإبداعي.',
                badge: 'بصري وفني',
                suitable: 'المصورين واستوديوهات الإنتاج، المصممين، وكالات الإبداع'
            },
            tech: {
                name: 'فيوتشر تك (Future Tech)',
                desc: 'مظهر رقمي دقيق بلون داكن وتفاصيل تقنية واضحة لعرض الأنظمة السحابية، الباقات، وطلب الديمو.',
                badge: 'تقني ومستقبلي',
                suitable: 'شركات البرمجيات وSaaS، التطبيقات، الحلول السحابية والرقمية'
            },
            services: {
                name: 'فاست أكشن (Fast Action)',
                desc: 'تصميم عملي واضح وعالي التباين يركز على أزرار الاتصال الفوري، طلب الفني، وباقات الصيانة.',
                badge: 'سريع ومباشر',
                suitable: 'الصيانة المنزلية والتشغيل، التكييف والسباكة، التنظيف والنقل'
            },
            sajed: {
                name: 'ساجد بريميوم (Sajed)',
                desc: 'ثيم احترافي راقٍ يتميز بهيدر مرن وفوتر تنفيذي فاخر متعدد الأعمدة مع تحكم كامل في الروابط والشعار.',
                badge: 'ثيم ساجد الاحترافي',
                suitable: 'الشركات والمؤسسات، المتاجر، الاستشارات والمشاريع الاحترافية'
            }
        };

        function onActivityChange(key, updateTheme = false) {
            const data = activityData[key] || activityData['other'];
            if (!data) return;

            document.getElementById('activityInfoTitle').textContent = data.title;
            document.getElementById('activityInfoDesc').textContent = data.desc;
            document.getElementById('activityInfoIcon').className = 'fa-solid ' + data.icon;
            
            const otherContainer = document.getElementById('otherActivityContainer');
            if (otherContainer) {
                if (key === 'other') {
                    otherContainer.classList.remove('hidden');
                } else {
                    otherContainer.classList.add('hidden');
                }
            }

            const labelEl = document.getElementById('businessNameLabel');
            const inputEl = document.getElementById('businessNameInput');
            if (labelEl) labelEl.innerHTML = data.label + ' <span class="text-rose-500">*</span>';
            if (inputEl) inputEl.placeholder = data.placeholder;

            // Automatically suggest matching design theme when activity changes
            const themeSelect = document.getElementById('themeSelect');
            if (themeSelect && data.defaultTheme && (updateTheme || themeSelect.value === '')) {
                themeSelect.value = data.defaultTheme;
                onThemeChange(data.defaultTheme);
            }
        }

        let subdomainManuallyEdited = false;
        function onSubdomainInput(el) {
            subdomainManuallyEdited = el.value.trim().length > 0;
            el.value = el.value.toLowerCase().replace(/[^a-z0-9-]/g, '-').replace(/-+/g, '-');
        }

        document.getElementById('businessNameInput')?.addEventListener('input', function(e) {
            const subInput = document.getElementById('subdomainInput');
            if (!subInput || subdomainManuallyEdited) return;
            const asciiSlug = e.target.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            if (asciiSlug.length >= 2) {
                subInput.value = asciiSlug;
            }
        });

        function onThemeChange(key) {
            const data = themeData[key] || themeData['corporate'];
            if (!data) return;

            const descEl = document.getElementById('themeDescriptionText');
            const badgeEl = document.getElementById('themeBadgeText');
            const suitableEl = document.getElementById('themeSuitableText');
            if (descEl) descEl.textContent = data.desc;
            if (badgeEl) badgeEl.textContent = data.badge;
            if (suitableEl) suitableEl.textContent = data.suitable || '';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const actSelect = document.getElementById('activitySelect');
            if (actSelect) {
                onActivityChange(actSelect.value, false);
            }
            const thSelect = document.getElementById('themeSelect');
            if (thSelect) {
                onThemeChange(thSelect.value);
            }
        });

        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
