<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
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
