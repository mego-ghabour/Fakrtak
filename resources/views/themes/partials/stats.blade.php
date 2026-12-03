@if($site->isSectionVisible('stats'))
@php
    $skin = $site->theme_skin;
    $stats = $site->effective_stats;
@endphp
@if(!empty($stats))
<section id="stats" class="py-12 lg:py-16 {{ $skin['stats_bg'] }} border-b {{ $skin['border'] }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-right">
            @foreach($stats as $stat)
                <div class="border-r-2 border-primary pr-4 space-y-1">
                    <span class="text-2xl sm:text-4xl font-black block tabular-nums">{{ $stat['value'] ?? '' }}</span>
                    <span class="text-xs sm:text-sm opacity-80 block">{{ $stat['label'] ?? '' }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endif
