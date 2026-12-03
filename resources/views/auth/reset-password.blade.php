<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعيين كلمة مرور جديدة - منصة فكرتي WaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full space-y-6">
        <div class="text-center space-y-2">
            <a href="/" class="inline-flex items-center gap-2 mb-2">
                <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center text-xl font-black">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
            </a>
            <h1 class="text-2xl font-black text-slate-900">تعيين كلمة مرور جديدة</h1>
            <p class="text-xs text-slate-500">أدخل كلمة المرور الجديدة لحسابك</p>
        </div>

        @if(isset($errors) && $errors->any())
            <div class="bg-white border border-rose-300 text-rose-900 text-xs px-4 py-3 rounded-xl font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-2xl p-8 border border-slate-200 space-y-6">
            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">البريد الإلكتروني</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required
                           class="w-full text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">كلمة المرور الجديدة</label>
                    <div class="relative">
                        <input type="password" name="password" id="resetPassword" required
                               placeholder="••••••••"
                               class="w-full text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 pr-10 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                        <button type="button" onclick="togglePasswordVisibility('resetPassword', 'resetPassToggleIcon')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition focus:outline-none cursor-pointer"
                                title="إظهار / إخفاء كلمة المرور">
                            <i id="resetPassToggleIcon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">تأكيد كلمة المرور</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="resetPasswordConfirm" required
                               placeholder="••••••••"
                               class="w-full text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 pr-10 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                        <button type="button" onclick="togglePasswordVisibility('resetPasswordConfirm', 'resetPassConfirmToggleIcon')" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition focus:outline-none cursor-pointer"
                                title="إظهار / إخفاء كلمة المرور">
                            <i id="resetPassConfirmToggleIcon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm py-3 rounded-xl transition">
                    حفظ كلمة المرور الجديدة
                </button>
            </form>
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
