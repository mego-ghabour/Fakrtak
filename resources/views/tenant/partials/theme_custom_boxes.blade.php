@php
    // Dental defaults
    $dnCfg = is_array($site->custom_fields['dental'] ?? null) ? $site->custom_fields['dental'] : [];
    $dnDefaultServices = [
        ['title' => 'علاج الجذور والأعصاب', 'desc' => 'عناية دقيقة لعلاج التهابات الأعصاب والحفاظ على أسنانك الطبيعية قدر الإمكان.', 'details' => '', 'image' => ''],
        ['title' => 'تبييض الأسنان', 'desc' => 'تخلّص من التصبغات واستمتع بابتسامة أكثر إشراقاً مع جلسات تبييض متخصصة.', 'details' => '', 'image' => ''],
        ['title' => 'طب أسنان الأطفال', 'desc' => 'رعاية لطيفة ومناسبة للأطفال لبناء عادات صحية وابتسامات تدوم.', 'details' => '', 'image' => ''],
        ['title' => 'علاج اللثة', 'desc' => 'حافظ على صحة لثتك من خلال علاجات متخصصة تهتم بصحة الأنسجة المحيطة بالأسنان.', 'details' => '', 'image' => ''],
        ['title' => 'تقويم الأسنان', 'desc' => 'احصل على أسنان أكثر انتظاماً وتناسقاً من خلال خطط تقويم تناسب احتياجاتك.', 'details' => '', 'image' => ''],
    ];
    $dnSrvList = !empty($dnCfg['services']) ? $dnCfg['services'] : $dnDefaultServices;

    $dnDefaultBa = [
        ['title' => 'ترميم الأسنان', 'subtitle' => 'إصلاح الكسور واستعادة الشكل الطبيعي للسن الأمامي', 'before' => '', 'after' => ''],
        ['title' => 'زراعة سن واحد', 'subtitle' => 'تعويض السن المفقود بغرسة تيتانيوم وتاج خزفي', 'before' => '', 'after' => ''],
        ['title' => 'تبييض الأسنان', 'subtitle' => 'إزالة التصبغات واستعادة البياض الطبيعي اللامع', 'before' => '', 'after' => ''],
        ['title' => 'العلاج بالتقويم الشفاف', 'subtitle' => 'تصحيح التزاحم بأجهزة شفافة مريحة', 'before' => '', 'after' => ''],
    ];
    $dnBaList = !empty($dnCfg['transformations']) ? $dnCfg['transformations'] : $dnDefaultBa;

    $dnDefaultDocs = [
        ['name' => 'د. أحمد الشاذلي', 'role' => 'استشاري تجميل وزراعة الأسنان', 'bio' => 'متخصص في تجميل الابتسامة وزراعة الأسنان.', 'image' => ''],
        ['name' => 'د. سارة محمود', 'role' => 'أخصائية تقويم الأسنان', 'bio' => 'تهتم بتصحيح اصطفاف الأسنان والتقويم الشفاف.', 'image' => ''],
        ['name' => 'د. مريم خالد', 'role' => 'أخصائية طب أسنان الأطفال', 'bio' => 'تقديم رعاية لطيفة ومريحة للأطفال.', 'image' => ''],
        ['name' => 'د. عمر فؤاد', 'role' => 'أخصائي علاج الجذور والأعصاب', 'bio' => 'متخصص في علاج جذور الأسنان بدقة.', 'image' => ''],
    ];
    $dnDocsList = !empty($dnCfg['doctors']) ? $dnCfg['doctors'] : $dnDefaultDocs;

    $dnDefaultArts = [
        ['tag' => 'تقويم الأسنان', 'read_time' => 'قراءة لمدة ٥ دقائق', 'title' => 'قشور الأسنان أم الترابط التجميلي: كيف تختار؟', 'body' => 'يعتمد الاختيار على حالة مينا الأسنان والنتيجة المطلوبة.', 'image' => ''],
        ['tag' => 'الوقاية والعناية', 'read_time' => 'قراءة لمدة ٤ دقائق', 'title' => 'دليلك اليومي للحفاظ على بياض الأسنان', 'body' => 'تجنب المشروبات الداكنة أول 48 ساعة بعد التبييض.', 'image' => ''],
        ['tag' => 'زراعة الأسنان', 'read_time' => 'قراءة لمدة ٦ دقائق', 'title' => 'كل ما تحتاج معرفته عن زراعة السن الواحد', 'body' => 'تُعد الزراعة الحل الأقرب للسن الطبيعي وحماية عظم الفك.', 'image' => ''],
        ['tag' => 'طب الأطفال', 'read_time' => 'قراءة لمدة ٣ دقائق', 'title' => 'متى يجب أن تكون الزيارة الأولى لطفلك؟', 'body' => 'يُنصح بالزيارة الأولى عند ظهور أول سن لبني.', 'image' => ''],
    ];
    $dnArtsList = !empty($dnCfg['articles']) ? $dnCfg['articles'] : $dnDefaultArts;

    // Baan Tepa defaults
    $btCfg = is_array($site->custom_fields['baantepa'] ?? null) ? $site->custom_fields['baantepa'] : [];
    $btSrvList = !empty($btCfg['services']) ? $btCfg['services'] : [
        ['title' => 'تناول الطعام في المطعم', 'desc' => 'استمتع بصالتنا المشرقة والنابضة بالحياة مع ضيافة دافئة.'],
        ['title' => 'التوصيل للمنزل', 'desc' => 'أطباق ساخنة ومغلفة بعناية تصلك لباب منزلك.'],
        ['title' => 'الاستلام من الفرع', 'desc' => 'اطلب مسبقاً واستلم وجباتك خلال دقائق.'],
        ['title' => 'حجز الطاولات', 'desc' => 'احجز طاولتك بسهولة للعشاء العائلي والمناسبات.'],
    ];
    $btWhyList = !empty($btCfg['why_cards']) ? $btCfg['why_cards'] : [
        ['title' => 'مكونات طازجة', 'desc' => 'تُقطف يومياً من حديقتنا العضوية والمزارع المحلية.'],
        ['title' => 'طهاة خبراء', 'desc' => 'رواد في فنون الطهي يصنعون نكهات متوازنة وجريئة.'],
        ['title' => 'جودة عالية', 'desc' => 'معايير لا تقبل المساومة في كل طبق نقدمه.'],
        ['title' => 'توصيل سريع', 'desc' => 'وجبات ساخنة وطازجة تصل في الوقت المحدد لبابك.'],
        ['title' => 'تجربة رائعة', 'desc' => 'ضيافة دافئة في مساحة حيوية ومرحبة.'],
    ];
    $btTablesList = !empty($btCfg['floor_tables']) ? $btCfg['floor_tables'] : [
        ['num' => '01', 'label' => 'طاولة 01', 'zone' => 'مقعد النافذة', 'seats' => '2 – 4 ضيوف', 'desc' => 'إطلالة مباشرة على الواجهة الزجاجية.', 'pov_img' => ''],
        ['num' => '02', 'label' => 'طاولة 02', 'zone' => 'صالة الطعام الرئيسية', 'seats' => '4 ضيوف', 'desc' => 'في قلب الصالة تحت الأقواس المعمارية.', 'pov_img' => ''],
        ['num' => '03', 'label' => 'طاولة 03', 'zone' => 'طاولة الشيف', 'seats' => '4 ضيوف', 'desc' => 'مقاعد مخملية بإطلالة على البار والمطبخ.', 'pov_img' => ''],
        ['num' => '04', 'label' => 'طاولة 04', 'zone' => 'الركن الخاص', 'seats' => '4 – 6 ضيوف', 'desc' => 'زاوية هادئة بخصوصية أعلى.', 'pov_img' => ''],
    ];
    $btArtsList = !empty($btCfg['articles']) ? $btCfg['articles'] : [
        ['date' => '26 أبريل 2026', 'tag' => 'موسمي', 'title' => 'حصاد الصيف: موسم المانجو الحلو', 'excerpt' => 'الاحتفاء بمانجو نام دوك ماي في ذروة موسمها.', 'body' => 'تصل ثمار مانجو نام دوك ماي إلى ذروة حلاوتها الصيفية.', 'image' => ''],
        ['date' => '04 مايو 2026', 'tag' => 'الحرفية', 'title' => 'فن طحن معجون الكاري يدوياً', 'excerpt' => 'لماذا يحوّل طحن التوابل بالحجر الرائحة والقوام.', 'body' => 'يحفظ الهاون الحجري كامل الزيوت الطبيعية للأعشاب.', 'image' => ''],
        ['date' => '12 مايو 2026', 'tag' => 'الحديقة', 'title' => 'داخل حديقة مطبخنا الحضرية', 'excerpt' => 'كيف نزرع أكثر من 30 نوعاً من الأعشاب العطرية.', 'body' => 'تضم حديقتنا أحواضاً عضوية يقطف طهاتنا منها يومياً.', 'image' => ''],
    ];

    // Ters defaults
    $trCfg = is_array($site->custom_fields['ters'] ?? null) ? $site->custom_fields['ters'] : [];
    $trPartsEdit = [
        'wheel' => ['name' => $trCfg['kit_parts']['wheel']['name'] ?? 'الجنط والإطار', 'price' => $trCfg['kit_parts']['wheel']['price'] ?? '1,150 ر.س'],
        'disc' => ['name' => $trCfg['kit_parts']['disc']['name'] ?? 'الهوب', 'price' => $trCfg['kit_parts']['disc']['price'] ?? '310 ر.س'],
        'pads' => ['name' => $trCfg['kit_parts']['pads']['name'] ?? 'الفحمات', 'price' => $trCfg['kit_parts']['pads']['price'] ?? '185 ر.س'],
        'caliper' => ['name' => $trCfg['kit_parts']['caliper']['name'] ?? 'الكليبر', 'price' => $trCfg['kit_parts']['caliper']['price'] ?? '890 ر.س'],
        'coilover' => ['name' => $trCfg['kit_parts']['coilover']['name'] ?? 'المساعد', 'price' => $trCfg['kit_parts']['coilover']['price'] ?? '640 ر.س'],
    ];
    $trProdsEdit = !empty($trCfg['products']) ? $trCfg['products'] : [
        ['k' => 'caliper', 'c' => 'brakes', 'n' => 'كليبر فرامل أمامي 6 بستم', 's' => 'TR-4106', 'p' => 890, 'img' => ''],
        ['k' => 'disc', 'c' => 'brakes', 'n' => 'هوب فرامل مهوّى ومثقّب', 's' => 'TR-4021', 'p' => 310, 'img' => ''],
        ['k' => 'pads', 'c' => 'brakes', 'n' => 'فحمات فرامل سيراميك', 's' => 'TR-4033', 'p' => 185, 'img' => ''],
        ['k' => 'coilover', 'c' => 'susp', 'n' => 'مساعد مع سبرنق قابل للضبط', 's' => 'TR-5210', 'p' => 640, 'img' => ''],
        ['k' => 'wheel', 'c' => 'wheels', 'n' => 'جنط ألمنيوم 18 مع الإطار', 's' => 'TR-6018', 'p' => 1150, 'img' => ''],
        ['k' => 'filter', 'c' => 'engine', 'n' => 'فلتر زيت', 's' => 'TR-1007', 'p' => 38, 'img' => ''],
        ['k' => 'plug', 'c' => 'engine', 'n' => 'بوجي إيريديوم', 's' => 'TR-1044', 'p' => 62, 'img' => ''],
        ['k' => 'headlight', 'c' => 'lights', 'n' => 'شمعة أمامية LED', 's' => 'TR-7302', 'p' => 1280, 'img' => ''],
    ];
    $trDefaultCars = "تويوتا | كامري | 2012 | 2026\nتويوتا | هايلكس | 2010 | 2026\nهيونداي | إلنترا | 2012 | 2026\nنيسان | باترول | 2010 | 2026\nفورد | تورس | 2013 | 2026";
    $trDefaultWareSteps = "اطلب قبل 4 العصر | نجهّز طلبك ونسلمه لشركة الشحن في نفس اليوم.\nنطابق القطعة قبل الشحن | نراجع رقم القطعة مع سيارتك، ونكلمك لو فيه اختلاف.\nما ركبت؟ رجّعها | عندك 14 يوم للإرجاع إذا القطعة بحالتها.";

    // Madar defaults
    $mdCfg = is_array($site->custom_fields['madar'] ?? null) ? $site->custom_fields['madar'] : [];
    $mdPlansEdit = !empty($mdCfg['plans']) ? $mdCfg['plans'] : [
        ['title' => 'زيارة واحدة', 'price' => '99 ر.س', 'note' => 'تدفع مرة واحدة فقط', 'best' => false, 'features' => ['خدمة واحدة من اختيارك', 'سعر ثابت قبل الزيارة', 'ضمان 30 يوم']],
        ['title' => 'الباقة الشهرية', 'price' => '199 ر.س', 'note' => 'لكل شهر، تقدر توقفها في أي وقت', 'best' => true, 'features' => ['زيارتين في الشهر', 'أولوية في المواعيد', 'ضمان على الخدمة']],
        ['title' => 'الباقة السنوية', 'price' => '1,990 ر.س', 'note' => 'توفير شهرين عن الشهرية', 'best' => false, 'features' => ['زيارتين كل شهر', 'فني ثابت لبيتك', 'ضمان طول مدة الباقة']],
    ];

    // Basma defaults
    $bmCfg = is_array($site->custom_fields['basma'] ?? null) ? $site->custom_fields['basma'] : [];
    $bmDocsEdit = !empty($bmCfg['doctors']) ? $bmCfg['doctors'] : [
        ['name' => 'د. نورة السالم', 'role' => 'استشارية تقويم الأسنان', 'days' => 'الأحد والثلاثاء والخميس', 'services' => 'orthodontics,kids', 'image' => ''],
        ['name' => 'د. فهد الحربي', 'role' => 'أخصائي زراعة وجراحة الفم', 'days' => 'السبت والاثنين والأربعاء', 'services' => 'implants,root-canal', 'image' => ''],
        ['name' => 'د. ليان العمري', 'role' => 'أخصائية تركيبات وتجميل', 'days' => 'السبت إلى الأربعاء', 'services' => 'whitening,veneers', 'image' => ''],
        ['name' => 'د. ماجد الزيد', 'role' => 'أخصائي أسنان الأطفال', 'days' => 'الأحد إلى الأربعاء', 'services' => 'kids,root-canal', 'image' => ''],
    ];
