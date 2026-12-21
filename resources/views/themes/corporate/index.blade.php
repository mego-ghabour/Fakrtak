@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #f8fafc;
        --gallery-card: #ffffff;
        --gallery-text: #0f172a;
        --gallery-muted: #475569;
        --gallery-border: #e2e8f0;
    }
</style>
@endsection

@section('content')
<!-- Corporate Swiss Executive Navbar -->
<nav class="bg-white sticky top-0 z-30 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 rounded-lg bg-primary flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-building"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-black text-base sm:text-lg text-slate-950 block leading-snug truncate">{{ $site->business_name }}</span>
                @if($site->working_hours)
                    <span class="text-xs text-slate-600 hidden sm:block truncate">{{ $site->working_hours }}</span>
                @endif
            </div>
        </div>

        <div class="hidden lg:flex items-center gap-6 text-sm font-semibold text-slate-700">
            <a href="#about" class="hover:text-slate-950 transition">من نحن</a>
            @if($site->availableProducts->count() > 0)
                <a href="#products" class="hover:text-slate-950 transition">الحلول والباقات</a>
            @endif
            @if(!empty($site->services))
                <a href="#services" class="hover:text-slate-950 transition">الخدمات</a>
            @endif
            @foreach($site->publishedPages->take(2) as $navPage)
                <a href="{{ $navPage->url }}" class="hover:text-slate-950 transition">{{ $navPage->title }}</a>
            @endforeach
            <a href="#rfq" class="hover:text-slate-950 transition">عرض سعر رسمي</a>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @if($site->phone)
                <a href="tel:{{ $site->clean_phone }}" class="hidden md:inline-flex items-center gap-2 text-xs font-bold text-slate-700 hover:text-slate-950 px-3 py-2 rounded-lg border border-slate-200 transition">
                    <i class="fa-solid fa-phone text-primary"></i>
                    <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                </a>
            @endif
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 rounded-lg text-xs font-bold">
                    <i class="fa-solid fa-file-signature"></i>
                    <span>طلب عرض سعر</span>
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
            <!-- Swiss 50/50 Full-Bleed Architectural Split Hero -->
            <section class="bg-[#f8fafc] border-b border-slate-200 overflow-hidden">
                <div class="max-w-7xl mx-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                        <div class="lg:col-span-6 px-4 sm:px-6 lg:px-8 py-14 lg:py-24 flex flex-col justify-between space-y-8 text-right">
                            <div class="space-y-6">
                                @if($site->hero_badge)
                                    <p class="text-xs sm:text-sm font-bold text-primary flex items-center gap-2">
                                        <span class="w-6 h-0.5 bg-primary inline-block"></span>
                                        <span>{{ $site->hero_badge }}</span>
                                    </p>
                                @endif

                                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-black text-slate-950">
                                    {{ $site->tagline ?? $site->business_name }}
                                </h1>

                                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                                    {{ $site->hero_description ?? 'نقدم حلولاً مؤسسية وهندسية متكاملة تلبي تطلعات عملائنا بأعلى معايير الحوكمة والجودة والإتقان التنفيذي.' }}
                                </p>

                                <div class="flex flex-wrap items-center gap-3 pt-2">
                                    <a href="#rfq" class="inline-flex items-center gap-2 btn-primary px-7 py-3.5 rounded-lg font-bold text-sm">
                                        <i class="fa-solid fa-file-contract"></i>
                                        <span>{{ $site->cta_text ?: 'طلب عرض سعر لمشروعك' }}</span>
                                    </a>

                                    @if($site->availableProducts->count() > 0)
                                        <a href="#products" class="inline-flex items-center gap-2 bg-white text-slate-900 border border-slate-300 hover:border-slate-900 px-6 py-3.5 rounded-lg font-bold text-sm transition">
                                            <span>استعراض الباقات</span>
                                            <i class="fa-solid fa-arrow-left text-xs"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="pt-6 grid grid-cols-3 gap-6 border-t border-slate-200">
                                <div>
                                    <span class="text-2xl font-black text-slate-950 block tabular-nums">100%</span>
                                    <span class="text-xs text-slate-600 mt-0.5 block">التزام بالمواصفات</span>
                                </div>
                                <div>
                                    <span class="text-2xl font-black text-slate-950 block tabular-nums">+15 عاماً</span>
                                    <span class="text-xs text-slate-600 mt-0.5 block">خبرة معتمدة بالسوق</span>
                                </div>
                                <div>
                                    <span class="text-2xl font-black text-slate-950 block tabular-nums">+150</span>
                                    <span class="text-xs text-slate-600 mt-0.5 block">مشروع منجز بنجاح</span>
                                </div>
                            </div>
                        </div>

                        <!-- Full-Height Bleed Architectural Photo -->
                        <div class="lg:col-span-6 relative min-h-[320px] lg:min-h-[560px] bg-slate-200">
                            @if($site->hero_image)
                                <img src="{{ $site->hero_image_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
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
            <section class="py-16 lg:py-20 bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 border border-slate-200 rounded-xl overflow-hidden bg-[#f8fafc] text-right">
                        <div class="p-8 bg-white border-b md:border-b-0 md:border-l border-slate-200 space-y-3">
                            <span class="w-10 h-10 rounded-lg bg-primary-soft flex items-center justify-center text-base">
                                <i class="fa-solid fa-stamp"></i>
                            </span>
                            <h3 class="font-bold text-lg text-slate-950">معايير هندسية وترخيص معتمد</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">كادر مهني مرخص ومعتمد لدى الجهات الرسمية والمنصات الهندسية والبلدية لضمان جودة التنفيذ.</p>
                        </div>
                        <div class="p-8 bg-white border-b md:border-b-0 md:border-l border-slate-200 space-y-3">
                            <span class="w-10 h-10 rounded-lg bg-primary-soft flex items-center justify-center text-base">
                                <i class="fa-solid fa-timeline"></i>
                            </span>
                            <h3 class="font-bold text-lg text-slate-950">حوكمة زمنية صارمة للمشاريع</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">جداول زمنية واضحة ومحددة مع تقارير إنجاز دورية تضمن تسليم الأعمال دون أي تأخير.</p>
                        </div>
                        <div class="p-8 bg-white space-y-3">
                            <span class="w-10 h-10 rounded-lg bg-primary-soft flex items-center justify-center text-base">
                                <i class="fa-solid fa-handshake"></i>
                            </span>
                            <h3 class="font-bold text-lg text-slate-950">ضمان شامل وتقارير استلام</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">تسليم كامل بكافة المخططات التنفيذية وشهادات الضمان الرسمية على المواد والأعمال.</p>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <section id="products" class="py-18 lg:py-24 bg-[#f8fafc] border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2 max-w-xl">
                            <span class="text-xs font-bold text-primary block">الباقات والحلول التعاقدية</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-950">الباقات الهندسية والخدمات المتاحة</h2>
                            <p class="text-sm text-slate-600">اختر الباقة المناسبة واطلب دراسة مشروعك وتقديم العرض الفني والمالي مباشرة.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterCorporate('all', this)" class="corporate-filter-btn px-4 py-2 rounded-lg text-xs font-bold btn-primary">
                                كافة العروض
                            </button>
                            @php $categories = $site->productCategories(); @endphp
                            @if(count($categories) > 0)
                                @foreach($categories as $cat)
                                    <button type="button" onclick="filterCorporate('{{ $cat }}', this)" class="corporate-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:border-slate-900 hover:text-slate-950 transition">
                                        {{ $cat }}
                                    </button>
                                @endforeach
                            @else
                                <button type="button" onclick="filterCorporate('تصميم', this)" class="corporate-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:border-slate-900 transition">تصميم وديكور</button>
                                <button type="button" onclick="filterCorporate('إشراف', this)" class="corporate-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:border-slate-900 transition">إشراف ومقاولات</button>
                                <button type="button" onclick="filterCorporate('رخص', this)" class="corporate-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:border-slate-900 transition">تراخيص بلدية</button>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" id="corporateGrid">
                        @foreach($site->availableProducts as $product)
                            <article class="corporate-card bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-slate-400 transition-colors flex flex-col justify-between group text-right" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 bg-slate-950 text-white text-xs font-bold px-3 py-1 rounded-md">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                        @if($product->has_discount)
                                            <span class="absolute top-3 left-3 bg-rose-600 text-white text-xs font-bold px-2.5 py-1 rounded-md">
                                                خصم {{ $product->discount_percentage }}%
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-6 space-y-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="font-bold text-slate-950 text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-primary block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-slate-500 line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-slate-950 block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-3 text-xs text-slate-600 py-2 border-y border-slate-100">
                                            <span class="flex items-center gap-1"><i class="fa-solid fa-check text-primary"></i> إشراف معتمد</span>
                                            <span>&bull;</span>
                                            <span class="flex items-center gap-1"><i class="fa-solid fa-check text-primary"></i> تقرير فني</span>
                                        </div>

                                        @if($product->description)
                                            <p class="text-sm text-slate-600 leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3 rounded-lg">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>طلب استشارة أو تسعير عبر واتساب</span>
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
            <!-- Indexed 2-Column Executive Directory -->
            <section id="services" class="py-18 lg:py-24 bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">مجالات أعمالنا</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-950">حلول واستشارات مؤسسية شاملة</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->services as $service)
                            <div class="bg-[#f8fafc] rounded-xl p-6 border border-slate-200 hover:border-slate-400 transition-colors flex flex-col justify-between text-right">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-2">
                                        <h3 class="font-bold text-slate-950 text-lg">{{ $service['title'] ?? '' }}</h3>
                                        <p class="text-sm text-slate-600 leading-relaxed">{{ $service['description'] ?? '' }}</p>
                                    </div>
                                    @if(!empty($service['price']))
                                        <span class="text-xs font-bold text-slate-900 bg-white border border-slate-200 px-3 py-1.5 rounded-md tabular-nums shrink-0">{{ $service['price'] }}</span>
                                    @endif
                                </div>
                                @if($site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-slate-200 flex items-center justify-between">
                                        <span class="text-xs text-slate-500">تنفيذ وفق أعلى المواصفات</span>
                                        <a href="{{ $site->whatsapp_url }}" class="text-xs text-primary font-bold flex items-center gap-1 hover:underline">
                                            <span>طلب عرض سعر</span>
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
            <section class="py-18 lg:py-24 bg-[#f8fafc] border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">شركاء النجاح</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-950">شهادات عملائنا من المطورين والمؤسسات</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-white p-7 rounded-xl border border-slate-200 text-right space-y-4">
                                <div class="flex items-center gap-1 text-amber-500 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-slate-700 leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-slate-100 pt-4">
                                    <div class="w-10 h-10 rounded-lg bg-primary-soft font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'ش', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-slate-950 block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-slate-600 block">{{ $testimonial['role'] ?? 'شريك أعمال' }}</span>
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
            <section id="rfq" class="py-18 lg:py-24 bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-5 text-right">
                            <span class="text-xs font-bold text-primary block">عرض سعر رسمي (RFQ)</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-950">طلب دراسة وعرض سعر لمشروعك</h2>
                            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                                شاركنا بيانات مشروعك وسيقوم فريقنا بإعداد كراسة العرض المالي والفني وإرسالها لك خلال ساعات العمل الرسمية.
                            </p>
                            <div class="space-y-3 pt-4 border-t border-slate-200 text-sm text-slate-700">
                                @if($site->address)
                                    <div class="flex items-start gap-3">
                                        <i class="fa-solid fa-location-dot text-primary mt-1"></i>
                                        <span>{{ $site->address }}</span>
                                    </div>
                                @endif
                                @if($site->working_hours)
                                    <div class="flex items-center gap-3">
                                        <i class="fa-regular fa-clock text-primary"></i>
                                        <span>{{ $site->working_hours }}</span>
                                    </div>
                                @endif
                                @if($site->phone)
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid fa-phone text-primary"></i>
                                        <span class="dir-ltr tabular-nums font-bold">{{ $site->phone }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="lg:col-span-7 bg-[#f8fafc] border border-slate-200 rounded-xl p-6 sm:p-8 space-y-5">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-slate-900 text-white'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">اسم المنشأة أو العميل الكريم <span class="text-rose-600">*</span></label>
                                        <input type="text" name="name" required placeholder="اسمك الكريم أو اسم الشركة" class="w-full text-sm bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-slate-900">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">رقم الهاتف / الواتساب <span class="text-rose-600">*</span></label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-slate-900 dir-ltr text-left tabular-nums">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">نوع المشروع أو الخدمة</label>
                                        <select name="service" class="w-full text-sm bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-slate-900">
                                            @include('themes.partials.service_options', ['defaults' => ['تصميم معماري وديكور داخلي VIP', 'إشراف هندسي على أعمال العظم والتشطيب', 'إصدار رخص بناء وتراخيص بلدية', 'مقاولات عامة وتنفيذ مشاريع تسليم مفتاح']])
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">الموقع أو المدينة</label>
                                        <input type="text" name="message" placeholder="مثال: الرياض - حي النرجس" class="w-full text-sm bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-slate-900">
                                    </div>
                                </div>
                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5 rounded-lg">
                                    إرسال طلب عرض السعر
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
            <section class="py-12 bg-[#f8fafc] border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-xl overflow-hidden border border-slate-200 h-80 bg-white">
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

<!-- Multi-Column Corporate Footer -->
<footer class="bg-slate-950 text-slate-300 text-sm py-14 border-t border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-right pb-10 border-b border-slate-800">
            <div class="space-y-3">
                <span class="font-black text-lg text-white block">{{ $site->business_name }}</span>
                <p class="text-xs text-slate-400 leading-relaxed">{{ $site->tagline ?? $site->hero_description }}</p>
            </div>
            <div class="space-y-2 text-xs">
                <span class="font-bold text-white block mb-3">روابط سريعة</span>
                <a href="#about" class="block text-slate-400 hover:text-white transition">من نحن</a>
                <a href="#products" class="block text-slate-400 hover:text-white transition">الباقات والخدمات</a>
                <a href="#faq" class="block text-slate-400 hover:text-white transition">الأسئلة الشائعة</a>
                <a href="#rfq" class="block text-slate-400 hover:text-white transition">طلب عرض سعر</a>
            </div>
            <div class="space-y-2 text-xs text-slate-400">
                <span class="font-bold text-white block mb-3">معلومات التواصل</span>
                @if($site->address)<p>{{ $site->address }}</p>@endif
                @if($site->working_hours)<p>{{ $site->working_hours }}</p>@endif
                @if($site->phone)<p class="dir-ltr text-right font-bold text-white">{{ $site->phone }}</p>@endif
            </div>
        </div>
        <p class="text-xs text-slate-500 pt-6 text-center">جميع الحقوق محفوظة &copy; {{ date('Y') }} {{ $site->business_name }}</p>
    </div>
</footer>

<script>
function filterCorporate(keyword, btn) {
    document.querySelectorAll('.corporate-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-white', 'border', 'border-slate-300', 'text-slate-700');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-white', 'border', 'border-slate-300', 'text-slate-700');

    const cards = document.querySelectorAll('.corporate-card');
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
