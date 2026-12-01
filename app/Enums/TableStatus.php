<?php

namespace App\Enums;

enum TableStatus: string
{
    case Tersedia = 'tersedia';
    case Terisi = 'terisi';

    /**
     * Get human readable label for the table status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Tersedia => 'Tersedia',
            self::Terisi => 'Terisi',
        };
    }
}
