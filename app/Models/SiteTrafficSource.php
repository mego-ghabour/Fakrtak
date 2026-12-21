<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class SiteTrafficSource extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'visits' => 'integer',
        'orders_count' => 'integer',
        'leads_count' => 'integer',
        'revenue' => 'float',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Detect normalized traffic source, medium, and campaign from an HTTP request.
     */
    public static function detectFromRequest(Request $request, ?string $requestHost = null): array
    {
        $rawSource = trim((string) $request->query('utm_source', ''));
        $rawMedium = trim((string) $request->query('utm_medium', ''));
        $rawCampaign = trim((string) $request->query('utm_campaign', ''));

        $source = '';
        $medium = $rawMedium !== '' ? mb_substr(strtolower($rawMedium), 0, 50) : null;
        $campaign = mb_substr($rawCampaign, 0, 80);
        $hasExplicitUtm = false;

        if ($rawSource !== '') {
            $source = self::normalizeSource($rawSource);
            $hasExplicitUtm = true;
            $medium ??= 'utm';
        } elseif ($request->filled('gclid') || $request->filled('gbraid') || $request->filled('wbraid')) {
            $source = 'google';
            $medium ??= 'cpc';
            $hasExplicitUtm = true;
        } elseif ($request->filled('fbclid')) {
            $source = 'facebook';
            $medium ??= 'paid';
            $hasExplicitUtm = true;
        } elseif ($request->filled('ttclid')) {
            $source = 'tiktok';
            $medium ??= 'paid';
            $hasExplicitUtm = true;
        } elseif ($request->filled('ScCid') || $request->filled('sccid')) {
            $source = 'snapchat';
            $medium ??= 'paid';
            $hasExplicitUtm = true;
        } else {
            $referer = trim((string) $request->headers->get('referer', ''));
            $refHost = $referer !== '' ? strtolower((string) (parse_url($referer, PHP_URL_HOST) ?? '')) : '';
            $refHost = preg_replace('/^www\./', '', $refHost);
            $selfHost = preg_replace('/^www\./', '', strtolower((string) ($requestHost ?: $request->getHost())));
            $mainDomain = preg_replace('/^www\./', '', strtolower((string) config('app.main_domain', 'fakrtak.com')));

            if ($refHost !== '' && $refHost !== $selfHost && !str_ends_with($refHost, '.' . $mainDomain) && $refHost !== $mainDomain) {
                $source = self::normalizeHost($refHost);
                $medium ??= 'referral';
            }
        }

        if ($source === '') {
            $source = 'direct';
            $medium ??= 'direct';
        }

        return [
            'source' => mb_substr($source, 0, 60),
            'medium' => $medium,
            'campaign' => $campaign,
            'has_explicit_utm' => $hasExplicitUtm,
        ];
    }

    public static function normalizeSource(string $raw): string
    {
        $clean = strtolower(trim($raw));
        $clean = preg_replace('/[^a-z0-9._-]+/', '', $clean) ?? '';

        return match (true) {
            in_array($clean, ['ig', 'insta', 'instagram'], true) => 'instagram',
            in_array($clean, ['fb', 'facebook', 'meta'], true) => 'facebook',
            in_array($clean, ['tt', 'tiktok'], true) => 'tiktok',
            in_array($clean, ['snap', 'snapchat'], true) => 'snapchat',
            in_array($clean, ['wa', 'whatsapp'], true) => 'whatsapp',
            in_array($clean, ['gads', 'google', 'adwords'], true) => 'google',
            in_array($clean, ['tw', 'x', 'twitter'], true) => 'twitter',
            in_array($clean, ['yt', 'youtube'], true) => 'youtube',
            $clean !== '' => mb_substr($clean, 0, 60),
            default => 'direct',
        };
    }

    public static function normalizeHost(string $host): string
    {
        return match (true) {
            str_contains($host, 'google.') => 'google',
            str_contains($host, 'instagram.com') => 'instagram',
            str_contains($host, 'tiktok.com') => 'tiktok',
            str_contains($host, 'snapchat.com') => 'snapchat',
            str_contains($host, 'facebook.com') || $host === 'fb.com' || $host === 'm.fb.com' => 'facebook',
            $host === 't.co' || str_contains($host, 'twitter.com') || $host === 'x.com' => 'twitter',
            str_contains($host, 'youtube.com') || $host === 'youtu.be' => 'youtube',
            str_contains($host, 'whatsapp.com') || $host === 'wa.me' => 'whatsapp',
            str_contains($host, 'bing.com') => 'bing',
            default => mb_substr($host, 0, 60),
        };
    }

    /**
     * Atomically record a visit, lead, order, or revenue event for a site + source + campaign.
     */
    public static function recordEvent(
        int $siteId,
        string $source = 'direct',
        string $campaign = '',
        string $metric = 'visits',
        float $revenue = 0.0,
        ?string $medium = null,
        ?string $date = null
    ): void {
        if (!in_array($metric, ['visits', 'orders_count', 'leads_count'], true)) {
            return;
        }

        $today = $date ?? now()->toDateString();
        $source = mb_substr(strtolower(trim($source)) ?: 'direct', 0, 60);
        $campaign = mb_substr(trim($campaign), 0, 80);
        $medium = $medium !== null ? mb_substr(strtolower(trim($medium)), 0, 50) : null;
        $safeRevenue = max(0.0, round($revenue, 2));

        $query = static::where('site_id', $siteId)
            ->where('date', $today)
            ->where('source', $source)
            ->where('campaign', $campaign);

        $updated = $query->increment($metric, 1, $safeRevenue > 0 ? ['revenue' => \Illuminate\Support\Facades\DB::raw('revenue + ' . $safeRevenue)] : []);

        if ($updated > 0) {
            return;
        }

        try {
            static::create([
                'site_id' => $siteId,
                'date' => $today,
                'source' => $source,
                'medium' => $medium,
                'campaign' => $campaign,
                'visits' => $metric === 'visits' ? 1 : 0,
                'orders_count' => $metric === 'orders_count' ? 1 : 0,
                'leads_count' => $metric === 'leads_count' ? 1 : 0,
                'revenue' => $safeRevenue,
            ]);
        } catch (QueryException) {
            $retry = static::where('site_id', $siteId)
                ->where('date', $today)
                ->where('source', $source)
                ->where('campaign', $campaign);
            $retry->increment($metric, 1, $safeRevenue > 0 ? ['revenue' => \Illuminate\Support\Facades\DB::raw('revenue + ' . $safeRevenue)] : []);
        }
    }

    /**
     * Visual presentation metadata (Arabic label, FA icon, brand color) per traffic source.
     */
    public static function sourceMeta(string $source): array
    {
        return match (strtolower($source)) {
            'google' => ['label' => 'جوجل (Google)', 'icon' => 'fa-brands fa-google', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200', 'bar' => '#2563EB'],
            'instagram' => ['label' => 'إنستغرام (Instagram)', 'icon' => 'fa-brands fa-instagram', 'badge' => 'bg-pink-50 text-pink-700 border-pink-200', 'bar' => '#DB2777'],
            'tiktok' => ['label' => 'تيك توك (TikTok)', 'icon' => 'fa-brands fa-tiktok', 'badge' => 'bg-slate-100 text-slate-900 border-slate-300', 'bar' => '#0F172A'],
            'snapchat' => ['label' => 'سناب شات (Snapchat)', 'icon' => 'fa-brands fa-snapchat', 'badge' => 'bg-amber-50 text-amber-800 border-amber-200', 'bar' => '#D97706'],
            'facebook' => ['label' => 'فيسبوك (Facebook)', 'icon' => 'fa-brands fa-facebook-f', 'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200', 'bar' => '#4F46E5'],
            'whatsapp' => ['label' => 'واتساب (WhatsApp)', 'icon' => 'fa-brands fa-whatsapp', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'bar' => '#059669'],
            'twitter' => ['label' => 'إكس / تويتر', 'icon' => 'fa-brands fa-x-twitter', 'badge' => 'bg-slate-100 text-slate-800 border-slate-200', 'bar' => '#334155'],
            'youtube' => ['label' => 'يوتيوب (YouTube)', 'icon' => 'fa-brands fa-youtube', 'badge' => 'bg-rose-50 text-rose-700 border-rose-200', 'bar' => '#DC2626'],
            'direct' => ['label' => 'دخول مباشر (Direct)', 'icon' => 'fa-solid fa-arrow-pointer', 'badge' => 'bg-[#EFE4FF] text-[#39176E] border-[#E2CEFF]', 'bar' => '#39176E'],
            default => ['label' => $source, 'icon' => 'fa-solid fa-globe', 'badge' => 'bg-slate-50 text-slate-700 border-slate-200', 'bar' => '#FD6903'],
        };
    }
}
