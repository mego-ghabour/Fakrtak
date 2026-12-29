@extends('themes.layout')

@php
    $ayImg = static fn (string $file): string => asset('images/themes/ayar/' . $file);
    $ay = is_array($site->custom_fields['ayar'] ?? null) ? $site->custom_fields['ayar'] : [];

    $brandName = trim((string) ($site->business_name ?: 'عيار'));
    $primaryHex = $site->primary_color ?: '#0B3B3C';
    $accentHex = $site->secondary_color ?: '#F2A900';

    $heroTitle = trim((string) ($site->tagline ?: 'عدّاد سيارتك يقول لك وش تحتاج'));
    $heroText = trim((string) ($site->hero_description ?: 'اكتب قراءة العداد، ونطلع لك الصيانة المستحقة. بعدها احجز أقرب فرع في الوقت اللي يناسبك.'));
    $heroPrimaryBtn = trim((string) ($site->cta_text ?: 'اقرأ عدّادي'));
    $heroSecondaryBtn = trim((string) ($ay['hero_alt_btn'] ?? 'كل الخدمات'));
    $heroImgUrl = $site->hero_image ? $site->hero_image_url : $ayImg('hero.jpg');

    $defaultKm = (int) ($ay['default_km'] ?? 49000);
    if ($defaultKm < 0 || $defaultKm > 999999) {
        $defaultKm = 49000;
    }

    // Parse Maintenance Plan ("اسم الخدمة | الكيلومترات")
    $defaultPlanLines = "زيت المحرك والفلتر | 10000\nترصيص وتدوير الإطارات | 10000\nفلتر المكيف | 20000\nفحمات الفرامل | 40000\nالبطارية | 60000\nسائل التبريد | 80000";
    $rawPlanText = trim((string) ($ay['plan'] ?? $defaultPlanLines));
    $planItems = [];
    foreach (preg_split('/\R/u', $rawPlanText) ?: [] as $line) {
        $line = trim((string) $line);
        if ($line === '') continue;
        $parts = array_map('trim', explode('|', $line, 2));
        $kmVal = isset($parts[1]) ? (int) preg_replace('/\D/', '', $parts[1]) : 0;
        if ($parts[0] !== '' && $kmVal > 0) {
            $planItems[] = [$parts[0], $kmVal];
        }
    }
    if (empty($planItems)) {
        $planItems = [
            ['زيت المحرك والفلتر', 10000],
            ['ترصيص وتدوير الإطارات', 10000],
            ['فلتر المكيف', 20000],
            ['فحمات الفرامل', 40000],
            ['البطارية', 60000],
            ['سائل التبريد', 80000],
        ];
    }

    // Default 6 auto services with Ayar photos
    $defaultServices = [
        ['title' => 'تغيير الزيت والفلتر', 'description' => 'زيت مطابق لمواصفات محركك، مع فحص السوائل.', 'price' => 'من 149 ر.س', 'duration' => '25 دقيقة', 'image' => 'oil.jpg'],
        ['title' => 'الإطارات والترصيص', 'description' => 'تركيب وترصيص ووزن أذرعة في زيارة وحدة.', 'price' => 'من 99 ر.س', 'duration' => '45 دقيقة', 'image' => 'tyres.jpg'],
        ['title' => 'الفرامل', 'description' => 'فحمات وهوبات، ونقيس لك السماكة قدامك.', 'price' => 'من 220 ر.س', 'duration' => 'ساعة', 'image' => 'brakes.jpg'],
        ['title' => 'البطارية والكهرباء', 'description' => 'اختبار حمل كامل قبل ما نقترح التبديل.', 'price' => 'الفحص 35 ر.س', 'duration' => '10 دقائق', 'image' => 'battery.jpg'],
        ['title' => 'المكيف', 'description' => 'قياس حرارة الهواء وتعبئة الفريون وكشف التسريب.', 'price' => 'من 129 ر.س', 'duration' => '40 دقيقة', 'image' => 'ac.jpg'],
        ['title' => 'التلميع والعناية بالطلاء', 'description' => 'تلميع آلي يشيل الخدوش السطحية ويرجّع اللمعة، مع طبقة حماية من الشمس والغبار.', 'price' => 'من 350 ر.س', 'duration' => '3 ساعات', 'image' => 'polish.jpg'],
    ];

    $customServiceList = is_array($site->services) && count($site->services) > 0 ? $site->services : null;
    $ayServices = [];
    if ($customServiceList) {
        foreach ($customServiceList as $idx => $srv) {
            $fallbackImg = $defaultServices[$idx % count($defaultServices)]['image'];
            $imgVal = trim((string) ($srv['image'] ?? ''));
            $ayServices[] = [
                'title' => $srv['title'] ?? '',
                'description' => $srv['description'] ?? ($srv['desc'] ?? ''),
                'price' => $srv['price'] ?? ($defaultServices[$idx % count($defaultServices)]['price'] ?? ''),
                'duration' => $srv['duration'] ?? '',
                'image_url' => $imgVal !== '' ? $site->resolveImageUrl($imgVal) : $ayImg($fallbackImg),
            ];
        }
    } else {
        foreach ($defaultServices as $srv) {
            $ayServices[] = [
                'title' => $srv['title'],
                'description' => $srv['description'],
                'price' => $srv['price'],
                'duration' => $srv['duration'],
                'image_url' => $ayImg($srv['image']),
            ];
        }
    }

    // Steps (Process)
    $defaultSteps = [
        ['title' => 'احجز', 'description' => 'اختر الخدمة والفرع واليوم، ونتواصل معك لتأكيد الموعد.'],
        ['title' => 'نفحص', 'description' => 'الفني يفحص السيارة ويصوّر لك أي قطعة تحتاج تبديل.'],
        ['title' => 'توافق', 'description' => 'يوصلك السعر النهائي بالتفصيل. اللي ما توافق عليه ما ينعمل.'],
        ['title' => 'تستلم', 'description' => 'تستلم سيارتك مع تقرير الفحص وموعد الصيانة الجاية.'],
    ];
    $aySteps = (is_array($site->custom_fields['process'] ?? null) && count($site->custom_fields['process']) > 0)
        ? $site->custom_fields['process']
        : $defaultSteps;

    // Packages comparison table
    $defaultFeatures = [
        'زيت المحرك والفلتر',
        'فحص السوائل والبطارية',
        'ترصيص الإطارات',
        'فحص الفرامل',
        'فلتر المكيف وفلتر الهواء',
        'فحص الإطار الاحتياطي والأنوار',
    ];
    $defaultPackages = [
        [
            'title' => 'الباقة الأساسية',
            'sub' => 'كل 10,000 كم',
            'price' => '189 ر.س',
            'hot' => false,
            'features' => [$defaultFeatures[0], $defaultFeatures[1]],
        ],
        [
            'title' => 'الباقة الشاملة',
            'sub' => 'كل 40,000 كم',
            'price' => '649 ر.س',
            'hot' => true,
            'features' => array_slice($defaultFeatures, 0, 5),
        ],
        [
            'title' => 'باقة السفر',
            'sub' => 'قبل الطريق الطويل',
            'price' => '249 ر.س',
            'hot' => false,
            'features' => [$defaultFeatures[1], $defaultFeatures[2], $defaultFeatures[3], $defaultFeatures[5]],
        ],
    ];
    $ayPackages = is_array($ay['packages'] ?? null) && count($ay['packages']) > 0 ? $ay['packages'] : $defaultPackages;
    $allPackageFeatures = [];
    foreach ($ayPackages as &$pkg) {
        $feats = $pkg['features'] ?? [];
        if (is_string($feats)) {
            $feats = array_values(array_filter(array_map('trim', preg_split('/\R/u', $feats) ?: [])));
        }
        $pkg['features'] = is_array($feats) ? $feats : [];
        foreach ($pkg['features'] as $ft) {
            if ($ft !== '' && !in_array($ft, $allPackageFeatures, true)) {
                $allPackageFeatures[] = $ft;
            }
        }
    }
    unset($pkg);

    // Branches by city
    $defaultBranches = [
        ['city' => 'الرياض', 'name' => 'فرع العليا', 'address' => 'طريق الملك فهد، الرياض', 'hours' => 'من 8 صباحًا إلى 11 مساءً'],
        ['city' => 'الرياض', 'name' => 'فرع الياسمين', 'address' => 'طريق أنس بن مالك، الرياض', 'hours' => 'من 8 صباحًا إلى 11 مساءً'],
        ['city' => 'الرياض', 'name' => 'فرع الروضة', 'address' => 'شارع خالد بن الوليد، الرياض', 'hours' => 'من 8 صباحًا إلى 11 مساءً'],
        ['city' => 'جدة', 'name' => 'فرع الروضة بجدة', 'address' => 'شارع الأمير سلطان، جدة', 'hours' => 'من 8 صباحًا إلى 11 مساءً'],
        ['city' => 'جدة', 'name' => 'فرع أبحر', 'address' => 'طريق الملك عبدالعزيز، جدة', 'hours' => 'من 8 صباحًا إلى 11 مساءً'],
        ['city' => 'الدمام', 'name' => 'فرع الشاطئ', 'address' => 'طريق الخليج، الدمام', 'hours' => 'من 8 صباحًا إلى 11 مساءً'],
        ['city' => 'الدمام', 'name' => 'فرع الفيصلية', 'address' => 'طريق الملك فهد، الدمام', 'hours' => 'من 8 صباحًا إلى 11 مساءً'],
    ];
    $rawBranches = trim((string) ($ay['branches_text'] ?? ''));
    $ayBranches = [];
    if ($rawBranches !== '') {
        foreach (preg_split('/\R/u', $rawBranches) ?: [] as $bLine) {
            $bLine = trim((string) $bLine);
            if ($bLine === '') continue;
            $parts = array_map('trim', explode('|', $bLine));
            if (count($parts) >= 2) {
                $ayBranches[] = [
                    'city' => $parts[0] ?: 'الرياض',
                    'name' => $parts[1],
                    'address' => $parts[2] ?? '',
                    'hours' => $parts[3] ?? 'من 8 صباحًا إلى 11 مساءً',
                ];
            }
        }
    }
    if (empty($ayBranches)) {
        $ayBranches = $defaultBranches;
    }

    $ayCities = array_values(array_unique(array_filter(array_map(fn ($b) => $b['city'] ?? '', $ayBranches))));
    $branchesByCity = [];
    foreach ($ayBranches as $b) {
        $branchesByCity[$b['city'] ?? 'فروعنا'][] = $b['name'];
    }
    $branchImgUrl = !empty($ay['br_img'])
        ? $site->resolveImageUrl((string) $ay['br_img'])
        : ($site->about_image ? $site->about_image_url : $ayImg('branch.jpg'));

    // FAQs
    $defaultFaqs = [
        ['question' => 'هل لازم أحجز قبل ما أجي؟', 'answer' => 'لا، بس الحجز يجهّز لك القطع قبل وصولك ويقلل انتظارك. بدون حجز تدخل حسب الدور.'],
        ['question' => 'هل الصيانة عندكم تأثر على ضمان الوكالة؟', 'answer' => 'يعتمد على شروط ضمان سيارتك. راجع دليل الضمان قبل الحجز، واحتفظ بفاتورة الصيانة ونوع القطع.'],
        ['question' => 'أقدر أجيب القطع أو الزيت من عندي؟', 'answer' => 'نعم، ونحسب لك أجرة التركيب فقط. الضمان في هذي الحالة على الشغل، مو على القطعة.'],
        ['question' => 'كيف ألغي الموعد أو أغيّره؟', 'answer' => 'كلمنا أو راسلنا على الواتساب برقم حجزك، ونعدّل لك الموعد.'],
    ];
    $ayFaqs = (is_array($site->custom_fields['faqs'] ?? null) && count($site->custom_fields['faqs']) > 0)
        ? $site->custom_fields['faqs']
        : $defaultFaqs;

    // Booking select service options
    $bookingServiceOptions = array_values(array_unique(array_merge(
        array_map(fn ($s) => $s['title'], $ayServices),
        array_map(fn ($p) => $p['title'], $ayPackages),
        ['الصيانة المستحقة حسب العداد', 'فحص عام']
    )));

    $svTitle = trim((string) ($ay['sv_title'] ?? 'خدمات نعرف لها عيارها'));
    $svText = trim((string) ($ay['sv_text'] ?? 'السعر والمدة قدامك قبل الحجز.'));
    $vsTitle = trim((string) ($ay['vs_title'] ?? 'ما نبدّل قطعة قبل ما تشوفها وتوافق على سعرها'));
    $pkTitle = trim((string) ($ay['pk_title'] ?? 'ثلاث باقات، والفرق بينها واضح'));
    $brTitle = trim((string) ($ay['br_title'] ?? 'أقرب فرع لك'));
    $fqTitle = trim((string) ($ay['fq_title'] ?? 'قبل ما تحجز'));
    $bkTitle = trim((string) ($ay['bk_title'] ?? 'احجز موعدك'));
    $bkText = trim((string) ($ay['bk_text'] ?? 'ست خانات وتنتهي. الدفع في الفرع بعد ما تستلم سيارتك.'));
    $ftText = trim((string) ($site->footer_text ?: 'صيانة سيارات بسعر واضح وموعد مضبوط.'));
