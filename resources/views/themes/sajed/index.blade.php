@extends('themes.layout')

@php
    $header = $site->effective_header;
    $footer = $site->effective_footer;

    $socialCatalog = [
        'instagram' => ['icon' => 'fa-brands fa-instagram', 'label' => 'إنستغرام'],
        'twitter' => ['icon' => 'fa-brands fa-x-twitter', 'label' => 'إكس'],
        'snapchat' => ['icon' => 'fa-brands fa-snapchat', 'label' => 'سناب شات'],
        'tiktok' => ['icon' => 'fa-brands fa-tiktok', 'label' => 'تيك توك'],
        'facebook' => ['icon' => 'fa-brands fa-facebook-f', 'label' => 'فيسبوك'],
        'linkedin' => ['icon' => 'fa-brands fa-linkedin-in', 'label' => 'لينكدإن'],
        'youtube' => ['icon' => 'fa-brands fa-youtube', 'label' => 'يوتيوب'],
    ];

    $rawSocials = is_array($site->social_links) ? array_filter($site->social_links) : [];
    $validSocials = [];
    foreach ($rawSocials as $net => $sUrl) {
        if (isset($socialCatalog[$net]) && filter_var($sUrl, FILTER_VALIDATE_URL)) {
            $validSocials[$net] = $sUrl;
        }
    }

    // Header Style Tokens
    $headerStyle = $header['style'];
    $headerClasses = match ($headerStyle) {
        'dark' => 'bg-[#0b1117] text-white border-b border-[#1c2633]',
        'accent' => 'bg-primary border-b border-black/10',
        default => 'bg-white text-[#0b1117] border-b border-[#e2e7e5]',
    };
    $headerLinkClasses = match ($headerStyle) {
        'dark' => 'text-slate-300 hover:text-white',
        'accent' => 'opacity-90 hover:opacity-100',
        default => 'text-slate-700 hover:text-primary',
    };
    $headerMutedClasses = match ($headerStyle) {
        'dark' => 'text-slate-400',
        'accent' => 'opacity-80',
        default => 'text-slate-500',
    };
    $headerLogoHeight = match ($header['logo_size']) {
        'sm' => 'h-8',
        'lg' => 'h-14',
        default => 'h-11',
    };

    // Footer Style Tokens
    $footerStyle = $footer['style'];
    $footerWrapClasses = match ($footerStyle) {
        'light' => 'bg-[#f1f4f4] text-[#0b1117] border-t border-[#dde3e1]',
        'brand' => 'bg-secondary text-white border-t border-white/10',
        default => 'bg-[#0b1117] text-slate-200 border-t border-[#1c2633]',
    };
    $footerHeadingClasses = $footerStyle === 'light' ? 'text-[#0b1117]' : 'text-white';
    $footerMutedClasses = $footerStyle === 'light' ? 'text-slate-600' : 'text-slate-400';
    $footerLinkClasses = $footerStyle === 'light' ? 'text-slate-700 hover:text-primary' : 'text-slate-300 hover:text-white';
    $footerDividerBorder = $footerStyle === 'light' ? 'border-[#dde3e1]' : 'border-white/10';
    $footerCardSurface = $footerStyle === 'light' ? 'bg-white border border-[#dde3e1]' : 'bg-white/[0.04] border border-white/10';
    $footerInputClasses = $footerStyle === 'light'
        ? 'bg-white border border-[#cfd8d5] text-[#0b1117] placeholder:text-slate-400'
        : 'bg-white/[0.06] border border-white/15 text-white placeholder:text-slate-400';
    $footerSocialBtn = $footerStyle === 'light'
        ? 'bg-white border border-[#d6dedb] text-slate-700 hover:bg-primary hover:text-white hover:border-primary'
        : 'bg-white/[0.06] border border-white/10 text-slate-200 hover:bg-primary hover:text-white hover:border-primary';
    $footerLogoHeight = match ($footer['logo_size']) {
        'sm' => 'h-9',
        'lg' => 'h-16',
        default => 'h-12',
    };

    $headerCtaHref = $header['cta_url'] ?: ($site->whatsapp_url ?: '#contact');
    $headerCtaExternal = str_starts_with($headerCtaHref, 'http');

    $footerCtaHref = $footer['cta_button_url'] ?: ($site->whatsapp_url ?: '#contact');
    $footerCtaExternal = str_starts_with($footerCtaHref, 'http');
@endphp

@section('styles')
<style>
    :root {
        --gallery-bg: #f6f8f7;
        --gallery-card: #ffffff;
        --gallery-text: #0b1117;
        --gallery-muted: #475569;
        --gallery-border: #e2e7e5;
    }
</style>
@endsection

@section('content')
<!-- Top Utility Strip (Optional via Header Settings) -->
@if($header['show_top_bar'] && ($site->working_hours || $site->address || $site->email || ($header['show_social'] && !empty($validSocials))))
<div class="{{ $headerStyle === 'light' ? 'bg-[#0b1117] text-slate-300' : 'bg-black/25 text-white/90' }} text-xs py-2 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-4 text-[11px]">
            @if($site->working_hours)
                <span class="inline-flex items-center gap-1.5">
                    <i class="fa-regular fa-clock text-emerald-400"></i>
                    <span>{{ $site->working_hours }}</span>
                </span>
            @endif
            @if($site->address)
                <span class="hidden sm:inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-emerald-400"></i>
                    <span>{{ $site->address }}</span>
                </span>
            @endif
            @if($site->email)
                <a href="mailto:{{ $site->email }}" class="hidden md:inline-flex items-center gap-1.5 hover:text-white transition-colors">
                    <i class="fa-regular fa-envelope text-emerald-400"></i>
                    <span class="dir-ltr">{{ $site->email }}</span>
                </a>
            @endif
        </div>

        @if($header['show_social'] && !empty($validSocials))
            <div class="flex items-center gap-2">
                @foreach($validSocials as $net => $sUrl)
                    <a href="{{ $sUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $socialCatalog[$net]['label'] }}"
                       class="w-6 h-6 rounded-md bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-[11px] transition-colors">
                        <i class="{{ $socialCatalog[$net]['icon'] }}"></i>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endif

