@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #121216;
        --gallery-card: #191920;
        --gallery-text: #ffffff;
        --gallery-muted: #a1a1aa;
        --gallery-border: #27272f;
    }
</style>
@endsection

@section('content')
<!-- Fitness Athletic Carbon Sharp Navbar -->
<nav class="bg-[#09090b] text-white sticky top-0 z-30 border-b-2 border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 btn-primary flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-black text-base sm:text-lg text-white block leading-snug truncate">{{ $site->business_name }}</span>
                @if($site->working_hours)
                    <span class="text-xs text-zinc-400 hidden sm:block truncate">{{ $site->working_hours }}</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="#products" class="hidden md:inline-flex text-xs font-bold text-zinc-300 hover:text-white px-3 py-2 transition">الاشتراكات</a>
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 text-xs font-black">
                    <i class="fa-solid fa-bolt"></i>
                    <span>حجز حصة تجريبية</span>
                </a>
            @endif
        </div>
    </div>
</nav>

<!-- Dynamic Section Ordering Engine -->
@foreach($site->effective_section_order as $sectionName)
    @switch($sectionName)
        @case('hero')
            @if($site->isSectionVisible('hero'))
            <!-- High-Contrast Full-Width Dark Athletic Typographic Hero -->
            <section class="relative bg-[#09090b] text-white border-b-2 border-zinc-800 overflow-hidden">
                @php
                    $gymBg = $site->hero_image
                        ? $site->hero_image_url
                        : 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1400&q=80';
                @endphp
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-22">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end">
                        <div class="lg:col-span-7 space-y-6 text-right">
                            @if($site->hero_badge)
                                <p class="text-xs sm:text-sm font-black text-primary flex items-center gap-2">
                                    <i class="fa-solid fa-fire"></i>
                                    <span>{{ $site->hero_badge }}</span>
                                </p>
                            @endif

                            <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-white">
                                {{ $site->tagline ?? $site->business_name }}
                            </h1>

                            <p class="text-base sm:text-lg text-zinc-300 max-w-2xl leading-relaxed">
                                {{ $site->hero_description ?? 'أحدث الأجهزة الرياضية ومدربون معتمدون لمساعدتك في الوصول إلى أهدافك البدنية ولياقتك المثالية.' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a href="#products" class="inline-flex items-center gap-2 btn-primary font-black px-8 py-4 text-sm">
                                    <i class="fa-solid fa-fire-flame-curved"></i>
                                    <span>تصفح باقات الاشتراكات</span>
                                </a>

                                <a href="#trial" class="inline-flex items-center gap-2 bg-[#16161c] border border-zinc-700 hover:border-white px-7 py-4 font-bold text-sm text-zinc-200 transition">
                                    <span>حصة تجريبية مجانية</span>
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-5">
                            <div class="border-2 border-primary p-1.5 bg-[#121216]">
                                <div class="aspect-[4/3] overflow-hidden">
                                    <img src="{{ $gymBg }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Full-Width Stark KPI Bar -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-0 mt-12 border border-zinc-800 bg-[#121216]">
                        <div class="p-6 border-b sm:border-b-0 border-l border-zinc-800">
                            <span class="text-2xl sm:text-3xl font-black text-primary block tabular-nums">24/7</span>
                            <span class="text-xs text-zinc-400">صالة مفتوحة دائماً</span>
                        </div>
                        <div class="p-6 border-b sm:border-b-0 sm:border-l border-zinc-800">
                            <span class="text-2xl sm:text-3xl font-black text-white block tabular-nums">+120</span>
                            <span class="text-xs text-zinc-400">جهاز رياضي حديث</span>
                        </div>
                        <div class="p-6 border-l border-zinc-800">
                            <span class="text-2xl sm:text-3xl font-black text-white block tabular-nums">100%</span>
                            <span class="text-xs text-zinc-400">مدربون معتمدون</span>
                        </div>
                        <div class="p-6">
                            <span class="text-2xl sm:text-3xl font-black text-white block tabular-nums">مسبح</span>
                            <span class="text-xs text-zinc-400">وساونا وجاكوزي</span>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('partners')
            @include('themes.partials.partners')
            @break

        @case('about')
            @include('themes.partials.about')
            @break

        @case('stats')
            @include('themes.partials.stats')
            @break

        @case('countdown')
            @include('themes.partials.countdown')
            @break

        @case('features')
            @if($site->isSectionVisible('features'))
            <section class="py-16 bg-[#121216] text-white border-b border-zinc-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-right">
                        <div class="bg-[#09090b] p-7 border border-zinc-800 border-r-4 border-r-primary space-y-2">
                            <i class="fa-solid fa-heart-pulse text-primary text-lg"></i>
                            <h3 class="font-black text-lg">قياسات إنبادي InBody دورية</h3>
                            <p class="text-sm text-zinc-300 leading-relaxed">متابعة شهرية دقيقة لنسبة الدهون والكتلة العضلية مع أخصائي التغذية.</p>
                        </div>
                        <div class="bg-[#09090b] p-7 border border-zinc-800 border-r-4 border-r-zinc-600 space-y-2">
                            <i class="fa-solid fa-award text-primary text-lg"></i>
                            <h3 class="font-black text-lg">مدربون معتمدون دولياً</h3>
                            <p class="text-sm text-zinc-300 leading-relaxed">تدريب بإشراف نخبة محترفة تضمن لك الأداء الحركي الصحيح وتجنب الإصابات.</p>
                        </div>
                        <div class="bg-[#09090b] p-7 border border-zinc-800 border-r-4 border-r-zinc-600 space-y-2">
                            <i class="fa-solid fa-shower text-primary text-lg"></i>
                            <h3 class="font-black text-lg">سبا وساونا واستشفاء كامل</h3>
                            <p class="text-sm text-zinc-300 leading-relaxed">مرافق استشفاء عضلية فاخرة وجاكوزي يمنحك الانتعاش بعد التمرين.</p>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <!-- Bold Membership Tier Cards -->
            <section id="products" class="py-18 lg:py-24 bg-[#09090b] text-white border-b border-zinc-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-black text-primary block">باقات العضوية والاشتراكات</span>
                            <h2 class="text-2xl sm:text-4xl font-black text-white">اختر خطة التدريب المناسبة لهدفك</h2>
                            <p class="text-sm text-zinc-300">اشترك مباشرة عبر واتساب أو احجز جولة تعريفية داخل النادي.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterFitness('all', this)" class="fitness-filter-btn px-4 py-2 text-xs font-black btn-primary">
                                كافة الاشتراكات
                            </button>
                            @foreach($site->productCategories() as $cat)
                                <button type="button" onclick="filterFitness('{{ $cat }}', this)" class="fitness-filter-btn px-4 py-2 text-xs font-bold bg-[#16161c] border border-zinc-700 text-zinc-300 hover:text-white transition">
                                    {{ $cat }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($site->availableProducts as $product)
                            <article class="fitness-card bg-[#141419] border border-zinc-800 hover:border-primary transition-colors flex flex-col justify-between group text-right" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-zinc-900 overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 btn-primary text-xs font-black px-3 py-1">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-6 space-y-4">
                                        <h3 class="font-black text-white text-lg leading-snug">{{ $product->name }}</h3>
                                        <div class="py-3 border-y border-zinc-800 flex items-baseline justify-between">
                                            <span class="text-xs text-zinc-400">قيمة الاشتراك</span>
                                            <div>
                                                @if($product->has_discount)
                                                    <span class="text-2xl font-black text-primary tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-zinc-500 line-through mr-2 tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-2xl font-black text-white tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($product->description)
                                            <p class="text-sm text-zinc-300 leading-relaxed">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="p-6 pt-0">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-black text-xs py-3.5">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>اشترك الآن عبر واتساب</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('services')
            @if($site->isSectionVisible('services') && !empty($site->services))
            <section class="py-18 lg:py-22 bg-[#121216] text-white border-b border-zinc-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-black text-primary block">برامج التدريب والتخصصات</span>
                        <h2 class="text-2xl sm:text-3xl font-black">الحصص التدريبية وبرامج اللياقة</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($site->services as $service)
                            <div class="bg-[#09090b] p-6 border border-zinc-800 flex flex-col justify-between text-right">
                                <div class="space-y-2">
                                    <h3 class="font-bold text-white text-lg">{{ $service['title'] ?? '' }}</h3>
                                    <p class="text-sm text-zinc-300 leading-relaxed">{{ $service['description'] ?? '' }}</p>
                                </div>
                                @if(!empty($service['price']) || $site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-zinc-800 flex items-center justify-between text-xs">
                                        @if(!empty($service['price']))
                                            <span class="font-black text-primary tabular-nums">{{ $service['price'] }}</span>
                                        @else
                                            <span class="text-zinc-400">برنامج معتمد</span>
                                        @endif
                                        @if($site->whatsapp)
                                            <a href="{{ $site->whatsapp_url }}" class="text-white hover:text-primary font-bold">انضم الآن &larr;</a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('process')
            @include('themes.partials.process')
            @break

        @case('gallery')
            @include('themes.partials.gallery')
            @break

        @case('testimonials')
            @if($site->isSectionVisible('testimonials') && !empty($site->testimonials))
            <section class="py-18 lg:py-22 bg-[#09090b] text-white border-b border-zinc-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-black text-primary block">قصص تحول وإنجاز</span>
                        <h2 class="text-2xl sm:text-3xl font-black">آراء أبطالنا والمشتركين</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-[#141419] p-7 border border-zinc-800 space-y-4 text-right">
                                <div class="flex items-center gap-1 text-amber-400 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-zinc-200 leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-zinc-800 pt-4">
                                    <div class="w-10 h-10 bg-primary text-white font-black text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'ب', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-white block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-zinc-400 block">{{ $testimonial['role'] ?? 'مشترك' }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('faq')
            @include('themes.partials.faq')
            @break

        @case('cta')
            @include('themes.partials.cta')
            @break

        @case('contact')
            @if($site->isSectionVisible('contact_form'))
            <section id="trial" class="py-18 lg:py-24 bg-[#121216] text-white border-b border-zinc-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-black text-primary block">حصة تجريبية مجانية</span>
                            <h2 class="text-2xl sm:text-3xl font-black">ابدأ رحلتك الرياضية اليوم</h2>
                            <p class="text-sm sm:text-base text-zinc-300 leading-relaxed">
                                سجل اسمك ورقم جوالك لحجز حصة تجريبية أو استشارة قياس InBody مجانية مع أحد مدربينا.
                            </p>
                        </div>

                        <div class="lg:col-span-7 bg-[#09090b] border border-zinc-800 p-6 sm:p-8 space-y-4">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-emerald-900/50 border border-emerald-500/40 text-emerald-200'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-300 mb-1.5">الاسم الكريم *</label>
                                        <input type="text" name="name" required placeholder="اسمك الكريم" class="w-full text-sm bg-[#16161c] border border-zinc-800 px-3.5 py-2.5 text-white focus:outline-none focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-300 mb-1.5">رقم الهاتف / الواتساب *</label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-[#16161c] border border-zinc-800 px-3.5 py-2.5 text-white dir-ltr text-left tabular-nums focus:outline-none focus:border-primary">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-300 mb-1.5">الهدف الرياضي</label>
                                        <select name="service" class="w-full text-sm bg-[#16161c] border border-zinc-800 px-3.5 py-2.5 text-white focus:outline-none focus:border-primary">
                                            @include('themes.partials.service_options', ['defaults' => ['بناء العضلات وزيادة القوة', 'خسارة الوزن وحرق الدهون', 'تدريب شخصي PT', 'لياقة عامة ومسبح']])
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-300 mb-1.5">تاريخ الحصة التجريبية</label>
                                        <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" class="w-full text-sm bg-[#16161c] border border-zinc-800 px-3.5 py-2.5 text-white focus:outline-none focus:border-primary">
                                    </div>
                                </div>
                                <button type="submit" class="w-full btn-primary font-black text-sm py-3.5">
                                    تأكيد حجز الحصة التجريبية
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('map')
            @if($site->isSectionVisible('map') && !empty($site->clean_map_iframe))
            <section class="py-12 bg-[#09090b] border-b border-zinc-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="border border-zinc-800 h-80">
                        <iframe src="{{ $site->clean_map_iframe }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </section>
            @endif
            @break

        @default
            @if(str_starts_with($sectionName, 'custom:'))
                @include('themes.partials.custom_section', ['sectionKey' => $sectionName])
            @endif
            @break
    @endswitch
@endforeach

<!-- Footer -->
<footer class="bg-[#09090b] text-zinc-400 text-xs py-10 border-t border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
        <p class="font-bold text-white">{{ $site->business_name }}</p>
        <p>جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
    </div>
</footer>

<script>
function filterFitness(keyword, btn) {
    document.querySelectorAll('.fitness-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-[#16161c]', 'border', 'border-zinc-700', 'text-zinc-300');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-[#16161c]', 'border', 'border-zinc-700', 'text-zinc-300');

    const cards = document.querySelectorAll('.fitness-card');
    cards.forEach(card => {
        const name = (card.getAttribute('data-name') || '').toLowerCase();
        const cat = (card.getAttribute('data-category') || '').toLowerCase();
        const kw = keyword.toLowerCase();
        if (keyword === 'all' || name.includes(kw) || cat.includes(kw)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection
