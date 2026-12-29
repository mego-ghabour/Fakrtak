@extends('themes.layout')

@php
    $mdImg = static fn (string $file): string => asset('images/themes/madar/' . $file);
    $md = is_array($site->custom_fields['madar'] ?? null) ? $site->custom_fields['madar'] : [];

    $brandName = trim((string) ($site->business_name ?: 'مدار'));
    $brandColor = $site->primary_color ?: '#0F7A54';
    $accentColor = $site->secondary_color ?: '#F4C95D';
    $currency = $site->effective_commerce['currency'] ?? 'ر.س';

    $eyebrow = trim((string) ($site->hero_badge ?: 'صيانة وتنظيف منزلي في مدينتك'));
    $heroTitle1 = trim((string) ($md['hero_line1'] ?? ($site->tagline ?: 'بيتك مرتاح.')));
    $heroTitle2 = trim((string) ($md['hero_line2'] ?? 'وإحنا نتكفّل.'));
    $heroDesc = trim((string) ($site->hero_description ?: 'احجز فني موثوق في دقيقة، بسعر واضح قبل ما يوصلك.'));
    $heroImg = $site->hero_image ? $site->hero_image_url : $mdImg('hero.webp');

    $defaultServices = [
        ['id' => 'ac', 'title' => 'تنظيف وصيانة المكيفات', 'description' => 'غسيل وفحص كامل في زيارة واحدة.', 'price' => 99, 'image' => $mdImg('ac.webp')],
        ['id' => 'sofa', 'title' => 'تنظيف الكنب والسجاد', 'description' => 'غسيل عميق بالبخار وإزالة البقع.', 'price' => 149, 'image' => $mdImg('sofa.webp')],
        ['id' => 'plumbing', 'title' => 'السباكة وتركيب الخلاطات', 'description' => 'إصلاح تسريبات وتركيب مع ضمان.', 'price' => 79, 'image' => $mdImg('plumbing.webp')],
    ];

    $customSrvs = is_array($site->services) && count($site->services) > 0 ? $site->services : null;
    $madarServices = [];
    if ($customSrvs) {
        foreach ($customSrvs as $idx => $s) {
            $fallback = $defaultServices[$idx % count($defaultServices)];
            $numPrice = (float) preg_replace('/[^\d.]/', '', (string) ($s['price'] ?? ''));
            $madarServices[] = [
                'id' => 'srv_' . $idx,
                'title' => $s['title'] ?? $fallback['title'],
                'description' => $s['description'] ?? ($s['desc'] ?? $fallback['description']),
                'price' => $numPrice > 0 ? $numPrice : $fallback['price'],
                'image' => !empty($s['image']) ? $site->resolveImageUrl((string) $s['image']) : $fallback['image'],
            ];
        }
    } else {
        $madarServices = $defaultServices;
    }

    $stats = !empty($site->custom_fields['stats']) ? $site->custom_fields['stats'] : [
        ['label' => 'طلب مكتمل', 'value' => '+12K'],
        ['label' => 'متوسط التقييم', 'value' => '4.9'],
        ['label' => 'دقيقة لأقرب موعد', 'value' => '60'],
        ['label' => 'يوم ضمان على الخدمة', 'value' => '30'],
    ];

    $steps = !empty($site->custom_fields['process']) ? $site->custom_fields['process'] : [
        ['title' => 'اختر الخدمة', 'description' => 'حدّد نوع الخدمة ومدينتك وشوف السعر قبل ما تأكد.'],
        ['title' => 'يوصلك الفني', 'description' => 'تتابع وصوله، وتعرف اسمه وتقييمه.'],
        ['title' => 'ادفع بعد الرضا', 'description' => 'تراجع الشغل بنفسك، وبعدها تدفع والضمان يبدأ.'],
    ];

    $defaultPlans = [
        ['title' => 'زيارة واحدة', 'price' => '99 ر.س', 'note' => 'تدفع مرة واحدة فقط', 'best' => false, 'features' => ['خدمة واحدة من اختيارك', 'سعر ثابت قبل الزيارة', 'ضمان 30 يوم']],
        ['title' => 'الباقة الشهرية', 'price' => '199 ر.س', 'note' => 'لكل شهر، تقدر توقفها في أي وقت', 'best' => true, 'features' => ['زيارتين في الشهر', 'أولوية في المواعيد', 'ضمان على الخدمة']],
        ['title' => 'الباقة السنوية', 'price' => '1,990 ر.س', 'note' => 'توفير شهرين عن الشهرية', 'best' => false, 'features' => ['زيارتين كل شهر', 'فني ثابت لبيتك', 'ضمان طول مدة الباقة']],
    ];
    $plans = is_array($md['plans'] ?? null) && count($md['plans']) > 0 ? $md['plans'] : $defaultPlans;

    $reviews = !empty($site->testimonials) ? $site->testimonials : [
        ['name' => 'أبو فيصل، الرياض', 'quote' => 'الفني وصل في الوقت تماماً وكان شغل المكيفات نظيف وبنفس السعر المعلن دون أي زيادة.'],
        ['name' => 'أم سارة، جدة', 'quote' => 'غسيل الكنب بالبخار رجّعه كأنه جديد، والتواصل عبر الواتساب وتأكيد الموعد كان سريع ومريح.'],
        ['name' => 'فهد السبيعي، الدمام', 'quote' => 'أكثر شيء عجبني وضوح السعر قبل الحجز وضمان 30 يوم مع الفاتورة الإلكترونية.'],
    ];

    $faqs = !empty($site->custom_fields['faqs']) ? $site->custom_fields['faqs'] : [
        ['question' => 'كيف أحجز موعد؟', 'answer' => 'اختر الخدمة والمدينة والوقت من نموذج الحجز أدناه، وراجع السعر قبل التأكيد.'],
        ['question' => 'هل السعر يتغير بعد الزيارة؟', 'answer' => 'السعر المعلن هو سعر الخدمة الأساسية. لو احتجت قطع أو أعمال إضافية، الفني يبلغك بتكلفتها قبل ما يبدأ.'],
        ['question' => 'ماذا يغطي الضمان؟', 'answer' => 'يغطي إعادة الزيارة لو تكررت نفس المشكلة خلال مدة الضمان.'],
        ['question' => 'هل أقدر ألغي أو أغيّر الموعد؟', 'answer' => 'نعم، تواصل معنا قبل الموعد ونغيّره لك.'],
    ];

    $citiesList = array_values(array_filter(array_map('trim', explode('،', (string) ($md['cities_csv'] ?? 'الرياض، جدة، الدمام')))));
    if (empty($citiesList)) $citiesList = ['الرياض', 'جدة', 'الدمام'];
    $waDigits = preg_replace('/\D/', '', (string) ($site->clean_whatsapp ?: $site->clean_phone ?: ''));
    $ctaData = $site->effective_cta;
