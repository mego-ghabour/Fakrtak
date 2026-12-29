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
