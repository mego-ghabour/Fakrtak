@if($site->isSectionVisible('about'))
@php
    $skin = $site->theme_skin;
    $aboutTitle = $site->about_title ?: ('قصة ' . $site->business_name);
    $aboutText = $site->about_text ?: ($site->hero_description ?: 'نعمل بشغف واحترافية لتقديم تجربة متميزة لعملائنا تجمع بين الجودة العالية، الالتزام بالمواعيد، والاهتمام بأدق التفاصيل.');
    $aboutImg = $site->about_image
        ? $site->resolveImageUrl($site->about_image)
        : ($site->hero_image_url ?? 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80');
    $variant = $skin['about_variant'] ?? 'split-architectural';
@endphp
<section id="about" class="py-16 lg:py-24 {{ $skin['surface'] }} {{ $skin['text'] }} border-b {{ $skin['border'] }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($variant === 'arched')
            <!-- Soft Boutique Arched Frame Layout (Beauty) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 flex justify-center">
                    <div class="w-full max-w-sm rounded-t-full overflow-hidden border-2 {{ $skin['border'] }} p-2.5 {{ $skin['card'] }}">
                        <div class="rounded-t-full overflow-hidden aspect-[4/5]">
                            <img src="{{ $aboutImg }}" alt="{{ $aboutTitle }}" loading="lazy" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-6 text-right">
                    <span class="text-xs font-bold {{ $skin['accent_text'] }} block">من نحن وهويتنا</span>
                    <h2 class="text-2xl sm:text-4xl font-black leading-snug">{{ $aboutTitle }}</h2>
                    <p class="text-base {{ $skin['muted'] }} leading-loose whitespace-pre-line">{{ $aboutText }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        @if($site->working_hours)
                            <div class="p-4 {{ $skin['alt_surface'] }} rounded-2xl border {{ $skin['border'] }}">
                                <span class="text-xs font-bold {{ $skin['accent_text'] }} block mb-1">أوقات الاستقبال</span>
                                <span class="text-sm font-semibold">{{ $site->working_hours }}</span>
                            </div>
                        @endif
                        @if($site->address)
                            <div class="p-4 {{ $skin['alt_surface'] }} rounded-2xl border {{ $skin['border'] }}">
                                <span class="text-xs font-bold {{ $skin['accent_text'] }} block mb-1">العنوان</span>
                                <span class="text-sm font-semibold">{{ $site->address }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @elseif($variant === 'editorial-dossier')
            <!-- Editorial Columnar Layout (Law / Portfolio) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-5 space-y-4 text-right">
                    <span class="text-xs font-bold {{ $skin['accent_text'] }} block">نبذة تعريفية</span>
                    <h2 class="text-2xl sm:text-3xl font-black leading-snug">{{ $aboutTitle }}</h2>
                    <div class="w-14 h-1 bg-primary"></div>
                    @if($site->address)
                        <p class="text-sm {{ $skin['muted'] }} pt-2 flex items-center gap-2">
                            <i class="fa-solid fa-location-dot {{ $skin['accent_text'] }}"></i>
                            <span>{{ $site->address }}</span>
                        </p>
                    @endif
                </div>
                <div class="lg:col-span-7 space-y-6 text-right">
                    <p class="text-base sm:text-lg {{ $skin['muted'] }} leading-loose whitespace-pre-line">{{ $aboutText }}</p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @if($site->whatsapp)
                            <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-6 py-3 {{ $skin['btn_radius'] }} text-xs font-bold">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                <span>تحدث مع فريقنا مباشرة</span>
                            </a>
                        @endif
                        <a href="#services" class="inline-flex items-center gap-2 px-6 py-3 {{ $skin['btn_radius'] }} border {{ $skin['border'] }} text-xs font-bold hover:border-primary transition">
                            <span>استعراض مجالات العمل</span>
                        </a>
                    </div>
                </div>
            </div>
        @elseif($variant === 'panorama')
            <!-- Wide Architectural Showcase (Real Estate) -->
            <div class="space-y-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end text-right">
                    <div class="lg:col-span-6 space-y-2">
                        <span class="text-xs font-bold {{ $skin['accent_text'] }} block">عن {{ $site->business_name }}</span>
                        <h2 class="text-2xl sm:text-3xl font-black">{{ $aboutTitle }}</h2>
                    </div>
                    <div class="lg:col-span-6">
                        <p class="text-sm sm:text-base {{ $skin['muted'] }} leading-relaxed whitespace-pre-line">{{ $aboutText }}</p>
                    </div>
                </div>
                <div class="rounded-2xl overflow-hidden border {{ $skin['border'] }} aspect-[21/9] bg-slate-100">
                    <img src="{{ $aboutImg }}" alt="{{ $aboutTitle }}" loading="lazy" class="w-full h-full object-cover">
                </div>
            </div>
        @else
            <!-- Clean Split Layout (Corporate, Medical, Tech, Fitness, Restaurant, Services) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 space-y-5 text-right">
                    <span class="text-xs font-bold {{ $skin['accent_text'] }} block">من نحن</span>
                    <h2 class="text-2xl sm:text-3xl font-black leading-snug">{{ $aboutTitle }}</h2>
                    <p class="text-base {{ $skin['muted'] }} leading-relaxed whitespace-pre-line">{{ $aboutText }}</p>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        @if($site->whatsapp)
                            <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-6 py-3 {{ $skin['btn_radius'] }} text-xs font-bold">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                <span>تواصل معنا الآن</span>
                            </a>
                        @endif
                        @if($site->phone)
                            <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 px-5 py-3 {{ $skin['btn_radius'] }} border {{ $skin['border'] }} text-xs font-bold">
                                <i class="fa-solid fa-phone {{ $skin['accent_text'] }}"></i>
                                <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="{{ $skin['radius'] }} overflow-hidden border {{ $skin['border'] }} {{ $skin['card'] }} p-2">
                        <div class="{{ $skin['radius'] }} overflow-hidden aspect-[16/10]">
                            <img src="{{ $aboutImg }}" alt="{{ $aboutTitle }}" loading="lazy" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endif