@endphp

@section('styles')
<link rel="stylesheet" href="{{ asset('themes/madar/css/tokens.css') }}">
<link rel="stylesheet" href="{{ asset('themes/madar/css/theme.css') }}">
<style>
    :root {
        --brand: {{ $brandColor }};
        --accent: {{ $accentColor }};
        --brand-deep: color-mix(in srgb, {{ $brandColor }} 48%, #06120d);
        --brand-soft: color-mix(in srgb, {{ $brandColor }} 12%, #fff);
    }
    body {
        background: var(--page);
        color: var(--ink);
        font: 400 1rem/1.75 Alexandria, '{{ $site->font_family ?? 'Cairo' }}', Tahoma, Arial, sans-serif !important;
        overflow-x: clip;
    }
    h1 { line-height: 1.32 !important; }
    h2 { line-height: 1.42 !important; }
    .madar-partials h2 { font-size: clamp(22px, 2.5vw, 32px); }
    .madar-partials h3 { font-size: 1.125rem; }
</style>
@endsection

@section('content')
<div class="madar-shell">
    <a class="skip" href="#main">انتقل إلى المحتوى</a>

    <header class="top wrap" data-section="header">
        <div class="bar">
            <a class="logo" href="#main">
                @if($site->logo)
                    <img src="{{ $site->logo_url }}" alt="{{ $brandName }}" style="height:36px;width:auto;object-fit:contain">
                @else
                    <i></i>
                @endif
                <span data-brand>{{ $brandName }}</span>
            </a>

            <nav class="nav" id="nav" aria-label="القائمة الرئيسية">
                @if($site->isSectionVisible('services', true))<a href="#services">الخدمات</a>@endif
                @if($site->isSectionVisible('process', true))<a href="#how">كيف نعمل</a>@endif
                <a href="#plans">الباقات</a>
                @if($site->isSectionVisible('testimonials', true))<a href="#reviews">آراء العملاء</a>@endif
                @if($site->isSectionVisible('faq', true))<a href="#faq">الأسئلة</a>@endif
            </nav>

            <div class="acts">
                @if($site->phone)
                    <a class="tel" dir="ltr" href="tel:{{ preg_replace('/\s+/', '', $site->phone) }}" data-phone>{{ $site->phone }}</a>
                @endif
                <a class="btn" href="#book-now">
                    <span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg></span>
                    {{ $site->cta_text ?: 'احجز الآن' }}
                </a>
            </div>

            <button class="menu" type="button" aria-label="القائمة" aria-expanded="false" aria-controls="nav">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg>
            </button>
        </div>
    </header>

    <main id="main">
        {{-- 1. Hero + Quick Booking Strip --}}
        <section class="hero wrap" data-section="hero">
            <img src="{{ $heroImg }}" alt="{{ $brandName }}" width="1536" height="1024" fetchpriority="high">
            <div class="copy">
                <p class="eyebrow">{{ $eyebrow }}</p>
                <h1>{{ $heroTitle1 }} <b>{{ $heroTitle2 }}</b></h1>
                <p>{{ $heroDesc }}</p>
                <div class="btns">
                    <a class="btn accent" href="#book-now">
                        {{ $site->cta_text ?: 'احجز الآن' }}
                        <span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg></span>
                    </a>
                    @if($waDigits)
                        <a class="btn light" href="{{ route('sites.whatsapp', $site->slug) }}" target="_blank" rel="noopener">
                            كلّمنا واتساب
                            <span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"/></svg></span>
                        </a>
                    @endif
                </div>
            </div>

            <form class="quick" action="#book-now" method="get" aria-label="حجز سريع" id="mdQuickBar">
                <label>الخدمة<select name="service" id="mdQuickSrv"></select></label>
                <label>المدينة<select name="city" id="mdQuickCity">@foreach($citiesList as $ct)<option value="{{ $ct }}">{{ $ct }}</option>@endforeach</select></label>
                <label>اليوم<select name="date" id="mdQuickDate"></select></label>
                <button class="btn" type="submit">اختر الوقت<span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg></span></button>
            </form>
        </section>

        {{-- 2. Stats --}}
        @if($site->isSectionVisible('stats', true))
        <section class="section wrap" data-section="stats" aria-label="أرقام">
            <dl class="stats">
                @foreach($stats as $st)
                    <div><dt>{{ $st['label'] ?? '' }}</dt><dd dir="ltr">{{ $st['value'] ?? '' }}</dd></div>
                @endforeach
            </dl>
        </section>
        @endif

        {{-- 3. Services --}}
        @if($site->isSectionVisible('services', true))
        <section class="section wrap" id="services" data-section="services">
            <div class="head">
                <h2>{{ $md['services_title'] ?? 'كل اللي يحتاجه بيتك،' }} <em>{{ $md['services_em'] ?? 'بسعر معلن.' }}</em></h2>
                <p class="lead">{{ $md['services_sub'] ?? 'السعر ظاهر على كل خدمة، من غير مفاجآت بعد الزيارة.' }}</p>
            </div>
            <div class="grid">
                @foreach($madarServices as $s)
                    <a class="card" href="#book-now" onclick="document.querySelector('input[name=service][value={{ json_encode($s['id']) }}]')?.click()">
                        <img src="{{ $s['image'] }}" alt="{{ $s['title'] }}" width="842" height="528" loading="lazy">
                        <div class="body">
                            <h3>{{ $s['title'] }}</h3>
                            <p>{{ $s['description'] }}</p>
                            <div class="foot">
                                <span>يبدأ من <span>{{ number_format((float) $s['price'], 0) }} {{ $currency }}</span></span>
                                <span class="go"><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg></span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- 4. How It Works Steps --}}
        @if($site->isSectionVisible('process', true))
        <section class="section wrap panel" id="how" data-section="steps">
            <div class="head">
                <h2>{{ $md['steps_title'] ?? 'ثلاث خطوات' }} <em>{{ $md['steps_em'] ?? 'وخلصنا.' }}</em></h2>
                <p class="lead">{{ $md['steps_sub'] ?? 'من الحجز للضمان، وإنت متابع كل حاجة.' }}</p>
            </div>
            <ol class="grid">
                @foreach($steps as $i => $stp)
                    <li class="step">
                        <strong>{{ $i + 1 }}</strong>
                        <h3>{{ $stp['title'] ?? '' }}</h3>
                        <p>{{ $stp['description'] ?? '' }}</p>
                    </li>
                @endforeach
            </ol>
        </section>
        @endif

        {{-- 5. Plans --}}
        <section class="section wrap" id="plans" data-section="plans">
            <div class="head">
                <h2>{{ $md['plans_title'] ?? 'باقات توفّر عليك' }} <em>{{ $md['plans_em'] ?? 'طول السنة.' }}</em></h2>
                <p class="lead">{{ $md['plans_sub'] ?? 'اختر اللي يناسب بيتك، وغيّرها وقت ما تحب.' }}</p>
            </div>
            <div class="grid">
                @foreach($plans as $pl)
                    <article class="plan {{ !empty($pl['best']) ? 'best' : '' }}">
                        <h3>{{ $pl['title'] ?? '' }}</h3>
                        <p class="price">{{ $pl['price'] ?? '' }}</p>
                        <p class="note">{{ $pl['note'] ?? '' }}</p>
                        <ul class="ticks">
                            @foreach((array) ($pl['features'] ?? []) as $ft)
                                <li><svg class="i t" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>{{ $ft }}</li>
                            @endforeach
                        </ul>
                        <a class="btn {{ !empty($pl['best']) ? 'accent' : '' }}" href="#book-now">
                            احجز الآن
                            <span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg></span>
                        </a>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- 6. In-Page Live Booking Section --}}
        @if($site->isSectionVisible('contact_form', true))
        <section class="section wrap" id="book-now">
            <div class="head">
                <h2>{{ $md['book_title'] ?? 'احجز موعدك' }} <em>{{ $md['book_em'] ?? 'في دقيقة.' }}</em></h2>
                <p class="lead">{{ $md['book_sub'] ?? 'اختر الخدمة والمدينة واليوم والساعة المتاحة مع ملخص السعر الفوري.' }}</p>
            </div>
            <div class="book">
                <form id="booking" class="form" action="{{ route('sites.contact', $site->slug) }}" method="post">
                    @csrf
                    <fieldset class="block"><legend>1. اختر الخدمة</legend><div class="opts" id="services"></div></fieldset>
                    <fieldset class="block"><legend>2. المدينة واليوم والوقت</legend>
                        <div class="fields" style="margin-bottom:16px">
                            <label class="field full">المدينة<select name="city"></select></label>
                        </div>
                        <div class="opts days" id="days"></div>
                        <div class="opts times" id="times"></div>
                    </fieldset>
                    <fieldset class="block"><legend>3. بيانات التواصل والعنوان</legend>
                        <div class="fields">
                            <label class="field">الاسم<input name="name_" required placeholder="الاسم الكامل"></label>
                            <label class="field">رقم الجوال<input name="phone" type="tel" dir="ltr" required placeholder="05xxxxxxxx"></label>
                            <label class="field full">العنوان بالتفصيل<input name="address" required placeholder="الحي، الشارع، رقم المبنى"></label>
                        </div>
                    </fieldset>
                </form>

                <aside class="sum" aria-live="polite">
                    <h2>ملخص الحجز</h2>
                    <dl>
                        <div><dt>الخدمة</dt><dd data-sum="service">لم يُحدد</dd></div>
                        <div><dt>المدينة</dt><dd data-sum="city">لم يُحدد</dd></div>
                        <div><dt>اليوم</dt><dd data-sum="date">لم يُحدد</dd></div>
                        <div><dt>الساعة</dt><dd data-sum="time">لم يُحدد</dd></div>
                    </dl>
                    <p class="total" data-sum="total">0 {{ $currency }}</p>
                    <button class="btn accent" type="submit" form="booking">تأكيد وإرسال الطلب<span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg></span></button>
                    <p class="msg" role="status"></p>
                    <small>الدفع بعد إتمام الخدمة وبضمان 30 يوم.</small>
                </aside>
            </div>
        </section>
        @endif

        {{-- 7. Reviews --}}
        @if($site->isSectionVisible('testimonials', true))
        <section class="section wrap" id="reviews" data-section="reviews">
            <div class="head">
                <h2>{{ $md['reviews_title'] ?? 'عملاؤنا' }} <em>{{ $md['reviews_em'] ?? 'يحكون.' }}</em></h2>
                <p class="lead">{{ $md['reviews_sub'] ?? 'آراء موثقة من عملاء اكتملت طلباتهم.' }}</p>
            </div>
            <div class="grid">
                @foreach($reviews as $rv)
                    <figure class="review">
                        <div class="stars" role="img" aria-label="خمس نجوم من خمس">
                            @for($s = 0; $s < 5; $s++)
                                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.12 2.12 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.12 2.12 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.12 2.12 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.12 2.12 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.12 2.12 0 0 0 1.597-1.16z"/></svg>
                            @endfor
                        </div>
                        <blockquote>{{ $rv['quote'] ?? '' }}</blockquote>
                        <figcaption>{{ $rv['name'] ?? '' }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
        @endif

        {{-- 8. FAQ --}}
        @if($site->isSectionVisible('faq', true))
        <section class="section wrap faq" id="faq" data-section="faq">
            <div class="head">
                <h2>{{ $md['faq_title'] ?? 'أسئلة قبل أول حجز' }}</h2>
                <p class="lead">{{ $md['faq_sub'] ?? 'ما لقيت إجابتك؟ كلّمنا ونرد عليك.' }}</p>
                @if($waDigits)
                    <a class="btn light" href="{{ route('sites.whatsapp', $site->slug) }}" target="_blank" rel="noopener">
                        كلّمنا واتساب
                        <span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"/></svg></span>
                    </a>
                @endif
            </div>
            <div class="qs">
                @foreach($faqs as $fq)
                    <details>
                        <summary>{{ $fq['question'] ?? '' }}<span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg></span></summary>
                        <p>{{ $fq['answer'] ?? '' }}</p>
                    </details>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Optional Platform Sections --}}
        <div class="madar-partials">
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

        {{-- 9. CTA Panel --}}
        @if($site->isSectionVisible('cta', true))
        <section class="section wrap panel cta" data-section="cta">
            <h2>{{ $ctaData['title'] ?? 'جاهز تريّح بيتك؟' }}</h2>
            <p class="lead">{{ $ctaData['subtitle'] ?? 'اختر أقرب موعد متاح. الحجز مجاني والدفع بعد الخدمة.' }}</p>
            <div class="btns">
                <a class="btn accent" href="#book-now">{{ $ctaData['button_text'] ?? 'احجز الآن' }}<span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg></span></a>
                @if($waDigits)
                    <a class="btn light" href="{{ route('sites.whatsapp', $site->slug) }}" target="_blank" rel="noopener">كلّمنا واتساب<span><svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"/></svg></span></a>
                @endif
            </div>
        </section>
        @endif
    </main>

    {{-- 10. Footer --}}
    <footer class="footer" data-section="footer">
        <div class="wrap">
            <div class="cols">
                <div class="about">
                    <a class="logo" href="#main"><i></i><span data-brand>{{ $brandName }}</span></a>
                    <p>{{ $site->footer_text ?: 'خدمات صيانة وتنظيف منزلي، بفنيين موثوقين وأسعار معلنة.' }}</p>
                </div>
                <div>
                    <h2>الخدمات</h2>
                    <ul>
                        @foreach($madarServices as $s)
                            <li><a href="#book-now">{{ $s['title'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h2>روابط سريعة</h2>
                    <ul>
                        <li><a href="#plans">الباقات</a></li>
                        <li><a href="#faq">الأسئلة</a></li>
                        <li><a href="#book-now">احجز موعد</a></li>
                        @foreach($site->publishedPages->take(3) as $pg)
                            <li><a href="{{ $pg->url }}">{{ $pg->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h2>تواصل معنا</h2>
                    <ul>
                        @if($site->phone)<li><a dir="ltr" href="tel:{{ preg_replace('/\s+/', '', $site->phone) }}" data-phone>{{ $site->phone }}</a></li>@endif
                        <li>{{ $site->working_hours ?: 'السبت إلى الخميس' }}</li>
                    </ul>
                </div>
            </div>
            <p class="copy-r">© {{ date('Y') }} <span data-brand>{{ $brandName }}</span>. جميع الحقوق محفوظة.</p>
        </div>
    </footer>
</div>

@php
    $madarJsServices = array_values(array_map(fn ($s) => ['id' => $s['id'], 'name' => $s['title'], 'price' => $s['price']], $madarServices));
@endphp
<script>
window.MADAR = {
    brand: @json($brandName),
    phone: @json($site->phone ?: '9200 00000'),
    whatsapp: @json($waDigits),
    currency: @json($currency),
    services: @json($madarJsServices),
    cities: {!! json_encode($citiesList, JSON_UNESCAPED_UNICODE) !!},
    times: ["09:00", "11:00", "13:00", "15:00", "17:00", "19:00"],
    daysAhead: 7,
    closedDays: [5]
};
</script>
<script src="{{ asset('themes/madar/js/theme.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const qForm = document.getElementById('mdQuickBar');
    const bForm = document.getElementById('booking');
    if (qForm && bForm) {
        qForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const sv = qForm.querySelector('[name=service]')?.value;
            const ct = qForm.querySelector('[name=city]')?.value;
            const dt = qForm.querySelector('[name=date]')?.value;
            if (sv) bForm.querySelector(`input[name=service][value="${sv}"]`)?.click();
            if (ct && bForm.city) bForm.city.value = ct;
            if (dt) bForm.querySelector(`input[name=date][value="${dt}"]`)?.click();
            bForm.dispatchEvent(new Event('change', { bubbles: true }));
            document.getElementById('book-now')?.scrollIntoView({ behavior: 'smooth' });
        });
    }
    document.addEventListener('madar:booking', async (e) => {
        e.preventDefault();
        const x = e.detail;
        const msg = document.querySelector('.sum .msg');
        if (msg) msg.textContent = 'جاري تسجيل حجزك...';
        try {
            const r = await fetch(@json(route('sites.contact', $site->slug)), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                body: JSON.stringify({
                    name: x.name,
                    phone: x.phone,
                    service: x.service ? x.service.name : 'صيانة منزلية',
                    appointment_date: x.date,
                    appointment_time: x.time,
                    message: `المدينة: ${x.city} — العنوان: ${x.address}`
                })
            });
            const d = await r.json();
            if (r.ok && msg) {
                msg.textContent = `تم استلام طلبك رقم #${d.id} بنجاح! سنتواصل معك لتأكيد الموعد.`;
                bForm.reset();
            } else if (msg) {
                msg.textContent = d.message || 'يرجى التحقق من البيانات والمحاولة مجدداً.';
            }
        } catch (_) {
            if (msg) msg.textContent = 'حدث خطأ أثناء الاتصال بالخادم.';
        }
    });
});
</script>
@endsection
