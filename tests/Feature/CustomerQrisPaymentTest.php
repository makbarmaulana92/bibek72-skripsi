<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerQrisPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cashier = User::factory()->create([
            'name' => 'Kasir Maya',
            'role' => UserRole::Kasir,
        ]);
    }

    private function enableQris(): void
    {
        Setting::put(Setting::QRIS_IMAGE, 'qris/qris-bibek72.png');
        Setting::put(Setting::QRIS_MERCHANT, 'Bibek72 Digital Dining');
    }

    public function test_status_page_offers_qris_payment_when_restaurant_has_configured_it(): void
    {
        $this->enableQris();
        $order = Order::factory()->create(['status' => OrderStatus::MenungguPembayaran]);

        $response = $this->get(route('customer.order.status', $order->order_code));

        $response->assertStatus(200);
        $response->assertSee('Bibek72 Digital Dining');
        $response->assertSee('Saya Sudah Bayar');
    }

    public function test_status_page_tells_customer_to_pay_at_cashier_when_qris_is_not_configured(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::MenungguPembayaran]);

        $response = $this->get(route('customer.order.status', $order->order_code));

        $response->assertStatus(200);
        $response->assertDontSee('Saya Sudah Bayar');
    }

    public function test_customer_can_claim_a_qris_payment(): void
    {
        $this->enableQris();
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => 64000,
        ]);

        $this->post(route('customer.order.qris.claim', $order->order_code));

        $order->refresh();
        $this->assertSame(OrderStatus::MenungguVerifikasi, $order->status);

        $payment = $order->payment;
        $this->assertNotNull($payment);
        $this->assertSame(PaymentMethod::Qris, $payment->payment_method);
        $this->assertSame(PaymentStatus::Pending, $payment->payment_status);
        $this->assertSame(64000, $payment->amount_paid);
        $this->assertNull($payment->cashier_id);
        $this->assertNull($payment->paid_at);
    }

    public function test_customer_cannot_claim_payment_when_qris_is_not_configured(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::MenungguPembayaran]);

        $this->post(route('customer.order.qris.claim', $order->order_code));

        $this->assertSame(OrderStatus::MenungguPembayaran, $order->fresh()->status);
        $this->assertNull($order->fresh()->payment);
    }

    public function test_customer_cannot_claim_payment_twice(): void
    {
        $this->enableQris();
        $order = Order::factory()->create(['status' => OrderStatus::MenungguVerifikasi]);

        $this->post(route('customer.order.qris.claim', $order->order_code));

        $this->assertSame(0, Payment::where('order_id', $order->id)->count());
    }

    public function test_cashier_verifies_a_claimed_qris_payment(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguVerifikasi,
            'total_amount' => 64000,
        ]);
        Payment::factory()->create([
            'order_id' => $order->id,
            'cashier_id' => null,
            'payment_method' => PaymentMethod::Qris,
            'payment_status' => PaymentStatus::Pending,
            'amount_paid' => 64000,
            'change_amount' => 0,
            'paid_at' => null,
        ]);

        $this->actingAs($this->cashier)
            ->post(route('kasir.orders.verify', $order));

        $order->refresh();
        $payment = $order->payment()->first();

        $this->assertSame(OrderStatus::AntreanDapur, $order->status);
        $this->assertSame(PaymentStatus::Paid, $payment->payment_status);
        $this->assertSame($this->cashier->id, $payment->cashier_id);
        $this->assertNotNull($payment->paid_at);
    }

    public function test_cashier_rejects_a_claimed_qris_payment(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::MenungguVerifikasi]);
        Payment::factory()->create([
            'order_id' => $order->id,
            'cashier_id' => null,
            'payment_method' => PaymentMethod::Qris,
            'payment_status' => PaymentStatus::Pending,
            'paid_at' => null,
        ]);

        $this->actingAs($this->cashier)
            ->post(route('kasir.orders.reject', $order));

        $order->refresh();

        $this->assertSame(OrderStatus::MenungguPembayaran, $order->status);
        $this->assertSame(PaymentStatus::Failed, $order->payment()->first()->payment_status);
    }

    public function test_cashier_cannot_verify_an_order_that_was_never_claimed(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::MenungguPembayaran]);

        $this->actingAs($this->cashier)
            ->post(route('kasir.orders.verify', $order));

        $this->assertSame(OrderStatus::MenungguPembayaran, $order->fresh()->status);
    }

    public function test_admin_can_upload_the_restaurant_qris_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'qris_merchant_name' => 'Bibek72 Digital Dining',
            'qris_image' => UploadedFile::fake()->image('qris.png'),
        ]);

        $this->assertSame('Bibek72 Digital Dining', Setting::get(Setting::QRIS_MERCHANT));
        $this->assertTrue(Setting::qrisReady());
        Storage::disk('public')->assertExists(Setting::get(Setting::QRIS_IMAGE));
    }
}
