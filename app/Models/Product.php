<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'name',
        'category',
        'price',
        'sale_price',
        'badge',
        'description',
        'image',
        'is_available',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'float',
        'sale_price' => 'float',
        'is_available' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Effective price (sale price if exists, otherwise normal price)
     */
    public function getEffectivePriceAttribute(): float
    {
        return (!empty($this->sale_price) && $this->sale_price > 0 && $this->sale_price < $this->price)
            ? (float) $this->sale_price
            : (float) $this->price;
    }

    /**
     * Check if product has discount
     */
    public function getHasDiscountAttribute(): bool
    {
        return !empty($this->sale_price) && $this->sale_price > 0 && $this->sale_price < $this->price;
    }

    /**
     * Discount percentage
     */
    public function getDiscountPercentageAttribute(): int
    {
        if (!$this->has_discount || $this->price <= 0) {
            return 0;
        }

        return (int) round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    /**
     * Effective display currency from parent site (defaults to ر.س)
     */
    public function getCurrencyAttribute(): string
    {
        $currency = $this->site?->effective_commerce['currency'] ?? null;
        return !empty($currency) ? (string) $currency : 'ر.س';
    }

    /**
     * Formatted prices
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0) . ' ' . $this->currency;
    }

    public function getFormattedSalePriceAttribute(): string
    {
        return number_format((float) $this->sale_price, 0) . ' ' . $this->currency;
    }

    public function getFormattedEffectivePriceAttribute(): string
    {
        return number_format($this->effective_price, 0) . ' ' . $this->currency;
    }

    /**
     * Image URL with fallback
     */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            if (str_starts_with($this->image, 'images/')) {
                return asset($this->image);
            }
            return asset('storage/' . $this->image);
        }

        // Beautiful placeholder
        return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80';
    }

    /**
     * WhatsApp Direct Order URL
     */
    public function getWhatsappOrderUrlAttribute(): string
    {
        $phone = $this->site ? $this->site->clean_whatsapp : null;
        if (empty($phone)) {
            $phone = $this->site ? $this->site->clean_phone : '';
        }

        $business = $this->site ? $this->site->business_name : 'متجركم';
        $siteUrl = $this->site ? $this->site->public_url : '';

        $message = "مرحباً ({$business})، أود الاستفسار والطلب للمنتج التالي:\n"
            . "📦 *اسم المنتج:* {$this->name}\n"
            . "💰 *السعر:* " . $this->formatted_effective_price . "\n";

        if ($this->has_discount) {
            $message .= "🏷️ *خصم:* " . $this->discount_percentage . "%\n";
        }

        if (!empty($siteUrl)) {
            $message .= "🌐 *رابط المتجر:* {$siteUrl}\n";
        }

        $message .= "يرجى تزويدي بطريقة الدفع وتفاصيل التوصيل.";

        return 'https://api.whatsapp.com/send?phone=' . urlencode($phone) . '&text=' . urlencode($message);
    }
}
