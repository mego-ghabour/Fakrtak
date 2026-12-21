@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #f6f4ef;
        --gallery-card: #ffffff;
        --gallery-text: #161513;
        --gallery-muted: #524e47;
        --gallery-border: #dfd9cd;
    }
</style>
@endsection

@section('content')
<!-- Law Obsidian & Brass Navbar -->
<nav class="bg-[#0e1015] text-zinc-100 sticky top-0 z-30 border-b border-[#252830]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 rounded-lg bg-[#252015] text-[#e4be6e] border border-[#614a22] flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-extrabold text-base sm:text-lg text-white block leading-snug truncate">{{ $site->business_name }}</span>
                <span class="text-xs text-[#e4be6e] hidden sm:block truncate">محاماة واستشارات قانونية · مرخص وزارة العدل</span>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <a href="#practices" class="hidden md:inline-flex items-center px-3 py-2 text-xs font-bold text-zinc-300 hover:text-white transition">
                التخصصات القضائية
            </a>
            <a href="#consultation" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-bold text-zinc-200 hover:text-white bg-[#191c24] border border-[#2c303b] transition">
                <i class="fa-solid fa-calendar-check text-[#e4be6e]"></i>
                <span>حجز استشارة</span>
            </a>
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary font-bold px-5 py-2.5 rounded-lg text-xs">
                    <i class="fa-solid fa-handshake"></i>
                    <span>تواصل مع المحامي</span>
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
            <!-- Formal Legal Dossier Monumental Hero -->
            <section class="py-16 lg:py-24 bg-[#0e1015] text-white border-b border-[#252830]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                    <div class="max-w-4xl mx-auto text-center space-y-6">
                        @if($site->hero_badge)
                            <p class="text-xs sm:text-sm font-bold text-[#e4be6e] inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full border border-[#3d3423] bg-[#16181f]">
                                <i class="fa-solid fa-stamp"></i>
                                <span>{{ $site->hero_badge }}</span>
                            </p>
                        @endif

                        <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-white">
                            {{ $site->tagline ?? $site->business_name }}
                        </h1>

                        <p class="text-base sm:text-lg text-zinc-300 max-w-2xl mx-auto leading-relaxed">
                            {{ $site->hero_description ?? 'نضع خبرتنا القانونية العميقة وتاريخنا العريق في الدفاع عن حقوقكم وتقديم استشارات قانونية محكمة تواكب الأنظمة واللوائح.' }}
                        </p>

                        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                            <a href="#consultation" class="inline-flex items-center gap-2 btn-primary font-bold px-7 py-3.5 rounded-lg text-sm">
                                <i class="fa-solid fa-calendar-check text-xs"></i>
                                <span>حجز استشارة قانونية سرية</span>
                            </a>

                            <a href="#practices" class="inline-flex items-center gap-2 bg-[#191c24] border border-[#303542] hover:border-[#e4be6e] text-zinc-200 hover:text-white px-6 py-3.5 rounded-lg font-bold text-sm transition">
                                <i class="fa-solid fa-gavel text-[#e4be6e] text-xs"></i>
                                <span>التخصصات القضائية</span>
                            </a>

                            @if($site->phone)
                                <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-bold text-zinc-300 hover:text-white transition">
                                    <i class="fa-solid fa-phone text-[#e4be6e]"></i>
                                    <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Double-Framed Brass Legal Panorama Strip -->
                    <div class="rounded-xl border border-[#3d3423] bg-[#16181f] p-2.5">
                        <div class="rounded-lg overflow-hidden aspect-[21/8] bg-[#0e1015]">
                            @if($site->hero_image)
                                <img src="{{ $site->hero_image_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover opacity-90">
                            @else
                                <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1400&q=80" alt="{{ $site->business_name }}" class="w-full h-full object-cover opacity-90">
                            @endif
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
            <!-- Formal Ivory Practice Index -->
            <section id="practices" class="py-18 lg:py-22 bg-[#f6f4ef] text-[#161513] border-b border-[#dfd9cd]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 text-right">
                        <div class="space-y-2">
                            <span class="text-xs font-bold text-primary block">مجالات الترافع والاختصاص</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#161513]">تخصصاتنا القانونية المحكمة</h2>
                        </div>
                        <span class="text-xs font-semibold text-[#524e47]">استشارات حضورية وعن بُعد بسرية تامة</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-right">
                        <div class="bg-white p-7 rounded-xl border border-[#dfd9cd] border-t-4 border-t-[#b45309] space-y-3">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-building-columns text-primary text-base"></i>
                                <h3 class="font-bold text-lg text-[#161513]">قضايا الشركات وحوكمة الأعمال</h3>
                            </div>
                            <p class="text-sm text-[#4a463f] leading-relaxed">تأسيس الشركات، إعداد اتفاقيات الشركاء، صياغة لوائح الحوكمة، وتمثيل المنشآت أمام المحاكم التجارية.</p>
                        </div>
                        <div class="bg-white p-7 rounded-xl border border-[#dfd9cd] border-t-4 border-t-[#161513] space-y-3">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-handshake-angle text-primary text-base"></i>
                                <h3 class="font-bold text-lg text-[#161513]">العقود والتحكيم التجاري</h3>
                            </div>
                            <p class="text-sm text-[#4a463f] leading-relaxed">صياغة وتدقيق العقود الاستثمارية وعقود المقاولات والتوريد وحل النزاعات بطرق التحكيم البديلة.</p>
                        </div>
                        <div class="bg-white p-7 rounded-xl border border-[#dfd9cd] border-t-4 border-t-[#161513] space-y-3">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-gavel text-primary text-base"></i>
                                <h3 class="font-bold text-lg text-[#161513]">الترافع والتمثيل القضائي النخبوي</h3>
                            </div>
                            <p class="text-sm text-[#4a463f] leading-relaxed">تمثيل قانوني رفيع أمام محاكم الاستئناف والمحكمة العليا واللجان القضائية وشبه القضائية.</p>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <section id="packages" class="py-18 lg:py-24 bg-[#0e1015] text-white border-b border-[#252830]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-bold text-[#e4be6e] block">باقات الاستشارات والعقود السنوية</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-white">الباقات والخدمات القانونية المتاحة</h2>
                            <p class="text-sm text-zinc-300">اختر الباقة القانونية المناسبة لمنشأتك واطلب التعاقد الفوري عبر واتساب.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterLaw('all', this)" class="law-filter-btn px-4 py-2 rounded-lg text-xs font-bold btn-primary">
                                كافة الباقات
                            </button>
                            @foreach($site->productCategories() as $cat)
                                <button type="button" onclick="filterLaw('{{ $cat }}', this)" class="law-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#191c24] border border-[#2c303b] text-zinc-300 hover:text-white transition">
                                    {{ $cat }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($site->availableProducts as $product)
                            <article class="law-card bg-[#161922] rounded-xl border border-[#2a2e39] border-t-2 border-t-[#b45309] overflow-hidden hover:border-[#b45309] transition-colors flex flex-col justify-between group" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-[#0e1015] overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 bg-[#0e1015] text-[#e4be6e] border border-[#614a22] text-xs font-bold px-3 py-1 rounded-md">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-6 space-y-3 text-right">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="font-bold text-white text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-[#e4be6e] block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-zinc-400 line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-[#e4be6e] block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($product->description)
                                            <p class="text-sm text-zinc-300 leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3 rounded-lg">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>طلب التعاقد والاستشارة بالواتساب</span>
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
            <section id="services" class="py-18 lg:py-22 bg-[#f6f4ef] text-[#161513] border-b border-[#dfd9cd]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">حلول متخصصة</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#161513]">الخدمات الاستشارية الدورية</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->services as $srv)
                            <div class="bg-white border border-[#dfd9cd] rounded-xl p-6 flex flex-col justify-between text-right">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-1.5">
                                        <h3 class="font-bold text-lg text-[#161513]">{{ $srv['title'] ?? '' }}</h3>
                                        <p class="text-sm text-[#4a463f] leading-relaxed">{{ $srv['description'] ?? '' }}</p>
                                    </div>
                                    @if(!empty($srv['price']))
                                        <span class="text-xs font-bold text-primary bg-[#f6f4ef] border border-[#dfd9cd] px-3 py-1 rounded-md whitespace-nowrap tabular-nums">
                                            {{ $srv['price'] }}
                                        </span>
                                    @endif
                                </div>

                                @if($site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-[#efeae0] flex items-center justify-between text-xs">
                                        <span class="text-[#524e47]">سرية تامة وموثقة</span>
                                        <a href="{{ $site->whatsapp_url }}" class="text-primary hover:underline font-bold flex items-center gap-1">
                                            <span>استشر المحامي</span>
                                            <i class="fa-solid fa-arrow-left text-xs"></i>
                                        </a>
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
            <section class="py-18 lg:py-22 bg-[#0e1015] text-white border-b border-[#252830]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-[#e4be6e] block">ثقة الموكلين</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-white">شهادات الشركات والموكلين</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-[#161922] p-7 rounded-xl border border-[#2a2e39] space-y-4 text-right">
                                <div class="flex items-center gap-1 text-[#e4be6e] text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-zinc-200 leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-[#252830] pt-4">
                                    <div class="w-10 h-10 rounded-lg bg-[#252015] text-[#e4be6e] font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'ع', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-white block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-zinc-400 block">{{ $testimonial['role'] ?? 'موكل معتمد' }}</span>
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
            <section id="consultation" class="py-18 lg:py-24 bg-[#f6f4ef] text-[#161513] border-b border-[#dfd9cd]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-primary block">حجز استشارة سرية</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#161513]">احجز جلستك القانونية الآن</h2>
                            <p class="text-sm sm:text-base text-[#4a463f] leading-relaxed">
                                حدد نوع القضية أو الاستشارة وسيتم تنسيق موعدك السري حضورياً في المكتب أو عن بُعد.
                            </p>
                            <div class="space-y-3 pt-4 border-t border-[#dfd9cd] text-sm text-[#4a463f]">
                                @if($site->address)<p class="flex items-start gap-2.5"><i class="fa-solid fa-location-dot text-primary mt-1"></i> <span>{{ $site->address }}</span></p>@endif
                                @if($site->working_hours)<p class="flex items-center gap-2.5"><i class="fa-regular fa-clock text-primary"></i> <span>{{ $site->working_hours }}</span></p>@endif
                            </div>
                        </div>

                        <div class="lg:col-span-7 bg-white border border-[#dfd9cd] rounded-xl p-6 sm:p-8 space-y-4">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-[#0e1015] text-[#e4be6e]'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#161513] mb-1.5">الاسم الكريم *</label>
                                        <input type="text" name="name" required placeholder="اسمك الكريم" class="w-full text-sm bg-[#faf9f6] border border-[#d6cfc2] rounded-lg px-4 py-2.5 text-[#161513] focus:outline-none focus:border-[#161513]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#161513] mb-1.5">رقم الهاتف / الواتساب *</label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-[#faf9f6] border border-[#d6cfc2] rounded-lg px-4 py-2.5 text-[#161513] dir-ltr text-left tabular-nums focus:outline-none focus:border-[#161513]">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#161513] mb-1.5">نوع الاستشارة</label>
                                        <select name="service" class="w-full text-sm bg-[#faf9f6] border border-[#d6cfc2] rounded-lg px-4 py-2.5 text-[#161513] focus:outline-none focus:border-[#161513]">
                                            @include('themes.partials.service_options', ['defaults' => ['استشارة تجارية وشركات', 'صياغة ومراجعة عقود', 'قضية عمالية أو مدنية', 'ترافع وتمثيل قضائي']])
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#161513] mb-1.5">تاريخ الموعد *</label>
                                        <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" required class="w-full text-sm bg-[#faf9f6] border border-[#d6cfc2] rounded-lg px-4 py-2.5 text-[#161513] focus:outline-none focus:border-[#161513]">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#161513] mb-1.5">ملخص مختصر (اختياري)</label>
                                    <textarea name="message" rows="2" placeholder="نبذة مختصرة عن موضوع الاستشارة..." class="w-full text-sm bg-[#faf9f6] border border-[#d6cfc2] rounded-lg px-4 py-2 text-[#161513] focus:outline-none focus:border-[#161513]"></textarea>
                                </div>
                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5 rounded-lg">
                                    تأكيد حجز الاستشارة القانونية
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
            <section class="py-12 bg-white border-b border-[#dfd9cd]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-xl overflow-hidden border border-[#dfd9cd] h-80">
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
<footer class="bg-[#0e1015] text-zinc-400 text-xs py-10 border-t border-[#252830]">
    <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
        <p class="font-bold text-white">{{ $site->business_name }}</p>
        <p>جميع الحقوق محفوظة &copy; {{ date('Y') }} · سرية ومهنية قانونية تامة</p>
    </div>
</footer>

<script>
function filterLaw(keyword, btn) {
    document.querySelectorAll('.law-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-[#191c24]', 'border', 'border-[#2c303b]', 'text-zinc-300');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-[#191c24]', 'border', 'border-[#2c303b]', 'text-zinc-300');

    const cards = document.querySelectorAll('.law-card');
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
