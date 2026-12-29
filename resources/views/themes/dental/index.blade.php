@extends('themes.layout')

@php
    $dnImg = static fn (string $file): string => asset('images/themes/dental/' . $file);
    $dn = is_array($site->custom_fields['dental'] ?? null) ? $site->custom_fields['dental'] : [];

    $brandName = $site->business_name ?: 'SMILES Dental Studio';
    $heroTitle = $site->tagline ?: 'ابتسامتك تبدأ من عناية تستحقها';
    $heroDesc = $site->hero_description ?: 'في SMILES، نقدم لك رعاية متكاملة لأسنانك تجمع بين الخبرة الطبية والتقنيات الحديثة، لنمنحك تجربة مريحة وابتسامة صحية تثق بها.';
    $heroTooth = $site->hero_image ? $site->hero_image_url : $dnImg('hero-tooth.png');

    $currencyLabel = $site->effective_commerce['currency'] ?? 'ر.س';

    $defaultDentalServices = [
        [
            'title' => 'علاج الجذور والأعصاب',
            'desc' => 'عناية دقيقة لعلاج التهابات الأعصاب والحفاظ على أسنانك الطبيعية قدر الإمكان.',
            'details' => 'نستخدم أجهزة تحديد الطول الرقمية والمجهر العلاجي لإتمام سحب العصب وتنظيف القنوات بدون ألم وفي زيارة واحدة غالباً.',
            'image' => $dnImg('service-root-canal.jpg'),
            'span' => 'lg:col-span-6',
        ],
        [
            'title' => 'تبييض الأسنان',
            'desc' => 'تخلّص من التصبغات واستمتع بابتسامة أكثر إشراقاً مع جلسات تبييض متخصصة.',
            'details' => 'جلسات تبييض بالضوء البارد آمنة على مينا الأسنان وتمنحك تفتيحاً يصل إلى 6 درجات مع جل حماية للأسنان الحساسة.',
            'image' => $dnImg('service-whitening.jpg'),
            'span' => 'lg:col-span-6',
        ],
        [
            'title' => 'طب أسنان الأطفال',
            'desc' => 'رعاية لطيفة ومناسبة للأطفال لبناء عادات صحية وابتسامات تدوم.',
            'details' => 'بيئة صديقة للطفل مع تطبيق الفلورايد الوقائي وسد الشقوق الضرسية ومتابعة بزوغ الأسنان دون خوف أو توتر.',
            'image' => $dnImg('service-pediatric.jpg'),
            'span' => 'lg:col-span-4',
        ],
        [
            'title' => 'علاج اللثة',
            'desc' => 'حافظ على صحة لثتك من خلال علاجات متخصصة تهتم بصحة الأنسجة المحيطة بالأسنان.',
            'details' => 'تنظيف عميق بالموجات فوق الصوتية، وعلاج التهابات وانحسار اللثة وتجميل اللثة بالليزر لاستعادة صحة الفم.',
            'image' => $dnImg('service-gum-care.jpg'),
            'span' => 'lg:col-span-4',
        ],
        [
            'title' => 'تقويم الأسنان',
            'desc' => 'احصل على أسنان أكثر انتظاماً وتناسقاً من خلال خطط تقويم تناسب احتياجاتك.',
            'details' => 'خيارات متعددة تشمل التقويم الشفاف غير المرئي، التقويم المعدني والسيراميك مع مسح رقمي ثلاثي الأبعاد للأسنان.',
            'image' => $dnImg('service-orthodontics.jpg'),
            'span' => 'lg:col-span-4',
        ],
    ];
    $dentalServices = $defaultDentalServices;
    if (!empty($dn['services']) && is_array($dn['services'])) {
        $dentalServices = [];
        foreach ($dn['services'] as $i => $ds) {
            $fb = $defaultDentalServices[$i % count($defaultDentalServices)];
            $dentalServices[] = [
                'title' => $ds['title'] ?? $fb['title'],
                'desc' => $ds['desc'] ?? $fb['desc'],
                'details' => $ds['details'] ?: ($ds['desc'] ?? $fb['details']),
                'image' => !empty($ds['image']) ? $site->resolveImageUrl((string) $ds['image']) : $fb['image'],
                'span' => $i < 2 ? 'lg:col-span-6' : 'lg:col-span-4',
            ];
        }
    }

    $defaultTransformations = [
        ['id' => 'restoration', 'title' => 'ترميم الأسنان', 'subtitle' => 'إصلاح الكسور واستعادة الشكل الطبيعي للسن الأمامي بحشوات تجميلية دقيقة', 'before' => $dnImg('ba-before-restoration.jpg'), 'after' => $dnImg('ba-after.jpg'), 'offset' => 'md:mt-0'],
        ['id' => 'implant', 'title' => 'زراعة سن واحد', 'subtitle' => 'تعويض السن المفقود بغرسة تيتانيوم وتاج خزفي مطابق تماماً للأسنان الطبيعية', 'before' => $dnImg('ba-before-implant.jpg'), 'after' => $dnImg('ba-after.jpg'), 'offset' => 'md:mt-16'],
        ['id' => 'whitening', 'title' => 'تبييض الأسنان', 'subtitle' => 'إزالة التصبغات العميقة واستعادة البياض الطبيعي اللامع دون حساسية', 'before' => $dnImg('ba-before-whitening.jpg'), 'after' => $dnImg('ba-after.jpg'), 'offset' => 'md:mt-0'],
        ['id' => 'aligners', 'title' => 'العلاج بالتقويم الشفاف', 'subtitle' => 'تصحيح التزاحم والاصطفاف بسلاسة وبأجهزة شفافة مريحة وغير مرئية', 'before' => $dnImg('ba-before-aligners.jpg'), 'after' => $dnImg('ba-after.jpg'), 'offset' => 'md:mt-16'],
    ];
    $transformations = $defaultTransformations;
    if (!empty($dn['transformations']) && is_array($dn['transformations'])) {
        $transformations = [];
        foreach ($dn['transformations'] as $i => $tb) {
            $fb = $defaultTransformations[$i % count($defaultTransformations)];
            $transformations[] = [
                'id' => 'ba_' . $i,
                'title' => $tb['title'] ?? $fb['title'],
                'subtitle' => $tb['subtitle'] ?? $fb['subtitle'],
                'before' => !empty($tb['before']) ? $site->resolveImageUrl((string) $tb['before']) : $fb['before'],
                'after' => !empty($tb['after']) ? $site->resolveImageUrl((string) $tb['after']) : $fb['after'],
                'offset' => $i % 2 === 1 ? 'md:mt-16' : 'md:mt-0',
            ];
        }
    }

    $defaultDoctors = [
        ['name' => 'د. أحمد الشاذلي', 'role' => 'استشاري تجميل وزراعة الأسنان', 'bio' => 'متخصص في تجميل الابتسامة وزراعة الأسنان، مع اهتمام بتحقيق نتائج طبيعية تتناسب مع ملامح كل مريض.', 'image' => $dnImg('doctor-ahmed.jpg')],
        ['name' => 'د. سارة محمود', 'role' => 'أخصائية تقويم الأسنان', 'bio' => 'تهتم بتصحيح اصطفاف الأسنان وتحسين تناسق الابتسامة باستخدام حلول التقويم التقليدي والشفاف.', 'image' => $dnImg('doctor-sara.jpg')],
        ['name' => 'د. مريم خالد', 'role' => 'أخصائية طب أسنان الأطفال', 'bio' => 'تهتم بصحة أسنان الأطفال وتقديم رعاية لطيفة تساعدهم على الشعور بالراحة والثقة أثناء العلاج.', 'image' => $dnImg('doctor-mariam.jpg')],
        ['name' => 'د. عمر فؤاد', 'role' => 'أخصائي علاج الجذور والأعصاب', 'bio' => 'متخصص في علاج جذور الأسنان والحفاظ على الأسنان الطبيعية من خلال إجراءات علاجية دقيقة.', 'image' => $dnImg('doctor-omar.jpg')],
    ];
    $doctors = $defaultDoctors;
    if (!empty($dn['doctors']) && is_array($dn['doctors'])) {
        $doctors = [];
        foreach ($dn['doctors'] as $i => $dc) {
            $fb = $defaultDoctors[$i % count($defaultDoctors)];
            $doctors[] = [
                'name' => $dc['name'] ?? $fb['name'],
                'role' => $dc['role'] ?? $fb['role'],
                'bio' => $dc['bio'] ?? $fb['bio'],
                'image' => !empty($dc['image']) ? $site->resolveImageUrl((string) $dc['image']) : $fb['image'],
            ];
        }
    }

    $hasProducts = $site->availableProducts->count() > 0;
    $defaultPackages = [
        ['name' => 'الرعاية الأساسية', 'subtitle' => 'للمرضى الراغبين في العناية الدورية.', 'price' => '99', 'unit' => $currencyLabel, 'period' => 'لكل زيارة', 'icon' => 'shield', 'features' => ['فحص أسنان دوري', 'تنظيف احترافي', 'فحصان دوريان سنوياً', 'تنظيف احترافي سنوي', 'أشعة سينية (عند الحاجة)', 'خصم إضافي بنسبة 10%']],
        ['name' => 'الرعاية المتقدمة', 'subtitle' => 'لمن يرغبون في الجمع بين العناية التجميلية والعلاجية.', 'price' => '249', 'unit' => $currencyLabel, 'period' => 'لكل زيارة', 'icon' => 'flame', 'features' => ['كل ما تتضمنه الباقة الأساسية', 'تنظيفان احترافيان سنوياً', 'فحصان دوريان سنوياً', 'خصم 20% على خدمات الأسنان', 'أشعة سينية (عند الحاجة)', 'خصم إضافي بنسبة 10%']],
        ['name' => 'ابتسامة مميزة', 'subtitle' => 'للمرضى الراغبين في العناية الشاملة والتجميل المتكامل.', 'price' => '499', 'unit' => $currencyLabel, 'period' => 'لكل زيارة', 'icon' => 'gem', 'features' => ['فحص أسنان دوري شامل', 'جلسة تبييض احترافية', 'فحصان دوريان سنوياً', 'تصميم ابتسامة رقمي ثلاثي الأبعاد', 'أشعة بانوراما ومقطعية', 'أولوية المواعيد وخصم 20%']],
    ];
    if (!empty($dn['packages']) && is_array($dn['packages'])) {
        $iconsCycle = ['shield', 'flame', 'gem'];
        $defaultPackages = [];
        foreach ($dn['packages'] as $i => $pk) {
            $defaultPackages[] = [
                'name' => $pk['name'] ?? '',
                'subtitle' => $pk['subtitle'] ?? '',
                'price' => $pk['price'] ?? '0',
                'unit' => $pk['unit'] ?? $currencyLabel,
                'period' => $pk['period'] ?? 'لكل زيارة',
                'icon' => $iconsCycle[$i % 3],
                'features' => is_array($pk['features'] ?? null) ? $pk['features'] : [],
            ];
        }
    }

    $defaultTestimonials = [
        [
            'name' => 'ساره محمد',
            'role' => 'فحص دوري',
            'rating' => 5,
            'quote' => 'وجدت أخيراً عيادة أسنان يمكنني الوثوق بها. فريق العمل رائع، والعيادة تبدو عصرية ونظيفة ومرحّبة.',
            'avatar' => $dnImg('patient-sara.jpg'),
        ],
        [
            'name' => 'محمد فهد',
            'role' => 'زراعة الأسنان',
            'rating' => 5,
            'quote' => 'كانوا محترفين وودودين ويولون اهتماماً بالغاً. شرحوا لي كل خطوة، وجعلوا زيارتي لطبيب الأسنان مريحة تماماً وخالية من التوتر.',
            'avatar' => $dnImg('patient-mohammed.jpg'),
        ],
        [
            'name' => 'ساره محمد',
            'role' => 'تبييض الأسنان',
            'rating' => 5,
            'quote' => 'منذ لحظة وصولي، جعلني الفريق بأكمله أشعر بالراحة. سارت جلسة العلاج بسلاسة، وكانت النتائج أفضل مما توقعت.',
            'avatar' => $dnImg('patient-sara.jpg'),
        ],
        [
            'name' => 'نورة العبدالله',
            'role' => 'تقويم شفاف',
            'rating' => 5,
            'quote' => 'المتابعة الدقيقة والتصوير الرقمي قبل بدء التقويم أعطياني ثقة كبيرة، والنتيجة كانت رائعة ومريحة جداً.',
            'avatar' => $dnImg('patient-sara.jpg'),
        ],
    ];
    $testimonials = !empty($site->testimonials) ? $site->testimonials : $defaultTestimonials;

    $defaultFaqs = [
        ['q' => 'س: كم مرة ينبغي أن أزور طبيب الأسنان؟', 'a' => 'ننصح بزيارة طبيب الأسنان كل 6 أشهر لإجراء الفحص الدوري والتنظيف الاحترافي، مما يساعد على اكتشاف أي تسوس أو التهاب لثة في مراحله المبكرة قبل تفاقمه.'],
        ['q' => 'س: هل تقبلون التأمين أو توفرون خططًا للدفع؟', 'a' => 'نعم، نتعامل مع أبرز شركات التأمين الطبي ونوفر خطط تقسيط ميسّرة وباقات شفافة بدون رسوم خفية لعلاجات التقويم والزراعة والتجميل.'],
        ['q' => 'س: أشعر بالتوتر عند زيارة طبيب الأسنان. هل يمكنكم مساعدتي؟', 'a' => 'بالتأكيد! نهجنا يضع راحتك أولاً؛ نستخدم التخدير الموضعي اللطيف وتقنيات العلاج الهادئة ونشرح لك كل خطوة قبل البدء لتمر جلستك دون أي قلق.'],
        ['q' => 'س: ما العلاجات التي تقدمونها؟', 'a' => 'نقدم منظومة متكاملة تشمل علاج الجذور والأعصاب، تبييض وتجميل الأسنان، تقويم الأسنان الشفاف والمعدني، زراعة الأسنان، علاج اللثة، وطب أسنان الأطفال.'],
        ['q' => 'س: هل تستقبلون مرضى جددًا؟', 'a' => 'نعم، نرحب دائماً بالمرضى الجدد والعائلات. يمكنك حجز استشارتك الأولى بسهولة عبر النموذج أدناه أو عبر واتساب خلال ثوانٍ.'],
    ];
    $faqs = !empty($site->custom_fields['faqs'])
        ? array_map(fn ($f) => ['q' => $f['question'] ?? '', 'a' => $f['answer'] ?? ''], $site->custom_fields['faqs'])
        : $defaultFaqs;

    $defaultArticles = [
        ['tag' => 'تقويم الأسنان', 'read_time' => 'قراءة لمدة ٥ دقائق', 'title' => 'قشور الأسنان أم الترابط التجميلي: كيف تختار تحسين ابتسامتك المناسب؟', 'image' => $dnImg('blog-1.jpg'), 'body' => 'يعتمد الاختيار بين قشور الخزف (الفينير) والترابط التجميلي على حالة مينا الأسنان، والنتيجة المطلوبة، والمدة الزمنية.'],
        ['tag' => 'الوقاية والعناية', 'read_time' => 'قراءة لمدة ٤ دقائق', 'title' => 'دليلك اليومي للحفاظ على بياض الأسنان بعد جلسات التبييض الاحترافية', 'image' => $dnImg('blog-2.jpg'), 'body' => 'خلال أول 48 ساعة بعد جلسة التبييض تكون مسام المينا أكثر حساسية للتصبغات. تجنب القهوة والشاي والمشروبات الداكنة.'],
        ['tag' => 'زراعة الأسنان', 'read_time' => 'قراءة لمدة ٦ دقائق', 'title' => 'كل ما تحتاج معرفته عن زراعة السن الواحد وخطوات التعافي السريع', 'image' => $dnImg('blog-3.jpg'), 'body' => 'تُعد زراعة الأسنان الحل الأقرب للسن الطبيعي من حيث الشكل والوظيفة وحماية عظم الفك بفضل التصوير ثلاثي الأبعاد الموجه.'],
        ['tag' => 'طب الأطفال', 'read_time' => 'قراءة لمدة ٣ دقائق', 'title' => 'متى يجب أن تكون الزيارة الأولى لطفلك لطبيب الأسنان وكيف تهيئه لها؟', 'image' => $dnImg('blog-4.jpg'), 'body' => 'ينصح أطباء أسنان الأطفال بالزيارة الأولى عند ظهور أول سن لبني أو بلوغ العام الأول لبناء تجربة إيجابية خالية من الخوف.'],
    ];
    $articles = $defaultArticles;
    if (!empty($dn['articles']) && is_array($dn['articles'])) {
        $articles = [];
        foreach ($dn['articles'] as $i => $ar) {
            $fb = $defaultArticles[$i % count($defaultArticles)];
            $articles[] = [
                'tag' => $ar['tag'] ?? $fb['tag'],
                'read_time' => $ar['read_time'] ?? $fb['read_time'],
                'title' => $ar['title'] ?? $fb['title'],
                'body' => $ar['body'] ?? $fb['body'],
                'image' => !empty($ar['image']) ? $site->resolveImageUrl((string) $ar['image']) : $fb['image'],
            ];
        }
    }
    $ctaBannerData = $site->effective_cta;
    $ctaHeartImg = !empty($dn['cta_heart_image']) ? $site->resolveImageUrl((string) $dn['cta_heart_image']) : $dnImg('cta-heart-hands.jpg');
    $footerWordmark = trim((string) ($dn['footer_wordmark'] ?? '')) ?: 'DENTAL STUDIO';
