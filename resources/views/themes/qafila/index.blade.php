@extends('themes.layout')

@php
    $qf = is_array($site->custom_fields['qafila'] ?? null) ? $site->custom_fields['qafila'] : [];

    $brandName = trim((string) ($site->business_name ?: 'قافلة'));
    $shortBrand = $brandName === 'قافلة للشحن والخدمات اللوجستية' ? 'قافلة' : $brandName;
    $heroTitle = trim((string) ($site->tagline ?: 'شحنتك ماشية، وعينك عليها'));
    $heroDesc = trim((string) ($site->hero_description ?: 'نقل وتخزين وتوصيل بين مدن المملكة، بسعر تعرفه قبل ما تطلب.'));

    $violetColor = $site->primary_color ?: '#6B34FF';
    $nightColor = $site->secondary_color ?: '#12062B';
    $limeColor = trim((string) ($qf['accent_color'] ?? '#D6FF3D')) ?: '#D6FF3D';

    $navBtnText = trim((string) ($qf['nav_btn_text'] ?? 'احسب السعر'));
    $heroSecondaryText = trim((string) ($qf['hero_secondary_text'] ?? 'تتبّع شحنة'));

    $slide2Title = trim((string) ($qf['slide2_title'] ?? 'كل متر في الشاحنة له شحنة'));
    $slide2Desc = trim((string) ($qf['slide2_desc'] ?? 'نوزّع الحمولة على المساحة المتاحة، فتدفع على مكان بضاعتك بس.'));
    $slide3Title = trim((string) ($qf['slide3_title'] ?? 'تعرف وين وصلت عند كل محطة'));
    $slide3Desc = trim((string) ($qf['slide3_desc'] ?? 'كل ما تعبر الشحنة نقطة، تتحدّث حالة شحنتك.'));
    $slide4Title = trim((string) ($qf['slide4_title'] ?? 'عشر مدن على شبكة وحدة'));
    $slide4Desc = trim((string) ($qf['slide4_desc'] ?? 'من عرعر إلى جازان، ومن جدة إلى الدمام.'));
    $slide4Btn = trim((string) ($qf['slide4_btn'] ?? 'احسب سعر مسارك'));

    $quoteTitle = trim((string) ($qf['quote_title'] ?? 'السعر قدامك قبل ما تطلب'));
    $quoteSubtitle = trim((string) ($qf['quote_subtitle'] ?? 'اختر المسار والوزن، والسعر يتغيّر معك مباشرة.'));
    $quoteWantBtn = trim((string) ($qf['quote_want_btn'] ?? 'اطلب بهذا السعر'));

    $servicesHeading = trim((string) ($qf['services_title'] ?? ($site->about_title ?: 'من المستودع إلى الباب')));
    $trackTitle = trim((string) ($qf['track_title'] ?? 'وين وصلت شحنتي؟'));
    $trackHint = trim((string) ($qf['track_hint'] ?? 'جرّب الرقم QF-1024.'));
    $footerCtaTitle = trim((string) ($qf['footer_cta_title'] ?? "عندك شحنة؟ خلّها تمشي مع {$shortBrand}"));
    $footerCtaBtn = trim((string) ($qf['footer_cta_btn'] ?? $navBtnText));

    $defaultQafilaServices = [
        ['title' => 'نقل بري', 'description' => 'شاحنات كاملة أو جزء من حمولة، بين مدن المملكة.'],
        ['title' => 'تخزين وتجهيز', 'description' => 'نستلم بضاعتك ونخزّنها ونغلّف كل طلب قبل خروجه.'],
        ['title' => 'توصيل لباب العميل', 'description' => 'طلبات متجرك توصل لعميلك، والدفع عند الاستلام متاح.'],
        ['title' => 'تخليص جمركي', 'description' => 'نتابع أوراق شحنتك في المنفذ لين تخرج.'],
    ];

    $customServices = $site->services ?? [];
    $qafilaServices = (is_array($customServices) && count($customServices) > 0)
        ? $customServices
        : $defaultQafilaServices;

    $defaultCitiesMap = [
        'الرياض' => [24.71, 46.68],
        'جدة' => [21.49, 39.19],
        'الدمام' => [26.42, 50.09],
        'المدينة' => [24.47, 39.61],
        'تبوك' => [28.38, 36.57],
        'حائل' => [27.52, 41.69],
        'أبها' => [18.22, 42.5],
        'جازان' => [16.89, 42.55],
        'نجران' => [17.49, 44.13],
        'عرعر' => [30.98, 41.04],
    ];
    $parsedCities = [];
    if (!empty($qf['cities_text'])) {
        foreach (preg_split('/\R/u', (string) $qf['cities_text']) ?: [] as $cLine) {
            $cLine = trim((string) $cLine);
            if ($cLine === '') continue;
            $parts = array_map('trim', explode('|', $cLine));
            if ($parts[0] !== '' && isset($parts[1], $parts[2]) && is_numeric($parts[1]) && is_numeric($parts[2])) {
                $parsedCities[$parts[0]] = [(float) $parts[1], (float) $parts[2]];
            }
        }
    }
    $citiesMap = count($parsedCities) >= 2 ? $parsedCities : $defaultCitiesMap;

    $defaultTypes = [
        'عادية' => ['x' => 1, 'd' => 0],
        'سريعة' => ['x' => 1.6, 'd' => 0],
        'مبرّدة' => ['x' => 1.45, 'd' => 0],
    ];
    $parsedTypes = [];
    if (!empty($qf['types_text'])) {
        foreach (preg_split('/\R/u', (string) $qf['types_text']) ?: [] as $tLine) {
            $tLine = trim((string) $tLine);
            if ($tLine === '') continue;
            $parts = array_map('trim', explode('|', $tLine));
            if ($parts[0] !== '') {
                $mult = isset($parts[1]) && is_numeric($parts[1]) ? max(0.1, (float) $parts[1]) : 1;
                $extraDays = isset($parts[2]) && is_numeric($parts[2]) ? (int) $parts[2] : 0;
                $parsedTypes[$parts[0]] = ['x' => $mult, 'd' => $extraDays];
            }
        }
    }
    $typesMap = !empty($parsedTypes) ? $parsedTypes : $defaultTypes;

    $ratesConfig = [
        'cities' => $citiesMap,
        'base' => isset($qf['rate_base']) && is_numeric($qf['rate_base']) ? (float) $qf['rate_base'] : 60,
        'km' => isset($qf['rate_km']) && is_numeric($qf['rate_km']) ? (float) $qf['rate_km'] : 0.95,
        'min' => isset($qf['rate_min']) && is_numeric($qf['rate_min']) ? (float) $qf['rate_min'] : 95,
        'types' => $typesMap,
    ];

    $defaultTrackSteps = [
        ['title' => 'استلمنا الشحنة', 'description' => 'وصلت مركز الفرز وأخذت رقمها.'],
        ['title' => 'محمّلة', 'description' => 'مكانها محجوز على الشاحنة.'],
        ['title' => 'على الطريق', 'description' => 'السائق في طريقه لمدينة الوصول.'],
        ['title' => 'خرجت للتوصيل', 'description' => 'المندوب يتصل قبل وصوله.'],
        ['title' => 'تم التسليم', 'description' => 'يوصلك تأكيد باسم المستلم.'],
    ];
    $trackSteps = [];
    if (!empty($qf['track_steps_text'])) {
        foreach (preg_split('/\R/u', (string) $qf['track_steps_text']) ?: [] as $sLine) {
            $sLine = trim((string) $sLine);
            if ($sLine === '') continue;
            $parts = array_map('trim', explode('|', $sLine, 2));
            if ($parts[0] !== '') {
                $trackSteps[] = ['title' => $parts[0], 'description' => $parts[1] ?? ''];
            }
        }
    }
    if (empty($trackSteps)) {
        $trackSteps = $defaultTrackSteps;
    }
