@extends('themes.layout')

@php
    $trImg = static fn (string $file): string => asset('images/themes/ters/' . $file);
    $tr = is_array($site->custom_fields['ters'] ?? null) ? $site->custom_fields['ters'] : [];

    $brandName = trim((string) ($site->business_name ?: 'تِرس'));
    $redHex = $site->primary_color ?: '#E1101F';
    $wineHex = $site->secondary_color ?: '#3D0408';
    $sunHex = trim((string) ($tr['accent_sun'] ?? '#FFC90A')) ?: '#FFC90A';
    $currency = $site->effective_commerce['currency'] ?? 'ر.س';

    $heroLine1 = trim((string) ($tr['hero_line1'] ?? ($site->tagline ? explode('،', $site->tagline)[0] : 'فكّ السيارة،')));
    $heroLine2 = trim((string) ($tr['hero_line2'] ?? (str_contains((string) $site->tagline, '،') ? trim((string) Str::after($site->tagline, '،')) : 'واختر قطعتك')));
    $heroDesc = trim((string) ($site->hero_description ?: 'مرّر لتحت وشوف طقم العجلة قطعة قطعة، بالاسم والسعر.'));
    $heroPrimaryBtn = trim((string) ($site->cta_text ?: 'قطع سيارتي'));
    $heroSecondaryBtn = trim((string) ($tr['hero_secondary_text'] ?? 'كل القطع'));

    $kitTitle = trim((string) ($tr['kit_title'] ?? 'طقم العجلة الأمامي كامل'));
    $kitBtn = trim((string) ($tr['kit_btn'] ?? 'أضف الخمس قطع، 3,175 ر.س'));

    $defaultKitParts = [
        'wheel' => ['name' => 'الجنط والإطار', 'price' => '1,150 ر.س'],
        'disc' => ['name' => 'الهوب', 'price' => '310 ر.س'],
        'pads' => ['name' => 'الفحمات', 'price' => '185 ر.س'],
        'caliper' => ['name' => 'الكليبر', 'price' => '890 ر.س'],
        'coilover' => ['name' => 'المساعد', 'price' => '640 ر.س'],
    ];
    $kitParts = [];
    foreach ($defaultKitParts as $pk => $pv) {
        $customP = $tr['kit_parts'][$pk] ?? [];
        $kitParts[$pk] = [
            'name' => trim((string) ($customP['name'] ?? '')) ?: $pv['name'],
            'price' => trim((string) ($customP['price'] ?? '')) ?: $pv['price'],
        ];
    }

    $defaultCatalog = [
        ['k' => 'caliper', 'c' => 'brakes', 'n' => 'كليبر فرامل أمامي 6 بستم', 's' => 'TR-4106', 'p' => 890, 'd' => [['الخامة', 'ألمنيوم مطلي'], ['الجهة', 'أمامي يمين'], ['الضمان', 'سنة']], 'img' => $trImg('caliper.webp')],
        ['k' => 'disc', 'c' => 'brakes', 'n' => 'هوب فرامل مهوّى ومثقّب', 's' => 'TR-4021', 'p' => 310, 'd' => [['القطر', '330 مم'], ['النوع', 'مهوّى ومثقّب'], ['الضمان', 'سنة']], 'img' => $trImg('disc.webp')],
        ['k' => 'pads', 'c' => 'brakes', 'n' => 'فحمات فرامل سيراميك', 's' => 'TR-4033', 'p' => 185, 'd' => [['الخامة', 'سيراميك'], ['العدد', 'طقم 4 قطع'], ['الضمان', '6 أشهر']], 'img' => $trImg('pads.webp')],
        ['k' => 'coilover', 'c' => 'susp', 'n' => 'مساعد مع سبرنق قابل للضبط', 's' => 'TR-5210', 'p' => 640, 'd' => [['الموقع', 'أمامي'], ['الضبط', 'ارتفاع وصلابة'], ['الضمان', 'سنتين']], 'img' => $trImg('coilover.webp')],
        ['k' => 'wheel', 'c' => 'wheels', 'n' => 'جنط ألمنيوم 18 مع الإطار', 's' => 'TR-6018', 'p' => 1150, 'd' => [['المقاس', '18 بوصة'], ['عدد المسامير', '5'], ['الضمان', 'سنة']], 'img' => $trImg('wheel.webp')],
        ['k' => 'filter', 'c' => 'engine', 'n' => 'فلتر زيت', 's' => 'TR-1007', 'p' => 38, 'd' => [['النوع', 'لولبي'], ['التبديل', 'مع كل غيار زيت'], ['الضمان', 'ضد عيوب الصنع']], 'img' => $trImg('filter.webp')],
        ['k' => 'plug', 'c' => 'engine', 'n' => 'بوجي إيريديوم', 's' => 'TR-1044', 'p' => 62, 'd' => [['الخامة', 'إيريديوم'], ['البيع', 'بالحبة'], ['الضمان', '6 أشهر']], 'img' => $trImg('plug.webp')],
        ['k' => 'headlight', 'c' => 'lights', 'n' => 'شمعة أمامية LED', 's' => 'TR-7302', 'p' => 1280, 'd' => [['الجهة', 'يسار'], ['الإضاءة', 'LED مع نهاري'], ['الضمان', 'سنة']], 'img' => $trImg('headlight.webp')],
    ];

    $catalog = [];
    if (!empty($tr['products']) && is_array($tr['products'])) {
        foreach ($tr['products'] as $idx => $cp) {
            $k = $cp['k'] ?? ('part' . $idx);
            $fallback = $defaultCatalog[$idx % count($defaultCatalog)];
            $imgUrl = !empty($cp['img']) ? $site->resolveImageUrl((string) $cp['img']) : $fallback['img'];
            $catalog[] = [
                'k' => $k,
                'c' => $cp['c'] ?? $fallback['c'],
                'n' => $cp['n'] ?? $fallback['n'],
                's' => $cp['s'] ?? $fallback['s'],
                'p' => (float) ($cp['p'] ?? $fallback['p']),
                'd' => $fallback['d'],
                'img' => $imgUrl,
            ];
        }
    } elseif ($site->availableProducts->count() > 0) {
        $catMap = ['brakes', 'susp', 'wheels', 'engine', 'lights'];
        foreach ($site->availableProducts as $idx => $prod) {
            $fallback = $defaultCatalog[$idx % count($defaultCatalog)];
            $catalog[] = [
                'k' => 'p' . $prod->id,
                'c' => $catMap[$idx % count($catMap)],
                'n' => $prod->name,
                's' => 'TR-' . (1000 + $prod->id),
                'p' => (float) ($prod->effective_price ?? $prod->price ?? 0),
                'd' => [['القسم', $prod->category ?: 'قطع غيار'], ['الضمان', 'معتمد']],
                'img' => $prod->image ? $prod->image_url : $fallback['img'],
            ];
        }
    } else {
        $catalog = $defaultCatalog;
    }

    $shopTitle = trim((string) ($tr['shop_title'] ?? 'الأكثر طلبًا'));
    $fitTitle = trim((string) ($tr['fit_title'] ?? 'وش سيارتك؟'));

    $defaultCars = [
        'تويوتا' => ['كامري' => [2012, 2026], 'هايلكس' => [2010, 2026], 'كورولا' => [2010, 2026]],
        'هيونداي' => ['إلنترا' => [2012, 2026], 'سوناتا' => [2012, 2026], 'توسان' => [2014, 2026]],
        'نيسان' => ['باترول' => [2010, 2026], 'صني' => [2012, 2026]],
        'فورد' => ['تورس' => [2013, 2026], 'إكسبلورر' => [2012, 2026]],
    ];
    $carsMap = [];
    if (!empty($tr['cars_text'])) {
        foreach (preg_split('/\R/u', (string) $tr['cars_text']) ?: [] as $line) {
            $line = trim((string) $line);
            if ($line === '') continue;
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) >= 2 && $parts[0] !== '' && $parts[1] !== '') {
                $fromY = isset($parts[2]) && is_numeric($parts[2]) ? (int) $parts[2] : 2012;
                $toY = isset($parts[3]) && is_numeric($parts[3]) ? (int) $parts[3] : 2026;
                $carsMap[$parts[0]][$parts[1]] = [$fromY, $toY];
            }
        }
    }
    if (empty($carsMap)) {
        $carsMap = $defaultCars;
    }

    $wareTitle = trim((string) ($tr['ware_title'] ?? ($site->about_title ?: 'من الرف إلى بابك')));
    $wareImg = !empty($tr['ware_image']) ? $site->resolveImageUrl((string) $tr['ware_image']) : $trImg('warehouse.webp');
    $defaultWareSteps = [
        ['t' => 'اطلب قبل 4 العصر', 'd' => 'نجهّز طلبك ونسلمه لشركة الشحن في نفس اليوم.'],
        ['t' => 'نطابق القطعة قبل الشحن', 'd' => 'نراجع رقم القطعة مع سيارتك، ونكلمك لو فيه اختلاف.'],
        ['t' => 'ما ركبت؟ رجّعها', 'd' => 'عندك 14 يوم للإرجاع إذا القطعة بحالتها.'],
    ];
    $wareSteps = [];
    if (!empty($tr['ware_steps_text'])) {
        foreach (preg_split('/\R/u', (string) $tr['ware_steps_text']) ?: [] as $line) {
            $line = trim((string) $line);
            if ($line === '') continue;
            $p = array_map('trim', explode('|', $line, 2));
            if ($p[0] !== '') $wareSteps[] = ['t' => $p[0], 'd' => $p[1] ?? ''];
        }
    }
    if (empty($wareSteps)) $wareSteps = $defaultWareSteps;

    $vinTitle = trim((string) ($tr['vin_title'] ?? 'ما عرفت اسم القطعة؟'));
    $vinSubtitle = trim((string) ($tr['vin_subtitle'] ?? 'أرسل لنا رقم الهيكل، ونحدد لك القطعة الصحيحة لسيارتك.'));
    $vinBtn = trim((string) ($tr['vin_btn'] ?? 'أرسل الرقم'));
    $waClean = preg_replace('/\D/', '', (string) ($site->clean_whatsapp ?: $site->clean_phone ?: ''));
