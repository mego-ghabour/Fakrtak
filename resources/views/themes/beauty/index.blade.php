@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #fdf7f6;
        --gallery-card: #ffffff;
        --gallery-text: #2a151c;
        --gallery-muted: #6c4d57;
        --gallery-border: #eddcd9;
    }
</style>
@endsection

@section('content')
<!-- Beauty Soft Elegant Navbar -->
<nav class="bg-[#fdf7f6] text-[#2a151c] sticky top-0 z-30 border-b border-[#eddcd9]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 rounded-full btn-primary flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-extrabold text-base sm:text-lg text-[#2a151c] block leading-snug truncate">{{ $site->business_name }}</span>
                <span class="text-xs text-[#7d5260] hidden sm:block truncate">عناية فاخرة وخصوصية تامة</span>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <a href="#treatments" class="hidden md:inline-flex px-3.5 py-2 rounded-full text-xs font-bold text-[#2a151c] hover:bg-[#f5e9e6] transition">
                الباقات والخدمات
            </a>
            <a href="#appointment" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold text-[#2a151c] bg-[#f5e9e6] hover:bg-[#ebd9d4] transition">
                <i class="fa-regular fa-calendar-check text-primary"></i>
                <span>حجز موعد</span>
            </a>
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary font-bold px-5 py-2.5 rounded-full text-xs">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>حجز واتساب</span>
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
            <!-- Arched Window Luxury Spa Hero -->
            <section class="py-14 lg:py-22 bg-[#fdf7f6] text-[#2a151c] border-b border-[#eddcd9]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <div class="lg:col-span-7 space-y-6 text-right">
                            @if($site->hero_badge)
                                <p class="text-xs sm:text-sm font-bold text-primary inline-flex items-center gap-2 bg-white px-4 py-1.5 rounded-full border border-[#eddcd9]">
                                    <i class="fa-solid fa-spa"></i>
                                    <span>{{ $site->hero_badge }}</span>
                                </p>
                            @endif

                            <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-black text-[#2a151c]">
                                {{ $site->tagline ?? $site->business_name }}
                            </h1>

                            <p class="text-base sm:text-lg text-[#5e414b] leading-relaxed max-w-xl">
                                {{ $site->hero_description ?? 'نوفر لكِ تجربة استرخاء فاخرة وعناية متكاملة بجمالك بأيدي خبيرات تجميل معتمدات وأحدث أجهزة العناية والسبا العالمية.' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a href="#treatments" class="inline-flex items-center gap-2 btn-primary px-7 py-3.5 rounded-full font-bold text-sm">
                                    <i class="fa-solid fa-wand-magic-sparkles text-xs"></i>
                                    <span>استكشفي الباقات والخدمات</span>
                                </a>

                                <a href="#appointment" class="inline-flex items-center gap-2 bg-white border border-[#e3ccc7] hover:border-[#2a151c] px-6 py-3.5 rounded-full font-bold text-sm text-[#2a151c] transition">
                                    <i class="fa-regular fa-calendar-check text-primary"></i>
                                    <span>حجز موعد مسبق</span>
                                </a>

                                @if($site->phone)
                                    <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 px-3 py-2 font-bold text-sm text-[#5e414b] hover:text-[#2a151c] transition">
                                        <i class="fa-solid fa-phone text-primary"></i>
                                        <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Tall Arched Window Portrait -->
                        <div class="lg:col-span-5 flex justify-center">
                            <div class="w-full max-w-md rounded-t-full overflow-hidden border-2 border-[#e3ccc7] bg-white p-3">
                                <div class="rounded-t-full overflow-hidden aspect-[4/5] bg-[#f5e9e6]">
                                    @if($site->hero_image)
                                        <img src="{{ $site->hero_image_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </div>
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
            <section class="py-16 bg-[#f5e9e6] text-[#2a151c] border-b border-[#e6d1cc]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-right">
                        <div class="bg-[#fdf7f6] p-7 rounded-3xl border border-[#e6d1cc] space-y-2.5">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-leaf text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">منتجات طبيعية وعالمية معتمدة</h3>
                            </div>
                            <p class="text-sm text-[#5e414b] leading-relaxed">نستخدم أرقى الماركات العالمية الخالية من الكيماويات الضارة لحماية نضارة بشرتك وشعرك.</p>
                        </div>
                        <div class="bg-[#fdf7f6] p-7 rounded-3xl border border-[#e6d1cc] space-y-2.5">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-certificate text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">أخصائيات تجميل معتمدات</h3>
                            </div>
                            <p class="text-sm text-[#5e414b] leading-relaxed">فريق من خبيرات التجميل والمكياج وتصفيف الشعر ذوات خبرة واسعة في تجهيز العرائس.</p>
                        </div>
                        <div class="bg-[#fdf7f6] p-7 rounded-3xl border border-[#e6d1cc] space-y-2.5">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-spa text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">أجواء هادئة وأجنحة VIP</h3>
                            </div>
                            <p class="text-sm text-[#5e414b] leading-relaxed">أجواء استرخاء هادئة مع غرف عناية خاصة لضمان راحتك وخصوصيتك الكاملة.</p>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <section id="treatments" class="py-18 lg:py-24 bg-[#fdf7f6] text-[#2a151c] border-b border-[#eddcd9]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-bold text-primary block">قائمة الصالون والعناية</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#2a151c]">باقات وجلسات العناية المتاحة</h2>
                            <p class="text-sm text-[#5e414b]">اختاري باقتك المفضلة واحصلي على حجز موعد مؤكد مباشرة عبر واتساب.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterBeauty('all', this)" class="beauty-filter-btn px-4 py-2 rounded-full text-xs font-bold btn-primary">
                                كافة الباقات
                            </button>
                            @php $categories = $site->productCategories(); @endphp
                            @if(count($categories) > 0)
                                @foreach($categories as $cat)
                                    <button type="button" onclick="filterBeauty('{{ $cat }}', this)" class="beauty-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#e3ccc7] text-[#4c323b] hover:border-[#2a151c] transition">
                                        {{ $cat }}
                                    </button>
                                @endforeach
                            @else
                                <button type="button" onclick="filterBeauty('عروس', this)" class="beauty-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#e3ccc7] text-[#4c323b] transition">باقات العروس</button>
                                <button type="button" onclick="filterBeauty('بشرة', this)" class="beauty-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#e3ccc7] text-[#4c323b] transition">العناية بالبشرة</button>
                                <button type="button" onclick="filterBeauty('شعر', this)" class="beauty-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#e3ccc7] text-[#4c323b] transition">العناية بالشعر</button>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" id="treatmentsGrid">
                        @foreach($site->availableProducts as $product)
                            <article class="beauty-card bg-white rounded-3xl border border-[#eddcd9] overflow-hidden hover:border-primary transition-colors flex flex-col justify-between group" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-[#f5e9e6] overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 bg-[#2a151c] text-white text-xs font-bold px-3 py-1 rounded-full">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                        @if($product->has_discount)
                                            <span class="absolute top-3 left-3 bg-rose-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                                                خصم {{ $product->discount_percentage }}%
                                            </span>
                                        @endif
                                    </div>

                                    <div class="p-6 space-y-3 text-right">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="font-bold text-[#2a151c] text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-primary block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-[#8a6a74] line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-primary block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        @if($product->description)
                                            <p class="text-sm text-[#5e414b] leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3 rounded-full">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>حجز هذه الجلسة عبر واتساب</span>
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
            <section id="services" class="py-18 lg:py-22 bg-white text-[#2a151c] border-b border-[#eddcd9]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">جلسات الصالون التخصصية</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#2a151c]">قائمة خدمات الصالون والسبا</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->services as $srv)
                            <div class="bg-[#fdf7f6] border border-[#eddcd9] rounded-3xl p-6 flex flex-col justify-between text-right">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-1.5">
                                        <h3 class="font-bold text-lg text-[#2a151c]">{{ $srv['title'] ?? '' }}</h3>
                                        <p class="text-sm text-[#5e414b] leading-relaxed">{{ $srv['description'] ?? '' }}</p>
                                    </div>
                                    @if(!empty($srv['price']))
                                        <span class="text-xs font-bold text-primary bg-white border border-[#eddcd9] px-3 py-1 rounded-full whitespace-nowrap tabular-nums">
                                            {{ $srv['price'] }}
                                        </span>
                                    @endif
                                </div>
                                @if($site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-[#eddcd9] flex items-center justify-between text-xs">
                                        <span class="text-[#6c4d57]">تجربة راقية ومخصصة</span>
                                        <a href="{{ $site->whatsapp_url }}" class="text-primary hover:underline font-bold">حجز الجلسة &larr;</a>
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
            <section class="py-18 lg:py-22 bg-[#f5e9e6] text-[#2a151c] border-b border-[#e6d1cc]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">تجارب عميلاتنا</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#2a151c]">آراء من زرن مركزنا</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-white p-7 rounded-3xl border border-[#eddcd9] space-y-4 text-right">
                                <div class="flex items-center gap-1 text-amber-500 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-[#3b212a] leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-[#f5e9e6] pt-4">
                                    <div class="w-10 h-10 rounded-full bg-primary-soft font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'ع', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-[#2a151c] block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-[#6c4d57] block">{{ $testimonial['role'] ?? 'عميلة دائمة' }}</span>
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
            <section id="appointment" class="py-18 lg:py-24 bg-[#fdf7f6] text-[#2a151c] border-b border-[#eddcd9]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-primary block">حجز موعد سبا وتجميل</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#2a151c]">احجزي جلستك القادمة بكل سهولة</h2>
                            <p class="text-sm sm:text-base text-[#5e414b] leading-relaxed">
                                اختاري الخدمة والتاريخ المفضل وسيتواصل معكِ فريق الاستقبال لتأكيد موعدكِ الخاص.
                            </p>
                            <div class="space-y-3 pt-4 border-t border-[#eddcd9] text-sm text-[#5e414b]">
                                @if($site->working_hours)<p class="flex items-center gap-2.5"><i class="fa-regular fa-clock text-primary"></i> <span>{{ $site->working_hours }}</span></p>@endif
                                @if($site->address)<p class="flex items-start gap-2.5"><i class="fa-solid fa-location-dot text-primary mt-1"></i> <span>{{ $site->address }}</span></p>@endif
                            </div>
                        </div>

                        <div class="lg:col-span-7 bg-white border border-[#eddcd9] rounded-3xl p-6 sm:p-8 space-y-4">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-rose-50 border border-rose-200 text-rose-900'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#2a151c] mb-1.5">الاسم الكريم *</label>
                                        <input type="text" name="name" required placeholder="اسمكِ الكريم" class="w-full text-sm bg-[#fdf7f6] border border-[#e3ccc7] rounded-xl px-4 py-2.5 text-[#2a151c] focus:outline-none focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#2a151c] mb-1.5">رقم الجوال / الواتساب *</label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-[#fdf7f6] border border-[#e3ccc7] rounded-xl px-4 py-2.5 text-[#2a151c] dir-ltr text-left tabular-nums focus:outline-none focus:border-primary">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#2a151c] mb-1.5">الخدمة أو الباقة</label>
                                        <select name="service" class="w-full text-sm bg-[#fdf7f6] border border-[#e3ccc7] rounded-xl px-4 py-2.5 text-[#2a151c] focus:outline-none focus:border-primary">
                                            @include('themes.partials.service_options', ['defaults' => ['باقة العروس الملكية', 'تنظيف بشرة هيدرافيشل', 'علاج وترميم الشعر', 'جلسة سبا واسترخاء']])
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#2a151c] mb-1.5">تاريخ الموعد *</label>
                                        <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" required class="w-full text-sm bg-[#fdf7f6] border border-[#e3ccc7] rounded-xl px-4 py-2.5 text-[#2a151c] focus:outline-none focus:border-primary">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#2a151c] mb-1.5">ملاحظات إضافية (اختياري)</label>
                                    <input type="text" name="message" placeholder="مثال: حجز جناح خاص" class="w-full text-sm bg-[#fdf7f6] border border-[#e3ccc7] rounded-xl px-4 py-2.5 text-[#2a151c] focus:outline-none focus:border-primary">
                                </div>
                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5 rounded-full">
                                    تأكيد طلب الموعد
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
            <section class="py-12 bg-white border-b border-[#eddcd9]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-3xl overflow-hidden border border-[#eddcd9] h-80">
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
<footer class="bg-[#2a151c] text-[#f5e9e6] text-xs py-10 border-t border-[#4c0519]">
    <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
        <p class="font-bold">{{ $site->business_name }}</p>
        <p class="text-[#d6b9bf]">جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
    </div>
</footer>

<script>
function filterBeauty(category, btn) {
    document.querySelectorAll('.beauty-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-white', 'border', 'border-[#e3ccc7]', 'text-[#4c323b]');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-white', 'border', 'border-[#e3ccc7]', 'text-[#4c323b]');

    const cards = document.querySelectorAll('.beauty-card');
    cards.forEach(card => {
        const name = (card.getAttribute('data-name') || '').toLowerCase();
        const cat = (card.getAttribute('data-category') || '').toLowerCase();
        const kw = category.toLowerCase();
        if (category === 'all' || name.includes(kw) || cat.includes(kw)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection
