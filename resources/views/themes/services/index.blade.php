@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #ffffff;
        --gallery-card: #f7f8fa;
        --gallery-text: #18181b;
        --gallery-muted: #52525b;
        --gallery-border: #e4e4e7;
    }
</style>
@endsection

@section('content')
<!-- Fast Action Priority Banner -->
<div class="bg-[#18181b] text-zinc-100 py-2.5 px-4 text-xs font-bold border-b border-zinc-800">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-bolt text-amber-400"></i>
            <span>استجابة سريعة: وصول الفنيين خلال 30 إلى 45 دقيقة</span>
        </div>
        @if($site->phone)
            <a href="tel:{{ $site->clean_phone }}" class="text-amber-300 hover:text-white flex items-center gap-1.5 transition">
                <i class="fa-solid fa-phone"></i>
                <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
            </a>
        @endif
    </div>
</div>

<!-- Fast Action Navbar -->
<nav class="bg-white sticky top-0 z-30 border-b border-zinc-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 rounded-xl btn-primary flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-wrench"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-black text-base sm:text-lg text-zinc-950 block leading-snug truncate">{{ $site->business_name }}</span>
                <span class="text-xs text-zinc-600 hidden sm:block truncate">{{ $site->working_hours ?? 'خدمة فورية وضمان معتمد على الأعمال' }}</span>
            </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            @if($site->phone)
                <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 btn-primary font-bold px-5 py-2.5 rounded-xl text-xs">
                    <i class="fa-solid fa-phone"></i>
                    <span>اتصال فوري</span>
                </a>
            @endif
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="hidden sm:inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>واتساب</span>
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
            <!-- Direct-Response Dispatch Hero with Embedded Callback Card -->
            <section class="py-14 lg:py-20 bg-[#18181b] text-white border-b border-zinc-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                        <div class="lg:col-span-7 space-y-6 text-right">
                            @if($site->hero_badge)
                                <p class="text-xs sm:text-sm font-bold text-amber-300 flex items-center gap-2">
                                    <i class="fa-solid fa-shield-check"></i>
                                    <span>{{ $site->hero_badge }}</span>
                                </p>
                            @endif

                            <h1 class="text-2xl sm:text-3xl lg:text-[40px] font-black text-white">
                                {{ $site->tagline ?? $site->business_name }}
                            </h1>

                            <p class="text-base sm:text-lg text-zinc-300 max-w-2xl leading-relaxed">
                                {{ $site->hero_description ?? 'فنيون محترفون ومعتمدون لجميع أعمال الصيانة المنزلية والمنشآت التجارية بأحدث المعدات وضمان شامل على كافة الأعمال.' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                @if($site->phone)
                                    <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2.5 btn-primary font-black px-7 py-3.5 rounded-xl text-sm">
                                        <i class="fa-solid fa-phone-volume text-base"></i>
                                        <span>اتصل الآن: <span class="dir-ltr tabular-nums">{{ $site->phone }}</span></span>
                                    </a>
                                @endif

                                @if($site->whatsapp)
                                    <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-600 text-white font-bold px-7 py-3.5 rounded-xl text-sm transition">
                                        <i class="fa-brands fa-whatsapp text-base"></i>
                                        <span>طلب فني عبر واتساب</span>
                                    </a>
                                @endif
                            </div>

                            <div class="grid grid-cols-3 gap-6 pt-7 border-t border-zinc-800">
                                <div>
                                    <span class="font-bold text-white text-base block">وصول سريع</span>
                                    <span class="text-xs text-zinc-400">30 إلى 45 دقيقة</span>
                                </div>
                                <div>
                                    <span class="font-bold text-white text-base block">ضمان معتمد</span>
                                    <span class="text-xs text-zinc-400">يصل إلى 6 أشهر</span>
                                </div>
                                <div>
                                    <span class="font-bold text-white text-base block">فنيون نظاميون</span>
                                    <span class="text-xs text-zinc-400">خبرة وكفاءة عالية</span>
                                </div>
                            </div>
                        </div>

                        <!-- Instant Hero Dispatch Request Box -->
                        <div class="lg:col-span-5 bg-white text-zinc-950 rounded-2xl p-6 space-y-4 text-right border border-zinc-200">
                            <div class="flex items-center justify-between gap-3 border-b border-zinc-200 pb-3">
                                <div>
                                    <span class="text-xs font-bold text-primary block">طلب فني عاجل</span>
                                    <h3 class="font-black text-base text-zinc-950">أرسل رقمك ليصلك الفني</h3>
                                </div>
                                <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </span>
                            </div>

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-3">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <input type="text" name="name" required placeholder="اسمك الكريم" class="w-full text-sm bg-zinc-50 border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                <input type="text" name="phone" required placeholder="رقم الجوال (مثال: 0500000000)" class="w-full text-sm bg-zinc-50 border border-zinc-300 rounded-xl px-3.5 py-2.5 dir-ltr text-left tabular-nums focus:outline-none focus:border-primary">
                                <select name="service" class="w-full text-sm bg-zinc-50 border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                    @include('themes.partials.service_options', ['defaults' => ['صيانة وتنظيف تكييف', 'كشف تسربات وسباكة', 'أعمال كهرباء طارئة', 'صيانة وقائية شاملة']])
                                </select>
                                <button type="submit" class="w-full btn-primary font-black text-sm py-3 rounded-xl">
                                    إرسال الطلب الآن
                                </button>
                            </form>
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
            <section class="py-16 bg-white border-b border-zinc-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-right">
                        <div class="pt-5 border-t-2 border-primary space-y-2">
                            <div class="flex items-center gap-2.5 text-zinc-950">
                                <i class="fa-solid fa-calculator text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">تسعير واضح وشفاف</h3>
                            </div>
                            <p class="text-sm text-zinc-600 leading-relaxed">فحص العطل وتوضيح التكلفة بدقة تامة قبل بدء أي أعمال صيانة دون مفاجآت.</p>
                        </div>
                        <div class="pt-5 border-t-2 border-zinc-900 space-y-2">
                            <div class="flex items-center gap-2.5 text-zinc-950">
                                <i class="fa-solid fa-boxes-packing text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">قطع غيار أصلية 100%</h3>
                            </div>
                            <p class="text-sm text-zinc-600 leading-relaxed">استخدام قطع غيار أصلية ومطابقة للمواصفات مع الفاتورة والضمان الرسمي.</p>
                        </div>
                        <div class="pt-5 border-t-2 border-zinc-900 space-y-2">
                            <div class="flex items-center gap-2.5 text-zinc-950">
                                <i class="fa-solid fa-calendar-days text-primary text-base"></i>
                                <h3 class="font-bold text-base sm:text-lg">جاهزية على مدار الساعة</h3>
                            </div>
                            <p class="text-sm text-zinc-600 leading-relaxed">فرق طوارئ مجهزة للتحرك السريع لجميع الأحياء على مدار اليوم.</p>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <section id="products" class="py-18 lg:py-24 bg-[#f7f8fa] border-b border-zinc-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-bold text-primary block">باقات الصيانة والتشغيل</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-zinc-950">خدمات وباقات الصيانة الفورية</h2>
                            <p class="text-sm text-zinc-600">اختر الخدمة المطلوبة وتواصل مباشرة لإرسال الفني المختص.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterServices('all', this)" class="services-filter-btn px-4 py-2 rounded-xl text-xs font-bold btn-primary">
                                كافة الخدمات
                            </button>
                            @foreach($site->productCategories() as $cat)
                                <button type="button" onclick="filterServices('{{ $cat }}', this)" class="services-filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-white border border-zinc-300 text-zinc-700 transition">
                                    {{ $cat }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach($site->availableProducts as $product)
                            <article class="services-card bg-white rounded-2xl border border-zinc-200 overflow-hidden hover:border-primary transition-colors flex flex-col justify-between group text-right" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-zinc-100 overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 bg-[#18181b] text-amber-300 text-xs font-bold px-3 py-1 rounded-md">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-6 space-y-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="font-bold text-zinc-950 text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-primary block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-zinc-500 line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-zinc-950 block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($product->description)
                                            <p class="text-sm text-zinc-600 leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0 flex gap-2">
                                    @if($site->phone)
                                        <a href="tel:{{ $site->clean_phone }}" class="px-4 py-3 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-900 font-bold text-xs flex items-center justify-center gap-1.5 transition shrink-0">
                                            <i class="fa-solid fa-phone"></i>
                                            <span>اتصال</span>
                                        </a>
                                    @endif
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="flex-1 inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3 rounded-xl">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>طلب عبر واتساب</span>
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
            <section class="py-18 lg:py-22 bg-white border-b border-zinc-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">الأعمال الفنية الإضافية</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-zinc-950">قائمة خدمات الصيانة والتسعير</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($site->services as $service)
                            <div class="bg-[#f7f8fa] rounded-2xl p-6 border border-zinc-200 flex flex-col justify-between text-right">
                                <div class="space-y-2">
                                    <h3 class="font-bold text-zinc-950 text-lg">{{ $service['title'] ?? '' }}</h3>
                                    <p class="text-sm text-zinc-600 leading-relaxed">{{ $service['description'] ?? '' }}</p>
                                </div>
                                @if(!empty($service['price']) || $site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-zinc-200 flex items-center justify-between text-xs">
                                        @if(!empty($service['price']))
                                            <span class="font-bold text-primary bg-white px-3 py-1 rounded-md border border-zinc-200 tabular-nums">{{ $service['price'] }}</span>
                                        @else
                                            <span class="text-zinc-500">خدمة فورية</span>
                                        @endif
                                        @if($site->whatsapp)
                                            <a href="{{ $site->whatsapp_url }}" class="text-primary hover:underline font-bold">اطلب الآن &larr;</a>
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
            <section class="py-18 lg:py-22 bg-[#f7f8fa] border-b border-zinc-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">آراء عملائنا</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-zinc-950">تقييمات من تعاملوا مع فرق الصيانة</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-white p-7 rounded-2xl border border-zinc-200 space-y-4 text-right">
                                <div class="flex items-center gap-1 text-amber-500 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-zinc-700 leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-zinc-100 pt-4">
                                    <div class="w-10 h-10 rounded-xl bg-primary-soft font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'ع', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-zinc-950 block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-zinc-600 block">{{ $testimonial['role'] ?? 'عميل صيانة' }}</span>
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
            <section id="contact" class="py-18 lg:py-24 bg-[#18181b] text-white border-b border-zinc-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-amber-300 block">تغطية شاملة وسريعة</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-white">احجز زيارة فني الصيانة الآن</h2>
                            <p class="text-sm sm:text-base text-zinc-300 leading-relaxed">
                                حدد العطل والحي السكني وسيتم توجيه أقرب سيارة صيانة مجهزة لموقعك فوراً.
                            </p>
                        </div>

                        <div class="lg:col-span-7 bg-white text-zinc-950 rounded-2xl p-6 sm:p-8 space-y-4">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-emerald-50 border border-emerald-200 text-emerald-900'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-800 mb-1.5">الاسم الكريم *</label>
                                        <input type="text" name="name" required placeholder="اسمك الكريم" class="w-full text-sm bg-zinc-50 border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-800 mb-1.5">رقم الهاتف / الواتساب *</label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-zinc-50 border border-zinc-300 rounded-xl px-3.5 py-2.5 dir-ltr text-left tabular-nums focus:outline-none focus:border-primary">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-800 mb-1.5">نوع الصيانة</label>
                                        <select name="service" class="w-full text-sm bg-zinc-50 border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                            @include('themes.partials.service_options', ['defaults' => ['صيانة وتنظيف مكيفات', 'كشف تسربات وسباكة', 'صيانة كهرباء', 'عقد صيانة سنوي']])
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-800 mb-1.5">الحي والعنوان</label>
                                        <input type="text" name="message" placeholder="مثال: حي الياسمين" class="w-full text-sm bg-zinc-50 border border-zinc-300 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-primary">
                                    </div>
                                </div>
                                <button type="submit" class="w-full btn-primary font-black text-sm py-3.5 rounded-xl">
                                    إرسال طلب الصيانة الفوري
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
            <section class="py-12 bg-white border-b border-zinc-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl overflow-hidden border border-zinc-200 h-80">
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
<footer class="bg-[#18181b] text-zinc-400 text-xs py-10 border-t border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
        <p class="font-bold text-white">{{ $site->business_name }}</p>
        <p>جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
    </div>
</footer>

<script>
function filterServices(keyword, btn) {
    document.querySelectorAll('.services-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-white', 'border', 'border-zinc-300', 'text-zinc-700');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-white', 'border', 'border-zinc-300', 'text-zinc-700');

    const cards = document.querySelectorAll('.services-card');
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
