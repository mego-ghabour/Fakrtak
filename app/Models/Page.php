<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_published' => 'boolean',
        'show_in_nav' => 'boolean',
        'show_in_footer' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('platform_sitemap_xml');
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('platform_sitemap_xml');
        });
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Effective SEO Meta Title for the page
     */
    public function getEffectiveMetaTitleAttribute(): string
    {
        if (!empty($this->meta_title)) {
            return $this->meta_title;
        }

        return $this->title . ($this->site ? ' | ' . $this->site->business_name : '');
    }

    /**
     * Effective SEO Meta Description for the page
     */
    public function getEffectiveMetaDescriptionAttribute(): string
    {
        if (!empty($this->meta_description)) {
            return $this->meta_description;
        }

        $plain = trim(strip_tags(preg_replace('/\s+/', ' ', (string) $this->content)));
        return Str::limit($plain, 155);
    }

    /**
     * Get direct URL to page
     */
    public function getUrlAttribute(): string
    {
        if (!empty($this->site->custom_domain) || config('app.tenant_url_mode', 'path') === 'subdomain') {
            return rtrim($this->site->public_url, '/') . '/p/' . $this->slug;
        }

        return url("/site/{$this->site->slug}/p/{$this->slug}");
    }
}