@endphp

@section('styles')
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Changa:wght@500;600;700;800&family=Readex+Pro:wght@400;500;600&display=swap">
<link rel="stylesheet" href="{{ asset('themes/ters/css/main.css') }}">
<style>
    :root {
        --red: {{ $redHex }};
        --wine: {{ $wineHex }};
        --sun: {{ $sunHex }};
    }
    body {
        font-family: "Readex Pro", '{{ $site->font_family ?? 'Cairo' }}', Tahoma, sans-serif !important;
        background: #fff;
        color: var(--ink);
        overflow-x: clip;
    }
    h1, h2, h3 {
        font-family: Changa, '{{ $site->font_family ?? 'Cairo' }}', Tahoma, sans-serif;
    }
    h1 { line-height: 1.08 !important; }
    h2, h3 { line-height: 1.25 !important; }
    .ters-partials h2 { font-size: clamp(22px, 2.5vw, 32px); line-height: 1.35 !important; }
    .ters-partials h3 { font-size: 1.125rem; line-height: 1.4 !important; }
</style>
@endsection

@section('content')
<div class="ters-shell">
    <header class="top">
        <div class="w">
            <a class="logo" href="#kit">
                @if($site->logo)
                    <img src="{{ $site->logo_url }}" alt="{{ $brandName }}">
                @else
                    <svg viewBox="0 0 36 36" aria-hidden="true">
                        <path fill="currentColor" fill-rule="evenodd" d="M15 1h6l1 5 3.300 1.400L29.500 4.500l4 4-2.900 4.200L32 16l4 .800v5.400l-5 1-1.400 3.300 2.900 4.200-4 4-4.200-2.900L21 33l-1 3h-5l-1-4.200-3.300-1.400-4.200 2.900-4-4 2.900-4.200L4 21.800l-4-.800v-5l5-1 1.400-3.300-2.900-4.200 4-4 4.200 2.900L14 6zM18 11.500a6.500 6.500 0 1 0 0 13 6.500 6.500 0 0 0 0-13z"/>
                    </svg>
                @endif
                <span>{{ $brandName }}</span>
            </a>

            <nav id="nav" aria-label="القائمة الرئيسية">
                <ul>
                    <li><a href="#shop">المتجر</a></li>
                    <li><a href="#fit">قطع سيارتي</a></li>
                    <li><a href="#ware">الشحن</a></li>
                    <li><a href="#vin">اطلب برقم الهيكل</a></li>
                </ul>
            </nav>

            <form class="find" role="search">
                <input id="q" type="search" placeholder="اسم القطعة أو رقمها" aria-label="ابحث عن قطعة">
                <button aria-label="بحث" type="submit">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                        <circle cx="9.5" cy="9.5" r="6.5"/><path d="m14.5 14.5 5 5"/>
                    </svg>
                </button>
            </form>

            <a class="ic bag" href="#cart" aria-label="السلة">
                <svg width="26" height="26" viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path d="M4 8h18l-1.5 14h-15zM9 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
                <b>0</b>
            </a>

            <button class="ic" id="menu" type="button" aria-label="القائمة" aria-expanded="false" aria-controls="nav">
                <svg width="26" height="26" viewBox="0 0 26 26" aria-hidden="true">
                    <path d="M3 7h20M3 13h20M3 19h20" stroke="currentColor" stroke-width="2.4"/>
                </svg>
            </button>
        </div>
    </header>

    <main>
        {{-- 1. Exploded Wheel Assembly Scroll Stage --}}
        <section class="kit" id="kit">
            <div class="stage">
                <div class="wipe"></div>
                <div class="lead">
                    <h1><span><i>{{ $heroLine1 }}</i></span><span><i>{{ $heroLine2 }}</i></span></h1>
                    <p>{{ $heroDesc }}</p>
                    <div>
                        <a class="btn sun" href="#fit">{{ $heroPrimaryBtn }}</a>
                        <a class="btn line" href="#shop">{{ $heroSecondaryBtn }}</a>
                    </div>
                </div>

                <div class="kt">
                    <h2>{{ $kitTitle }}</h2>
                    <button class="btn" type="button" data-add="kit">{{ $kitBtn }}</button>
                </div>

                <ol class="parts">
                    @foreach(['wheel', 'disc', 'pads', 'caliper', 'coilover'] as $pk)
                        <li class="part" data-k="{{ $pk }}">
                            <img src="{{ $trImg($pk . '.webp') }}" width="900" height="900" alt="{{ $kitParts[$pk]['name'] }}">
                            <div class="tag">
                                <a href="#shop" data-open="{{ $pk }}">{{ $kitParts[$pk]['name'] }}</a>
                                <span class="price">{{ $kitParts[$pk]['price'] }}</span>
                                <button class="plus" type="button" data-add="{{ $pk }}" aria-label="أضف {{ $kitParts[$pk]['name'] }} للسلة">+</button>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 2. Scroll-Velocity Conveyor Belt --}}
        <nav class="belt" aria-label="الأقسام">
            <ul>
                <li><a href="#shop"><img src="{{ $trImg('disc.webp') }}" width="110" height="110" alt="">الفرامل</a></li>
                <li><a href="#shop"><img src="{{ $trImg('coilover.webp') }}" width="110" height="110" alt="">نظام التعليق</a></li>
                <li><a href="#shop"><img src="{{ $trImg('wheel.webp') }}" width="110" height="110" alt="">الجنوط والإطارات</a></li>
                <li><a href="#shop"><img src="{{ $trImg('plug.webp') }}" width="110" height="110" alt="">قطع المحرك</a></li>
                <li><a href="#shop"><img src="{{ $trImg('headlight.webp') }}" width="110" height="110" alt="">الإضاءة</a></li>
            </ul>
        </nav>

        {{-- 3. Parts Catalog & Quick View + Fly-to-Cart --}}
        <section class="w band shop" id="shop">
            <header>
                <h2>{{ $shopTitle }}</h2>
                <div class="tabs" role="group" aria-label="القسم">
                    <button type="button" data-cat="" aria-pressed="true">الكل</button>
                    <button type="button" data-cat="brakes" aria-pressed="false">الفرامل</button>
                    <button type="button" data-cat="susp" aria-pressed="false">نظام التعليق</button>
                    <button type="button" data-cat="wheels" aria-pressed="false">الجنوط والإطارات</button>
                    <button type="button" data-cat="engine" aria-pressed="false">قطع المحرك</button>
                    <button type="button" data-cat="lights" aria-pressed="false">الإضاءة</button>
                </div>
            </header>

            <ul class="products">
                @foreach($catalog as $idx => $item)
                    <li class="card {{ $idx === 0 ? 'big' : '' }}" data-k="{{ $item['k'] }}" data-cat="{{ $item['c'] }}">
                        <a class="pic" href="#shop" data-open="{{ $item['k'] }}" aria-label="{{ $item['n'] }}">
                            <img src="{{ $item['img'] }}" width="900" height="900" alt="{{ $item['n'] }}" loading="lazy">
                        </a>
                        <h3><a href="#shop" data-open="{{ $item['k'] }}">{{ $item['n'] }}</a></h3>
                        <span class="num">رقم القطعة {{ $item['s'] }}</span>
                        <div class="buy">
                            <span class="price">{{ number_format((float) $item['p'], 0) }} {{ $currency }}</span>
                            <button class="plus" type="button" data-add="{{ $item['k'] }}" aria-label="أضف {{ $item['n'] }} للسلة">+</button>
                        </div>
                    </li>
                @endforeach
            </ul>
            <p id="none" role="status"></p>
        </section>

        {{-- 4. Car Fitment Studio with Animated Headlights --}}
        <section class="fit" id="fit">
            <div class="car">
                <img src="{{ $trImg('car-off.webp') }}" alt="سيارة من الأمام">
                <img class="on" src="{{ $trImg('car-on.webp') }}" alt="">
            </div>
            <div>
                <h2>{{ $fitTitle }}</h2>
                <p class="said" role="status"></p>
            </div>
            <form>
                <label><span class="hide">الشركة</span>
                    <select id="s1">
                        <option value="">الشركة</option>
                        @foreach(array_keys($carsMap) as $mk)
                            <option>{{ $mk }}</option>
                        @endforeach
                    </select>
                </label>
                <label><span class="hide">الموديل</span><select id="s2" disabled><option value="">الموديل</option></select></label>
                <label><span class="hide">السنة</span><select id="s3" disabled><option value="">السنة</option></select></label>
                <button class="btn" type="submit">اعرض القطع</button>
            </form>
        </section>

        {{-- 5. Warehouse Delivery Clip Reveal --}}
        <section class="ware" id="ware">
            <div class="view">
                <figure><img src="{{ $wareImg }}" alt="{{ $wareTitle }}" loading="lazy"></figure>
                <div class="panel">
                    <h2>{{ $wareTitle }}</h2>
                    <dl>
                        @foreach($wareSteps as $ws)
                            <div>
                                <dt>{{ $ws['t'] }}</dt>
                                <dd>{{ $ws['d'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </section>

        {{-- 6. 17-Cell Interactive VIN Checker & WhatsApp Dispatch --}}
        <section class="vin band" id="vin">
            <div class="w">
                <div>
                    <h2>{{ $vinTitle }}</h2>
                    <p>{{ $vinSubtitle }}</p>
                </div>
                <form data-wa="{{ $waClean }}">
                    <label class="cells">
                        <span class="hide">رقم الهيكل، 17 خانة</span>
                        @for($c = 0; $c < 17; $c++) <i></i> @endfor
                        <input id="v" maxlength="17" autocomplete="off" autocapitalize="characters" spellcheck="false">
                    </label>
                    <output for="v"></output>
                    <button class="btn" type="submit">{{ $vinBtn }}</button>
                </form>
            </div>
        </section>

        {{-- Optional Platform Sections (Partners / Countdown / Gallery / Custom Sections from Dashboard) --}}
        <div class="ters-partials bg-white text-slate-900">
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

    {{-- 7. Footer --}}
    <footer class="ft">
        <div class="w">
            <div class="g">
                <div>
                    <a class="logo" href="#kit">
                        @if($site->logo)
                            <img src="{{ $site->logo_url }}" alt="{{ $brandName }}">
                        @else
                            <svg viewBox="0 0 36 36" aria-hidden="true">
                                <path fill="currentColor" fill-rule="evenodd" d="M15 1h6l1 5 3.300 1.400L29.500 4.500l4 4-2.900 4.200L32 16l4 .800v5.400l-5 1-1.400 3.300 2.900 4.200-4 4-4.200-2.900L21 33l-1 3h-5l-1-4.200-3.300-1.400-4.200 2.900-4-4 2.900-4.200L4 21.800l-4-.800v-5l5-1 1.400-3.300-2.900-4.200 4-4 4.200 2.900L14 6zM18 11.500a6.500 6.500 0 1 0 0 13 6.500 6.500 0 0 0 0-13z"/>
                            </svg>
                        @endif
                        <span>{{ $brandName }}</span>
                    </a>
                    <p>{{ $site->footer_text ?: 'قطع غيار سيارات بأرقامها الصحيحة وأسعارها الواضحة.' }}</p>
                </div>

                <div>
                    <h3>الأقسام</h3>
                    <ul>
                        <li><a href="#shop">الفرامل</a></li>
                        <li><a href="#shop">نظام التعليق</a></li>
                        <li><a href="#shop">الجنوط والإطارات</a></li>
                        <li><a href="#shop">قطع المحرك</a></li>
                        <li><a href="#shop">الإضاءة</a></li>
                    </ul>
                </div>

                <div>
                    <h3>المساعدة</h3>
                    <ul>
                        <li><a href="#fit">قطع سيارتي</a></li>
                        <li><a href="#ware">الشحن والإرجاع</a></li>
                        <li><a href="#vin">اطلب برقم الهيكل</a></li>
                        @foreach($site->publishedPages->take(3) as $pg)
                            <li><a href="{{ $pg->url }}">{{ $pg->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <small>© {{ date('Y') }} {{ $brandName }} — جميع الحقوق محفوظة</small>
        </div>
    </footer>
</div>

{{-- Cart Drawer Dialog --}}
<dialog class="cart" id="cart" aria-label="السلة">
    <header>
        <h2>السلة</h2>
        <button class="ic" id="cx" type="button" aria-label="أغلق السلة">
            <svg width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 5 14 14M19 5 5 19"/></svg>
        </button>
    </header>
    <ul id="cl"></ul>
    <footer>
        <p><span>المجموع</span><span id="ct"></span></p>
        <button class="btn" id="out" type="button">أكمل الطلب</button>
        <small id="cn" role="status"></small>
    </footer>
</dialog>

{{-- Part Quick View Dialog --}}
<dialog class="pv" id="pv" aria-labelledby="pn">
    <div class="shot"><img id="pi" alt=""></div>
    <div class="info">
        <h2 id="pn"></h2>
        <p class="num" id="pk"></p>
        <p class="price" id="pp"></p>
        <dl class="spec" id="ps"></dl>
        <button class="btn" id="pa" type="button" data-add="">أضف للسلة</button>
    </div>
    <button class="ic x" id="px" type="button" aria-label="ارجع للمتجر">
        <svg width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 5 14 14M19 5 5 19"/></svg>
    </button>
</dialog>

<script type="application/json" id="cars">{!! json_encode($carsMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/json" id="data">{!! json_encode($catalog, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<script>
window.TERS_IMG_BASE = @json(asset('images/themes/ters') . '/');
window.TERS_CURRENCY = @json($currency);
</script>
<script src="{{ asset('themes/ters/js/motion.js') }}"></script>
<script src="{{ asset('themes/ters/js/shop.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const outBtn = document.getElementById('out');
    const waPhone = @json($waClean);
    if (outBtn && waPhone) {
        outBtn.addEventListener('click', () => {
            const listItems = [...document.querySelectorAll('#cl li strong')].map(el => el.closest('li').innerText.replace(/\s+/g, ' ').trim());
            const totalText = document.getElementById('ct')?.textContent || '';
            if (!listItems.length) return;
            const msg = `السلام عليكم، أرغب بطلب القطع التالية من متجر {{ $brandName }}:\n` + listItems.join('\n') + `\nالإجمالي: ${totalText}`;
            window.open(`https://wa.me/${waPhone}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
        });
    }
});
</script>
@endsection
