<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعيين كلمة مرور جديدة - منصة رفاق WaaS</title>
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
        input:focus { outline: none; border-color: #39176E; box-shadow: 0 0 0 3px rgba(57, 23, 110, 0.12); }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between p-4 sm:p-6 antialiased">
    <header class="max-w-md w-full mx-auto flex items-center justify-between pt-2">
        <a href="{{ route('welcome') }}" class="flex items-center gap-2">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#39176E] to-[#01003A] flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </span>
            <span class="font-display font-extrabold text-lg text-[#01003A]">REFAK</span>
        </a>
    </header>

    <main class="max-w-md w-full mx-auto my-8 space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#01003A]">تعيين كلمة مرور جديدة</h1>
            <p class="text-xs sm:text-sm text-[#51627A]">أدخل كلمة المرور الجديدة لحسابك</p>
        </div>

        @if(isset($errors) && $errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-900 text-xs px-4 py-3 rounded-2xl font-bold" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-[26px] p-6 sm:p-8 border border-[#E4EEF0] shadow-[0_20px_50px_-22px_rgba(1,0,58,0.16)] space-y-6">
            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="resetEmail" class="block text-xs font-bold text-[#01003A] mb-1.5">البريد الإلكتروني</label>
                    <input id="resetEmail" type="email" name="email" value="{{ old('email', $email) }}" required
                           class="w-full text-sm border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white rounded-2xl px-4 py-3 text-[#01003A]" dir="ltr" style="text-align: left;">
                </div>

                <div>
                    <label for="resetPassword" class="block text-xs font-bold text-[#01003A] mb-1.5">كلمة المرور الجديدة</label>
                    <div class="relative">
                        <input type="password" name="password" id="resetPassword" required minlength="6"
                               placeholder="••••••••"
                               class="w-full text-sm border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white rounded-2xl px-4 py-3 pr-11 text-[#01003A]" dir="ltr" style="text-align: left;">
                        <button type="button" onclick="togglePasswordVisibility('resetPassword', 'resetPassToggleIcon')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#51627A] hover:text-[#39176E] transition cursor-pointer"
                                title="إظهار / إخفاء كلمة المرور">
                            <i id="resetPassToggleIcon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="resetPasswordConfirm" class="block text-xs font-bold text-[#01003A] mb-1.5">تأكيد كلمة المرور</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="resetPasswordConfirm" required minlength="6"
                               placeholder="••••••••"
                               class="w-full text-sm border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white rounded-2xl px-4 py-3 pr-11 text-[#01003A]" dir="ltr" style="text-align: left;">
                        <button type="button" onclick="togglePasswordVisibility('resetPasswordConfirm', 'resetPassConfirmToggleIcon')"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#51627A] hover:text-[#39176E] transition cursor-pointer"
                                title="إظهار / إخفاء كلمة المرور">
                            <i id="resetPassConfirmToggleIcon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-[#FD6903] hover:bg-[#E55D00] text-white font-bold text-sm py-3.5 rounded-full shadow-[0_14px_28px_-10px_rgba(253,105,3,0.55)] transition">
                    حفظ كلمة المرور الجديدة
                </button>
            </form>
        </div>
    </main>

    <footer class="text-center text-xs text-[#64748B] pb-2">
        <a href="{{ route('login') }}" class="hover:text-[#01003A] transition">&larr; تسجيل الدخول</a>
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
