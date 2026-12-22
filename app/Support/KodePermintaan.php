<?php

namespace App\Support;

use App\Models\Permintaan;

class KodePermintaan
{
    public static function berikutnya(): string
    {
        $nomor = Permintaan::query()
            ->pluck('kode')
            ->map(fn (string $kode) => (int) substr($kode, 2))
            ->max() ?? 0;

        return 'RS'.str_pad((string) ($nomor + 1), 2, '0', STR_PAD_LEFT);
    }
}
