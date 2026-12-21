@php
    $customSec = isset($sectionKey) ? $site->getCustomSectionByKey((string) $sectionKey) : null;
@endphp

@if($customSec && ($customSec['visible'] ?? true))
    @php
        $skin = $site->theme_skin;
        $style = $customSec['theme_style'] ?? 'light';
        $wrapClasses = match ($style) {
            'dark' => 'bg-[#0b1117] text-white border-white/10',
            'brand' => 'bg-primary text-white border-black/10',
            default => $skin['surface'] . ' ' . $skin['text'] . ' ' . $skin['border'],
        };
        $mutedClass = match ($style) {
            'dark' => 'text-slate-300',
            'brand' => 'text-white/85',
            default => $skin['muted'],
        };
        $badgeClass = match ($style) {
            'dark' => 'bg-white/10 text-amber-300 border border-white/15',
            'brand' => 'bg-white/15 text-white border border-white/20',
            default => 'bg-primary-soft text-primary border border-primary/15',
        };
        $cardClass = match ($style) {
            'dark' => 'bg-white/[0.04] border border-white/10 text-white',
            'brand' => 'bg-white/10 border border-white/15 text-white',
            default => $skin['card'] . ' border ' . $skin['border'] . ' ' . $skin['text'] . ' shadow-xs',
        };
        $secHref = !empty($customSec['button_url']) ? $customSec['button_url'] : ($site->whatsapp_url ?: '#contact');
        $secExt = str_starts_with($secHref, 'http');
    @endphp

    <section id="custom-sec-{{ $customSec['id'] }}" data-editor-section="custom:{{ $customSec['id'] }}" class="py-14 lg:py-20 border-b {{ $wrapClasses }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(($customSec['type'] ?? 'split') === 'banner')
                <!-- Banner Promo Section -->
                <div class="rounded-3xl p-8 sm:p-12 flex flex-col lg:flex-row lg:items-center justify-between gap-8 text-right {{ $style === 'light' ? 'bg-primary-soft/60 border border-primary/15' : ($cardClass) }}">
                    <div class="space-y-3 max-w-2xl">
                        @if(!empty($customSec['badge']))
                            <span data-live-field="badge" class="inline-block text-xs font-bold px-3.5 py-1 {{ $skin['btn_radius'] }} {{ $badgeClass }}">{{ $customSec['badge'] }}</span>
                        @endif
                        @if(!empty($customSec['title']))
                            <h2 data-live-field="title" class="text-2xl sm:text-3xl font-black leading-snug">{{ $customSec['title'] }}</h2>
                        @endif
                        @if(!empty($customSec['content']) || !empty($customSec['subtitle']))
                            <p data-live-field="content" class="text-sm sm:text-base leading-relaxed {{ $mutedClass }}">{{ $customSec['content'] ?: $customSec['subtitle'] }}</p>
                        @endif
                    </div>
                    @if(!empty($customSec['button_text']))
                        <div class="shrink-0">
                            <a href="{{ $secHref }}" @if($secExt) target="_blank" rel="noopener noreferrer" @endif
                               class="inline-flex items-center gap-2 px-7 py-3.5 {{ $skin['btn_radius'] }} font-bold text-sm transition {{ $style === 'brand' ? 'bg-white text-slate-950 hover:bg-slate-100' : 'btn-primary shadow-sm' }}">
                                <span data-live-field="button_text">{{ $customSec['button_text'] }}</span>
                                <i class="fa-solid fa-arrow-left text-xs"></i>
                            </a>
                        </div>
                    @endif
                </div>

            @elseif(($customSec['type'] ?? '') === 'video')
                <!-- Video Showcase Section -->
                <div class="max-w-4xl mx-auto text-center space-y-6">
                    <div class="space-y-2.5">
                        @if(!empty($customSec['badge']))
                            <span data-live-field="badge" class="inline-block text-xs font-bold px-3.5 py-1 {{ $skin['btn_radius'] }} {{ $badgeClass }}">{{ $customSec['badge'] }}</span>
                        @endif
                        @if(!empty($customSec['title']))
                            <h2 data-live-field="title" class="text-2xl sm:text-3xl font-black">{{ $customSec['title'] }}</h2>
                        @endif
                        @if(!empty($customSec['content']) || !empty($customSec['subtitle']))
                            <p data-live-field="content" class="text-sm sm:text-base max-w-2xl mx-auto leading-relaxed {{ $mutedClass }}">{{ $customSec['content'] ?: $customSec['subtitle'] }}</p>
                        @endif
                    </div>

                    @if(!empty($customSec['video_embed_url']))
                        <div class="aspect-video w-full rounded-2xl overflow-hidden border {{ $style === 'light' ? 'border-slate-200 shadow-md' : 'border-white/15' }} bg-black">
                            <iframe src="{{ $customSec['video_embed_url'] }}" class="w-full h-full" allowfullscreen loading="lazy" title="{{ $customSec['title'] ?: 'فيديو تعريفي' }}"></iframe>
                        </div>
                    @endif
                </div>

            @elseif(($customSec['type'] ?? '') === 'highlights')
                <!-- Highlights / Cards Strip Section -->
                <div class="space-y-8 text-right">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                        <div class="space-y-2 max-w-2xl">
                            @if(!empty($customSec['badge']))
                                <span data-live-field="badge" class="inline-block text-xs font-bold px-3 py-1 {{ $skin['btn_radius'] }} {{ $badgeClass }}">{{ $customSec['badge'] }}</span>
                            @endif
                            @if(!empty($customSec['title']))
                                <h2 data-live-field="title" class="text-2xl sm:text-3xl font-black">{{ $customSec['title'] }}</h2>
                            @endif
                        </div>
                        @if(!empty($customSec['subtitle']) || !empty($customSec['content']))
                            <p data-live-field="subtitle" class="text-sm max-w-md {{ $mutedClass }}">{{ $customSec['subtitle'] ?: $customSec['content'] }}</p>
                        @endif
                    </div>

                    @php $bullets = $customSec['bullets'] ?? []; @endphp
                    @if(!empty($bullets))
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min(4, max(2, count($bullets))) }} gap-5">
                            @foreach($bullets as $bIdx => $bText)
                                <div class="rounded-2xl p-6 space-y-3 {{ $cardClass }}">
                                    <span class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-black text-sm tabular-nums {{ $style !== 'light' ? 'bg-white/15 text-white' : '' }}">
                                        {{ str_pad((string) ($bIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <p class="text-sm font-bold leading-relaxed">{{ $bText }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            @else
                <!-- Default: Flexible Split Text + Image Section -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center text-right">
                    <div class="{{ !empty($customSec['image_url']) ? 'lg:col-span-6' : 'lg:col-span-10 lg:col-start-2' }} space-y-4 {{ ($customSec['layout'] ?? 'image_left') === 'image_right' ? 'lg:order-2' : '' }}">
                        @if(!empty($customSec['badge']))
                            <span data-live-field="badge" class="inline-block text-xs font-bold px-3.5 py-1 {{ $skin['btn_radius'] }} {{ $badgeClass }}">{{ $customSec['badge'] }}</span>
                        @endif
                        @if(!empty($customSec['title']))
                            <h2 data-live-field="title" class="text-2xl sm:text-3xl font-black leading-snug">{{ $customSec['title'] }}</h2>
                        @endif
                        @if(!empty($customSec['subtitle']))
                            <p data-live-field="subtitle" class="text-sm font-bold {{ $style === 'light' ? 'text-primary' : 'text-amber-300' }}">{{ $customSec['subtitle'] }}</p>
                        @endif
                        @if(!empty($customSec['content']))
                            <p data-live-field="content" class="text-sm sm:text-base leading-relaxed whitespace-pre-line {{ $mutedClass }}">{{ $customSec['content'] }}</p>
                        @endif
                        @if(!empty($customSec['bullets']))
                            <ul class="space-y-2 pt-1 text-sm">
                                @foreach($customSec['bullets'] as $bItem)
                                    <li class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-circle-check text-primary {{ $style !== 'light' ? 'text-amber-300' : '' }} text-xs shrink-0"></i>
                                        <span>{{ $bItem }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        @if(!empty($customSec['button_text']))
                            <div class="pt-2">
                                <a href="{{ $secHref }}" @if($secExt) target="_blank" rel="noopener noreferrer" @endif
                                   class="inline-flex items-center gap-2 px-6 py-3 {{ $skin['btn_radius'] }} font-bold text-sm transition {{ $style === 'brand' ? 'bg-white text-slate-950 hover:bg-slate-100' : 'btn-primary shadow-sm' }}">
                                    <span data-live-field="button_text">{{ $customSec['button_text'] }}</span>
                                    <i class="fa-solid fa-arrow-left text-xs"></i>
                                </a>
                            </div>
                        @endif
                    </div>

                    @if(!empty($customSec['image_url']))
                        <div class="lg:col-span-6 {{ ($customSec['layout'] ?? 'image_left') === 'image_right' ? 'lg:order-1' : '' }}">
                            <div class="rounded-2xl overflow-hidden border {{ $style === 'light' ? 'border-slate-200/80 shadow-md' : 'border-white/15' }} bg-slate-100 aspect-[4/3]">
                                <img src="{{ $customSec['image_url'] }}" alt="{{ $customSec['title'] ?: $site->business_name }}" class="w-full h-full object-cover" loading="lazy">
                            </div>
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </section>
@endif
