<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TableStatus;
use App\Enums\UserRole;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\RestaurantTable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashierPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cashier = User::factory()->create([
            'name' => 'Kasir Maya',
            'email' => 'kasir@resto.test',
            'role' => UserRole::Kasir,
        ]);
    }

    public function test_cashier_can_access_cashier_dashboard(): void
    {
        $order = Order::factory()->create([
            'customer_name' => 'Pelanggan Meja 1',
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => 45000,
        ]);

        $response = $this->actingAs($this->cashier)
            ->get(route('kasir.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Antrean Kasir');
        $response->assertSee($order->order_code);
        $response->assertSee('Pelanggan Meja 1');
        $response->assertSee('45.000');
    }

    public function test_unauthenticated_user_cannot_access_cashier_routes(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::MenungguPembayaran]);

        $this->get(route('kasir.dashboard'))->assertRedirect(route('login'));
        $this->get(route('kasir.orders.pay', $order))->assertRedirect(route('login'));
        $this->post(route('kasir.orders.pay.process', $order), [])->assertRedirect(route('login'));
        $this->get(route('kasir.rekap'))->assertRedirect(route('login'));
    }

    public function test_non_cashier_cannot_access_cashier_dashboard(): void
    {
        $dapurUser = User::factory()->create(['role' => UserRole::Dapur]);

        $response = $this->actingAs($dapurUser)
            ->get(route('kasir.dashboard'));

        $response->assertStatus(403);
    }

    public function test_cashier_can_view_payment_page_for_unpaid_order(): void
    {
        $table = RestaurantTable::factory()->create(['table_number' => 'Meja 03']);
        $order = Order::factory()->create([
            'table_id' => $table->id,
            'customer_name' => 'Ahmad Fauzi',
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => 60000,
        ]);

        $response = $this->actingAs($this->cashier)
            ->get(route('kasir.orders.pay', $order));

        $response->assertStatus(200);
        $response->assertSee($order->order_code);
        $response->assertSee('Meja 03');
        $response->assertSee('Ahmad Fauzi');
        $response->assertSee('60.000');
        $response->assertSee('Uang Tunai');
        $response->assertSee('QRIS');
        $response->assertSee('Kartu Debit');
    }

    public function test_cashier_cannot_view_payment_page_for_already_paid_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        $response = $this->actingAs($this->cashier)
            ->get(route('kasir.orders.pay', $order));

        $response->assertRedirect(route('kasir.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_cashier_cannot_process_payment_for_cooking_or_cancelled_order(): void
    {
        $cookingOrder = Order::factory()->create([
            'status' => OrderStatus::Dimasak,
            'total_amount' => 50000,
        ]);
        $cancelledOrder = Order::factory()->create([
            'status' => OrderStatus::Dibatalkan,
            'total_amount' => 50000,
        ]);

        $payload = [
            'payment_method' => PaymentMethod::Tunai->value,
            'amount_paid' => 100000,
        ];

        $this->actingAs($this->cashier)
            ->post(route('kasir.orders.pay.process', $cookingOrder), $payload)
            ->assertRedirect(route('kasir.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($this->cashier)
            ->post(route('kasir.orders.pay.process', $cancelledOrder), $payload)
            ->assertRedirect(route('kasir.dashboard'))
            ->assertSessionHas('error');
    }

    public function test_cashier_can_process_cash_payment_successfully(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => 75000,
        ]);

        $payload = [
            'payment_method' => PaymentMethod::Tunai->value,
            'amount_paid' => 100000,
        ];

        $response = $this->actingAs($this->cashier)
            ->post(route('kasir.orders.pay.process', $order), $payload);

        $response->assertRedirect(route('kasir.orders.receipt', $order));
        $response->assertSessionHas('success');

        // Order status must be updated to antrean_dapur
        $this->assertEquals(OrderStatus::AntreanDapur, $order->fresh()->status);

        // Payment record must exist with calculated change
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'cashier_id' => $this->cashier->id,
            'payment_method' => 'tunai',
            'amount_paid' => 100000,
            'change_amount' => 25000, // 100000 - 75000
            'payment_status' => 'paid',
        ]);
    }

    public function test_cash_payment_fails_when_amount_paid_is_less_than_order_total(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => 50000,
        ]);

        $payload = [
            'payment_method' => PaymentMethod::Tunai->value,
            'amount_paid' => 30000,
        ];

        $response = $this->actingAs($this->cashier)
            ->post(route('kasir.orders.pay.process', $order), $payload);

        $response->assertSessionHasErrors(['amount_paid']);
        $this->assertEquals(OrderStatus::MenungguPembayaran, $order->fresh()->status);
        $this->assertEquals(0, Payment::count());
    }

    public function test_payment_fails_with_invalid_payment_method(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => 50000,
        ]);

        $response = $this->actingAs($this->cashier)
            ->post(route('kasir.orders.pay.process', $order), [
                'payment_method' => 'bitcoin',
                'amount_paid' => 50000,
            ]);

        $response->assertSessionHasErrors(['payment_method']);
    }

    public function test_cashier_can_process_qris_payment_successfully(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => 55000,
        ]);

        $payload = [
            'payment_method' => PaymentMethod::Qris->value,
            'amount_paid' => 55000,
        ];

        $response = $this->actingAs($this->cashier)
            ->post(route('kasir.orders.pay.process', $order), $payload);

        $response->assertRedirect(route('kasir.orders.receipt', $order));

        $this->assertEquals(OrderStatus::AntreanDapur, $order->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'payment_method' => 'qris',
            'amount_paid' => 55000,
            'change_amount' => 0,
            'payment_status' => 'paid',
        ]);
    }

    public function test_cashier_can_process_debit_card_payment_successfully(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguPembayaran,
            'total_amount' => 120000,
        ]);

        $payload = [
            'payment_method' => PaymentMethod::Debit->value,
            'amount_paid' => 120000,
        ];

        $response = $this->actingAs($this->cashier)
            ->post(route('kasir.orders.pay.process', $order), $payload);

        $response->assertRedirect(route('kasir.orders.receipt', $order));

        $this->assertEquals(OrderStatus::AntreanDapur, $order->fresh()->status);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'payment_method' => 'debit',
            'amount_paid' => 120000,
            'change_amount' => 0,
            'payment_status' => 'paid',
        ]);
    }

    public function test_cashier_can_view_payment_receipt(): void
    {
        $table = RestaurantTable::factory()->create(['table_number' => 'Meja 08']);
        $order = Order::factory()->create([
            'table_id' => $table->id,
            'status' => OrderStatus::AntreanDapur,
            'total_amount' => 80000,
        ]);

        $menu = Menu::factory()->create(['name' => 'Bebek Goreng Madura']);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 2,
            'unit_price' => 40000,
            'subtotal' => 80000,
            'special_request' => 'Sambal banyak',
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'cashier_id' => $this->cashier->id,
            'payment_method' => PaymentMethod::Tunai,
            'amount_paid' => 100000,
            'change_amount' => 20000,
            'payment_status' => PaymentStatus::Paid,
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($this->cashier)
            ->get(route('kasir.orders.receipt', $order));

        $response->assertStatus(200);
        $response->assertSee($order->order_code);
        $response->assertSee('Meja 08');
        $response->assertSee('Kasir Maya');
        $response->assertSee('Bebek Goreng Madura');
        $response->assertSee('Sambal banyak');
        $response->assertSee('80.000');
        $response->assertSee('100.000');
        $response->assertSee('20.000');
        $response->assertSee('Cetak Struk');
    }

    public function test_cashier_cannot_view_receipt_for_unpaid_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguPembayaran,
        ]);

        $response = $this->actingAs($this->cashier)
            ->get(route('kasir.orders.receipt', $order));

        $response->assertRedirect(route('kasir.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_cashier_dashboard_tabs_filter_orders_correctly(): void
    {
        $unpaidOrder = Order::factory()->create([
            'customer_name' => 'Unpaid Customer',
            'status' => OrderStatus::MenungguPembayaran,
        ]);

        $kitchenOrder = Order::factory()->create([
            'customer_name' => 'Kitchen Customer',
            'status' => OrderStatus::Dimasak,
        ]);

        // Tab unpaid should see unpaid, not kitchen
        $responseUnpaid = $this->actingAs($this->cashier)
            ->get(route('kasir.dashboard', ['tab' => 'unpaid']));
        $responseUnpaid->assertStatus(200);
        $responseUnpaid->assertSee('Unpaid Customer');
        $responseUnpaid->assertDontSee('Kitchen Customer');

        // Tab kitchen should see kitchen, not unpaid
        $responseKitchen = $this->actingAs($this->cashier)
            ->get(route('kasir.dashboard', ['tab' => 'kitchen']));
        $responseKitchen->assertStatus(200);
        $responseKitchen->assertSee('Kitchen Customer');
        $responseKitchen->assertDontSee('Unpaid Customer');
    }

    public function test_cashier_dashboard_filters_orders_by_search(): void
    {
        $table1 = RestaurantTable::factory()->create(['table_number' => 'Meja VIP 1']);
        $table2 = RestaurantTable::factory()->create(['table_number' => 'Meja Reguler 2']);

        $order1 = Order::factory()->create([
            'table_id' => $table1->id,
            'customer_name' => 'Bambang Sudiro',
            'status' => OrderStatus::MenungguPembayaran,
        ]);

        $order2 = Order::factory()->create([
            'table_id' => $table2->id,
            'customer_name' => 'Citra Kirana',
            'status' => OrderStatus::MenungguPembayaran,
        ]);

        $response = $this->actingAs($this->cashier)
            ->get(route('kasir.dashboard', ['search' => 'Bambang']));

        $response->assertStatus(200);
        $response->assertSee($order1->order_code);
        $response->assertSee('Bambang Sudiro');
        $response->assertDontSee('Citra Kirana');
    }

    public function test_cashier_can_view_daily_transaction_recap(): void
    {
        $order1 = Order::factory()->create(['total_amount' => 50000]);
        Payment::factory()->create([
            'order_id' => $order1->id,
            'cashier_id' => $this->cashier->id,
            'payment_method' => PaymentMethod::Tunai,
            'amount_paid' => 50000,
            'change_amount' => 0,
            'paid_at' => Carbon::today()->setTime(10, 0),
        ]);

        $order2 = Order::factory()->create(['total_amount' => 75000]);
        Payment::factory()->create([
            'order_id' => $order2->id,
            'cashier_id' => $this->cashier->id,
            'payment_method' => PaymentMethod::Qris,
            'amount_paid' => 75000,
            'change_amount' => 0,
            'paid_at' => Carbon::today()->setTime(11, 30),
        ]);

        $response = $this->actingAs($this->cashier)
            ->get(route('kasir.rekap'));

        $response->assertStatus(200);
        $response->assertSee('Rekap Transaksi Kasir');
        $response->assertSee('125.000'); // Total revenue: 50000 + 75000
        $response->assertSee('50.000');
        $response->assertSee('75.000');
        $response->assertSee($order1->order_code);
        $response->assertSee($order2->order_code);
    }

    public function test_rekap_filters_by_specific_date_accurately(): void
    {
        $yesterday = Carbon::yesterday()->toDateString();

        $orderYesterday = Order::factory()->create(['total_amount' => 200000]);
        Payment::factory()->create([
            'order_id' => $orderYesterday->id,
            'cashier_id' => $this->cashier->id,
            'payment_method' => PaymentMethod::Debit,
            'amount_paid' => 200000,
            'change_amount' => 0,
            'paid_at' => Carbon::yesterday()->setTime(14, 0),
        ]);

        $orderToday = Order::factory()->create(['total_amount' => 50000]);
        Payment::factory()->create([
            'order_id' => $orderToday->id,
            'cashier_id' => $this->cashier->id,
            'payment_method' => PaymentMethod::Tunai,
            'amount_paid' => 50000,
            'change_amount' => 0,
            'paid_at' => Carbon::today()->setTime(9, 0),
        ]);

        $response = $this->actingAs($this->cashier)
            ->get(route('kasir.rekap', ['date' => $yesterday]));

        $response->assertStatus(200);
        $response->assertSee('200.000');
        $response->assertSee($orderYesterday->order_code);
        $response->assertDontSee($orderToday->order_code);
    }

    public function test_cashier_can_cancel_an_unpaid_order(): void
    {
        $table = RestaurantTable::factory()->create([
            'table_number' => 'Meja 11',
            'status' => TableStatus::Terisi,
        ]);
        $order = Order::factory()->create([
            'table_id' => $table->id,
            'status' => OrderStatus::MenungguPembayaran,
        ]);

        $this->actingAs($this->cashier)
            ->post(route('kasir.orders.cancel', $order));

        $this->assertSame(OrderStatus::Dibatalkan, $order->fresh()->status);
        $this->assertSame(TableStatus::Tersedia, $table->fresh()->status);
    }

    public function test_cashier_cannot_cancel_an_order_already_sent_to_kitchen(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        $this->actingAs($this->cashier)
            ->post(route('kasir.orders.cancel', $order));

        $this->assertSame(OrderStatus::AntreanDapur, $order->fresh()->status);
    }

    public function test_cancelled_order_cannot_be_paid(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::Dibatalkan,
            'total_amount' => 50000,
        ]);

        $this->actingAs($this->cashier)
            ->post(route('kasir.orders.pay.process', $order), [
                'payment_method' => PaymentMethod::Tunai->value,
                'amount_paid' => 50000,
            ]);

        $this->assertSame(OrderStatus::Dibatalkan, $order->fresh()->status);
        $this->assertNull($order->fresh()->payment);
    }
}