<!-- Sajed Executive Header -->
<header id="top" class="{{ $headerClasses }} {{ $header['sticky'] ? 'sticky top-0 z-30' : 'relative z-30' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-[76px] py-3 flex items-center justify-between gap-4">
        <!-- Brand & Logo -->
        <a href="#top" class="flex items-center gap-3 min-w-0 shrink-0">
            @if($header['show_logo'])
                @if($site->logo)
                    <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="{{ $headerLogoHeight }} w-auto object-contain shrink-0">
                @else
                    <div class="w-11 h-11 rounded-xl {{ $headerStyle === 'accent' ? 'bg-white/15 text-white' : 'btn-primary' }} flex items-center justify-center font-black text-lg shrink-0">
                        {{ mb_substr($site->business_name, 0, 1) }}
                    </div>
                @endif
            @endif

            @if($header['show_brand_name'])
                <div class="min-w-0">
                    <span class="font-black text-base sm:text-lg block leading-snug truncate">{{ $site->business_name }}</span>
                    @if($header['show_tagline'] && $site->tagline)
                        <span class="text-[11px] {{ $headerMutedClasses }} hidden sm:block truncate max-w-[220px]">{{ $site->tagline }}</span>
                    @endif
                </div>
            @endif
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="hidden lg:flex items-center gap-6 text-sm font-bold">
            @if(!empty($header['links']))
                @foreach($header['links'] as $hLink)
                    @php $isExt = str_starts_with($hLink['url'], 'http'); @endphp
                    <a href="{{ $hLink['url'] }}" @if($isExt) target="_blank" rel="noopener noreferrer" @endif class="{{ $headerLinkClasses }} transition-colors whitespace-nowrap">
                        {{ $hLink['label'] }}
                    </a>
                @endforeach
            @elseif($header['show_section_links'])
                @if($site->isSectionVisible('about'))
                    <a href="#about" class="{{ $headerLinkClasses }} transition-colors">من نحن</a>
                @endif
                @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
                    <a href="#products" class="{{ $headerLinkClasses }} transition-colors">المنتجات والباقات</a>
                @endif
                @if($site->isSectionVisible('services') && !empty($site->services))
                    <a href="#services" class="{{ $headerLinkClasses }} transition-colors">الخدمات</a>
                @endif
                @if($site->isSectionVisible('faq'))
                    <a href="#faq" class="{{ $headerLinkClasses }} transition-colors">الأسئلة الشائعة</a>
                @endif
                @if($site->isSectionVisible('contact_form'))
                    <a href="#contact" class="{{ $headerLinkClasses }} transition-colors">تواصل معنا</a>
                @endif
            @endif

            @if($header['show_pages'])
                @foreach($site->publishedPages->take(2) as $navPage)
                    <a href="{{ $navPage->url }}" class="{{ $headerLinkClasses }} transition-colors whitespace-nowrap">{{ $navPage->title }}</a>
                @endforeach
            @endif
        </nav>

        <!-- Header Actions + Mobile Menu Trigger -->
        <div class="flex items-center gap-2.5 shrink-0">
            @if($header['show_phone'] && $site->phone)
                <a href="tel:{{ $site->clean_phone }}" class="hidden md:inline-flex items-center gap-2 text-xs font-bold px-3.5 py-2.5 rounded-xl border {{ $headerStyle === 'light' ? 'border-[#d6dedb] text-[#0b1117] hover:border-primary' : 'border-white/20 text-white hover:border-white/50' }} transition-colors">
                    <i class="fa-solid fa-phone text-xs {{ $headerStyle === 'accent' ? '' : 'text-primary' }}"></i>
                    <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                </a>
            @endif

            @if($header['show_cta'])
                <a href="{{ $headerCtaHref }}" @if($headerCtaExternal) target="_blank" rel="noopener noreferrer" @endif
                   class="hidden sm:inline-flex items-center gap-2 {{ $headerStyle === 'accent' ? 'bg-white text-slate-950 hover:bg-slate-100' : 'btn-primary' }} px-5 py-2.5 rounded-xl text-xs font-bold transition-colors">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>{{ $header['cta_text'] }}</span>
                </a>
            @endif

            <button type="button" onclick="toggleSajedMobileMenu()" aria-label="القائمة"
                    class="lg:hidden w-10 h-10 rounded-xl border {{ $headerStyle === 'light' ? 'border-[#d6dedb] text-[#0b1117]' : 'border-white/20 text-white' }} flex items-center justify-center">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Panel -->
    <div id="sajedMobileMenu" class="hidden lg:hidden border-t {{ $headerStyle === 'light' ? 'border-[#e2e7e5] bg-white text-[#0b1117]' : 'border-white/10 bg-[#0b1117] text-white' }} px-4 py-4 space-y-3">
        <div class="flex flex-col gap-2 text-sm font-bold">
            @if(!empty($header['links']))
                @foreach($header['links'] as $hLink)
                    @php $isExt = str_starts_with($hLink['url'], 'http'); @endphp
                    <a href="{{ $hLink['url'] }}" @if($isExt) target="_blank" rel="noopener noreferrer" @endif onclick="toggleSajedMobileMenu()" class="px-3 py-2 rounded-lg hover:bg-black/5">
                        {{ $hLink['label'] }}
                    </a>
                @endforeach
            @elseif($header['show_section_links'])
                @if($site->isSectionVisible('about'))<a href="#about" onclick="toggleSajedMobileMenu()" class="px-3 py-2 rounded-lg hover:bg-black/5">من نحن</a>@endif
                @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)<a href="#products" onclick="toggleSajedMobileMenu()" class="px-3 py-2 rounded-lg hover:bg-black/5">المنتجات والباقات</a>@endif
                @if($site->isSectionVisible('services') && !empty($site->services))<a href="#services" onclick="toggleSajedMobileMenu()" class="px-3 py-2 rounded-lg hover:bg-black/5">الخدمات</a>@endif
                @if($site->isSectionVisible('faq'))<a href="#faq" onclick="toggleSajedMobileMenu()" class="px-3 py-2 rounded-lg hover:bg-black/5">الأسئلة الشائعة</a>@endif
                @if($site->isSectionVisible('contact_form'))<a href="#contact" onclick="toggleSajedMobileMenu()" class="px-3 py-2 rounded-lg hover:bg-black/5">تواصل معنا</a>@endif
            @endif

            @if($header['show_pages'])
                @foreach($site->publishedPages->take(3) as $navPage)
                    <a href="{{ $navPage->url }}" class="px-3 py-2 rounded-lg hover:bg-black/5">{{ $navPage->title }}</a>
                @endforeach
            @endif
        </div>

        <div class="pt-3 border-t {{ $headerStyle === 'light' ? 'border-[#e2e7e5]' : 'border-white/10' }} flex flex-wrap gap-2">
            @if($header['show_phone'] && $site->phone)
                <a href="tel:{{ $site->clean_phone }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border {{ $headerStyle === 'light' ? 'border-[#d6dedb]' : 'border-white/20' }} text-xs font-bold">
                    <i class="fa-solid fa-phone"></i>
                    <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                </a>
            @endif
            @if($header['show_cta'])
                <a href="{{ $headerCtaHref }}" @if($headerCtaExternal) target="_blank" rel="noopener noreferrer" @endif class="flex-1 inline-flex items-center justify-center gap-2 btn-primary px-4 py-2.5 rounded-xl text-xs font-bold">
                    <span>{{ $header['cta_text'] }}</span>
                </a>
            @endif
        </div>
    </div>
