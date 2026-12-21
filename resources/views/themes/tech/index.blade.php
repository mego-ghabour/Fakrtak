@extends('themes.layout')

@section('styles')
<style>
    :root {
        --gallery-bg: #0c1424;
        --gallery-card: #121d33;
        --gallery-text: #f8fafc;
        --gallery-muted: #94a3b8;
        --gallery-border: #1e2d4a;
    }
</style>
@endsection

@section('content')
<!-- Tech Precision Midnight Navbar -->
<nav class="bg-[#060b14] sticky top-0 z-30 border-b border-[#192438] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            @if($site->logo)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-11 w-auto object-contain shrink-0">
            @else
                <div class="w-11 h-11 rounded-xl btn-primary flex items-center justify-center font-bold text-lg shrink-0">
                    <i class="fa-solid fa-code"></i>
                </div>
            @endif
            <div class="min-w-0">
                <span class="font-black text-base sm:text-lg text-white block leading-snug truncate">{{ $site->business_name }}</span>
                <span class="text-xs text-cyan-300 hidden sm:flex items-center gap-1.5 truncate">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>
                    <span>أنظمة سحابية وتكامل برمجي · 99.9% Uptime</span>
                </span>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="#products" class="hidden md:inline-flex text-xs font-bold text-slate-300 hover:text-white px-3 py-2 transition">الأنظمة والباقات</a>
            <a href="#faq" class="hidden md:inline-flex text-xs font-bold text-slate-400 hover:text-white px-3 py-2 transition">الأسئلة الشائعة</a>
            @if($site->whatsapp)
                <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-bolt"></i>
                    <span>طلب استشارة أو ديمو</span>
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
            <!-- Centered SaaS Command Hero + Browser-Framed Interface Showcase -->
            <section class="py-16 lg:py-24 bg-[#060b14] text-white border-b border-[#192438]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                    <div class="max-w-3xl mx-auto text-center space-y-6">
                        @if($site->hero_badge)
                            <p class="text-xs sm:text-sm font-bold text-cyan-300 inline-flex items-center gap-2 bg-[#0d1526] border border-[#1e2d4a] px-4 py-1.5 rounded-full">
                                <i class="fa-solid fa-microchip"></i>
                                <span>{{ $site->hero_badge }}</span>
                            </p>
                        @endif

                        <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-white">
                            {{ $site->tagline ?? $site->business_name }}
                        </h1>

                        <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
                            {{ $site->hero_description ?? 'نطور الحلول السحابية، والأنظمة البرمجية المبتكرة، وتطبيقات الأعمال التي تضاعف كفاءتك وترتقي بأعمالك إلى آفاق مستقبلية جديدة.' }}
                        </p>

                        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                            <a href="#products" class="inline-flex items-center gap-2 btn-primary font-bold px-7 py-3.5 rounded-xl text-sm">
                                <i class="fa-solid fa-layer-group"></i>
                                <span>تصفح الحلول السحابية</span>
                            </a>

                            <a href="#contact" class="inline-flex items-center gap-2 bg-[#0d1526] border border-[#1e2d4a] hover:border-cyan-400 text-slate-200 px-6 py-3.5 rounded-xl font-bold text-sm transition">
                                <span>احجز جلسة ديمو</span>
                            </a>
                        </div>
                    </div>

                    <!-- Browser-Chrome Framed Product Showcase -->
                    <div class="max-w-5xl mx-auto rounded-2xl overflow-hidden border border-[#1e2d4a] bg-[#0d1526]">
                        <div class="h-10 bg-[#09101d] border-b border-[#192438] px-4 flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400/80"></span>
                            </div>
                            <span class="text-[11px] text-slate-400 dir-ltr">{{ $site->subdomain ?? $site->slug }}.cloud</span>
                            <span class="text-[11px] text-cyan-300 font-bold">REST API &middot; ZATCA</span>
                        </div>
                        <div class="aspect-[16/9] bg-[#060b14] overflow-hidden">
                            @if($site->hero_image)
                                <img src="{{ $site->hero_image_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1400&q=80" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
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
            <!-- Precision Asymmetric Tech Bento Grid -->
            <section class="py-16 bg-[#0c1424] text-white border-b border-[#192438]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-right">
                        <div class="lg:col-span-5 bg-[#060b14] p-7 rounded-2xl border border-[#1e2d4a] space-y-3 flex flex-col justify-between">
                            <div class="space-y-3">
                                <i class="fa-solid fa-shield-halved text-cyan-300 text-2xl"></i>
                                <h3 class="font-bold text-xl">أمان سيبراني وتشفير مصرفي 256-bit</h3>
                                <p class="text-sm text-slate-300 leading-relaxed">تطبيق أعلى معايير الحماية ومكافحة الاختراق وسياسات عزل البيانات المشددة مع نسخ احتياطي آلي.</p>
                            </div>
                            <div class="pt-4 border-t border-[#192438] text-xs text-cyan-300 font-bold">متوافق مع الفوترة الإلكترونية ZATCA</div>
                        </div>
                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="bg-[#060b14] p-6 rounded-2xl border border-[#1e2d4a] space-y-2.5">
                                <i class="fa-solid fa-cloud-bolt text-cyan-300 text-lg"></i>
                                <h3 class="font-bold text-lg">بنية سحابية قابلة للتوسع</h3>
                                <p class="text-sm text-slate-300 leading-relaxed">خوادم موزعة فائقة السرعة تتكيف آلياً مع تضاعف عدد العمليات دون تباطؤ.</p>
                            </div>
                            <div class="bg-[#060b14] p-6 rounded-2xl border border-[#1e2d4a] space-y-2.5">
                                <i class="fa-solid fa-gears text-cyan-300 text-lg"></i>
                                <h3 class="font-bold text-lg">واجهات برمجية وتكامل مرن</h3>
                                <p class="text-sm text-slate-300 leading-relaxed">واجهات RESTful موثقة تدعم الربط المباشر مع بوابات الدفع والشحن وأنظمة ERP.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <section id="products" class="py-18 lg:py-24 bg-[#060b14] text-white border-b border-[#192438]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <div class="text-right space-y-2">
                            <span class="text-xs font-bold text-cyan-300 block">الأنظمة والحلول البرمجية</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-white">الباقات والتراخيص السحابية المتاحة</h2>
                            <p class="text-sm text-slate-300">اختر النظام المناسب لحجم أعمالك واطلب التفعيل السريع والتجربة الحية عبر واتساب.</p>
                        </div>

                        <div class="flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="filterTech('all', this)" class="tech-filter-btn px-4 py-2 rounded-lg text-xs font-bold btn-primary">
                                كافة الأنظمة
                            </button>
                            @php $categories = $site->productCategories(); @endphp
                            @if(count($categories) > 0)
                                @foreach($categories as $cat)
                                    <button type="button" onclick="filterTech('{{ $cat }}', this)" class="tech-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#0d1526] border border-[#1e2d4a] text-slate-300 hover:text-white transition">
                                        {{ $cat }}
                                    </button>
                                @endforeach
                            @else
                                <button type="button" onclick="filterTech('نقاط البيع', this)" class="tech-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#0d1526] border border-[#1e2d4a] text-slate-300 transition">نقاط البيع والفواتير</button>
                                <button type="button" onclick="filterTech('المخزون', this)" class="tech-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#0d1526] border border-[#1e2d4a] text-slate-300 transition">إدارة المخزون ERP</button>
                                <button type="button" onclick="filterTech('API', this)" class="tech-filter-btn px-4 py-2 rounded-lg text-xs font-bold bg-[#0d1526] border border-[#1e2d4a] text-slate-300 transition">واجهات API والربط</button>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" id="techGrid">
                        @foreach($site->availableProducts as $product)
                            <article class="tech-card bg-[#0d1526] rounded-2xl border border-[#1e2d4a] overflow-hidden hover:border-primary transition-colors flex flex-col justify-between group text-right" data-name="{{ $product->name }}" data-category="{{ $product->category }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-[#060b14] overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 btn-primary text-xs font-bold px-3 py-1 rounded-md">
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
                                            <h3 class="font-bold text-white text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-cyan-300 block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-slate-400 line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-white block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2 text-xs text-slate-300 py-2 border-y border-[#1e2d4a]">
                                            <span class="flex items-center gap-1"><i class="fa-solid fa-check text-cyan-300"></i> دعم فني 24/7</span>
                                            <span>&bull;</span>
                                            <span class="flex items-center gap-1"><i class="fa-solid fa-check text-cyan-300"></i> نسخ احتياطي</span>
                                        </div>

                                        @if($product->description)
                                            <p class="text-sm text-slate-300 leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3 rounded-xl">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>طلب الترخيص والتفعيل عبر واتساب</span>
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
            <section class="py-18 lg:py-22 bg-[#0c1424] text-white border-b border-[#192438]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-cyan-300 block">الخدمات التقنية والاستشارية</span>
                        <h2 class="text-2xl sm:text-3xl font-black">حلول مخصصة تلبي متطلبات نموك</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($site->services as $service)
                            <div class="bg-[#060b14] rounded-2xl p-6 border border-[#1e2d4a] flex flex-col justify-between text-right">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="font-bold text-white text-lg">{{ $service['title'] ?? '' }}</h3>
                                        <i class="fa-solid fa-server text-cyan-300 text-base"></i>
                                    </div>
                                    <p class="text-sm text-slate-300 leading-relaxed">{{ $service['description'] ?? '' }}</p>
                                </div>
                                @if(!empty($service['price']) || $site->whatsapp)
                                    <div class="mt-5 pt-4 border-t border-[#192438] flex items-center justify-between">
                                        @if(!empty($service['price']))
                                            <span class="text-xs font-bold text-cyan-300 bg-[#0d1526] px-3 py-1 rounded-md tabular-nums">{{ $service['price'] }}</span>
                                        @else
                                            <span class="text-xs text-slate-400">حل تقني</span>
                                        @endif
                                        @if($site->whatsapp)
                                            <a href="{{ $site->whatsapp_url }}" class="text-xs text-cyan-300 hover:underline font-bold flex items-center gap-1">
                                                <span>طلب استشارة</span>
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
            <section class="py-18 lg:py-22 bg-[#060b14] text-white border-b border-[#192438]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-right max-w-2xl mb-12 space-y-2">
                        <span class="text-xs font-bold text-cyan-300 block">شهادات شركاء النجاح</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-white">ماذا يقول قادة التقنية ورواد الأعمال</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-[#0d1526] p-7 rounded-2xl border border-[#1e2d4a] space-y-4 text-right">
                                <div class="flex items-center gap-1 text-amber-400 text-xs">
                                    @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                                <p class="text-sm sm:text-base text-slate-200 leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                <div class="flex items-center gap-3 border-t border-[#192438] pt-4">
                                    <div class="w-10 h-10 rounded-xl bg-primary/20 text-cyan-300 font-bold text-sm flex items-center justify-center">
                                        {{ mb_substr($testimonial['name'] ?? 'م', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-white block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-slate-400 block">{{ $testimonial['role'] ?? 'عميل تقني' }}</span>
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
            <section id="contact" class="py-18 lg:py-24 bg-[#0c1424] text-white border-b border-[#192438]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-4 text-right">
                            <span class="text-xs font-bold text-cyan-300 block">تجربة حية واستشارة تقنية</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-white">احجز جلسة عرض تجريبي (Live Demo)</h2>
                            <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                                اطلب جلسة استعراض مباشر للنظام مع مهندس حلول متخصص لمناقشة متطلبات الربط والتشغيل.
                            </p>
                        </div>

                        <div class="lg:col-span-7 bg-[#060b14] border border-[#1e2d4a] rounded-2xl p-6 sm:p-8 space-y-4">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-emerald-900/50 border border-emerald-500/40 text-emerald-200'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-300 mb-1.5">الاسم / الشركة *</label>
                                        <input type="text" name="name" required placeholder="اسمك أو اسم منشأتك" class="w-full text-sm bg-[#0d1526] border border-[#1e2d4a] rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-cyan-400">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-300 mb-1.5">رقم الهاتف / الواتساب *</label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-[#0d1526] border border-[#1e2d4a] rounded-xl px-3.5 py-2.5 text-white dir-ltr text-left tabular-nums focus:outline-none focus:border-cyan-400">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5">النظام أو الحل المطلوب</label>
                                    <select name="service" class="w-full text-sm bg-[#0d1526] border border-[#1e2d4a] rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-cyan-400">
                                        @include('themes.partials.service_options', ['defaults' => ['نظام نقاط البيع والفواتير', 'نظام إدارة المخزون ERP', 'باقة التكامل البرمجي API', 'تطوير تطبيق أو منصة مخصصة']])
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 mb-1.5">ملاحظات تقنية (اختياري)</label>
                                    <textarea name="message" rows="2" placeholder="عدد الفروع أو الأنظمة المراد الربط معها..." class="w-full text-sm bg-[#0d1526] border border-[#1e2d4a] rounded-xl px-3.5 py-2 text-white focus:outline-none focus:border-cyan-400"></textarea>
                                </div>
                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5 rounded-xl">
                                    إرسال طلب الجلسة التجريبية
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
            <section class="py-12 bg-[#060b14] border-b border-[#192438]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl overflow-hidden border border-[#1e2d4a] h-80">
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
<footer class="bg-[#060b14] text-slate-400 text-xs py-10 border-t border-[#192438]">
    <div class="max-w-7xl mx-auto px-4 text-center space-y-2">
        <p class="font-bold text-white">{{ $site->business_name }}</p>
        <p>جميع الحقوق محفوظة &copy; {{ date('Y') }}</p>
    </div>
</footer>

<script>
function filterTech(keyword, btn) {
    document.querySelectorAll('.tech-filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('bg-[#0d1526]', 'border', 'border-[#1e2d4a]', 'text-slate-300');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-[#0d1526]', 'border', 'border-[#1e2d4a]', 'text-slate-300');

    const cards = document.querySelectorAll('.tech-card');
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