@endphp

<!-- SMILES Dental Full Theme Studio Controls -->
<div id="dentalThemeStudioBox" class="border-2 border-[#1565F5]/30 rounded-2xl p-4 bg-[#F4F8FF] space-y-3 {{ $site->theme === 'dental' ? '' : 'hidden' }}">
    <input type="hidden" name="has_dental_settings" value="1" {{ $site->theme === 'dental' ? '' : 'disabled' }}>
    <div class="flex items-center justify-between border-b border-[#DCE7FA] pb-2">
        <h3 class="text-xs font-extrabold text-[#041A46]">تخصيص كامل ثيم عيادات الأسنان SMILES</h3>
        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#1565F5] text-white">عيادات الأسنان</span>
    </div>

    <div class="grid grid-cols-2 gap-2">
        <div><label class="block text-[10px] font-bold mb-1">شارة من نحن</label><input type="text" name="dental[about_badge]" value="{{ $dnCfg['about_badge'] ?? 'من نحن' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white"></div>
        <div><label class="block text-[10px] font-bold mb-1">الاسم الضخم بالفوتر</label><input type="text" name="dental[footer_wordmark]" value="{{ $dnCfg['footer_wordmark'] ?? 'DENTAL STUDIO' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white dir-ltr"></div>
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#DCE7FA]">
        <span class="text-[11px] font-extrabold text-[#1565F5] block">الخدمات الـ 5 والتفاصيل</span>
        <input type="text" name="dental[services_badge]" value="{{ $dnCfg['services_badge'] ?? 'خدماتنا' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white">
        <input type="text" name="dental[services_title]" value="{{ $dnCfg['services_title'] ?? 'رعاية متكاملة في كل مرحلة من مراحل الحياة' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white font-bold">
        <input type="text" name="dental[services_subtitle]" value="{{ $dnCfg['services_subtitle'] ?? 'اكتشف خدمات رعاية صحية عملية مصممة لتلبية احتياجاتك.' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white">
        @foreach($dnSrvList as $i => $ds)
            <div class="p-2 rounded-xl border border-[#DCE7FA] bg-white space-y-1">
                <input type="text" name="dental[services][{{ $i }}][title]" value="{{ $ds['title'] ?? '' }}" placeholder="اسم الخدمة" class="w-full text-xs px-2 py-1 rounded border border-[#DCE7FA] font-bold">
                <input type="text" name="dental[services][{{ $i }}][desc]" value="{{ $ds['desc'] ?? '' }}" placeholder="وصف مختصر" class="w-full text-[11px] px-2 py-1 rounded border border-[#DCE7FA]">
                <input type="text" name="dental[services][{{ $i }}][details]" value="{{ $ds['details'] ?? '' }}" placeholder="تفاصيل النافذة (اختياري)" class="w-full text-[11px] px-2 py-1 rounded border border-[#DCE7FA]">
                <input type="file" name="dental_srv_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]">
                <input type="text" name="dental[services][{{ $i }}][image]" value="{{ $ds['image'] ?? '' }}" placeholder="رابط صورة مخصصة (اختياري)" class="w-full text-[11px] px-2 py-1 rounded border border-[#DCE7FA] dir-ltr font-mono">
            </div>
        @endforeach
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#DCE7FA]">
        <span class="text-[11px] font-extrabold text-[#1565F5] block">مقارنات قبل / بعد (4 حالات)</span>
        <input type="text" name="dental[ba_badge]" value="{{ $dnCfg['ba_badge'] ?? 'رحلة ابتسامتك نحو الأفضل' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white font-bold">
        <input type="text" name="dental[ba_subtitle]" value="{{ $dnCfg['ba_subtitle'] ?? 'شاهد الفرق في ابتسامات حقيقية — اسحب المؤشر للمقارنة.' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white">
        @foreach($dnBaList as $i => $ba)
            <div class="p-2 rounded-xl border border-[#DCE7FA] bg-white space-y-1">
                <input type="text" name="dental[transformations][{{ $i }}][title]" value="{{ $ba['title'] ?? '' }}" placeholder="اسم الحالة" class="w-full text-xs px-2 py-1 rounded border border-[#DCE7FA] font-bold">
                <input type="text" name="dental[transformations][{{ $i }}][subtitle]" value="{{ $ba['subtitle'] ?? '' }}" placeholder="وصف الحالة" class="w-full text-[11px] px-2 py-1 rounded border border-[#DCE7FA]">
                <div class="grid grid-cols-2 gap-1">
                    <div><label class="text-[10px] block">صورة قبل</label><input type="file" name="dental_ba_before_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]"><input type="text" name="dental[transformations][{{ $i }}][before]" value="{{ $ba['before'] ?? '' }}" placeholder="رابط قبل" class="w-full text-[10px] px-1.5 py-1 rounded border border-[#DCE7FA] dir-ltr"></div>
                    <div><label class="text-[10px] block">صورة بعد</label><input type="file" name="dental_ba_after_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]"><input type="text" name="dental[transformations][{{ $i }}][after]" value="{{ $ba['after'] ?? '' }}" placeholder="رابط بعد" class="w-full text-[10px] px-1.5 py-1 rounded border border-[#DCE7FA] dir-ltr"></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#DCE7FA]">
        <span class="text-[11px] font-extrabold text-[#1565F5] block">فريق الأطباء (4 أطباء)</span>
        <input type="text" name="dental[doctors_badge]" value="{{ $dnCfg['doctors_badge'] ?? 'أطباء يصنعون الفرق' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white font-bold">
        <input type="text" name="dental[doctors_subtitle]" value="{{ $dnCfg['doctors_subtitle'] ?? 'يجمع فريقنا بين الخبرة الطبية والاهتمام بأدق التفاصيل.' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white">
        @foreach($dnDocsList as $i => $dc)
            <div class="p-2 rounded-xl border border-[#DCE7FA] bg-white space-y-1">
                <div class="grid grid-cols-2 gap-1">
                    <input type="text" name="dental[doctors][{{ $i }}][name]" value="{{ $dc['name'] ?? '' }}" placeholder="اسم الطبيب" class="text-xs px-2 py-1 rounded border border-[#DCE7FA] font-bold">
                    <input type="text" name="dental[doctors][{{ $i }}][role]" value="{{ $dc['role'] ?? '' }}" placeholder="التخصص" class="text-xs px-2 py-1 rounded border border-[#DCE7FA]">
                </div>
                <input type="text" name="dental[doctors][{{ $i }}][bio]" value="{{ $dc['bio'] ?? '' }}" placeholder="نبذة الطبيب" class="w-full text-[11px] px-2 py-1 rounded border border-[#DCE7FA]">
                <input type="file" name="dental_doc_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]">
                <input type="text" name="dental[doctors][{{ $i }}][image]" value="{{ $dc['image'] ?? '' }}" placeholder="رابط صورة الطبيب (اختياري)" class="w-full text-[10px] px-2 py-1 rounded border border-[#DCE7FA] dir-ltr">
            </div>
        @endforeach
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#DCE7FA]">
        <span class="text-[11px] font-extrabold text-[#1565F5] block">المقالات وبانر CTA</span>
        <input type="text" name="dental[pricing_badge]" value="{{ $dnCfg['pricing_badge'] ?? 'الباقات والأسعار' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white font-bold">
        <input type="text" name="dental[pricing_title]" value="{{ $dnCfg['pricing_title'] ?? 'رعاية أسنان ميسورة التكلفة لكل ابتسامة' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white">
        <input type="text" name="dental[blog_badge]" value="{{ $dnCfg['blog_badge'] ?? 'احدث المقالات' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#DCE7FA] bg-white font-bold">
        @foreach($dnArtsList as $i => $ar)
            <div class="p-2 rounded-xl border border-[#DCE7FA] bg-white space-y-1">
                <div class="grid grid-cols-2 gap-1">
                    <input type="text" name="dental[articles][{{ $i }}][tag]" value="{{ $ar['tag'] ?? '' }}" placeholder="التصنيف" class="text-[11px] px-2 py-1 rounded border border-[#DCE7FA]">
                    <input type="text" name="dental[articles][{{ $i }}][read_time]" value="{{ $ar['read_time'] ?? '' }}" placeholder="مدة القراءة" class="text-[11px] px-2 py-1 rounded border border-[#DCE7FA]">
                </div>
                <input type="text" name="dental[articles][{{ $i }}][title]" value="{{ $ar['title'] ?? '' }}" placeholder="عنوان المقال" class="w-full text-xs px-2 py-1 rounded border border-[#DCE7FA] font-bold">
                <textarea name="dental[articles][{{ $i }}][body]" rows="2" placeholder="نص المقال" class="w-full text-[11px] px-2 py-1 rounded border border-[#DCE7FA]">{{ $ar['body'] ?? '' }}</textarea>
                <input type="file" name="dental_art_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]">
                <input type="text" name="dental[articles][{{ $i }}][image]" value="{{ $ar['image'] ?? '' }}" placeholder="رابط صورة المقال" class="w-full text-[10px] px-2 py-1 rounded border border-[#DCE7FA] dir-ltr">
            </div>
        @endforeach
        <div><label class="text-[10px] font-bold block">صورة بانر القلب الأزرق CTA</label><input type="file" name="dental_cta_file" accept="image/*" class="w-full text-[10px]"><input type="text" name="dental[cta_heart_image]" value="{{ $dnCfg['cta_heart_image'] ?? '' }}" placeholder="رابط صورة البانر (اختياري)" class="w-full text-[10px] px-2 py-1 rounded border border-[#DCE7FA] bg-white dir-ltr"></div>
    </div>
