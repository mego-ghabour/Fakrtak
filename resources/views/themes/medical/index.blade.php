@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #f3f9f8;
        --gallery-card: #ffffff;
        --gallery-text: #0f2926;
        --gallery-muted: #45625e;
        --gallery-border: #d5e8e4;
    }
</style>
@endsection

@section('content')
<!-- Top Clinic Info Strip -->
<div class="bg-[#0f2926] text-teal-50 text-xs py-2.5 px-4 border-b border-[#193d38]">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-4">
            @if($site->working_hours)
                <span class="flex items-center gap-1.5"><i class="fa-regular fa-clock text-teal-300"></i> {{ $site->working_hours }}</span>
            @endif
            @if($site->address)
                <span class="hidden sm:flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-teal-300"></i> {{ $site->address }}</span>
            @endif
        </div>
        @if($site->phone)
            <a href="tel:{{ $site->clean_phone }}" class="hover:text-white transition flex items-center gap-1.5">
                <i class="fa-solid fa-phone text-teal-300"></i>
                <span class="dir-ltr tabular-nums font-bold">{{ $site->phone }}</span>
            </a>
        @endif
    </div>
</div>

<!-- Medical Clean Minimal Navbar -->
<nav class="bg-white sticky top-0 z-30 border-b border-[#e0ece9]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 rounded-xl btn-primary flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-stethoscope"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-extrabold text-base sm:text-lg text-[#0f2926] block leading-snug truncate">{{ $site->business_name }}</span>
                <span class="text-xs text-[#3b6660] hidden sm:block truncate">رعاية طبية موثوقة ومواعيد فورية</span>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @if($site->availableProducts->count() > 0)
                <a href="#products" class="hidden md:inline-flex text-xs font-bold text-[#0f2926] hover:text-primary px-3 py-2 transition">الباقات الطبية</a>
            @endif
            <a href="#faq" class="hidden md:inline-flex text-xs font-bold text-[#3b5450] hover:text-[#0f2926] px-3 py-2 transition">الأسئلة الشائعة</a>
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>حجز موعد كشف</span>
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
            <!-- Clinical Vertical Portrait Split with Overlapping Trust Card -->
            <section class="py-14 lg:py-22 bg-[#f3f9f8] border-b border-[#d5e8e4]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <div class="lg:col-span-5 order-2 lg:order-1 relative">
                            <div class="rounded-3xl overflow-hidden border border-[#d5e8e4] bg-white p-2.5">
                                <div class="rounded-2xl overflow-hidden aspect-[4/5] bg-[#e6f3f0]">
                                    @if($site->hero_image)
                                        <img src="{{ $site->hero_image_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1000&q=80" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </div>
                            <div class="bg-white border border-[#d5e8e4] rounded-2xl p-4 mt-4 lg:mt-0 lg:absolute lg:-bottom-5 lg:-right-5 flex items-center gap-3 max-w-xs">
                                <span class="w-10 h-10 rounded-xl btn-primary flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-shield-heart"></i>
                                </span>
                                <div class="text-right">
                                    <span class="text-xs font-black text-[#0f2926] block">تعقيم رقمي وبروتوكول آمن 100%</span>
                                    <span class="text-[11px] text-[#3b5450]">كادر طبي استشاري مرخص</span>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-7 order-1 lg:order-2 space-y-6 text-right">
                            @if($site->hero_badge)
                                <p class="text-xs sm:text-sm font-bold text-primary flex items-center gap-2">
                                    <i class="fa-solid fa-heart-pulse"></i>
                                    <span>{{ $site->hero_badge }}</span>
                                </p>
                            @endif

                            <h1 class="text-2xl sm:text-3xl lg:text-[40px] font-black text-[#0f2926]">
                                {{ $site->tagline ?? $site->business_name }}
                            </h1>

                            <p class="text-base sm:text-lg text-[#3b5450] leading-relaxed max-w-2xl">
                                {{ $site->hero_description ?? 'نحرص على تقديم أرقى مستويات الرعاية الصحية بأحدث التقنيات وأفضل الكوادر الطبية المتخصصة لضمان صحتكم وسلامتكم.' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a href="#booking" class="inline-flex items-center gap-2 btn-primary px-7 py-3.5 rounded-xl font-bold text-sm">
                                    <i class="fa-solid fa-calendar-check"></i>
                                    <span>احجز استشارتك الطبية الآن</span>
                                </a>

                                @if($site->phone)
                                    <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 bg-white text-[#0f2926] border border-[#c4ddd8] hover:border-[#0f2926] px-6 py-3.5 rounded-xl font-bold text-sm transition">
                                        <i class="fa-solid fa-phone text-primary"></i>
                                        <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                                    </a>
                                @endif
                            </div>

                            <div class="grid grid-cols-3 gap-4 pt-6 border-t border-[#d5e8e4]">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-shield-virus text-primary text-base"></i>
                                    <span class="text-xs sm:text-sm font-bold text-[#0f2926]">تعقيم فائق 100%</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-user-doctor text-primary text-base"></i>
                                    <span class="text-xs sm:text-sm font-bold text-[#0f2926]">أطباء استشاريون</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-microscope text-primary text-base"></i>
                                    <span class="text-xs sm:text-sm font-bold text-[#0f2926]">أجهزة رقمية</span>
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
            <section class="py-16 bg-white border-b border-[#e0ece9]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-right">
                        <div class="p-6 rounded-2xl bg-[#f3f9f8] border border-[#d5e8e4] space-y-2">
                            <div class="flex items-center gap-2.5 text-[#0f2926]">
                                <i class="fa-solid fa-clock-rotate-left text-primary text-lg"></i>
                                <h3 class="font-bold text-base sm:text-lg">دقة في المواعيد دون انتظار</h3>
                            </div>
                            <p class="text-sm text-[#3b5450] leading-relaxed">نظام حجز إلكتروني يضمن دخولك للكشف في موعدك المحدد تماماً بكل راحة وخصوصية.</p>
                        </div>
                        <div class="p-6 rounded-2xl bg-[#f3f9f8] border border-[#d5e8e4] space-y-2">
                            <div class="flex items-center gap-2.5 text-[#0f2926]">
                                <i class="fa-solid fa-certificate text-primary text-lg"></i>
                                <h3 class="font-bold text-base sm:text-lg">شهادات واعتمادات طبية</h3>
                            </div>
                            <p class="text-sm text-[#3b5450] leading-relaxed">تطبيق أعلى معايير الجودة ومكافحة العدوى والبروتوكولات الصحية المعتمدة عالمياً.</p>
                        </div>
                        <div class="p-6 rounded-2xl bg-[#f3f9f8] border border-[#d5e8e4] space-y-2">
                            <div class="flex items-center gap-2.5 text-[#0f2926]">
                                <i class="fa-solid fa-headset text-primary text-lg"></i>
                                <h3 class="font-bold text-base sm:text-lg">متابعة مستمرة بعد العلاج</h3>
                            </div>
                            <p class="text-sm text-[#3b5450] leading-relaxed">تواصل مباشر مع فريقنا الطبي للاطمئنان على تعافيك والإجابة عن جميع استفساراتك.</p>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <section id="products" class="py-18 lg:py-24 bg-[#f3f9f8] border-b border-[#d5e8e4]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-bold text-primary block">العروض والباقات العلاجية</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#0f2926]">الباقات والإجراءات الطبية المتاحة</h2>
                            <p class="text-sm text-[#3b5450]">اختر الباقة المناسبة لك واحجز موعدك مباشرة عبر واتساب.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterMedical('all', this)" class="medical-filter-btn px-4 py-2 rounded-xl text-xs font-bold btn-primary">
                                كافة الباقات
                            </button>
                            @foreach($site->productCategories() as $cat)
                                <button type="button" onclick="filterMedical('{{ $cat }}', this)" class="medical-filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-white border border-[#c4ddd8] text-[#0f2926] transition">
                                    {{ $cat }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($site->availableProducts as $product)
                            <article class="medical-card bg-white rounded-2xl border border-[#d5e8e4] overflow-hidden hover:border-primary transition-colors flex flex-col justify-between group text-right" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-[#e6f3f0] overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 bg-[#0f2926] text-white text-xs font-bold px-3 py-1 rounded-lg">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-6 space-y-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="font-bold text-[#0f2926] text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-primary block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-[#6e8a85] line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-[#0f2926] block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($product->description)
                                            <p class="text-sm text-[#3b5450] leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3 rounded-xl">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>حجز الموعد عبر واتساب</span>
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
            <section class="py-18 lg:py-22 bg-white border-b border-[#e0ece9]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">التخصصات والخدمات المتاحة</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#0f2926]">خدماتنا الطبية والتجميلية</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($site->services as $service)
                            <div class="bg-[#f3f9f8] rounded-2xl p-6 border border-[#d5e8e4] flex flex-col justify-between text-right">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="font-bold text-[#0f2926] text-lg">{{ $service['title'] ?? '' }}</h3>
                                        <i class="fa-solid fa-tooth text-primary text-base"></i>
                                    </div>
                                    <p class="text-sm text-[#3b5450] leading-relaxed">{{ $service['description'] ?? '' }}</p>
                                </div>
                                @if(!empty($service['price']) || $site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-[#d5e8e4] flex items-center justify-between">
                                        @if(!empty($service['price']))
                                            <span class="text-xs font-bold text-primary bg-white border border-[#d5e8e4] px-3 py-1 rounded-lg tabular-nums">{{ $service['price'] }}</span>
                                        @else
                                            <span class="text-xs text-[#45625e]">رعاية تخصصية</span>
                                        @endif
                                        @if($site->whatsapp)
                                            <a href="{{ $site->whatsapp_url }}" class="text-xs text-primary font-bold flex items-center gap-1 hover:underline">
                                                <span>حجز موعد</span>
                                                <i class="fa-solid fa-arrow-left text-xs"></i>
                                            </a>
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
            <section class="py-18 lg:py-22 bg-[#f3f9f8] border-b border-[#d5e8e4]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">تجارب المراجعين</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#0f2926]">آراء من وثقوا برعايتنا الطبية</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-white p-7 rounded-2xl border border-[#d5e8e4] space-y-4 text-right">
                                <div class="flex items-center gap-1 text-amber-500 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-[#1e3d39] leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-[#ebf4f2] pt-4">
                                    <div class="w-10 h-10 rounded-full bg-primary-soft font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'م', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-[#0f2926] block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-[#45625e] block">{{ $testimonial['role'] ?? 'مراجع' }}</span>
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
            <section id="booking" class="py-18 lg:py-24 bg-[#0f2926] text-white border-b border-[#193d38]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-teal-300 block">حجز المواعيد الطبية</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-white">احجز موعد كشفك الطبي الآن</h2>
                            <p class="text-sm sm:text-base text-teal-100 leading-relaxed">
                                سجل بياناتك وسيقوم منسق المواعيد بتأكيد الحجز معك عبر واتساب أو الهاتف فوراً.
                            </p>
                            <div class="space-y-3 pt-4 border-t border-[#1d4843] text-sm text-teal-100">
                                @if($site->working_hours)
                                    <p class="flex items-center gap-2.5"><i class="fa-regular fa-clock text-teal-300"></i> <span>{{ $site->working_hours }}</span></p>
                                @endif
                                @if($site->address)
                                    <p class="flex items-start gap-2.5"><i class="fa-solid fa-location-dot text-teal-300 mt-1"></i> <span>{{ $site->address }}</span></p>
                                @endif
                                @if($site->whatsapp)
                                    <a href="{{ route('sites.whatsapp', $site->slug) }}" target="_blank" class="inline-flex items-center gap-2 text-xs text-teal-300 hover:text-white font-bold pt-2">
                                        <i class="fa-brands fa-whatsapp text-base"></i>
                                        <span>أو احجز مباشرة عبر واتساب العيادة &larr;</span>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="lg:col-span-7 bg-white text-[#0f2926] p-6 sm:p-8 rounded-2xl space-y-4">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-teal-50 border border-teal-200 text-teal-900'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#0f2926] mb-1.5">اسم المراجع الكريم <span class="text-rose-600">*</span></label>
                                        <input type="text" name="name" required placeholder="اسمك الكريم" class="w-full text-sm bg-[#f3f9f8] border border-[#c4ddd8] rounded-xl px-3.5 py-2.5 text-[#0f2926] focus:outline-none focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#0f2926] mb-1.5">رقم الهاتف / الواتساب <span class="text-rose-600">*</span></label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-[#f3f9f8] border border-[#c4ddd8] rounded-xl px-3.5 py-2.5 text-[#0f2926] focus:outline-none focus:border-primary dir-ltr text-left tabular-nums">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-[#0f2926] mb-1.5">العيادة أو الإجراء المطلوب</label>
                                    <select name="service" class="w-full text-sm bg-[#f3f9f8] border border-[#c4ddd8] rounded-xl px-3.5 py-2.5 text-[#0f2926] focus:outline-none focus:border-primary">
                                        @include('themes.partials.service_options', ['defaults' => ['تبييض وتنظيف الأسنان', 'زراعة وتركيبات الأسنان', 'تقويم الأسنان', 'علاج الجذور والأعصاب', 'كشف واستشارة عامة']])
                                    </select>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#0f2926] mb-1.5">تاريخ الكشف المطلوب *</label>
                                        <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" required class="w-full text-sm bg-[#f3f9f8] border border-[#c4ddd8] rounded-xl px-3.5 py-2.5 text-[#0f2926] focus:outline-none focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#0f2926] mb-1.5">الوقت / الفترة المفضلة *</label>
                                        <select name="appointment_time" required class="w-full text-sm bg-[#f3f9f8] border border-[#c4ddd8] rounded-xl px-3.5 py-2.5 text-[#0f2926] focus:outline-none focus:border-primary">
                                            <option value="الفترة الصباحية (9:00 ص - 1:00 م)">الفترة الصباحية (9:00 ص - 1:00 م)</option>
                                            <option value="الفترة المسائية (4:00 م - 9:30 م)">الفترة المسائية (4:00 م - 9:30 م)</option>
                                            <option value="أقرب موعد متاح">أقرب موعد متاح</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-[#0f2926] mb-1.5">ملاحظات أو أعراض تود إخبار الطبيب بها (اختياري)</label>
                                    <textarea name="message" rows="2" placeholder="اكتب أي ملاحظة أو استفسار مسبق..." class="w-full text-sm bg-[#f3f9f8] border border-[#c4ddd8] rounded-xl px-3.5 py-2 text-[#0f2926] focus:outline-none focus:border-primary"></textarea>
                                </div>

                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5 rounded-xl">
                                    تأكيد طلب موعد الكشف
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
            <section class="py-12 bg-white border-b border-[#e0ece9]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl overflow-hidden border border-[#d5e8e4] h-80">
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
<footer class="bg-[#091c1a] text-teal-100 text-xs py-10 border-t border-[#14332f]">
    <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
        <p class="font-semibold">جميع الحقوق محفوظة &copy; {{ date('Y') }} {{ $site->business_name }}</p>
        @if($site->address)
            <p class="text-xs text-teal-300/80">{{ $site->address }}</p>
        @endif
    </div>
</footer>

<script>
function filterMedical(keyword, btn) {
    document.querySelectorAll('.medical-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-white', 'border', 'border-[#c4ddd8]', 'text-[#0f2926]');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-white', 'border', 'border-[#c4ddd8]', 'text-[#0f2926]');

    const cards = document.querySelectorAll('.medical-card');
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
