<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\TableStatus;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_menu_with_valid_qr_token(): void
    {
        $table = RestaurantTable::factory()->create([
            'table_number' => 'Meja 05',
            'qr_token' => 'meja-05-secret-token',
        ]);

        $category = Category::factory()->create(['name' => 'Makanan Utama']);
        $menuAvailable = Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Nasi Goreng Spesial',
            'price' => 25000,
            'is_available' => true,
        ]);
        $menuUnavailable = Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Menu Habis',
            'price' => 15000,
            'is_available' => false,
        ]);

        $response = $this->get(route('customer.order.menu', 'meja-05-secret-token'));

        $response->assertStatus(200);
        $response->assertSee('Meja 05');
        $response->assertSee('Nasi Goreng Spesial');
        $response->assertDontSee('Menu Habis');
        $response->assertSessionHas('customer_table_id', $table->id);
        $response->assertSessionHas('customer_qr_token', $table->qr_token);
    }

    public function test_customer_receives_404_with_invalid_qr_token(): void
    {
        $response = $this->get(route('customer.order.menu', 'non-existent-token'));

        $response->assertStatus(404);
    }

    public function test_customer_menu_hides_categories_without_available_menus(): void
    {
        $table = RestaurantTable::factory()->create(['qr_token' => 'token-kategori']);
        $activeCategory = Category::factory()->create(['name' => 'Minuman Segar']);
        $emptyCategory = Category::factory()->create(['name' => 'Kategori Kosong']);

        Menu::factory()->create([
            'category_id' => $activeCategory->id,
            'name' => 'Jus Jeruk',
            'is_available' => true,
        ]);

        // Empty category has only unavailable items
        Menu::factory()->create([
            'category_id' => $emptyCategory->id,
            'name' => 'Menu Tidak Tersedia',
            'is_available' => false,
        ]);

        $response = $this->get(route('customer.order.menu', 'token-kategori'));

        $response->assertStatus(200);
        $response->assertSee('Minuman Segar');
        $response->assertSee('Jus Jeruk');
        $response->assertDontSee('Kategori Kosong');
    }

    public function test_customer_can_checkout_order_without_registration(): void
    {
        $table = RestaurantTable::factory()->create([
            'table_number' => 'Meja 02',
            'qr_token' => 'token-meja-02',
            'status' => TableStatus::Tersedia,
        ]);

        $category = Category::factory()->create();
        $menu1 = Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Ayam Geprek',
            'price' => 20000,
            'is_available' => true,
        ]);
        $menu2 = Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Es Teh Manis',
            'price' => 5000,
            'is_available' => true,
        ]);

        $orderPayload = [
            'customer_name' => 'Budi Santoso',
            'notes' => 'Tolong pisahkan sambal',
            'items' => [
                [
                    'menu_id' => $menu1->id,
                    'quantity' => 2,
                    'special_request' => 'Level 3 pedas',
                ],
                [
                    'menu_id' => $menu2->id,
                    'quantity' => 2,
                    'special_request' => 'Sedikit gula',
                ],
            ],
        ];

        $response = $this->post(route('customer.order.checkout', $table->qr_token), $orderPayload);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('Budi Santoso', $order->customer_name);
        $this->assertEquals($table->id, $order->table_id);
        $this->assertEquals(OrderStatus::MenungguPembayaran, $order->status);
        // Total: (2 * 20000) + (2 * 5000) = 50000
        $this->assertEquals(50000, $order->total_amount);
        $this->assertStringStartsWith('ORD-', $order->order_code);

        $this->assertCount(2, $order->items);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'menu_id' => $menu1->id,
            'quantity' => 2,
            'unit_price' => 20000,
            'subtotal' => 40000,
            'special_request' => 'Level 3 pedas',
        ]);

        // Table status should be updated to terisi
        $this->assertEquals(TableStatus::Terisi, $table->fresh()->status);

        $response->assertRedirect(route('customer.order.status', $order->order_code));
    }

    public function test_checkout_uses_database_price_preventing_tampering(): void
    {
        $table = RestaurantTable::factory()->create([
            'qr_token' => 'tamper-token',
        ]);

        $menu = Menu::factory()->create([
            'price' => 35000,
            'is_available' => true,
        ]);

        // Attempting to inject cheaper price or subtotal from client payload
        $orderPayload = [
            'customer_name' => 'Akun Iseng',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'quantity' => 2,
                    'unit_price' => 100, // Spoofed low price
                    'subtotal' => 200,   // Spoofed low subtotal
                ],
            ],
        ];

        $response = $this->post(route('customer.order.checkout', $table->qr_token), $orderPayload);

        $order = Order::first();
        $this->assertNotNull($order);
        // Backend must calculate 2 * 35000 = 70000, completely ignoring client spoofed unit_price
        $this->assertEquals(70000, $order->total_amount);
        $this->assertEquals(35000, $order->items->first()->unit_price);
        $this->assertEquals(70000, $order->items->first()->subtotal);
        $response->assertRedirect(route('customer.order.status', $order->order_code));
    }

    public function test_customer_can_checkout_via_ajax_json(): void
    {
        $table = RestaurantTable::factory()->create([
            'qr_token' => 'token-meja-03',
        ]);

        $menu = Menu::factory()->create([
            'price' => 25000,
            'is_available' => true,
        ]);

        $orderPayload = [
            'customer_name' => 'Siti Rahma',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'quantity' => 1,
                ],
            ],
        ];

        $response = $this->postJson(route('customer.order.checkout', $table->qr_token), $orderPayload);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'message',
            'order_code',
            'redirect',
        ]);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Siti Rahma',
            'table_id' => $table->id,
            'total_amount' => 25000,
        ]);
    }

    public function test_checkout_fails_when_all_chosen_menu_items_are_unavailable(): void
    {
        $table = RestaurantTable::factory()->create(['qr_token' => 'token-unavailable']);
        $menuUnavailable = Menu::factory()->create([
            'is_available' => false,
        ]);

        $response = $this->post(route('customer.order.checkout', $table->qr_token), [
            'customer_name' => 'Pelanggan',
            'items' => [
                [
                    'menu_id' => $menuUnavailable->id,
                    'quantity' => 1,
                ],
            ],
        ]);

        $response->assertSessionHasErrors(['items']);
        $this->assertEquals(0, Order::count());
    }

    public function test_checkout_fails_when_table_qr_token_is_invalid(): void
    {
        $menu = Menu::factory()->create(['is_available' => true]);

        $response = $this->post(route('customer.order.checkout', 'invalid-qr-token'), [
            'customer_name' => 'Pelanggan',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 1],
            ],
        ]);

        $response->assertStatus(404);
    }

    public function test_checkout_validates_required_fields(): void
    {
        $table = RestaurantTable::factory()->create();

        $response = $this->post(route('customer.order.checkout', $table->qr_token), []);

        $response->assertSessionHasErrors(['customer_name', 'items']);
    }

    public function test_checkout_validates_item_quantity_must_be_at_least_one(): void
    {
        $table = RestaurantTable::factory()->create();
        $menu = Menu::factory()->create();

        $response = $this->post(route('customer.order.checkout', $table->qr_token), [
            'customer_name' => 'Rian',
            'items' => [
                [
                    'menu_id' => $menu->id,
                    'quantity' => 0,
                ],
            ],
        ]);

        $response->assertSessionHasErrors(['items.0.quantity']);
    }

    public function test_customer_can_view_order_status_page(): void
    {
        $table = RestaurantTable::factory()->create(['table_number' => 'Meja 07']);
        $order = Order::factory()->create([
            'table_id' => $table->id,
            'customer_name' => 'Dewi Lestari',
            'status' => OrderStatus::MenungguPembayaran,
        ]);
        $menu = Menu::factory()->create(['name' => 'Soto Ayam']);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 2,
            'unit_price' => 18000,
            'subtotal' => 36000,
        ]);

        $response = $this->get(route('customer.order.status', $order->order_code));

        $response->assertStatus(200);
        $response->assertSee($order->order_code);
        $response->assertSee('Meja 07');
        $response->assertSee('Dewi Lestari');
        $response->assertSee('Soto Ayam');
        $response->assertSee('Menunggu Pembayaran');
    }

    public function test_order_status_page_displays_special_requests_and_order_notes(): void
    {
        $table = RestaurantTable::factory()->create(['table_number' => 'Meja 09']);
        $order = Order::factory()->create([
            'table_id' => $table->id,
            'customer_name' => 'Fajar Pratama',
            'status' => OrderStatus::AntreanDapur,
            'notes' => 'Tolong diantar bersamaan',
        ]);
        $menu = Menu::factory()->create(['name' => 'Mie Goreng']);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 1,
            'unit_price' => 22000,
            'subtotal' => 22000,
            'special_request' => 'Jangan pakai daun bawang',
        ]);

        $response = $this->get(route('customer.order.status', $order->order_code));

        $response->assertStatus(200);
        $response->assertSee('Tolong diantar bersamaan');
        $response->assertSee('Jangan pakai daun bawang');
    }

    public function test_customer_order_status_page_returns_404_for_non_existent_order(): void
    {
        $response = $this->get(route('customer.order.status', 'ORD-NON-EXISTENT'));

        $response->assertStatus(404);
    }

    public function test_customer_can_poll_order_status_json(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::Dimasak,
        ]);

        $response = $this->getJson(route('customer.order.status.check', $order->order_code));

        $response->assertStatus(200);
        $response->assertJson([
            'order_code' => $order->order_code,
            'status' => 'dimasak',
            'status_label' => 'Sedang Dimasak',
            'step_index' => 3,
        ]);
    }

    public function test_customer_order_status_check_json_returns_404_for_non_existent_order(): void
    {
        $response = $this->getJson(route('customer.order.status.check', 'ORD-NON-EXISTENT'));

        $response->assertStatus(404);
    }

    public function test_order_status_check_json_returns_correct_step_index_for_all_statuses(): void
    {
        $statuses = [
            OrderStatus::MenungguPembayaran->value => 1,
            OrderStatus::AntreanDapur->value => 2,
            OrderStatus::Dimasak->value => 3,
            OrderStatus::SiapSaji->value => 4,
            OrderStatus::Selesai->value => 5,
            OrderStatus::Dibatalkan->value => 0,
        ];

        foreach ($statuses as $statusValue => $expectedStepIndex) {
            $order = Order::factory()->create([
                'status' => OrderStatus::from($statusValue),
            ]);

            $response = $this->getJson(route('customer.order.status.check', $order->order_code));

            $response->assertStatus(200);
            $response->assertJson([
                'order_code' => $order->order_code,
                'status' => $statusValue,
                'step_index' => $expectedStepIndex,
            ]);
        }
    }
}
