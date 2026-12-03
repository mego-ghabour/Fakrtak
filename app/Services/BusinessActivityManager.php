<?php

namespace App\Services;

class BusinessActivityManager
{
    /**
     * Get all registered business activities / sectors
     */
    public static function all(): array
    {
        return [
            'restaurant' => [
                'id' => 'restaurant',
                'name' => 'المطاعم والكافيهات',
                'category' => 'أغذية ومشروبات',
                'icon' => 'fa-utensils',
                'default_theme' => 'restaurant',
                'desc' => 'منيو تفاعلي بالأطباق والأسعار، تصنيفات أطعمة ومشروبات، حجز طاولات، ونظام طلب فوري بالواتساب.',
                'label' => 'اسم المطعم أو الكافيه',
                'placeholder' => 'مثال: مطعم شواية الديرة',
            ],
            'realestate' => [
                'id' => 'realestate',
                'name' => 'العقارات والوساطة والمقاولات',
                'category' => 'عقارات',
                'icon' => 'fa-city',
                'default_theme' => 'realestate',
                'desc' => 'فلترة عقارات، بطاقات عروض بالمساحة والأسعار، طلبات معاينة بالواتساب، ورخصة فال العقارية.',
                'label' => 'اسم المكتب أو الشركة العقارية',
                'placeholder' => 'مثال: شركة دار النخبة العقارية',
            ],
            'law' => [
                'id' => 'law',
                'name' => 'المحاماة والاستشارات القانونية',
                'category' => 'استشارات وقانون',
                'icon' => 'fa-scale-balanced',
                'default_theme' => 'law',
                'desc' => 'تخصصات قانونية، حجز استشارات (حضوري/عن بعد)، فريق المستشارين، وصياغة العقود.',
                'label' => 'اسم مكتب المحاماة أو الشركة القانونية',
                'placeholder' => 'مثال: شركة العدالة للمحاماة والاستشارات',
            ],
            'beauty' => [
                'id' => 'beauty',
                'name' => 'الصالونات ومراكز التجميل والسبا',
                'category' => 'تجميل وعناية',
                'icon' => 'fa-spa',
                'default_theme' => 'beauty',
                'desc' => 'قائمة خدمات تجميلية، باقات العروس والسبا، وحجز المواعيد المسبقة لضمان الخصوصية.',
                'label' => 'اسم الصالون أو مركز التجميل',
                'placeholder' => 'مثال: مركز لمسة حرير للتجميل',
            ],
            'medical' => [
                'id' => 'medical',
                'name' => 'العيادات والمراكز الطبية',
                'category' => 'صحة وطب',
                'icon' => 'fa-user-doctor',
                'default_theme' => 'medical',
                'desc' => 'استعراض التخصصات الطبية، الأطباء، عروض جلسات العلاج، وحجز الكشوفات المباشرة.',
                'label' => 'اسم العيادة أو المركز الطبي',
                'placeholder' => 'مثال: عيادات النخبة لطب الأسنان',
            ],
            'fitness' => [
                'id' => 'fitness',
                'name' => 'النوادي والمدربين الرياضيين',
                'category' => 'رياضة ولياقة',
                'icon' => 'fa-dumbbell',
                'default_theme' => 'fitness',
                'desc' => 'باقات الاشتراكات (شهري/سنوي)، كباتن التدريب، وحجز الحصص الرياضية والاستفسار.',
                'label' => 'اسم النادي أو الصالة الرياضية',
                'placeholder' => 'مثال: نادي أبطال اللياقة FitPro',
            ],
            'corporate' => [
                'id' => 'corporate',
                'name' => 'الشركات والمؤسسات والتجارة العامة',
                'category' => 'شركات وأعمال',
                'icon' => 'fa-building',
                'default_theme' => 'corporate',
                'desc' => 'سابقة الأعمال، شركاء النجاح، قطاعات العمل، وطلب عروض الأسعار الرسمية B2B.',
                'label' => 'اسم الشركة أو المؤسسة',
                'placeholder' => 'مثال: شركة الرواد للاستشارات والتجارة',
            ],
            'tech' => [
                'id' => 'tech',
                'name' => 'التقنية والبرمجيات وشركات SaaS',
                'category' => 'تقنية وتطبيقات',
                'icon' => 'fa-laptop-code',
                'default_theme' => 'tech',
                'desc' => 'مزايا المنصة السحابية، باقات الاشتراك، تكامل الـ API، وطلب العرض الحي Live Demo.',
                'label' => 'اسم المنصة أو الحل التقني',
                'placeholder' => 'مثال: منصة سحاب السريعة',
            ],
            'portfolio' => [
                'id' => 'portfolio',
                'name' => 'المصورين والمستقلين وصناع المحتوى',
                'category' => 'بورتفوليو وإبداع',
                'icon' => 'fa-palette',
                'default_theme' => 'portfolio',
                'desc' => 'ألبومات صور بصرية عالية الدقة، باقات التغطية والإنتاج، ونموذج التعاقد المباشر.',
                'label' => 'اسم المصور أو المستقل أو الاستوديو',
                'placeholder' => 'مثال: استوديو عدسة المحترف للتصوير',
            ],
            'services' => [
                'id' => 'services',
                'name' => 'الخدمات الفنية والصيانة المنزلية',
                'category' => 'خدمات سريعة',
                'icon' => 'fa-screwdriver-wrench',
                'default_theme' => 'services',
                'desc' => 'خدمات الصيانة والتشغيل، باقات الفحص الدوري، وطلب الفني الفوري عبر واتساب.',
                'label' => 'اسم مؤسسة الخدمات أو الصيانة',
                'placeholder' => 'مثال: الفهد لخدمات الصيانة والتشغيل',
            ],
            'retail' => [
                'id' => 'retail',
                'name' => 'المتاجر والتجزئة والمنتجات الاستهلاكية',
                'category' => 'تجارة وتجزئة',
                'icon' => 'fa-store',
                'default_theme' => 'corporate',
                'desc' => 'كتالوج منتجات بالصور والأسعار، تصنيفات البضائع، وطلب فوري واستفسار مباشر عبر الواتساب.',
                'label' => 'اسم المتجر أو النشاط التجاري',
                'placeholder' => 'مثال: متجر أصالة للتجارة والتجزئة',
            ],
            'other' => [
                'id' => 'other',
                'name' => 'أخرى (نشاط تجاري مخصص / غير مدرج بالقائمة)',
                'category' => 'نشاط مخصص',
                'icon' => 'fa-briefcase',
                'default_theme' => 'corporate',
                'desc' => 'واجهة مرنة وشاملة تناسب أي نشاط تجاري، تشمل التعريف بنشاطك، عرض خدماتك، ونظام التواصل الفوري.',
                'label' => 'اسم النشاط أو المشروع التجاري',
                'placeholder' => 'مثال: مؤسسة الأفق للأعمال التجارية',
            ],
        ];
    }

    /**
     * Get specific activity by key
     */
    public static function get(string $key): ?array
    {
        $all = self::all();
        return $all[$key] ?? $all['other'];
    }

    /**
     * Get Arabic name for the activity
     */
    public static function getName(string $key): string
    {
        $item = self::get($key);
        return $item['name'] ?? $key;
    }
}
