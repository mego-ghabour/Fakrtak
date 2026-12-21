@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #f4f5f7;
        --gallery-card: #ffffff;
        --gallery-text: #111827;
        --gallery-muted: #4b5563;
        --gallery-border: #e5e7eb;
    }
</style>
@endsection

@section('content')
<!-- Real Estate Architectural Light Navbar -->
<nav class="bg-white text-slate-900 sticky top-0 z-30 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 rounded-lg btn-primary flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-city"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-black text-base sm:text-lg text-slate-950 block leading-snug truncate">{{ $site->business_name }}</span>
                <span class="text-xs text-slate-600 hidden sm:block truncate">وساطة وتسويق عقاري مرخص · رخصة فال</span>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <a href="#properties" class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                <span>العروض العقارية</span>
            </a>
            <a href="#inspection" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold text-slate-800 bg-slate-100 hover:bg-slate-200 transition">
                <i class="fa-regular fa-calendar-check text-primary"></i>
                <span>حجز معاينة</span>
            </a>
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 rounded-lg text-xs font-bold">
                    <i class="fa-solid fa-key"></i>
                    <span>تواصل مع الوسيط</span>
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
            <!-- Centered Monumental Editorial + Panoramic Property Showcase -->
            <section class="py-14 lg:py-20 bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="max-w-3xl mx-auto text-center space-y-5">
                        @if($site->hero_badge)
                            <p class="text-xs sm:text-sm font-bold text-primary inline-flex items-center gap-2 bg-[#f4f5f7] px-4 py-1.5 rounded-full border border-slate-200">
                                <i class="fa-solid fa-building-circle-check"></i>
                                <span>{{ $site->hero_badge }}</span>
                            </p>
                        @endif

                        <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-slate-950">
                            {{ $site->tagline ?? $site->business_name }}
                        </h1>

                        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto">
                            {{ $site->hero_description ?? 'نقدم نخبة المشاريع والوحدات العقارية السكنية والتجارية في أرقى المواقع مع تسهيلات بنكية وضمانات شاملة.' }}
                        </p>

                        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                            <a href="#properties" class="inline-flex items-center gap-2 btn-primary px-7 py-3.5 rounded-lg font-bold text-sm">
                                <i class="fa-solid fa-building"></i>
                                <span>تصفح العروض العقارية</span>
                            </a>

                            <a href="#inspection" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-900 px-6 py-3.5 rounded-lg font-bold text-sm transition">
                                <i class="fa-regular fa-calendar-check text-primary"></i>
                                <span>حجز موعد معاينة</span>
                            </a>

                            @if($site->phone)
                                <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-bold text-slate-700 hover:text-slate-950 transition">
                                    <i class="fa-solid fa-phone text-primary"></i>
                                    <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Wide Panoramic Showcase Frame -->
                    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                        <div class="aspect-[16/8] sm:aspect-[21/9] overflow-hidden">
                            @if($site->hero_image)
                                <img src="{{ $site->hero_image_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1400&q=80" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="bg-[#0f172a] text-white px-6 py-4 grid grid-cols-1 sm:grid-cols-3 gap-4 text-right text-xs">
                            <div class="flex items-center gap-2.5"><i class="fa-solid fa-certificate text-sky-400"></i> <span>ترخيص وساطة عقارية معتمد (رخصة فال)</span></div>
                            <div class="flex items-center gap-2.5"><i class="fa-solid fa-landmark text-sky-400"></i> <span>تسهيلات بنكية وحلول تمويل عقاري</span></div>
                            <div class="flex items-center gap-2.5"><i class="fa-solid fa-shield-halved text-sky-400"></i> <span>ضمانات إنشائية وإفراغ فوري موثق</span></div>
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
            <!-- Asymmetric 1+2 Architectural Highlight Row -->
            <section class="py-14 bg-[#f4f5f7] border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-right">
                        <div class="lg:col-span-5 bg-[#0f172a] text-white p-8 rounded-2xl space-y-3 flex flex-col justify-between">
                            <div class="space-y-3">
                                <span class="text-xs font-bold text-sky-400 block">اعتماد وموثوقية</span>
                                <h3 class="font-black text-xl">وساطة معتمدة برخصة فال العقارية</h3>
                                <p class="text-sm text-slate-300 leading-relaxed">مرخصون رسمياً من الهيئة العامة للعقار لضمان صفقات بيع وإيجار موثوقة وقانونية 100%.</p>
                            </div>
                            <span class="text-xs text-slate-400 pt-4 border-t border-slate-800 block">توثيق إلكتروني وعقود رسمية</span>
                        </div>
                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="bg-white p-7 rounded-2xl border border-slate-200 space-y-2.5">
                                <i class="fa-solid fa-map-location-dot text-primary text-lg"></i>
                                <h3 class="font-bold text-lg text-slate-950">مواقع استراتيجية وأحياء واعدة</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">ننتقي مشاريعنا في مناطق ذات عوائد استثمارية متنامية وقريبة من كافة الخدمات الحيوية.</p>
                            </div>
                            <div class="bg-white p-7 rounded-2xl border border-slate-200 space-y-2.5">
                                <i class="fa-solid fa-hand-holding-dollar text-primary text-lg"></i>
                                <h3 class="font-bold text-lg text-slate-950">تسهيلات بنكية وحلول تمويل</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">شراكات مع البنوك المحلية لتقديم أفضل برامج التمويل العقاري بأقل هامش ربح.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <!-- 2-Column Wide Property Showcase Cards -->
            <section id="properties" class="py-18 lg:py-24 bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-bold text-primary block">عروض الوحدات والمشاريع</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-slate-950">العقارات والفرص الاستثمارية المتاحة</h2>
                            <p class="text-sm text-slate-600">تصفح العقارات المتاحة واحجز موعد معاينتك الميدانية مباشرة.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterProperty('all', this)" class="prop-filter-btn px-4 py-2 rounded-lg text-xs font-bold btn-primary">
                                كافة العروض
                            </button>
                            @php $categories = $site->productCategories(); @endphp
                            @if(count($categories) > 0)
                                @foreach($categories as $cat)
                                    <button type="button" onclick="filterProperty('{{ $cat }}', this)" class="prop-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#f4f5f7] border border-slate-200 text-slate-700 hover:border-slate-900 transition">
                                        {{ $cat }}
                                    </button>
                                @endforeach
                            @else
                                <button type="button" onclick="filterProperty('فيلا', this)" class="prop-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#f4f5f7] border border-slate-200 text-slate-700 transition">فلل وقصور</button>
                                <button type="button" onclick="filterProperty('شقة', this)" class="prop-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#f4f5f7] border border-slate-200 text-slate-700 transition">شقق تمليك</button>
                                <button type="button" onclick="filterProperty('أرض', this)" class="prop-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#f4f5f7] border border-slate-200 text-slate-700 transition">أراضي استثمارية</button>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8" id="propertiesGrid">
                        @foreach($site->availableProducts as $product)
                            <article class="prop-card bg-[#f4f5f7] rounded-2xl border border-slate-200 overflow-hidden hover:border-slate-400 transition-colors flex flex-col justify-between group text-right" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/9] bg-slate-200 overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 bg-[#0f172a] text-white text-xs font-bold px-3 py-1 rounded-md">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                        @if($product->has_discount)
                                            <span class="absolute top-3 left-3 bg-rose-600 text-white text-xs font-bold px-2.5 py-1 rounded-md">
                                                عرض خاص {{ $product->discount_percentage }}%
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-6 space-y-3">
                                        <div class="flex items-start justify-between gap-4">
                                            <h3 class="font-bold text-slate-950 text-lg leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-lg font-black text-primary block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-slate-500 line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-lg font-black text-slate-950 block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600 py-2 border-y border-slate-200">
                                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-file-shield text-primary"></i> إفراغ فوري</span>
                                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-building-columns text-primary"></i> يقبل التمويل البنكي</span>
                                            @if($product->category)
                                                <span class="flex items-center gap-1.5"><i class="fa-solid fa-tag text-primary"></i> {{ $product->category }}</span>
                                            @endif
                                        </div>
                                        @if($product->description)
                                            <p class="text-sm text-slate-600 leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="px-6 pb-6">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3.5 rounded-lg">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>طلب معاينة وتفاصيل العقار عبر واتساب</span>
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
            <section id="services" class="py-18 lg:py-22 bg-[#f4f5f7] border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">الخدمات العقارية والاستثمارية</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-950">خدماتنا في التطوير وإدارة الأملاك</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($site->services as $srv)
                            <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col justify-between text-right">
                                <div class="space-y-2">
                                    <h3 class="font-bold text-lg text-slate-950">{{ $srv['title'] ?? '' }}</h3>
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $srv['description'] ?? '' }}</p>
                                </div>
                                @if(!empty($srv['price']) || $site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                        @if(!empty($srv['price']))
                                            <span class="font-bold text-primary bg-[#f4f5f7] px-3 py-1 rounded-md tabular-nums">{{ $srv['price'] }}</span>
                                        @else
                                            <span class="text-slate-500">خدمة عقارية</span>
                                        @endif
                                        @if($site->whatsapp)
                                            <a href="{{ $site->whatsapp_url }}" class="text-primary hover:underline font-bold">استفسر الآن &larr;</a>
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
            <section class="py-18 lg:py-22 bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">شهادات الملاك والمستثمرين</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-slate-950">آراء عملائنا في مشاريعنا العقارية</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-[#f4f5f7] p-7 rounded-2xl border border-slate-200 space-y-4 text-right">
                                <div class="flex items-center gap-1 text-amber-500 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-slate-700 leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-slate-200 pt-4">
                                    <div class="w-10 h-10 rounded-lg bg-primary-soft font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'ع', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-slate-950 block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-slate-600 block">{{ $testimonial['role'] ?? 'عميل عقاري' }}</span>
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
            <section id="inspection" class="py-18 lg:py-24 bg-[#0f172a] text-white border-b border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-sky-400 block">معاينة ميدانية واستشارة تمويل</span>
                            <h2 class="text-2xl sm:text-3xl font-black">احجز موعد معاينة العقار</h2>
                            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                                حدد العقار أو الحي الذي تبحث فيه وسيرتب لك مستشارنا العقاري جولة معاينة شاملة.
                            </p>
                            <div class="space-y-3 pt-4 border-t border-slate-800 text-sm text-slate-300">
                                @if($site->address)<p class="flex items-start gap-2.5"><i class="fa-solid fa-location-dot text-sky-400 mt-1"></i> <span>{{ $site->address }}</span></p>@endif
                                @if($site->working_hours)<p class="flex items-center gap-2.5"><i class="fa-regular fa-clock text-sky-400"></i> <span>{{ $site->working_hours }}</span></p>@endif
                            </div>
                        </div>

                        <div class="lg:col-span-7 bg-white text-slate-900 rounded-2xl p-6 sm:p-8 space-y-4">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-sky-50 border border-sky-200 text-sky-900'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">الاسم الكريم *</label>
                                        <input type="text" name="name" required placeholder="اسمك الكريم" class="w-full text-sm bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">رقم الهاتف / الواتساب *</label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2.5 dir-ltr text-left tabular-nums focus:outline-none focus:border-primary">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">نوع العقار المطلوب</label>
                                        <select name="service" class="w-full text-sm bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                            @include('themes.partials.service_options', ['defaults' => ['فيلا سكنية', 'شقة تمليك', 'أرض تجارية أو سكنية', 'استشارة تمويل عقاري']])
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">تاريخ المعاينة المفضل</label>
                                        <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" class="w-full text-sm bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">الميزانية أو الحي المفضل</label>
                                    <input type="text" name="message" placeholder="مثال: شمال الرياض - ميزانية 2 مليون" class="w-full text-sm bg-slate-50 border border-slate-300 rounded-lg px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                </div>
                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5 rounded-lg">
                                    تأكيد طلب المعاينة العقارية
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
            <section class="py-12 bg-[#f4f5f7] border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl overflow-hidden border border-slate-200 h-80 bg-white">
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
<footer class="bg-slate-950 text-slate-300 text-xs py-12 border-t border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-right">
        <div>
            <span class="font-bold text-white text-sm block">{{ $site->business_name }}</span>
            @if($site->address)<span class="text-slate-400 block mt-1">{{ $site->address }}</span>@endif
        </div>
        <p class="text-slate-400">جميع الحقوق محفوظة &copy; {{ date('Y') }} {{ $site->business_name }}</p>
    </div>
</footer>

<script>
function filterProperty(category, btn) {
    document.querySelectorAll('.prop-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-[#f4f5f7]', 'border', 'border-slate-200', 'text-slate-700');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-[#f4f5f7]', 'border', 'border-slate-200', 'text-slate-700');

    const cards = document.querySelectorAll('.prop-card');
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
