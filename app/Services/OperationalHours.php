<?php

namespace App\Services;

use App\Models\Setting;

class OperationalHours
{
    /**
     * Parse setting "08.00 - 20.00 WIB" → [openMinutes, closeMinutes] atau null.
     *
     * @return array{open: int, close: int}|null
     */
    public static function parse(?string $value = null): ?array
    {
        $value = $value ?? Setting::get('operational_hours', '');

        if (! preg_match('/(\d{1,2})[.:](\d{2})\s*-\s*(\d{1,2})[.:](\d{2})/', $value, $m)) {
            return null;
        }

        return [
            'open' => ((int) $m[1]) * 60 + (int) $m[2],
            'close' => ((int) $m[3]) * 60 + (int) $m[4],
        ];
    }

    public static function isOpenNow(?string $value = null): bool
    {
        $hours = self::parse($value);

        if (! $hours) {
            return true;
        }

        $now = ((int) now()->format('H')) * 60 + (int) now()->format('i');

        if ($hours['close'] >= $hours['open']) {
            return $now >= $hours['open'] && $now <= $hours['close'];
        }

        // Lewat tengah malam (mis. 20.00 - 02.00)
        return $now >= $hours['open'] || $now <= $hours['close'];
    }

    public static function assertOpen(): void
    {
        if (! self::isOpenNow()) {
            abort(503, 'Basecamp sedang tutup sesuai jam operasional '.Setting::get('operational_hours', '').'. Silakan kembali pada jam operasional.');
        }
    }
}
