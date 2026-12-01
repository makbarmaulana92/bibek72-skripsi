<?php

namespace App\Models;

use App\Enums\OrderLockStatus;
use Database\Factories\OrderLockFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderLock extends Model
{
    /** @use HasFactory<OrderLockFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'user_id',
        'locked_at',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderLockStatus::class,
            'locked_at' => 'datetime',
        ];
    }

    /**
     * Get the order that is locked.
     *
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the kitchen staff user who holds this lock.
     *
     * @return BelongsTo<User, $this>
     */
    public function chef(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
