@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #faf6f0;
        --gallery-card: #ffffff;
        --gallery-text: #221812;
        --gallery-muted: #5c4b40;
        --gallery-border: #e6dcd0;
    }
</style>
@endsection

@section('content')
<!-- Warm Centered-Brand Bistro Navbar -->
<nav class="bg-[#faf6f0] text-[#221812] sticky top-0 z-30 border-b border-[#e6dcd0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="hidden lg:flex items-center gap-5 text-xs font-bold text-[#4c3b30]">
            <a href="#products" class="hover:text-[#221812] transition">قائمة الطعام</a>
            <a href="#about" class="hover:text-[#221812] transition">حكايتنا</a>
            <a href="#reservation" class="hover:text-[#221812] transition">حجز طاولة</a>
        </div>

        <div class="flex items-center gap-3 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 rounded-full btn-primary flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-utensils"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-black text-base sm:text-lg text-[#221812] block leading-snug truncate">{{ $site->business_name }}</span>
                @if($site->working_hours)
                    <span class="text-[11px] text-[#6e5646] hidden sm:block truncate">{{ $site->working_hours }}</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="#reservation" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold text-[#221812] bg-[#efe6d9] hover:bg-[#e5d8c6] transition">
                <i class="fa-regular fa-calendar-check text-primary"></i>
                <span>حجز طاولة</span>
            </a>
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary font-bold px-5 py-2.5 rounded-full text-xs">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>اطلب الآن</span>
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
            <!-- Full-Width Atmospheric Bistro Hero -->
            <section class="relative bg-[#1b120d] text-[#faf6f0] overflow-hidden border-b border-[#382920]">
                @php
                    $bistroBg = $site->hero_image
                        ? $site->hero_image_url
                        : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1600&q=80';
                @endphp
                <img src="{{ $bistroBg }}" alt="{{ $site->business_name }}" class="absolute inset-0 w-full h-full object-cover opacity-35">
                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
                    <div class="max-w-3xl text-right space-y-6 bg-[#1b120d]/85 p-8 sm:p-10 rounded-3xl border border-[#4a372c]">
                        @if($site->hero_badge)
                            <p class="text-xs sm:text-sm font-bold text-amber-300 flex items-center gap-2">
                                <i class="fa-solid fa-fire-flame-curved"></i>
                                <span>{{ $site->hero_badge }}</span>
                            </p>
                        @endif

                        <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-black text-white">
                            {{ $site->tagline ?? $site->business_name }}
                        </h1>

                        <p class="text-base sm:text-lg text-[#e6dcd0] leading-relaxed">
                            {{ $site->hero_description ?? 'نقدم لكم أشهى الأطباق المحضرة بأجود المكونات الطازجة يومياً في أجواء دافئة وضيافة تليق بكم.' }}
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <a href="#products" class="inline-flex items-center gap-2 btn-primary font-bold px-7 py-3.5 rounded-full text-sm">
                                <i class="fa-solid fa-bowl-food"></i>
                                <span>تصفح قائمة الطعام</span>
                            </a>

                            <a href="#reservation" class="inline-flex items-center gap-2 bg-[#33241b] hover:bg-[#412f23] text-[#faf6f0] border border-[#523d30] px-6 py-3.5 rounded-full font-bold text-sm transition">
                                <i class="fa-regular fa-calendar-check text-amber-300"></i>
                                <span>حجز طاولة</span>
                            </a>

                            @if($site->phone)
                                <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 text-[#e6dcd0] hover:text-white px-3 py-2 text-sm font-bold transition">
                                    <i class="fa-solid fa-phone text-amber-300"></i>
                                    <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                                </a>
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
            <section class="py-14 bg-[#efe6d9] text-[#221812] border-b border-[#e2d4c0]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-right">
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-leaf text-primary text-xl mt-1 shrink-0"></i>
                            <div class="space-y-1">
                                <h3 class="font-bold text-base sm:text-lg text-[#221812]">مكونات طازجة ولحوم بلدية</h3>
                                <p class="text-sm text-[#5c4b40] leading-relaxed">ننتقي خضارنا ولحومنا الطازجة يومياً من مصادر محلية موثوقة لضمان أشهى مذاق.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-fire text-primary text-xl mt-1 shrink-0"></i>
                            <div class="space-y-1">
                                <h3 class="font-bold text-base sm:text-lg text-[#221812]">طهي فوري وشواء على الفحم</h3>
                                <p class="text-sm text-[#5c4b40] leading-relaxed">تحضير وإعداد فوري فور ورود طلبك لتصلك وجبتك ساخنة برائحة الشواء الأصلية.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-medal text-primary text-xl mt-1 shrink-0"></i>
                            <div class="space-y-1">
                                <h3 class="font-bold text-base sm:text-lg text-[#221812]">ضيافة عائلية وجلسات راقية</h3>
                                <p class="text-sm text-[#5c4b40] leading-relaxed">أجواء استقبال دافئة مع قسم مخصص للعائلات وقسم للأفراد بخصوصية تامة.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <!-- Bistro Menu Board Layout (Horizontal Menu Rows) -->
            <section id="products" class="py-18 lg:py-24 bg-[#faf6f0] text-[#221812] border-b border-[#e6dcd0]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-bold text-primary block">قائمة الطعام والأطباق (المنيو)</span>
                            <h2 class="text-2xl sm:text-4xl font-black text-[#221812]">أشهى الأطباق المحضرة بعناية</h2>
                            <p class="text-sm text-[#5c4b40]">أضف وجباتك إلى السلة أو اطلبها مباشرة عبر واتساب في خطوة واحدة.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterMenu('all', this)" class="menu-filter-btn px-4 py-2 rounded-full text-xs font-bold btn-primary">
                                كافة الأصناف
                            </button>
                            @php $categories = $site->productCategories(); @endphp
                            @if(count($categories) > 0)
                                @foreach($categories as $cat)
                                    <button type="button" onclick="filterMenu('{{ $cat }}', this)" class="menu-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#dfd2c2] text-[#4c3b30] hover:border-[#221812] transition">
                                        {{ $cat }}
                                    </button>
                                @endforeach
                            @else
                                <button type="button" onclick="filterMenu('مشويات', this)" class="menu-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#dfd2c2] text-[#4c3b30] hover:border-[#221812] transition">المشويات والأطباق</button>
                                <button type="button" onclick="filterMenu('ساندوتش', this)" class="menu-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#dfd2c2] text-[#4c3b30] hover:border-[#221812] transition">الساندوتشات والبوكسات</button>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="menuItemsGrid">
                        @foreach($site->availableProducts as $product)
                            <article class="menu-item-card bg-white rounded-2xl border border-[#e6dcd0] overflow-hidden hover:border-primary transition-colors flex flex-col sm:flex-row group" data-name="{{ $product->name }}" data-category="{{ $product->category }}" data-product-name="{{ $product->name }}" data-product-price="{{ $product->effective_price }}">
                                <div class="relative w-full sm:w-44 aspect-[16/10] sm:aspect-auto shrink-0 bg-[#efe6d9] overflow-hidden">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @if($product->badge)
                                        <span class="absolute top-2.5 right-2.5 bg-[#221812] text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                                            {{ $product->badge }}
                                        </span>
                                    @endif
                                </div>

                                <div class="flex-1 p-5 flex flex-col justify-between gap-4 text-right">
                                    <div class="space-y-2">
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="font-bold text-[#221812] text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-primary block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-[#7a685b] line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-primary block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        @if($product->description)
                                            <p class="text-xs sm:text-sm text-[#5c4b40] leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-[#f0e7db]">
                                        <button type="button" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->effective_price }}, '{{ $product->image_url }}')" class="inline-flex items-center justify-center gap-1.5 bg-[#faf6f0] hover:bg-[#efe6d9] text-[#221812] font-bold text-xs py-2.5 rounded-full border border-[#d9cab6] transition">
                                            <i class="fa-solid fa-plus text-xs text-primary"></i>
                                            <span>أضف للسلة</span>
                                        </button>
                                        <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs py-2.5 rounded-full transition">
                                            <i class="fa-brands fa-whatsapp text-sm"></i>
                                            <span>طلب فوري</span>
                                        </a>
                                    </div>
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
            <section id="menu" class="py-18 lg:py-22 bg-white text-[#221812] border-b border-[#e6dcd0]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">ضيافة وبوفيهات</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#221812]">باقات الضيافة والمناسبات الخاصة</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->services as $dish)
                            <div class="bg-[#faf6f0] border border-[#e6dcd0] rounded-2xl p-6 flex flex-col justify-between">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="space-y-1.5">
                                        <h3 class="font-bold text-lg text-[#221812]">{{ $dish['title'] ?? '' }}</h3>
                                        <p class="text-sm text-[#5c4b40] leading-relaxed">{{ $dish['description'] ?? '' }}</p>
                                    </div>
                                    @if(!empty($dish['price']))
                                        <span class="text-xs font-bold text-primary bg-white border border-[#e6dcd0] px-3 py-1.5 rounded-full whitespace-nowrap tabular-nums">
                                            {{ $dish['price'] }}
                                        </span>
                                    @endif
                                </div>

                                @if($site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-[#e6dcd0] flex items-center justify-between text-xs">
                                        <span class="text-[#6e5646]">تجهيز طازج حسب الطلب</span>
                                        <a href="{{ $site->whatsapp_url }}" class="text-primary hover:underline font-bold flex items-center gap-1">
                                            <span>استفسار بالواتساب</span>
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
            <section class="py-18 lg:py-22 bg-[#efe6d9] text-[#221812] border-b border-[#e2d4c0]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-primary block">آراء الذواقة</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#221812]">تجارب ضيوف مطعمنا الكرام</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-white p-7 rounded-2xl border border-[#e6dcd0] space-y-4 text-right">
                                <div class="flex items-center gap-1 text-amber-500 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-[#3b2b22] leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-[#f0e7db] pt-4">
                                    <div class="w-10 h-10 rounded-full bg-primary-soft font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'ع', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-[#221812] block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-[#6e5646] block">{{ $testimonial['role'] ?? 'ضيف المطعم' }}</span>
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
            <section id="reservation" class="py-18 lg:py-24 bg-[#221812] text-[#faf6f0] border-b border-[#382920]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-amber-300 block">حجز طاولة مسبق</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-white">احجز طاولتك واستمتع بضيافتنا</h2>
                            <p class="text-sm sm:text-base text-[#e6dcd0] leading-relaxed">
                                حدد عدد الضيوف وموعد الحضور وسيتم تجهيز طاولتك بالترحيب والضيافة اللائقة.
                            </p>
                            <div class="space-y-3 pt-4 border-t border-[#382920] text-sm text-[#e6dcd0]">
                                @if($site->working_hours)
                                    <p class="flex items-center gap-2.5"><i class="fa-regular fa-clock text-amber-300"></i> <span>{{ $site->working_hours }}</span></p>
                                @endif
                                @if($site->address)
                                    <p class="flex items-start gap-2.5"><i class="fa-solid fa-location-dot text-amber-300 mt-1"></i> <span>{{ $site->address }}</span></p>
                                @endif
                            </div>
                        </div>

                        <div class="lg:col-span-7 bg-[#2c1f18] border border-[#443127] rounded-2xl p-6 sm:p-8 space-y-5">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-emerald-900/60 border border-emerald-500/40 text-emerald-200'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div>
                                    <label class="block text-xs font-bold text-[#e6dcd0] mb-1.5">الاسم الكريم</label>
                                    <input type="text" name="name" required placeholder="اسمك الكريم" class="w-full text-sm bg-[#221812] border border-[#4a372c] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-amber-400">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#e6dcd0] mb-1.5">رقم الهاتف / الواتساب</label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-[#221812] border border-[#4a372c] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-amber-400 dir-ltr text-left tabular-nums">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#e6dcd0] mb-1.5">عدد الضيوف</label>
                                        <select name="service" class="w-full text-sm bg-[#221812] border border-[#4a372c] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-amber-400">
                                            <option value="طاولة لشخصين">طاولة لشخصين (2)</option>
                                            <option value="طاولة عائلية 3-4 أشخاص">طاولة عائلية (3 - 4 أشخاص)</option>
                                            <option value="طاولة كبيرة 5-8 أشخاص">طاولة كبيرة (5 - 8 أشخاص)</option>
                                            <option value="بوفيه ومناسبة خاصة">مناسبة وبوفيه خاص (+8)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-[#e6dcd0] mb-1.5">تاريخ الحضور *</label>
                                        <input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" required class="w-full text-sm bg-[#221812] border border-[#4a372c] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-amber-400">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-[#e6dcd0] mb-1.5">وقت الحضور *</label>
                                        <select name="appointment_time" required class="w-full text-sm bg-[#221812] border border-[#4a372c] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-amber-400">
                                            <option value="1:30 م - 3:30 م (غداء)">1:30 م - 3:30 م (غداء)</option>
                                            <option value="7:00 م - 9:00 م (عشاء أول)">7:00 م - 9:00 م (عشاء أول)</option>
                                            <option value="9:30 م - 12:00 ص (عشاء متأخر)">9:30 م - 12:00 ص (عشاء متأخر)</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#e6dcd0] mb-1.5">ملاحظات الجلسة (اختياري)</label>
                                    <input type="text" name="message" placeholder="مثال: جلسة عائلية - مقاعد أطفال" class="w-full text-sm bg-[#221812] border border-[#4a372c] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-amber-400">
                                </div>
                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5 rounded-full">
                                    تأكيد طلب الحجز
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('map')
            @if($site->isSectionVisible('map'))
            <section class="py-16 bg-[#faf6f0] border-t border-[#e6dcd0] text-[#221812]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-primary block">موقعنا واستقبالكم</span>
                            <h3 class="text-2xl font-black text-[#221812]">زورونا في مقر المطعم</h3>
                            @if($site->address)
                                <p class="text-sm text-[#4c3b30] flex items-start gap-2.5">
                                    <i class="fa-solid fa-location-dot text-primary mt-1"></i>
                                    <span>{{ $site->address }}</span>
                                </p>
                            @endif
                            @if($site->working_hours)
                                <p class="text-sm text-[#5c4b40] flex items-center gap-2.5">
                                    <i class="fa-solid fa-clock text-primary"></i>
                                    <span>{{ $site->working_hours }}</span>
                                </p>
                            @endif
                            @if($site->phone)
                                <p class="text-sm text-[#5c4b40] flex items-center gap-2.5">
                                    <i class="fa-solid fa-phone text-primary"></i>
                                    <span class="dir-ltr tabular-nums font-bold">{{ $site->phone }}</span>
                                </p>
                            @endif
                        </div>
                        <div class="lg:col-span-7">
                            <div class="rounded-2xl overflow-hidden border border-[#e6dcd0] h-72 bg-white">
                                @if(!empty($site->clean_map_iframe))
                                    <iframe src="{{ $site->clean_map_iframe }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                @else
                                    <div class="w-full h-full bg-[#efe6d9] flex flex-col items-center justify-center text-[#5c4b40] text-sm gap-2">
                                        <i class="fa-solid fa-map-location-dot text-2xl text-primary"></i>
                                        <span>خريطة الفرع مفعلة على الموقع</span>
                                    </div>
                                @endif
                            </div>
                        </div>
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
<footer class="bg-[#18110c] text-[#d6c9ba] text-xs py-10 border-t border-[#2e2119]">
    <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
        <p class="font-semibold">جميع الحقوق محفوظة &copy; {{ date('Y') }} {{ $site->business_name }}</p>
        @if($site->address)
            <p class="text-xs text-[#a89888]">{{ $site->address }}</p>
        @endif
    </div>
</footer>

@php
    $restCommerce = $site->effective_commerce;
    $restCurrency = $restCommerce['currency'] ?? 'ر.س';
@endphp

<!-- Floating WhatsApp Multi-Item Cart Bar -->
<div id="restaurantCartBar" class="fixed bottom-6 right-4 left-4 sm:left-auto sm:right-6 z-50 bg-[#221812] border-2 border-primary text-white p-3.5 sm:px-5 rounded-2xl shadow-2xl flex items-center justify-between gap-4 transition-transform duration-300 transform translate-y-28 opacity-0 pointer-events-none">{{-- taste-skill-ignore --}}
    <div class="flex items-center gap-3">
        <span class="w-9 h-9 rounded-full btn-primary font-black text-sm flex items-center justify-center tabular-nums" id="cartCountBadge">0</span>
        <div class="text-right">
            <span class="text-xs text-[#d6c9ba] block font-medium">سلة طلباتك:</span>
            <span class="text-sm font-black text-amber-300 tabular-nums" id="cartTotalText">0 {{ $restCurrency }}</span>
        </div>
    </div>
    <button type="button" onclick="openCartModal()" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs px-4 py-2.5 rounded-full flex items-center gap-2 transition">
        <i class="fa-brands fa-whatsapp text-sm"></i>
        <span>معاينة الطلب وإرسال عبر واتساب</span>
    </button>
</div>

<!-- Cart Details Modal Sheet -->
<div id="cartModalOverlay" class="fixed inset-0 bg-stone-950/80 z-50 hidden transition-opacity flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-[#221812] border border-[#4a372c] w-full sm:max-w-md rounded-t-3xl sm:rounded-3xl p-6 text-white space-y-5 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-[#382920] pb-3">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-basket-shopping text-amber-300"></i>
                <h3 class="font-bold text-base text-white">سلة الطلبات المجمعة</h3>
            </div>
            <button type="button" onclick="closeCartModal()" class="text-[#d6c9ba] hover:text-white p-1">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div id="cartItemsContainer" class="space-y-3 max-h-60 overflow-y-auto pr-1"></div>

        <!-- Promo Coupon -->
        <div class="bg-[#18110c] border border-[#382920] rounded-xl p-3 space-y-2">
            <label for="restCouponInput" class="block text-xs font-semibold text-[#e6dcd0]">هل لديك كود خصم؟</label>
            <div class="flex items-center gap-2">
                <input type="text" id="restCouponInput" placeholder="أدخل الكود" class="flex-1 text-xs bg-[#221812] border border-[#4a372c] rounded-lg px-3 py-2 text-white font-mono uppercase dir-ltr text-left focus:outline-none focus:border-amber-400">
                <button type="button" onclick="applyRestCoupon()" class="px-3.5 py-2 rounded-lg btn-primary text-xs font-bold">تطبيق</button>
            </div>
            <p id="restCouponFeedback" class="hidden text-[11px] font-bold"></p>
        </div>

        <div class="space-y-3 border-t border-[#382920] pt-4 text-right">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-[#e6dcd0] mb-1">اسمك الكريم (اختياري)</label>
                    <input type="text" id="cartCustomerName" placeholder="مثال: فهد الدوسري" class="w-full text-sm bg-[#18110c] border border-[#4a372c] rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-amber-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#e6dcd0] mb-1">رقم الجوال (اختياري)</label>
                    <input type="text" id="cartCustomerPhone" placeholder="05xxxxxxxx" class="w-full text-sm bg-[#18110c] border border-[#4a372c] rounded-xl px-3.5 py-2.5 text-white font-mono dir-ltr text-left focus:outline-none focus:border-amber-400">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#e6dcd0] mb-1">عنوان التوصيل أو رقم الطاولة (اختياري)</label>
                <input type="text" id="cartDeliveryAddress" placeholder="مثال: حي الشاطئ - شارع 12 أو طاولة رقم 4" class="w-full text-sm bg-[#18110c] border border-[#4a372c] rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-amber-400">
            </div>
        </div>

        <div class="border-t border-[#382920] pt-4 space-y-2.5 text-xs">
            <div class="flex items-center justify-between text-[#d6c9ba]">
                <span>المجموع الفرعي:</span>
                <span class="font-bold tabular-nums" id="cartModalSubtotal">0 {{ $restCurrency }}</span>
            </div>
            <div id="restDiscountRow" class="hidden flex items-center justify-between text-emerald-400 font-bold">
                <span>الخصم (<span id="restDiscountLabel"></span>):</span>
                <span class="tabular-nums" id="cartModalDiscount">0 {{ $restCurrency }}</span>
            </div>
            <div class="flex items-center justify-between text-[#d6c9ba]">
                <span>التوصيل:</span>
                <span class="font-bold tabular-nums" id="cartModalDelivery">مجاني</span>
            </div>
            <div class="flex items-center justify-between text-sm pt-2 border-t border-[#382920]">
                <span class="text-[#d6c9ba]">الإجمالي الكلي:</span>
                <span class="font-black text-amber-300 text-lg tabular-nums" id="cartModalTotal">0 {{ $restCurrency }}</span>
            </div>

            <button type="button" id="restCheckoutBtn" onclick="checkoutWhatsAppCart()" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm py-3.5 rounded-full flex items-center justify-center gap-2 transition mt-2">
                <i class="fa-brands fa-whatsapp text-base"></i>
                <span>تأكيد وإرسال الفاتورة عبر واتساب</span>
            </button>
        </div>
    </div>
</div>

<script>
    function filterMenu(category, btn) {
        document.querySelectorAll('.menu-filter-btn').forEach(b => {
            b.className = 'menu-filter-btn px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#dfd2c2] text-[#4c3b30] hover:border-[#221812] transition';
        });
        btn.className = 'menu-filter-btn px-4 py-2 rounded-full text-xs font-bold btn-primary';

        const cards = document.querySelectorAll('.menu-item-card');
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

    let cart = [];
    let restAppliedCoupon = null;
    const restCommerce = @json($restCommerce);
    const restCurrency = restCommerce.currency || 'ر.س';
    const merchantPhone = "{{ $site->clean_whatsapp ?? $site->clean_phone }}";
    const merchantBusiness = "{{ addslashes($site->business_name) }}";

    function addToCart(id, name, price, image) {
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.qty++;
        } else {
            cart.push({ id, name, price: parseFloat(price), image, qty: 1 });
        }
        renderCart();
        const bar = document.getElementById('restaurantCartBar');
        if (bar) bar.classList.remove('translate-y-28', 'opacity-0', 'pointer-events-none');
    }

    function updateCartQty(id, delta) {
        const item = cart.find(i => i.id === id);
        if (!item) return;
        item.qty += delta;
        if (item.qty <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
        renderCart();
    }

    function applyRestCoupon() {
        const input = document.getElementById('restCouponInput');
        const fb = document.getElementById('restCouponFeedback');
        if (!input || !fb) return;
        const code = input.value.trim().toUpperCase();
        fb.classList.remove('hidden', 'text-emerald-400', 'text-rose-400');
        if (!code) {
            restAppliedCoupon = null;
            fb.classList.add('hidden');
            renderCart();
            return;
        }
        const match = (restCommerce.coupons || []).find(c => c.active !== false && String(c.code).toUpperCase() === code);
        if (!match) {
            restAppliedCoupon = null;
            fb.textContent = 'كود الخصم غير صالح أو منتهي الصلاحية.';
            fb.classList.add('text-rose-400');
        } else {
            restAppliedCoupon = match;
            const lbl = match.type === 'percent' ? (match.value + '%') : (match.value + ' ' + restCurrency);
            fb.textContent = 'تم تطبيق الخصم (' + lbl + ') ✓';
            fb.classList.add('text-emerald-400');
        }
        renderCart();
    }

    function computeRestTotals() {
        const subtotal = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
        let discount = 0;
        if (restAppliedCoupon && subtotal > 0) {
            discount = restAppliedCoupon.type === 'percent'
                ? (subtotal * (Number(restAppliedCoupon.value) / 100))
                : Number(restAppliedCoupon.value);
            discount = Math.min(subtotal, discount);
        }
        const afterDiscount = Math.max(0, subtotal - discount);
        let delivery = Number(restCommerce.delivery_fee || 0);
        const freeOver = restCommerce.free_delivery_over ? Number(restCommerce.free_delivery_over) : null;
        if (freeOver && afterDiscount >= freeOver) {
            delivery = 0;
        }
        return { subtotal, discount, delivery, grandTotal: afterDiscount + delivery };
    }

    function renderCart() {
        const totalCount = cart.reduce((sum, i) => sum + i.qty, 0);
        const totals = computeRestTotals();

        const countBadge = document.getElementById('cartCountBadge');
        const totalText = document.getElementById('cartTotalText');
        const modalSub = document.getElementById('cartModalSubtotal');
        const modalDiscRow = document.getElementById('restDiscountRow');
        const modalDeliv = document.getElementById('cartModalDelivery');
        const modalTotal = document.getElementById('cartModalTotal');
        const container = document.getElementById('cartItemsContainer');
        const bar = document.getElementById('restaurantCartBar');

        if (countBadge) countBadge.textContent = totalCount;
        if (totalText) totalText.textContent = totals.grandTotal.toFixed(0) + ' ' + restCurrency;
        if (modalSub) modalSub.textContent = totals.subtotal.toFixed(0) + ' ' + restCurrency;
        if (modalDeliv) modalDeliv.textContent = totals.delivery === 0 ? 'مجاني' : (totals.delivery.toFixed(0) + ' ' + restCurrency);
        if (modalTotal) modalTotal.textContent = totals.grandTotal.toFixed(0) + ' ' + restCurrency;

        if (modalDiscRow) {
            if (totals.discount > 0 && restAppliedCoupon) {
                modalDiscRow.classList.remove('hidden');
                document.getElementById('restDiscountLabel').textContent = restAppliedCoupon.code;
                document.getElementById('cartModalDiscount').textContent = '-' + totals.discount.toFixed(0) + ' ' + restCurrency;
            } else {
                modalDiscRow.classList.add('hidden');
            }
        }

        if (totalCount === 0) {
            if (bar) bar.classList.add('translate-y-28', 'opacity-0', 'pointer-events-none');
            closeCartModal();
            return;
        }

        if (container) {
            container.innerHTML = cart.map(item => `
                <div class="flex items-center justify-between p-3 rounded-xl bg-[#18110c] border border-[#382920] text-xs">
                    <div class="flex items-center gap-3">
                        <img src="${item.image}" class="w-11 h-11 rounded-lg object-cover bg-[#2c1f18]">
                        <div>
                            <strong class="text-white block">${item.name}</strong>
                            <span class="text-amber-300 font-bold tabular-nums">${item.price} ${restCurrency}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 bg-[#2c1f18] border border-[#4a372c] px-2.5 py-1 rounded-lg">
                        <button type="button" onclick="updateCartQty(${item.id}, -1)" class="text-[#d6c9ba] hover:text-white px-1 font-bold">-</button>
                        <span class="font-bold text-white tabular-nums">${item.qty}</span>
                        <button type="button" onclick="updateCartQty(${item.id}, 1)" class="text-amber-300 hover:text-white px-1 font-bold">+</button>
                    </div>
                </div>
            `).join('');
        }
    }

    function openCartModal() {
        document.getElementById('cartModalOverlay')?.classList.remove('hidden');
    }

    function closeCartModal() {
        document.getElementById('cartModalOverlay')?.classList.add('hidden');
    }

    async function checkoutWhatsAppCart() {
        if (cart.length === 0) return;

        const name = document.getElementById('cartCustomerName')?.value?.trim();
        const phone = document.getElementById('cartCustomerPhone')?.value?.trim();
        const address = document.getElementById('cartDeliveryAddress')?.value?.trim();
        const totals = computeRestTotals();

        const btn = document.getElementById('restCheckoutBtn');
        const origHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-base"></i><span>جاري تسجيل الطلب...</span>';
        }

        let serverOrder = null;
        try {
            const res = await fetch("{{ route('sites.orders.store', $site->slug) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    items: cart.map(i => ({ id: i.id, qty: i.qty })),
                    coupon_code: restAppliedCoupon ? restAppliedCoupon.code : null,
                    customer_name: name || null,
                    customer_phone: phone || null,
                    customer_address: address || null
                })
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.success) {
                serverOrder = data;
            } else if (res.status === 403 || res.status === 422) {
                alert(data.message || 'تعذر تسجيل الطلب حالياً.');
                if (btn) { btn.disabled = false; btn.innerHTML = origHtml; }
                return;
            }
        } catch (e) {}

        if (btn) {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }

        const finalSub = serverOrder ? Number(serverOrder.subtotal) : totals.subtotal;
        const finalDisc = serverOrder ? Number(serverOrder.discount_amount) : totals.discount;
        const finalDeliv = serverOrder ? Number(serverOrder.delivery_fee) : totals.delivery;
        const finalTotal = serverOrder ? Number(serverOrder.total) : totals.grandTotal;
        const finalCurr = serverOrder?.currency || restCurrency;

        let message = "مرحباً (" + merchantBusiness + ")، أود تأكيد الطلب التالي عبر الموقع:\n";
        if (serverOrder?.order_number) {
            message += "*رقم الفاتورة:* " + serverOrder.order_number + "\n";
        }
        message += "----------------\n";
        message += "*تفاصيل الوجبات والطلب:*\n";
        cart.forEach(item => {
            message += "- " + item.qty + "x " + item.name + " (" + (item.price * item.qty).toFixed(0) + " " + finalCurr + ")\n";
        });
        message += "----------------\n";
        message += "*المجموع الفرعي:* " + finalSub.toFixed(0) + " " + finalCurr + "\n";
        if (finalDisc > 0 && restAppliedCoupon) {
            message += "*كود الخصم (" + restAppliedCoupon.code + "):* -" + finalDisc.toFixed(0) + " " + finalCurr + "\n";
        }
        message += "*التوصيل:* " + (finalDeliv === 0 ? "مجاني" : (finalDeliv.toFixed(0) + " " + finalCurr)) + "\n";
        message += "*الإجمالي الكلي:* " + finalTotal.toFixed(0) + " " + finalCurr + "\n";
        if (name) message += "*الاسم:* " + name + "\n";
        if (phone) message += "*الجوال:* " + phone + "\n";
        if (address) message += "*العنوان / الطاولة:* " + address + "\n";
        message += "----------------\n";
        message += "يرجى تأكيد الاستلام ووقت التجهيز المتوقع.";

        if (typeof recordWhatsappClick === 'function') {
            recordWhatsappClick();
        }
        if (typeof trackConversion === 'function') {
            trackConversion('InitiateCheckout', {
                value: finalTotal,
                name: 'WhatsApp Multi-Item Cart',
                currency: '{{ $site->currency_iso_code }}'
            });
        }

        const waUrl = "https://api.whatsapp.com/send?phone=" + encodeURIComponent(merchantPhone) + "&text=" + encodeURIComponent(message);
        window.open(waUrl, '_blank', 'noopener,noreferrer');
    }
</script>
@endsection
