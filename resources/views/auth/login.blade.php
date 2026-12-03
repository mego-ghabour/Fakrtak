<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - منصة فكرتي WaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; }
        ::selection { background-color: #0f172a; color: #ffffff; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 selection:bg-slate-900 selection:text-white">

    <div class="max-w-md w-full space-y-6">
        <!-- Brand Header -->
        <div class="text-center space-y-2">
            <a href="/" class="inline-flex items-center gap-2 mb-2">
                <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center text-xl font-black">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </a>
            <h1 class="text-2xl font-black text-slate-900">تسجيل الدخول إلى حسابك</h1>
            <p class="text-xs text-slate-500">أدخل بريدك الإلكتروني للدخول إلى لوحة إدارة موقعك التجاري</p>
        </div>

        @if(session('success'))
            <div class="bg-white border border-emerald-300 text-emerald-900 text-xs px-4 py-3 rounded-xl font-bold text-center">
                {{ session('success') }}
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="bg-white border border-rose-300 text-rose-900 text-xs px-4 py-3 rounded-xl font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Login Card -->
        <div class="bg-white rounded-2xl p-8 border border-slate-200 space-y-6">
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">البريد الإلكتروني</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="name@business.sa"
                           class="w-full text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-bold text-slate-700">كلمة المرور</label>
                        <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-slate-500 hover:text-slate-900 transition">
                            نسيت كلمة المرور؟
                        </a>
                    </div>
                    <div class="relative">
                        <input type="password" name="password" id="passwordInput" required
                               placeholder="••••••••"
                               class="w-full text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 pr-10 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                        <button type="button" onclick="togglePasswordVisibility('passwordInput', 'passwordToggleIcon')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition focus:outline-none cursor-pointer"
                                title="إظهار / إخفاء كلمة المرور"
                                aria-label="إظهار أو إخفاء كلمة المرور">
                            <i id="passwordToggleIcon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs text-slate-600">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-slate-900">
                        <span>تذكر دخولي</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm py-3 rounded-xl transition">
                    تسجيل الدخول
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                ليس لديك موقع بعد؟ 
                <a href="{{ route('register') }}" class="font-bold text-slate-900 hover:underline">
                    أنشئ موقع نشاطك في 5 دقائق &larr;
                </a>
            </div>
        </div>

        <div class="text-center text-xs text-slate-400">
            <a href="/" class="hover:text-slate-600 transition">&larr; العودة للصفحة الرئيسية للمنصة</a>
        </div>
    </div>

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
