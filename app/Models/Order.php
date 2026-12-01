<?php

namespace App\Models;

use App\Enums\OrderLockStatus;
use App\Enums\OrderStatus;
use App\Enums\TableStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['order_code', 'table_id', 'customer_name', 'status', 'total_amount', 'notes'])]
class Order extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'total_amount' => 'integer',
        ];
    }

    /**
     * Get the restaurant table where this order was placed.
     */
    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    /**
     * Get the items included in this order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the payment record for this order.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get all lock logs for this order.
     */
    public function locks(): HasMany
    {
        return $this->hasMany(OrderLock::class);
    }

    /**
     * Get the current active lock for this order.
     */
    public function activeLock(): HasOne
    {
        return $this->hasOne(OrderLock::class)
            ->where('status', OrderLockStatus::Locked)
            ->latestOfMany();
    }

    /**
     * Check if the order is currently locked by any kitchen staff.
     */
    public function isLocked(): bool
    {
        return $this->activeLock !== null;
    }

    /**
     * Check if the order is locked by a specific user.
     */
    public function isLockedBy(?User $user): bool
    {
        if (! $user || ! $this->activeLock) {
            return false;
        }

        return $this->activeLock->user_id === $user->id;
    }

    /**
     * Status pesanan yang masih menahan meja.
     *
     * @return array<int, OrderStatus>
     */
    public static function activeStatuses(): array
    {
        return [
            OrderStatus::MenungguPembayaran,
            OrderStatus::AntreanDapur,
            OrderStatus::Dimasak,
            OrderStatus::SiapSaji,
        ];
    }

    /**
     * Kembalikan meja ke status tersedia bila tidak ada lagi pesanan aktif di meja itu.
     */
    public function releaseTableIfIdle(): void
    {
        // Catatan: $this->table di dalam kelas model menunjuk ke properti bawaan
        // Eloquent (nama tabel database), bukan relasi. Jadi relasinya dipanggil eksplisit.
        $table = $this->table()->first();

        if (! $table) {
            return;
        }

        $stillBusy = static::where('table_id', $table->id)
            ->where('id', '!=', $this->id)
            ->whereIn('status', static::activeStatuses())
            ->exists();

        if (! $stillBusy) {
            $table->update(['status' => TableStatus::Tersedia]);
        }
    }

    /**
     * Get formatted total amount in Indonesian Rupiah.
     */
    public function getFormattedTotalAttribute(): string
    {
        return 'Rp '.number_format($this->total_amount, 0, ',', '.');
    }
}
