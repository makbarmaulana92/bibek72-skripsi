<?php

namespace App\Enums;

enum OrderStatus: string
{
    case MenungguPembayaran = 'menunggu_pembayaran';
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case AntreanDapur = 'antrean_dapur';
    case Dimasak = 'dimasak';
    case SiapSaji = 'siap_saji';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    /**
     * Get human readable label in Indonesian.
     */
    public function label(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'Menunggu Pembayaran',
            self::MenungguVerifikasi => 'Menunggu Verifikasi',
            self::AntreanDapur => 'Antrean Dapur',
            self::Dimasak => 'Sedang Dimasak',
            self::SiapSaji => 'Siap Disajikan',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /**
     * Get description for customer status tracking.
     */
    public function description(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'Pesanan diterima. Silakan lakukan pembayaran.',
            self::MenungguVerifikasi => 'Pembayaran QRIS Anda sedang diperiksa kasir. Mohon tunggu sebentar.',
            self::AntreanDapur => 'Pembayaran terkonfirmasi. Pesanan masuk ke antrean dapur.',
            self::Dimasak => 'Koki sedang memasak pesanan Anda di dapur.',
            self::SiapSaji => 'Pesanan telah siap dan akan segera diantarkan ke meja Anda.',
            self::Selesai => 'Pesanan telah selesai dinikmati. Terima kasih atas kunjungan Anda.',
            self::Dibatalkan => 'Pesanan telah dibatalkan.',
        };
    }

    /**
     * Get progress step index (1-5) for visual progress bar.
     */
    public function stepIndex(): int
    {
        return match ($this) {
            self::MenungguPembayaran => 1,
            self::MenungguVerifikasi => 1,
            self::AntreanDapur => 2,
            self::Dimasak => 3,
            self::SiapSaji => 4,
            self::Selesai => 5,
            self::Dibatalkan => 0,
        };
    }
}
