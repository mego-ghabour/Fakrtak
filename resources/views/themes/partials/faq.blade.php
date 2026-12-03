@if($site->isSectionVisible('faq'))
@php
    $skin = $site->theme_skin;
    $faqs = $site->effective_faqs;
@endphp
@if(!empty($faqs))
<section id="faq" class="py-16 lg:py-24 {{ $skin['surface'] }} {{ $skin['text'] }} border-b {{ $skin['border'] }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-4 space-y-3 text-right">
                <span class="text-xs font-bold {{ $skin['accent_text'] }} block">الأسئلة الشائعة</span>
                <h2 class="text-2xl sm:text-3xl font-black">إجابات واضحة لأكثر استفساراتكم</h2>
                <p class="text-sm {{ $skin['muted'] }} leading-relaxed">
                    لم تجد إجابتك هنا؟ تواصل معنا مباشرة عبر واتساب أو نموذج التواصل السريع.
                </p>
                @if($site->whatsapp)
                    <div class="pt-2">
                        <a href="{{ $site->whatsapp_url }}" target="_blank" class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 {{ $skin['btn_radius'] }} text-xs font-bold">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>اسألنا عبر واتساب</span>
                        </a>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-8 space-y-3 text-right">
                @foreach($faqs as $idx => $faq)
                    <details class="group {{ $skin['card'] }} {{ $skin['radius'] }} border {{ $skin['border'] }} overflow-hidden" {{ $idx === 0 ? 'open' : '' }}>
                        <summary class="flex items-center justify-between gap-4 p-5 cursor-pointer list-none font-bold text-sm sm:text-base select-none">
                            <span>{{ $faq['question'] ?? '' }}</span>
                            <span class="w-7 h-7 {{ $skin['btn_radius'] }} border {{ $skin['border'] }} flex items-center justify-center text-xs shrink-0 transition-transform duration-200 group-open:rotate-180">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </summary>
                        <div class="px-5 pb-5 pt-1 text-sm {{ $skin['muted'] }} leading-relaxed border-t {{ $skin['border'] }}">
                            {{ $faq['answer'] ?? '' }}
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
@endif
