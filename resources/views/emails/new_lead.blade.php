<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>طلب جديد</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px; color: #1e293b; direction: rtl; text-align: right;">
    <div style="max-width: 580px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
        
        <!-- Header -->
        <div style="background-color: #0f172a; padding: 24px 32px; color: #ffffff;">
            <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; font-weight: bold;">منصة فكرتي &bull; إشعار فوري</div>
            <h1 style="font-size: 20px; font-weight: bold; margin: 6px 0 0 0; color: #ffffff;">طلب عميل جديد لموقعك!</h1>
            <p style="font-size: 13px; color: #cbd5e1; margin: 4px 0 0 0;">{{ $site->business_name }}</p>
        </div>

        <!-- Body -->
        <div style="padding: 32px;">
            <p style="font-size: 14px; line-height: 1.6; margin-top: 0; color: #334155;">
                مرحباً بك، قام عميل جديد بتقديم طلب عبر موقعك الإلكتروني. إليك كامل التفاصيل للتواصل الفوري معه:
            </p>

            <!-- Lead Details Card -->
            <table style="width: 100%; border-collapse: collapse; margin: 20px 0; background: #f8fafc; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
                <tr>
                    <td style="padding: 12px 16px; font-size: 13px; font-weight: bold; color: #64748b; width: 35%; border-bottom: 1px solid #e2e8f0;">اسم العميل:</td>
                    <td style="padding: 12px 16px; font-size: 14px; font-weight: bold; color: #0f172a; border-bottom: 1px solid #e2e8f0;">{{ $lead->name }}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 16px; font-size: 13px; font-weight: bold; color: #64748b; border-bottom: 1px solid #e2e8f0;">رقم الهاتف:</td>
                    <td style="padding: 12px 16px; font-size: 14px; font-weight: bold; color: #0284c7; direction: ltr; text-align: right; border-bottom: 1px solid #e2e8f0;">
                        <a href="tel:{{ $lead->phone }}" style="color: #0284c7; text-decoration: none;">{{ $lead->phone }}</a>
                    </td>
                </tr>
                @if($lead->email)
                <tr>
                    <td style="padding: 12px 16px; font-size: 13px; font-weight: bold; color: #64748b; border-bottom: 1px solid #e2e8f0;">البريد الإلكتروني:</td>
                    <td style="padding: 12px 16px; font-size: 13px; color: #334155; border-bottom: 1px solid #e2e8f0;">{{ $lead->email }}</td>
                </tr>
                @endif
                @if($lead->service)
                <tr>
                    <td style="padding: 12px 16px; font-size: 13px; font-weight: bold; color: #64748b; border-bottom: 1px solid #e2e8f0;">الخدمة / الطلب:</td>
                    <td style="padding: 12px 16px; font-size: 13px; font-weight: bold; color: #0f172a; border-bottom: 1px solid #e2e8f0;">{{ $lead->service }}</td>
                </tr>
                @endif
                @if($lead->formatted_appointment)
                <tr>
                    <td style="padding: 12px 16px; font-size: 13px; font-weight: bold; color: #b45309; background: #fffbeb; border-bottom: 1px solid #e2e8f0;">موعد الحجز المطلوب:</td>
                    <td style="padding: 12px 16px; font-size: 14px; font-weight: bold; color: #b45309; background: #fffbeb; border-bottom: 1px solid #e2e8f0;">{{ $lead->formatted_appointment }}</td>
                </tr>
                @endif
                @if($lead->message)
                <tr>
                    <td style="padding: 12px 16px; font-size: 13px; font-weight: bold; color: #64748b; vertical-align: top;">ملاحظات / الرسالة:</td>
                    <td style="padding: 12px 16px; font-size: 13px; color: #334155; line-height: 1.5;">{{ $lead->message }}</td>
                </tr>
                @endif
            </table>

            <!-- Quick Action Buttons -->
            <div style="margin: 28px 0 12px 0; text-align: center;">
                @if($lead->whatsapp_url)
                <a href="{{ $lead->whatsapp_url }}" target="_blank" style="display: inline-block; background-color: #10b981; color: #ffffff; font-weight: bold; font-size: 14px; padding: 12px 24px; border-radius: 10px; text-decoration: none; margin: 4px;">
                    💬 محادثة العميل عبر واتساب
                </a>
                @endif
                <a href="{{ url('/dashboard') }}" target="_blank" style="display: inline-block; background-color: #0f172a; color: #ffffff; font-weight: bold; font-size: 14px; padding: 12px 24px; border-radius: 10px; text-decoration: none; margin: 4px;">
                    📊 فتح لوحة التحكم
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div style="background: #f1f5f9; padding: 16px 32px; font-size: 11px; color: #64748b; text-align: center; border-top: 1px solid #e2e8f0;">
            تم إرسال هذا الإشعار تلقائياً لأنك المالك المسجل لموقع <strong>{{ $site->business_name }}</strong> عبر منصة فكرتي WaaS.
        </div>
    </div>
</body>
</html>
