<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استعادة كلمة المرور - منصة رفاق WaaS</title>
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
        <a href="{{ route('login') }}" class="text-xs font-bold text-[#39176E] bg-[#EFE4FF] hover:bg-[#e5d2ff] px-3.5 py-1.5 rounded-full transition">
            تسجيل الدخول
        </a>
    </header>

    <main class="max-w-md w-full mx-auto my-8 space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#01003A]">استعادة كلمة المرور</h1>
            <p class="text-xs sm:text-sm text-[#51627A]">أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور</p>
        </div>

        @if(session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs px-4 py-3 rounded-2xl font-bold text-center">
                {{ session('status') }}
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-900 text-xs px-4 py-3 rounded-2xl font-bold" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-[26px] p-6 sm:p-8 border border-[#E4EEF0] shadow-[0_20px_50px_-22px_rgba(1,0,58,0.16)] space-y-6">
            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="forgotEmail" class="block text-xs font-bold text-[#01003A] mb-1.5">البريد الإلكتروني</label>
                    <input id="forgotEmail" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="name@business.sa"
                           class="w-full text-sm border border-[#D4DFEC] bg-[#FAFBFD] focus:bg-white rounded-2xl px-4 py-3 text-[#01003A] transition" dir="ltr" style="text-align: left;">
                </div>

                <button type="submit" class="w-full bg-[#39176E] hover:bg-[#01003A] text-white font-bold text-sm py-3.5 rounded-full shadow-sm transition">
                    إرسال رابط الاستعادة
                </button>
            </form>

            <div class="pt-4 border-t border-[#EFF3F8] text-center text-xs text-[#51627A]">
                تذكرت كلمة المرور؟
                <a href="{{ route('login') }}" class="font-bold text-[#FD6903] hover:underline">العودة لتسجيل الدخول &larr;</a>
            </div>
        </div>
    </main>

    <footer class="text-center text-xs text-[#64748B] pb-2">
        <a href="{{ route('welcome') }}" class="hover:text-[#01003A] transition">&larr; الرئيسية</a>
    </footer>
</body>
</html>
