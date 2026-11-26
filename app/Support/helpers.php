<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

if (! function_exists('money')) {
    /**
     * Format an amount using the configured currency (Tunisian dinar):
     * 1 250,000 TND — three decimals because the dinar is split into millimes.
     */
    function money(float|int|string|null $amount, bool $withSymbol = true): string
    {
        $currency = config('carrent.currency');

        $formatted = number_format(
            (float) $amount,
            (int) ($currency['decimals'] ?? 3),
            $currency['decimal_separator'] ?? ',',
            $currency['thousands_separator'] ?? ' ',
        );

        return $withSymbol ? $formatted.' '.($currency['symbol'] ?? 'TND') : $formatted;
    }
}

if (! function_exists('currency_code')) {
    function currency_code(): string
    {
        return (string) (config('carrent.currency.code') ?? 'TND');
    }
}

if (! function_exists('media_url')) {
    /**
     * Resolve a stored media path (local path or absolute URL) to a public URL.
     */
    function media_url(?string $path, ?string $fallback = null): string
    {
        if (blank($path)) {
            return $fallback ?? asset('images/placeholder-car.svg');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, ['images/', 'storage/', 'uploads/'])) {
            return asset($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('french_date')) {
    /**
     * Human readable French date, e.g. "09 nov. 2026".
     */
    function french_date(?Carbon $date, string $format = 'd M Y'): string
    {
        if (! $date) {
            return '—';
        }

        return $date->locale('fr')->isoFormat($format === 'd M Y' ? 'DD MMM YYYY' : $format);
    }
}

if (! function_exists('initials')) {
    /**
     * Two-letter initials used by avatar circles.
     */
    function initials(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];

        $letters = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => Str::upper(Str::substr($part, 0, 1)))
            ->implode('');

        return $letters !== '' ? $letters : '?';
    }
}
