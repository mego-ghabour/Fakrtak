<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\QueryException;

class SiteDailyStat extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'views' => 'integer',
        'whatsapp_clicks' => 'integer',
        'leads_count' => 'integer',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Atomically increment a daily metric ('views', 'whatsapp_clicks', 'leads_count') for a site.
     */
    public static function record(int $siteId, string $metric, ?string $date = null): void
    {
        if (!in_array($metric, ['views', 'whatsapp_clicks', 'leads_count'], true)) {
            return;
        }

        $today = $date ?? now()->toDateString();

        $updated = static::where('site_id', $siteId)
            ->where('date', $today)
            ->increment($metric);

        if ($updated > 0) {
            return;
        }

        try {
            static::create([
                'site_id' => $siteId,
                'date' => $today,
                'views' => $metric === 'views' ? 1 : 0,
                'whatsapp_clicks' => $metric === 'whatsapp_clicks' ? 1 : 0,
                'leads_count' => $metric === 'leads_count' ? 1 : 0,
            ]);
        } catch (QueryException) {
            // Concurrent request inserted today's row first
            static::where('site_id', $siteId)
                ->where('date', $today)
                ->increment($metric);
        }
    }
}
