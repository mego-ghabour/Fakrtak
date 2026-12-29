<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleSitesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Super Admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@fekrty.com'],
            [
                'name' => 'المدير العام (Super Admin)',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'phone' => '+966500000000',
            ]
        );

        // 2. Create Tenant Users
        $tenantUser = User::updateOrCreate(
            ['email' => 'rowad@corp.com'],
            [
                'name' => 'م. عبدالرحمن (شركة الرواد)',
                'password' => Hash::make('password'),
                'role' => 'tenant_owner',
                'phone' => '+966501234567',
            ]
        );

        $demoDefinitions = [
            'restaurant' => [
                'slug' => 'restaurant-demo',
                'legacy_slug' => 'al-basha-grill',
                'theme' => 'restaurant',
                'name' => 'مطعم ومشويات الباشا الشامي',
                'tagline' => 'أشهى المأكولات الشامية والمشويات على الفحم بنكهة زمان',
                'badge' => 'لحوم طازجة بلدي 100% يومياً',
                'desc' => 'نأخذكم في رحلة طهي أصيلة تعيد إليكم مذاق المشاوي الحلبية والمقبلات الشامية الفاخرة المحضرة بأجود المكونات الطازجة يومياً.',
                'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80',
                'color' => '#c2410c',
                'phone' => '+966549988776',
                'address' => 'الدمام - كورنيش الشرقية - مجمع الشاطئ الترفيهي',
                'hours' => 'يومياً: 12:00 ظهراً - 1:30 بعد منتصف الليل',
                'products' => [
                    [
                        'name' => 'صينية مشويات الباشا الملكية العائلية (4-5 أفراد)',
                        'price' => 240,
                        'sale_price' => 199,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'تشكيلة كباب حلبي، أوصال نعيمي، شيش طاووق، ريش ضأن مع سيرفيس المقبلات الشامية والأرز البسمتي.',
                        'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'كيلو كباب نعيمي بلدي مشوي على الفحم',
                        'price' => 150,
                        'sale_price' => null,
                        'badge' => 'لحم طازج 100%',
                        'desc' => 'متبل بالخلطة الشامية الأصلية ويقدم مع الخبز المحمص بالبيواز وصلصة الثومية الحارة.',
                        'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'بوكس ساندوتشات شاورما وشيش عائلي مع البطاطس والمقبلات',
                        'price' => 88,
                        'sale_price' => 69,
                        'badge' => 'عرض توفير',
                        'desc' => '6 ساندوتشات صاج مقطعة عربي مع أصابع بطاطس مقرمشة وثومية ومخلل ومشروب لتر.',
                        'image' => 'https://images.unsplash.com/photo-1561758033-d89a9ad46330?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'realestate' => [
                'slug' => 'realestate-demo',
                'theme' => 'realestate',
                'name' => 'شركة رواسي للتطوير والتسويق العقاري',
                'tagline' => 'نخبة المشاريع السكنية والتجارية في أرقى أحياء العاصمة',
                'badge' => 'وسيط عقاري معتمد برخصة فال',
                'desc' => 'نقدم مشاريع سكنية وتجارية حصرية بمواقع استراتيجية وتشطيبات عصرية مع حلول تمويلية معتمدة.',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                'color' => '#0369a1',
                'phone' => '+966509988112',
                'address' => 'الرياض - حي الملقا - طريق أنس بن مالك',
                'hours' => 'السبت - الخميس: 9:00 ص - 10:00 م',
                'products' => [
                    [
                        'name' => 'فيلا مودرن فاخرة درج صالة بحي النرجس شمال الرياض',
                        'price' => 3100000,
                        'sale_price' => 2850000,
                        'badge' => 'للبيع - إفراغ فوري',
                        'desc' => 'مساحة 375 م² مع مسبح ومصعد وتكييف مركزي وتشطيبات ألترا ديلوكس مع ضمانات 15 سنة.',
                        'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'شقة تمليك فندقية 4 غرف مع شرفة إطلالة بانورامية',
                        'price' => 890000,
                        'sale_price' => 840000,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'مساحة 165 م² بحي الياسمين، موقف خاص، دخول ذكي، وخدمات أمنية على مدار الساعة.',
                        'image' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'أرض تجارية استثمارية على شارع رئيسي بعرض 60م',
                        'price' => 4500000,
                        'sale_price' => 4200000,
                        'badge' => 'فرصة استثمارية',
                        'desc' => 'مساحة 900 م² مناسبة لبناء مجمع تجاري مكاتب أو معارض بنسبة عائد استثماري متوقعة 11%.',
                        'image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'law' => [
                'slug' => 'law-demo',
                'theme' => 'law',
                'name' => 'شركة العدالة للمحاماة والاستشارات القانونية',
                'tagline' => 'حماية حقوقكم وصياغة استراتيجيات قانونية استباقية محكمة',
                'badge' => 'محامون مرخصون لدى وزارة العدل',
                'desc' => 'نضع خبرتنا التراكمية في الترافع وصياغة العقود التجارية والشركات لضمان أقصى درجات الحماية القانونية لمصالحكم.',
                'image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80',
                'color' => '#b45309',
                'phone' => '+966504433221',
                'address' => 'الرياض - حي العليا - طريق الملك فهد - برج الفيصلية',
                'hours' => 'الأحد - الخميس: 8:30 ص - 5:30 م',
                'products' => [
                    [
                        'name' => 'باقة الاستشارات القانونية السنوية للشركات والمؤسسات',
                        'price' => 5500,
                        'sale_price' => 4500,
                        'badge' => 'عقد سنوي شامل',
                        'desc' => 'تشمل مراجعة العقود الدورية، تقديم الرأي القانوني، وصياغة لوائح العمل وحوكمة الشركات.',
                        'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'صياغة وتدقيق العقود والاتفاقيات التجارية والشراكات',
                        'price' => 1500,
                        'sale_price' => 1200,
                        'badge' => 'إنجاز خلال 48 ساعة',
                        'desc' => 'صياغة قانونية متخصصة تسد كافة الثغرات وتحمي حقوق الشركاء وفق نظام الشركات السعودي الحديث.',
                        'image' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'التمثيل القضائي والترافع بالقضايا التجارية والعمالية',
                        'price' => 8000,
                        'sale_price' => null,
                        'badge' => 'تمثيل نخبوي',
                        'desc' => 'دراسة الدعوى وإعداد المذكرات الجوابية واللوائح الاعتراضية والترافع أمام المحاكم التجارية ولجان التحكيم.',
                        'image' => 'https://images.unsplash.com/photo-1479142506502-19b3a3b7ff33?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'beauty' => [
                'slug' => 'beauty-demo',
                'theme' => 'beauty',
                'name' => 'مركز لمسة حرير للتجميل والعناية والسبا',
                'tagline' => 'تجربة استرخاء راقية وعناية متكاملة بجمالك وأناقتك',
                'badge' => 'خبيرات تجميل معتمدات بأحدث التقنيات',
                'desc' => 'نوفر لكِ أجواء هادئة وفاخرة للاسترخاء مع أحدث برامج العناية بالشعر والبشرة وجلسات السبا والمكياج المتخصص.',
                'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80',
                'color' => '#be185d',
                'phone' => '+966557788990',
                'address' => 'جدة - حي الروضة - شارع الكيال',
                'hours' => 'يومياً: 1:00 م - 10:00 م (الجمعة من 2:00 م)',
                'products' => [
                    [
                        'name' => 'باقة العروس الملكية الشاملة للتجهيز والعناية',
                        'price' => 1800,
                        'sale_price' => 1499,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'تشمل تنظيف بشرة هيدرافيشل، معالجة شعر، حمام ملكي معطّر، مكياج وتسريحة ليلة العمر.',
                        'image' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'جلسة تنظيف بشرة هيدرافيشل عميق مع ماسك الذهب',
                        'price' => 450,
                        'sale_price' => 350,
                        'badge' => 'نضارة فورية',
                        'desc' => 'إزالة الرؤوس السوداء وترطيب عميق بمصل حمض الهيالورونيك والكولاجين لشد وتفتيح البشرة.',
                        'image' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'جلسة معالجة وترميم الشعر بالبروتين والكولاجين الطبيعي',
                        'price' => 600,
                        'sale_price' => 450,
                        'badge' => 'علاج فوري',
                        'desc' => 'خالي تماماً من الفورمالين يعيد للشعر التالف لمعانه ونعومته الحريرية مع تدليك علاجي لفروة الرأس.',
                        'image' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'medical' => [
                'slug' => 'medical-demo',
                'legacy_slug' => 'dr-noura-dental',
                'theme' => 'medical',
                'name' => 'عيادات الدكتورة نورة لطب وتجميل الأسنان',
                'tagline' => 'ابتسامتك المشرقة تبدأ من هنا بأحدث تقنيات الليزر الرقمي',
                'badge' => 'أحدث عيادة أسنان رقمية معتمدة',
                'desc' => 'نوفر لك ولعائلتك تجربة علاج مريحة وخالية تماماً من الألم باستخدام أحدث الأجهزة الرقمية والتعقيم المتطور.',
                'image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1200&q=80',
                'color' => '#0f766e',
                'phone' => '+966551122334',
                'address' => 'جدة - شارع التحلية - مركز النخبة الطبي الدور الثاني',
                'hours' => 'السبت - الخميس: 1:00 م - 9:30 م',
                'products' => [
                    [
                        'name' => 'جلسة تبييض الأسنان بالليزر Zoom4 المتقدم',
                        'price' => 950,
                        'sale_price' => 650,
                        'badge' => 'عرض الموسم',
                        'desc' => 'ابتسامة أكثر بياضاً حتى 8 درجات في جلسة واحدة خلال 45 دقيقة بدون حساسية.',
                        'image' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'تنظيف الجير وإزالة التصبغات السطحية مع الفلورايد',
                        'price' => 250,
                        'sale_price' => 180,
                        'badge' => 'رعاية وقائية',
                        'desc' => 'تنظيف بالموجات فوق الصوتية وتلميع طبي لكافة الأسنان لحماية اللثة ورائحة نفس منعشة.',
                        'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'زراعة الأسنان الفورية بالغرسات السويسرية Straumann',
                        'price' => 3200,
                        'sale_price' => 2490,
                        'badge' => 'ضمان مدى الحياة',
                        'desc' => 'غرسة تيتانيوم أصلية مع التاج التجميلي بتقنية ثلاثية الأبعاد دون جراحة تقليدية.',
                        'image' => 'https://images.unsplash.com/photo-1629909615184-74f495363b67?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'fitness' => [
                'slug' => 'fitness-demo',
                'theme' => 'fitness',
                'name' => 'نادي أبطال اللياقة وبناء الأجسام (FitPro)',
                'tagline' => 'بيئة تدريبية حماسية مع نخبة المدربين وأحدث الأجهزة العالمية',
                'badge' => 'صالة رياضية متكاملة ومسبح أولمبي',
                'desc' => 'انضم إلى مجتمع اللياقة الأقوى لتصل إلى هدفك البدني وصحتك المثالية بإشراف مدربين معتمدين دولياً.',
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80',
                'color' => '#e11d48',
                'phone' => '+966503344556',
                'address' => 'الرياض - حي الياسمين - طريق الثمامة',
                'hours' => 'يومياً على مدار الساعة (24/7)',
                'products' => [
                    [
                        'name' => 'اشتراك سنوي بلاتيني غير محدود مع مسبح وساونا',
                        'price' => 2400,
                        'sale_price' => 1899,
                        'badge' => 'الأفضل قيمة',
                        'desc' => 'دخول غير محدود للصالة والمسبح والجاكوزي مع 4 جلسات تدريب شخصي وجدول تغذية مجاني.',
                        'image' => 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'اشتراك 3 أشهر لياقة وتخسيس مع قياسات InBody',
                        'price' => 950,
                        'sale_price' => 750,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'يشمل دخول حصص اللياقة الجماعية الكارديو وبناء العضلات والساونا وجهاز التحليل الدوري.',
                        'image' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'باقة التدريب الشخصي الخاص PT (12 جلسة مكثفة)',
                        'price' => 800,
                        'sale_price' => 600,
                        'badge' => 'نتائج مضمونة',
                        'desc' => 'مدرب خاص يتابع أداءك بدقة خطوة بخطوة مع تصميم نظام غذائي وتدريبي مخصص لجسمك.',
                        'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'corporate' => [
                'slug' => 'corporate-demo',
                'legacy_slug' => 'al-rowad-consult',
                'theme' => 'corporate',
                'name' => 'شركة الرواد للاستشارات الهندسية والمقاولات',
                'tagline' => 'نبني المستقبل بأعلى معايير الجودة والابتكار الهندسي',
                'badge' => 'خبرة تمتد لأكثر من 15 عاماً',
                'desc' => 'نقدم حلولاً هندسية ومعمارية متكاملة للمشاريع السكنية والتجارية، من الفكرة والتصميم وحتى الإشراف والتنفيذ.',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'color' => '#1d4ed8',
                'phone' => '+966501234567',
                'address' => 'الرياض - طريق الملك فهد - برج المروج الدور 14',
                'hours' => 'الأحد - الخميس: 9:00 ص - 6:00 م',
                'products' => [
                    [
                        'name' => 'باقة التصميم المعماري والديكور الداخلي VIP',
                        'price' => 4500,
                        'sale_price' => 3800,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'مخططات تنفيذية ثلاثية الأبعاد 3D مع جداول المواد والمواصفات الكاملة لتشطيب فلتك.',
                        'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'الإشراف الهندسي المعتمد على أعمال العظم والتشطيب',
                        'price' => 7500,
                        'sale_price' => null,
                        'badge' => 'خدمة مميزة',
                        'desc' => 'زيارات دورية استشارية مع إصدار تقارير هندسية معتمدة لكل مرحلة صب وخرسانة.',
                        'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'إصدار رخص البناء والشهادات البلدية الفورية عبر بلدي',
                        'price' => 2200,
                        'sale_price' => 1850,
                        'badge' => 'إنجاز سريع',
                        'desc' => 'إنهاء كافة المعاملات والموافقات الرسمية عبر منصة بلدي بدقة وسرعة قياسية.',
                        'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'tech' => [
                'slug' => 'tech-demo',
                'theme' => 'tech',
                'name' => 'منصة سحاب للأنظمة السحابية والبرمجيات SaaS',
                'tagline' => 'برمجيات سحابية ذكية تدير عملياتك وتضاعف نمو أعمالك',
                'badge' => 'منصة آمنة وسريعة معتمدة سحابياً',
                'desc' => 'منظومة سحابية متكاملة لإدارة المبيعات، الفواتير، ونقاط البيع، مع ربط تقني API فوري وتحديثات دورية مجانية.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80',
                'color' => '#0e7490',
                'phone' => '+966508899001',
                'address' => 'الرياض - وادي التقنية - مجمع الابتكار الرقمي',
                'hours' => 'الأحد - الخميس: 9:00 ص - 6:00 م',
                'products' => [
                    [
                        'name' => 'اشتراك نظام نقاط البيع والفواتير السحابي Pro (شهري)',
                        'price' => 299,
                        'sale_price' => 199,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'يدعم الربط مع هيئة الزكاة والضريبة والمنافذ الإلكترونية وطابعات الإيصالات.',
                        'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'ترخيص نظام إدارة المخزون والمشتريات وتعدد الفروع',
                        'price' => 1800,
                        'sale_price' => 1499,
                        'badge' => 'للشركات والمطاعم',
                        'desc' => 'تتبع المخزون لحظياً، تحويلات الفروع، وتقارير أرباح وخسائر متقدمة بدقة متناهية.',
                        'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'باقة الربط البرمجي الكامل API والتكامل السحابي المخصص',
                        'price' => 3500,
                        'sale_price' => 2800,
                        'badge' => 'للمطورين والشركات',
                        'desc' => 'واجهات برمجية RESTful API موثقة بالكامل لربط متجرك مع منصات الشحن والدفع العالمية.',
                        'image' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'portfolio' => [
                'slug' => 'portfolio-demo',
                'theme' => 'portfolio',
                'name' => 'استوديو عدسة المحترف للتصوير والإنتاج البصري',
                'tagline' => 'نوثق لحظاتكم المميزة وننتج محتوى بصري احترافي يأسر الأنظار',
                'badge' => 'مصورون ومخرجون محترفون ومعدات سينمائية',
                'desc' => 'نقدم خدمات التصوير الفوتوغرافي والفيديو السينمائي للأعراس، المنتجات، المؤتمرات، وجلسات البورتريه بأعلى معايير الدقة.',
                'image' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=1200&q=80',
                'color' => '#b45309',
                'phone' => '+966556677889',
                'address' => 'الرياض - حي حطين - بوليفارد الرياض',
                'hours' => 'يومياً بالحجز المسبق: 10:00 ص - 10:00 م',
                'products' => [
                    [
                        'name' => 'باقة تغطية وتصوير الأعراس والمناسبات السينمائية VIP',
                        'price' => 4500,
                        'sale_price' => 3500,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'مصورتان + مصور فيديو، ألبوم إيطالي فاخر 30 صفحة، تصوير درون جوي، وفيديو ترويجي قصير.',
                        'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'جلسة تصوير منتجات وإعلانات تجارية للمتاجر الإلكترونية',
                        'price' => 1500,
                        'sale_price' => 1200,
                        'badge' => 'لأصحاب المتاجر',
                        'desc' => 'تصوير 25 منتج بخلفية بيضاء وبصرية مع ريتاتش احترافي كامل وتسليم عالي الدقة للنشر.',
                        'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'جلسة تصوير بورتريه شخصي احترافي في الاستوديو',
                        'price' => 700,
                        'sale_price' => 550,
                        'badge' => 'للمحترفين ورجال الأعمال',
                        'desc' => 'صور شخصية احترافية لملف لينكد إن، الموقع الشخصي، والمؤتمرات مع تعديل إضاءة سينمائية.',
                        'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'services' => [
                'slug' => 'services-demo',
                'theme' => 'services',
                'name' => 'مؤسسة الفهد لخدمات الصيانة والتشغيل والحلول الفنية',
                'tagline' => 'حلول صيانة وتشغيل فورية ومضمونة للمنازل والمنشآت التجارية',
                'badge' => 'فنيون مؤهلون وضمان ذهبي على الأعمال',
                'desc' => 'نلبي كافة احتياجات الصيانة المنزلية والتشغيل التجاري من أعمال التكييف، الكهرباء، السباكة، وكشف التسربات بسرعة واحترافية.',
                'image' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80',
                'color' => '#d97706',
                'phone' => '+966541122339',
                'address' => 'الرياض - الدائري الشرقي مخرج 15',
                'hours' => 'خدمة طوارئ وصيانة على مدار الساعة (24/7)',
                'products' => [
                    [
                        'name' => 'صيانة وتنظيف وغسيل مكيفات سبليت ومركزي مع الفحص',
                        'price' => 150,
                        'sale_price' => 120,
                        'badge' => 'عرض الصيف',
                        'desc' => 'غسيل بمضخة ضغط عالي، تنظيف الفلاتر والمبخر، قياس ضغط الفريون، وضمان عدم تسريب المياه.',
                        'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'كشف تسربات المياه بأحدث أجهزة الموجات الصوتية دون تكسير',
                        'price' => 350,
                        'sale_price' => 250,
                        'badge' => 'تقرير معتمد للمياه',
                        'desc' => 'فحص إلكتروني دقيق لشبكات المياه الداخلية والخزانات مع تقرير فني معتمد لحل ارتفاع الفواتير.',
                        'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'باقة الصيانة الشاملة الوقائية السنوية للفلل والمنازل',
                        'price' => 1600,
                        'sale_price' => 1200,
                        'badge' => 'راحة بال تامة',
                        'desc' => 'زيارات دورية ربع سنوية لفحص وصيانة الكهرباء، السباكة، التكييف، ومضخات المياه طوال العام.',
                        'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=800&q=80',
                    ],
                ]
            ],

            'baantepa' => [
                'slug' => 'baantepa-demo',
                'theme' => 'baantepa',
                'business_type' => 'restaurant',
                'name' => 'مطعم بان تيبا',
                'tagline' => 'طعام شهي. لحظات لا تُنسى.',
                'badge' => 'من المزرعة إلى المائدة',
                'desc' => 'اكتشف النكهات الجريئة والمكونات الطازجة وتجارب الطعام الاستثنائية في أجواء دافئة ومفعمة بالحياة.',
                'image' => null,
                'color' => '#D63C16',
                'phone' => '+66 2 123 4567',
                'address' => '561 طريق رامخامهينج، هوا ماك، بانج كابي، بانكوك 10240',
                'hours' => 'الأربعاء – الأحد: 5:00 مساءً – 11:00 مساءً',
                'products' => [
                    [
                        'name' => 'كاري السلطعون المقرمش',
                        'category' => 'الأطباق الرئيسية',
                        'price' => 24,
                        'sale_price' => null,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'سلطعون أزرق مطهو في صلصة الكاري الأصفر بالكركم العطري وأوراق التنبول.',
                        'image' => 'images/themes/baantepa/dish-crab-curry.png',
                    ],
                    [
                        'name' => 'ساتاي الواغيو المشوي',
                        'category' => 'المشويات',
                        'price' => 28,
                        'sale_price' => null,
                        'badge' => 'اختيار الشيف',
                        'desc' => 'أسياخ لحم الواغيو المشوية على اللهب مع صلصة الفول السوداني المحمص والخيار المخلل.',
                        'image' => 'images/themes/baantepa/dish-wagyu-satay.png',
                    ],
                    [
                        'name' => 'سلطة الروبيان والبوملي',
                        'category' => 'السلطات',
                        'price' => 20,
                        'sale_price' => null,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'قطع البوملي الحلوة مع الروبيان النهري المشوي وجوز الهند المحمص وتتبيلة الليمون والفلفل.',
                        'image' => 'images/themes/baantepa/dish-shrimp-pomelo.png',
                    ],
                    [
                        'name' => 'تارت المانجو الذهبي',
                        'category' => 'الحلويات',
                        'price' => 20,
                        'sale_price' => null,
                        'badge' => 'شائع',
                        'desc' => 'مانجو نام دوك ماي الحلوة فوق أرز جوز الهند الدافئ مع حبوب المونج المقرمشة.',
                        'image' => 'images/themes/baantepa/dish-mango-tart.png',
                    ],
                ],
            ],

            'dental' => [
                'slug' => 'dental-demo',
                'theme' => 'dental',
                'business_type' => 'medical',
                'name' => 'SMILES',
                'tagline' => 'ابتسامتك تبدأ من عناية تستحقها',
                'badge' => 'عناية شاملة بالأسنان',
                'desc' => 'في SMILES، نقدم لك رعاية متكاملة لأسنانك تجمع بين الخبرة الطبية والتقنيات الحديثة، لنمنحك تجربة مريحة وابتسامة صحية تثق بها.',
                'image' => null,
                'color' => '#1565F5',
                'phone' => '(555) 123-4567',
                'address' => 'حي العليا، طريق الملك فهد، الرياض',
                'hours' => 'من الاثنين إلى الجمعة: 8:00 ص – 6:00 م',
                'products' => [],
            ],

            'qafila' => [
                'slug' => 'qafila-demo',
                'theme' => 'qafila',
                'business_type' => 'services',
                'name' => 'قافلة',
                'tagline' => 'شحنتك ماشية، وعينك عليها',
                'badge' => 'شحن ولوجستيات 3D',
                'desc' => 'نقل وتخزين وتوصيل بين مدن المملكة، بسعر تعرفه قبل ما تطلب.',
                'image' => null,
                'color' => '#6B34FF',
                'phone' => '0550123456',
                'address' => 'الرياض — حي السلي اللوجستي',
                'hours' => 'السبت – الخميس: 8:00 ص – 8:00 م',
                'products' => [],
            ],

            'ayar' => [
                'slug' => 'ayar-demo',
                'theme' => 'ayar',
                'business_type' => 'services',
                'name' => 'عيار',
                'tagline' => 'عدّاد سيارتك يقول لك وش تحتاج',
                'badge' => 'صيانة سيارات متكاملة',
                'desc' => 'اكتب قراءة العداد، ونطلع لك الصيانة المستحقة. بعدها احجز أقرب فرع في الوقت اللي يناسبك.',
                'image' => null,
                'color' => '#0B3B3C',
                'phone' => '0550789123',
                'address' => 'طريق الملك فهد، الرياض',
                'hours' => 'يومياً: 8:00 ص – 11:00 م',
                'products' => [],
            ],

            'ters' => [
                'slug' => 'ters-demo',
                'theme' => 'ters',
                'business_type' => 'retail',
                'name' => 'تِرس',
                'tagline' => 'فكّ السيارة، واختر قطعتك',
                'badge' => 'قطع غيار أصلية',
                'desc' => 'مرّر لتحت وشوف طقم العجلة قطعة قطعة، بالاسم والسعر.',
                'image' => null,
                'color' => '#E1101F',
                'phone' => '0550998877',
                'address' => 'الصناعية القديمة، الرياض',
                'hours' => 'يومياً: 8:00 ص – 10:00 م',
                'products' => [],
            ],

            'madar' => [
                'slug' => 'madar-demo',
                'theme' => 'madar',
                'business_type' => 'services',
                'name' => 'مدار',
                'tagline' => 'بيتك مرتاح.',
                'badge' => 'صيانة وتنظيف منزلي',
                'desc' => 'احجز فني موثوق في دقيقة، بسعر واضح قبل ما يوصلك.',
                'image' => null,
                'color' => '#0F7A54',
                'phone' => '9200 00000',
                'address' => 'حي الورود، الرياض',
                'hours' => 'السبت إلى الخميس',
                'products' => [],
            ],

            'basma' => [
                'slug' => 'basma-demo',
                'theme' => 'basma',
                'business_type' => 'medical',
                'name' => 'بسمة',
                'tagline' => 'ابتسامتك تبدأ من خطة واضحة',
                'badge' => 'عناية متخصصة بالأسنان',
                'desc' => 'كشف وتصوير رقمي، ثم خطة علاج مكتوبة بمراحلها وتكلفتها قبل ما نبدأ.',
                'image' => null,
                'color' => '#04291F',
                'phone' => '0110000000',
                'address' => 'طريق الملك عبدالله، الرياض',
                'hours' => 'السبت إلى الخميس، 10 ص – 10 م',
                'products' => [],
            ],

            'sajed' => [
                'slug' => 'sajed-demo',
                'theme' => 'sajed',
                'business_type' => 'corporate',
                'name' => 'مجموعة ساجد للأعمال والحلول المتكاملة',
                'tagline' => 'حضور رقمي رفيع يجمع بين الثقة والإتقان',
                'badge' => 'ثيم ساجد الاحترافي',
                'desc' => 'نقدم منظومة خدمات واستشارات متكاملة للشركات والأفراد بأعلى معايير الجودة والالتزام وبواجهة تواصل فورية.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
                'color' => '#0f5c4d',
                'phone' => '+966501122334',
                'address' => 'الرياض - حي العليا - برج الأعمال التنفيذي',
                'hours' => 'الأحد - الخميس: 9:00 ص - 6:00 م',
                'social_links' => [
                    'instagram' => 'https://instagram.com/sajeddemo',
                    'twitter' => 'https://x.com/sajeddemo',
                    'linkedin' => 'https://linkedin.com/company/sajeddemo',
                ],
                'products' => [
                    [
                        'name' => 'الباقة التنفيذية الشاملة لتطوير الأعمال',
                        'category' => 'حلول الشركات',
                        'price' => 3500,
                        'sale_price' => 2900,
                        'badge' => 'الأكثر طلباً',
                        'desc' => 'دراسة جدوى، هيكلة تشغيلية، وخطة توسع متكاملة مع متابعة شهرية.',
                        'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
                    ],
                    [
                        'name' => 'باقة الاستشارات الإدارية والتحول الرقمي',
                        'category' => 'استشارات',
                        'price' => 1800,
                        'sale_price' => null,
                        'badge' => 'استشارة متخصصة',
                        'desc' => 'تحليل سير العمل وأتمتة العمليات مع تقارير أداء دقيقة.',
                        'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=80',
                    ],
                ],
            ],
        ];

        // Seed all demo sites and their legacy aliases
        foreach ($demoDefinitions as $key => $data) {
            $site = Site::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $tenantUser->id,
                    'subdomain' => $data['slug'],
                    'custom_domain' => null,
                    'plan' => 'lifetime',
                    'business_type' => $data['business_type'] ?? $key,
                    'theme' => $data['theme'],
                    'business_name' => $data['name'],
                    'tagline' => $data['tagline'],
                    'hero_badge' => $data['badge'],
                    'hero_description' => $data['desc'],
                    'hero_image' => $data['image'],
                    'cta_text' => 'اطلب الآن عبر واتساب',
                    'cta_url' => '#products',
                    'about_title' => 'نبذة عن ' . $data['name'],
                    'about_text' => $data['desc'],
                    'primary_color' => $data['color'],
                    'secondary_color' => '#0b1117',
                    'font_family' => 'Cairo',
                    'phone' => $data['phone'],
                    'whatsapp' => $data['phone'],
                    'email' => 'info@' . $data['slug'] . '.com',
                    'address' => $data['address'],
                    'working_hours' => $data['hours'],
                    'social_links' => $data['social_links'] ?? null,
                    'is_published' => true,
                    'subscription_status' => 'active',
                ]
            );

            // Also seed or sync legacy slug if present
            if (!empty($data['legacy_slug'])) {
                $legacySite = Site::updateOrCreate(
                    ['slug' => $data['legacy_slug']],
                    [
                        'user_id' => $tenantUser->id,
                        'subdomain' => $data['legacy_slug'],
                        'custom_domain' => null,
                        'plan' => 'lifetime',
                        'business_type' => $key,
                        'theme' => $data['theme'],
                        'business_name' => $data['name'],
                        'tagline' => $data['tagline'],
                        'hero_badge' => $data['badge'],
                        'hero_description' => $data['desc'],
                        'hero_image' => $data['image'],
                        'cta_text' => 'اطلب الآن عبر واتساب',
                        'cta_url' => '#products',
                        'about_title' => 'نبذة عن ' . $data['name'],
                        'about_text' => $data['desc'],
                        'primary_color' => $data['color'],
                        'secondary_color' => '#0f172a',
                        'font_family' => 'Cairo',
                        'phone' => $data['phone'],
                        'whatsapp' => $data['phone'],
                        'email' => 'info@' . $data['legacy_slug'] . '.com',
                        'address' => $data['address'],
                        'working_hours' => $data['hours'],
                        'is_published' => true,
                        'subscription_status' => 'active',
                    ]
                );
            }

            // Seed Products for the site
            if (!empty($data['products'])) {
                foreach ($data['products'] as $pIdx => $prod) {
                    Product::updateOrCreate(
                        ['site_id' => $site->id, 'name' => $prod['name']],
                        [
                            'category' => $prod['category'] ?? 'الرئيسية',
                            'price' => $prod['price'],
                            'sale_price' => $prod['sale_price'],
                            'badge' => $prod['badge'],
                            'description' => $prod['desc'],
                            'image' => $prod['image'],
                            'is_available' => true,
                            'sort_order' => $pIdx + 1,
                        ]
                    );

                    if (!empty($data['legacy_slug']) && isset($legacySite)) {
                        Product::updateOrCreate(
                            ['site_id' => $legacySite->id, 'name' => $prod['name']],
                            [
                                'category' => $prod['category'] ?? 'الرئيسية',
                                'price' => $prod['price'],
                                'sale_price' => $prod['sale_price'],
                                'badge' => $prod['badge'],
                                'description' => $prod['desc'],
                                'image' => $prod['image'],
                                'is_available' => true,
                                'sort_order' => $pIdx + 1,
                            ]
                        );
                    }
                }
            }
        }
    }
}
