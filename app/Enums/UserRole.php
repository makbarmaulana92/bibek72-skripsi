<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Kasir = 'kasir';
    case Dapur = 'dapur';

    /**
     * Get label for user role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Kasir => 'Kasir',
            self::Dapur => 'Petugas Dapur',
        };
    }
}