</div>

<!-- Baan Tepa Full Theme Studio Controls -->
<div id="baantepaThemeStudioBox" class="border-2 border-[#D63C16]/30 rounded-2xl p-4 bg-[#FFF8F3] space-y-3 {{ $site->theme === 'baantepa' ? '' : 'hidden' }}">
    <input type="hidden" name="has_baantepa_settings" value="1" {{ $site->theme === 'baantepa' ? '' : 'disabled' }}>
    <div class="flex items-center justify-between border-b border-[#F0E2D4] pb-2">
        <h3 class="text-xs font-extrabold text-[#29251F]">تخصيص كامل ثيم مطاعم بان تيبا</h3>
        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#D63C16] text-white">مطعم فاخر</span>
    </div>

    <div class="space-y-1.5">
        <span class="text-[11px] font-extrabold text-[#D63C16] block">الخدمات الـ 4</span>
        <input type="text" name="baantepa[services_eyebrow]" value="{{ $btCfg['services_eyebrow'] ?? 'خدماتنا' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#E8D9C8] bg-white">
        <input type="text" name="baantepa[services_title]" value="{{ $btCfg['services_title'] ?? 'مصممة لكل رغبة' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#E8D9C8] bg-white font-bold">
        @foreach($btSrvList as $i => $s)
            <div class="p-2 rounded-xl border border-[#E8D9C8] bg-white space-y-1">
                <input type="text" name="baantepa[services][{{ $i }}][title]" value="{{ $s['title'] ?? '' }}" placeholder="عنوان الخدمة" class="w-full text-xs px-2 py-1 rounded border border-[#E8D9C8] font-bold">
                <input type="text" name="baantepa[services][{{ $i }}][desc]" value="{{ $s['desc'] ?? '' }}" placeholder="وصف الخدمة" class="w-full text-[11px] px-2 py-1 rounded border border-[#E8D9C8]">
            </div>
        @endforeach
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#F0E2D4]">
        <span class="text-[11px] font-extrabold text-[#D63C16] block">لماذا تختارنا (5 بطاقات)</span>
        <input type="text" name="baantepa[why_title]" value="{{ $btCfg['why_title'] ?? 'لماذا تختارنا؟' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#E8D9C8] bg-white font-bold">
        @foreach($btWhyList as $i => $w)
            <div class="grid grid-cols-2 gap-1 p-1.5 rounded-lg border border-[#E8D9C8] bg-white">
                <input type="text" name="baantepa[why_cards][{{ $i }}][title]" value="{{ $w['title'] ?? '' }}" class="text-xs px-2 py-1 rounded border border-[#E8D9C8] font-bold">
                <input type="text" name="baantepa[why_cards][{{ $i }}][desc]" value="{{ $w['desc'] ?? '' }}" class="text-[11px] px-2 py-1 rounded border border-[#E8D9C8]">
            </div>
        @endforeach
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#F0E2D4]">
        <span class="text-[11px] font-extrabold text-[#D63C16] block">بانر العرض الخاص</span>
        <input type="text" name="baantepa[offer_badge]" value="{{ $btCfg['offer_badge'] ?? 'لفترة محدودة • وفر 20%' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#E8D9C8] bg-white">
        <input type="text" name="baantepa[offer_title]" value="{{ $btCfg['offer_title'] ?? 'نكهة أكثر. متعة أكبر.' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#E8D9C8] bg-white font-bold">
        <textarea name="baantepa[offer_desc]" rows="2" class="w-full text-[11px] px-2 py-1 rounded-lg border border-[#E8D9C8] bg-white">{{ $btCfg['offer_desc'] ?? 'دلل نفسك مع باقة وليمة نهاية الأسبوع من الشيف.' }}</textarea>
        <div class="grid grid-cols-2 gap-1.5">
            <input type="number" step="0.5" name="baantepa[offer_price]" value="{{ $btCfg['offer_price'] ?? 58 }}" placeholder="السعر" class="text-xs px-2 py-1 rounded border border-[#E8D9C8] bg-white dir-ltr">
            <input type="number" step="0.5" name="baantepa[offer_old_price]" value="{{ $btCfg['offer_old_price'] ?? 72 }}" placeholder="السعر السابق" class="text-xs px-2 py-1 rounded border border-[#E8D9C8] bg-white dir-ltr">
        </div>
        <input type="file" name="bt_offer_file" accept="image/*" class="w-full text-[10px]">
        <input type="text" name="baantepa[offer_image]" value="{{ $btCfg['offer_image'] ?? '' }}" placeholder="رابط صورة العرض (اختياري)" class="w-full text-[10px] px-2 py-1 rounded border border-[#E8D9C8] bg-white dir-ltr">
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#F0E2D4]">
        <span class="text-[11px] font-extrabold text-[#D63C16] block">خريطة الطاولات الـ 4 التفاعلية</span>
        <input type="text" name="baantepa[explore_title]" value="{{ $btCfg['explore_title'] ?? 'استكشف المطعم' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#E8D9C8] bg-white font-bold">
        <div><label class="text-[10px] block">صورة المخطط الأساسي (Floorplan)</label><input type="file" name="bt_floor_base_file" accept="image/*" class="w-full text-[10px]"><input type="text" name="baantepa[floorplan_base]" value="{{ $btCfg['floorplan_base'] ?? '' }}" placeholder="رابط صورة المخطط" class="w-full text-[10px] px-2 py-1 rounded border border-[#E8D9C8] bg-white dir-ltr"></div>
        @foreach($btTablesList as $i => $tb)
            <div class="p-2 rounded-xl border border-[#E8D9C8] bg-white space-y-1">
                <div class="grid grid-cols-3 gap-1">
                    <input type="text" name="baantepa[floor_tables][{{ $i }}][num]" value="{{ $tb['num'] ?? '' }}" placeholder="01" class="text-xs px-1.5 py-1 rounded border border-[#E8D9C8] dir-ltr">
                    <input type="text" name="baantepa[floor_tables][{{ $i }}][label]" value="{{ $tb['label'] ?? '' }}" placeholder="اسم الطاولة" class="text-xs px-1.5 py-1 rounded border border-[#E8D9C8] font-bold">
                    <input type="text" name="baantepa[floor_tables][{{ $i }}][zone]" value="{{ $tb['zone'] ?? '' }}" placeholder="المنطقة" class="text-xs px-1.5 py-1 rounded border border-[#E8D9C8]">
                </div>
                <div class="grid grid-cols-2 gap-1">
                    <input type="text" name="baantepa[floor_tables][{{ $i }}][seats]" value="{{ $tb['seats'] ?? '' }}" placeholder="عدد المقاعد" class="text-[11px] px-2 py-1 rounded border border-[#E8D9C8]">
                    <input type="text" name="baantepa[floor_tables][{{ $i }}][desc]" value="{{ $tb['desc'] ?? '' }}" placeholder="وصف الإطلالة" class="text-[11px] px-2 py-1 rounded border border-[#E8D9C8]">
                </div>
                <input type="file" name="bt_pov_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]">
                <input type="text" name="baantepa[floor_tables][{{ $i }}][pov_img]" value="{{ $tb['pov_img'] ?? '' }}" placeholder="رابط صورة الطاولة POV" class="w-full text-[10px] px-2 py-1 rounded border border-[#E8D9C8] dir-ltr">
            </div>
        @endforeach
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#F0E2D4]">
        <span class="text-[11px] font-extrabold text-[#D63C16] block">المقالات والقصص (3 مقالات)</span>
        <input type="text" name="baantepa[blog_title]" value="{{ $btCfg['blog_title'] ?? 'من مطبخنا' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#E8D9C8] bg-white font-bold">
        @foreach($btArtsList as $i => $ar)
            <div class="p-2 rounded-xl border border-[#E8D9C8] bg-white space-y-1">
                <div class="grid grid-cols-2 gap-1">
                    <input type="text" name="baantepa[articles][{{ $i }}][tag]" value="{{ $ar['tag'] ?? '' }}" placeholder="التصنيف" class="text-[11px] px-2 py-1 rounded border border-[#E8D9C8]">
                    <input type="text" name="baantepa[articles][{{ $i }}][date]" value="{{ $ar['date'] ?? '' }}" placeholder="التاريخ" class="text-[11px] px-2 py-1 rounded border border-[#E8D9C8]">
                </div>
                <input type="text" name="baantepa[articles][{{ $i }}][title]" value="{{ $ar['title'] ?? '' }}" placeholder="العنوان" class="w-full text-xs px-2 py-1 rounded border border-[#E8D9C8] font-bold">
                <input type="text" name="baantepa[articles][{{ $i }}][excerpt]" value="{{ $ar['excerpt'] ?? '' }}" placeholder="ملخص" class="w-full text-[11px] px-2 py-1 rounded border border-[#E8D9C8]">
                <textarea name="baantepa[articles][{{ $i }}][body]" rows="2" placeholder="المحتوى الكامل" class="w-full text-[11px] px-2 py-1 rounded border border-[#E8D9C8]">{{ $ar['body'] ?? '' }}</textarea>
                <input type="file" name="bt_art_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]">
                <input type="text" name="baantepa[articles][{{ $i }}][image]" value="{{ $ar['image'] ?? '' }}" placeholder="رابط صورة المقال" class="w-full text-[10px] px-2 py-1 rounded border border-[#E8D9C8] dir-ltr">
            </div>
        @endforeach
    </div>
