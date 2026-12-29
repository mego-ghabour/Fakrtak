<?php

namespace App\Services;

class ThemeManager
{
    /**
     * Get all registered design themes (Visual Layouts & Styles)
     */
    public static function all(): array
    {
        return [
            'corporate' => [
                'id' => 'corporate',
                'name' => 'مودرن إكسكتيف (Modern Executive)',
                'style_name' => 'مودرن إكسكتيف',
                'english_name' => 'Modern Executive',
                'category' => 'عصري رصين',
                'description' => 'تصميم معماري منقسم 50/50 بأقسام منسقة، دليل خدمات ثنائي، ونموذج طلب عرض سعر رسمي.',
                'suitable_for' => ['الشركات والمؤسسات', 'المقاولات والاستشارات الهندسية', 'التجارة والتجزئة', 'الأنشطة المتنوعة'],
                'suitable_label' => 'الشركات والمؤسسات، الاستشارات والمقاولات، التجارة والتجزئة',
                'primary_color' => '#1d4ed8',
                'secondary_color' => '#0f172a',
                'icon' => 'fa-layer-group',
                'badge' => 'الأكثر طلباً',
                'is_active' => true,
            ],
            'restaurant' => [
                'id' => 'restaurant',
                'name' => 'فايبرانت وورم (Vibrant & Warm)',
                'style_name' => 'فايبرانت وورم',
                'english_name' => 'Vibrant & Warm',
                'category' => 'دافئ وحيوي',
                'description' => 'واجهة بصرية عريضة للمطاعم مع لوحة منيو أفقية، سلة طلب مجمعة عبر واتساب وحجز طاولات.',
                'suitable_for' => ['المطاعم والمشويات', 'الكافيهات والمحامص', 'المخابز والحلويات', 'الأسر المنتجة والتموين'],
                'suitable_label' => 'المطاعم والمشويات، الكافيهات، الحلويات والتموين',
                'primary_color' => '#c2410c',
                'secondary_color' => '#291d16',
                'icon' => 'fa-fire-flame-curved',
                'badge' => 'حيوي وتفاعلي',
                'is_active' => true,
            ],
            'baantepa' => [
                'id' => 'baantepa',
                'name' => 'بان تيبا الفاخر (Baan Tepa Bistro)',
                'style_name' => 'بان تيبا الفاخر',
                'english_name' => 'Baan Tepa Bistro',
                'category' => 'دافئ وتفاعلي',
                'description' => 'ثيم مطاعم راقٍ ومفعم بالحياة يضم بطاقات خدمات ملونة، قائمة الأكثر مبيعاً، معرض صور تفاعلي، ومخطط طاولات بمعاينة مباشرة.',
                'suitable_for' => ['المطاعم الراقية والحديثة', 'المطابخ العالمية والآسيوية', 'الكافيهات ولاونجات الطعام', 'الضيافة وحجز الطاولات'],
                'suitable_label' => 'المطاعم الراقية، المطابخ العالمية، الكافيهات وحجز الطاولات',
                'primary_color' => '#D63C16',
                'secondary_color' => '#29251F',
                'icon' => 'fa-bowl-food',
                'badge' => 'تصميم مطاعم متكامل',
                'is_active' => true,
            ],
            'realestate' => [
                'id' => 'realestate',
                'name' => 'جريد شوكيس (Grid Showcase)',
                'style_name' => 'جريد شوكيس',
                'english_name' => 'Grid Showcase',
                'category' => 'شبكي عريض',
                'description' => 'تصميم بانورامي عريض بصورة واجهة ممتدة وبطاقات عقارية مزدوجة واسعة لعرض الوحدات والمشاريع.',
                'suitable_for' => ['التطوير العقاري والوساطة', 'إدارة الأملاك والمجمعات', 'شركات الديكور والأثاث', 'المعارض التجارية'],
                'suitable_label' => 'التطوير والوساطة العقارية، إدارة الأملاك، الديكور والأثاث',
                'primary_color' => '#0369a1',
                'secondary_color' => '#0f172a',
                'icon' => 'fa-border-all',
                'badge' => 'عرض شبكي',
                'is_active' => true,
            ],
            'law' => [
                'id' => 'law',
                'name' => 'كلاسيك إيليت (Classic Luxury)',
                'style_name' => 'كلاسيك إيليت',
                'english_name' => 'Classic Luxury',
                'category' => 'كلاسيكي فخم',
                'description' => 'طابع رسمي رفيع بالأوبسيديان والذهبي والعاجي، يبرز الثقة والتخصصات وحجز الاستشارات السرية.',
                'suitable_for' => ['مكاتب المحاماة والتحكيم', 'الاستشارات المالية والضريبية', 'شركات الاستشارات الإدارية', 'المكاتب التنفيذية'],
                'suitable_label' => 'مكاتب المحاماة، الاستشارات المالية والإدارية، المكاتب التنفيذية',
                'primary_color' => '#b45309',
                'secondary_color' => '#111318',
                'icon' => 'fa-gem',
                'badge' => 'رسمي فخم',
                'is_active' => true,
            ],
            'medical' => [
                'id' => 'medical',
                'name' => 'كلين مينيمال (Clean Minimal)',
                'style_name' => 'كلين مينيمال',
                'english_name' => 'Clean Minimal',
                'category' => 'نقي ومينيمال',
                'description' => 'ألوان طبية هادئة ونقية مع مساحات بيضاء واسعة تركز على الوضوح المباشر وحجز المواعيد.',
                'suitable_for' => ['العيادات والمراكز الطبية', 'عيادات الأسنان والجلدية', 'المختبرات ومراكز التأهيل', 'مراكز التغذية والعلاج الطبيعي'],
                'suitable_label' => 'العيادات الطبية، الأسنان والجلدية، المختبرات والتأهيل',
                'primary_color' => '#0f766e',
                'secondary_color' => '#134e4a',
                'icon' => 'fa-circle-check',
                'badge' => 'بسيط ومريح',
                'is_active' => true,
            ],
            'dental' => [
                'id' => 'dental',
                'name' => 'سمايلز لطب الأسنان (SMILES Dental)',
                'style_name' => 'سمايلز لطب الأسنان',
                'english_name' => 'SMILES Dental Studio',
                'category' => 'طبي وتجميلي',
                'description' => 'ثيم متخصص لعيادات الأسنان يبرز الخدمات العلاجية والتجميلية، أداة مقارنة الابتسامة قبل وبعد التفاعلية، الأطباء، والباقات.',
                'suitable_for' => ['عيادات ومراكز طب الأسنان', 'تقويم وزراعة الأسنان', 'تجميل الابتسامة والفينير', 'مراكز طب أسنان الأطفال'],
                'suitable_label' => 'عيادات الأسنان، تقويم وزراعة الأسنان، تجميل الابتسامة',
                'primary_color' => '#1565F5',
                'secondary_color' => '#041A46',
                'icon' => 'fa-tooth',
                'badge' => 'تصميم عيادات أسنان',
                'is_active' => true,
            ],
            'fitness' => [
                'id' => 'fitness',
                'name' => 'ديناميك دارك (Dynamic Dark)',
                'style_name' => 'ديناميك دارك',
                'english_name' => 'Dynamic Dark',
                'category' => 'داكن جريء',
                'description' => 'طابع رياضي داكن عالي التباين يبرز الباقات، الاشتراكات الشهرية والسنوية، وحجز الحصص التجريبية.',
                'suitable_for' => ['الأندية والصالات الرياضية', 'المدربون الشخصيون PT', 'مراكز الفنون القتالية', 'الأكاديميات الرياضية'],
                'suitable_label' => 'الأندية الرياضية، المدربين الشخصيين، الأكاديميات الرياضية',
                'primary_color' => '#e11d48',
                'secondary_color' => '#09090b',
                'icon' => 'fa-bolt',
                'badge' => 'داكن جريء',
                'is_active' => true,
            ],
            'beauty' => [
                'id' => 'beauty',
                'name' => 'سوفت إيليجانت (Soft Elegant)',
                'style_name' => 'سوفت إيليجانت',
                'english_name' => 'Soft Elegant',
                'category' => 'ناعم وانسيابي',
                'description' => 'تصميم بوتيك بإطارات مقوّسة وألوان عاجية ووردية ناعمة يبرز باقات العناية والسبا وحجز المواعيد.',
                'suitable_for' => ['صالونات التجميل النسائية', 'مراكز السبا والعناية بالبشرة', 'متاجر العطور ومستحضرات التجميل', 'تجهيز العرائس والأزياء'],
                'suitable_label' => 'الصالونات ومراكز التجميل، السبا والعناية، العطور والأزياء',
                'primary_color' => '#be185d',
                'secondary_color' => '#4c0519',
                'icon' => 'fa-wand-magic-sparkles',
                'badge' => 'أناقة ناعمة',
                'is_active' => true,
            ],
            'portfolio' => [
                'id' => 'portfolio',
                'name' => 'سينماتيك فيجوال (Cinematic Visual)',
                'style_name' => 'سينماتيك فيجوال',
                'english_name' => 'Cinematic Visual',
                'category' => 'بصري وفني',
                'description' => 'تصميم مجلة تحريرية بحواف حادة وجاليري سينمائي متباين يبرز الأعمال وباقات الإنتاج.',
                'suitable_for' => ['استوديوهات التصوير والإنتاج', 'المصممون والمستقلون', 'وكالات التسويق والإبداع', 'المهندسون المعماريون'],
                'suitable_label' => 'المصورين واستوديوهات الإنتاج، المصممين، وكالات الإبداع',
                'primary_color' => '#b45309',
                'secondary_color' => '#18181b',
                'icon' => 'fa-camera-retro',
                'badge' => 'إبداعي بصري',
                'is_active' => true,
            ],
            'tech' => [
                'id' => 'tech',
                'name' => 'فيوتشر تك (Future Tech)',
                'style_name' => 'فيوتشر تك',
                'english_name' => 'Future Tech',
                'category' => 'تقني ومستقبلي',
                'description' => 'واجهة SaaS متمركزة بإطار متصفح للنظام وشبكة بنتو داكنة لعرض البرمجيات والباقات وطلب الديمو.',
                'suitable_for' => ['شركات البرمجيات وSaaS', 'تطبيقات الجوال والأنظمة السحابية', 'الأمن السيبراني والاستضافة', 'الوكالات التقنية والرقمية'],
                'suitable_label' => 'شركات البرمجيات وSaaS، التطبيقات، الحلول السحابية والرقمية',
                'primary_color' => '#0e7490',
                'secondary_color' => '#060b14',
                'icon' => 'fa-microchip',
                'badge' => 'تقني عصري',
                'is_active' => true,
            ],
            'services' => [
                'id' => 'services',
                'name' => 'فاست أكشن (Fast Action)',
                'style_name' => 'فاست أكشن',
                'english_name' => 'Fast Action',
                'category' => 'سريع ومباشر',
                'description' => 'تصميم استجابة فورية بنموذج طلب فني مدمج في الواجهة وأزرار اتصال مباشر على مدار الساعة.',
                'suitable_for' => ['الصيانة المنزلية والتشغيل', 'التكييف والكهرباء والسباكة', 'شركات التنظيف ومكافحة الآفات', 'النقل والخدمات اللوجستية'],
                'suitable_label' => 'الصيانة المنزلية والتشغيل، التكييف والسباكة، التنظيف والنقل',
                'primary_color' => '#d97706',
                'secondary_color' => '#18181b',
                'icon' => 'fa-phone-volume',
                'badge' => 'اتصال وطلب فوري',
                'is_active' => true,
            ],
            'qafila' => [
                'id' => 'qafila',
                'name' => 'قافلة للشحن واللوجستيات (Qafila 3D)',
                'style_name' => 'قافلة 3D',
                'english_name' => 'Qafila Logistics',
                'category' => 'لوجستي ونقل 3D',
                'description' => 'ثيم تفاعلي ثلاثي الأبعاد لشركات الشحن والنقل اللوجستي مع حاسبة أسعار فورية بين المدن وتتبع حالة الشحنة.',
                'suitable_for' => ['شركات الشحن والنقل البري', 'الخدمات اللوجستية والتخزين', 'التوصيل للمتاجر الإلكترونية', 'التخليص الجمركي والموانئ'],
                'suitable_label' => 'الشحن البري، الخدمات اللوجستية، التخزين والتخليص الجمركي',
                'primary_color' => '#6B34FF',
                'secondary_color' => '#12062B',
                'icon' => 'fa-truck-fast',
                'badge' => 'مشهد ثلاثي الأبعاد 3D',
                'is_active' => true,
            ],
            'ayar' => [
                'id' => 'ayar',
                'name' => 'عيار لصيانة السيارات (Ayar Auto)',
                'style_name' => 'عيار التفاعلي',
                'english_name' => 'Ayar Car Service',
                'category' => 'صيانة سيارات وتفاعلي',
                'description' => 'ثيم متكامل لمراكز صيانة السيارات يتميز بعدّاد كيلومترات ميكانيكي متحرك يحدد الصيانة المستحقة، مع جدول باقات وفروع حسب المدينة ونظام حجز مواعيد.',
                'suitable_for' => ['مراكز صيانة السيارات السريعة', 'ورش الميكانيكا والكهرباء', 'تغيير الزيوت والإطارات', 'العناية بالسيارات والتلميع'],
                'suitable_label' => 'صيانة السيارات، تغيير الزيوت، الإطارات والبطاريات، العناية والتلميع',
                'primary_color' => '#0B3B3C',
                'secondary_color' => '#F2A900',
                'icon' => 'fa-wrench',
                'badge' => 'عدّاد صيانة تفاعلي',
                'is_active' => true,
            ],
            'ters' => [
                'id' => 'ters',
                'name' => 'تِرس لقطع غيار السيارات (Ters Parts)',
                'style_name' => 'تِرس التفاعلي',
                'english_name' => 'Ters Auto Parts',
                'category' => 'متجر قطع غيار تفاعلي',
                'description' => 'متجر قطع غيار سيارات تفاعلي يتميز بتفكيك طقم العجلة بالتمرير، بحث بالقطعة والسيارة ورقم الهيكل VIN، وسلة مشتريات بأنيميشن طيران القطعة.',
                'suitable_for' => ['متاجر قطع غيار السيارات', 'مراكز الجنوط والفرامل', 'تجهيز السيارات الرياضية', 'قطع المحرك والإضاءة'],
                'suitable_label' => 'قطع غيار السيارات، الفرامل والتعليق، الجنوط والإطارات، الإضاءة',
                'primary_color' => '#E1101F',
                'secondary_color' => '#3D0408',
                'icon' => 'fa-gears',
                'badge' => 'تفكيك ثلاثي تفاعلي',
                'is_active' => true,
            ],
            'madar' => [
                'id' => 'madar',
                'name' => 'مدار للصيانة والتنظيف المنزلي (Madar)',
                'style_name' => 'مدار السريع',
                'english_name' => 'Madar Home Services',
                'category' => 'صيانة وتنظيف منزلي',
                'description' => 'قالب صيانة وتنظيف منزلي بأسعار معلنة واضحة مع حجز فوري بالمدينة واليوم والساعة، باقات سنوية وشهرية، وضمان خدمة.',
                'suitable_for' => ['شركات صيانة المكيفات', 'تنظيف الكنب والسجاد والمنازل', 'أعمال السباكة والكهرباء', 'الخدمات المنزلية السريعة'],
                'suitable_label' => 'صيانة المكيفات، التنظيف المنزلي، السباكة والخدمات الفورية',
                'primary_color' => '#0F7A54',
                'secondary_color' => '#06120D',
                'icon' => 'fa-house-circle-check',
                'badge' => 'حجز فوري بأسعار معلنة',
                'is_active' => true,
            ],
            'basma' => [
                'id' => 'basma',
                'name' => 'بسمة لطب الأسنان التفاعلي (Basma Clinic)',
                'style_name' => 'بسمة التفاعلي',
                'english_name' => 'Basma Dental Clinic',
                'category' => 'طبي وفيديو تفاعلي',
                'description' => 'قالب عيادات أسنان فاخر بمشاهد فيديو متدرجة، مخطط أسنان تفاعلي لتشخيص الحالة، عرض الأطباء، ونموذج حجز موعد بالطبيب والساعة.',
                'suitable_for' => ['عيادات ومراكز طب الأسنان', 'تقويم وزراعة وتبييض الأسنان', 'عيادات الأطفال والتركيبات', 'المجمعات الطبية المتخصصة'],
                'suitable_label' => 'عيادات الأسنان، زراعة وتقويم الأسنان، التبييض والفحص الشامل',
                'primary_color' => '#0B4A3D',
                'secondary_color' => '#FF7A66',
                'icon' => 'fa-face-smile-beam',
                'badge' => 'مخطط أسنان ومشاهد فيديو',
                'is_active' => true,
            ],
            'sajed' => [
                'id' => 'sajed',
                'name' => 'ساجد بريميوم (Sajed)',
                'style_name' => 'ساجد',
                'english_name' => 'Sajed',
                'category' => 'احترافي متكامل',
                'description' => 'ثيم احترافي راقٍ يتميز بهيدر مرن وفوتر تنفيذي فاخر متعدد الأعمدة مع تحكم كامل في الروابط، الشعار، وحسابات التواصل الاجتماعي.',
                'suitable_for' => ['الشركات والمؤسسات', 'المتاجر والخدمات', 'الاستشارات والعيادات', 'المشاريع المتنوعة'],
                'suitable_label' => 'الشركات والمؤسسات، المتاجر، الاستشارات والمشاريع الاحترافية',
                'primary_color' => '#0f5c4d',
                'secondary_color' => '#0b1117',
                'icon' => 'fa-award',
                'badge' => 'ثيم ساجد الاحترافي',
                'is_active' => true,
            ],
        ];
    }

    /**
     * Get theme details by key
     */
    public static function get(string $key): ?array
    {
        $all = self::all();
        return $all[$key] ?? $all['corporate'];
    }

    /**
     * Get Arabic name of theme
     */
    public static function getName(string $key): string
    {
        $theme = self::get($key);
        return $theme['name'] ?? $key;
    }

    /**
     * Check if theme view exists, fallback to corporate
     */
    public static function getView(string $themeKey): string
    {
        if (view()->exists("themes.{$themeKey}.index")) {
            return "themes.{$themeKey}.index";
        }
        return "themes.corporate.index";
    }
}
