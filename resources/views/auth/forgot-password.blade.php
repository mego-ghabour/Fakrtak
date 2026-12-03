<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استعادة كلمة المرور - منصة فكرتي WaaS</title>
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
            <h1 class="text-2xl font-black text-slate-900">استعادة كلمة المرور</h1>
            <p class="text-xs text-slate-500">أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور</p>
        </div>

        @if(session('status'))
            <div class="bg-white border border-emerald-300 text-emerald-900 text-xs px-4 py-3 rounded-xl font-bold text-center">
                {{ session('status') }}
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="bg-white border border-rose-300 text-rose-900 text-xs px-4 py-3 rounded-xl font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-2xl p-8 border border-slate-200 space-y-6">
            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">البريد الإلكتروني</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="name@business.sa"
                           class="w-full text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-slate-600 focus:outline-none dir-ltr text-left">
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm py-3 rounded-xl transition">
                    إرسال رابط الاستعادة
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                تذكرت كلمة المرور؟
                <a href="{{ route('login') }}" class="font-bold text-slate-900 hover:underline">العودة لتسجيل الدخول &larr;</a>
            </div>
        </div>
    </div>
</body>
</html>
