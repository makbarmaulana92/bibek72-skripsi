<?php

namespace Database\Factories;

use App\Enums\OrderLockStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\OrderLock;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderLock>
 */
class OrderLockFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<OrderLock>
     */
    protected $model = OrderLock::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'user_id' => User::factory()->state(['role' => UserRole::Dapur]),
            'locked_at' => now(),
            'status' => OrderLockStatus::Locked,
        ];
    }
}