@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('themes/ayar/css/main.css') }}">
<style>
    :root {
        --petrol: {{ $primaryHex }};
        --deep: color-mix(in srgb, {{ $primaryHex }} 68%, #000);
        --teal: color-mix(in srgb, {{ $primaryHex }} 78%, #fff);
        --amber: {{ $accentHex }};
    }
    body {
        margin: 0;
        background: #fff;
        color: var(--ink);
        font: 400 17px/1.75 "IBM Plex Sans Arabic", '{{ $site->font_family ?? 'Cairo' }}', Tahoma, sans-serif !important;
        overflow-x: clip;
    }
    h1, h2, h3 {
        font-family: Alexandria, '{{ $site->font_family ?? 'Cairo' }}', Tahoma, sans-serif;
    }
    h1 { line-height: 1.32 !important; }
    h2, h3 { line-height: 1.38 !important; }
    .ayar-partials h2 { font-size: clamp(22px, 2.5vw, 32px); line-height: 1.35 !important; }
    .ayar-partials h3 { font-size: 1.125rem; line-height: 1.4 !important; }
</style>
@endsection

@section('content')
<div class="ayar-shell">
    <a class="skip" href="#home">تخطَّ إلى المحتوى</a>

    <header class="top">
        <div class="w">
            <a class="logo" href="#home" rel="home">
                @if($site->logo)
                    <img src="{{ $site->logo_url }}" alt="{{ $brandName }}">
                @else
                    <svg viewBox="0 0 34 34" aria-hidden="true">
                        <path d="M5.2 25.5A14 14 0 1 1 28.8 25.5" fill="none" stroke="#fff" stroke-width="4"/>
                        <path d="M17 19 25 9" stroke="var(--amber)" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <span>{{ $brandName }}</span>
                @endif
            </a>

            <button id="menu" type="button" aria-label="القائمة" aria-expanded="false" aria-controls="nav">
                <svg width="26" height="26" viewBox="0 0 26 26" aria-hidden="true">
                    <path d="M3 7h20M3 13h20M3 19h20" stroke="currentColor" stroke-width="2.4"/>
                </svg>
            </button>

            <nav id="nav" aria-label="القائمة الرئيسية">
                <ul>
                    @if($site->isSectionVisible('services', true))
                        <li><a href="#services">الخدمات</a></li>
                    @endif
                    @if($site->isSectionVisible('process', true))
                        <li><a href="#visit">كيف نشتغل</a></li>
                    @endif
                    <li><a href="#packages">الباقات</a></li>
                    <li><a href="#branches">الفروع</a></li>
                    @if($site->isSectionVisible('faq', true))
                        <li><a href="#faq">الأسئلة</a></li>
                    @endif
                </ul>
            </nav>

            <a class="btn" href="#book">احجز موعد</a>
        </div>
    </header>

    <main id="home">
        {{-- 1. Hero Section --}}
        <section class="hero">
            <figure>
                <img src="{{ $heroImgUrl }}" alt="{{ $heroTitle }}" fetchpriority="high">
            </figure>
            <div class="w">
                <h1>{{ $heroTitle }}</h1>
                <p>{{ $heroText }}</p>
                <div>
                    <a class="btn" href="#odo">{{ $heroPrimaryBtn }}</a>
                    <a class="btn alt" href="#services">{{ $heroSecondaryBtn }}</a>
                </div>
            </div>
        </section>

        {{-- 2. Mechanical Odometer Maintenance Calculator --}}
        <section class="w odo" id="odo" aria-label="حاسبة الصيانة">
            <div class="read">
                <label for="km">كم قراءة العدّاد؟</label>
                <div class="drum" id="drum" aria-hidden="true"></div>
                <input id="km" type="range" min="1000" max="250000" step="500" value="{{ min(250000, max(1000, $defaultKm)) }}">
                <div class="type">
                    <input id="kmn" type="number" inputmode="numeric" min="0" max="999999" value="{{ $defaultKm }}" aria-label="قراءة العداد بالكيلومتر">
                    <span>كيلومتر</span>
                </div>
            </div>

            <div class="due">
                <h2 id="sum" aria-live="polite">الصيانة المستحقة</h2>
                <ul id="list">
                    @foreach($planItems as $p)
                        <li>
                            <strong>{{ $p[0] }}</strong>
                            <div class="bar"></div>
                            <span>كل {{ number_format($p[1]) }} كم</span>
                        </li>
                    @endforeach
                </ul>
                <footer>
                    <small>فترات إرشادية. دليل سيارتك هو المرجع الأخير.</small>
                    <a class="btn" href="#book" id="bookdue">احجز فحص</a>
                </footer>
            </div>
        </section>

        {{-- 3. Auto Maintenance Services Bento Grid --}}
        @if($site->isSectionVisible('services', true))
        <section class="w band" id="services">
            <header>
                <h2>{{ $svTitle }}</h2>
                <p>{{ $svText }}</p>
            </header>
            <div class="sv">
                @foreach($ayServices as $srv)
                    <a href="#book" data-s="{{ $srv['title'] }}">
                        <figure>
                            <img src="{{ $srv['image_url'] }}" alt="{{ $srv['title'] }}" loading="lazy">
                        </figure>
                        <div>
                            <h3>{{ $srv['title'] }}</h3>
                            <p>{{ $srv['description'] }}</p>
                            <b>{{ implode('، ', array_filter([$srv['price'] ?? '', $srv['duration'] ?? ''])) }}</b>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- 4. 4-Step Transparent Workshop Flow --}}
        @if($site->isSectionVisible('process', true))
        <section id="visit" class="band">
            <div class="w">
                <h2>{{ $vsTitle }}</h2>
                <ol>
                    @foreach($aySteps as $idx => $step)
                        <li value="{{ $idx + 1 }}">
                            <h3>{{ $step['title'] ?? '' }}</h3>
                            <p>{{ $step['description'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
        @endif

        {{-- 5. Packages Comparison Table --}}
        <section class="w band" id="packages">
            <h2>{{ $pkTitle }}</h2>
            <table class="pk">
                <thead>
                    <tr>
                        <th scope="col">الخدمة</th>
                        @foreach($ayPackages as $pkg)
                            <th scope="col" class="{{ !empty($pkg['hot']) ? 'hot' : '' }}">
                                {{ $pkg['title'] ?? '' }}
                                <small>{{ $pkg['sub'] ?? '' }}</small>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($allPackageFeatures as $feat)
                        <tr>
                            <th scope="row">{{ $feat }}</th>
                            @foreach($ayPackages as $pkg)
                                <td class="{{ !empty($pkg['hot']) ? 'hot' : '' }}">
                                    @if(in_array($feat, $pkg['features'] ?? [], true))
                                        <svg viewBox="0 0 22 22" role="img" aria-label="مشمول">
                                            <path d="m4 11.5 5 5L18.5 6" fill="none" stroke="var(--petrol)" stroke-width="3"/>
                                        </svg>
                                    @else
                                        <span class="no" role="img" aria-label="غير مشمول">–</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>السعر يبدأ من</td>
                        @foreach($ayPackages as $pkg)
                            <td class="{{ !empty($pkg['hot']) ? 'hot' : '' }}">
                                <b>{{ $pkg['price'] ?? '' }}</b>
                                <a class="btn {{ !empty($pkg['hot']) ? '' : 'alt' }}" href="#book" data-s="{{ $pkg['title'] ?? '' }}">احجزها</a>
                            </td>
                        @endforeach
                    </tr>
                </tfoot>
            </table>
        </section>

        {{-- 6. Branches Split Panel with City Tabs --}}
        <section id="branches">
            <div class="br">
                <div class="in">
                    <h2>{{ $brTitle }}</h2>
                    @if(count($ayCities) > 1)
                        <div class="tabs" id="tabs" role="group" aria-label="المدينة">
                            @foreach($ayCities as $city)
                                <button type="button" aria-pressed="false">{{ $city }}</button>
                            @endforeach
                        </div>
                    @endif
                    <ul id="bl">
                        @foreach($ayBranches as $br)
                            <li data-city="{{ $br['city'] ?? '' }}">
                                <div>
                                    <h3>{{ $br['name'] ?? '' }}</h3>
                                    <p>{{ implode('، ', array_filter([$br['address'] ?? '', $br['hours'] ?? ''])) }}</p>
                                </div>
                                <a href="#book" data-b="{{ $br['name'] ?? '' }}">احجز هنا</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <figure>
                    <img src="{{ $branchImgUrl }}" alt="{{ $brTitle }}" loading="lazy">
                </figure>
            </div>
        </section>

        {{-- 7. FAQ Accordion --}}
        @if($site->isSectionVisible('faq', true) && count($ayFaqs) > 0)
        <section class="w band faq" id="faq">
            <h2>{{ $fqTitle }}</h2>
            <div>
                @foreach($ayFaqs as $i => $fq)
                    <details {{ $i === 0 ? 'open' : '' }}>
                        <summary>{{ $fq['question'] ?? ($fq['q'] ?? '') }}</summary>
                        <p>{{ $fq['answer'] ?? ($fq['a'] ?? '') }}</p>
                    </details>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Optional Platform Sections (Partners / Countdown / Gallery / Custom Sections from Dashboard) --}}
        <div class="ayar-partials bg-white text-slate-900">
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
        </div>

        {{-- 8. Live Booking Form Connected to Lead Engine --}}
        @if($site->isSectionVisible('contact_form', true))
        <section id="book" class="band">
            <div class="w bk">
                <div>
                    <h2>{{ $bkTitle }}</h2>
                    <p>{{ $bkText }}</p>
                </div>

                <form id="f" method="post" action="{{ route('sites.contact', $site->slug) }}">
                    @csrf
                    <div class="hp" aria-hidden="true">
                        <label>لا تكتب هنا<input name="website_hp" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <label class="wide">
                        الخدمة
                        <select id="fs" name="service" required>
                            @foreach($bookingServiceOptions as $opt)
                                <option>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </label>

                    @if(!empty($branchesByCity))
                    <label>
                        الفرع
                        <select id="fb" name="branch" required>
                            @foreach($branchesByCity as $cityName => $branchList)
                                <optgroup label="{{ $cityName }}">
                                    @foreach($branchList as $brName)
                                        <option>{{ $brName }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </label>
                    @endif

                    <label>
                        السيارة
                        <input id="fc" name="car" placeholder="كامري 2021" maxlength="80" required>
                    </label>

                    <label>
                        اليوم
                        <input id="fd" name="day" type="date" min="{{ date('Y-m-d') }}" required>
                    </label>

                    <label>
                        الوقت
                        <select id="ft" name="time" required>
                            <option>الصباح (8 إلى 12)</option>
                            <option>الظهر (12 إلى 5)</option>
                            <option>المساء (5 إلى 11)</option>
                        </select>
                    </label>

                    <label class="wide">
                        رقم الجوال
                        <input id="fp" name="phone" type="tel" placeholder="05xxxxxxxx" dir="ltr" autocomplete="tel" required>
                    </label>

                    <button class="btn wide" type="submit">احجز الموعد</button>
                    <p id="msg" role="status" class="wide"></p>
                </form>
            </div>
        </section>
        @endif
    </main>

    {{-- 9. Footer --}}
    <footer class="ft">
        <div class="w">
            <div class="g">
                <div>
                    <a class="logo" href="#home" rel="home">
                        @if($site->logo)
                            <img src="{{ $site->logo_url }}" alt="{{ $brandName }}">
                        @else
                            <svg viewBox="0 0 34 34" aria-hidden="true">
                                <path d="M5.2 25.5A14 14 0 1 1 28.8 25.5" fill="none" stroke="#fff" stroke-width="4"/>
                                <path d="M17 19 25 9" stroke="var(--amber)" stroke-width="4" stroke-linecap="round"/>
                            </svg>
                            <span>{{ $brandName }}</span>
                        @endif
                    </a>
                    <p>{{ $ftText }}</p>
                </div>

                <div>
                    <h3>الخدمات</h3>
                    <ul>
                        @foreach(array_slice($ayServices, 0, 5) as $srv)
                            <li><a href="#services">{{ $srv['title'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3>روابط</h3>
                    <ul>
                        <li><a href="#services">الخدمات</a></li>
                        <li><a href="#visit">كيف نشتغل</a></li>
                        <li><a href="#packages">الباقات</a></li>
                        <li><a href="#branches">الفروع</a></li>
                        @foreach($site->publishedPages->take(3) as $pg)
                            <li><a href="{{ $pg->url }}">{{ $pg->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3>تواصل</h3>
                    <ul>
                        @if($site->phone)
                            <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $site->phone) }}"><bdi>{{ $site->phone }}</bdi></a></li>
                        @endif
                        @if($site->whatsapp)
                            <li><a href="{{ route('sites.whatsapp', $site->slug) }}" target="_blank">واتساب</a></li>
                        @endif
                        <li><a href="#book">احجز موعد</a></li>
                    </ul>
                </div>
            </div>
            <small>© {{ date('Y') }} {{ $brandName }} — جميع الحقوق محفوظة</small>
        </div>
    </footer>
</div>

<script>
window.AYAR = {
    plan: @json($planItems),
    api: @json(route('sites.contact', $site->slug))
};
document.addEventListener('click', (e) => {
    const bLink = e.target.closest('[data-b]');
    if (bLink && document.getElementById('fb')) {
        document.getElementById('fb').value = bLink.dataset.b;
    }
});
</script>
<script src="{{ asset('themes/ayar/js/theme.js') }}" defer></script>
@endsection
