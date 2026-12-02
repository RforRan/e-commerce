<?php

namespace App\Models\Concerns;

trait FormatsRupiah
{
    public static function formatRupiah(float|int|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