</header>

<!-- Dynamic Section Ordering Engine -->
@foreach($site->effective_section_order as $sectionName)
    @switch($sectionName)
        @case('hero')
            @if($site->isSectionVisible('hero'))
            <!-- Sajed Architectural Split Hero -->
            <section class="bg-[#f6f8f7] border-b border-[#e2e7e5] overflow-hidden">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-22">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <div class="lg:col-span-6 space-y-6 text-right">
                            @if($site->hero_badge)
                                <p class="text-xs sm:text-sm font-bold text-primary flex items-center gap-2.5">
                                    <span class="w-7 h-0.5 bg-primary inline-block"></span>
                                    <span>{{ $site->hero_badge }}</span>
                                </p>
                            @endif

                            <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-[#0b1117]">
                                {{ $site->tagline ?? $site->business_name }}
                            </h1>

                            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                                {{ $site->hero_description ?? 'نقدم منظومة خدمات وحلول احترافية تجمع بين الإتقان، الموثوقية، وسرعة الاستجابة لتلبية احتياجات عملائنا.' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a href="{{ $site->whatsapp_url ?: '#contact' }}" @if($site->whatsapp_url) target="_blank" rel="noopener noreferrer" @endif
                                   class="inline-flex items-center gap-2 btn-primary px-7 py-3.5 rounded-xl font-bold text-sm">
                                    @if($site->whatsapp_url)
                                        <i class="fa-brands fa-whatsapp text-base"></i>
                                    @endif
                                    <span>{{ $site->cta_text ?: 'ابدأ معنا الآن' }}</span>
                                </a>

                                @if($site->availableProducts->count() > 0)
                                    <a href="#products" class="inline-flex items-center gap-2 bg-white text-[#0b1117] border border-[#cfd8d5] hover:border-[#0b1117] px-6 py-3.5 rounded-xl font-bold text-sm transition-colors">
                                        <span>استعراض الباقات</span>
                                        <i class="fa-solid fa-arrow-left text-xs"></i>
                                    </a>
                                @elseif(!empty($site->services))
                                    <a href="#services" class="inline-flex items-center gap-2 bg-white text-[#0b1117] border border-[#cfd8d5] hover:border-[#0b1117] px-6 py-3.5 rounded-xl font-bold text-sm transition-colors">
                                        <span>استعراض الخدمات</span>
                                        <i class="fa-solid fa-arrow-left text-xs"></i>
                                    </a>
                                @endif
                            </div>

                            <!-- Compact Trust Metrics -->
                            @php $heroStats = array_slice($site->effective_stats, 0, 3); @endphp
                            @if(!empty($heroStats))
                                <div class="pt-6 grid grid-cols-3 gap-6 border-t border-[#dde3e1]">
                                    @foreach($heroStats as $hStat)
                                        <div>
                                            <span class="text-xl sm:text-2xl font-black text-[#0b1117] block tabular-nums">{{ $hStat['value'] ?? '' }}</span>
                                            <span class="text-xs text-slate-600 mt-0.5 block">{{ $hStat['label'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="lg:col-span-6 space-y-4">
                            <div class="rounded-2xl overflow-hidden border border-[#dde3e1] bg-white p-2.5">
                                <div class="rounded-xl overflow-hidden aspect-[4/3] bg-slate-200 relative">
                                    @if($site->hero_image)
                                        <img src="{{ $site->hero_image_url }}" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80" alt="{{ $site->business_name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </div>

                            <!-- Crisp Executive Assurance Strip beneath Hero Media -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-right">
                                <div class="bg-white border border-[#e2e7e5] rounded-xl px-4 py-3 flex items-center gap-2.5">
                                    <i class="fa-solid fa-circle-check text-primary text-sm shrink-0"></i>
                                    <span class="text-xs font-bold text-[#0b1117]">جودة معتمدة</span>
                                </div>
                                <div class="bg-white border border-[#e2e7e5] rounded-xl px-4 py-3 flex items-center gap-2.5">
                                    <i class="fa-solid fa-headset text-primary text-sm shrink-0"></i>
                                    <span class="text-xs font-bold text-[#0b1117]">تواصل مباشر</span>
                                </div>
                                <div class="col-span-2 sm:col-span-1 bg-white border border-[#e2e7e5] rounded-xl px-4 py-3 flex items-center gap-2.5">
                                    <i class="fa-solid fa-shield-halved text-primary text-sm shrink-0"></i>
                                    <span class="text-xs font-bold text-[#0b1117]">التزام بالمواعيد</span>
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
            <!-- Asymmetric 4-Pillar Executive Advantages -->
            <section class="py-16 lg:py-22 bg-white border-b border-[#e2e7e5]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 text-right">
                        <div class="space-y-2 max-w-2xl">
                            <span class="text-xs font-bold text-primary block">ركائز التميز</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#0b1117]">لماذا يختارنا عملاؤنا في {{ $site->business_name }}؟</h2>
                        </div>
                        <p class="text-sm text-slate-600 max-w-md">منهجية عمل احترافية تجمع بين الجودة العالية وسرعة الاستجابة لبناء تجربة عملاء موثوقة.</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-right">
                        <!-- Featured Anchor Pillar -->
                        <div class="lg:col-span-5 bg-[#0b1117] text-white rounded-2xl p-8 flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <span class="w-12 h-12 rounded-xl btn-primary flex items-center justify-center text-lg">
                                    <i class="fa-solid fa-gem"></i>
                                </span>
                                <h3 class="font-black text-xl sm:text-2xl leading-snug">معايير احترافية في كل تفصيلة</h3>
                                <p class="text-sm text-slate-300 leading-relaxed">
                                    نضع رضا العميل وجودة المخرجات في مقدمة أولوياتنا، مع متابعة مستمرة منذ لحظة الطلب وحتى التسليم النهائي.
                                </p>
                            </div>
                            <div class="pt-5 border-t border-white/10 flex items-center justify-between text-xs">
                                <span class="text-slate-400">جاهزون لخدمتك</span>
                                <a href="#contact" class="font-bold text-white hover:underline inline-flex items-center gap-1.5">
                                    <span>ابدأ طلبك</span>
                                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                </a>
                            </div>
                        </div>

                        <!-- 3 Complementary Pillars -->
                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="p-7 bg-[#f6f8f7] rounded-2xl border border-[#e2e7e5] space-y-3">
                                <span class="w-10 h-10 rounded-xl bg-primary-soft flex items-center justify-center text-base">
                                    <i class="fa-solid fa-bolt"></i>
                                </span>
                                <h3 class="font-bold text-lg text-[#0b1117]">استجابة فورية ومرنة</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">تواصل مباشر وسريع عبر الهاتف والواتساب لتنفيذ طلباتك دون تعقيد أو انتظار.</p>
                            </div>
                            <div class="p-7 bg-[#f6f8f7] rounded-2xl border border-[#e2e7e5] space-y-3">
                                <span class="w-10 h-10 rounded-xl bg-primary-soft flex items-center justify-center text-base">
                                    <i class="fa-solid fa-award"></i>
                                </span>
                                <h3 class="font-bold text-lg text-[#0b1117]">خبرة عملية وموثوقية</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">فريق عمل متخصص يقدم حلولاً مدروسة تضمن لك أفضل قيمة واستدامة.</p>
                            </div>
                            <div class="sm:col-span-2 p-7 bg-[#f6f8f7] rounded-2xl border border-[#e2e7e5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1.5">
                                    <h3 class="font-bold text-lg text-[#0b1117]">شفافية كاملة وتسعير واضح</h3>
                                    <p class="text-sm text-slate-600">توضيح كافة التفاصيل والتكاليف ومواعيد التسليم قبل بدء التنفيذ.</p>
                                </div>
                                @if($site->whatsapp)
                                    <a href="{{ $site->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn-primary px-5 py-3 rounded-xl text-xs font-bold shrink-0 inline-flex items-center gap-2">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>استفسر الآن</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('products')
            @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
            <section id="products" class="py-18 lg:py-24 bg-[#f6f8f7] border-b border-[#e2e7e5]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                        <div class="text-right space-y-2 max-w-xl">
                            <span class="text-xs font-bold text-primary block">الكتالوج والعروض</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#0b1117]">المنتجات والباقات المتاحة</h2>
                            <p class="text-sm text-slate-600">ابحث أو اختر التصنيف المناسب، واطلب مباشرة عبر واتساب أو نموذج التواصل.</p>
                        </div>

                        <!-- Live Search & Category Filters -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text" id="sajedCatalogSearch" oninput="searchSajedCatalog(this.value)" placeholder="ابحث باسم المنتج أو الباقة..."
                                       class="w-full sm:w-56 text-xs bg-white border border-[#d6dedb] rounded-xl pr-9 pl-3 py-2.5 text-[#0b1117] focus:outline-none focus:border-primary">
                            </div>

                            <div class="flex items-center gap-2 flex-wrap">
                                <button type="button" onclick="filterSajed('all', this)" class="sajed-filter-btn px-4 py-2.5 rounded-xl text-xs font-bold btn-primary">
                                    الكل
                                </button>
                                @php $categories = $site->productCategories(); @endphp
                                @foreach($categories as $cat)
                                    <button type="button" onclick="filterSajed('{{ $cat }}', this)" class="sajed-filter-btn px-4 py-2.5 rounded-xl text-xs font-bold bg-white border border-[#d6dedb] text-slate-700 hover:border-[#0b1117] transition-colors">
                                        {{ $cat }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7" id="sajedGrid">
                        @foreach($site->availableProducts as $product)
                            <article class="sajed-card bg-white rounded-2xl border border-[#e2e7e5] overflow-hidden hover:border-primary transition-colors flex flex-col justify-between group text-right"
                                     data-name="{{ $product->name }}"
                                     data-category="{{ $product->category }}"
                                     data-product-price="{{ $product->effective_price ?? $product->price }}"
                                     data-product-name="{{ $product->name }}">
                                <div>
                                    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @if($product->badge)
                                            <span class="absolute top-3 right-3 bg-[#0b1117] text-white text-xs font-bold px-3 py-1 rounded-lg">
                                                {{ $product->badge }}
                                            </span>
                                        @endif
                                        @if($product->has_discount)
                                            <span class="absolute top-3 left-3 bg-rose-600 text-white text-xs font-bold px-2.5 py-1 rounded-lg">
                                                خصم {{ $product->discount_percentage }}%
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-6 space-y-3">
                                        @if(!empty($product->category))
                                            <span class="text-[11px] font-bold text-primary block">{{ $product->category }}</span>
                                        @endif
                                        <div class="flex items-start justify-between gap-3">
                                            <h3 class="font-bold text-[#0b1117] text-base leading-snug">{{ $product->name }}</h3>
                                            <div class="text-left shrink-0">
                                                @if($product->has_discount)
                                                    <span class="text-base font-black text-primary block tabular-nums">{{ $product->formatted_sale_price }}</span>
                                                    <span class="text-xs text-slate-500 line-through block tabular-nums">{{ $product->formatted_price }}</span>
                                                @else
                                                    <span class="text-base font-black text-[#0b1117] block tabular-nums">{{ $product->formatted_price }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        @if($product->description)
                                            <p class="text-sm text-slate-600 leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-6 pt-0 flex items-center gap-2">
                                    <a href="{{ $product->whatsapp_order_url }}" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center gap-2 btn-primary font-bold text-xs py-3 rounded-xl">
                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                        <span>اطلب عبر واتساب</span>
                                    </a>
                                    @if($site->isSectionVisible('contact_form'))
                                        <button type="button" onclick="prefillSajedInquiry('{{ addslashes($product->name) }}')" title="طلب عرض سعر"
                                                class="px-3.5 py-3 rounded-xl border border-[#d6dedb] text-[#0b1117] hover:border-primary text-xs font-bold transition-colors">
                                            <i class="fa-regular fa-paper-plane"></i>
                                        </button>
                                    @endif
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
            <section id="services" class="py-18 lg:py-24 bg-white border-b border-[#e2e7e5]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 text-right">
                        <div class="space-y-2 max-w-2xl">
                            <span class="text-xs font-bold text-primary block">خدماتنا المتخصصة</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#0b1117]">حلول متكاملة مصممة لنجاحك</h2>
                        </div>
                        <p class="text-sm text-slate-600 max-w-md">اختر الخدمة المطلوبة للتواصل الفوري أو إرسال طلب تسعير مباشر.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($site->services as $service)
                            <div class="bg-[#f6f8f7] rounded-2xl p-6 border border-[#e2e7e5] hover:border-primary transition-colors flex flex-col justify-between text-right">
                                <div class="space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <h3 class="font-bold text-[#0b1117] text-lg">{{ $service['title'] ?? '' }}</h3>
                                        @if(!empty($service['price']))
                                            <span class="text-xs font-bold text-primary bg-white border border-[#e2e7e5] px-3 py-1 rounded-lg tabular-nums shrink-0">{{ $service['price'] }}</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $service['description'] ?? '' }}</p>
                                </div>
                                <div class="mt-5 pt-4 border-t border-[#e2e7e5] flex items-center justify-between gap-2">
                                    @if($site->isSectionVisible('contact_form'))
                                        <button type="button" onclick="prefillSajedInquiry('{{ addslashes($service['title'] ?? '') }}')" class="text-xs text-[#0b1117] hover:text-primary font-bold transition-colors">
                                            طلب تسعير عبر النموذج
                                        </button>
                                    @else
                                        <span class="text-xs text-slate-500">استشارة سريعة</span>
                                    @endif

                                    @if($site->whatsapp)
                                        <a href="{{ $site->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="text-xs text-primary font-bold flex items-center gap-1 hover:underline">
                                            <span>واتساب</span>
                                            <i class="fa-solid fa-arrow-left text-xs"></i>
                                        </a>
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
            <section class="py-18 lg:py-24 bg-[#f6f8f7] border-b border-[#e2e7e5]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 text-right">
                        <div class="space-y-2 max-w-2xl">
                            <span class="text-xs font-bold text-primary block">تجارب العملاء</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#0b1117]">آراء عملائنا وشركائنا</h2>
                        </div>
                        <div class="inline-flex items-center gap-2.5 bg-white border border-[#e2e7e5] rounded-xl px-4 py-2.5">
                            <div class="flex items-center gap-1 text-amber-500 text-xs">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <span class="text-xs font-bold text-[#0b1117]">تقييمات عملاء موثقة</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($site->testimonials as $testimonial)
                            <div class="bg-white p-7 rounded-2xl border border-[#e2e7e5] text-right flex flex-col justify-between space-y-5">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-1 text-amber-500 text-xs">
                                            @for($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </div>
                                        <i class="fa-solid fa-quote-left text-slate-200 text-lg"></i>
                                    </div>
                                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">"{{ $testimonial['quote'] ?? $testimonial['text'] ?? '' }}"</p>
                                </div>
                                <div class="flex items-center gap-3 border-t border-[#e2e7e5] pt-4">
                                    <div class="w-10 h-10 rounded-xl bg-primary-soft font-bold text-sm flex items-center justify-center shrink-0">
                                        {{ mb_substr($testimonial['name'] ?? 'ع', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-[#0b1117] block">{{ $testimonial['name'] ?? '' }}</span>
                                        <span class="text-xs text-slate-600 block">{{ $testimonial['role'] ?? 'عميل' }}</span>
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
            <section id="contact" class="py-18 lg:py-24 bg-white border-b border-[#e2e7e5]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-5 space-y-5 text-right">
                            <span class="text-xs font-bold text-primary block">تواصل معنا</span>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#0b1117]">يسعدنا استقبال رسائلكم وطلباتكم</h2>
                            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                                اترك بياناتك وتفاصيل طلبك وسيتواصل معك فريق {{ $site->business_name }} في أسرع وقت ممكن.
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3 pt-4 border-t border-[#e2e7e5] text-sm text-slate-700">
                                @if($site->phone)
                                    <a href="tel:{{ $site->clean_phone }}" class="flex items-center gap-3 p-3.5 rounded-xl bg-[#f6f8f7] border border-[#e2e7e5] hover:border-primary transition-colors">
                                        <span class="w-9 h-9 rounded-lg bg-white border border-[#e2e7e5] flex items-center justify-center text-primary shrink-0">
                                            <i class="fa-solid fa-phone text-xs"></i>
                                        </span>
                                        <div>
                                            <span class="text-[11px] text-slate-500 block">اتصال مباشر</span>
                                            <span class="dir-ltr tabular-nums font-bold text-[#0b1117]">{{ $site->phone }}</span>
                                        </div>
                                    </a>
                                @endif
                                @if($site->email)
                                    <a href="mailto:{{ $site->email }}" class="flex items-center gap-3 p-3.5 rounded-xl bg-[#f6f8f7] border border-[#e2e7e5] hover:border-primary transition-colors">
                                        <span class="w-9 h-9 rounded-lg bg-white border border-[#e2e7e5] flex items-center justify-center text-primary shrink-0">
                                            <i class="fa-regular fa-envelope text-xs"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <span class="text-[11px] text-slate-500 block">البريد الإلكتروني</span>
                                            <span class="dir-ltr font-bold text-[#0b1117] truncate block">{{ $site->email }}</span>
                                        </div>
                                    </a>
                                @endif
                                @if($site->address)
                                    <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#f6f8f7] border border-[#e2e7e5]">
                                        <span class="w-9 h-9 rounded-lg bg-white border border-[#e2e7e5] flex items-center justify-center text-primary shrink-0">
                                            <i class="fa-solid fa-location-dot text-xs"></i>
                                        </span>
                                        <div>
                                            <span class="text-[11px] text-slate-500 block">المقر والعنوان</span>
                                            <span class="font-semibold text-[#0b1117]">{{ $site->address }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if($site->working_hours)
                                    <div class="flex items-start gap-3 p-3.5 rounded-xl bg-[#f6f8f7] border border-[#e2e7e5]">
                                        <span class="w-9 h-9 rounded-lg bg-white border border-[#e2e7e5] flex items-center justify-center text-primary shrink-0">
                                            <i class="fa-regular fa-clock text-xs"></i>
                                        </span>
                                        <div>
                                            <span class="text-[11px] text-slate-500 block">ساعات العمل</span>
                                            <span class="font-semibold text-[#0b1117]">{{ $site->working_hours }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="lg:col-span-7 bg-[#f6f8f7] border border-[#e2e7e5] rounded-2xl p-6 sm:p-8 space-y-5">
                            @include('themes.partials.lead_feedback', ['successClass' => 'bg-[#0b1117] text-white'])

                            <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="space-y-4 text-right">
                                @csrf
                                <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">الاسم الكامل <span class="text-rose-600">*</span></label>
                                        <input type="text" name="name" required placeholder="الاسم الكريم" class="w-full text-sm bg-white border border-[#cfd8d5] rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-primary">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">رقم الهاتف أو الواتساب <span class="text-rose-600">*</span></label>
                                        <input type="text" name="phone" required placeholder="0500000000" class="w-full text-sm bg-white border border-[#cfd8d5] rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-primary dir-ltr text-left tabular-nums">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">البريد الإلكتروني (اختياري)</label>
                                        <input type="email" name="email" placeholder="info@company.sa" class="w-full text-sm bg-white border border-[#cfd8d5] rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-primary dir-ltr text-left">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-800 mb-1.5">الخدمة أو الباقة المطلوبة</label>
                                        <input type="text" id="sajedInquiryService" name="service" placeholder="عنوان الطلب أو الخدمة المطلوبة" class="w-full text-sm bg-white border border-[#cfd8d5] rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-primary">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">تفاصيل إضافية</label>
                                    <textarea name="message" rows="3" placeholder="اكتب تفاصيل طلبك هنا..." class="w-full text-sm bg-white border border-[#cfd8d5] rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:border-primary"></textarea>
                                </div>

                                <button type="submit" class="w-full btn-primary font-bold text-sm py-3.5 rounded-xl">
                                    إرسال الطلب الآن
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
            <section class="py-12 bg-[#f6f8f7] border-b border-[#e2e7e5]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl overflow-hidden border border-[#e2e7e5] h-80 bg-white">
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

<!-- ======================================================================= -->
<!-- SAJED EXECUTIVE CUSTOMIZABLE FOOTER                                     -->
<!-- ======================================================================= -->
<footer id="sajed-footer" class="{{ $footerWrapClasses }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Optional Top Footer CTA Strip -->
        @if($footer['show_cta_strip'])
            <div class="pt-14 pb-10 border-b {{ $footerDividerBorder }}">
                <div class="{{ $footerCardSurface }} rounded-2xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 text-right">
                    <div class="space-y-1.5 max-w-2xl">
                        <h3 class="text-xl sm:text-2xl font-black {{ $footerHeadingClasses }}">{{ $footer['cta_title'] }}</h3>
                        <p class="text-sm {{ $footerMutedClasses }} leading-relaxed">{{ $footer['cta_subtitle'] }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <a href="{{ $footerCtaHref }}" @if($footerCtaExternal) target="_blank" rel="noopener noreferrer" @endif
                           class="inline-flex items-center gap-2 btn-primary px-6 py-3.5 rounded-xl text-xs sm:text-sm font-bold">
                            @if($site->whatsapp && !$footer['cta_button_url'])
                                <i class="fa-brands fa-whatsapp text-base"></i>
                            @endif
                            <span>{{ $footer['cta_button_text'] }}</span>
                        </a>
                        @if($site->phone)
                            <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-xl border {{ $footerDividerBorder }} {{ $footerHeadingClasses }} text-xs sm:text-sm font-bold hover:border-primary transition-colors">
                                <i class="fa-solid fa-phone text-primary"></i>
                                <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Main 4-Column Executive Footer Grid -->
        <div class="py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 text-right border-b {{ $footerDividerBorder }}">

            <!-- Column 1: Brand, Footer Logo, Bio & Social Media -->
            <div class="lg:col-span-4 space-y-5">
                <div class="flex items-center gap-3.5">
                    @if($footer['show_logo'])
                        @if(!empty($footer['logo_url']))
                            <img src="{{ $footer['logo_url'] }}" alt="{{ $site->business_name }}" class="{{ $footerLogoHeight }} w-auto object-contain shrink-0">
                        @else
                            <div class="w-11 h-11 rounded-xl btn-primary flex items-center justify-center font-black text-lg shrink-0">
                                {{ mb_substr($site->business_name, 0, 1) }}
                            </div>
                        @endif
                    @endif
                    <div class="min-w-0">
                        <span class="font-black text-xl {{ $footerHeadingClasses }} block leading-snug">{{ $site->business_name }}</span>
                        @if($site->tagline)
                            <span class="text-xs {{ $footerMutedClasses }} block mt-0.5 truncate">{{ $site->tagline }}</span>
                        @endif
                    </div>
                </div>

                <p class="text-sm {{ $footerMutedClasses }} leading-relaxed max-w-sm">
                    {{ $footer['description'] }}
                </p>

                <!-- Integrated Social Media Icons -->
                @if($footer['show_social'] && (!empty($validSocials) || $site->whatsapp))
                    <div class="pt-1 space-y-2.5">
                        <span class="text-xs font-bold {{ $footerHeadingClasses }} block">تابعنا وتواصل معنا</span>
                        <div class="flex flex-wrap items-center gap-2.5">
                            @foreach($validSocials as $net => $sUrl)
                                <a href="{{ $sUrl }}" target="_blank" rel="noopener noreferrer"
                                   aria-label="{{ $socialCatalog[$net]['label'] }}"
                                   title="{{ $socialCatalog[$net]['label'] }}"
                                   class="w-10 h-10 rounded-xl {{ $footerSocialBtn }} flex items-center justify-center text-sm transition-colors">
                                    <i class="{{ $socialCatalog[$net]['icon'] }}"></i>
                                </a>
                            @endforeach

                            @if($site->whatsapp)
                                <a href="{{ route('sites.whatsapp', $site->slug) }}" target="_blank" rel="noopener noreferrer"
                                   aria-label="واتساب"
                                   title="واتساب"
                                   class="w-10 h-10 rounded-xl {{ $footerSocialBtn }} flex items-center justify-center text-sm transition-colors">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Column 2: Quick Links Column 1 -->
            <div class="lg:col-span-2 space-y-4">
                <h4 class="font-extrabold text-sm {{ $footerHeadingClasses }}">{{ $footer['col1_title'] }}</h4>
                <ul class="space-y-2.5 text-sm">
                    @if(!empty($footer['col1_links']))
                        @foreach($footer['col1_links'] as $fLink)
                            @php $isExt = str_starts_with($fLink['url'], 'http'); @endphp
                            <li>
                                <a href="{{ $fLink['url'] }}" @if($isExt) target="_blank" rel="noopener noreferrer" @endif
                                   class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors">
                                    <i class="fa-solid fa-angle-left text-[10px] text-primary"></i>
                                    <span>{{ $fLink['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li><a href="#top" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors"><i class="fa-solid fa-angle-left text-[10px] text-primary"></i><span>الرئيسية</span></a></li>
                        @if($site->isSectionVisible('about'))
                            <li><a href="#about" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors"><i class="fa-solid fa-angle-left text-[10px] text-primary"></i><span>من نحن</span></a></li>
                        @endif
                        @if($site->isSectionVisible('products') && $site->availableProducts->count() > 0)
                            <li><a href="#products" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors"><i class="fa-solid fa-angle-left text-[10px] text-primary"></i><span>المنتجات والباقات</span></a></li>
                        @endif
                        @if($site->isSectionVisible('services') && !empty($site->services))
                            <li><a href="#services" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors"><i class="fa-solid fa-angle-left text-[10px] text-primary"></i><span>الخدمات</span></a></li>
                        @endif
                        @if($site->isSectionVisible('contact_form'))
                            <li><a href="#contact" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors"><i class="fa-solid fa-angle-left text-[10px] text-primary"></i><span>تواصل معنا</span></a></li>
                        @endif
                    @endif
                </ul>
            </div>

            <!-- Column 3: Custom Links Column 2 + Published Static Pages -->
            <div class="lg:col-span-3 space-y-4">
                <h4 class="font-extrabold text-sm {{ $footerHeadingClasses }}">{{ $footer['col2_title'] }}</h4>
                <ul class="space-y-2.5 text-sm">
                    @foreach($footer['col2_links'] as $fLink2)
                        @php $isExt = str_starts_with($fLink2['url'], 'http'); @endphp
                        <li>
                            <a href="{{ $fLink2['url'] }}" @if($isExt) target="_blank" rel="noopener noreferrer" @endif
                               class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors">
                                <i class="fa-solid fa-angle-left text-[10px] text-primary"></i>
                                <span>{{ $fLink2['label'] }}</span>
                            </a>
                        </li>
                    @endforeach

                    @if($footer['show_pages'] && $site->publishedPages->count() > 0)
                        @foreach($site->publishedPages as $fPage)
                            <li>
                                <a href="{{ $fPage->url }}" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors">
                                    <i class="fa-solid fa-angle-left text-[10px] text-primary"></i>
                                    <span>{{ $fPage->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    @endif

                    @if(empty($footer['col2_links']) && (!$footer['show_pages'] || $site->publishedPages->count() === 0))
                        @if($site->isSectionVisible('process'))
                            <li><a href="#process" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors"><i class="fa-solid fa-angle-left text-[10px] text-primary"></i><span>آلية العمل</span></a></li>
                        @endif
                        @if($site->isSectionVisible('gallery') && !empty($site->gallery_items))
                            <li><a href="#gallery" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors"><i class="fa-solid fa-angle-left text-[10px] text-primary"></i><span>معرض الأعمال</span></a></li>
                        @endif
                        @if($site->isSectionVisible('faq'))
                            <li><a href="#faq" class="{{ $footerLinkClasses }} inline-flex items-center gap-2 transition-colors"><i class="fa-solid fa-angle-left text-[10px] text-primary"></i><span>الأسئلة الشائعة</span></a></li>
                        @endif
                    @endif
                </ul>
            </div>

            <!-- Column 4: Contact Details + Quick Callback / Newsletter Strip -->
            <div class="lg:col-span-3 space-y-5">
                @if($footer['show_contact'])
                    <div class="space-y-3.5">
                        <h4 class="font-extrabold text-sm {{ $footerHeadingClasses }}">بيانات التواصل</h4>
                        <div class="space-y-2.5 text-sm">
                            @if($site->address)
                                <div class="flex items-start gap-2.5 {{ $footerMutedClasses }}">
                                    <i class="fa-solid fa-location-dot text-primary text-xs mt-1.5 shrink-0"></i>
                                    <span class="leading-relaxed">{{ $site->address }}</span>
                                </div>
                            @endif
                            @if($site->working_hours)
                                <div class="flex items-start gap-2.5 {{ $footerMutedClasses }}">
                                    <i class="fa-regular fa-clock text-primary text-xs mt-1.5 shrink-0"></i>
                                    <span class="leading-relaxed">{{ $site->working_hours }}</span>
                                </div>
                            @endif
                            @if($site->phone)
                                <div class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-phone text-primary text-xs shrink-0"></i>
                                    <a href="tel:{{ $site->clean_phone }}" class="dir-ltr tabular-nums font-bold {{ $footerHeadingClasses }} hover:text-primary transition-colors">{{ $site->phone }}</a>
                                </div>
                            @endif
                            @if($site->email)
                                <div class="flex items-center gap-2.5">
                                    <i class="fa-regular fa-envelope text-primary text-xs shrink-0"></i>
                                    <a href="mailto:{{ $site->email }}" class="dir-ltr {{ $footerLinkClasses }} transition-colors truncate">{{ $site->email }}</a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @if($footer['show_newsletter'])
                    <div class="{{ $footerCardSurface }} rounded-xl p-4 space-y-2.5">
                        <span class="text-xs font-bold {{ $footerHeadingClasses }} block">{{ $footer['newsletter_title'] }}</span>
                        <form action="{{ route('sites.contact', $site->slug) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <div class="hidden" aria-hidden="true"><input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off"></div>
                            <input type="hidden" name="name" value="طلب تواصل سريع من الفوتر">
                            <input type="hidden" name="service" value="اشتراك أو طلب تواصل سريع (الفوتر)">
                            <input type="text" name="phone" required placeholder="رقم جوالك للتواصل..."
                                   class="w-full text-xs rounded-lg px-3 py-2 {{ $footerInputClasses }} focus:outline-none focus:border-primary dir-ltr text-left tabular-nums">
                            <button type="submit" class="btn-primary px-3.5 py-2 rounded-lg text-xs font-bold shrink-0">
                                إرسال
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <!-- Bottom Copyright, Trust Badges & Back-to-Top Bar -->
        <div class="py-6 flex flex-col md:flex-row items-center justify-between gap-4 text-xs {{ $footerMutedClasses }}">
            <p class="text-center md:text-right">{{ $footer['copyright_text'] }}</p>

            <div class="flex flex-wrap items-center justify-center gap-4">
                @if($footer['show_payment_badges'])
                    <div class="flex items-center gap-2 text-[11px] font-bold">
                        <span class="px-2.5 py-1 rounded-md {{ $footerCardSurface }} inline-flex items-center gap-1"><i class="fa-solid fa-credit-card text-primary"></i> مدى</span>
                        <span class="px-2.5 py-1 rounded-md {{ $footerCardSurface }} inline-flex items-center gap-1"><i class="fa-brands fa-cc-visa text-primary"></i> Visa</span>
                        <span class="px-2.5 py-1 rounded-md {{ $footerCardSurface }} inline-flex items-center gap-1"><i class="fa-brands fa-apple-pay text-primary text-sm"></i> Pay</span>
                        <span class="px-2.5 py-1 rounded-md {{ $footerCardSurface }} inline-flex items-center gap-1"><i class="fa-solid fa-shield-check text-emerald-500"></i> موثق</span>
                    </div>
                @endif

                @if($footer['show_pages'] && $site->publishedPages->count() > 0)
                    <div class="hidden sm:flex items-center gap-4">
                        @foreach($site->publishedPages->take(2) as $bPage)
                            <a href="{{ $bPage->url }}" class="{{ $footerLinkClasses }} transition-colors">{{ $bPage->title }}</a>
                        @endforeach
                    </div>
                @endif

                @if($footer['show_back_to_top'])
                    <a href="#top" class="inline-flex items-center gap-1.5 font-bold {{ $footerLinkClasses }} transition-colors">
                        <span>العودة للأعلى</span>
                        <i class="fa-solid fa-arrow-up text-[10px]"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</footer>

<script>
function toggleSajedMobileMenu() {
    var menu = document.getElementById('sajedMobileMenu');
    if (menu) {
        menu.classList.toggle('hidden');
    }
}

var sajedActiveCategory = 'all';
var sajedSearchTerm = '';

function applySajedCatalogFilter() {
    var cards = document.querySelectorAll('.sajed-card');
    cards.forEach(function(card) {
        var name = (card.getAttribute('data-name') || '').toLowerCase();
        var cat = (card.getAttribute('data-category') || '').toLowerCase();
        var matchesCat = sajedActiveCategory === 'all' || name.includes(sajedActiveCategory) || cat.includes(sajedActiveCategory);
        var matchesSearch = sajedSearchTerm === '' || name.includes(sajedSearchTerm) || cat.includes(sajedSearchTerm);
        card.style.display = (matchesCat && matchesSearch) ? 'flex' : 'none';
    });
}

function filterSajed(keyword, btn) {
    sajedActiveCategory = keyword.toLowerCase();
    document.querySelectorAll('.sajed-filter-btn').forEach(function(b) {
        b.classList.remove('btn-primary');
        b.classList.add('bg-white', 'border', 'border-[#d6dedb]', 'text-slate-700');
    });
    btn.classList.add('btn-primary');
    btn.classList.remove('bg-white', 'border', 'border-[#d6dedb]', 'text-slate-700');
    applySajedCatalogFilter();
}

function searchSajedCatalog(val) {
    sajedSearchTerm = (val || '').trim().toLowerCase();
    applySajedCatalogFilter();
}

function prefillSajedInquiry(serviceName) {
    var input = document.getElementById('sajedInquiryService');
    var contactSec = document.getElementById('contact');
    if (input) {
        input.value = serviceName;
    }
    if (contactSec) {
        contactSec.scrollIntoView({ behavior: 'smooth' });
        if (input) {
            setTimeout(function() { input.focus(); }, 450);
        }
    }
}
</script>
@endsection
