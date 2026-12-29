@extends('themes.layout')

@php
    $bmImg = static fn (string $file): string => asset('images/themes/basma/img/' . $file);
    $bmVid = static fn (string $file): string => asset('images/themes/basma/vid/' . $file);
    $bm = is_array($site->custom_fields['basma'] ?? null) ? $site->custom_fields['basma'] : [];

    $brandName = trim((string) ($site->business_name ?: 'بسمة'));
    $deepColor = $site->primary_color ?: '#04291F';
    $coralColor = $site->secondary_color ?: '#FF7A66';

    $storySlides = [
        ['clip' => 'smile', 'mode' => 'loop', 'alt' => 'سيدة تبتسم داخل العيادة', 'h' => trim((string) ($site->tagline ?: 'ابتسامتك تبدأ من خطة واضحة')), 'p' => trim((string) ($site->hero_description ?: 'كشف وتصوير رقمي، ثم خطة علاج مكتوبة بمراحلها وتكلفتها قبل ما نبدأ.'))],
        ['clip' => 'braces', 'mode' => 'loop', 'alt' => 'ابتسامة بتقويم أسنان', 'h' => trim((string) ($bm['h1'] ?? 'كل سن يرجع لمكانه')), 'p' => trim((string) ($bm['p1'] ?? 'التقويم يحرّك الأسنان بقوة خفيفة ومحسوبة على مدى أشهر، وتتابع مع طبيبك في زيارات منتظمة.'))],
        ['clip' => 'implant', 'mode' => 'scrub', 'alt' => 'زراعة الأسنان بالتيتانيوم', 'h' => trim((string) ($bm['h2'] ?? 'جذر جديد مكان السن المفقود')), 'p' => trim((string) ($bm['p2'] ?? 'زرعة من التيتانيوم تلتحم بالعظم، ثم دعامة، ثم تاج بلون أسنانك.'))],
        ['clip' => 'shade', 'mode' => 'once', 'alt' => 'دليل درجات تبييض الأسنان', 'h' => trim((string) ($bm['h3'] ?? 'لون أفتح بإشراف الطبيب')), 'p' => trim((string) ($bm['p3'] ?? 'نفحص اللثة والحشوات أولًا، لأن التبييض ما يغيّر لون التيجان والقشور.'))],
        ['clip' => 'clinic', 'mode' => 'once', 'alt' => 'عيادة بسمة لطب الأسنان', 'h' => trim((string) ($bm['h4'] ?? 'الخطوة الأولى كشف واحد')), 'p' => trim((string) ($bm['p4'] ?? 'اختر الطبيب والوقت المناسب، ونأكد لك الموعد على جوالك.'))],
    ];
    $storySteps = ['البداية', 'التقويم', 'الزراعة', 'التبييض', 'الحجز'];
    $storyNote = trim((string) ($bm['note'] ?? 'لقطات توضيحية للعيادة وبرامج العلاج التفاعلية.'));

    $defaultServices = [
        'orthodontics' => ['t' => 'تقويم الأسنان', 'p' => 'معدني أو شفاف، بخطة رقمية توضح لك حركة كل سن.', 'd' => 'من 12 إلى 24 شهرًا', 'c' => 'يبدأ من 6,500 ريال', 'img' => $bmImg('ortho.webp'), 'alt' => 'تقويم الأسنان'],
        'implants'     => ['t' => 'زراعة الأسنان', 'p' => 'زرعة ودعامة وتاج لتعويض السن المفقود.', 'd' => 'من 3 إلى 6 أشهر', 'c' => 'يبدأ من 4,000 ريال', 'img' => $bmImg('implant.webp'), 'alt' => 'زراعة الأسنان'],
        'whitening'    => ['t' => 'تبييض الأسنان', 'p' => 'جلسة في العيادة بعد فحص اللثة والحشوات.', 'd' => 'نحو ساعة', 'c' => 'يبدأ من 900 ريال', 'img' => $bmImg('white.webp'), 'alt' => 'تبييض الأسنان'],
        'veneers'      => ['t' => 'القشور والعدسات', 'p' => 'قشور رقيقة تعدّل شكل السن ولونه.', 'd' => 'من جلستين إلى 3', 'c' => 'يبدأ من 1,200 ريال للسن', 'img' => $bmImg('veneer.webp'), 'alt' => 'القشور والعدسات'],
        'root-canal'   => ['t' => 'علاج الجذور', 'p' => 'تنظيف العصب الملتهب وحشوه للحفاظ على السن.', 'd' => 'جلسة أو جلستين', 'c' => 'يبدأ من 800 ريال', 'img' => $bmImg('canal.webp'), 'alt' => 'علاج الجذور'],
        'kids'         => ['t' => 'أسنان الأطفال', 'p' => 'زيارة هادئة، وتعريف بالأدوات قبل البدء، ومتابعة لظهور الأسنان الدائمة.', 'd' => 'نحو 30 دقيقة', 'c' => 'الكشف من 150 ريال', 'img' => $bmImg('kids.webp'), 'alt' => 'أسنان الأطفال'],
    ];

    $bmServices = $defaultServices;
    if (!empty($site->services) && is_array($site->services) && count($site->services) > 0) {
        $customBm = [];
        $keys = array_keys($defaultServices);
        foreach ($site->services as $idx => $srv) {
            $k = $keys[$idx] ?? ('srv_' . $idx);
            $fallback = $defaultServices[$keys[$idx % count($keys)]];
            $customBm[$k] = [
                't' => $srv['title'] ?? $fallback['t'],
                'p' => $srv['description'] ?? $fallback['p'],
                'd' => $srv['duration'] ?? $fallback['d'],
                'c' => $srv['price'] ?? $fallback['c'],
                'img' => !empty($srv['image']) ? $site->resolveImageUrl((string) $srv['image']) : $fallback['img'],
                'alt' => $srv['title'] ?? $fallback['alt'],
            ];
        }
        $bmServices = $customBm;
    }

    $defaultDoctors = [
        'noura' => ['n' => 'د. نورة السالم', 'r' => 'استشارية تقويم الأسنان', 'days' => 'الأحد والثلاثاء والخميس', 's' => 'orthodontics,kids', 'src' => $bmImg('doc-noura.webp')],
        'fahad' => ['n' => 'د. فهد الحربي', 'r' => 'أخصائي زراعة وجراحة الفم', 'days' => 'السبت والاثنين والأربعاء', 's' => 'implants,root-canal', 'src' => $bmImg('doc-fahad.webp')],
        'layan' => ['n' => 'د. ليان العمري', 'r' => 'أخصائية تركيبات وتجميل', 'days' => 'السبت إلى الأربعاء', 's' => 'whitening,veneers', 'src' => $bmImg('doc-layan.webp')],
        'majed' => ['n' => 'د. ماجد الزيد', 'r' => 'أخصائي أسنان الأطفال', 'days' => 'الأحد إلى الأربعاء', 's' => 'kids,root-canal', 'src' => $bmImg('doc-majed.webp')],
    ];
    $doctors = [];
    if (!empty($bm['doctors']) && is_array($bm['doctors'])) {
        foreach ($bm['doctors'] as $idx => $doc) {
            $keys = array_keys($defaultDoctors);
            $dk = $keys[$idx] ?? ('doc_' . $idx);
            $fb = $defaultDoctors[$keys[$idx % count($keys)]];
            $doctors[$dk] = [
                'n' => $doc['name'] ?? $fb['n'],
                'r' => $doc['role'] ?? $fb['r'],
                'days' => $doc['days'] ?? $fb['days'],
                's' => $doc['services'] ?? $fb['s'],
                'src' => !empty($doc['image']) ? $site->resolveImageUrl((string) $doc['image']) : $fb['src'],
            ];
        }
    } else {
        $doctors = $defaultDoctors;
    }

    $visitSteps = !empty($site->custom_fields['process']) ? $site->custom_fields['process'] : [
        ['time' => '10 دقائق', 'title' => 'نسمعك', 'description' => 'تاريخك الصحي، والأدوية، ووش يضايقك.'],
        ['time' => '10 دقائق', 'title' => 'نصوّر', 'description' => 'كشف وتصوير رقمي حسب حاجتك.'],
        ['time' => '15 دقيقة', 'title' => 'نشرح لك', 'description' => 'الخيارات، والمخاطر المحتملة، وتكلفة كل خيار.'],
        ['time' => 'براحتك', 'title' => 'تقرر أنت', 'description' => 'تاخذ خطتك مكتوبة، وتبدأ وقت ما يناسبك.'],
    ];

    $casesMap = [
        'cold'  => ['l' => 'ألم مع البارد', 't' => 'كشف وأشعة للسن', 's' => 'checkup', 'p' => 'الألم القصير مع البارد له أسباب كثيرة، منها التسوس أو تآكل المينا. الكشف يحدد السبب.'],
        'pain'  => ['l' => 'ألم مستمر', 't' => 'علاج الجذور', 's' => 'root-canal', 'p' => 'الألم المستمر أو اللي يصحّيك من النوم قد يعني التهاب العصب. احجز أقرب موعد ولا تؤجل.'],
        'gone'  => ['l' => 'سن مفقود', 't' => 'زراعة الأسنان', 's' => 'implants', 'p' => 'نصوّر العظم أولًا، وبعدها يشرح لك الطبيب هل الأنسب زرعة أو جسر أو تركيبة متحركة.', 'on' => 1],
        'broke' => ['l' => 'سن مكسور', 't' => 'كشف عاجل للكسر', 's' => 'checkup', 'p' => 'احتفظ بالجزء المكسور إذا لقيته وجيبه معك. العلاج يعتمد على عمق الكسر: حشوة أو قشرة أو تاج.'],
        'crook' => ['l' => 'اعوجاج أو تزاحم', 't' => 'تقويم الأسنان', 's' => 'orthodontics', 'all' => 1, 'p' => 'تصوير رقمي وقياسات، ثم خطة توضح نوع التقويم والمدة المتوقعة.'],
        'color' => ['l' => 'تغيّر اللون', 't' => 'تبييض الأسنان', 's' => 'whitening', 'all' => 1, 'p' => 'نحدد أولًا سبب التصبغ. لو السبب داخلي أو على تاج، يكون الحل غير التبييض.'],
        'blood' => ['l' => 'نزيف اللثة', 't' => 'فحص وتنظيف اللثة', 's' => 'checkup', 'all' => 1, 'p' => 'النزيف المتكرر مع التفريش علامة شائعة على التهاب اللثة. التنظيف المبكر يحميها.'],
        'swell' => ['l' => 'تورم في الوجه', 't' => 'لا تنتظر الموعد', 's' => '', 'all' => 1, 'hot' => 1, 'p' => 'اتصل بالعيادة الآن. وإذا كان مع التورم صعوبة في التنفس أو البلع أو حرارة، توجّه لأقرب طوارئ.'],
    ];

    $faqs = !empty($site->custom_fields['faqs']) ? $site->custom_fields['faqs'] : [
        ['question' => 'كم تستغرق الزيارة الأولى؟', 'answer' => 'غالبًا من 30 إلى 45 دقيقة، وتشمل الكشف والتصوير وشرح الخطة.'],
        ['question' => 'هل زراعة الأسنان مؤلمة؟', 'answer' => 'تتم تحت تخدير موضعي. وقد تحس بانزعاج أو تورم بسيط بعدها لأيام، ويشرح لك الطبيب العناية قبل الإجراء.'],
        ['question' => 'متى أبدأ التقويم لطفلي؟', 'answer' => 'يُنصح بأول تقييم تقويمي في حدود عمر 7 سنوات، والطبيب يحدد إذا كان البدء الآن أو لاحقًا.'],
        ['question' => 'هل التبييض يناسب الجميع؟', 'answer' => 'لا. يحتاج فحصًا أولًا، ولا يغيّر لون التيجان والقشور، وقد يسبب حساسية مؤقتة.'],
        ['question' => 'هل أعرف التكلفة قبل العلاج؟', 'answer' => 'نعم، تستلم خطة مكتوبة فيها المراحل والرسوم قبل ما توافق على أي إجراء.'],
    ];

    $waDigits = preg_replace('/\D/', '', (string) ($site->clean_whatsapp ?: $site->clean_phone ?: ''));
    $phoneVal = $site->phone ?: '0110000000';
    $addrVal = $site->address ?: 'طريق الملك عبدالله، الرياض';
    $hoursVal = $site->working_hours ?: 'السبت إلى الخميس، 10 صباحًا إلى 10 مساءً';
    $licenseVal = trim((string) ($bm['license'] ?? 'ترخيص معتمد'));
