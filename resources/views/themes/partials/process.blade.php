@if($site->isSectionVisible('process'))
@php
    $skin = $site->theme_skin;
    $steps = $site->effective_process;
@endphp
@if(!empty($steps))
<section id="process" class="py-16 lg:py-24 {{ $skin['alt_surface'] }} {{ $skin['text'] }} border-b {{ $skin['border'] }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 text-right">
            <div class="space-y-2 max-w-2xl">
                <span class="text-xs font-bold {{ $skin['accent_text'] }} block">آلية العمل</span>
                <h2 class="text-2xl sm:text-3xl font-black">خطوات واضحة وسريعة لإنجاز طلبك</h2>
            </div>
            <p class="text-sm {{ $skin['muted'] }} max-w-md">نحرص في {{ $site->business_name }} على تبسيط التجربة من أول تواصل وحتى التسليم النهائي.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-right">
            @foreach($steps as $idx => $step)
                <div class="{{ $skin['card'] }} {{ $skin['radius'] }} border {{ $skin['border'] }} p-6 flex flex-col justify-between space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="w-9 h-9 {{ $skin['btn_radius'] }} btn-primary font-black text-sm flex items-center justify-center tabular-nums">
                            {{ $idx + 1 }}
                        </span>
                        <span class="text-xs font-semibold {{ $skin['muted'] }}">الخطوة {{ $idx + 1 }}</span>
                    </div>
                    <div class="space-y-2">
                        <h3 class="font-bold text-base sm:text-lg leading-snug">{{ $step['title'] ?? '' }}</h3>
                        @if(!empty($step['description']))
                            <p class="text-sm {{ $skin['muted'] }} leading-relaxed">{{ $step['description'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endif