@endphp

@section('styles')
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="{{ asset('themes/qafila/css/main.css') }}">
<style>
    :root {
        --night: {{ $nightColor }};
        --violet: {{ $violetColor }};
        --lime: {{ $limeColor }};
    }
    body {
        font-family: Rubik, "Rubik Variable", '{{ $site->font_family ?? 'Cairo' }}', Tahoma, sans-serif !important;
        background-color: #ffffff;
        color: var(--ink);
        overflow-x: clip;
    }
    h1 {
        line-height: 1.18 !important;
    }
    .qafila-header-wrap .top {
        position: sticky;
        inset: 0 0 auto;
        top: 0;
        width: 100%;
        margin-bottom: calc(-1 * var(--bar));
    }
    .qafila-partials h2 {
        font-size: clamp(22px, 2.5vw, 32px);
        line-height: 1.35 !important;
    }
    .qafila-partials h3 {
        font-size: 1.125rem;
        line-height: 1.4 !important;
    }
</style>
@endsection

@section('content')
<div class="qafila-shell qafila-header-wrap">
    <header class="top">
        <div class="w">
            <a class="logo" href="#home">
                @if($site->logo)
                    <img src="{{ $site->logo_url }}" alt="{{ $shortBrand }}">
                @else
                    <svg viewBox="0 0 42 28" aria-hidden="true" fill="currentColor">
                        <path d="M10 0h8L8 14l10 14h-8L0 14z" opacity=".45"/>
                        <path d="M22 0h8L20 14l10 14h-8L12 14z" opacity=".7"/>
                        <path d="M34 0h8L32 14l10 14h-8L24 14z"/>
                    </svg>
                @endif
                <span>{{ $shortBrand }}</span>
            </a>

            <nav id="nav" aria-label="القائمة الرئيسية">
                <ul>
                    @if($site->isSectionVisible('services', true))
                        <li><a href="#services">الخدمات</a></li>
                    @endif
                    <li><a href="#quote">الأسعار</a></li>
                    <li><a href="#track-box">تتبّع شحنة</a></li>
                    @foreach($site->publishedPages->where('show_in_nav', true)->take(2) as $navPage)
                        <li><a href="{{ $navPage->url }}">{{ $navPage->title }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <a class="btn" href="#quote">{{ $navBtnText }}</a>

            <button id="menu" type="button" aria-label="القائمة" aria-expanded="false" aria-controls="nav">
                <svg width="26" height="26" viewBox="0 0 26 26" aria-hidden="true">
                    <path d="M3 7h20M3 13h20M3 19h20" stroke="currentColor" stroke-width="2.4"/>
                </svg>
            </button>
        </div>
    </header>

    <main>
        {{-- 1. 3D Scroll-Driven Truck & Kingdom Route Network --}}
        <section class="story" id="home">
            <div class="stage">
                <canvas id="gl" aria-hidden="true"></canvas>
                <div class="cities" aria-hidden="true"></div>

                <div class="cap">
                    <h1>{{ $heroTitle }}</h1>
                    <p>{{ $heroDesc }}</p>
                    <div>
                        <a class="btn" href="#quote">{{ $site->cta_text ?: $navBtnText }}</a>
                        <a class="btn line" href="#track-box">{{ $heroSecondaryText }}</a>
                    </div>
                </div>

                <div class="cap">
                    <h2>{{ $slide2Title }}</h2>
                    <p>{{ $slide2Desc }}</p>
                </div>

                <div class="cap">
                    <h2>{{ $slide3Title }}</h2>
                    <p>{{ $slide3Desc }}</p>
                </div>

                <div class="cap">
                    <h2>{{ $slide4Title }}</h2>
                    <p>{{ $slide4Desc }}</p>
                    <div>
                        <a class="btn" href="#quote">{{ $slide4Btn }}</a>
                    </div>
                </div>

                <div class="dots" aria-hidden="true">
                    <i class="on"></i><i></i><i></i><i></i>
                </div>
            </div>
        </section>

        {{-- 2. Live City-to-City Shipping Calculator & Lead Submission --}}
        <section class="quote band" id="quote">
            <div class="w">
                <div>
                    <h2>{{ $quoteTitle }}</h2>
                    <p>{{ $quoteSubtitle }}</p>
                </div>

                <form class="calc" id="calc" data-api="{{ route('sites.contact', $site->slug) }}" novalidate>
                    @csrf
                    <label>
                        من
                        <select id="from" name="from">
                            @foreach(array_keys($citiesMap) as $idx => $city)
                                <option {{ $idx === 0 ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        إلى
                        <select id="to" name="to">
                            @foreach(array_keys($citiesMap) as $idx => $city)
                                <option {{ $idx === 1 ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="full">
                        <span>الوزن: <output id="kgo" for="kg"></output></span>
                        <input id="kg" name="kg" type="range" min="50" max="20000" step="50" value="1200">
                    </label>

                    <label class="full">
                        نوع الشحن
                        <select id="type" name="type">
                            @foreach(array_keys($typesMap) as $tLabel)
                                <option>{{ $tLabel }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="path full" id="path" aria-hidden="true">
                        <svg viewBox="0 0 64 34" fill="currentColor" aria-hidden="true">
                            <path d="M22 2h40v22H22zM4 13l5-7h10v18H2v-8z"/>
                            <circle cx="12" cy="27" r="5"/>
                            <circle cx="46" cy="27" r="5"/>
                            <circle cx="56" cy="27" r="5"/>
                        </svg>
                        <span id="pa"></span>
                        <span id="pb"></span>
                    </div>

                    <div class="res full">
                        <div>
                            <b id="sum"></b>
                            <small id="eta"></small>
                        </div>
                        <button type="button" class="btn dark" id="want">{{ $quoteWantBtn }}</button>
                    </div>

                    <div class="ask full" id="ask" hidden>
                        <label>
                            الاسم
                            <input id="nm" name="name" autocomplete="name">
                        </label>
                        <label>
                            رقم الجوال
                            <input id="ph" name="phone" type="tel" dir="ltr" placeholder="05xxxxxxxx" autocomplete="tel">
                        </label>
                        <span class="trap" aria-hidden="true">
                            <input name="website_hp" tabindex="-1" autocomplete="off">
                        </span>
                        <button type="submit" class="btn dark full">أرسل الطلب</button>
                    </div>

                    <p class="msg full" id="msg" role="status"></p>
                </form>
            </div>
        </section>

        {{-- 3. Logistics Services List --}}
        @if($site->isSectionVisible('services', true))
        <section class="serv w band" id="services">
            <h2>{{ $servicesHeading }}</h2>
            <ul>
                @foreach($qafilaServices as $srv)
                    <li>
                        <a href="#quote">
                            <h3>{{ $srv['title'] ?? '' }}</h3>
                            <p>{{ $srv['description'] ?? ($srv['desc'] ?? '') }}</p>
                            <svg viewBox="0 0 44 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                <path d="M43 12H3M14 1 3 12l11 11"/>
                            </svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
        @endif

        {{-- 4. Interactive Shipment Tracking --}}
        <section class="track band" id="track-box">
            <div class="w">
                <div>
                    <h2>{{ $trackTitle }}</h2>
                    <form id="track" novalidate>
                        <label class="hide" for="no">رقم الشحنة</label>
                        <input id="no" name="no" placeholder="QF-1024" dir="ltr" autocomplete="off">
                        <button class="btn" type="submit">تتبّع</button>
                    </form>
                    <p id="tm" role="status">{{ $trackHint }}</p>
                </div>

                <ol class="steps">
                    @foreach($trackSteps as $step)
                        <li>
                            <h3>{{ $step['title'] ?? '' }}</h3>
                            <p>{{ $step['description'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Optional Platform Sections (Partners / Countdown / Gallery / Custom Sections from Dashboard) --}}
        <div class="qafila-partials bg-white text-slate-900">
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
    </main>

    {{-- 5. Footer --}}
    <footer class="ft">
        <div class="w">
            <div class="r">
                <h2>{{ $footerCtaTitle }}</h2>
                <a class="btn" href="#quote">{{ $footerCtaBtn }}</a>
            </div>
            <ul>
                @if($site->isSectionVisible('services', true))
                    <li><a href="#services">الخدمات</a></li>
                @endif
                <li><a href="#quote">الأسعار</a></li>
                <li><a href="#track-box">تتبّع شحنة</a></li>
                @foreach($site->publishedPages->take(3) as $pg)
                    <li><a href="{{ $pg->url }}">{{ $pg->title }}</a></li>
                @endforeach
                @if(!empty($site->phone))
                    <li><a href="tel:{{ $site->phone }}" dir="ltr">{{ $site->phone }}</a></li>
                @endif
            </ul>
            <small>{{ $site->footer_text ?: 'ثيم قافلة للشحن والخدمات اللوجستية — الأسعار والمسافات تقديرية حسب المسار والوزن.' }}</small>
        </div>
    </footer>
</div>

<script type="application/json" id="rates">{!! json_encode($ratesConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<script src="{{ asset('themes/qafila/js/site.js') }}"></script>
<script src="{{ asset('themes/qafila/js/three.min.js') }}"></script>
<script src="{{ asset('themes/qafila/js/scene.js') }}"></script>
@endsection
