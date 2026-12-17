<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    public function getFormattedAppointmentAttribute(): ?string
    {
        if (!$this->appointment_date) return null;
        $dateStr = $this->appointment_date->format('Y-m-d');
        return $this->appointment_time ? "{$dateStr} ({$this->appointment_time})" : $dateStr;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status ?? 'new') {
            'new' => 'جديد',
            'contacted' => 'تم التواصل',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغي',
            default => (string) ($this->status ?? 'جديد'),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status ?? 'new') {
            'new' => 'bg-[#e0f2fe] text-[#0369a1] border-[#bae6fd]',
            'contacted' => 'bg-[#fffbeb] text-[#92400e] border-[#fde68a]',
            'completed' => 'bg-[#dcfae5] text-[#04250e] border-[#a7f3d0]',
            'cancelled' => 'bg-[#ffedea] text-[#831c1e] border-[#f5c2ba]',
            default => 'bg-[#f0f4f8] text-[#103040] border-[#e2e8f0]',
        };
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Clean phone number for WhatsApp link
     */
    public function getCleanPhoneAttribute(): string
    {
        return preg_replace('/[^0-9]/', '', $this->phone);
    }

    /**
     * Direct WhatsApp Link with pre-filled greeting
     */
    public function getWhatsappUrlAttribute(): string
    {
        $num = $this->clean_phone;
        $businessName = $this->site ? $this->site->business_name : 'فريق العمل';
        $message = urlencode("مرحباً أستاذ {$this->name}، بخصوص طلبك المسجل عبر موقع {$businessName}...");
        return "https://wa.me/{$num}?text={$message}";
    }
}
