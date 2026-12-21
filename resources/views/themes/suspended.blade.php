<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $site->business_name }} | الموقع متوقف مؤقتاً</title>
    <link rel="icon" type="image/png" href="{{ $site->favicon_url }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between font-sans antialiased selection:bg-slate-800 selection:text-white">

    <!-- Header Mini -->
    <header class="py-6 px-6 max-w-5xl mx-auto w-full flex items-center justify-between border-b border-slate-900 relative z-10">
        <div class="flex items-center gap-3">
            @if($site->logo_url)
                <img src="{{ $site->logo_url }}" alt="{{ $site->business_name }}" class="h-10 w-auto object-contain rounded-lg">
            @else
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-amber-400 flex items-center justify-center font-black text-xl border border-slate-800">
                    {{ mb_substr($site->business_name, 0, 1) }}
                </div>
            @endif
            <span class="font-bold text-lg text-slate-200">{{ $site->business_name }}</span>
        </div>

        @if(auth()->check() && (auth()->id() === $site->user_id || auth()->user()->isSuperAdmin()))
            <a href="{{ auth()->user()->isSuperAdmin() ? route('sites.index') : route('tenant.dashboard') }}" 
               class="inline-flex items-center gap-2 text-xs font-bold bg-amber-500 text-slate-950 px-4 py-2 rounded-xl hover:bg-amber-400 transition">
                <i class="fa-solid fa-gauge-high"></i>
                <span>لوحة التحكم وحالة التفعيل</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="text-xs text-slate-400 hover:text-white transition">
                <i class="fa-solid fa-lock ml-1"></i> دخول المالك
            </a>
        @endif
    </header>

    <!-- Main Suspension Box -->
    <main class="flex-1 flex items-center justify-center px-4 py-16 relative z-10">
        <div class="max-w-xl w-full bg-slate-900 border border-slate-800 rounded-3xl p-8 sm:p-12 text-center relative">

            <!-- Icon -->
            <div class="inline-flex items-center justify-center mb-6">
                <div class="w-20 h-20 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 text-3xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold mb-4">
                <i class="fa-solid fa-circle-pause text-[10px]"></i>
                <span>{{ $site->subscription_status === 'expired' ? 'انتهت صلاحية التفعيل' : 'الموقع متوقف مؤقتاً' }}</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-black text-white mb-4 leading-tight">
                {{ $site->suspension_reason ?: 'الموقع متوقف مؤقتاً لأعمال الصيانة والتحديث' }}
            </h1>

            <p class="text-slate-400 text-sm sm:text-base leading-relaxed mb-8">
                نعتذر لزوار موقع <span class="text-amber-300 font-bold">{{ $site->business_name }}</span> الكرام. تم إيقاف هذا الموقع مؤقتاً لأعمال التحديث أو مراجعة حالة التفعيل، وسيعاود الظهور قريباً فور اكتمال الإجراءات.
            </p>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                @if($site->whatsapp)
                    <a href="{{ $site->whatsapp_url }}" target="_blank"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-emerald-700 hover:bg-emerald-600 text-white font-bold px-6 py-3.5 rounded-xl transition text-sm">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>التواصل المباشر عبر واتساب</span>
                    </a>
                @endif

                @if($site->phone)
                    <a href="tel:{{ $site->clean_phone }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-6 py-3.5 rounded-xl transition border border-slate-700 text-sm">
                        <i class="fa-solid fa-phone"></i>
                        <span class="dir-ltr tabular-nums">{{ $site->phone }}</span>
                    </a>
                @endif
            </div>

            <!-- Site Owner Notice -->
            <div class="mt-10 pt-6 border-t border-slate-800 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                @auth
                    <span>أنت مسجل الدخول حالياً — يمكنك إدارة حالة المتجر من لوحة التحكم.</span>
                    <a href="{{ auth()->user()->isSuperAdmin() ? route('sites.index') : route('tenant.dashboard') }}" class="text-amber-400 hover:text-amber-300 font-bold transition underline">
                        العودة إلى لوحة التحكم &larr;
                    </a>
                @else
                    <span>هل أنت مالك هذا الموقع؟</span>
                    <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-bold transition underline">
                        سجل دخولك الآن لمراجعة حالة الموقع وتفعيله &larr;
                    </a>
                @endauth
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 px-4 text-center border-t border-slate-900 relative z-10">
        <p class="text-xs text-slate-500">
            مستضاف عبر منصة <span class="font-bold text-slate-400">رفاق (Rifaq WaaS)</span> &bull; جميع الحقوق محفوظة &copy; {{ date('Y') }}
        </p>
    </footer>

</body>
</html>
