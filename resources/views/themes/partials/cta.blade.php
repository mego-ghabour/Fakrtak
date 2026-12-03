@if($site->isSectionVisible('cta'))
@php
    $skin = $site->theme_skin;
    $cta = $site->effective_cta;
@endphp
<section id="cta-banner" class="py-16 lg:py-20 {{ $skin['cta_bg'] }} border-b {{ $skin['border'] }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8 text-right">
            <div class="space-y-3 max-w-2xl">
                <span class="text-xs font-bold text-primary bg-white/10 px-3 py-1 {{ $skin['btn_radius'] }} inline-block">{{ $cta['badge'] }}</span>
                <h2 class="text-2xl sm:text-4xl font-black leading-snug">{{ $cta['title'] }}</h2>
                <p class="text-sm sm:text-base {{ $skin['cta_muted'] }} leading-relaxed">{{ $cta['subtitle'] }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @if($site->whatsapp)
                    <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-7 py-4 {{ $skin['btn_radius'] }} font-bold text-sm">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>{{ $cta['button_text'] }}</span>
                    </a>
                @endif
                @if($site->phone)
                    <a href="tel:{{ $site->clean_phone }}" class="inline-flex items-center gap-2 bg-white text-slate-950 hover:bg-slate-100 px-6 py-4 {{ $skin['btn_radius'] }} font-bold text-sm transition">
                        <i class="fa-solid fa-phone"></i>
                        <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
