<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>طلب سلة جديد {{ $order->order_number }}</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f6f9ff; margin: 0; padding: 24px; color: #01003a; direction: rtl; text-align: right;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e4eef0; overflow: hidden;">
        <div style="background-color: #39176e; padding: 24px 32px; color: #ffffff;">
            <div style="font-size: 11px; color: #efe4ff; font-weight: bold;">منصة رفاق &bull; طلب سلة ذكية</div>
            <h1 style="font-size: 20px; font-weight: bold; margin: 6px 0 0 0; color: #ffffff;">طلب جديد رقم {{ $order->order_number }}</h1>
            <p style="font-size: 13px; color: #e2ceff; margin: 4px 0 0 0;">{{ $site->business_name }}</p>
        </div>

        <div style="padding: 28px 32px;">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; background: #f6f9ff; border: 1px solid #e4eef0;">
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #51627a; width: 35%; border-bottom: 1px solid #e4eef0;">العميل:</td>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #01003a; border-bottom: 1px solid #e4eef0;">{{ $order->customer_name ?: 'عميل المتجر' }}</td>
                </tr>
                @if($order->customer_phone)
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #51627a; border-bottom: 1px solid #e4eef0;">رقم الجوال:</td>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #39176e; direction: ltr; text-align: right; border-bottom: 1px solid #e4eef0;">{{ $order->customer_phone }}</td>
                </tr>
                @endif
                @if($order->customer_address)
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #51627a; border-bottom: 1px solid #e4eef0;">العنوان:</td>
                    <td style="padding: 10px 14px; font-size: 13px; color: #01003a; border-bottom: 1px solid #e4eef0;">{{ $order->customer_address }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #51627a; border-bottom: 1px solid #e4eef0;">الأصناف:</td>
                    <td style="padding: 10px 14px; font-size: 13px; color: #01003a; border-bottom: 1px solid #e4eef0;">{{ $order->items_summary }}</td>
                </tr>
                @if($order->coupon_code)
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #047857; border-bottom: 1px solid #e4eef0;">كود الخصم ({{ $order->coupon_code }}):</td>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #047857; border-bottom: 1px solid #e4eef0;">-{{ number_format($order->discount_amount, 2) }} {{ $order->currency }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 10px 14px; font-size: 13px; font-weight: bold; color: #51627a; border-bottom: 1px solid #e4eef0;">التوصيل:</td>
                    <td style="padding: 10px 14px; font-size: 13px; color: #01003a; border-bottom: 1px solid #e4eef0;">{{ $order->delivery_fee > 0 ? number_format($order->delivery_fee, 2) . ' ' . $order->currency : 'مجاني' }}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 14px; font-size: 14px; font-weight: bold; color: #01003a;">الإجمالي النهائي:</td>
                    <td style="padding: 12px 14px; font-size: 16px; font-weight: bold; color: #fd6903;">{{ number_format($order->total, 2) }} {{ $order->currency }}</td>
                </tr>
            </table>

            <div style="text-align: center; margin-top: 20px;">
                @if($order->whatsapp_url)
                    <a href="{{ $order->whatsapp_url }}" target="_blank" style="display: inline-block; background-color: #10b981; color: #ffffff; font-weight: bold; font-size: 13px; padding: 11px 22px; border-radius: 10px; text-decoration: none; margin: 4px;">
                        التواصل مع العميل عبر واتساب
                    </a>
                @endif
                <a href="{{ url('/dashboard#orders') }}" target="_blank" style="display: inline-block; background-color: #39176e; color: #ffffff; font-weight: bold; font-size: 13px; padding: 11px 22px; border-radius: 10px; text-decoration: none; margin: 4px;">
                    إدارة الطلب في لوحة التحكم
                </a>
            </div>
        </div>

        <div style="background: #f1f5f9; padding: 14px 32px; font-size: 11px; color: #64748b; text-align: center; border-top: 1px solid #e2e8f0;">
            إشعار تلقائي لمتجر <strong>{{ $site->business_name }}</strong> عبر منصة رفاق.
        </div>
    </div>
</body>
</html>