</div>

<!-- Ters Auto Parts Full Theme Studio Controls -->
<div id="tersThemeStudioBox" class="border-2 border-[#E1101F]/30 rounded-2xl p-4 bg-[#FFF6F6] space-y-3 {{ $site->theme === 'ters' ? '' : 'hidden' }}">
    <input type="hidden" name="has_ters_settings" value="1" {{ $site->theme === 'ters' ? '' : 'disabled' }}>
    <div class="flex items-center justify-between border-b border-[#F2D5D7] pb-2">
        <h3 class="text-xs font-extrabold text-[#1C0709]">تخصيص كامل ثيم تِرس لقطع الغيار</h3>
        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#E1101F] text-white">قطع غيار 3D</span>
    </div>

    <div class="grid grid-cols-2 gap-1.5">
        <div><label class="text-[10px] font-bold block">السطر 1 بالعنوان</label><input type="text" name="ters[hero_line1]" value="{{ $trCfg['hero_line1'] ?? 'فكّ السيارة،' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white font-bold"></div>
        <div><label class="text-[10px] font-bold block">السطر 2 بالعنوان</label><input type="text" name="ters[hero_line2]" value="{{ $trCfg['hero_line2'] ?? 'واختر قطعتك' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white font-bold"></div>
    </div>
    <div class="grid grid-cols-2 gap-1.5">
        <div><label class="text-[10px] font-bold block">لون الأصفر (--sun)</label><input type="text" name="ters[accent_sun]" value="{{ $trCfg['accent_sun'] ?? '#FFC90A' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white dir-ltr font-mono"></div>
        <div><label class="text-[10px] font-bold block">زر الواجهة الثاني</label><input type="text" name="ters[hero_secondary_text]" value="{{ $trCfg['hero_secondary_text'] ?? 'كل القطع' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white"></div>
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#F2D5D7]">
        <span class="text-[11px] font-extrabold text-[#E1101F] block">طقم العجلة المفكك الـ 5 قطع</span>
        <input type="text" name="ters[kit_title]" value="{{ $trCfg['kit_title'] ?? 'طقم العجلة الأمامي كامل' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#F2D5D7] bg-white font-bold">
        <input type="text" name="ters[kit_btn]" value="{{ $trCfg['kit_btn'] ?? 'أضف الخمس قطع، 3,175 ر.س' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white">
        @foreach($trPartsEdit as $pk => $pv)
            <div class="grid grid-cols-2 gap-1">
                <input type="text" name="ters[kit_parts][{{ $pk }}][name]" value="{{ $pv['name'] }}" class="text-xs px-2 py-1 rounded border border-[#F2D5D7] bg-white font-bold">
                <input type="text" name="ters[kit_parts][{{ $pk }}][price]" value="{{ $pv['price'] }}" class="text-xs px-2 py-1 rounded border border-[#F2D5D7] bg-white">
            </div>
        @endforeach
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#F2D5D7]">
        <span class="text-[11px] font-extrabold text-[#E1101F] block">كتالوج القطع والسيارات والشحن</span>
        <input type="text" name="ters[shop_title]" value="{{ $trCfg['shop_title'] ?? 'الأكثر طلبًا' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white font-bold">
        @foreach($trProdsEdit as $i => $pr)
            <div class="p-2 rounded-xl border border-[#F2D5D7] bg-white space-y-1">
                <input type="hidden" name="ters[products][{{ $i }}][k]" value="{{ $pr['k'] ?? ('part' . $i) }}">
                <input type="hidden" name="ters[products][{{ $i }}][c]" value="{{ $pr['c'] ?? 'brakes' }}">
                <div class="grid grid-cols-3 gap-1">
                    <input type="text" name="ters[products][{{ $i }}][n]" value="{{ $pr['n'] ?? '' }}" placeholder="اسم القطعة" class="col-span-2 text-xs px-1.5 py-1 rounded border border-[#F2D5D7] font-bold">
                    <input type="number" step="1" name="ters[products][{{ $i }}][p]" value="{{ $pr['p'] ?? 0 }}" placeholder="السعر" class="text-xs px-1.5 py-1 rounded border border-[#F2D5D7] dir-ltr">
                </div>
                <div class="grid grid-cols-2 gap-1">
                    <input type="text" name="ters[products][{{ $i }}][s]" value="{{ $pr['s'] ?? '' }}" placeholder="رقم القطعة" class="text-[11px] px-1.5 py-1 rounded border border-[#F2D5D7] dir-ltr">
                    <input type="text" name="ters[products][{{ $i }}][img]" value="{{ $pr['img'] ?? '' }}" placeholder="رابط صورة (اختياري)" class="text-[10px] px-1.5 py-1 rounded border border-[#F2D5D7] dir-ltr">
                </div>
                <input type="file" name="ters_prod_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]">
            </div>
        @endforeach
        <input type="text" name="ters[fit_title]" value="{{ $trCfg['fit_title'] ?? 'وش سيارتك؟' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white font-bold">
        <div><label class="text-[10px] block">السيارات المدعومة (الشركة | الموديل | من سنة | إلى سنة)</label><textarea name="ters[cars_text]" rows="3" class="w-full text-[11px] px-2 py-1 rounded border border-[#F2D5D7] bg-white">{{ $trCfg['cars_text'] ?? $trDefaultCars }}</textarea></div>
        <input type="text" name="ters[ware_title]" value="{{ $trCfg['ware_title'] ?? 'من الرف إلى بابك' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white font-bold">
        <textarea name="ters[ware_steps_text]" rows="3" placeholder="العنوان | الشرح" class="w-full text-[11px] px-2 py-1 rounded border border-[#F2D5D7] bg-white">{{ $trCfg['ware_steps_text'] ?? $trDefaultWareSteps }}</textarea>
        <input type="file" name="ters_ware_file" accept="image/*" class="w-full text-[10px]">
        <input type="text" name="ters[ware_image]" value="{{ $trCfg['ware_image'] ?? '' }}" placeholder="رابط صورة المستودع" class="w-full text-[10px] px-2 py-1 rounded border border-[#F2D5D7] bg-white dir-ltr">
        <input type="text" name="ters[vin_title]" value="{{ $trCfg['vin_title'] ?? 'ما عرفت اسم القطعة؟' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white font-bold">
        <input type="text" name="ters[vin_subtitle]" value="{{ $trCfg['vin_subtitle'] ?? 'أرسل لنا رقم الهيكل، ونحدد لك القطعة الصحيحة لسيارتك.' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white">
        <input type="text" name="ters[vin_btn]" value="{{ $trCfg['vin_btn'] ?? 'أرسل الرقم' }}" class="w-full text-xs px-2 py-1 rounded-lg border border-[#F2D5D7] bg-white">
    </div>
