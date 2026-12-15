<?php

namespace App\Support;

class ResponsiveImage
{
    /**
     * Return a resized Unsplash URL for images.unsplash.com URLs,
     * otherwise return the URL unchanged.
     */
    public static function url(?string $url, int $width, int $quality = 70): string
    {
        if (empty($url) || ! str_contains($url, 'images.unsplash.com')) {
            return $url ?? '';
        }

        $base = strtok($url, '?');

        return $base.'?auto=format&fit=crop&w='.$width.'&q='.$quality;
    }

    /**
     * Build a srcset string for the given widths (Unsplash URLs only).
     */
    public static function srcset(?string $url, array $widths, int $quality = 70): string
    {
        if (empty($url) || ! str_contains($url, 'images.unsplash.com')) {
            return '';
        }

        $parts = [];
        foreach ($widths as $width) {
            $parts[] = self::url($url, (int) $width, $quality).' '.(int) $width.'w';
        }

        return implode(', ', $parts);
    }
}
