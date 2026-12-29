<?php

namespace App\Services;

class LandingAsset
{
    /**
     * In-memory per-request cache of resolved data URIs for refak SVG assets.
     *
     * @var array<string, string>
     */
    protected static array $svgCache = [];

    /**
     * In-memory per-request cache of resolved URLs for raster refak assets.
     *
     * @var array<string, string>
     */
    protected static array $rasterCache = [];

    /**
     * Return an inline base64 SVG data URI for small local refak SVG files to avoid
     * firing hundreds of simultaneous HTTP requests on landing page load/reload,
     * and prefer optimized WebP siblings for raster images when available.
     */
    public static function refak(string $filename): string
    {
        $clean = ltrim(str_replace('\\', '/', $filename), '/');
        $relativePath = 'images/refak/' . $clean;

        if (str_contains($clean, '..')) {
            return asset($relativePath);
        }

        if (!str_ends_with(strtolower($clean), '.svg')) {
            if (isset(self::$rasterCache[$clean])) {
                return self::$rasterCache[$clean];
            }

            $webpRelative = preg_replace('/\.(png|jpe?g)$/i', '.webp', $relativePath);
            if ($webpRelative && $webpRelative !== $relativePath && is_file(public_path($webpRelative))) {
                return self::$rasterCache[$clean] = asset($webpRelative);
            }

            return self::$rasterCache[$clean] = asset($relativePath);
        }

        if (isset(self::$svgCache[$clean])) {
            return self::$svgCache[$clean];
        }

        $fullPath = public_path($relativePath);
        if (!is_file($fullPath)) {
            return asset($relativePath);
        }

        $contents = @file_get_contents($fullPath);
        if ($contents === false || $contents === '') {
            return asset($relativePath);
        }

        return self::$svgCache[$clean] = 'data:image/svg+xml;base64,' . base64_encode($contents);
    }

    /**
     * Shared map of theme keys to their optimized thumbnail URLs.
     *
     * @return array<string, string>
     */
    public static function themeThumbnails(): array
    {
        $files = [
            'restaurant' => '73e249da17418b02.png',
            'baantepa' => 'theme-baantepa.png',
            'realestate' => 'b136b5db8861bd3a.png',
            'law' => '25d517c096615cff.png',
            'medical' => '814794ee584cb2ae.png',
            'dental' => 'theme-dental.png',
            'basma' => 'theme-basma.png',
            'fitness' => '8404b64539861929.png',
            'beauty' => 'b1fc336921fb280c.png',
            'portfolio' => '01e3e4bfe29fb5b6.png',
            'tech' => '986a90fa13249b67.png',
            'services' => 'aad4fb12361b3b87.png',
            'madar' => 'theme-madar.png',
            'qafila' => 'theme-qafila.png',
            'ayar' => 'theme-ayar.png',
            'ters' => 'theme-ters.png',
            'corporate' => '4b8ac3c01ac73e54.png',
            'sajed' => '4a36db63f46585a4.png',
        ];

        return array_map(static fn (string $file): string => self::refak($file), $files);
    }
}
