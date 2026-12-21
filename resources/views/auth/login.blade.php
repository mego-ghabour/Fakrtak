<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصة رفاق WaaS</title>
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ route('login') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@600;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'IBM Plex Sans Arabic', sans-serif;
            background:
                radial-gradient(60% 80% at 50% 0%, rgba(169, 232, 255, 0.36) 0%, rgba(246, 249, 255, 0) 100%),
                #F6F9FF;
            color: #01003A;
        }
        h1, .font-display { font-family: 'Alexandria', 'IBM Plex Sans Arabic', sans-serif; }
        ::selection { background-color: #39176E; color: #ffffff; }
        input:focus { outline: none; border-color: #39176E; box-shadow: 0 0 0 3px rgba(57, 23, 110, 0.12); }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between p-4 sm:p-6 antialiased">

    <header class="max-w-md w-full mx-auto flex items-center justify-between pt-2">
        <a href="{{ route('welcome') }}" class="flex items-center gap-2 group">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#39176E] to-[#01003A] flex items-center justify-center shadow-sm transition-transform group-hover:scale-105">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </span>
            <span class="font-display font-extrabold text-lg text-[#01003A]">REFAK</span>
        </a>
        <a href="{{ route('register') }}" class="text-xs font-bold text-[#39176E] bg-[#EFE4FF] hover:bg-[#e5d2ff] px-3.5 py-1.5 rounded-full transition">
            إنشاء موقع جديد
        </a>
    </header>

    <main class="max-w-md w-full mx-auto my-8 space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#01003A]">تسجيل الدخول إلى حسابك</h1>
            <p class="text-xs sm:text-sm text-[#51627A]">أدخل بياناتك للوصول إلى لوحة تحكم موقعك وإدارة الطلبات</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs px-4 py-3 rounded-2xl font-bold text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-900 text-xs px-4 py-3 rounded-2xl font-bold" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-[26px] p-6 sm:p-8 border border-[#E4EEF0] shadow-[0_20px_50px_-22px_rgba(1,0,58,0.16)] space-y-6">
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="loginEmail" class="block text-xs font-bold text-[#01003A] mb-1.5">البريد الإلكتروني</label>
                    <input id="loginEmail" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="name@business.sa"
                           class="w-full text-sm border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white rounded-2xl px-4 py-3 text-[#01003A] transition" dir="ltr" style="text-align: left;">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="passwordInput" class="text-xs font-bold text-[#01003A]">كلمة المرور</label>
                        <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-[#39176E] hover:text-[#FD6903] transition">
                            نسيت كلمة المرور؟
                        </a>
                    </div>
                    <div class="relative">
                        <input type="password" name="password" id="passwordInput" required
                               placeholder="••••••••"
                               class="w-full text-sm border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white rounded-2xl px-4 py-3 pr-11 text-[#01003A] transition" dir="ltr" style="text-align: left;">
                        <button type="button" onclick="togglePasswordVisibility('passwordInput', 'passwordToggleIcon')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#51627A] hover:text-[#39176E] transition cursor-pointer"
                                title="إظهار / إخفاء كلمة المرور"
                                aria-label="إظهار أو إخفاء كلمة المرور">
                            <i id="passwordToggleIcon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#51627A]">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-[#D4DFEC] text-[#39176E]">
                        <span>تذكر دخولي على هذا الجهاز</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-sm py-3.5 rounded-full shadow-[0_14px_28px_-10px_rgba(253,105,3,0.55)] transition">
                    تسجيل الدخول
                </button>
            </form>

            <div class="pt-4 border-t border-[#EFF3F8] text-center text-xs text-[#51627A]">
                ليس لديك موقع بعد؟
                <a href="{{ route('register') }}" class="font-bold text-[#39176E] hover:text-[#FD6903] transition">
                    أنشئ موقع نشاطك في لحظات &larr;
                </a>
            </div>
        </div>
    </main>

    <footer class="text-center text-xs text-[#64748B] pb-2">
        <a href="{{ route('welcome') }}" class="hover:text-[#01003A] transition">&larr; العودة للصفحة الرئيسية للمنصة</a>
    </footer>

    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
