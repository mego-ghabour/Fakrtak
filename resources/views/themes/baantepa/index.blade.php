@extends('themes.layout')

@php
    $btImg = static fn (string $file): string => asset('images/themes/baantepa/' . $file);

    $heroImage = $site->hero_image ? $site->hero_image_url : $btImg('hero.png');
    $heroSlides = [
        [
            'img' => $heroImage,
            'alt' => $site->business_name . ' — صالة الطعام',
        ],
        [
            'img' => $btImg('gallery-2-dining.png'),
            'alt' => 'صالة الطعام المشرقة',
        ],
        [
            'img' => $btImg('gallery-1-chef.png'),
            'alt' => 'تحضير الأطباق في المطبخ المفتوح',
        ],
        [
            'img' => $btImg('special-offer.png'),
            'alt' => 'تشكيلة أطباق الشيف المميزة',
        ],
    ];

    $aboutImage = $site->about_image
        ? $site->resolveImageUrl($site->about_image)
        : $btImg('about-chef.png');

    $restCommerce = $site->effective_commerce;
    $restCurrency = $restCommerce['currency'] ?? 'ر.س';

    // Best Sellers: prefer merchant's real available products; fallback to the 4 Figma signature dishes
    $hasRealProducts = $site->availableProducts->count() > 0;
    $signatureDishes = [
        [
            'id' => 9001,
            'name' => 'كاري السلطعون المقرمش',
            'name_en' => 'Crispy Crab Curry',
            'price' => 24,
            'sale_price' => null,
            'badge' => 'الأكثر طلباً',
            'badge_tone' => 'rose',
            'rating' => '4.9',
            'reviews' => '128',
            'description' => 'سلطعون أزرق مطهو في صلصة الكاري الأصفر بالكركم العطري وأوراق التنبول.',
            'image' => $btImg('dish-crab-curry.png'),
            'category' => 'الأطباق الرئيسية',
        ],
        [
            'id' => 9002,
            'name' => 'ساتاي الواغيو المشوي',
            'name_en' => 'Grilled Wagyu Satay',
            'price' => 28,
            'sale_price' => null,
            'badge' => 'اختيار الشيف',
            'badge_tone' => 'gold',
            'rating' => '4.9',
            'reviews' => '128',
            'description' => 'أسياخ لحم الواغيو المشوية على اللهب مع صلصة الفول السوداني المحمص والخيار المخلل.',
            'image' => $btImg('dish-wagyu-satay.png'),
            'category' => 'المشويات',
        ],
        [
            'id' => 9003,
            'name' => 'سلطة الروبيان والبوملي',
            'name_en' => 'Shrimp & Pomelo Salad',
            'price' => 20,
            'sale_price' => null,
            'badge' => 'الأكثر طلباً',
            'badge_tone' => 'rose',
            'rating' => '4.9',
            'reviews' => '128',
            'description' => 'قطع البوملي الحلوة مع الروبيان النهري المشوي وجوز الهند المحمص وتتبيلة الليمون والفلفل.',
            'image' => $btImg('dish-shrimp-pomelo.png'),
            'category' => 'السلطات',
        ],
        [
            'id' => 9004,
            'name' => 'تارت المانجو الذهبي',
            'name_en' => 'Golden Mango Tart',
            'price' => 20,
            'sale_price' => null,
            'badge' => 'شائع',
            'badge_tone' => 'gold',
            'rating' => '4.9',
            'reviews' => '128',
            'description' => 'مانجو نام دوك ماي الحلوة فوق أرز جوز الهند الدافئ مع حبوب المونج المقرمشة.',
            'image' => $btImg('dish-mango-tart.png'),
            'category' => 'الحلويات',
        ],
    ];

    // Gallery: prefer merchant gallery if >= 5 items, otherwise use the 5 clean Figma gallery photos
    $merchantGallery = $site->gallery_items ?? [];
    $defaultGallery = [
        ['url' => $btImg('gallery-2-dining.png'), 'caption' => 'صالة الطعام الرئيسية المشرقة'],
        ['url' => $btImg('gallery-1-chef.png'), 'caption' => 'تجهيز الأطباق الطازجة في المطبخ المفتوح'],
        ['url' => $btImg('gallery-5-herbs.png'), 'caption' => 'الأعشاب العضوية والمكونات الموسمية'],
        ['url' => $btImg('gallery-4-friends.png'), 'caption' => 'أجواء دافئة ولحظات لا تُنسى مع الأصدقاء'],
        ['url' => $btImg('gallery-3-curry.png'), 'caption' => 'نكهات الكاري الأصيلة وأرز الياسمين'],
    ];
    $galleryPhotos = count($merchantGallery) >= 5 ? array_slice($merchantGallery, 0, 5) : $defaultGallery;

    // Testimonials: prefer merchant testimonials, fallback to Figma 3 testimonials
    $defaultTestimonials = [
        [
            'name' => 'سارة العلي',
            'role' => 'عاشقة للطعام',
            'rating' => 5,
            'quote' => 'كاري السلطعون المقرمش لا يُنسى. كل لقمة مليئة بالأعشاب الطازجة والدفء، والخدمة جعلت ليلة احتفالنا مميزة حقاً.',
            'avatar' => $btImg('avatar-sara.png'),
        ],
        [
            'name' => 'طارق المنصور',
            'role' => 'عميل دائم',
            'rating' => 5,
            'quote' => 'طلبت باقة نهاية الأسبوع للتوصيل — وصلت ساخنة جداً ومغلفة بأناقة. بكل سهولة هي النكهات الأجرأ والأكثر أصالة في المدينة.',
            'avatar' => $btImg('avatar-tariq.png'),
        ],
        [
            'name' => 'لينا الراشد',
            'role' => 'مدونة طعام',
            'rating' => 5,
            'quote' => 'من أجواء الحديقة المشرقة إلى تارت المانجو الذهبي، بان تيبا يتقن كل تفصيل. وجهتي المفضلة لعطلة نهاية الأسبوع.',
            'avatar' => $btImg('avatar-lina.png'),
        ],
    ];
    $testimonialsList = !empty($site->testimonials) ? $site->testimonials : $defaultTestimonials;

    $btCfg = is_array($site->custom_fields['baantepa'] ?? null) ? $site->custom_fields['baantepa'] : [];

    $defaultFloorTables = [
        ['num' => '01', 'label' => 'طاولة 01', 'zone' => 'مقعد النافذة', 'seats' => '2 – 4 ضيوف', 'desc' => 'إطلالة مباشرة على الواجهة الزجاجية وإضاءة مسائية دافئة مثالية للعشاء الهادئ.', 'pin_x' => '19.95%', 'pin_y' => '61.5%', 'pov_left' => '4.77%', 'pov_top' => '49.03%', 'pov_img' => $btImg('pov-table-01.png'), 'badge_pos' => 'top'],
        ['num' => '02', 'label' => 'طاولة 02', 'zone' => 'صالة الطعام الرئيسية', 'seats' => '4 ضيوف', 'desc' => 'في قلب الصالة تحت الأقواس المعمارية مع أجواء حيوية وقرب من الخدمة السريعة.', 'pin_x' => '42.07%', 'pin_y' => '61.5%', 'pov_left' => '26.89%', 'pov_top' => '49.03%', 'pov_img' => $btImg('pov-table-02.png'), 'badge_pos' => 'top'],
        ['num' => '03', 'label' => 'طاولة 03', 'zone' => 'طاولة الشيف', 'seats' => '4 ضيوف', 'desc' => 'مقاعد مخملية خضراء بإطلالة قريبة على البار والمطبخ المفتوح وأقواس الصالة.', 'pin_x' => '63.54%', 'pin_y' => '61.5%', 'pov_left' => '48.36%', 'pov_top' => '49.03%', 'pov_img' => $btImg('pov-table-03.png'), 'badge_pos' => 'top'],
        ['num' => '04', 'label' => 'طاولة 04', 'zone' => 'الركن الخاص', 'seats' => '4 – 6 ضيوف', 'desc' => 'زاوية هادئة بخصوصية أعلى بجانب الأريكة المنحنية والحديقة الداخلية المضاءة.', 'pin_x' => '58.0%', 'pin_y' => '34.5%', 'pov_left' => '62.02%', 'pov_top' => '4.62%', 'pov_img' => $btImg('pov-table-04.png'), 'badge_pos' => 'side'],
    ];
    $floorTables = $defaultFloorTables;
    if (!empty($btCfg['floor_tables']) && is_array($btCfg['floor_tables'])) {
        $floorTables = [];
        foreach ($btCfg['floor_tables'] as $i => $ft) {
            $fb = $defaultFloorTables[$i % count($defaultFloorTables)];
            $floorTables[] = [
                'num' => $ft['num'] ?: $fb['num'],
                'label' => $ft['label'] ?: $fb['label'],
                'zone' => $ft['zone'] ?: $fb['zone'],
                'seats' => $ft['seats'] ?: $fb['seats'],
                'desc' => $ft['desc'] ?: $fb['desc'],
                'pin_x' => $fb['pin_x'],
                'pin_y' => $fb['pin_y'],
                'pov_left' => $fb['pov_left'],
                'pov_top' => $fb['pov_top'],
                'pov_img' => !empty($ft['pov_img']) ? $site->resolveImageUrl((string) $ft['pov_img']) : $fb['pov_img'],
                'badge_pos' => $fb['badge_pos'],
            ];
        }
    }

    $defaultBlogArticles = [
        ['date' => '26 أبريل 2026', 'tag' => 'موسمي', 'tag_bg' => 'bg-[#F9E0E4] text-[#D9324D]', 'title' => 'حصاد الصيف: موسم المانجو الحلو', 'excerpt' => 'الاحتفاء بمانجو نام دوك ماي في ذروة موسمها عبر قائمة الحلويات الخاصة بنا.', 'image' => $btImg('blog-mango-season.png'), 'body' => 'مع بداية موسم الصيف تصل ثمار مانجو نام دوك ماي إلى ذروة حلاوتها وعصارتها الذهبية. في مطبخنا، نختار الحبات الناضجة يومياً لنقدمها فوق أرز جوز الهند الدافئ المطهو على البخار مع رشة من حبوب المونج المحمصة المقرمشة.'],
        ['date' => '04 مايو 2026', 'tag' => 'الحرفية', 'tag_bg' => 'bg-[#FDE9E1] text-[#D63C16]', 'title' => 'فن طحن معجون الكاري يدوياً', 'excerpt' => 'لماذا يحوّل طحن التوابل بالحجر كل صباح الرائحة والقوام إلى تجربة فريدة.', 'image' => $btImg('blog-curry-paste.png'), 'body' => 'على عكس الخلاطات السريعة التي تولد حرارة تفقد الأعشاب زيوتها العطرية، يحفظ الهاون الحجري التقليدي كامل الزيوت الطبيعية في عشبة الليمون والخولنجان والفلفل الأحمر.'],
        ['date' => '12 مايو 2026', 'tag' => 'الحديقة', 'tag_bg' => 'bg-[#FEF3C7] text-[#92400E]', 'title' => 'داخل حديقة مطبخنا الحضرية', 'excerpt' => 'كيف نزرع أكثر من 30 نوعاً من الأعشاب العطرية على بعد خطوات من صالة الطعام.', 'image' => $btImg('blog-herb-garden.png'), 'body' => 'تضم حديقتنا الخلفية أحواضاً عضوية مزروعة بالريحان التايلاندي وأوراق الكفير وعشبة الليمون والفلفل الحار، حيث يقطف طهاتنا احتياج كل وجبة قبل طهيها بدقائق.'],
    ];
    $blogArticles = $defaultBlogArticles;
    if (!empty($btCfg['articles']) && is_array($btCfg['articles'])) {
        $blogArticles = [];
        foreach ($btCfg['articles'] as $i => $ar) {
            $fb = $defaultBlogArticles[$i % count($defaultBlogArticles)];
            $blogArticles[] = [
                'date' => $ar['date'] ?: $fb['date'],
                'tag' => $ar['tag'] ?: $fb['tag'],
                'tag_bg' => $fb['tag_bg'],
                'title' => $ar['title'] ?? $fb['title'],
                'excerpt' => $ar['excerpt'] ?: $fb['excerpt'],
                'body' => $ar['body'] ?: $fb['body'],
                'image' => !empty($ar['image']) ? $site->resolveImageUrl((string) $ar['image']) : $fb['image'],
            ];
        }
    }

    $socialCatalog = [
        'instagram' => ['icon' => 'fa-brands fa-instagram', 'label' => 'إنستغرام'],
        'twitter' => ['icon' => 'fa-brands fa-x-twitter', 'label' => 'إكس'],
        'snapchat' => ['icon' => 'fa-brands fa-snapchat', 'label' => 'سناب شات'],
        'tiktok' => ['icon' => 'fa-brands fa-tiktok', 'label' => 'تيك توك'],
        'facebook' => ['icon' => 'fa-brands fa-facebook-f', 'label' => 'فيسبوك'],
        'youtube' => ['icon' => 'fa-brands fa-youtube', 'label' => 'يوتيوب'],
    ];
    $validSocials = [];
    if (is_array($site->social_links)) {
        foreach ($site->social_links as $net => $sUrl) {
            if (isset($socialCatalog[$net]) && filter_var($sUrl, FILTER_VALIDATE_URL)) {
                $validSocials[$net] = $sUrl;
            }
        }
    }

    $brandDisplay = $site->business_name ?: 'مطاعم';
    $reserveHref = '#reservation';
    $orderHref = $site->whatsapp ? $site->whatsapp_url : '#products';