@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('themes/basma/style.css') }}">
<style>
    :root {
        --deep: {{ $deepColor }};
        --em: color-mix(in srgb, {{ $deepColor }} 75%, #0e725c);
        --em2: color-mix(in srgb, {{ $deepColor }} 55%, #168f73);
        --coral: {{ $coralColor }};
    }
    body {
        margin: 0;
        background: var(--paper);
        color: var(--ink);
        font: 400 18px/1.65 Tajawal, '{{ $site->font_family ?? 'Cairo' }}', sans-serif !important;
        overflow-x: clip;
    }
    h1, h2, h3 {
        font-family: "El Messiri", '{{ $site->font_family ?? 'Cairo' }}', serif;
    }
    .basma-shell .top {
        position: sticky;
        inset: 0 0 auto;
        top: 0;
        width: 100%;
        margin-bottom: -84px;
    }
    .basma-partials h2 { font-size: clamp(22px, 2.5vw, 32px); line-height: 1.35 !important; }
    .basma-partials h3 { font-size: 1.125rem; line-height: 1.4 !important; }
</style>
@endsection

@section('content')
<div class="basma-shell">
    <a class="skip" href="#main">انتقل للمحتوى</a>

    <header class="top">
        <div class="w">
            <a class="logo" href="#main">
                @if($site->logo)
                    <img src="{{ $site->logo_url }}" alt="{{ $brandName }}" style="height:40px;width:auto">
                @else
                    <span>{{ $brandName }}</span>
                    <svg viewBox="0 0 62 13" aria-hidden="true"><path d="M60 3Q31 18 2 3"/></svg>
                @endif
            </a>

            <nav id="nav" aria-label="القائمة الرئيسية">
                <a href="#case">اختار حالتك</a>
                @if($site->isSectionVisible('services', true))<a href="#services">الخدمات</a>@endif
                @if($site->isSectionVisible('process', true))<a href="#visit">أول زيارة</a>@endif
                <a href="#doctors">الأطباء</a>
                @if($site->isSectionVisible('faq', true))<a href="#faq">أسئلة</a>@endif
            </nav>

            <a class="btn" href="#book">{{ $site->cta_text ?: 'احجز' }}</a>

            <button class="menu" type="button" aria-label="القائمة" aria-controls="nav" aria-expanded="false">
                <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M4 9H28M4 21Q16 31 28 21"/></svg>
            </button>
        </div>
    </header>

    <main id="main">
        {{-- 1. 5-Stage Video & Smile Wipe Story --}}
        <section class="story" aria-label="رحلة العلاج">
            <div class="stage">
                @foreach($storySlides as $i => $c)
                    <div class="clip" data-mode="{{ $c['mode'] }}">
                        @if($i === 0)
                            <picture>
                                <source media="(max-width:900px)" srcset="{{ $bmVid($c['clip'] . '-m.jpg') }}">
                                <img src="{{ $site->hero_image ? $site->hero_image_url : $bmVid($c['clip'] . '.jpg') }}" width="1280" height="720" fetchpriority="high" alt="{{ $c['alt'] }}">
                            </picture>
                        @endif
                        <video muted playsinline preload="none" aria-label="{{ $c['alt'] }}"
                               data-src="{{ $bmVid($c['clip'] . '.mp4') }}"
                               data-m="{{ $bmVid($c['clip'] . '-m.mp4') }}"
                               data-p="{{ $bmVid($c['clip'] . '.jpg') }}"
                               data-pm="{{ $bmVid($c['clip'] . '-m.jpg') }}"
                               {{ $c['mode'] === 'loop' ? 'loop' : '' }}></video>
                    </div>
                @endforeach

                <svg class="edge" aria-hidden="true"><path/></svg>
                <i class="veil"></i>

                @foreach($storySlides as $i => $c)
                    <div class="cap">
                        @if($i === 0)
                            <h1>{{ $c['h'] }}</h1>
                        @else
                            <h2>{{ $c['h'] }}</h2>
                        @endif
                        <p>{{ $c['p'] }}</p>

                        @if($i === 0)
                            <div class="acts">
                                <a class="btn" href="#book">احجز موعدك</a>
                                <a class="btn line" href="#case">اختار حالتك</a>
                            </div>
                        @elseif($i === 2)
                            <ol class="parts"><li>الزرعة</li><li>التاج</li><li>اكتمل السن</li></ol>
                        @elseif($i === 4)
                            <div class="acts"><a class="btn" href="#book">اختر الوقت المناسب</a></div>
                        @endif
                    </div>
                @endforeach

                <p class="note">{{ $storyNote }}</p>
                <div class="rail" role="group" aria-label="مراحل الرحلة">
                    @foreach($storySteps as $t)
                        <button type="button">{{ $t }}</button>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Smile Arch Curve Divider --}}
        <div style="background:var(--paper)">
            <svg class="smile" viewBox="0 0 1000 200" preserveAspectRatio="none" aria-hidden="true">
                <path fill="{{ $deepColor }}" d="M0 0H1000V4Q500 194 0 4Z"/>
            </svg>
        </div>

        {{-- 2. Interactive Tooth Symptom Diagnostic Map --}}
        <section class="case" id="case">
            <div class="w">
                <div class="cast">
                    <svg class="mouth" viewBox="0 0 835 1200" role="radiogroup" aria-label="اختر السن">
                        <image href="{{ $bmImg('mouth.webp') }}" width="835" height="1200"/>
                    </svg>
                </div>
                <div class="r">
                    <h2>{{ $bm['case_title'] ?? 'وين المشكلة؟' }}</h2>
                    <p class="lead">{{ $bm['case_sub'] ?? 'اضغط على السن، واختر اللي تحس فيه. نرشدك للقسم المناسب، والتشخيص يبقى للطبيب.' }}</p>

                    <fieldset class="chips">
                        <legend>وش تلاحظ؟</legend>
                        @foreach($casesMap as $k => $c)
                            <label class="chip">
                                <input type="radio" name="sym" id="sym-{{ $k }}" value="{{ $k }}" {{ !empty($c['on']) ? 'checked' : '' }}>
                                <span>{{ $c['l'] }}</span>
                            </label>
                        @endforeach
                    </fieldset>

                    <div class="res" aria-live="polite">
                        <span class="k" id="rTooth"></span>
                        <h3 id="rT"></h3>
                        <p id="rP"></p>
                        <a class="btn" id="rB" href="#book">احجز لهذه الحالة</a>
                        <a class="btn" id="rTel" href="tel:{{ preg_replace('/\D/', '', $phoneVal) }}" hidden>اتصل: <span dir="ltr">{{ $phoneVal }}</span></a>
                        <small>إرشاد مبدئي، ولا يغني عن الكشف.</small>
                    </div>
                </div>
            </div>
            <script type="application/json" id="cases">{!! json_encode($casesMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        </section>

        {{-- 3. Clinic Services Grid --}}
        @if($site->isSectionVisible('services', true))
        <section class="svc" id="services">
            <div class="w">
                <div class="hd r">
                    <h2>{{ $bm['svc_title'] ?? 'خدمات العيادة' }}</h2>
                    <p>{{ $bm['svc_sub'] ?? 'كل خدمة تبدأ بكشف، وتستلم تكلفتها النهائية مكتوبة قبل الموافقة.' }}</p>
                </div>
                <div class="grid">
                    @foreach($bmServices as $k => $s)
                        <a class="card r" href="#book" data-service="{{ $k }}">
                            <span class="im"><img loading="lazy" src="{{ $s['img'] }}" width="1218" height="674" alt="{{ $s['alt'] }}"></span>
                            <span class="tx">
                                <h3>{{ $s['t'] }}</h3>
                                <p>{{ $s['p'] }}</p>
                                <span class="mt"><span>{{ $s['d'] }}</span><span>{{ $s['c'] }}</span></span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- 4. First Visit Curved Timeline --}}
        @if($site->isSectionVisible('process', true))
        <section class="visit" id="visit">
            <div class="w">
                <h2 class="r">{{ $bm['visit_title'] ?? 'زيارتك الأولى، خطوة بخطوة' }}</h2>
                <div class="path">
                    <svg viewBox="0 0 1200 200" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M1190 30Q600 330 10 30"/>
                        <path class="go" pathLength="1" d="M1190 30Q600 330 10 30"/>
                    </svg>
                </div>
                <ol class="steps">
                    @foreach($visitSteps as $idx => $stp)
                        <li class="r" style="--i:{{ $idx }}">
                            <b>{{ $stp['time'] ?? ('الخطوة ' . ($idx + 1)) }}</b>
                            <h3>{{ $stp['title'] ?? '' }}</h3>
                            <p>{{ $stp['description'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
        @endif

        {{-- 5. Clinic Doctors --}}
        <section class="docs" id="doctors">
            <div class="w">
                <h2 class="r">{{ $bm['docs_title'] ?? 'أطباء العيادة' }}</h2>
                <div class="dg">
                    @php $pal = [['#0b4a3d', '#cdeadd'], ['#ffb9ac', '#7c2013'], ['#157a62', '#eafff6'], ['#cdeadd', '#0b4a3d']]; $di = 0; @endphp
                    @foreach($doctors as $k => $d)
                        @php $c = $pal[$di % 4]; @endphp
                        <article class="doc r" style="--i:{{ $di }}">
                            <div class="ph" style="--c:{{ $c[0] }};--f2:{{ $c[1] }}">
                                @if(!empty($d['src']))
                                    <img loading="lazy" src="{{ $d['src'] }}" alt="{{ $d['n'] }}">
                                @else
                                    <span aria-hidden="true">{{ mb_substr(trim(preg_replace('/^د\.?\s*/u', '', $d['n'])), 0, 1) }}</span>
                                @endif
                                <svg viewBox="0 0 200 50" aria-hidden="true"><path pathLength="1" d="M190 8Q100 66 10 8"/></svg>
                            </div>
                            <h3>{{ $d['n'] }}</h3>
                            <p>{{ $d['r'] }}</p>
                            <p class="dy">{{ $d['days'] }}</p>
                            <button type="button" data-doctor="{{ $k }}" data-service="{{ strtok($d['s'], ',') }}">احجز مع {{ $d['n'] }}</button>
                        </article>
                        @php $di++; @endphp
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 6. Live Booking Ticket Form --}}
        @if($site->isSectionVisible('contact_form', true))
        <section class="book" id="book">
            <div class="w">
                <form id="bForm" novalidate>
                    <h2>{{ $bm['book_title'] ?? 'احجز موعدك' }}</h2>
                    <div class="two">
                        <label class="f">الخدمة
                            <select id="bService" name="service">
                                <option value="">اختر الخدمة</option>
                                <option value="checkup">كشف وتشخيص</option>
                                @foreach($bmServices as $k => $s)
                                    <option value="{{ $k }}">{{ $s['t'] }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="f">الطبيب
                            <select id="bDoctor" name="doctor">
                                <option value="">أول طبيب متاح</option>
                                @foreach($doctors as $k => $d)
                                    <option value="{{ $k }}" data-s="{{ $d['s'] }},checkup">{{ $d['n'] }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <fieldset class="chips" id="bDays"><legend>اليوم</legend></fieldset>
                    <fieldset class="chips" id="bTimes"><legend>الوقت</legend></fieldset>
                    <div class="two">
                        <label class="f">الاسم<input id="bName" name="name" autocomplete="name"></label>
                        <label class="f">الجوال<input id="bPhone" name="phone" type="tel" inputmode="tel" autocomplete="tel" dir="ltr" placeholder="05xxxxxxxx" style="text-align:right"></label>
                    </div>
                    <input type="hidden" id="bNote" name="note">
                    <label class="hp" aria-hidden="true">لا تكتب هنا<input id="bWeb" name="website_hp" tabindex="-1" autocomplete="off"></label>
                    <p class="err" id="bErr" role="alert"></p>
                    <button class="btn" type="submit">أرسل طلب الموعد</button>
                </form>

                <div class="done">
                    <h2 tabindex="-1">وصلتنا بياناتك</h2>
                    <p><strong id="dSum"></strong></p>
                    <p id="dMsg"></p>
                    <div class="acts">
                        <a class="btn" id="dWa" href="#book">راسلنا على واتساب</a>
                        <button class="btn" type="button" id="again">موعد آخر</button>
                    </div>
                </div>

                <aside class="tick" aria-live="polite">
                    <h3>موعدك</h3>
                    <dl>
                        <div><dt>الخدمة</dt><dd id="tS"></dd></div>
                        <div><dt>الطبيب</dt><dd id="tD"></dd></div>
                        <div><dt>الموعد</dt><dd id="tW"></dd></div>
                    </dl>
                    <svg viewBox="0 0 400 110" aria-hidden="true"><path d="M20 30Q200 30 380 30"/></svg>
                    <small>الابتسامة تكتمل مع بيانات الحجز. نتواصل معك لتأكيد الموعد.</small>
                </aside>
            </div>
        </section>
        @endif

        {{-- 7. FAQ & Contact --}}
        @if($site->isSectionVisible('faq', true))
        <section class="faq" id="faq">
            <div class="w">
                <div class="r">
                    <h2>{{ $bm['faq_title'] ?? 'أسئلة قبل الزيارة' }}</h2>
                    <div class="ct">
                        <p><b>العنوان</b><span>{{ $addrVal }}</span></p>
                        <p><b>ساعات العمل</b><span>{{ $hoursVal }}</span></p>
                        <p><b>الهاتف</b><a href="tel:{{ preg_replace('/\D/', '', $phoneVal) }}" dir="ltr">{{ $phoneVal }}</a></p>
                    </div>
                </div>
                <div class="r">
                    @foreach($faqs as $n => $q)
                        <details {{ $n === 0 ? 'open' : '' }}>
                            <summary>{{ $q['question'] ?? '' }}</summary>
                            <p>{{ $q['answer'] ?? '' }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- Optional Platform Sections --}}
        <div class="basma-partials bg-white text-slate-900">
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

    {{-- 8. Footer --}}
    <footer>
        <div class="w">
            <div class="big">
                <p>{{ $bm['footer_cta'] ?? 'نشوفك في العيادة' }}</p>
                <a class="btn" href="#book">احجز موعدك</a>
            </div>
            <div class="bt">
                <span>{{ $brandName }} لطب الأسنان</span>
                <span>{{ $addrVal }}</span>
                <a href="tel:{{ preg_replace('/\D/', '', $phoneVal) }}" dir="ltr">{{ $phoneVal }}</a>
                <span>ترخيص وزارة الصحة: {{ $licenseVal }}</span>
                @foreach($site->publishedPages->take(3) as $pg)
                    <a href="{{ $pg->url }}">{{ $pg->title }}</a>
                @endforeach
            </div>
        </div>
    </footer>
</div>

<script>
window.BASMA = {
    times: ['10:00', '11:30', '16:00', '17:30', '19:00', '20:30'],
    off: [5],
    wa: @json($waDigits),
    ajax: @json(route('sites.contact', $site->slug)),
    csrf: @json(csrf_token())
};
</script>
<script src="{{ asset('themes/basma/js/app.js') }}"></script>
@endsection
