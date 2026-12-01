<?php

namespace App\Enums;

enum OrderLockStatus: string
{
    case Locked = 'locked';
    case Released = 'released';
    case Completed = 'completed';

    /**
     * Get human readable label in Indonesian.
     */
    public function label(): string
    {
        return match ($this) {
            self::Locked => 'Dikunci',
            self::Released => 'Dilepas',
            self::Completed => 'Selesai',
        };
    }
}
