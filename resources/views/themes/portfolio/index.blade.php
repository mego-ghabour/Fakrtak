@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #141414;
        --gallery-card: #1d1d1d;
        --gallery-text: #f5f4f0;
        --gallery-muted: #b5b2aa;
        --gallery-border: #2c2c2c;
    }
</style>
@endsection

@section('content')
<!-- Portfolio Editorial Gallery Navbar -->
<nav class="bg-[#f5f4f0] text-[#141414] sticky top-0 z-30 border-b border-[#e2dfd7]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 bg-[#141414] text-white flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-camera"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-black text-base sm:text-lg text-[#141414] block leading-snug truncate">{{ $site->business_name }}</span>
                <span class="text-xs text-[#59564e] hidden sm:block truncate">استوديو إنتاج بصري وهوية فنية</span>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="#products" class="hidden md:inline-flex text-xs font-bold text-[#141414] hover:text-primary px-3 py-2 transition">الباقات</a>
            <a href="#gallery" class="hidden md:inline-flex text-xs font-bold text-[#4d4a43] hover:text-[#141414] px-3 py-2 transition">المعرض</a>
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 text-xs font-bold">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>حجز جلسة تصوير</span>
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
            <!-- Magazine Cover Masthead Hero -->
            <section class="py-14 lg:py-20 bg-[#f5f4f0] text-[#141414] border-b border-[#e2dfd7]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="border-b border-[#d4d0c5] pb-8 text-right space-y-4">
                        @if($site->hero_badge)
                            <p class="text-xs sm:text-sm font-bold text-primary flex items-center gap-2">
                                <i class="fa-solid fa-camera-retro"></i>
                                <span>{{ $site->hero_badge }}</span>
                            </p>
                        @endif
                        <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-black text-[#141414] max-w-5xl">
                            {{ $site->tagline ?? $site->business_name }}
                        </h1>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-8">
                            <div class="bg-[#141414] p-2">
                                <div class="overflow-hidden aspect-[16/10] bg-[#222]">
                                    @if($site->hero_image)
                                        <img src="{{ $site->hero_image_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=1200&q=80" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-4 space-y-6 text-right flex flex-col justify-between">
                            <p class="text-base text-[#4d4a43] leading-relaxed">
                                {{ $site->hero_description ?? 'شغوفون بتوثيق اللحظات الاستثنائية وإنتاج محتوى بصري سينمائي يخلد مناسباتكم ويرتقي بعلامتكم التجارية.' }}
                            </p>

                            <div class="flex flex-col gap-3">
                                <a href="#products" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-bold px-7 py-3.5 text-sm">
                                    <i class="fa-solid fa-camera-retro"></i>
                                    <span>تصفح باقات التصوير</span>
                                </a>
                                <a href="#contact" class="w-full inline-flex items-center justify-center gap-2 bg-white text-[#141414] border border-[#cfc9bc] hover:border-[#141414] px-6 py-3.5 font-bold text-sm transition">
                                    <span>حجز جلسة تصوير</span>
                                </a>
                            </div>

                            <div class="grid grid-cols-2 gap-4 pt-6 border-t border-[#d4d0c5]">
                                <div>
                                    <span class="text-xl font-black text-[#141414] block tabular-nums">4K / 8K</span>
                                    <span class="text-xs text-[#59564e]">جودة سينمائية</span>
                                </div>
                                <div>
                                    <span class="text-xl font-black text-[#141414] block tabular-nums">+500</span>
                                    <span class="text-xs text-[#59564e]">جلسة ومناسبة</span>
                                </div>
                                <div>
                                    <span class="text-xl font-black text-[#141414] block tabular-nums">RAW</span>
                                    <span class="text-xs text-[#59564e]">تعديل احترافي</span>
                                </div>
                                <div>
                                    <span class="text-xl font-black text-[#141414] block tabular-nums">درون</span>
                                    <span class="text-xs text-[#59564e]">تصوير جوي</span>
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
            <section class="py-16 bg-white text-[#141414] border-b border-[#e2dfd7]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-right">
                        <div class="pt-5 border-t-2 border-primary space-y-2">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-bullseye text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">إتقان ودقة في مواعيد التسليم</h3>
                            </div>
                            <p class="text-sm text-[#4d4a43] leading-relaxed">التزام صارم بجدول التصوير ومواعيد تسليم الصور والفيديوهات عبر رابط سحابي آمن.</p>
                        </div>
                        <div class="pt-5 border-t-2 border-[#141414] space-y-2">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-lightbulb text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">إخراج سينمائي وإبداع بصري</h3>
                            </div>
                            <p class="text-sm text-[#4d4a43] leading-relaxed">زوايا تصوير مبتكرة وإضاءة سينمائية تبرز أدق التفاصيل وتمنح أعمالكم طابعاً نخبوياً.</p>
                        </div>
                        <div class="pt-5 border-t-2 border-[#141414] space-y-2">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-sliders text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">ريتاتش ومعالجة لونية متقدمة</h3>
                            </div>
                            <p class="text-sm text-[#4d4a43] leading-relaxed">معالجة لونية دقيقة وتعديل مخصص للبشرة والمنتجات بأعلى معايير الجودة.</p>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <section id="products" class="py-18 lg:py-24 bg-[#141414] text-[#f5f4f0] border-b border-[#2c2c2c]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-bold text-amber-300 block">باقات الإنتاج والتصوير</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-white">اختر باقة التغطية المناسبة</h2>
                            <p class="text-sm text-[#b5b2aa]">تصوير احترافي للأعراس، المنتجات، والبورتريه بأحدث العدسات السينمائية.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterPortfolio('all', this)" class="portfolio-filter-btn px-4 py-2 text-xs font-bold btn-primary">
                                كافة الباقات
                            </button>
                            @foreach($site->productCategories() as $cat)
                                <button type="button" onclick="filterPortfolio('{{ $cat }}', this)" class="portfolio-filter-btn px-4 py-2 text-xs font-bold bg-[#1d1d1d] border border-[#2c2c2c] text-[#b5b2aa] hover:text-white transition">
                                    {{ $cat }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($site->availableProducts as $product)
                            <article class="portfolio-card bg-[#1d1d1d] border border-[#2c2c2c] overflow-hidden hover:border-amber-400 transition-colors flex flex-col justify-between group text-right" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-[#141414] overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 bg-[#141414] text-amber-300 border border-[#3a3a3a] text-xs font-bold px-3 py-1">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-6 space-y-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="font-bold text-white text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-amber-300 block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-[#88857d] line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-amber-300 block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($product->description)
                                            <p class="text-sm text-[#b5b2aa] leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>حجز الباقة عبر واتساب</span>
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
            <section id="services" class="py-18 lg:py-22 bg-[#f5f4f0] text-[#141414] border-b border-[#e2dfd7]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">خدمات الاستوديو الإضافية</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#141414]">الإنتاج والمونتاج والخدمات الإبداعية</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->services as $srv)
                            <div class="bg-white border border-[#e2dfd7] p-6 flex flex-col justify-between text-right">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-1.5">
                                        <h3 class="font-bold text-lg text-[#141414]">{{ $srv['title'] ?? '' }}</h3>
                                        <p class="text-sm text-[#4d4a43] leading-relaxed">{{ $srv['description'] ?? '' }}</p>
                                    </div>
                                    @if(!empty($srv['price']))
                                        <span class="text-xs font-bold text-primary bg-[#f5f4f0] border border-[#e2dfd7] px-3 py-1 whitespace-nowrap tabular-nums">
                                            {{ $srv['price'] }}
                                        </span>
                                    @endif
                                </div>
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
            <section class="py-18 lg:py-22 bg-white text-[#141414] border-b border-[#e2dfd7]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">انطباعات عملائنا</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#141414]">ماذا قالوا عن عدستنا</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-[#f5f4f0] p-7 border border-[#e2dfd7] space-y-4 text-right">
                                <div class="flex items-center gap-1 text-amber-500 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-[#2d2b27] leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-[#e2dfd7] pt-4">
                                    <div class="w-10 h-10 bg-[#141414] text-white font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'ع', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-[#141414] block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-[#59564e] block">{{ $testimonial['role'] ?? 'عميل' }}</span>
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
            <section id="contact" class="py-18 lg:py-24 bg-[#f5f4f0] text-[#141414] border-b border-[#e2dfd7]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-primary block">حجز جلسة تصوير</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#141414]">احجز موعد جلستك الإبداعية</h2>
                            <p class="text-sm sm:text-base text-[#4d4a43] leading-relaxed">
                                شاركنا تفاصيل المناسبة أو المشروع التجاري وسننسق معك جدول التصوير والتجهيز.
                            </p>
                        </div>

                        <div class="lg:col-span-7 bg-white border border-[#e2dfd7] p-6 sm:p-8 space-y-4">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-[#141414] text-amber-300'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#141414] mb-1.5">الاسم الكريم *</label>
                                        <input type="text" name="name" required placeholder="اسمك الكريم" class="w-full text-sm bg-[#f5f4f0] border border-[#cfc9bc] px-3.5 py-2.5 text-[#141414] focus:outline-none focus:border-[#141414]">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#141414] mb-1.5">رقم الهاتف / الواتساب *</label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-[#f5f4f0] border border-[#cfc9bc] px-3.5 py-2.5 text-[#141414] dir-ltr text-left tabular-nums focus:outline-none focus:border-[#141414]">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#141414] mb-1.5">نوع الجلسة</label>
                                        <select name="service" class="w-full text-sm bg-[#f5f4f0] border border-[#cfc9bc] px-3.5 py-2.5 text-[#141414] focus:outline-none focus:border-[#141414]">
                                            @include('themes.partials.service_options', ['defaults' => ['تغطية أعراس ومناسبات', 'تصوير منتجات وإعلانات', 'جلسة بورتريه شخصي', 'إنتاج فيديو دعائي']])
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#141414] mb-1.5">تاريخ التصوير المقترح *</label>
                                        <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" required class="w-full text-sm bg-[#f5f4f0] border border-[#cfc9bc] px-3.5 py-2.5 text-[#141414] focus:outline-none focus:border-[#141414]">
                                    </div>
                                </div>
                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5">
                                    إرسال طلب حجز الجلسة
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
            <section class="py-12 bg-white border-b border-[#e2dfd7]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="border border-[#e2dfd7] h-80">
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
<footer class="bg-[#141414] text-[#b5b2aa] text-xs py-10 border-t border-[#2c2c2c]">
    <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
        <p class="font-bold text-white">{{ $site->business_name }}</p>
        <p>جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
    </div>
</footer>

<script>
function filterPortfolio(keyword, btn) {
    document.querySelectorAll('.portfolio-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-[#1d1d1d]', 'border', 'border-[#2c2c2c]', 'text-[#b5b2aa]');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-[#1d1d1d]', 'border', 'border-[#2c2c2c]', 'text-[#b5b2aa]');

    const cards = document.querySelectorAll('.portfolio-card');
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
