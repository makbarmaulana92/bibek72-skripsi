<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Penyimpanan pengaturan sederhana berbentuk pasangan kunci-nilai.
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /** Kunci gambar QRIS statis milik restoran. */
    public const QRIS_IMAGE = 'qris_image_path';

    /** Kunci nama merchant yang tertera pada QRIS. */
    public const QRIS_MERCHANT = 'qris_merchant_name';

    /** Jam buka restoran, format HH:MM. */
    public const OPEN_TIME = 'open_time';

    /** Jam tutup restoran, format HH:MM. */
    public const CLOSE_TIME = 'close_time';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Ambil satu nilai pengaturan.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        return static::find($key)?->value ?? $default;
    }

    /**
     * Simpan satu nilai pengaturan.
     */
    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Apakah QRIS restoran sudah diunggah dan siap dipakai pelanggan.
     */
    public static function qrisReady(): bool
    {
        return filled(static::get(self::QRIS_IMAGE));
    }

    /**
     * Apakah restoran sedang buka.
     *
     * Jika jam operasional belum diisi, restoran dianggap selalu buka supaya
     * perilaku lama tidak berubah. Jam tutup yang lebih kecil dari jam buka
     * berarti jadwal melewati tengah malam, misalnya 17:00 sampai 02:00.
     */
    public static function isOpenNow(): bool
    {
        $open = static::get(self::OPEN_TIME);
        $close = static::get(self::CLOSE_TIME);

        if (blank($open) || blank($close)) {
            return true;
        }

        $now = now()->format('H:i');

        return $open <= $close
            ? ($now >= $open && $now < $close)
            : ($now >= $open || $now < $close);
    }

    /**
     * Teks jam operasional untuk ditampilkan ke pelanggan, kosong bila belum diatur.
     */
    public static function operatingHoursLabel(): string
    {
        $open = static::get(self::OPEN_TIME);
        $close = static::get(self::CLOSE_TIME);

        return blank($open) || blank($close) ? '' : "{$open} - {$close}";
    }
}
