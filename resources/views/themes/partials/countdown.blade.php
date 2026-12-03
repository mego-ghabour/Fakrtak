@if($site->isSectionVisible('countdown', true))
@php
    $skin = $site->theme_skin;
    $countdown = $site->effective_countdown;
    $cdHref = $countdown['button_url'] ?: ($site->whatsapp_url ?: '#contact');
    $cdExternal = str_starts_with($cdHref, 'http');
@endphp
<section id="countdown" class="py-14 lg:py-18 {{ $skin['cta_bg'] }} border-b {{ $skin['border'] }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <!-- Offer Copy & Promo Code -->
            <div class="lg:col-span-6 space-y-4 text-right">
                @if(!empty($countdown['badge']))
                    <span class="inline-flex items-center gap-2 text-xs font-bold bg-white/10 text-amber-300 px-3.5 py-1.5 {{ $skin['btn_radius'] }}">
                        <i class="fa-solid fa-hourglass-half"></i>
                        <span>{{ $countdown['badge'] }}</span>
                    </span>
                @endif

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black leading-snug">{{ $countdown['title'] }}</h2>

                @if(!empty($countdown['subtitle']))
                    <p class="text-sm sm:text-base {{ $skin['cta_muted'] }} leading-relaxed max-w-xl">{{ $countdown['subtitle'] }}</p>
                @endif

                @if(!empty($countdown['discount_code']))
                    <div class="pt-1 flex flex-wrap items-center gap-3">
                        <span class="text-xs {{ $skin['cta_muted'] }}">كود الخصم:</span>
                        <button type="button" onclick="copyCountdownCode('{{ addslashes($countdown['discount_code']) }}', this)"
                                class="inline-flex items-center gap-2.5 bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2 {{ $skin['btn_radius'] }} text-xs font-black tracking-wider transition-colors">
                            <span class="dir-ltr">{{ $countdown['discount_code'] }}</span>
                            <i class="fa-regular fa-copy text-amber-300"></i>
                            <span class="text-[11px] font-semibold text-amber-300 cd-copy-label">نسخ</span>
                        </button>
                    </div>
                @endif
            </div>

            <!-- Live Countdown Digits + CTA -->
            <div class="lg:col-span-6 space-y-5">
                <div class="grid grid-cols-4 gap-3 text-center" data-countdown-end="{{ $countdown['end_at'] }}" id="sajedCountdownBox">
                    <div class="bg-white/10 border border-white/15 {{ $skin['radius'] }} py-4 px-2">
                        <span class="text-2xl sm:text-4xl font-black block tabular-nums cd-days">00</span>
                        <span class="text-xs {{ $skin['cta_muted'] }} block mt-1">أيام</span>
                    </div>
                    <div class="bg-white/10 border border-white/15 {{ $skin['radius'] }} py-4 px-2">
                        <span class="text-2xl sm:text-4xl font-black block tabular-nums cd-hours">00</span>
                        <span class="text-xs {{ $skin['cta_muted'] }} block mt-1">ساعات</span>
                    </div>
                    <div class="bg-white/10 border border-white/15 {{ $skin['radius'] }} py-4 px-2">
                        <span class="text-2xl sm:text-4xl font-black block tabular-nums cd-minutes">00</span>
                        <span class="text-xs {{ $skin['cta_muted'] }} block mt-1">دقائق</span>
                    </div>
                    <div class="bg-white/10 border border-white/15 {{ $skin['radius'] }} py-4 px-2">
                        <span class="text-2xl sm:text-4xl font-black block tabular-nums text-amber-300 cd-seconds">00</span>
                        <span class="text-xs {{ $skin['cta_muted'] }} block mt-1">ثوانٍ</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs {{ $skin['cta_muted'] }} cd-status-note">ينتهي العرض تلقائياً بانتهاء العدّاد</span>

                    <a href="{{ $cdHref }}" @if($cdExternal) target="_blank" rel="noopener noreferrer" @endif
                       class="inline-flex items-center gap-2 btn-primary px-7 py-3.5 {{ $skin['btn_radius'] }} font-bold text-sm">
                        @if($site->whatsapp && !$countdown['button_url'])
                            <i class="fa-brands fa-whatsapp text-base"></i>
                        @endif
                        <span>{{ $countdown['button_text'] }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function copyCountdownCode(code, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).catch(function() {});
    }
    var label = btn.querySelector('.cd-copy-label');
    if (label) {
        label.textContent = 'تم النسخ';
        setTimeout(function() { label.textContent = 'نسخ'; }, 2000);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var box = document.getElementById('sajedCountdownBox');
    if (!box) return;
    var rawEnd = box.getAttribute('data-countdown-end');
    var targetTime = rawEnd ? new Date(rawEnd).getTime() : 0;
    if (!targetTime || isNaN(targetTime)) return;

    var dEl = box.querySelector('.cd-days');
    var hEl = box.querySelector('.cd-hours');
    var mEl = box.querySelector('.cd-minutes');
    var sEl = box.querySelector('.cd-seconds');
    var noteEl = document.querySelector('#countdown .cd-status-note');

    function pad2(n) { return String(n < 0 ? 0 : n).padStart(2, '0'); } /* taste-skill-ignore */

    function tick() {
        var diff = targetTime - Date.now();
        if (diff <= 0) {
            dEl.textContent = '00';
            hEl.textContent = '00';
            mEl.textContent = '00';
            sEl.textContent = '00';
            if (noteEl) noteEl.textContent = 'انتهى العرض المؤقت — تواصل معنا لأحدث العروض';
            return;
        }
        var days = Math.floor(diff / 86400000);
        var hours = Math.floor((diff % 86400000) / 3600000);
        var mins = Math.floor((diff % 3600000) / 60000);
        var secs = Math.floor((diff % 60000) / 1000);
        dEl.textContent = pad2(days);
        hEl.textContent = pad2(hours);
        mEl.textContent = pad2(mins);
        sEl.textContent = pad2(secs);
    }

    tick();
    setInterval(tick, 1000);
});
</script>
@endif
