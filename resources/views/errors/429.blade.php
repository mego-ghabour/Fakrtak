<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تمهل لحظة | {{ config('app.name', 'منصة رفاق') }}</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, 'Segoe UI', Tahoma, Arial, sans-serif;
            background: #f6f9ff;
            color: #01003a;
        }
        .card {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border: 1px solid #e4eef0;
            border-radius: 24px;
            padding: 36px 28px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(1, 0, 58, 0.08);
        }
        .badge {
            display: inline-block;
            background: #efe4ff;
            color: #39176e;
            font-weight: 700;
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 16px;
        }
        h1 {
            margin: 0 0 12px;
            font-size: 24px;
            font-weight: 800;
        }
        p {
            margin: 0 0 24px;
            font-size: 15px;
            line-height: 1.8;
            color: #475569;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #fd6903;
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 12px 28px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover { background: #e55d00; }
        .home-link {
            display: block;
            margin-top: 14px;
            color: #39176e;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">حماية معدل الطلبات (429)</span>
        <h1>طلبات كثيرة خلال وقت قصير</h1>
        <p>
            تم إيقاف الطلب مؤقتاً للحفاظ على استقرار الخدمة.
            انتظر <strong id="retrySec">30</strong> ثانية ثم أعد المحاولة.
        </p>
        <button type="button" class="btn" onclick="window.location.reload()">إعادة المحاولة الآن</button>
        <a href="{{ url('/') }}" class="home-link">العودة إلى الصفحة الرئيسية</a>
    </div>
    <script>
        (function () {
            var el = document.getElementById('retrySec');
            var left = 30;
            var timer = setInterval(function () {
                left -= 1;
                if (left <= 0) {
                    clearInterval(timer);
                    el.textContent = '0';
                    return;
                }
                el.textContent = String(left);
            }, 1000);
        })();
    </script>
</body>
</html>
