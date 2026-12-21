<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new' => 'طلب جديد',
        'confirmed' => 'تم التأكيد',
        'preparing' => 'قيد التجهيز',
        'delivered' => 'تم التسليم',
        'cancelled' => 'ملغي',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'float',
        'discount_amount' => 'float',
        'delivery_fee' => 'float',
        'total' => 'float',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status ?? 'new'] ?? (string) ($this->status ?? 'طلب جديد');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status ?? 'new') {
            'new' => 'bg-[#FFF0E5] text-[#B54708] border-[#FFD7BA]',
            'confirmed' => 'bg-[#EFE4FF] text-[#39176E] border-[#E2CEFF]',
            'preparing' => 'bg-[#E0F2FE] text-[#0369A1] border-[#BAE6FD]',
            'delivered' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function getItemsSummaryAttribute(): string
    {
        $items = is_array($this->items) ? $this->items : [];
        if (empty($items)) {
            return '-';
        }

        $parts = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            $name = trim((string) ($item['name'] ?? 'منتج'));
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $parts[] = "{$name} × {$qty}";
        }

        return implode('، ', $parts);
    }

    public function getCleanPhoneAttribute(): string
    {
        return preg_replace('/[^0-9]/', '', (string) ($this->customer_phone ?? ''));
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $num = $this->clean_phone;
        if ($num === '') {
            return null;
        }
        $businessName = $this->site ? $this->site->business_name : 'متجرنا';
        $customer = $this->customer_name ?: 'عميلنا الكريم';
        $msg = urlencode("مرحباً {$customer}، بخصوص طلبك رقم {$this->order_number} من {$businessName} بقيمة {$this->total} {$this->currency}.");
        return "https://wa.me/{$num}?text={$msg}";
    }
}
