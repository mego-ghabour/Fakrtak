@if($site->isSectionVisible('partners', true))
@php
    $skin = $site->theme_skin;
    $partners = $site->effective_partners;
@endphp
@if(!empty($partners['items']))
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<section id="partners" class="py-14 lg:py-18 {{ $skin['surface'] }} {{ $skin['text'] }} border-b {{ $skin['border'] }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 text-right">
            <div class="space-y-1.5 max-w-2xl">
                <span class="text-xs font-bold {{ $skin['accent_text'] }} block">شراكات موثوقة</span>
                <h2 class="text-xl sm:text-2xl font-black">{{ $partners['title'] }}</h2>
                @if(!empty($partners['subtitle']))
                    <p class="text-sm {{ $skin['muted'] }}">{{ $partners['subtitle'] }}</p>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button" class="sajed-partners-prev w-9 h-9 {{ $skin['btn_radius'] }} border {{ $skin['border'] }} {{ $skin['card'] }} flex items-center justify-center text-xs hover:border-primary transition-colors" aria-label="السابق">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
                <button type="button" class="sajed-partners-next w-9 h-9 {{ $skin['btn_radius'] }} border {{ $skin['border'] }} {{ $skin['card'] }} flex items-center justify-center text-xs hover:border-primary transition-colors" aria-label="التالي">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
            </div>
        </div>

        <div class="swiper sajed-partners-swiper" dir="rtl">
            <div class="swiper-wrapper items-stretch">
                @foreach($partners['items'] as $partner)
                    <div class="swiper-slide h-auto">
                        @if(!empty($partner['url']))
                            <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer"
                               class="h-24 {{ $skin['card'] }} {{ $skin['radius'] }} border {{ $skin['border'] }} hover:border-primary px-5 py-4 flex items-center justify-center gap-3 text-center transition-colors group">
                        @else
                            <div class="h-24 {{ $skin['card'] }} {{ $skin['radius'] }} border {{ $skin['border'] }} hover:border-primary px-5 py-4 flex items-center justify-center gap-3 text-center transition-colors group">
                        @endif

                            @if(!empty($partner['logo_url']))
                                <img src="{{ $partner['logo_url'] }}" alt="{{ $partner['name'] }}" loading="lazy"
                                     class="max-h-12 w-auto object-contain grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 transition-opacity duration-300">
                            @else
                                <span class="w-9 h-9 {{ $skin['btn_radius'] }} bg-primary-soft font-black text-sm flex items-center justify-center shrink-0">
                                    {{ mb_substr($partner['name'], 0, 1) }}
                                </span>
                                <span class="font-bold text-xs sm:text-sm leading-snug line-clamp-2">{{ $partner['name'] }}</span>
                            @endif

                        @if(!empty($partner['url']))
                            </a>
                        @else
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="sajed-partners-pagination mt-6 flex items-center justify-center gap-1.5"></div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Swiper === 'undefined') return;
    var el = document.querySelector('.sajed-partners-swiper');
    if (!el || el.swiper) return;
    var slideCount = el.querySelectorAll('.swiper-slide').length;
    new Swiper(el, {
        slidesPerView: 2,
        spaceBetween: 16,
        loop: slideCount > 3,
        speed: 650,
        autoplay: {
            delay: 2600,
            disableOnInteraction: false,
            pauseOnMouseEnter: true
        },
        navigation: {
            nextEl: '.sajed-partners-next',
            prevEl: '.sajed-partners-prev'
        },
        pagination: {
            el: '.sajed-partners-pagination',
            clickable: true
        },
        breakpoints: {
            640: { slidesPerView: 3, spaceBetween: 20 },
            1024: { slidesPerView: 5, spaceBetween: 24 }
        }
    });
});
</script>
@endif
@endif