@endphp

@section('styles')
<style>
    :root {
        --dn-blue: #1565F5;
        --dn-blue-deep: #0F5ECC;
        --dn-blue-soft: #EAF1FE;
        --dn-ice: #F7FBFF;
        --dn-navy: #041A46;
        --dn-ink: #0F172A;
        --dn-muted: #5D6279;
        --gallery-bg: #F7FBFF;
        --gallery-card: #FFFFFF;
        --gallery-text: #0F172A;
        --gallery-muted: #5D6279;
        --gallery-border: #E2E8F0;
    }

    body {
        background-color: #FFFFFF;
        color: var(--dn-ink);
        overflow-x: hidden;
    }

    .dn-hero-bg {
        background: linear-gradient(180deg, #0F5ECC 0%, #2678E8 45%, #8BB8FF 78%, #FFFFFF 100%);
    }

    /* Floating 3D Tooth Animation */
    @keyframes dnToothFloat {
        0%, 100% { transform: translateY(0px) scale(1); }
        50% { transform: translateY(-14px) scale(1.012); }
    }
    .dn-tooth-float {
        animation: dnToothFloat 5.5s ease-in-out infinite;
        filter: drop-shadow(0 28px 65px rgba(15, 23, 42, 0.22));
    }

    /* Pill CTA Button Micro-Interaction (Arrow Circle Slide & Lift) */
    .dn-pill-btn {
        transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 280ms ease-out, background-color 250ms ease, color 250ms ease;
    }
    .dn-pill-btn:hover {
        transform: translateY(-2px);
    }
    .dn-pill-icon {
        transition: transform 300ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .dn-pill-btn:hover .dn-pill-icon {
        transform: scale(1.08) rotate(-12deg);
    }
    .dn-pill-btn:hover .dn-plus-icon {
        transform: scale(1.08) rotate(90deg);
    }

    /* Service Frosted Card Hover */
    .dn-service-card {
        transition: transform 350ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 350ms ease-out;
    }
    .dn-service-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 28px 56px -22px rgba(21, 101, 245, 0.32);
    }
    .dn-service-card img {
        transition: transform 550ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .dn-service-card:hover img {
        transform: scale(1.05);
    }
    .dn-service-glass {
        background: rgba(255, 255, 255, 0.20);
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        transition: background-color 300ms ease, transform 300ms ease;
    }
    .dn-service-card:hover .dn-service-glass {
        background: rgba(255, 255, 255, 0.30);
    }

    /* Smooth FAQ Grid Accordion */
    .dn-faq-body {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows 320ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .dn-faq-item[data-open="true"] .dn-faq-body {
        grid-template-rows: 1fr;
    }
    .dn-faq-plus {
        transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .dn-faq-item[data-open="true"] .dn-faq-plus {
        transform: rotate(45deg);
    }

    /* Scroll Reveal */
    .dn-reveal {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 600ms ease-out, transform 600ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .dn-reveal.is-revealed {
        opacity: 1;
        transform: translateY(0);
    }

    /* Before / After Draggable Slider */
    .dn-ba-slider {
        touch-action: pan-y;
        user-select: none;
        -webkit-user-select: none;
    }

    @media (prefers-reduced-motion: reduce) {
        .dn-tooth-float { animation: none !important; }
        .dn-reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
        * { scroll-behavior: auto !important; }
    }
</style>
@endsection

@section('content')
<div id="top" class="min-h-screen flex flex-col bg-white text-[#0F172A]">

    <!-- 01 — Floating Glass Pill Navbar -->
    <div class="sticky top-3 z-40 px-3 sm:px-6 lg:px-10 -mb-20 pointer-events-none">
        <header class="pointer-events-auto max-w-[1540px] mx-auto bg-white/95 backdrop-blur-md rounded-full px-4 sm:px-6 py-2.5 shadow-[0_12px_32px_-10px_rgba(15,23,42,0.18),0_1px_2px_rgba(15,23,42,0.06)] border border-slate-100 flex items-center justify-between gap-3">
            <!-- Brand (Right in RTL) -->
            <a href="#top" class="flex items-center gap-2.5 shrink-0 min-w-0">
                @if($site->logo)
                    <img src="{{ $site->logo_url }}" alt="{{ $brandName }}" class="h-9 w-auto object-contain rounded-lg">
                @endif
                <div class="text-center leading-tight">
                    <span class="block font-extrabold text-base sm:text-lg tracking-[0.08em] text-[#1565F5] uppercase truncate max-w-[170px] sm:max-w-[230px]">{{ $site->business_name ?: 'SMILES' }}</span>
                    <span class="block font-semibold text-[9px] sm:text-[10px] tracking-[0.18em] text-[#0F172A] uppercase">D E N T A L  S T U D I O</span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden xl:flex items-center gap-6 text-sm font-semibold text-[#0F172A]" aria-label="التنقل الرئيسي">
                <a href="#top" class="text-[#1565F5] font-bold">الرئيسية</a>
                <a href="#about" class="hover:text-[#1565F5] transition-colors">من نحن</a>
                <a href="#services" class="hover:text-[#1565F5] transition-colors">الخدمات</a>
                <a href="#transformations" class="hover:text-[#1565F5] transition-colors">التحولات</a>
                <a href="#team" class="hover:text-[#1565F5] transition-colors">فريقنا</a>
                <a href="#pricing" class="hover:text-[#1565F5] transition-colors">الأسعار</a>
                <a href="#blog" class="hover:text-[#1565F5] transition-colors">المدونة</a>
                <a href="#testimonials" class="hover:text-[#1565F5] transition-colors">آراء المرضى</a>
                <a href="#faq" class="hover:text-[#1565F5] transition-colors">الأسئلة الشائعة</a>
            </nav>

            <!-- Left CTA Pill + Mobile Toggle -->
            <div class="flex items-center gap-2 shrink-0">
                <a href="#reservation" class="dn-pill-btn inline-flex items-center gap-2.5 bg-[#1565F5] hover:bg-[#0F5ECC] text-white font-bold text-xs sm:text-sm pr-4 sm:pr-6 pl-1.5 py-1.5 rounded-full shadow-md">
                    <span>احجز موعدًا</span>
                    <span class="dn-pill-icon w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white text-[#1565F5] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </a>

                <button type="button" onclick="dnToggleMobileMenu()" aria-label="القائمة" id="dnMenuBtn"
                        class="xl:hidden w-10 h-10 rounded-full bg-[#EAF1FE] text-[#1565F5] flex items-center justify-center">
                    <i class="fa-solid fa-bars text-sm" id="dnMenuIcon"></i>
                </button>
            </div>
        </header>

        <!-- Mobile Drawer -->
        <div id="dnMobileDrawer" class="pointer-events-auto hidden xl:hidden max-w-[1540px] mx-auto mt-2 bg-white/98 backdrop-blur-xl rounded-3xl p-4 shadow-2xl border border-slate-200 space-y-3">
            <div class="grid grid-cols-2 gap-2 text-xs sm:text-sm font-bold text-[#0F172A]">
                <a href="#top" onclick="dnCloseMobileMenu()" class="px-3 py-2.5 rounded-xl bg-[#EAF1FE] text-[#1565F5]">الرئيسية</a>
                <a href="#about" onclick="dnCloseMobileMenu()" class="px-3 py-2.5 rounded-xl hover:bg-slate-50">من نحن</a>
                <a href="#services" onclick="dnCloseMobileMenu()" class="px-3 py-2.5 rounded-xl hover:bg-slate-50">الخدمات</a>
                <a href="#transformations" onclick="dnCloseMobileMenu()" class="px-3 py-2.5 rounded-xl hover:bg-slate-50">التحولات قبل/بعد</a>
                <a href="#team" onclick="dnCloseMobileMenu()" class="px-3 py-2.5 rounded-xl hover:bg-slate-50">فريقنا الطبي</a>
                <a href="#pricing" onclick="dnCloseMobileMenu()" class="px-3 py-2.5 rounded-xl hover:bg-slate-50">الباقات والأسعار</a>
                <a href="#blog" onclick="dnCloseMobileMenu()" class="px-3 py-2.5 rounded-xl hover:bg-slate-50">المدونة</a>
                <a href="#faq" onclick="dnCloseMobileMenu()" class="px-3 py-2.5 rounded-xl hover:bg-slate-50">الأسئلة الشائعة</a>
            </div>
        </div>
    </div>

    <!-- 02 — Hero Section -->
    <section id="hero" class="dn-hero-bg pt-32 sm:pt-40 lg:pt-44 pb-6 sm:pb-12 text-white relative overflow-hidden">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 text-center space-y-6 sm:space-y-8 relative z-10">
            @if($site->hero_badge)
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-xs border border-white/25 text-white text-xs sm:text-sm font-bold">
                    <i class="fa-solid fa-tooth text-xs"></i>
                    <span>{{ $site->hero_badge }}</span>
                </span>
            @endif

            <h1 class="text-4xl sm:text-6xl lg:text-[84px] xl:text-[98px] font-bold text-white leading-[1.15] tracking-tight max-w-5xl mx-auto">
                {{ $heroTitle }}
            </h1>

            <p class="text-base sm:text-xl lg:text-2xl text-white/95 leading-relaxed max-w-3xl mx-auto font-normal">
                {{ $heroDesc }}
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                <!-- Primary White Pill CTA -->
                <a href="#reservation" class="dn-pill-btn inline-flex items-center gap-3 bg-white hover:bg-slate-50 text-[#1868D4] font-bold text-sm sm:text-base pr-6 sm:pr-8 pl-1.5 py-1.5 rounded-full shadow-xl">
                    <span>احجز استشارة</span>
                    <span class="dn-pill-icon w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </a>

                <!-- Secondary Outlined White Pill -->
                <a href="#services" class="dn-pill-btn inline-flex items-center gap-3 bg-white/10 hover:bg-white/20 border border-white text-white font-bold text-sm sm:text-base pr-6 sm:pr-7 pl-1.5 py-1.5 rounded-full backdrop-blur-xs">
                    <span>اكتشف خدماتنا</span>
                    <span class="dn-pill-icon w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white text-[#2677E2] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </a>
            </div>

            <!-- 3D Floating Glossy Tooth -->
            <div class="pt-4 sm:pt-8 max-w-[780px] mx-auto">
                <img src="{{ $heroTooth }}"
                     alt="{{ $brandName }}"
                     class="dn-tooth-float w-full max-w-[540px] sm:max-w-[680px] mx-auto h-auto object-contain select-none">
            </div>
        </div>
    </section>

    <!-- 03 — About Us + Animated Stats -->
    @if($site->isSectionVisible('about', true))
    <section id="about" class="py-8 sm:py-14 px-3 sm:px-6 lg:px-10 bg-white">
        <div class="dn-reveal max-w-[1540px] mx-auto bg-[#F7FBFF] rounded-[40px] sm:rounded-[64px] lg:rounded-[84px] px-5 sm:px-12 lg:px-20 py-14 sm:py-20 space-y-12 sm:space-y-16">
            <div class="text-center space-y-6 max-w-3xl mx-auto">
                <span class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#EAF1FE] text-[#1565F5] text-sm sm:text-base font-bold">
                    من نحن
                </span>

                <div class="space-y-1">
                    <h2 class="text-3xl sm:text-4xl lg:text-[48px] font-bold text-[#0F172A] leading-tight">
                        {{ $site->about_title ?: 'أكثر من 15 عامًا من الخبرة،' }}
                    </h2>
                    <p class="text-2xl sm:text-4xl lg:text-[44px] font-normal text-[#0F172A] leading-tight">
                        مع نهج يضع المريض أولًا
                    </p>
                </div>

                <p class="text-sm sm:text-lg text-[#64748B] leading-relaxed">
                    {{ $site->about_text ?: 'يقدم فريقنا الخبرة والاهتمام بالتفاصيل ونهجًا يضع المريض أولًا في كل موعد.' }}
                </p>

                <div class="pt-2">
                    <a href="#team" class="dn-pill-btn inline-flex items-center gap-3 border border-[#1565F5] bg-white hover:bg-[#EAF1FE] text-[#1565F5] font-bold text-sm sm:text-base pr-6 pl-1.5 py-1.5 rounded-full">
                        <span>تعرف علي اطباء الاسنان لدينا</span>
                        <span class="dn-plus-icon w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0 transition-transform duration-300">
                            <i class="fa-solid fa-plus text-xs"></i>
                        </span>
                    </a>
                </div>
            </div>

            <!-- 4-Column Top-Bordered Stats with Count-Up -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 text-right">
                <div class="border-t border-[#E2E8F0] pt-5 space-y-3">
                    <div class="text-4xl sm:text-5xl font-bold text-[#1565F5] tabular-nums dn-counter" data-target="15" data-prefix="+">+15</div>
                    <h3 class="text-base font-bold text-[#0F172A]">سنوات من الخبرة</h3>
                    <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">يقدم فريقنا الخبرة والاهتمام بالتفاصيل ونهجًا يضع المريض أولًا في كل موعد.</p>
                </div>
                <div class="border-t border-[#E2E8F0] pt-5 space-y-3">
                    <div class="text-4xl sm:text-5xl font-bold text-[#1565F5] tabular-nums dn-counter" data-target="6">6</div>
                    <h3 class="text-base font-bold text-[#0F172A]">متخصصو طب الأسنان</h3>
                    <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">أطباء الأسنان وطاقم الدعم الذين يجعلون كل زيارة تجربة شخصية.</p>
                </div>
                <div class="border-t border-[#E2E8F0] pt-5 space-y-3">
                    <div class="text-4xl sm:text-5xl font-bold text-[#1565F5] tabular-nums dn-counter" data-target="3">3</div>
                    <h3 class="text-base font-bold text-[#0F172A]">خطوات زيارتك</h3>
                    <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">رعاية وقائية وترميمية وتجميلية وتقويمية وجراحية.</p>
                </div>
                <div class="border-t border-[#E2E8F0] pt-5 space-y-3">
                    <div class="text-4xl sm:text-5xl font-bold text-[#1565F5] tabular-nums dn-counter" data-target="5">5</div>
                    <h3 class="text-base font-bold text-[#0F172A]">الخدمات الأساسية</h3>
                    <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">إجراءات واضحة من أول استفسار حتى الرعاية اللاحقة.</p>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 04 — Services Bento Grid with Frosted Glass Cards -->
    @if($site->isSectionVisible('services', true))
    <section id="services" class="py-16 sm:py-24 bg-white">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-12 space-y-12 sm:space-y-14">
            <div class="dn-reveal space-y-10 text-center">
                <span class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#EAF1FE] text-[#1565F5] text-sm sm:text-base font-bold">
                    {{ ($dn['services_badge'] ?? null) ?: 'خدماتنا' }}
                </span>

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 text-right">
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-medium text-[#1A2150] leading-tight max-w-lg">
                        {{ ($dn['services_title'] ?? null) ?: 'رعاية متكاملة في كل مرحلة من مراحل الحياة' }}
                    </h2>
                    <p class="text-sm sm:text-lg text-[#5D6279] leading-relaxed max-w-md">
                        {{ ($dn['services_subtitle'] ?? null) ?: 'اكتشف خدمات رعاية صحية عملية مصممة لتلبية احتياجاتك اليومية واحتياجات أسرتك ودعم عافيتك على المدى الطويل.' }}
                    </p>
                </div>
            </div>

            <!-- 2 + 3 Photo Bento Grid -->
            <div class="dn-reveal grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">
                @foreach($dentalServices as $sIdx => $srv)
                    <article onclick="dnOpenServiceModal({{ $sIdx }})"
                             class="dn-service-card {{ $srv['span'] }} relative rounded-[28px] overflow-hidden h-[360px] sm:h-[430px] lg:h-[460px] bg-slate-900 cursor-pointer group">
                        <img src="{{ $srv['image'] }}" alt="{{ $srv['title'] }}" loading="lazy" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-[#1565F5]/45 pointer-events-none"></div>

                        <!-- Bottom Frosted Glass Pill Card -->
                        <div class="dn-service-glass absolute bottom-4 inset-x-4 rounded-[20px] p-4 sm:p-5 border border-white/25 text-white text-right space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-lg sm:text-xl font-bold">{{ $srv['title'] }}</h3>
                                <span class="w-9 h-9 rounded-full bg-[#2677E2] text-white flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:rotate-90">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </span>
                            </div>
                            <p class="text-xs sm:text-sm text-white/90 leading-relaxed line-clamp-2">{{ $srv['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="text-center pt-2">
                <a href="#reservation" class="dn-pill-btn inline-flex items-center gap-3 border border-[#1565F5] bg-white hover:bg-[#EAF1FE] text-[#1565F5] font-bold text-sm sm:text-base pr-6 pl-1.5 py-1.5 rounded-full">
                    <span>تعرف علي جميع الخدمات لدينا</span>
                    <span class="dn-plus-icon w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0 transition-transform duration-300">
                        <i class="fa-solid fa-plus text-xs"></i>
                    </span>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- 05 — Before & After Smile Transformations (Interactive DRAG Smart Animate) -->
    <section id="transformations" class="py-16 sm:py-24 bg-white">
        <div class="max-w-[1340px] mx-auto px-4 sm:px-8 lg:px-12 space-y-12 sm:space-y-16">
            <div class="dn-reveal text-center space-y-5 max-w-2xl mx-auto">
                <span class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#EAF1FE] text-[#1565F5] text-sm sm:text-base font-bold">
                    {{ ($dn['ba_badge'] ?? null) ?: 'رحلة ابتسامتك نحو الأفضل' }}
                </span>
                <p class="text-base sm:text-xl text-[#0F172A] leading-relaxed">
                    {{ ($dn['ba_subtitle'] ?? null) ?: 'شاهد الفرق في ابتسامات حقيقية، وتعرّف على نتائج العلاجات التي تجمع بين العناية الدقيقة والاهتمام بأدق التفاصيل — اسحب المؤشر للمقارنة.' }}
                </p>
            </div>

            <!-- Staggered 2-Column Editorial Before/After Sliders -->
            <div class="dn-reveal grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16 items-start">
                @foreach($transformations as $ba)
                    <div class="{{ $ba['offset'] }} space-y-4">
                        <div class="dn-ba-slider relative aspect-[517/414] w-full rounded-[28px] overflow-hidden shadow-[0_18px_42px_-20px_rgba(15,23,42,0.22)] bg-slate-100 cursor-ew-resize"
                             data-ba-slider
                             dir="ltr">
                            <!-- Base Layer: AFTER Image -->
                            <img src="{{ $ba['after'] }}" alt="بعد {{ $ba['title'] }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover pointer-events-none select-none">

                            <!-- Clipped Layer: BEFORE Image -->
                            <div class="dn-ba-before absolute inset-0 overflow-hidden pointer-events-none" style="clip-path: inset(0 50% 0 0);">
                                <img src="{{ $ba['before'] }}" alt="قبل {{ $ba['title'] }}" loading="lazy" class="w-full h-full object-cover select-none">
                            </div>

                            <!-- Micro Labels -->
                            <span class="absolute top-3.5 left-3.5 z-10 px-3 py-1 rounded-full bg-black/50 backdrop-blur-xs text-white text-[11px] font-bold pointer-events-none">قبل</span>
                            <span class="absolute top-3.5 right-3.5 z-10 px-3 py-1 rounded-full bg-[#1565F5]/85 backdrop-blur-xs text-white text-[11px] font-bold pointer-events-none">بعد</span>

                            <!-- Vertical White Divider & Circular Drag Handle -->
                            <div class="dn-ba-handle absolute top-0 bottom-0 z-20 w-0.5 bg-white shadow-md pointer-events-none" style="left: 50%;">
                                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white text-[#0F172A] shadow-xl flex items-center justify-center border border-slate-200">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l-6-6 6-6"/><path d="M15 6l6 6-6 6"/></svg>
                                </div>
                            </div>

                            <!-- Accessible Range Control Overlay -->
                            <input type="range" min="5" max="95" value="50"
                                   aria-label="مقارنة قبل وبعد - {{ $ba['title'] }}"
                                   class="dn-ba-range absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-30">
                        </div>

                        <div class="text-right space-y-1 px-1">
                            <h3 class="text-2xl sm:text-[32px] font-bold text-[#0F172A]">{{ $ba['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-[#64748B]">{{ $ba['subtitle'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 06 — Doctors Team -->
    <section id="team" class="py-16 sm:py-24 bg-white">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-12 space-y-12 sm:space-y-14">
            <div class="dn-reveal text-center space-y-5 max-w-2xl mx-auto">
                <span class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#EAF1FE] text-[#1565F5] text-sm sm:text-base font-bold">
                    {{ ($dn['doctors_badge'] ?? null) ?: 'أطباء يصنعون الفرق' }}
                </span>
                <p class="text-sm sm:text-lg text-[#0F172A] leading-relaxed">
                    {{ ($dn['doctors_subtitle'] ?? null) ?: 'يجمع فريقنا بين الخبرة الطبية والاهتمام بأدق التفاصيل، لنقدم لك رعاية متخصصة وتجربة علاجية تشعرك بالثقة والراحة في كل خطوة.' }}
                </p>
            </div>

            <div class="dn-reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
                @foreach($doctors as $doc)
                    <article class="group text-right space-y-4">
                        <div class="rounded-[24px] overflow-hidden aspect-[4/4.2] bg-[#F1F5F9] shadow-sm">
                            <img src="{{ $doc['image'] }}" alt="{{ $doc['name'] }}" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="space-y-1.5">
                            <h3 class="text-xl font-bold text-[#0F172A]">{{ $doc['name'] }}</h3>
                            <span class="block text-xs sm:text-sm font-semibold text-[#1565F5]">{{ $doc['role'] }}</span>
                            <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">{{ $doc['bio'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="text-center pt-2">
                <a href="#reservation" class="dn-pill-btn inline-flex items-center gap-3 border border-[#1565F5] bg-white hover:bg-[#EAF1FE] text-[#1565F5] font-bold text-sm sm:text-base pr-6 pl-1.5 py-1.5 rounded-full">
                    <span>تعرف علي اطباء الاسنان لدينا</span>
                    <span class="dn-plus-icon w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0 transition-transform duration-300">
                        <i class="fa-solid fa-plus text-xs"></i>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- 07 — Sticky Stacking Pricing Packages (STICKY_SCROLLS from Figma) -->
    <section id="pricing" class="py-8 sm:py-14 px-3 sm:px-6 lg:px-10 bg-white">
        <div class="max-w-[1540px] mx-auto bg-[#F7FBFF] rounded-[40px] sm:rounded-[64px] lg:rounded-[84px] px-5 sm:px-10 lg:px-16 py-14 sm:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <!-- Right Sticky Header Column (RTL) -->
                <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-5 text-right">
                    <span class="text-sm sm:text-base font-bold text-[#1565F5] block">{{ ($dn['pricing_badge'] ?? null) ?: 'الباقات والأسعار' }}</span>
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-bold text-[#0F172A] leading-tight">
                        {{ ($dn['pricing_title'] ?? null) ?: 'رعاية أسنان ميسورة التكلفة لكل ابتسامة' }}
                    </h2>
                    <p class="text-sm sm:text-base text-[#64748B] leading-relaxed">
                        {{ ($dn['pricing_subtitle'] ?? null) ?: 'أسعار شفافة بلا تكاليف خفية، علاج عالي الجودة يناسب ميزانيتك ويمنحك أفضل عناية وقائية وتجميلية.' }}
                    </p>
                </div>

                <!-- Left Sticky Stacking Package Deck -->
                <div class="lg:col-span-7 space-y-6">
                    @if($hasProducts)
                        @foreach($site->availableProducts as $pIdx => $prod)
                            <article class="lg:sticky bg-white rounded-[28px] p-6 sm:p-8 shadow-[0_18px_40px_-22px_rgba(15,23,42,0.14)] border border-slate-100 grid grid-cols-1 sm:grid-cols-12 gap-6 items-center"
                                     style="top: {{ 100 + ($pIdx * 18) }}px;">
                                <div class="sm:col-span-6 space-y-4 text-right">
                                    <div class="w-10 h-10 rounded-full bg-[#EAF1FE] text-[#1565F5] flex items-center justify-center">
                                        <i class="fa-solid fa-tooth text-sm"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-2xl font-bold text-[#0F172A]">{{ $prod->name }}</h3>
                                        @if($prod->description)
                                            <p class="text-xs sm:text-sm text-[#64748B] mt-1">{{ $prod->description }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-2xl sm:text-3xl font-extrabold text-[#1565F5] tabular-nums">{{ number_format((float) $prod->effective_price, 0) }} {{ $currencyLabel }}</span>
                                        @if($prod->has_discount)
                                            <span class="text-sm text-slate-400 line-through tabular-nums">{{ number_format((float) $prod->price, 0) }}</span>
                                        @endif
                                    </div>
                                    <button type="button" onclick="dnSelectPackage('{{ addslashes($prod->name) }}')"
                                            class="dn-pill-btn inline-flex items-center gap-3 border border-[#1565F5] text-[#1565F5] hover:bg-[#EAF1FE] font-bold text-sm pr-5 pl-1.5 py-1.5 rounded-full cursor-pointer">
                                        <span>ابدأ الآن</span>
                                        <span class="dn-plus-icon w-8 h-8 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-plus text-[11px]"></i>
                                        </span>
                                    </button>
                                </div>
                                <div class="sm:col-span-6 bg-[#EAF1FE] rounded-2xl p-5 space-y-2.5 text-right">
                                    <span class="block text-sm font-bold text-[#0F172A] mb-2">تفاصيل الباقة</span>
                                    <div class="aspect-[16/10] rounded-xl overflow-hidden bg-white">
                                        <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" loading="lazy" class="w-full h-full object-cover">
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    @else
                        @foreach($defaultPackages as $pIdx => $pkg)
                            <article class="lg:sticky bg-white rounded-[28px] p-6 sm:p-8 shadow-[0_18px_40px_-22px_rgba(15,23,42,0.14)] border border-slate-100 grid grid-cols-1 sm:grid-cols-12 gap-6 items-center"
                                     style="top: {{ 100 + ($pIdx * 20) }}px;">
                                <div class="sm:col-span-6 space-y-4 text-right">
                                    <div class="w-10 h-10 rounded-full bg-[#EAF1FE] text-[#1565F5] flex items-center justify-center">
                                        @if($pkg['icon'] === 'shield')
                                            <i class="fa-solid fa-shield-heart text-sm"></i>
                                        @elseif($pkg['icon'] === 'flame')
                                            <i class="fa-solid fa-sparkles text-sm"></i>
                                        @else
                                            <i class="fa-regular fa-gem text-sm"></i>
                                        @endif
                                    </div>

                                    <div class="space-y-1">
                                        <h3 class="text-2xl font-bold text-[#0F172A]">{{ $pkg['name'] }}</h3>
                                        <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">{{ $pkg['subtitle'] }}</p>
                                    </div>

                                    <div class="flex items-baseline gap-2 pt-1">
                                        <span class="text-2xl sm:text-3xl font-extrabold text-[#1565F5] tabular-nums">{{ $pkg['price'] }} {{ $pkg['unit'] }}</span>
                                        <span class="text-xs text-[#64748B]">{{ $pkg['period'] }}</span>
                                    </div>

                                    <button type="button" onclick="dnSelectPackage('{{ addslashes($pkg['name']) }}')"
                                            class="dn-pill-btn inline-flex items-center gap-3 border border-[#1565F5] text-[#1565F5] hover:bg-[#EAF1FE] font-bold text-sm pr-5 pl-1.5 py-1.5 rounded-full cursor-pointer">
                                        <span>ابدأ الآن</span>
                                        <span class="dn-plus-icon w-8 h-8 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-plus text-[11px]"></i>
                                        </span>
                                    </button>
                                </div>

                                <div class="sm:col-span-6 bg-[#EAF1FE] rounded-2xl p-5 sm:p-6 space-y-3 text-right">
                                    <span class="block text-sm font-bold text-[#0F172A]">ما الذي تتضمنه؟</span>
                                    <ul class="space-y-2.5 text-xs sm:text-sm text-[#0F172A]">
                                        @foreach($pkg['features'] as $feat)
                                            <li class="flex items-center gap-2">
                                                <span class="w-4 h-4 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0 text-[9px]">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>
                                                <span>{{ $feat }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </article>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- 08 — Patient Testimonials -->
    @if($site->isSectionVisible('testimonials', true))
    <section id="testimonials" class="py-16 sm:py-24 bg-white">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-12 space-y-12">
            <div class="dn-reveal text-center space-y-4">
                <span class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#EAF1FE] text-[#1565F5] text-sm sm:text-base font-bold">
                    آراء المرضى
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-bold text-[#0F172A]">
                    ابتسامات حقيقية. تجارب حقيقية.
                </h2>
            </div>

            <div class="dn-reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($testimonials as $tItem)
                    <article class="bg-white rounded-3xl p-6 sm:p-7 border border-[#E2E8F0] shadow-[0_10px_28px_-18px_rgba(15,23,42,0.12)] flex flex-col justify-between gap-6 text-right hover:-translate-y-1 transition-transform duration-300">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1 text-[#1565F5] text-xs">
                                    @for($st = 0; $st < (int) ($tItem['rating'] ?? 5); $st++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <i class="fa-solid fa-quote-left text-[#1565F5] text-lg"></i>
                            </div>
                            <p class="text-sm text-[#0F172A] leading-relaxed">
                                {{ $tItem['quote'] ?? $tItem['text'] ?? '' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                            @if(!empty($tItem['avatar']))
                                <img src="{{ $tItem['avatar'] }}" alt="{{ $tItem['name'] ?? 'مريض' }}" loading="lazy" class="w-11 h-11 rounded-full object-cover shrink-0 border border-slate-200">
                            @else
                                <div class="w-11 h-11 rounded-full bg-[#EAF1FE] text-[#1565F5] font-bold text-sm flex items-center justify-center shrink-0">
                                    {{ mb_substr($tItem['name'] ?? 'م', 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <strong class="block text-sm font-bold text-[#0F172A]">{{ $tItem['name'] ?? 'مراجع العيادة' }}</strong>
                                <span class="block text-xs text-[#64748B]">{{ $tItem['role'] ?? 'فحص دوري' }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 09 — FAQ Accordion -->
    @if($site->isSectionVisible('faq', true))
    <section id="faq" class="py-16 sm:py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-8 space-y-10">
            <div class="dn-reveal text-center space-y-4">
                <span class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#EAF1FE] text-[#1565F5] text-sm sm:text-base font-bold">
                    الاسئله الشائعه
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-bold text-[#0F172A]">
                    لديك أسئلة؟ لدينا الإجابات
                </h2>
            </div>

            <div class="dn-reveal divide-y divide-[#E2E8F0] border-t border-b border-[#E2E8F0]">
                @foreach($faqs as $fIdx => $fq)
                    <div class="dn-faq-item py-5" data-open="{{ $fIdx === 0 ? 'true' : 'false' }}">
                        <button type="button" onclick="dnToggleFaq(this)"
                                class="w-full flex items-center justify-between gap-4 text-right cursor-pointer py-1">
                            <span class="text-base sm:text-xl font-bold text-[#0F172A]">{{ $fq['q'] }}</span>
                            <span class="dn-faq-plus w-9 h-9 rounded-full bg-[#EAF1FE] text-[#1565F5] flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </span>
                        </button>
                        <div class="dn-faq-body">
                            <div class="overflow-hidden">
                                <p class="pt-3 text-sm sm:text-base text-[#5D6279] leading-relaxed">
                                    {{ $fq['a'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 10 — Latest Articles / Blog -->
    <section id="blog" class="py-16 sm:py-24 bg-white">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-12 space-y-12">
            <div class="dn-reveal text-center space-y-5 max-w-2xl mx-auto">
                <span class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#EAF1FE] text-[#1565F5] text-sm sm:text-base font-bold">
                    {{ ($dn['blog_badge'] ?? null) ?: 'احدث المقالات' }}
                </span>
                <p class="text-base sm:text-xl text-[#0F172A] leading-relaxed">
                    {{ ($dn['blog_subtitle'] ?? null) ?: 'اكتشف أحدث النصائح والمعلومات الطبية التي تساعدك على العناية بصحة أسنانك والحفاظ على ابتسامة صحية ومشرقة.' }}
                </p>
            </div>

            <div class="dn-reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($articles as $aIdx => $art)
                    <article onclick="dnOpenBlogModal({{ $aIdx }})" class="group cursor-pointer space-y-4 text-right">
                        <div class="rounded-3xl overflow-hidden aspect-[4/4.3] bg-slate-100">
                            <img src="{{ $art['image'] }}" alt="{{ $art['title'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-xs text-[#64748B]">
                                <span class="text-[#1565F5] font-bold">{{ $art['tag'] }}</span>
                                <span>{{ $art['read_time'] }}</span>
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-[#0F172A] leading-snug group-hover:text-[#1565F5] transition-colors">
                                {{ $art['title'] }}
                            </h3>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="text-center pt-2">
                <button type="button" onclick="dnOpenBlogModal(0)" class="dn-pill-btn inline-flex items-center gap-3 border border-[#1565F5] bg-white hover:bg-[#EAF1FE] text-[#1565F5] font-bold text-sm sm:text-base pr-6 pl-1.5 py-1.5 rounded-full cursor-pointer">
                    <span>تصفح جميع المقالات</span>
                    <span class="dn-pill-icon w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </button>
            </div>
        </div>
    </section>

    <!-- 11 — Blue Heart CTA Banner -->
    <section class="py-8 sm:py-12 px-4 sm:px-8">
        <div class="dn-reveal max-w-[1328px] mx-auto bg-[#1565F5] rounded-[36px] p-6 sm:p-10 lg:p-12 text-white grid grid-cols-1 lg:grid-cols-12 gap-8 items-center shadow-[0_26px_60px_-24px_rgba(21,101,245,0.55)]">
            <!-- Right Copy Column (RTL) -->
            <div class="lg:col-span-7 space-y-6 text-right order-2 lg:order-1">
                <h2 class="text-3xl sm:text-5xl lg:text-[54px] font-bold leading-tight">
                    {{ $ctaBannerData['title'] ?? 'هل أنت مستعد لتحب ابتسامتك من جديد؟' }}
                </h2>
                <p class="text-sm sm:text-lg text-white/90 leading-relaxed max-w-xl">
                    {{ $ctaBannerData['subtitle'] ?? 'تبدأ رحلتك نحو صحة فموية أفضل من هنا. دع فريقنا المتخصص والمهتم يساعدك على الحصول على ابتسامة أكثر صحة وإشراقًا.' }}
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="#reservation" class="dn-pill-btn inline-flex items-center gap-3 bg-white text-[#1565F5] font-bold text-sm sm:text-base pr-6 pl-1.5 py-1.5 rounded-full shadow-lg">
                        <span>{{ $ctaBannerData['button_text'] ?? 'احجز استشارة' }}</span>
                        <span class="dn-pill-icon w-10 h-10 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                        </span>
                    </a>
                    <a href="#services" class="dn-pill-btn inline-flex items-center gap-3 border border-white text-white hover:bg-white/15 font-bold text-sm sm:text-base pr-6 pl-1.5 py-1.5 rounded-full">
                        <span>{{ ($dn['cta_secondary_text'] ?? null) ?: 'اكتشف خدماتنا' }}</span>
                        <span class="dn-pill-icon w-10 h-10 rounded-full bg-white text-[#1565F5] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                        </span>
                    </a>
                </div>
            </div>

            <!-- Left Gloved Heart Hands Photo -->
            <div class="lg:col-span-5 order-1 lg:order-2">
                <div class="rounded-[28px] overflow-hidden aspect-[508/442] bg-white/10">
                    <img src="{{ $ctaHeartImg }}" alt="رعاية طبية محبة" loading="lazy" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Extra Optional Platform Sections (only when enabled in Fekrty editor) -->
    @foreach($site->effective_section_order as $extraSec)
        @if($extraSec === 'partners')
            @include('themes.partials.partners')
        @elseif($extraSec === 'countdown')
            @include('themes.partials.countdown')
        @elseif($extraSec === 'gallery')
            @include('themes.partials.gallery')
        @elseif(str_starts_with($extraSec, 'custom:'))
            @include('themes.partials.custom_section', ['sectionKey' => $extraSec])
        @endif
    @endforeach

    <!-- 12 — Appointment Booking Section (Connected to Fekrty Lead Engine) -->
    @if($site->isSectionVisible('contact_form', true))
    <section id="reservation" class="py-16 sm:py-24 bg-[#F7FBFF] border-t border-[#E2E8F0]">
        <div class="max-w-[1328px] mx-auto px-4 sm:px-8">
            <div class="bg-white rounded-[36px] p-6 sm:p-10 lg:p-14 border border-[#E2E8F0] shadow-[0_20px_50px_-24px_rgba(15,23,42,0.12)] grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5 space-y-5 text-right">
                    <span class="inline-flex items-center px-5 py-1.5 rounded-full bg-[#EAF1FE] text-[#1565F5] text-xs font-bold">احجز موعدك الآن</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-[#0F172A] leading-tight">
                        استشارة مريحة تبدأ بخطوة بسيطة
                    </h2>
                    <p class="text-sm sm:text-base text-[#5D6279] leading-relaxed">
                        اختر الخدمة أو الباقة المناسبة وحدد الموعد المفضل لديك وسيتواصل معك فريق الاستقبال فوراً لتأكيد الزيارة.
                    </p>
                    <div class="space-y-3 pt-3 border-t border-slate-100 text-sm text-[#0F172A]">
                        @if($site->phone)
                            <p class="flex items-center gap-2.5"><i class="fa-solid fa-phone text-[#1565F5]"></i><span class="dir-ltr tabular-nums font-bold">{{ $site->phone }}</span></p>
                        @endif
                        @if($site->working_hours)
                            <p class="flex items-center gap-2.5"><i class="fa-regular fa-clock text-[#1565F5]"></i><span>{{ $site->working_hours }}</span></p>
                        @endif
                        @if($site->address)
                            <p class="flex items-start gap-2.5"><i class="fa-solid fa-location-dot text-[#1565F5] mt-1"></i><span>{{ $site->address }}</span></p>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-4">
                    @include('themes.partials.lead_feedback', ['successClass' => 'bg-emerald-50 border border-emerald-200 text-emerald-800'])

                    <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                        @csrf
                        <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-[#0F172A] mb-1.5">الاسم الكامل *</label>
                                <input type="text" name="name" required placeholder="أدخل اسمك" class="w-full text-sm bg-[#F7FBFF] border border-[#DCE6F5] rounded-2xl px-4 py-3 focus:outline-none focus:border-[#1565F5]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#0F172A] mb-1.5">رقم الجوال / الواتساب *</label>
                                <input type="text" name="phone" required placeholder="05xxxxxxxx" class="w-full text-sm bg-[#F7FBFF] border border-[#DCE6F5] rounded-2xl px-4 py-3 dir-ltr text-left focus:outline-none focus:border-[#1565F5]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-[#0F172A] mb-1.5">الخدمة / الباقة</label>
                                <select id="dnBookingService" name="service" class="w-full text-sm bg-[#F7FBFF] border border-[#DCE6F5] rounded-2xl px-4 py-3 focus:outline-none focus:border-[#1565F5]">
                                    <option value="استشارة وفحص دوري">استشارة وفحص دوري</option>
                                    <option value="علاج الجذور والأعصاب">علاج الجذور والأعصاب</option>
                                    <option value="تبييض الأسنان">تبييض الأسنان</option>
                                    <option value="تقويم الأسنان الشفاف">تقويم الأسنان الشفاف</option>
                                    <option value="زراعة الأسنان">زراعة الأسنان</option>
                                    <option value="طب أسنان الأطفال">طب أسنان الأطفال</option>
                                    <option value="الرعاية الأساسية">باقة الرعاية الأساسية</option>
                                    <option value="الرعاية المتقدمة">باقة الرعاية المتقدمة</option>
                                    <option value="ابتسامة مميزة">باقة ابتسامة مميزة</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#0F172A] mb-1.5">التاريخ المفضل *</label>
                                <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" required class="w-full text-sm bg-[#F7FBFF] border border-[#DCE6F5] rounded-2xl px-4 py-3 focus:outline-none focus:border-[#1565F5]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-[#0F172A] mb-1.5">الفترة *</label>
                                <select name="appointment_time" required class="w-full text-sm bg-[#F7FBFF] border border-[#DCE6F5] rounded-2xl px-4 py-3 focus:outline-none focus:border-[#1565F5]">
                                    <option value="صباحاً (9 ص - 12 م)">صباحاً (9 ص - 12 م)</option>
                                    <option value="ظهراً (12 م - 4 م)">ظهراً (12 م - 4 م)</option>
                                    <option value="مساءً (4 م - 9 م)">مساءً (4 م - 9 م)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#0F172A] mb-1.5">ملاحظات طبية (اختياري)</label>
                            <input type="text" name="message" placeholder="هل لديك ألم حاد أو استفسار معين؟" class="w-full text-sm bg-[#F7FBFF] border border-[#DCE6F5] rounded-2xl px-4 py-3 focus:outline-none focus:border-[#1565F5]">
                        </div>

                        <button type="submit" class="dn-pill-btn inline-flex items-center gap-3 bg-[#1565F5] hover:bg-[#0F5ECC] text-white font-bold text-sm pr-7 pl-2 py-2 rounded-full shadow-lg cursor-pointer">
                            <span>تأكيد حجز الاستشارة</span>
                            <span class="dn-pill-icon w-9 h-9 rounded-full bg-white text-[#1565F5] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- 13 — Deep Navy Editorial Footer -->
    <footer class="bg-[#041A46] text-white mt-auto overflow-hidden">
        <div class="max-w-[1540px] mx-auto px-4 sm:px-8 lg:px-14 pt-16 pb-10 space-y-14">
            <!-- Top Row -->
            <div class="space-y-6 text-right max-w-xl">
                <p class="text-xl sm:text-2xl font-bold leading-relaxed text-white">
                    مبنيّ على آلاف المحادثات والمواعيد والمرضى الذين يعودون إلينا.
                </p>
                <a href="#reservation" class="dn-pill-btn inline-flex items-center gap-3 bg-white text-[#1565F5] font-bold text-sm pr-6 pl-1.5 py-1.5 rounded-full">
                    <span>احجز استشارة</span>
                    <span class="dn-pill-icon w-9 h-9 rounded-full bg-[#1565F5] text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M7 7h10v10"/></svg>
                    </span>
                </a>
            </div>

            <!-- 4 Columns -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 text-right text-sm">
                <div class="space-y-4">
                    <h4 class="font-bold text-base text-white">الصفحات الرئيسية</h4>
                    <ul class="space-y-2.5 text-slate-300">
                        <li><a href="#top" class="hover:text-white transition-colors">الرئيسية</a></li>
                        <li><a href="#about" class="hover:text-white transition-colors">من نحن</a></li>
                        <li><a href="#services" class="hover:text-white transition-colors">الخدمات</a></li>
                        <li><a href="#team" class="hover:text-white transition-colors">أطباء الأسنان</a></li>
                        <li><a href="#reservation" class="hover:text-white transition-colors">الموعد</a></li>
                        <li><a href="#blog" class="hover:text-white transition-colors">المدونة</a></li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-base text-white">صفحات التفاصيل</h4>
                    <ul class="space-y-2.5 text-slate-300">
                        <li><a href="#services" class="hover:text-white transition-colors">تفاصيل الخدمة</a></li>
                        <li><a href="#team" class="hover:text-white transition-colors">تفاصيل طبيب الأسنان</a></li>
                        <li><a href="#blog" class="hover:text-white transition-colors">تفاصيل المقالة</a></li>
                        @foreach($site->publishedPages->take(3) as $pg)
                            <li><a href="{{ $pg->url }}" class="hover:text-white transition-colors">{{ $pg->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-base text-white">اتصل بنا</h4>
                    <ul class="space-y-2.5 text-slate-300">
                        <li>الهاتف: <span class="dir-ltr tabular-nums">{{ $site->phone ?: '(555) 123-4567' }}</span></li>
                        <li>للطوارئ: <span class="dir-ltr tabular-nums">{{ $site->whatsapp ?: '(555) 987-6543' }}</span></li>
                        <li>البريد الإلكتروني: <span class="dir-ltr">{{ $site->email ?: 'hello@smilesdental.com' }}</span></li>
                    </ul>
                    <div class="pt-2">
                        <h5 class="font-bold text-white mb-1">موقع العيادة</h5>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">{{ $site->address ?: 'حي العليا، طريق الملك فهد، الرياض' }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-base text-white">ساعات العمل</h4>
                    <div class="space-y-2.5 text-slate-300 text-xs sm:text-sm leading-relaxed">
                        @if($site->working_hours)
                            <p>{{ $site->working_hours }}</p>
                        @else
                            <p><strong class="text-white block">من الاثنين إلى الجمعة:</strong> 8:00 صباحًا – 6:00 مساءً</p>
                            <p><strong class="text-white block">السبت:</strong> 9:00 صباحًا – 2:00 مساءً</p>
                            <p>الأحد: مغلق</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Giant Edge-to-Edge Wordmark -->
            <div class="pt-6 border-t border-white/10 text-center overflow-hidden">
                <div class="font-extrabold tracking-[0.22em] sm:tracking-[0.28em] text-white/95 uppercase select-none text-[clamp(2rem,8.8vw,8.5rem)] leading-none py-2">
                    {{ $footerWordmark }}
                </div>
            </div>

            <!-- Bottom Legal Strip -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-300 pt-2 border-t border-white/10">
                <p>&copy; {{ date('Y') }} {{ $brandName }}. جميع الحقوق محفوظة.</p>
                <div class="flex items-center gap-6">
                    <a href="#faq" class="hover:text-white">سياسة الخصوصية</a>
                    <a href="#reservation" class="hover:text-white">الشروط والأحكام</a>
                </div>
            </div>
        </div>
    </footer>
</div>

<!-- Service Detail Modal -->
<div id="dnServiceModal" class="fixed inset-0 z-50 bg-slate-950/75 hidden items-center justify-center p-4 backdrop-blur-xs" onclick="dnCloseServiceModal()">
    <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-slate-100" onclick="event.stopPropagation()">
        <div class="relative aspect-[16/10] bg-slate-100">
            <img id="dnSrvImg" src="" alt="" class="w-full h-full object-cover">
            <button type="button" onclick="dnCloseServiceModal()" aria-label="إغلاق" class="absolute top-4 left-4 w-9 h-9 rounded-full bg-black/55 text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="p-6 sm:p-8 space-y-4 text-right">
            <h3 id="dnSrvTitle" class="text-2xl font-bold text-[#0F172A]"></h3>
            <p id="dnSrvDetails" class="text-sm sm:text-base text-[#5D6279] leading-relaxed"></p>
            <button type="button" onclick="dnBookCurrentService()" class="dn-pill-btn w-full py-3 rounded-full bg-[#1565F5] text-white font-bold text-sm cursor-pointer">
                احجز موعدًا لهذه الخدمة
            </button>
        </div>
    </div>
</div>

<!-- Article Reader Modal -->
<div id="dnBlogModal" class="fixed inset-0 z-50 bg-slate-950/75 hidden items-center justify-center p-4 backdrop-blur-xs" onclick="dnCloseBlogModal()">
    <div class="bg-white rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl border border-slate-100" onclick="event.stopPropagation()">
        <div class="relative aspect-[16/10] bg-slate-100">
            <img id="dnBlogImg" src="" alt="" class="w-full h-full object-cover">
            <button type="button" onclick="dnCloseBlogModal()" aria-label="إغلاق" class="absolute top-4 left-4 w-9 h-9 rounded-full bg-black/55 text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="p-6 sm:p-8 space-y-3 text-right">
            <div class="flex items-center justify-between text-xs text-[#64748B]">
                <span id="dnBlogTag" class="font-bold text-[#1565F5]"></span>
                <span id="dnBlogTime"></span>
            </div>
            <h3 id="dnBlogTitle" class="text-xl sm:text-2xl font-bold text-[#0F172A]"></h3>
            <p id="dnBlogBody" class="text-sm sm:text-base text-[#5D6279] leading-loose"></p>
        </div>
    </div>
</div>

<script>
(function() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Scroll Reveal + Animated Stats Counters
    const revealEls = document.querySelectorAll('.dn-reveal');
    if (!prefersReducedMotion && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
        revealEls.forEach((el) => io.observe(el));

        // Stats count-up
        const counters = document.querySelectorAll('.dn-counter');
        const counterIo = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.target || '0', 10);
                const prefix = el.dataset.prefix || '';
                const duration = 900;
                const start = performance.now();
                function step(now) {
                    const p = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = prefix + Math.round(target * eased);
                    if (p < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
                counterIo.unobserve(el);
            });
        }, { threshold: 0.4 });
        counters.forEach((c) => counterIo.observe(c));
    } else {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
    }

    // 2. Interactive Draggable Before/After Comparison Sliders
    document.querySelectorAll('[data-ba-slider]').forEach((slider) => {
        const beforeLayer = slider.querySelector('.dn-ba-before');
        const handle = slider.querySelector('.dn-ba-handle');
        const range = slider.querySelector('.dn-ba-range');

        function setPct(val) {
            const pct = Math.max(5, Math.min(95, Number(val)));
            if (beforeLayer) beforeLayer.style.clipPath = `inset(0 ${100 - pct}% 0 0)`;
            if (handle) handle.style.left = pct + '%';
            if (range) range.value = pct;
        }

        if (range) {
            range.addEventListener('input', (e) => setPct(e.target.value));
        }

        let dragging = false;
        function updateFromPointer(clientX) {
            const rect = slider.getBoundingClientRect();
            const pct = ((clientX - rect.left) / rect.width) * 100;
            setPct(pct);
        }
        slider.addEventListener('pointerdown', (e) => {
            dragging = true;
            updateFromPointer(e.clientX);
        });
        window.addEventListener('pointermove', (e) => {
            if (dragging) updateFromPointer(e.clientX);
        });
        window.addEventListener('pointerup', () => { dragging = false; });
    });
})();

function dnToggleMobileMenu() {
    const d = document.getElementById('dnMobileDrawer');
    const ic = document.getElementById('dnMenuIcon');
    if (!d) return;
    const open = d.classList.contains('hidden');
    d.classList.toggle('hidden');
    if (ic) ic.className = open ? 'fa-solid fa-xmark text-base' : 'fa-solid fa-bars text-sm';
}
function dnCloseMobileMenu() {
    const d = document.getElementById('dnMobileDrawer');
    const ic = document.getElementById('dnMenuIcon');
    if (d && !d.classList.contains('hidden')) {
        d.classList.add('hidden');
        if (ic) ic.className = 'fa-solid fa-bars text-sm';
    }
}

function dnToggleFaq(btn) {
    const item = btn.closest('.dn-faq-item');
    if (!item) return;
    const isOpen = item.getAttribute('data-open') === 'true';
    document.querySelectorAll('.dn-faq-item').forEach((it) => it.setAttribute('data-open', 'false'));
    if (!isOpen) item.setAttribute('data-open', 'true');
}

function dnSelectPackage(name) {
    const sel = document.getElementById('dnBookingService');
    if (sel) {
        let matched = false;
        for (const opt of sel.options) {
            if (opt.value.includes(name) || opt.textContent.includes(name)) {
                sel.value = opt.value;
                matched = true;
                break;
            }
        }
        if (!matched) {
            const opt = new Option(name, name, true, true);
            sel.add(opt);
        }
    }
    document.getElementById('reservation')?.scrollIntoView({ behavior: 'smooth' });
}

const dnServicesList = @json($dentalServices);
let dnActiveServiceTitle = '';
function dnOpenServiceModal(idx) {
    const srv = dnServicesList[idx];
    const m = document.getElementById('dnServiceModal');
    if (!srv || !m) return;
    dnActiveServiceTitle = srv.title;
    document.getElementById('dnSrvImg').src = srv.image;
    document.getElementById('dnSrvTitle').textContent = srv.title;
    document.getElementById('dnSrvDetails').textContent = srv.details || srv.desc;
    m.classList.remove('hidden');
    m.classList.add('flex');
}
function dnCloseServiceModal() {
    const m = document.getElementById('dnServiceModal');
    if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
}
function dnBookCurrentService() {
    dnCloseServiceModal();
    if (dnActiveServiceTitle) dnSelectPackage(dnActiveServiceTitle);
}

const dnArticlesList = @json($articles);
function dnOpenBlogModal(idx) {
    const a = dnArticlesList[idx];
    const m = document.getElementById('dnBlogModal');
    if (!a || !m) return;
    document.getElementById('dnBlogImg').src = a.image;
    document.getElementById('dnBlogTag').textContent = a.tag;
    document.getElementById('dnBlogTime').textContent = a.read_time;
    document.getElementById('dnBlogTitle').textContent = a.title;
    document.getElementById('dnBlogBody').textContent = a.body;
    m.classList.remove('hidden');
    m.classList.add('flex');
}
function dnCloseBlogModal() {
    const m = document.getElementById('dnBlogModal');
    if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
}
</script>
@endsection
