<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Menu;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerSessionTest extends TestCase
{
    use RefreshDatabase;

    private RestaurantTable $table;

    private Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->table = RestaurantTable::factory()->create([
            'table_number' => 'Meja 07',
            'qr_token' => 'meja-07-token-uji',
        ]);

        $this->menu = Menu::factory()->create([
            'name' => 'Nasi Goreng Spesial',
            'price' => 28000,
            'is_available' => true,
        ]);
    }

    private function checkout(string $name = 'Pelanggan Uji'): string
    {
        $this->get(route('customer.order.menu', $this->table->qr_token));

        $this->post(route('customer.order.checkout', $this->table->qr_token), [
            'customer_name' => $name,
            'items' => [['menu_id' => $this->menu->id, 'quantity' => 1]],
        ]);

        return Order::where('customer_name', $name)->latest('id')->firstOrFail()->order_code;
    }

    // --- Tombol "Pesan Menu Tambahan" ---

    public function test_active_order_still_offers_to_add_more_items(): void
    {
        $order = Order::factory()->create([
            'table_id' => $this->table->id,
            'status' => OrderStatus::Dimasak,
        ]);

        $this->get(route('customer.order.status', $order->order_code))
            ->assertSee('Pesan Menu Tambahan');
    }

    public function test_finished_order_no_longer_offers_to_add_more_items(): void
    {
        $order = Order::factory()->create([
            'table_id' => $this->table->id,
            'status' => OrderStatus::Selesai,
        ]);

        $this->get(route('customer.order.status', $order->order_code))
            ->assertDontSee('Pesan Menu Tambahan');
    }

    public function test_cancelled_order_no_longer_offers_to_add_more_items(): void
    {
        $order = Order::factory()->create([
            'table_id' => $this->table->id,
            'status' => OrderStatus::Dibatalkan,
        ]);

        $this->get(route('customer.order.status', $order->order_code))
            ->assertDontSee('Pesan Menu Tambahan');
    }

    // --- Banner pesanan aktif milik pelanggan ---

    public function test_catalog_shows_the_customer_own_active_order(): void
    {
        $code = $this->checkout();

        $this->get(route('customer.order.menu', $this->table->qr_token))
            ->assertSee($code);
    }

    public function test_catalog_hides_the_order_once_it_is_finished(): void
    {
        $code = $this->checkout();
        Order::where('order_code', $code)->update(['status' => OrderStatus::Selesai]);

        $this->get(route('customer.order.menu', $this->table->qr_token))
            ->assertDontSee($code);
    }

    public function test_catalog_does_not_show_orders_made_on_another_device(): void
    {
        $code = $this->checkout();

        // Sesi baru mewakili ponsel pelanggan lain.
        $this->flushSession();

        $this->get(route('customer.order.menu', $this->table->qr_token))
            ->assertDontSee($code);
    }

    // --- Jam operasional ---

    public function test_catalog_warns_the_customer_when_the_restaurant_is_closed(): void
    {
        Setting::put(Setting::OPEN_TIME, '09:00');
        Setting::put(Setting::CLOSE_TIME, '22:00');
        $this->travelTo(now()->setTime(23, 30));

        $this->get(route('customer.order.menu', $this->table->qr_token))
            ->assertSee('Restoran Sedang Tutup');
    }

    public function test_checkout_is_refused_outside_operating_hours(): void
    {
        Setting::put(Setting::OPEN_TIME, '09:00');
        Setting::put(Setting::CLOSE_TIME, '22:00');
        $this->travelTo(now()->setTime(23, 30));

        $this->get(route('customer.order.menu', $this->table->qr_token));
        $this->post(route('customer.order.checkout', $this->table->qr_token), [
            'customer_name' => 'Pelanggan Larut',
            'items' => [['menu_id' => $this->menu->id, 'quantity' => 1]],
        ]);

        $this->assertSame(0, Order::where('customer_name', 'Pelanggan Larut')->count());
    }

    public function test_checkout_is_allowed_inside_operating_hours(): void
    {
        Setting::put(Setting::OPEN_TIME, '09:00');
        Setting::put(Setting::CLOSE_TIME, '22:00');
        $this->travelTo(now()->setTime(12, 0));

        $this->checkout('Pelanggan Siang');

        $this->assertSame(1, Order::where('customer_name', 'Pelanggan Siang')->count());
    }

    public function test_checkout_is_allowed_when_no_operating_hours_are_configured(): void
    {
        $this->travelTo(now()->setTime(3, 0));

        $this->checkout('Pelanggan Dini Hari');

        $this->assertSame(1, Order::where('customer_name', 'Pelanggan Dini Hari')->count());
    }

    public function test_admin_can_set_the_operating_hours(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'open_time' => '08:30',
            'close_time' => '21:45',
        ]);

        $this->assertSame('08:30', Setting::get(Setting::OPEN_TIME));
        $this->assertSame('21:45', Setting::get(Setting::CLOSE_TIME));
    }

    // --- Zona waktu ---

    public function test_application_runs_on_jakarta_time(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
    }

    public function test_restaurant_is_closed_at_two_in_the_morning_jakarta_time(): void
    {
        Setting::put(Setting::OPEN_TIME, '09:00');
        Setting::put(Setting::CLOSE_TIME, '22:00');

        // 02:10 WIB sama dengan 19:10 UTC hari sebelumnya. Dengan zona waktu UTC,
        // sistem keliru menganggap restoran masih buka.
        $this->travelTo(Carbon::parse('2026-11-17 02:10', 'Asia/Jakarta'));

        $this->assertFalse(Setting::isOpenNow());
    }
}