@endphp

@section('styles')
<style>
    :root {
        --bt-bg: #FFF8F3;
        --bt-alt: #FBF2E8;
        --bt-ink: #29251F;
        --bt-muted: #5C4B40;
        --bt-terracotta: #D63C16;
        --bt-gold: #FDCF4D;
        --bt-rose: #D9324D;
        --bt-rose-soft: #F9E0E4;
        --gallery-bg: #FFF8F3;
        --gallery-card: #FFFFFF;
        --gallery-text: #29251F;
        --gallery-muted: #5C4B40;
        --gallery-border: #EAE0D5;
    }

    body {
        background-color: var(--bt-bg);
        color: var(--bt-ink);
        overflow-x: hidden;
    }

    /* Figma Button Smart Animate Hover (0.3s EASE_OUT) */
    .bt-btn {
        transition: background-color 300ms ease-out, color 300ms ease-out, border-color 300ms ease-out, transform 300ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 300ms ease-out;
    }
    .bt-btn-primary {
        background-color: #D63C16;
        color: #FFFFFF;
        border: 1.5px solid #D63C16;
    }
    .bt-btn-primary:hover {
        background-color: #FFFFFF;
        color: #D63C16;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -10px rgba(214, 60, 22, 0.45);
    }

    .bt-btn-gold {
        background-color: #FDCF4D;
        color: #29251F;
        border: 1.5px solid #FDCF4D;
    }
    .bt-btn-gold:hover {
        background-color: #FFFFFF;
        color: #29251F;
        border-color: #FDCF4D;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -10px rgba(253, 207, 77, 0.55);
    }

    .bt-btn-dark {
        background-color: #29251F;
        color: #FFFFFF;
        border: 1.5px solid #29251F;
    }
    .bt-btn-dark:hover {
        background-color: #FFFFFF;
        color: #29251F;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -10px rgba(41, 37, 31, 0.35);
    }

    .bt-btn-outline {
        background-color: transparent;
        color: #D63C16;
        border: 1.5px solid #D63C16;
    }
    .bt-btn-outline:hover {
        background-color: #D63C16;
        color: #FFFFFF;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -10px rgba(214, 60, 22, 0.35);
    }

    /* Header transition from transparent over hero to frosted dark espresso */
    .bt-header {
        transition: background-color 300ms ease-out, box-shadow 300ms ease-out, border-color 300ms ease-out, backdrop-filter 300ms ease-out;
    }
    .bt-header.is-scrolled {
        background-color: rgba(41, 37, 31, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 10px 30px -12px rgba(0, 0, 0, 0.35);
    }

    /* Services card Smart Animate (0.3s ease-out) */
    .bt-service-card {
        transition: transform 300ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 300ms ease-out;
    }
    .bt-service-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 44px -16px rgba(41, 37, 31, 0.25);
    }
    .bt-service-icon {
        transition: transform 300ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .bt-service-card:hover .bt-service-icon {
        transform: scale(1.1) rotate(-4deg);
    }

    /* Why Choose Us card Smart Animate (Table Reservations-1.png: 0.3s ease-out) */
    .bt-why-card {
        background-color: #FFFFFF;
        color: #D9324D;
        transition: background-color 300ms ease-out, color 300ms ease-out, transform 300ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 300ms ease-out;
    }
    .bt-why-icon-wrap {
        background-color: #F9E0E4;
        color: #D9324D;
        transition: background-color 300ms ease-out, color 300ms ease-out, transform 300ms ease-out;
    }
    .bt-why-card:hover,
    .bt-why-card.is-active {
        background-color: #D9324D;
        color: #FFFFFF;
        transform: translateY(-6px);
        box-shadow: 0 22px 42px -14px rgba(217, 50, 77, 0.45);
    }
    .bt-why-card:hover .bt-why-icon-wrap,
    .bt-why-card.is-active .bt-why-icon-wrap {
        background-color: rgba(255, 255, 255, 0.2);
        color: #FFFFFF;
        transform: scale(1.06);
    }

    /* Gallery hover zoom Smart Animate (Container.png: 0.3s EASE_OUT) */
    .bt-gallery-tile {
        transition: transform 300ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 300ms ease-out;
    }
    .bt-gallery-tile:hover {
        transform: translateY(-4px);
        box-shadow: 0 22px 44px -18px rgba(41, 37, 31, 0.32);
    }
    .bt-gallery-tile img {
        transition: transform 400ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .bt-gallery-tile:hover img {
        transform: scale(1.08);
    }

    /* Interactive Floor Plan & POV Smart Animate (Overview Mode Container.png: 0.3s ease-out) */
    .bt-floorplan-base {
        transition: filter 300ms ease-out, transform 300ms ease-out;
    }
    .bt-floorplan-stage[data-has-active="true"] .bt-floorplan-base {
        filter: blur(7px) brightness(0.88);
        transform: scale(1.02);
    }
    .bt-floorplan-pin {
        transition: opacity 250ms ease-out, transform 300ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .bt-floorplan-stage[data-has-active="true"] .bt-floorplan-pin:not(.is-active) {
        opacity: 0.35;
    }
    .bt-pov-lens {
        opacity: 0;
        transform: scale(0.86);
        pointer-events: none;
        transition: opacity 300ms ease-out, transform 300ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .bt-pov-lens.is-active {
        opacity: 1;
        transform: scale(1);
        pointer-events: auto;
    }

    /* Testimonials continuous marquee (Frame 5.png: 10s+ EASE_OUT seamless track) */
    @keyframes btTestimonialsMarquee {
        0% {
            transform: translate3d(0, 0, 0);
        }
        100% {
            transform: translate3d(-50%, 0, 0);
        }
    }
    .bt-marquee-track {
        display: flex;
        width: max-content;
        animation: btTestimonialsMarquee 26s linear infinite;
        will-change: transform;
    }
    .bt-marquee-wrap:hover .bt-marquee-track,
    .bt-marquee-wrap.is-paused .bt-marquee-track {
        animation-play-state: paused;
    }

    /* Hero subtle Ken Burns & entrance */
    @keyframes btHeroSlideReveal {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .bt-hero-enter {
        animation: btHeroSlideReveal 700ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .bt-hero-enter-delay-1 { animation-delay: 110ms; }
    .bt-hero-enter-delay-2 { animation-delay: 220ms; }

    /* Scroll reveal */
    .bt-reveal {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 550ms ease-out, transform 550ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .bt-reveal.is-revealed {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        .bt-marquee-track {
            animation: none !important;
        }
        .bt-reveal {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .bt-hero-enter {
            animation: none !important;
        }
        * {
            scroll-behavior: auto !important;
        }
    }
</style>
@endsection

@section('content')
<div id="top" class="min-h-screen flex flex-col bg-[#FFF8F3] text-[#29251F]">

    <!-- 01 — Header (TopNavBar) -->
    <header id="btMainHeader" class="bt-header sticky top-0 -mb-20 z-40 text-white">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 h-20 flex items-center justify-between gap-4">
            <!-- Brand (Right in RTL) -->
            <a href="#top" class="flex items-center gap-2.5 shrink-0 min-w-0">
                @if($site->logo)
                    <img src="{{ $site->logo_url }}" alt="{{ $brandDisplay }}" class="h-10 w-auto object-contain rounded-lg">
                @endif
                <span class="font-black text-xl sm:text-2xl tracking-tight text-white truncate max-w-[180px] sm:max-w-[260px]">{{ $brandDisplay }}</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-7 text-[15px] font-bold text-white/90" aria-label="التنقل الرئيسي">
                <a href="#top" class="hover:text-[#FDCF4D] transition-colors" data-bt-i18n="nav_home">الرئيسية</a>
                <a href="#services" class="hover:text-[#FDCF4D] transition-colors" data-bt-i18n="nav_services">خدماتنا</a>
                <a href="#products" class="hover:text-[#FDCF4D] transition-colors" data-bt-i18n="nav_menu">قائمة الطعام</a>
                <a href="#about" class="hover:text-[#FDCF4D] transition-colors" data-bt-i18n="nav_about">من نحن</a>
                <a href="#explore" class="hover:text-[#FDCF4D] transition-colors" data-bt-i18n="nav_explore">استكشف المطعم</a>
                <a href="#blog" class="hover:text-[#FDCF4D] transition-colors" data-bt-i18n="nav_blog">المدونة</a>
                <a href="#location" class="hover:text-[#FDCF4D] transition-colors" data-bt-i18n="nav_contact">تواصل معنا</a>
            </nav>

            <!-- Left Actions (EN|AR Toggle + Reserve Pill + Mobile Drawer Button) -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <button type="button"
                        onclick="toggleBtLang()"
                        id="btLangToggle"
                        aria-label="تبديل اللغة"
                        class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-black/30 hover:bg-black/45 border border-white/25 backdrop-blur-md text-xs font-bold transition">
                    <span id="btLangEn" class="text-white/75 transition-colors">EN</span>
                    <span class="text-white/35">|</span>
                    <span id="btLangAr" class="text-[#FDCF4D] transition-colors">عربي</span>
                </button>

                <a href="{{ $reserveHref }}"
                   class="bt-btn bt-btn-primary inline-flex items-center justify-center px-4 sm:px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold shadow-md whitespace-nowrap"
                   data-bt-i18n="nav_book">
                    احجز طاولتك
                </a>

                <button type="button"
                        onclick="toggleBtMobileMenu()"
                        id="btMobileMenuBtn"
                        aria-label="فتح القائمة"
                        aria-expanded="false"
                        class="lg:hidden w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 backdrop-blur-md flex items-center justify-center text-white transition">
                    <i class="fa-solid fa-bars text-sm" id="btMobileMenuIcon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Slide Drawer -->
        <div id="btMobileDrawer" class="hidden lg:hidden absolute top-20 inset-x-0 bg-[#29251F]/98 backdrop-blur-xl border-t border-white/10 px-5 py-5 space-y-4 shadow-2xl">
            <div class="grid grid-cols-2 gap-2.5 text-sm font-bold">
                <a href="#top" onclick="closeBtMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white transition">الرئيسية</a>
                <a href="#services" onclick="closeBtMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white transition">خدماتنا</a>
                <a href="#products" onclick="closeBtMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white transition">قائمة الطعام</a>
                <a href="#about" onclick="closeBtMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white transition">من نحن</a>
                <a href="#explore" onclick="closeBtMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white transition">استكشف المطعم</a>
                <a href="#blog" onclick="closeBtMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white transition">المدونة</a>
                <a href="#location" onclick="closeBtMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-white transition">موقعنا</a>
                <a href="#reservation" onclick="closeBtMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-[#D63C16]/25 text-[#FDCF4D] transition">حجز طاولة</a>
            </div>
            <div class="flex items-center gap-2.5 pt-2 border-t border-white/10">
                <button type="button" onclick="toggleBtLang(); closeBtMobileMenu();" class="px-4 py-2.5 rounded-full border border-white/20 text-xs font-bold text-white">
                    EN | عربي
                </button>
                @if($site->whatsapp)
                    <a href="{{ $site->whatsapp_url }}" target="_blank" class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 rounded-full bg-emerald-700 text-white text-xs font-bold">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>اطلب عبر واتساب</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- 02 — Hero Section -->
    <section id="hero" class="relative min-h-[82vh] sm:min-h-[88vh] lg:min-h-[92vh] flex items-end overflow-hidden bg-[#1D1712] text-white pt-24 pb-12 sm:pb-16 lg:pb-20">
        <!-- Crossfading Hero Slides -->
        <div class="absolute inset-0 z-0">
            @foreach($heroSlides as $sIdx => $slide)
                <img src="{{ $slide['img'] }}"
                     alt="{{ $slide['alt'] }}"
                     data-hero-slide="{{ $sIdx }}"
                     class="bt-hero-slide absolute inset-0 w-full h-full object-cover transition-all duration-1000 ease-out {{ $sIdx === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-105' }}">
            @endforeach
            <!-- Warm atmospheric gradient overlay matching Figma -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#1A130E]/92 via-[#1A130E]/50 to-[#1A130E]/45"></div>
            <div class="absolute inset-0 bg-gradient-to-l from-[#1A130E]/75 via-transparent to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-[1380px] w-full mx-auto px-4 sm:px-6 lg:px-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-10">
                <!-- Right Copy Block (RTL) -->
                <div class="max-w-2xl text-right space-y-5 sm:space-y-6">
                    @if($site->hero_badge)
                        <span class="bt-hero-enter inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FDCF4D]/20 border border-[#FDCF4D]/45 text-[#FDCF4D] text-xs sm:text-sm font-bold backdrop-blur-xs">
                            <i class="fa-solid fa-sparkles text-[11px]"></i>
                            <span>{{ $site->hero_badge }}</span>
                        </span>
                    @endif

                    <h1 class="bt-hero-enter text-4xl sm:text-6xl lg:text-[72px] font-black text-white leading-[1.16] tracking-tight">
                        {{ $site->tagline ?: 'طعام شهي. لحظات لا تُنسى.' }}
                    </h1>

                    <p class="bt-hero-enter bt-hero-enter-delay-1 text-base sm:text-xl text-white/90 leading-relaxed max-w-xl">
                        {{ $site->hero_description ?: 'اكتشف النكهات الجريئة والمكونات الطازجة وتجارب الطعام الاستثنائية في أجواء دافئة ومفعمة بالحياة.' }}
                    </p>

                    <div class="bt-hero-enter bt-hero-enter-delay-2 flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="#products"
                           class="bt-btn bt-btn-primary px-7 sm:px-9 py-3.5 sm:py-4 rounded-full font-bold text-sm sm:text-base shadow-lg"
                           data-bt-i18n="hero_explore">
                            استكشف القائمة
                        </a>
                        <a href="{{ $orderHref }}"
                           @if($site->whatsapp) target="_blank" rel="noopener noreferrer" @endif
                           class="bt-btn bt-btn-gold px-7 sm:px-9 py-3.5 sm:py-4 rounded-full font-bold text-sm sm:text-base shadow-lg"
                           data-bt-i18n="hero_order">
                            اطلب الآن
                        </a>
                    </div>
                </div>

                <!-- Left Slide Dots (مؤشرات شرائح العرض) -->
                <div class="flex items-center gap-2.5 self-start lg:self-end pt-2" dir="ltr" aria-label="شرائح العرض">
                    @foreach($heroSlides as $dIdx => $slide)
                        <button type="button"
                                onclick="setHeroSlide({{ $dIdx }})"
                                data-hero-dot="{{ $dIdx }}"
                                aria-label="الشريحة {{ $dIdx + 1 }}"
                                class="h-2.5 rounded-full transition-all duration-300 cursor-pointer {{ $dIdx === 0 ? 'w-11 bg-[#FDCF4D]' : 'w-3 bg-white/45 hover:bg-white/75' }}"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Section Loop + Custom Sections Compatibility -->
    @if($site->isSectionVisible('services', true))
    @php
        $btSrvTitles = is_array($btCfg['services'] ?? null) ? $btCfg['services'] : [];
        $btSrvCard = static fn (int $i, string $defT, string $defD): array => [
            'title' => trim((string) ($btSrvTitles[$i]['title'] ?? '')) ?: $defT,
            'desc' => trim((string) ($btSrvTitles[$i]['desc'] ?? '')) ?: $defD,
        ];
        $btS0 = $btSrvCard(0, 'تناول الطعام في المطعم', 'استمتع بصالتنا المشرقة والنابضة بالحياة مع ضيافة دافئة وأطباق تُقدم طازجة من المطبخ.');
        $btS1 = $btSrvCard(1, 'التوصيل للمنزل', 'أطباق ساخنة وطازجة ومغلفة بعناية تصلك مباشرة من مطبخنا إلى باب منزلك.');
        $btS2 = $btSrvCard(2, 'الاستلام من الفرع', 'اطلب مسبقاً واستلم وجباتك المفضلة خلال دقائق دون أي انتظار.');
        $btS3 = $btSrvCard(3, 'حجز الطاولات', 'احجز طاولتك بسهولة للأمسيات الخاصة، العشاء العائلي، والاحتفالات المميزة.');
    @endphp
    <!-- Section 03 — Services -->
    <section id="services" class="py-16 sm:py-20 lg:py-24 bg-[#FFF8F3] text-[#29251F]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 space-y-10 sm:space-y-12">
            <div class="bt-reveal flex flex-col lg:flex-row lg:items-end justify-between gap-5 text-right">
                <div class="space-y-2">
                    <span class="text-xs sm:text-sm font-bold text-[#D63C16] block" data-bt-i18n="sec_services_eyebrow">{{ ($btCfg['services_eyebrow'] ?? null) ?: 'خدماتنا' }}</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-[#29251F]" data-bt-i18n="sec_services_title">{{ ($btCfg['services_title'] ?? null) ?: 'مصممة لكل رغبة' }}</h2>
                </div>
                <p class="text-sm sm:text-base text-[#5C4B40] max-w-md leading-relaxed">
                    {{ ($btCfg['services_subtitle'] ?? null) ?: 'سواء كنت تفضل الاستمتاع بأجواء صالتنا المشرقة أو طلب نكهاتنا الجريئة إلى منزلك، كل تفصيل يُحضر بعناية.' }}
                </p>
            </div>

            <div class="bt-reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                <!-- Card 1: Dine-in (Yellow) -->
                <article class="bt-service-card rounded-3xl bg-[#FDCF4D] text-[#29251F] p-7 sm:p-8 flex flex-col items-start justify-between min-h-[250px] shadow-[0_14px_34px_-16px_rgba(253,207,77,0.75)]">
                    <div class="bt-service-icon w-14 h-14 rounded-full bg-[#29251F]/10 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#29251F]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M8.1 13.34l2.83-2.83L3.91 3.5a4.008 4.008 0 0 0 0 5.66l4.19 4.18zm6.78-1.81c1.53.71 3.68.21 5.27-1.38 1.91-1.91 2.28-4.65.81-6.12-1.46-1.46-4.2-1.1-6.12.81-1.59 1.59-2.09 3.74-1.38 5.27L3.7 19.87l1.41 1.41L12 14.41l6.88 6.88 1.41-1.41L13.41 13l1.47-1.47z"/>
                        </svg>
                    </div>
                    <div class="space-y-2 pt-8 text-right">
                        <h3 class="text-xl font-black">{{ $btS0['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-[#29251F]/80 leading-relaxed">{{ $btS0['desc'] }}</p>
                    </div>
                </article>

                <!-- Card 2: Home Delivery (Terracotta) -->
                <article class="bt-service-card rounded-3xl bg-[#D63C16] text-white p-7 sm:p-8 flex flex-col items-start justify-between min-h-[250px] shadow-[0_14px_34px_-16px_rgba(214,60,22,0.55)]">
                    <div class="bt-service-icon w-14 h-14 rounded-full bg-white/15 flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="5.5" cy="17.5" r="2.5"/>
                            <circle cx="18.5" cy="17.5" r="2.5"/>
                            <path d="M15 6h3l2 5h-5V6z"/>
                            <path d="M12 17.5h4"/>
                            <path d="M5.5 15L9 9h4l2 5"/>
                        </svg>
                    </div>
                    <div class="space-y-2 pt-8 text-right">
                        <h3 class="text-xl font-black">{{ $btS1['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-white/85 leading-relaxed">{{ $btS1['desc'] }}</p>
                    </div>
                </article>

                <!-- Card 3: Branch Pickup (Espresso Dark) -->
                <article class="bt-service-card rounded-3xl bg-[#29251F] text-white p-7 sm:p-8 flex flex-col items-start justify-between min-h-[250px] shadow-[0_14px_34px_-16px_rgba(41,37,31,0.55)]">
                    <div class="bt-service-icon w-14 h-14 rounded-full bg-white/12 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </div>
                    <div class="space-y-2 pt-8 text-right">
                        <h3 class="text-xl font-black">{{ $btS2['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-white/80 leading-relaxed">{{ $btS2['desc'] }}</p>
                    </div>
                </article>

                <!-- Card 4: Table Reservations (Crimson Rose) -->
                <a href="#reservation" class="bt-service-card rounded-3xl bg-[#D9324D] text-white p-7 sm:p-8 flex flex-col items-start justify-between min-h-[250px] shadow-[0_14px_34px_-16px_rgba(217,50,77,0.55)]">
                    <div class="bt-service-icon w-14 h-14 rounded-full bg-white/18 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                            <path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/>
                        </svg>
                    </div>
                    <div class="space-y-2 pt-8 text-right">
                        <h3 class="text-xl font-black">{{ $btS3['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-white/85 leading-relaxed">{{ $btS3['desc'] }}</p>
                    </div>
                </a>
            </div>
        </div>
    </section>
    @endif

    @if($site->isSectionVisible('products', true))
    <!-- Section 04 — Best Sellers / Menu -->
    <section id="products" class="py-14 sm:py-20 bg-[#FFF8F3] text-[#29251F]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 space-y-8 sm:space-y-10">
            <div class="bt-reveal flex flex-col sm:flex-row sm:items-end justify-between gap-4 text-right">
                <div class="space-y-2">
                    <span class="text-xs sm:text-sm font-bold text-[#D63C16] block" data-bt-i18n="sec_bestsellers_eyebrow">اختيارات الضيوف</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-[#29251F]" data-bt-i18n="sec_bestsellers_title">الأكثر مبيعاً</h2>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if($hasRealProducts && count($site->productCategories()) > 0)
                        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                            <button type="button" onclick="btFilterDishes('all', this)" class="bt-cat-btn px-4 py-2 rounded-full text-xs font-bold bg-[#D63C16] text-white transition whitespace-nowrap">الكل</button>
                            @foreach($site->productCategories() as $cat)
                                <button type="button" onclick="btFilterDishes('{{ addslashes($cat) }}', this)" class="bt-cat-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#E5D8CB] text-[#5C4B40] hover:border-[#D63C16] transition whitespace-nowrap">{{ $cat }}</button>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ $site->whatsapp ? $site->whatsapp_url : '#reservation' }}"
                       @if($site->whatsapp) target="_blank" rel="noopener noreferrer" @endif
                       class="inline-flex items-center gap-2 text-sm font-bold text-[#D63C16] hover:text-[#29251F] transition group">
                        <span>عرض القائمة الكاملة</span>
                        <span class="transition-transform duration-300 group-hover:-translate-x-1">&larr;</span>
                    </a>
                </div>
            </div>

            <div class="bt-reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="btDishesGrid">
                @if($hasRealProducts)
                    @foreach($site->availableProducts as $product)
                        @php
                            $badgeClass = str_contains((string) $product->badge, 'الشيف') || str_contains((string) $product->badge, 'شائع')
                                ? 'bg-[#FDCF4D] text-[#29251F]'
                                : 'bg-[#D9324D] text-white';
                        @endphp
                        <article class="bt-dish-card bg-white rounded-3xl overflow-hidden shadow-[0_14px_34px_-18px_rgba(41,37,31,0.14)] border border-[#F1E6DA] flex flex-col justify-between group hover:-translate-y-1.5 transition-all duration-300"
                                 data-category="{{ $product->category }}"
                                 data-product-name="{{ $product->name }}"
                                 data-product-price="{{ $product->effective_price }}">
                            <div>
                                <div class="relative aspect-[417/336] bg-[#F5ECE2] overflow-hidden">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @if($product->badge)
                                        <span class="absolute top-4 right-4 {{ $badgeClass }} text-[11px] font-bold px-3.5 py-1 rounded-full shadow-sm">
                                            {{ $product->badge }}
                                        </span>
                                    @endif
                                </div>
                                <div class="p-6 pb-3 space-y-2.5 text-right">
                                    <div class="flex items-start justify-between gap-3">
                                        <h3 class="font-black text-lg text-[#29251F] leading-snug">{{ $product->name }}</h3>
                                        <div class="inline-flex items-center gap-1 text-[#D63C16] font-black text-lg shrink-0 tabular-nums" dir="ltr">
                                            <span>{{ number_format((float) $product->effective_price, 0) }}</span>
                                            <span class="text-xs font-bold">{{ $restCurrency }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-xs text-[#6E5A4D]">
                                        <i class="fa-solid fa-star text-[#FDCF4D]"></i>
                                        <span class="font-bold text-[#29251F]">4.9</span>
                                        <span>(128)</span>
                                    </div>
                                    @if($product->description)
                                        <p class="text-xs sm:text-sm text-[#5C4B40] leading-relaxed line-clamp-3">{{ $product->description }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="p-6 pt-3">
                                <button type="button"
                                        onclick="btAddToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ (float) $product->effective_price }}, '{{ $product->image_url }}')"
                                        class="bt-btn bt-btn-primary w-full py-3 rounded-full text-sm font-bold cursor-pointer">
                                    أضف إلى الطلب
                                </button>
                            </div>
                        </article>
                    @endforeach
                @else
                    @foreach($signatureDishes as $dish)
                        @php
                            $badgeClass = $dish['badge_tone'] === 'gold'
                                ? 'bg-[#FDCF4D] text-[#29251F]'
                                : 'bg-[#D9324D] text-white';
                        @endphp
                        <article class="bt-dish-card bg-white rounded-3xl overflow-hidden shadow-[0_14px_34px_-18px_rgba(41,37,31,0.14)] border border-[#F1E6DA] flex flex-col justify-between group hover:-translate-y-1.5 transition-all duration-300"
                                 data-category="{{ $dish['category'] }}"
                                 data-product-name="{{ $dish['name'] }}"
                                 data-product-price="{{ $dish['price'] }}">
                            <div>
                                <div class="relative aspect-[417/336] bg-[#F5ECE2] overflow-hidden">
                                    <img src="{{ $dish['image'] }}" alt="{{ $dish['name'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <span class="absolute top-[5.3%] right-[4.3%] {{ $badgeClass }} text-[11px] font-bold px-3.5 py-1 rounded-full shadow-sm">
                                        {{ $dish['badge'] }}
                                    </span>
                                </div>
                                <div class="p-6 pb-3 space-y-2.5 text-right">
                                    <div class="flex items-start justify-between gap-3">
                                        <h3 class="font-black text-lg text-[#29251F] leading-snug">{{ $dish['name'] }}</h3>
                                        <div class="inline-flex items-center gap-1 text-[#D63C16] font-black text-lg shrink-0 tabular-nums" dir="ltr">
                                            <!-- Saudi Riyal SVG Icon matching Figma -->
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M13.5 3v12.2l-3 1.1V5.2H9v11.6l-4 1.5v1.6l4-1.5v2.6h1.5v-3.1l3-1.1V20H15v-3.7l4-1.5v-1.6l-4 1.5V3h-1.5zm6 13.5l-3.5 1.3v1.6l3.5-1.3v-1.6z"/>
                                            </svg>
                                            <span>{{ $dish['price'] }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-xs text-[#6E5A4D]">
                                        <i class="fa-solid fa-star text-[#FDCF4D]"></i>
                                        <span class="font-bold text-[#29251F]">{{ $dish['rating'] }}</span>
                                        <span>({{ $dish['reviews'] }})</span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#5C4B40] leading-relaxed">{{ $dish['description'] }}</p>
                                </div>
                            </div>
                            <div class="p-6 pt-3">
                                <button type="button"
                                        onclick="btAddToCart({{ $dish['id'] }}, '{{ addslashes($dish['name']) }}', {{ $dish['price'] }}, '{{ $dish['image'] }}')"
                                        class="bt-btn bt-btn-primary w-full py-3 rounded-full text-sm font-bold cursor-pointer">
                                    أضف إلى الطلب
                                </button>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
    @endif

    @if($site->isSectionVisible('about', true))
    <!-- Section 05 — About Us -->
    <section id="about" class="py-16 sm:py-24 bg-[#FFF8F3] text-[#29251F]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="bt-reveal grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <!-- Right Text Column (RTL) -->
                <div class="lg:col-span-6 space-y-6 text-right">
                    <span class="text-xs sm:text-sm font-bold text-[#D63C16] block">قصتنا</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[48px] font-black text-[#29251F] leading-tight">
                        {{ $site->about_title ?: 'جذور في التقاليد، وإبداع لليوم' }}
                    </h2>
                    <div class="space-y-4 text-sm sm:text-base text-[#5C4B40] leading-loose">
                        @if($site->about_text)
                            <p class="whitespace-pre-line">{{ $site->about_text }}</p>
                        @else
                            <p>في بان تيبا، كل طبق هو احتفاء بالمكونات الإقليمية النابضة بالحياة، والتقنيات العريقة، والإبداع العصري المبهج.</p>
                            <p>من حديقة مطبخنا الخضراء إلى طاولتك، يطحن طهاتنا التوابل يدوياً كل يوم ويشوون على اللهب المكشوف لإبراز عمق نكهات لا يُنسى. نؤمن بأن الطعام الرائع يجمع الناس بأدفأ طريقة ممكنة.</p>
                        @endif
                    </div>
                    <div class="pt-2">
                        <a href="#explore" class="bt-btn bt-btn-dark inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full text-sm font-bold shadow-md">
                            <span>اكتشف قصتنا</span>
                            <span>&larr;</span>
                        </a>
                    </div>
                </div>

                <!-- Left Open Kitchen Photo + Floating Yellow Farm-to-Table Card -->
                <div class="lg:col-span-6 relative pb-6 lg:pb-8 lg:pl-8">
                    <div class="rounded-3xl overflow-hidden shadow-[0_22px_50px_-20px_rgba(41,37,31,0.3)] aspect-[852/690] bg-[#EFE5DA]">
                        <img src="{{ $aboutImage }}" alt="{{ $site->about_title ?: $brandDisplay }}" loading="lazy" class="w-full h-full object-cover">
                    </div>

                    <div class="relative z-10 -mt-14 mx-4 sm:mx-0 sm:mt-0 sm:absolute sm:bottom-0 sm:left-0 max-w-[330px] bg-[#FDCF4D] text-[#29251F] rounded-3xl p-6 sm:p-7 shadow-[0_20px_44px_-14px_rgba(41,37,31,0.28)] text-right space-y-2">
                        <h3 class="text-xl sm:text-2xl font-black leading-snug">100% من المزرعة إلى المائدة</h3>
                        <p class="text-xs sm:text-sm text-[#29251F]/85 leading-relaxed">
                            مكونات مختارة يومياً من المزارع العضوية المحلية ومصايد الأسماك الساحلية.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if($site->isSectionVisible('features', true))
    <!-- Section 06 — Why Choose Us (5 Interactive Cards with Hover Crimson Flip) -->
    <section id="standards" class="py-16 sm:py-22 bg-[#FBF2E8] text-[#29251F]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 space-y-10 sm:space-y-12">
            <div class="bt-reveal text-center space-y-2">
                <span class="text-xs sm:text-sm font-bold text-[#D63C16] block">{{ ($btCfg['why_eyebrow'] ?? null) ?: ('معايير ' . $brandDisplay) }}</span>
                <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-[#29251F]">{{ ($btCfg['why_title'] ?? null) ?: 'لماذا تختارنا؟' }}</h2>
            </div>

            @php
                $defaultWhyCards = [
                    ['title' => 'مكونات طازجة', 'desc' => 'تُقطف يومياً من حديقتنا العضوية والمزارع المحلية.', 'svg' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>'],
                    ['title' => 'طهاة خبراء', 'desc' => 'رواد في فنون الطهي يصنعون نكهات متوازنة وجريئة.', 'svg' => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>'],
                    ['title' => 'جودة عالية', 'desc' => 'معايير لا تقبل المساومة في كل طبق نقدمه.', 'svg' => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>'],
                    ['title' => 'توصيل سريع', 'desc' => 'وجبات ساخنة وطازجة تصل في الوقت المحدد لبابك.', 'svg' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
                    ['title' => 'تجربة رائعة', 'desc' => 'ضيافة دافئة في مساحة حيوية ومرحبة.', 'svg' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>'],
                ];
                $whyCards = $defaultWhyCards;
                if (!empty($btCfg['why_cards']) && is_array($btCfg['why_cards'])) {
                    foreach ($btCfg['why_cards'] as $wIdx => $wIn) {
                        if (!isset($whyCards[$wIdx])) continue;
                        $whyCards[$wIdx]['title'] = trim((string) ($wIn['title'] ?? '')) ?: $whyCards[$wIdx]['title'];
                        $whyCards[$wIdx]['desc'] = trim((string) ($wIn['desc'] ?? '')) ?: $whyCards[$wIdx]['desc'];
                    }
                }
            @endphp

            <div class="bt-reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
                @foreach($whyCards as $wIdx => $wCard)
                    <article onclick="toggleBtWhyCard(this)"
                             class="bt-why-card rounded-3xl p-7 text-center shadow-[0_12px_30px_-18px_rgba(41,37,31,0.16)] flex flex-col items-center justify-center gap-4 min-h-[245px] cursor-pointer">
                        <div class="bt-why-icon-wrap w-16 h-16 rounded-full flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                {!! $wCard['svg'] !!}
                            </svg>
                        </div>
                        <h3 class="text-lg font-black">{{ $wCard['title'] }}</h3>
                        <p class="text-xs sm:text-sm opacity-90 leading-relaxed">{{ $wCard['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Section 07 — Special Offers -->
    @php
        $btOfferImg = !empty($btCfg['offer_image']) ? $site->resolveImageUrl((string) $btCfg['offer_image']) : $btImg('special-offer.png');
        $btOfferTitle = trim((string) ($btCfg['offer_title'] ?? 'نكهة أكثر. متعة أكبر.'));
        $btOfferBadge = trim((string) ($btCfg['offer_badge'] ?? 'لفترة محدودة • وفر 20%'));
        $btOfferDesc = trim((string) ($btCfg['offer_desc'] ?? 'دلل نفسك مع باقة وليمة نهاية الأسبوع من الشيف — طبقا كاري مميزان، كعك السلطعون المقرمش، أرز الياسمين، وحلوى تارت المانجو.'));
        $btOfferPrice = isset($btCfg['offer_price']) && is_numeric($btCfg['offer_price']) ? (float) $btCfg['offer_price'] : 58;
        $btOfferOldPrice = isset($btCfg['offer_old_price']) && is_numeric($btCfg['offer_old_price']) ? (float) $btCfg['offer_old_price'] : 72;
        $btOfferBtn = trim((string) ($btCfg['offer_btn'] ?? 'احصل على العرض'));
    @endphp
    <section id="special-offer" class="py-16 sm:py-20 bg-[#FFF8F3]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="bt-reveal rounded-3xl overflow-hidden shadow-[0_24px_54px_-20px_rgba(214,60,22,0.4)] grid grid-cols-1 lg:grid-cols-12 bg-[#D63C16]">
                <!-- Right Copy Panel (RTL) -->
                <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 text-right text-white flex flex-col justify-center space-y-6 order-2 lg:order-1">
                    <div>
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#FDCF4D] text-[#29251F] text-xs font-black">
                            {{ $btOfferBadge }}
                        </span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl lg:text-[48px] font-black leading-tight">
                        {{ $btOfferTitle }}
                    </h2>

                    <p class="text-sm sm:text-lg text-white/90 leading-relaxed max-w-xl">
                        {{ $btOfferDesc }}
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <div class="inline-flex items-center gap-1.5 text-2xl sm:text-3xl font-black text-white tabular-nums" dir="ltr">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M13.5 3v12.2l-3 1.1V5.2H9v11.6l-4 1.5v1.6l4-1.5v2.6h1.5v-3.1l3-1.1V20H15v-3.7l4-1.5v-1.6l-4 1.5V3h-1.5zm6 13.5l-3.5 1.3v1.6l3.5-1.3v-1.6z"/>
                            </svg>
                            <span>{{ number_format($btOfferPrice, 0) }}</span>
                        </div>
                        <span class="text-base sm:text-lg text-white/65 line-through tabular-nums" dir="ltr">{{ number_format($btOfferOldPrice, 0) }} {{ $restCurrency }}</span>
                    </div>

                    <div class="pt-2">
                        <button type="button"
                                onclick="btAddToCart(9099, '{{ addslashes($btOfferTitle) }}', {{ $btOfferPrice }}, '{{ $btOfferImg }}')"
                                class="bt-btn bt-btn-gold px-8 py-3.5 rounded-full text-sm sm:text-base font-black shadow-lg cursor-pointer">
                            {{ $btOfferBtn }}
                        </button>
                    </div>
                </div>

                <!-- Left Feast Image -->
                <div class="lg:col-span-5 relative min-h-[260px] sm:min-h-[340px] lg:min-h-full order-1 lg:order-2">
                    <img src="{{ $btOfferImg }}" alt="{{ $btOfferTitle }}" loading="lazy" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    @if($site->isSectionVisible('gallery', true))
    <!-- Section 08 — Gallery (Interactive Expandable Flex Row Smart Animate) -->
    <section id="gallery" class="py-16 sm:py-20 bg-[#FFF8F3] text-[#29251F]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 space-y-10">
            <div class="bt-reveal flex flex-col lg:flex-row lg:items-end justify-between gap-5 text-right">
                <div class="space-y-2">
                    <span class="text-xs sm:text-sm font-bold text-[#D63C16] block">داخل {{ $brandDisplay }}</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-[#29251F]">معرض الصور</h2>
                </div>
                <p class="text-sm sm:text-base text-[#5C4B40] max-w-md leading-relaxed">
                    لحظات من صالتنا المشرقة، ومطبخنا المفتوح، وحديقة الأعشاب العضوية.
                </p>
            </div>

            <div class="bt-reveal space-y-5 sm:space-y-6">
                <!-- Row 1: 2 Wide Photos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                    @foreach(array_slice($galleryPhotos, 0, 2) as $gPhoto)
                        <button type="button"
                                onclick="btOpenLightbox('{{ $gPhoto['url'] }}', '{{ addslashes($gPhoto['caption'] ?? $brandDisplay) }}')"
                                class="bt-gallery-tile relative rounded-3xl overflow-hidden h-[250px] sm:h-[340px] lg:h-[400px] bg-[#EFE5DA] group text-right cursor-pointer focus:outline-none">
                            <img src="{{ $gPhoto['url'] }}" alt="{{ $gPhoto['caption'] ?? $brandDisplay }}" loading="lazy" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-between p-6">
                                <span class="text-white font-bold text-sm sm:text-base">{{ $gPhoto['caption'] ?? $brandDisplay }}</span>
                                <span class="w-9 h-9 rounded-full bg-white/20 backdrop-blur-xs text-white flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-expand"></i>
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

                <!-- Row 2: 3 Photos -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
                    @foreach(array_slice($galleryPhotos, 2, 3) as $gPhoto)
                        <button type="button"
                                onclick="btOpenLightbox('{{ $gPhoto['url'] }}', '{{ addslashes($gPhoto['caption'] ?? $brandDisplay) }}')"
                                class="bt-gallery-tile relative rounded-3xl overflow-hidden h-[220px] sm:h-[270px] lg:h-[320px] bg-[#EFE5DA] group text-right cursor-pointer focus:outline-none">
                            <img src="{{ $gPhoto['url'] }}" alt="{{ $gPhoto['caption'] ?? $brandDisplay }}" loading="lazy" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-between p-5">
                                <span class="text-white font-bold text-xs sm:text-sm">{{ $gPhoto['caption'] ?? $brandDisplay }}</span>
                                <span class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-xs text-white flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-expand"></i>
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Section 09 — Explore the Restaurant (Interactive Floor Plan & POV Smart Animate) -->
    <section id="explore" class="py-16 sm:py-20 bg-[#FFF8F3] text-[#29251F]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 space-y-10">
            <div class="bt-reveal flex flex-col lg:flex-row lg:items-end justify-between gap-5 text-right">
                <div class="space-y-2">
                    <span class="text-xs sm:text-sm font-bold text-[#D63C16] block">{{ ($btCfg['explore_eyebrow'] ?? null) ?: 'مخطط المطعم التفاعلي' }}</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-[#29251F]">{{ ($btCfg['explore_title'] ?? null) ?: 'استكشف المطعم' }}</h2>
                </div>
                <p class="text-sm sm:text-base text-[#5C4B40] max-w-md leading-relaxed">
                    {{ ($btCfg['explore_subtitle'] ?? null) ?: 'تصفح صالة الطعام، واختر طاولة لمعاينة إطلالتها المباشرة من منظور الشخص الأول، واحجز مكانك.' }}
                </p>
            </div>

            <div class="bt-reveal bg-white rounded-[28px] p-4 sm:p-8 lg:p-10 shadow-[0_18px_46px_-22px_rgba(41,37,31,0.14)] border border-[#F0E6DA] space-y-5 sm:space-y-7">
                <!-- Legend & Mode Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs sm:text-sm">
                    <div class="flex flex-wrap items-center gap-4 sm:gap-6 text-[#5C4B40] font-semibold">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#29251F]"></span>
                            <span>افتراضي</span>
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#D63C16]"></span>
                            <span>الطاولة المختارة</span>
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-[#3A7D5C]"></span>
                            <span>متاحة</span>
                        </span>
                    </div>
                    <div id="btFloorStatusLabel" class="text-[#5C4B40] font-bold">
                        وضع المخطط • انقر أو مرر على طاولة للمعاينة
                    </div>
                </div>

                <!-- Interactive Architectural Stage -->
                <div id="btFloorPlanStage"
                     data-has-active="false"
                     class="bt-floorplan-stage relative w-full aspect-[1677/930] rounded-2xl sm:rounded-3xl overflow-hidden bg-[#2A221C]"
                     dir="ltr">
                    <img src="{{ !empty($btCfg['floorplan_base']) ? $site->resolveImageUrl((string) $btCfg['floorplan_base']) : $btImg('floorplan-base.png') }}"
                         alt="مخطط مطعم {{ $brandDisplay }}"
                         class="bt-floorplan-base w-full h-full object-cover select-none">

                    <!-- 4 Interactive Hotspots -->
                    @foreach($floorTables as $tIdx => $table)
                        <button type="button"
                                onclick="btToggleTablePov('{{ $table['num'] }}')"
                                onmouseenter="btHoverTablePov('{{ $table['num'] }}')"
                                onmouseleave="btLeaveTablePov('{{ $table['num'] }}')"
                                data-table-pin="{{ $table['num'] }}"
                                aria-label="{{ $table['label'] }} - {{ $table['zone'] }}"
                                style="left: {{ $table['pin_x'] }}; top: {{ $table['pin_y'] }};"
                                class="bt-floorplan-pin -translate-x-1/2 -translate-y-1/2 absolute z-20 w-16 h-16 sm:w-28 sm:h-28 rounded-full flex items-center justify-center group cursor-pointer focus:outline-none">
                            <span class="w-8 h-8 sm:w-11 sm:h-11 rounded-full bg-[#D63C16]/25 group-hover:bg-[#D63C16]/45 border-2 border-white/80 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center shadow-lg">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#FDCF4D]"></span>
                            </span>
                        </button>
                    @endforeach

                    <!-- Desktop POV Elliptical Lens Overlays (exact Figma positions) -->
                    @foreach($floorTables as $table)
                        <div data-pov-desktop="{{ $table['num'] }}"
                             onmouseenter="btKeepTablePov('{{ $table['num'] }}')"
                             onmouseleave="btLeaveTablePov('{{ $table['num'] }}')"
                             style="left: {{ $table['pov_left'] }}; top: {{ $table['pov_top'] }}; width: 30.41%; height: 40.54%;"
                             class="bt-pov-lens hidden md:block absolute z-30">
                            <div class="relative w-full h-full">
                                <!-- Number Badge matching Figma ov_2..ov_5 -->
                                <div class="absolute z-20 {{ $table['badge_pos'] === 'side' ? '-left-8 top-1/2 -translate-y-1/2' : 'left-1/2 -top-12 -translate-x-1/2' }} w-11 h-11 rounded-full bg-[#29251F] border-2 border-white text-white font-black text-sm flex items-center justify-center shadow-xl">
                                    {{ $table['num'] }}
                                </div>
                                <div class="w-full h-full rounded-[50%] overflow-hidden border-2 border-white/35 shadow-[0_26px_60px_rgba(0,0,0,0.65)] bg-[#1A1410]">
                                    <img src="{{ $table['pov_img'] }}" alt="معاينة {{ $table['label'] }}" class="w-full h-full object-cover">
                                </div>
                                <!-- Quick Reserve Pill on Active POV -->
                                <div class="absolute -bottom-5 left-1/2 -translate-x-1/2 z-30">
                                    <button type="button"
                                            onclick="btReserveSelectedTable('{{ $table['label'] }} - {{ $table['zone'] }}')"
                                            class="bt-btn bt-btn-primary whitespace-nowrap px-5 py-2 rounded-full text-xs font-bold shadow-xl cursor-pointer">
                                        احجز {{ $table['label'] }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Mobile Focused POV Card Overlay (< md) -->
                    <div id="btMobilePovModal" class="hidden md:hidden absolute inset-0 z-40 bg-black/55 backdrop-blur-xs flex items-center justify-center p-4" dir="rtl">
                        <div class="bg-[#29251F] text-white rounded-3xl p-4 w-full max-w-[300px] border border-white/15 shadow-2xl space-y-3 text-right">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span id="btMobilePovNum" class="w-7 h-7 rounded-full bg-[#D63C16] text-white text-xs font-black flex items-center justify-center">01</span>
                                    <span id="btMobilePovTitle" class="font-black text-sm">طاولة 01 — مقعد النافذة</span>
                                </div>
                                <button type="button" onclick="btClearTablePov()" aria-label="إغلاق المعاينة" class="w-7 h-7 rounded-full bg-white/10 text-white flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            <div class="rounded-[50%] overflow-hidden aspect-[510/377] border border-white/25 mx-auto w-[92%]">
                                <img id="btMobilePovImg" src="{{ $floorTables[0]['pov_img'] }}" alt="معاينة الطاولة" class="w-full h-full object-cover">
                            </div>
                            <p id="btMobilePovDesc" class="text-[11px] text-white/80 leading-relaxed"></p>
                            <button type="button"
                                    onclick="btReserveCurrentMobileTable()"
                                    class="w-full py-2.5 rounded-full bg-[#D63C16] text-white text-xs font-bold">
                                احجز هذه الطاولة الآن
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tactile Table Selector Strip (Great for Mobile & Desktop Quick Selection) -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                    @foreach($floorTables as $table)
                        <button type="button"
                                onclick="btToggleTablePov('{{ $table['num'] }}')"
                                data-table-pill="{{ $table['num'] }}"
                                class="bt-table-pill flex items-center justify-between gap-2 p-3 sm:p-3.5 rounded-2xl border border-[#EAE0D5] bg-[#FFF8F3] hover:border-[#D63C16] transition text-right cursor-pointer">
                            <div class="min-w-0">
                                <span class="block text-xs sm:text-sm font-black text-[#29251F] truncate">{{ $table['label'] }}</span>
                                <span class="block text-[11px] text-[#5C4B40] truncate">{{ $table['zone'] }} • {{ $table['seats'] }}</span>
                            </div>
                            <span class="w-8 h-8 rounded-full bg-[#29251F] text-white text-xs font-black flex items-center justify-center shrink-0">
                                {{ $table['num'] }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @if($site->isSectionVisible('testimonials', true))
    <!-- Section 10 — Testimonials (Continuous Smooth Marquee matching Frame 5.png) -->
    <section id="testimonials" class="py-16 sm:py-22 bg-[#FBF2E8] text-[#29251F] overflow-hidden">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 mb-10 sm:mb-12 text-center space-y-2">
            <span class="text-xs sm:text-sm font-bold text-[#D63C16] block">تجارب الضيوف</span>
            <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-[#29251F]">آراء عملائنا</h2>
        </div>

        <div class="bt-marquee-wrap overflow-hidden" dir="ltr">
            <div class="bt-marquee-track gap-6 px-3">
                @for($copy = 0; $copy < 2; $copy++)
                    @foreach($testimonialsList as $tItem)
                        <article dir="rtl" class="w-[310px] sm:w-[410px] lg:w-[460px] shrink-0 bg-white rounded-3xl p-7 sm:p-8 shadow-[0_12px_32px_-18px_rgba(41,37,31,0.14)] border border-[#F0E5D9] flex flex-col justify-between gap-6 text-right">
                            <div class="space-y-4">
                                <div class="flex items-center gap-1 text-[#FDCF4D] text-xs">
                                    @for($star = 0; $star < (int) ($tItem['rating'] ?? 5); $star++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-[#29251F] leading-relaxed font-medium">
                                    "{{ $tItem['quote'] ?? $tItem['text'] ?? '' }}"
                                </p>
                            </div>

                            <div class="pt-4 border-t border-[#F0E5D9] flex items-center gap-3.5">
                                @if(!empty($tItem['avatar']))
                                    <img src="{{ $tItem['avatar'] }}" alt="{{ $tItem['name'] ?? 'ضيف' }}" loading="lazy" class="w-12 h-12 rounded-full object-cover shrink-0 border border-[#EAE0D5]">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-[#F9E0E4] text-[#D9324D] font-black text-base flex items-center justify-center shrink-0">
                                        {{ mb_substr($tItem['name'] ?? 'ض', 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <strong class="block text-sm font-black text-[#29251F]">{{ $tItem['name'] ?? 'ضيف المطعم' }}</strong>
                                    <span class="block text-xs text-[#6E5A4D]">{{ $tItem['role'] ?? 'عميل دائم' }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @endfor
            </div>
        </div>
    </section>
    @endif

    @if($site->isSectionVisible('map', true))
    <!-- Section 11 — Location & Opening Hours -->
    <section id="location" class="py-16 sm:py-24 bg-[#FFF8F3] text-[#29251F]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="bt-reveal grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Right Info Column (RTL) -->
                <div class="lg:col-span-5 space-y-6 text-right">
                    <span class="text-xs sm:text-sm font-bold text-[#D63C16] block">زورونا</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[48px] font-black text-[#29251F] leading-tight">
                        موقعنا وساعات العمل
                    </h2>

                    <div class="space-y-5 pt-2 text-sm sm:text-base text-[#5C4B40]">
                        <div class="flex items-start gap-3.5">
                            <span class="w-9 h-9 rounded-full bg-[#FDE9E1] text-[#D63C16] flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-location-dot text-sm"></i>
                            </span>
                            <p class="leading-relaxed font-medium">
                                {{ $site->address ?: '561 طريق رامخامهينج، هوا ماك، بانج كابي، بانكوك 10240' }}
                            </p>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="w-9 h-9 rounded-full bg-[#FDE9E1] text-[#D63C16] flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-regular fa-clock text-sm"></i>
                            </span>
                            <div class="leading-relaxed font-medium">
                                @if($site->working_hours)
                                    <p>{{ $site->working_hours }}</p>
                                @else
                                    <p>الأربعاء – الأحد: 5:00 مساءً – 11:00 مساءً</p>
                                    <p class="text-xs sm:text-sm text-[#7A675B]">مغلق أيام الإثنين والثلاثاء</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="w-9 h-9 rounded-full bg-[#FDE9E1] text-[#D63C16] flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-phone text-sm"></i>
                            </span>
                            <div class="space-y-0.5 font-medium">
                                <p class="dir-ltr tabular-nums font-bold text-[#29251F]">{{ $site->phone ?: '+66 2 123 4567' }}</p>
                                <p class="text-xs sm:text-sm dir-ltr">{{ $site->email ?: 'reservations@baantepa.com' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3.5 pt-3">
                        <a href="#reservation" class="bt-btn bt-btn-primary px-7 py-3.5 rounded-full text-sm font-bold shadow-md">
                            احجز طاولتك
                        </a>
                        <a href="https://maps.google.com/?q={{ urlencode($site->address ?: $brandDisplay) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="bt-btn bt-btn-outline px-7 py-3.5 rounded-full text-sm font-bold">
                            احصل على الاتجاهات
                        </a>
                    </div>
                </div>

                <!-- Left Map Illustration / Live Embed -->
                <div class="lg:col-span-7">
                    <div class="rounded-3xl overflow-hidden shadow-[0_22px_50px_-20px_rgba(41,37,31,0.22)] border border-[#EAE0D5] bg-white">
                        @if(!empty($site->clean_map_iframe))
                            <div class="aspect-[1006/576] w-full">
                                <iframe src="{{ $site->clean_map_iframe }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" title="خريطة {{ $brandDisplay }}"></iframe>
                            </div>
                        @else
                            <img src="{{ $btImg('location-map.png') }}" alt="خريطة موقع {{ $brandDisplay }}" loading="lazy" class="w-full h-auto object-cover">
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Section 12 — Blog / Journal -->
    <section id="blog" class="py-14 sm:py-20 bg-[#FFF8F3] text-[#29251F]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 space-y-10">
            <div class="bt-reveal flex flex-col sm:flex-row sm:items-end justify-between gap-4 text-right">
                <div class="space-y-2">
                    <span class="text-xs sm:text-sm font-bold text-[#D63C16] block">{{ ($btCfg['blog_eyebrow'] ?? null) ?: 'المجلة والقصص' }}</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-[#29251F]">{{ ($btCfg['blog_title'] ?? null) ?: 'من مطبخنا' }}</h2>
                </div>
                <button type="button" onclick="btOpenBlogModal(0)" class="inline-flex items-center gap-2 text-sm font-bold text-[#D63C16] hover:text-[#29251F] transition group self-start sm:self-end cursor-pointer">
                    <span>جميع المقالات</span>
                    <span class="transition-transform duration-300 group-hover:-translate-x-1">&larr;</span>
                </button>
            </div>

            <div class="bt-reveal grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($blogArticles as $bIdx => $post)
                    <article class="bg-white rounded-3xl overflow-hidden shadow-[0_14px_34px_-18px_rgba(41,37,31,0.14)] border border-[#F1E6DA] flex flex-col justify-between group hover:-translate-y-1.5 transition-all duration-300">
                        <div>
                            <div class="aspect-[568/312] overflow-hidden bg-[#F5ECE2]">
                                <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-6 sm:p-7 pb-4 space-y-3 text-right">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="{{ $post['tag_bg'] }} text-xs font-bold px-3.5 py-1 rounded-full">{{ $post['tag'] }}</span>
                                    <span class="text-xs text-[#6E5A4D] font-semibold">{{ $post['date'] }}</span>
                                </div>
                                <h3 class="text-lg sm:text-xl font-black text-[#29251F] leading-snug">{{ $post['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-[#5C4B40] leading-relaxed">{{ $post['excerpt'] }}</p>
                            </div>
                        </div>
                        <div class="px-6 sm:px-7 pb-6 pt-2 text-left">
                            <button type="button" onclick="btOpenBlogModal({{ $bIdx }})" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#D63C16] hover:text-[#29251F] transition cursor-pointer">
                                <span>اقرأ المزيد</span>
                                <span>&larr;</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Extra Optional Platform Sections (only rendered if merchant activated custom/extra sections) -->
    @foreach($site->effective_section_order as $extraSec)
        @if($extraSec === 'partners')
            @include('themes.partials.partners')
        @elseif($extraSec === 'stats')
            @include('themes.partials.stats')
        @elseif($extraSec === 'countdown')
            @include('themes.partials.countdown')
        @elseif($extraSec === 'process')
            @include('themes.partials.process')
        @elseif($extraSec === 'faq')
            @include('themes.partials.faq')
        @elseif($extraSec === 'cta')
            @include('themes.partials.cta')
        @elseif(str_starts_with($extraSec, 'custom:'))
            @include('themes.partials.custom_section', ['sectionKey' => $extraSec])
        @endif
    @endforeach

    @if($site->isSectionVisible('contact_form', true))
    <!-- Table Reservation Form (Connected to Floor Plan & Fekrty Lead Engine) -->
    <section id="reservation" class="py-16 sm:py-24 bg-[#FBF2E8] text-[#29251F] border-t border-[#ECE0D3]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="bt-reveal bg-white rounded-[32px] p-6 sm:p-10 lg:p-14 shadow-[0_22px_50px_-24px_rgba(41,37,31,0.16)] border border-[#EFE4D8] grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5 space-y-5 text-right">
                    <span class="text-xs sm:text-sm font-bold text-[#D63C16] block">احجز مكانك مسبقاً</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#29251F] leading-tight">
                        حجز طاولة في {{ $brandDisplay }}
                    </h2>
                    <p class="text-sm sm:text-base text-[#5C4B40] leading-relaxed">
                        اختر طاولتك المفضلة من المخطط التفاعلي أو حدد عدد الضيوف وموعد الزيارة ليتم تأكيد حجزك مباشرة.
                    </p>
                    <div id="btSelectedTableNote" class="hidden p-4 rounded-2xl bg-[#FFF8F3] border border-[#FDCF4D] text-xs font-bold text-[#29251F] flex items-center gap-2.5">
                        <i class="fa-solid fa-chair text-[#D63C16]"></i>
                        <span id="btSelectedTableText"></span>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-4">
                    @include('themes.partials.lead_feedback', ['successClass' => 'bg-emerald-50 border border-emerald-200 text-emerald-800'])

                    <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                        @csrf
                        <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-[#29251F] mb-1.5">الاسم الكريم *</label>
                                <input type="text" name="name" required placeholder="أدخل اسمك" class="w-full text-sm bg-[#FFF8F3] border border-[#E5D8CA] rounded-2xl px-4 py-3 text-[#29251F] focus:outline-none focus:border-[#D63C16]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#29251F] mb-1.5">رقم الجوال / الواتساب *</label>
                                <input type="text" name="phone" required placeholder="05xxxxxxxx" class="w-full text-sm bg-[#FFF8F3] border border-[#E5D8CA] rounded-2xl px-4 py-3 text-[#29251F] dir-ltr text-left focus:outline-none focus:border-[#D63C16]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-[#29251F] mb-1.5">الطاولة / عدد الضيوف</label>
                                <select id="btReservationService" name="service" class="w-full text-sm bg-[#FFF8F3] border border-[#E5D8CA] rounded-2xl px-4 py-3 text-[#29251F] focus:outline-none focus:border-[#D63C16]">
                                    <option value="طاولة لشخصين">طاولة لشخصين</option>
                                    <option value="طاولة 01 - مقعد النافذة">طاولة 01 — مقعد النافذة</option>
                                    <option value="طاولة 02 - صالة الطعام الرئيسية">طاولة 02 — صالة الطعام الرئيسية</option>
                                    <option value="طاولة 03 - طاولة الشيف">طاولة 03 — طاولة الشيف</option>
                                    <option value="طاولة 04 - الركن الخاص">طاولة 04 — الركن الخاص</option>
                                    <option value="مناسبة خاصة (6+ أشخاص)">مناسبة خاصة (6+ أشخاص)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#29251F] mb-1.5">تاريخ الحضور *</label>
                                <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" required class="w-full text-sm bg-[#FFF8F3] border border-[#E5D8CA] rounded-2xl px-4 py-3 text-[#29251F] focus:outline-none focus:border-[#D63C16]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#29251F] mb-1.5">وقت الحضور *</label>
                                <select name="appointment_time" required class="w-full text-sm bg-[#FFF8F3] border border-[#E5D8CA] rounded-2xl px-4 py-3 text-[#29251F] focus:outline-none focus:border-[#D63C16]">
                                    <option value="5:00 م - 7:00 م">5:00 م - 7:00 م</option>
                                    <option value="7:30 م - 9:30 م">7:30 م - 9:30 م</option>
                                    <option value="9:30 م - 11:30 م">9:30 م - 11:30 م</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#29251F] mb-1.5">ملاحظات إضافية (اختياري)</label>
                            <input type="text" name="message" placeholder="مثال: حساسية من المكسرات أو احتفال خاص" class="w-full text-sm bg-[#FFF8F3] border border-[#E5D8CA] rounded-2xl px-4 py-3 text-[#29251F] focus:outline-none focus:border-[#D63C16]">
                        </div>

                        <button type="submit" class="bt-btn bt-btn-primary w-full sm:w-auto px-10 py-3.5 rounded-full font-bold text-sm shadow-lg cursor-pointer">
                            تأكيد طلب الحجز
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 13 — Footer -->
    <footer class="bg-[#29251F] text-[#D7CEC5] mt-auto">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-10 pt-14 sm:pt-16 pb-8 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 text-right pb-10 border-b border-white/10">
                <!-- Right Brand Column -->
                <div class="md:col-span-4 space-y-5">
                    <a href="#top" class="inline-block text-2xl sm:text-3xl font-black text-white">
                        {{ $brandDisplay }}
                    </a>
                    <p class="text-sm text-[#C7BDB3] leading-relaxed max-w-sm">
                        {{ $site->tagline ?: 'نكهات جريئة، ومكونات طازجة من الحديقة، ولحظات طهي لا تُنسى في قلب المدينة.' }}
                    </p>
                    <div class="flex items-center gap-3 pt-1">
                        @if(!empty($validSocials))
                            @foreach($validSocials as $net => $sUrl)
                                <a href="{{ $sUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $socialCatalog[$net]['label'] }}"
                                   class="w-11 h-11 rounded-full bg-[#3A342C] hover:bg-[#D63C16] text-white flex items-center justify-center transition-colors">
                                    <i class="{{ $socialCatalog[$net]['icon'] }} text-sm"></i>
                                </a>
                            @endforeach
                        @else
                            <a href="{{ $site->email ? 'mailto:' . $site->email : '#reservation' }}" aria-label="البريد الإلكتروني" class="w-11 h-11 rounded-full bg-[#3A342C] hover:bg-[#D63C16] text-white flex items-center justify-center transition-colors">
                                <i class="fa-regular fa-envelope text-sm"></i>
                            </a>
                            <a href="#explore" aria-label="مشاركة" class="w-11 h-11 rounded-full bg-[#3A342C] hover:bg-[#D63C16] text-white flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-share-nodes text-sm"></i>
                            </a>
                            <a href="#gallery" aria-label="معرض الصور" class="w-11 h-11 rounded-full bg-[#3A342C] hover:bg-[#D63C16] text-white flex items-center justify-center transition-colors">
                                <i class="fa-brands fa-instagram text-sm"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Middle Explore Column -->
                <div class="md:col-span-3 space-y-4">
                    <h4 class="text-lg font-black text-white">استكشف</h4>
                    <ul class="space-y-3 text-sm text-[#C7BDB3]">
                        <li><a href="#about" class="hover:text-[#FDCF4D] transition-colors">من نحن</a></li>
                        <li><a href="#products" class="hover:text-[#FDCF4D] transition-colors">قائمة الطعام</a></li>
                        <li><a href="#reservation" class="hover:text-[#FDCF4D] transition-colors">حجز الطاولات</a></li>
                        <li><a href="#location" class="hover:text-[#FDCF4D] transition-colors">تواصل معنا</a></li>
                        <li><a href="#standards" class="hover:text-[#FDCF4D] transition-colors">معاييرنا</a></li>
                        @foreach($site->publishedPages->take(3) as $customPage)
                            <li><a href="{{ $customPage->url }}" class="hover:text-[#FDCF4D] transition-colors">{{ $customPage->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Left Newsletter Column -->
                <div class="md:col-span-5 space-y-4">
                    <h4 class="text-lg sm:text-xl font-black text-white">اشترك في نشرتنا البريدية</h4>
                    <p class="text-sm text-[#C7BDB3] leading-relaxed">
                        احصل على تحديثات القائمة الموسمية، وفعاليات الطهاة، والعروض الحصرية.
                    </p>
                    <form onsubmit="btHandleNewsletter(event)" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                        <input type="email" id="btNewsletterEmail" required placeholder="أدخل بريدك الإلكتروني"
                               class="flex-1 bg-white text-[#29251F] placeholder:text-[#7A6A5F] text-sm rounded-full px-5 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#FDCF4D]">
                        <button type="submit" class="bt-btn bt-btn-primary px-8 py-3.5 rounded-full text-sm font-bold shrink-0 cursor-pointer">
                            أشترك
                        </button>
                    </form>
                    <p id="btNewsletterFeedback" class="hidden text-xs font-bold text-[#FDCF4D]"></p>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm text-[#A99F95]">
                <p>&copy; {{ date('Y') }} {{ $brandDisplay }}. جميع الحقوق محفوظة.</p>
                <p class="flex items-center gap-2">
                    <span>{{ $site->address ? Str::limit($site->address, 36) : '• بانكوك، تايلاند' }}</span>
                    <span class="dir-ltr tabular-nums">{{ $site->phone ?: '+66 2 123 4567' }}</span>
                </p>
            </div>
        </div>
    </footer>
</div>

<!-- Lightbox Modal for Gallery -->
<div id="btLightboxModal" class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center p-4 backdrop-blur-xs" onclick="btCloseLightbox()">
    <button type="button" onclick="btCloseLightbox()" aria-label="إغلاق" class="absolute top-5 left-5 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-lg">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <div class="max-w-4xl w-full flex flex-col items-center gap-3" onclick="event.stopPropagation()">
        <img id="btLightboxImg" src="" alt="" class="max-h-[80vh] w-auto rounded-3xl shadow-2xl border border-white/10">
        <p id="btLightboxCaption" class="text-white text-sm font-bold text-center"></p>
    </div>
</div>

<!-- Blog Reader Modal -->
<div id="btBlogModal" class="fixed inset-0 z-50 bg-black/75 hidden items-center justify-center p-4 backdrop-blur-xs" onclick="btCloseBlogModal()">
    <div class="bg-[#FFF8F3] text-[#29251F] rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl border border-[#EAE0D5]" onclick="event.stopPropagation()">
        <div class="relative aspect-[568/312] bg-[#F5ECE2]">
            <img id="btBlogModalImg" src="" alt="" class="w-full h-full object-cover">
            <button type="button" onclick="btCloseBlogModal()" aria-label="إغلاق" class="absolute top-4 left-4 w-9 h-9 rounded-full bg-black/60 text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="p-6 sm:p-8 space-y-4 text-right">
            <div class="flex items-center justify-between text-xs text-[#6E5A4D]">
                <span id="btBlogModalTag" class="px-3 py-1 rounded-full bg-[#F9E0E4] text-[#D9324D] font-bold"></span>
                <span id="btBlogModalDate"></span>
            </div>
            <h3 id="btBlogModalTitle" class="text-xl sm:text-2xl font-black text-[#29251F]"></h3>
            <p id="btBlogModalBody" class="text-sm sm:text-base text-[#5C4B40] leading-loose"></p>
        </div>
    </div>
</div>

<!-- Floating Smart WhatsApp Cart Bar (Avoids colliding with layout WhatsApp icon on bottom-left) -->
<div id="btCartBar" class="fixed bottom-5 right-4 left-20 sm:left-auto sm:right-6 z-40 bg-[#29251F] border-2 border-[#D63C16] text-white px-4 py-3 rounded-2xl shadow-2xl flex items-center justify-between gap-4 transition-all duration-300 translate-y-28 opacity-0 pointer-events-none">
    <div class="flex items-center gap-3 min-w-0">
        <span id="btCartCount" class="w-9 h-9 rounded-full bg-[#D63C16] text-white font-black text-sm flex items-center justify-center shrink-0 tabular-nums">0</span>
        <div class="text-right min-w-0">
            <span class="block text-[11px] text-[#C7BDB3]">سلة طلباتك</span>
            <span id="btCartTotalText" class="block text-sm font-black text-[#FDCF4D] tabular-nums truncate">0 {{ $restCurrency }}</span>
        </div>
    </div>
    <button type="button" onclick="btOpenCartModal()" class="bg-[#FDCF4D] hover:bg-white text-[#29251F] font-black text-xs px-4 py-2.5 rounded-full flex items-center gap-1.5 transition shrink-0 cursor-pointer">
        <i class="fa-solid fa-basket-shopping"></i>
        <span>عرض الطلب</span>
    </button>
</div>

<!-- Cart Checkout Modal -->
<div id="btCartModal" class="fixed inset-0 z-50 bg-black/75 hidden items-end sm:items-center justify-center p-0 sm:p-4 backdrop-blur-xs">
    <div class="bg-[#29251F] border border-white/15 text-white w-full sm:max-w-md rounded-t-3xl sm:rounded-3xl p-6 space-y-5 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-basket-shopping text-[#FDCF4D]"></i>
                <h3 class="font-black text-base">سلة الطلبات — {{ $brandDisplay }}</h3>
            </div>
            <button type="button" onclick="btCloseCartModal()" aria-label="إغلاق" class="w-8 h-8 rounded-full bg-white/10 text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="btCartItems" class="space-y-3 max-h-56 overflow-y-auto"></div>

        <div class="space-y-3 pt-2 border-t border-white/10 text-right">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <input type="text" id="btCartName" placeholder="الاسم الكريم" class="w-full text-sm bg-white/5 border border-white/15 rounded-xl px-3.5 py-2.5 text-white placeholder:text-white/45 focus:outline-none focus:border-[#FDCF4D]">
                <input type="text" id="btCartPhone" placeholder="رقم الجوال" class="w-full text-sm bg-white/5 border border-white/15 rounded-xl px-3.5 py-2.5 text-white placeholder:text-white/45 dir-ltr text-left focus:outline-none focus:border-[#FDCF4D]">
            </div>
            <input type="text" id="btCartAddress" placeholder="عنوان التوصيل أو رقم الطاولة (اختياري)" class="w-full text-sm bg-white/5 border border-white/15 rounded-xl px-3.5 py-2.5 text-white placeholder:text-white/45 focus:outline-none focus:border-[#FDCF4D]">
        </div>

        <div class="pt-3 border-t border-white/10 space-y-2 text-xs">
            <div class="flex items-center justify-between text-[#C7BDB3]">
                <span>المجموع الفرعي:</span>
                <span id="btCartModalSub" class="font-bold tabular-nums">0 {{ $restCurrency }}</span>
            </div>
            <div class="flex items-center justify-between text-[#C7BDB3]">
                <span>التوصيل:</span>
                <span id="btCartModalDelivery" class="font-bold tabular-nums">مجاني</span>
            </div>
            <div class="flex items-center justify-between text-base pt-2 border-t border-white/10">
                <span class="font-bold">الإجمالي:</span>
                <span id="btCartModalTotal" class="font-black text-[#FDCF4D] tabular-nums">0 {{ $restCurrency }}</span>
            </div>
            <button type="button" id="btCheckoutBtn" onclick="btCheckoutWhatsApp()" class="w-full mt-2 py-3.5 rounded-full bg-emerald-700 hover:bg-emerald-600 text-white font-bold text-sm flex items-center justify-center gap-2 transition cursor-pointer">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>إرسال الطلب عبر واتساب</span>
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Sticky header frosted espresso transition on scroll
    const header = document.getElementById('btMainHeader');
    function syncHeaderScroll() {
        if (!header) return;
        header.classList.toggle('is-scrolled', window.scrollY > 40);
    }
    window.addEventListener('scroll', syncHeaderScroll, { passive: true });
    syncHeaderScroll();

    // 2. Scroll Reveal Observer
    const revealEls = document.querySelectorAll('.bt-reveal');
    if (!prefersReducedMotion && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
    }

    // 3. Hero Slider & Dots
    let currentHeroIdx = 0;
    const heroSlideEls = document.querySelectorAll('[data-hero-slide]');
    const heroDotEls = document.querySelectorAll('[data-hero-dot]');

    window.setHeroSlide = function(idx) {
        currentHeroIdx = idx;
        heroSlideEls.forEach((img, i) => {
            img.classList.toggle('opacity-100', i === idx);
            img.classList.toggle('scale-100', i === idx);
            img.classList.toggle('opacity-0', i !== idx);
            img.classList.toggle('scale-105', i !== idx);
        });
        heroDotEls.forEach((dot, i) => {
            dot.className = 'h-2.5 rounded-full transition-all duration-300 cursor-pointer ' +
                (i === idx ? 'w-11 bg-[#FDCF4D]' : 'w-3 bg-white/45 hover:bg-white/75');
        });
    };

    if (!prefersReducedMotion && heroSlideEls.length > 1) {
        setInterval(() => {
            setHeroSlide((currentHeroIdx + 1) % heroSlideEls.length);
        }, 5500);
    }
})();

function toggleBtMobileMenu() {
    const drawer = document.getElementById('btMobileDrawer');
    const icon = document.getElementById('btMobileMenuIcon');
    const btn = document.getElementById('btMobileMenuBtn');
    if (!drawer) return;
    const opening = drawer.classList.contains('hidden');
    drawer.classList.toggle('hidden');
    if (icon) icon.className = opening ? 'fa-solid fa-xmark text-base' : 'fa-solid fa-bars text-sm';
    if (btn) btn.setAttribute('aria-expanded', opening ? 'true' : 'false');
}

function closeBtMobileMenu() {
    const drawer = document.getElementById('btMobileDrawer');
    const icon = document.getElementById('btMobileMenuIcon');
    if (drawer && !drawer.classList.contains('hidden')) {
        drawer.classList.add('hidden');
        if (icon) icon.className = 'fa-solid fa-bars text-sm';
    }
}

// Language Pill Toggle (Interactive EN | عربي)
let btLang = 'ar';
const btTranslations = {
    ar: {
        nav_home: 'الرئيسية', nav_services: 'خدماتنا', nav_menu: 'قائمة الطعام',
        nav_about: 'من نحن', nav_explore: 'استكشف المطعم', nav_blog: 'المدونة',
        nav_contact: 'تواصل معنا', nav_book: 'احجز طاولتك',
        hero_explore: 'استكشف القائمة', hero_order: 'اطلب الآن',
        sec_services_eyebrow: 'خدماتنا', sec_services_title: 'مصممة لكل رغبة',
        sec_bestsellers_eyebrow: 'اختيارات الضيوف', sec_bestsellers_title: 'الأكثر مبيعاً',
    },
    en: {
        nav_home: 'Home', nav_services: 'Services', nav_menu: 'Menu',
        nav_about: 'About', nav_explore: 'Explore', nav_blog: 'Journal',
        nav_contact: 'Contact', nav_book: 'Book a Table',
        hero_explore: 'Explore Menu', hero_order: 'Order Now',
        sec_services_eyebrow: 'Our Services', sec_services_title: 'Crafted for Every Craving',
        sec_bestsellers_eyebrow: 'Guest Favorites', sec_bestsellers_title: 'Best Sellers',
    },
};

function toggleBtLang() {
    btLang = btLang === 'ar' ? 'en' : 'ar';
    const dict = btTranslations[btLang];
    document.querySelectorAll('[data-bt-i18n]').forEach((el) => {
        const key = el.getAttribute('data-bt-i18n');
        if (dict[key]) el.textContent = dict[key];
    });
    const enSpan = document.getElementById('btLangEn');
    const arSpan = document.getElementById('btLangAr');
    if (enSpan && arSpan) {
        enSpan.className = btLang === 'en' ? 'text-[#FDCF4D] transition-colors' : 'text-white/75 transition-colors';
        arSpan.className = btLang === 'ar' ? 'text-[#FDCF4D] transition-colors' : 'text-white/75 transition-colors';
    }
}

function btFilterDishes(category, btn) {
    document.querySelectorAll('.bt-cat-btn').forEach((b) => {
        b.className = 'bt-cat-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#E5D8CA] text-[#5C4B40] hover:border-[#D63C16] transition whitespace-nowrap';
    });
    if (btn) btn.className = 'bt-cat-btn px-4 py-2 rounded-full text-xs font-bold bg-[#D63C16] text-white transition whitespace-nowrap';

    document.querySelectorAll('.bt-dish-card').forEach((card) => {
        const cat = (card.getAttribute('data-category') || '').toLowerCase();
        card.style.display = (category === 'all' || cat === category.toLowerCase()) ? 'flex' : 'none';
    });
}

function toggleBtWhyCard(el) {
    const wasActive = el.classList.contains('is-active');
    document.querySelectorAll('.bt-why-card').forEach((c) => c.classList.remove('is-active'));
    if (!wasActive) el.classList.add('is-active');
}

// Interactive Floor Plan & POV Controller
const btFloorTablesData = @json($floorTables);
let btPinnedTable = null;
let btHoverTimer = null;

function btApplyTableState(num) {
    const stage = document.getElementById('btFloorPlanStage');
    const status = document.getElementById('btFloorStatusLabel');
    const tableInfo = btFloorTablesData.find((t) => t.num === num);

    if (stage) stage.setAttribute('data-has-active', num ? 'true' : 'false');

    document.querySelectorAll('[data-pov-desktop]').forEach((el) => {
        el.classList.toggle('is-active', el.getAttribute('data-pov-desktop') === num);
    });
    document.querySelectorAll('[data-table-pin]').forEach((el) => {
        el.classList.toggle('is-active', el.getAttribute('data-table-pin') === num);
    });
    document.querySelectorAll('[data-table-pill]').forEach((el) => {
        const active = el.getAttribute('data-table-pill') === num;
        el.classList.toggle('border-[#D63C16]', active);
        el.classList.toggle('bg-[#FDE9E1]', active);
    });

    if (status) {
        status.textContent = tableInfo
            ? ('معاينة ' + tableInfo.label + ' • ' + tableInfo.zone)
            : 'وضع المخطط • انقر أو مرر على طاولة للمعاينة';
    }

    // Mobile modal POV
    const mobileModal = document.getElementById('btMobilePovModal');
    if (mobileModal && window.innerWidth < 768) {
        if (tableInfo) {
            document.getElementById('btMobilePovNum').textContent = tableInfo.num;
            document.getElementById('btMobilePovTitle').textContent = tableInfo.label + ' — ' + tableInfo.zone;
            document.getElementById('btMobilePovImg').src = tableInfo.pov_img;
            document.getElementById('btMobilePovDesc').textContent = tableInfo.desc;
            mobileModal.classList.remove('hidden');
            mobileModal.setAttribute('data-table-label', tableInfo.label + ' - ' + tableInfo.zone);
        } else {
            mobileModal.classList.add('hidden');
        }
    }
}

function btHoverTablePov(num) {
    if (window.innerWidth < 768 || btPinnedTable) return;
    clearTimeout(btHoverTimer);
    btApplyTableState(num);
}

function btKeepTablePov(num) {
    if (window.innerWidth < 768) return;
    clearTimeout(btHoverTimer);
    btApplyTableState(num);
}

function btLeaveTablePov(num) {
    if (window.innerWidth < 768 || btPinnedTable) return;
    btHoverTimer = setTimeout(() => btApplyTableState(null), 120);
}

function btToggleTablePov(num) {
    if (btPinnedTable === num) {
        btClearTablePov();
    } else {
        btPinnedTable = num;
        btApplyTableState(num);
    }
}

function btClearTablePov() {
    btPinnedTable = null;
    btApplyTableState(null);
}

function btReserveSelectedTable(label) {
    const sel = document.getElementById('btReservationService');
    const note = document.getElementById('btSelectedTableNote');
    const noteTxt = document.getElementById('btSelectedTableText');
    if (sel) {
        for (const opt of sel.options) {
            if (opt.value.includes(label.split(' - ')[0])) {
                sel.value = opt.value;
                break;
            }
        }
    }
    if (note && noteTxt) {
        noteTxt.textContent = 'تم اختيار: ' + label;
        note.classList.remove('hidden');
    }
    btClearTablePov();
    document.getElementById('reservation')?.scrollIntoView({ behavior: 'smooth' });
}

function btReserveCurrentMobileTable() {
    const label = document.getElementById('btMobilePovModal')?.getAttribute('data-table-label') || 'طاولة 01 - مقعد النافذة';
    btReserveSelectedTable(label);
}

// Gallery Lightbox
function btOpenLightbox(src, caption) {
    const m = document.getElementById('btLightboxModal');
    const img = document.getElementById('btLightboxImg');
    const cap = document.getElementById('btLightboxCaption');
    if (!m || !img) return;
    img.src = src;
    if (cap) cap.textContent = caption || '';
    m.classList.remove('hidden');
    m.classList.add('flex');
}

function btCloseLightbox() {
    const m = document.getElementById('btLightboxModal');
    if (m) {
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
}

// Blog Modal
const btBlogData = @json($blogArticles);
function btOpenBlogModal(idx) {
    const post = btBlogData[idx];
    const m = document.getElementById('btBlogModal');
    if (!post || !m) return;
    document.getElementById('btBlogModalImg').src = post.image;
    document.getElementById('btBlogModalTag').textContent = post.tag;
    document.getElementById('btBlogModalDate').textContent = post.date;
    document.getElementById('btBlogModalTitle').textContent = post.title;
    document.getElementById('btBlogModalBody').textContent = post.body;
    m.classList.remove('hidden');
    m.classList.add('flex');
}

function btCloseBlogModal() {
    const m = document.getElementById('btBlogModal');
    if (m) {
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
}

function btHandleNewsletter(e) {
    e.preventDefault();
    const input = document.getElementById('btNewsletterEmail');
    const fb = document.getElementById('btNewsletterFeedback');
    if (!input || !fb) return;
    fb.textContent = 'شكراً لاشتراكك! ستصلك أشهى التحديثات والعروض الموسمية قريباً.';
    fb.classList.remove('hidden');
    input.value = '';
}

// Smart WhatsApp Cart
let btCart = [];
const btCommerce = @json($restCommerce);
const btCurrency = btCommerce.currency || 'ر.س';
const btMerchantPhone = @json($site->clean_whatsapp ?? $site->clean_phone);
const btBusinessName = @json($brandDisplay);

function btAddToCart(id, name, price, image) {
    const existing = btCart.find((item) => item.id === id);
    if (existing) {
        existing.qty++;
    } else {
        btCart.push({ id, name, price: parseFloat(price), image, qty: 1 });
    }
    btRenderCart();
}

function btUpdateQty(id, delta) {
    const item = btCart.find((i) => i.id === id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) {
        btCart = btCart.filter((i) => i.id !== id);
    }
    btRenderCart();
}

function btComputeTotals() {
    const subtotal = btCart.reduce((sum, i) => sum + (i.price * i.qty), 0);
    let delivery = Number(btCommerce.delivery_fee || 0);
    const freeOver = btCommerce.free_delivery_over ? Number(btCommerce.free_delivery_over) : null;
    if (freeOver && subtotal >= freeOver) delivery = 0;
    return { subtotal, delivery, total: subtotal + delivery };
}

function btRenderCart() {
    const count = btCart.reduce((sum, i) => sum + i.qty, 0);
    const totals = btComputeTotals();
    const bar = document.getElementById('btCartBar');

    document.getElementById('btCartCount').textContent = count;
    document.getElementById('btCartTotalText').textContent = totals.total.toFixed(0) + ' ' + btCurrency;
    document.getElementById('btCartModalSub').textContent = totals.subtotal.toFixed(0) + ' ' + btCurrency;
    document.getElementById('btCartModalDelivery').textContent = totals.delivery === 0 ? 'مجاني' : (totals.delivery.toFixed(0) + ' ' + btCurrency);
    document.getElementById('btCartModalTotal').textContent = totals.total.toFixed(0) + ' ' + btCurrency;

    if (count === 0) {
        if (bar) bar.classList.add('translate-y-28', 'opacity-0', 'pointer-events-none');
        btCloseCartModal();
        return;
    }

    if (bar) bar.classList.remove('translate-y-28', 'opacity-0', 'pointer-events-none');
    const list = document.getElementById('btCartItems');
    if (list) {
        list.innerHTML = btCart.map((item) => `
            <div class="flex items-center justify-between p-3 rounded-2xl bg-white/5 border border-white/10 text-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <img src="${item.image}" alt="" class="w-11 h-11 rounded-xl object-cover shrink-0">
                    <div class="min-w-0">
                        <strong class="block text-white truncate">${item.name}</strong>
                        <span class="text-[#FDCF4D] font-bold tabular-nums">${item.price} ${btCurrency}</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 bg-white/10 px-2.5 py-1 rounded-xl shrink-0">
                    <button type="button" onclick="btUpdateQty(${item.id}, -1)" class="px-1 font-bold text-white/80 hover:text-white">-</button>
                    <span class="font-bold tabular-nums">${item.qty}</span>
                    <button type="button" onclick="btUpdateQty(${item.id}, 1)" class="px-1 font-bold text-[#FDCF4D] hover:text-white">+</button>
                </div>
            </div>
        `).join('');
    }
}

function btOpenCartModal() {
    const m = document.getElementById('btCartModal');
    if (m) {
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
}

function btCloseCartModal() {
    const m = document.getElementById('btCartModal');
    if (m) {
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
}

async function btCheckoutWhatsApp() {
    if (btCart.length === 0) return;

    const name = document.getElementById('btCartName')?.value?.trim();
    const phone = document.getElementById('btCartPhone')?.value?.trim();
    const address = document.getElementById('btCartAddress')?.value?.trim();
    const totals = btComputeTotals();

    const realItems = btCart.filter((i) => i.id < 9000);
    let serverOrder = null;

    if (realItems.length === btCart.length) {
        try {
            const res = await fetch("{{ route('sites.orders.store', $site->slug) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    items: realItems.map((i) => ({ id: i.id, qty: i.qty })),
                    customer_name: name || null,
                    customer_phone: phone || null,
                    customer_address: address || null
                })
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.success) serverOrder = data;
        } catch (e) {}
    }

    const finalTotal = serverOrder ? Number(serverOrder.total) : totals.total;
    const finalCurr = serverOrder?.currency || btCurrency;

    let msg = "مرحباً (" + btBusinessName + ")، أود تأكيد الطلب التالي:\n";
    if (serverOrder?.order_number) msg += "*رقم الطلب:* " + serverOrder.order_number + "\n";
    msg += "----------------\n";
    btCart.forEach((item) => {
        msg += "- " + item.qty + "x " + item.name + " (" + (item.price * item.qty).toFixed(0) + " " + finalCurr + ")\n";
    });
    msg += "----------------\n";
    msg += "*الإجمالي:* " + finalTotal.toFixed(0) + " " + finalCurr + "\n";
    if (name) msg += "*الاسم:* " + name + "\n";
    if (phone) msg += "*الجوال:* " + phone + "\n";
    if (address) msg += "*العنوان / الطاولة:* " + address + "\n";

    if (typeof recordWhatsappClick === 'function') recordWhatsappClick();

    if (btMerchantPhone) {
        const url = "https://api.whatsapp.com/send?phone=" + encodeURIComponent(btMerchantPhone) + "&text=" + encodeURIComponent(msg);
        window.open(url, '_blank', 'noopener,noreferrer');
    } else {
        alert('تم تجهيز طلبك بنجاح! يرجى تأكيد رقم الواتساب من إعدادات الموقع.');
    }
}
</script>
@endsection
