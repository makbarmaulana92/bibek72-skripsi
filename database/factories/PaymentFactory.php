<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Payment>
     */
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'cashier_id' => User::factory()->state(['role' => UserRole::Kasir]),
            'payment_method' => fake()->randomElement(PaymentMethod::cases()),
            'amount_paid' => 50000,
            'change_amount' => 0,
            'payment_status' => PaymentStatus::Paid,
            'paid_at' => now(),
        ];
    }
}