</div>

<!-- Madar Home Services Full Theme Studio Controls -->
<div id="madarThemeStudioBox" class="border-2 border-[#0F7A54]/30 rounded-2xl p-4 bg-[#F3F8F5] space-y-3 {{ $site->theme === 'madar' ? '' : 'hidden' }}">
    <input type="hidden" name="has_madar_settings" value="1" {{ $site->theme === 'madar' ? '' : 'disabled' }}>
    <div class="flex items-center justify-between border-b border-[#D2E4DB] pb-2">
        <h3 class="text-xs font-extrabold text-[#12211B]">تخصيص كامل ثيم مدار</h3>
        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#0F7A54] text-white">صيانة وتنظيف</span>
    </div>

    <div class="grid grid-cols-2 gap-1.5">
        <input type="text" name="madar[hero_line1]" value="{{ $mdCfg['hero_line1'] ?? 'بيتك مرتاح.' }}" placeholder="سطر 1" class="text-xs px-2 py-1.5 rounded-lg border border-[#D2E4DB] bg-white font-bold">
        <input type="text" name="madar[hero_line2]" value="{{ $mdCfg['hero_line2'] ?? 'وإحنا نتكفّل.' }}" placeholder="سطر 2" class="text-xs px-2 py-1.5 rounded-lg border border-[#D2E4DB] bg-white">
    </div>
    <div><label class="text-[10px] font-bold block">المدن المتاحة (مفصولة بفاصلة عربية ،)</label><input type="text" name="madar[cities_csv]" value="{{ $mdCfg['cities_csv'] ?? 'الرياض، جدة، الدمام' }}" class="w-full text-xs px-2 py-1.5 rounded-lg border border-[#D2E4DB] bg-white"></div>

    <div class="grid grid-cols-2 gap-1.5 pt-2 border-t border-[#D2E4DB]">
        <input type="text" name="madar[services_title]" value="{{ $mdCfg['services_title'] ?? 'كل اللي يحتاجه بيتك،' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white font-bold">
        <input type="text" name="madar[services_em]" value="{{ $mdCfg['services_em'] ?? 'بسعر معلن.' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white">
        <input type="text" name="madar[steps_title]" value="{{ $mdCfg['steps_title'] ?? 'ثلاث خطوات' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white font-bold">
        <input type="text" name="madar[steps_em]" value="{{ $mdCfg['steps_em'] ?? 'وخلصنا.' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white">
        <input type="text" name="madar[plans_title]" value="{{ $mdCfg['plans_title'] ?? 'باقات توفّر عليك' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white font-bold">
        <input type="text" name="madar[plans_em]" value="{{ $mdCfg['plans_em'] ?? 'طول السنة.' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white">
        <input type="text" name="madar[book_title]" value="{{ $mdCfg['book_title'] ?? 'احجز موعدك' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white font-bold">
        <input type="text" name="madar[book_em]" value="{{ $mdCfg['book_em'] ?? 'في دقيقة.' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white">
        <input type="text" name="madar[reviews_title]" value="{{ $mdCfg['reviews_title'] ?? 'عملاؤنا' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white font-bold">
        <input type="text" name="madar[reviews_em]" value="{{ $mdCfg['reviews_em'] ?? 'يحكون.' }}" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] bg-white">
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#D2E4DB]">
        <span class="text-[11px] font-extrabold text-[#0F7A54] block">الباقات والخطط الـ 3</span>
        @foreach($mdPlansEdit as $i => $pl)
            <div class="p-2 rounded-xl border border-[#D2E4DB] bg-white space-y-1">
                <div class="grid grid-cols-2 gap-1">
                    <input type="text" name="madar[plans][{{ $i }}][title]" value="{{ $pl['title'] ?? '' }}" placeholder="اسم الباقة" class="text-xs px-2 py-1 rounded border border-[#D2E4DB] font-bold">
                    <input type="text" name="madar[plans][{{ $i }}][price]" value="{{ $pl['price'] ?? '' }}" placeholder="السعر" class="text-xs px-2 py-1 rounded border border-[#D2E4DB]">
                </div>
                <div class="flex items-center gap-2">
                    <input type="text" name="madar[plans][{{ $i }}][note]" value="{{ $pl['note'] ?? '' }}" placeholder="ملاحظة" class="flex-1 text-xs px-2 py-1 rounded border border-[#D2E4DB]">
                    <label class="inline-flex items-center gap-1 text-[10px] font-bold"><input type="checkbox" name="madar[plans][{{ $i }}][best]" value="1" {{ !empty($pl['best']) ? 'checked' : '' }}><span>مميزة</span></label>
                </div>
                <textarea name="madar[plans][{{ $i }}][features]" rows="2" placeholder="ميزة في كل سطر" class="w-full text-[11px] px-2 py-1 rounded border border-[#D2E4DB]">{{ is_array($pl['features'] ?? null) ? implode("\n", $pl['features']) : ($pl['features'] ?? '') }}</textarea>
            </div>
        @endforeach
    </div>
