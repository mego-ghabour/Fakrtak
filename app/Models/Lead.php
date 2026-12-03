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