</div>

<!-- Basma Dental Clinic Full Theme Studio Controls -->
<div id="basmaThemeStudioBox" class="border-2 border-[#0B4A3D]/30 rounded-2xl p-4 bg-[#F3F7F2] space-y-3 {{ $site->theme === 'basma' ? '' : 'hidden' }}">
    <input type="hidden" name="has_basma_settings" value="1" {{ $site->theme === 'basma' ? '' : 'disabled' }}>
    <div class="flex items-center justify-between border-b border-[#CFE0D7] pb-2">
        <h3 class="text-xs font-extrabold text-[#04291F]">تخصيص كامل ثيم بسمة للأسنان</h3>
        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#04291F] text-[#FF7A66]">عيادة تفاعلية</span>
    </div>

    <div class="space-y-1.5">
        <span class="text-[11px] font-extrabold text-[#0B4A3D] block">نصوص مشاهد الفيديو التفاعلية (2 – 5)</span>
        <input type="text" name="basma[h1]" value="{{ $bmCfg['h1'] ?? 'كل سن يرجع لمكانه' }}" placeholder="عنوان 2" class="w-full text-xs px-2 py-1 rounded-lg border border-[#CFE0D7] bg-white font-bold">
        <input type="text" name="basma[p1]" value="{{ $bmCfg['p1'] ?? 'التقويم يحرّك الأسنان بقوة خفيفة ومحسوبة على مدى أشهر.' }}" placeholder="نص 2" class="w-full text-[11px] px-2 py-1 rounded-lg border border-[#CFE0D7] bg-white">
        <input type="text" name="basma[h2]" value="{{ $bmCfg['h2'] ?? 'جذر جديد مكان السن المفقود' }}" placeholder="عنوان 3" class="w-full text-xs px-2 py-1 rounded-lg border border-[#CFE0D7] bg-white font-bold">
        <input type="text" name="basma[p2]" value="{{ $bmCfg['p2'] ?? 'زرعة من التيتانيوم تلتحم بالعظم، ثم دعامة، ثم تاج بلون أسنانك.' }}" placeholder="نص 3" class="w-full text-[11px] px-2 py-1 rounded-lg border border-[#CFE0D7] bg-white">
        <input type="text" name="basma[h3]" value="{{ $bmCfg['h3'] ?? 'لون أفتح بإشراف الطبيب' }}" placeholder="عنوان 4" class="w-full text-xs px-2 py-1 rounded-lg border border-[#CFE0D7] bg-white font-bold">
        <input type="text" name="basma[p3]" value="{{ $bmCfg['p3'] ?? 'نفحص اللثة والحشوات أولًا.' }}" placeholder="نص 4" class="w-full text-[11px] px-2 py-1 rounded-lg border border-[#CFE0D7] bg-white">
        <input type="text" name="basma[h4]" value="{{ $bmCfg['h4'] ?? 'الخطوة الأولى كشف واحد' }}" placeholder="عنوان 5" class="w-full text-xs px-2 py-1 rounded-lg border border-[#CFE0D7] bg-white font-bold">
        <input type="text" name="basma[p4]" value="{{ $bmCfg['p4'] ?? 'اختر الطبيب والوقت المناسب، ونأكد لك الموعد على جوالك.' }}" placeholder="نص 5" class="w-full text-[11px] px-2 py-1 rounded-lg border border-[#CFE0D7] bg-white">
    </div>

    <div class="space-y-1.5 pt-2 border-t border-[#CFE0D7]">
        <span class="text-[11px] font-extrabold text-[#0B4A3D] block">الأطباء الـ 4 والأقسام والترخيص</span>
        <input type="text" name="basma[case_title]" value="{{ $bmCfg['case_title'] ?? 'وين المشكلة؟' }}" class="w-full text-xs px-2 py-1 rounded border border-[#CFE0D7] bg-white font-bold">
        <input type="text" name="basma[svc_title]" value="{{ $bmCfg['svc_title'] ?? 'خدمات العيادة' }}" class="w-full text-xs px-2 py-1 rounded border border-[#CFE0D7] bg-white font-bold">
        <input type="text" name="basma[visit_title]" value="{{ $bmCfg['visit_title'] ?? 'زيارتك الأولى، خطوة بخطوة' }}" class="w-full text-xs px-2 py-1 rounded border border-[#CFE0D7] bg-white font-bold">
        <input type="text" name="basma[docs_title]" value="{{ $bmCfg['docs_title'] ?? 'أطباء العيادة' }}" class="w-full text-xs px-2 py-1 rounded border border-[#CFE0D7] bg-white font-bold">
        @foreach($bmDocsEdit as $i => $dc)
            <div class="p-2 rounded-xl border border-[#CFE0D7] bg-white space-y-1">
                <div class="grid grid-cols-2 gap-1">
                    <input type="text" name="basma[doctors][{{ $i }}][name]" value="{{ $dc['name'] ?? '' }}" placeholder="اسم الطبيب" class="text-xs px-2 py-1 rounded border border-[#CFE0D7] font-bold">
                    <input type="text" name="basma[doctors][{{ $i }}][role]" value="{{ $dc['role'] ?? '' }}" placeholder="التخصص" class="text-xs px-2 py-1 rounded border border-[#CFE0D7]">
                </div>
                <div class="grid grid-cols-2 gap-1">
                    <input type="text" name="basma[doctors][{{ $i }}][days]" value="{{ $dc['days'] ?? '' }}" placeholder="أيام العمل" class="text-[11px] px-2 py-1 rounded border border-[#CFE0D7]">
                    <input type="text" name="basma[doctors][{{ $i }}][services]" value="{{ $dc['services'] ?? '' }}" placeholder="أقسام الطبيب" class="text-[11px] px-2 py-1 rounded border border-[#CFE0D7] dir-ltr">
                </div>
                <input type="file" name="basma_doc_files[{{ $i }}]" accept="image/*" class="w-full text-[10px]">
                <input type="text" name="basma[doctors][{{ $i }}][image]" value="{{ $dc['image'] ?? '' }}" placeholder="رابط صورة الطبيب" class="w-full text-[10px] px-2 py-1 rounded border border-[#CFE0D7] dir-ltr">
            </div>
        @endforeach
        <div class="grid grid-cols-2 gap-1.5">
            <input type="text" name="basma[book_title]" value="{{ $bmCfg['book_title'] ?? 'احجز موعدك' }}" class="text-xs px-2 py-1 rounded border border-[#CFE0D7] bg-white font-bold">
            <input type="text" name="basma[license]" value="{{ $bmCfg['license'] ?? 'ترخيص معتمد' }}" placeholder="رقم الترخيص" class="text-xs px-2 py-1 rounded border border-[#CFE0D7] bg-white">
        </div>
        <input type="text" name="basma[footer_cta]" value="{{ $bmCfg['footer_cta'] ?? 'نشوفك في العيادة' }}" class="w-full text-xs px-2 py-1 rounded border border-[#CFE0D7] bg-white font-bold">
    </div>
</div>
