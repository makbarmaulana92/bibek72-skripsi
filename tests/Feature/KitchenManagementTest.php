<?php

namespace Tests\Feature;

use App\Enums\OrderLockStatus;
use App\Enums\OrderStatus;
use App\Enums\TableStatus;
use App\Enums\UserRole;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderLock;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KitchenManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $chef1;

    private User $chef2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->chef1 = User::factory()->create([
            'name' => 'Chef Juna',
            'email' => 'chef1@resto.test',
            'role' => UserRole::Dapur,
        ]);

        $this->chef2 = User::factory()->create([
            'name' => 'Chef Arnold',
            'email' => 'chef2@resto.test',
            'role' => UserRole::Dapur,
        ]);
    }

    public function test_kitchen_staff_can_access_kds_dashboard(): void
    {
        $table = RestaurantTable::factory()->create(['table_number' => 'Meja 04']);
        $order = Order::factory()->create([
            'table_id' => $table->id,
            'customer_name' => 'Bambang Tri',
            'status' => OrderStatus::AntreanDapur,
        ]);

        $menu = Menu::factory()->create(['name' => 'Nasi Goreng Spesial']);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 2,
            'special_request' => 'Ekstra pedas cabai rawit',
        ]);

        $response = $this->actingAs($this->chef1)
            ->get(route('dapur.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Kitchen Display System (KDS)');
        $response->assertSee($order->order_code);
        $response->assertSee('Meja 04');
        $response->assertSee('Bambang Tri');
        $response->assertSee('Nasi Goreng Spesial');
        $response->assertSee('Ekstra pedas cabai rawit');
    }

    public function test_unauthenticated_user_cannot_access_kitchen_routes(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::AntreanDapur]);

        $this->get(route('dapur.dashboard'))->assertRedirect(route('login'));
        $this->post(route('dapur.orders.claim', $order))->assertRedirect(route('login'));
        $this->post(route('dapur.orders.release', $order))->assertRedirect(route('login'));
        $this->post(route('dapur.orders.start-cooking', $order))->assertRedirect(route('login'));
        $this->post(route('dapur.orders.finish-cooking', $order))->assertRedirect(route('login'));
        $this->post(route('dapur.orders.complete', $order))->assertRedirect(route('login'));
    }

    public function test_non_kitchen_staff_cannot_access_kds_dashboard(): void
    {
        $cashier = User::factory()->create(['role' => UserRole::Kasir]);

        $response = $this->actingAs($cashier)
            ->get(route('dapur.dashboard'));

        $response->assertStatus(403);
    }

    public function test_chef_can_claim_an_unlocked_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        $response = $this->actingAs($this->chef1)
            ->post(route('dapur.orders.claim', $order));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('order_locks', [
            'order_id' => $order->id,
            'user_id' => $this->chef1->id,
            'status' => 'locked',
        ]);

        $this->assertTrue($order->fresh()->isLockedBy($this->chef1));
    }

    public function test_chef_cannot_claim_unpaid_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::MenungguPembayaran,
        ]);

        $response = $this->actingAs($this->chef1)
            ->post(route('dapur.orders.claim', $order));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertEquals(0, OrderLock::count());
    }

    public function test_claiming_order_already_claimed_by_same_chef_is_idempotent(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        // First claim
        $this->actingAs($this->chef1)->post(route('dapur.orders.claim', $order));
        $this->assertEquals(1, OrderLock::count());

        // Second claim by same chef
        $this->actingAs($this->chef1)->post(route('dapur.orders.claim', $order));
        $this->assertEquals(1, OrderLock::count());
    }

    public function test_second_chef_cannot_claim_an_already_locked_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        // Chef 1 locks the order first
        OrderLock::create([
            'order_id' => $order->id,
            'user_id' => $this->chef1->id,
            'locked_at' => now(),
            'status' => OrderLockStatus::Locked,
        ]);

        // Chef 2 attempts to claim the same order (race-condition attempt)
        $response = $this->actingAs($this->chef2)
            ->post(route('dapur.orders.claim', $order));

        $response->assertRedirect();
        $response->assertSessionHas('error');

        // Lock must still belong exclusively to Chef 1
        $this->assertEquals(1, OrderLock::where('order_id', $order->id)->where('status', OrderLockStatus::Locked)->count());
        $this->assertTrue($order->fresh()->isLockedBy($this->chef1));
        $this->assertFalse($order->fresh()->isLockedBy($this->chef2));
    }

    public function test_chef_can_release_a_locked_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        $lock = OrderLock::create([
            'order_id' => $order->id,
            'user_id' => $this->chef1->id,
            'locked_at' => now(),
            'status' => OrderLockStatus::Locked,
        ]);

        $response = $this->actingAs($this->chef1)
            ->post(route('dapur.orders.release', $order));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals(OrderLockStatus::Released, $lock->fresh()->status);
        $this->assertFalse($order->fresh()->isLocked());

        // Now Chef 2 can claim it
        $this->actingAs($this->chef2)
            ->post(route('dapur.orders.claim', $order))
            ->assertSessionHas('success');

        $this->assertTrue($order->fresh()->isLockedBy($this->chef2));
    }

    public function test_other_chef_cannot_release_someone_elses_locked_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        $lock = OrderLock::create([
            'order_id' => $order->id,
            'user_id' => $this->chef1->id,
            'locked_at' => now(),
            'status' => OrderLockStatus::Locked,
        ]);

        // Chef 2 tries to release Chef 1's lock
        $response = $this->actingAs($this->chef2)
            ->post(route('dapur.orders.release', $order));

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertEquals(OrderLockStatus::Locked, $lock->fresh()->status);
        $this->assertTrue($order->fresh()->isLockedBy($this->chef1));
    }

    public function test_chef_can_start_cooking_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        $response = $this->actingAs($this->chef1)
            ->post(route('dapur.orders.start-cooking', $order));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals(OrderStatus::Dimasak, $order->fresh()->status);
        $this->assertTrue($order->fresh()->isLockedBy($this->chef1));
    }

    public function test_chef_can_finish_cooking_order(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::Dimasak,
        ]);

        $lock = OrderLock::create([
            'order_id' => $order->id,
            'user_id' => $this->chef1->id,
            'locked_at' => now(),
            'status' => OrderLockStatus::Locked,
        ]);

        $response = $this->actingAs($this->chef1)
            ->post(route('dapur.orders.finish-cooking', $order));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals(OrderStatus::SiapSaji, $order->fresh()->status);
        $this->assertEquals(OrderLockStatus::Completed, $lock->fresh()->status);
    }

    public function test_releasing_cooking_order_reverts_status_to_antrean_dapur(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::Dimasak,
        ]);

        $lock = OrderLock::create([
            'order_id' => $order->id,
            'user_id' => $this->chef1->id,
            'locked_at' => now(),
            'status' => OrderLockStatus::Locked,
        ]);

        $response = $this->actingAs($this->chef1)
            ->post(route('dapur.orders.release', $order));

        $response->assertRedirect();
        $this->assertEquals(OrderStatus::AntreanDapur, $order->fresh()->status);
        $this->assertEquals(OrderLockStatus::Released, $lock->fresh()->status);
    }

    public function test_kitchen_staff_can_mark_order_as_completed(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::SiapSaji,
        ]);

        $response = $this->actingAs($this->chef1)
            ->post(route('dapur.orders.complete', $order));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals(OrderStatus::Selesai, $order->fresh()->status);
    }

    public function test_customer_status_poll_reflects_kitchen_progress_realtime(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::AntreanDapur,
        ]);

        // Chef starts cooking
        $this->actingAs($this->chef1)->post(route('dapur.orders.start-cooking', $order));

        $poll1 = $this->getJson(route('customer.order.status.check', $order->order_code));
        $poll1->assertJson([
            'status' => 'dimasak',
            'step_index' => 3,
            'status_label' => 'Sedang Dimasak',
        ]);

        // Chef finishes cooking
        $this->actingAs($this->chef1)->post(route('dapur.orders.finish-cooking', $order));

        $poll2 = $this->getJson(route('customer.order.status.check', $order->order_code));
        $poll2->assertJson([
            'status' => 'siap_saji',
            'step_index' => 4,
            'status_label' => 'Siap Disajikan',
        ]);

        // Order served
        $this->actingAs($this->chef1)->post(route('dapur.orders.complete', $order));

        $poll3 = $this->getJson(route('customer.order.status.check', $order->order_code));
        $poll3->assertJson([
            'status' => 'selesai',
            'step_index' => 5,
            'status_label' => 'Selesai',
        ]);
    }

    public function test_kds_tabs_filter_orders_properly(): void
    {
        $queueOrder = Order::factory()->create([
            'customer_name' => 'Antrean Customer',
            'status' => OrderStatus::AntreanDapur,
        ]);

        $cookingOrder = Order::factory()->create([
            'customer_name' => 'Cooking Customer',
            'status' => OrderStatus::Dimasak,
        ]);

        $readyOrder = Order::factory()->create([
            'customer_name' => 'Ready Customer',
            'status' => OrderStatus::SiapSaji,
        ]);

        // Tab queue
        $this->actingAs($this->chef1)
            ->get(route('dapur.dashboard', ['tab' => 'queue']))
            ->assertSee('Antrean Customer')
            ->assertDontSee('Cooking Customer')
            ->assertDontSee('Ready Customer');

        // Tab cooking
        $this->actingAs($this->chef1)
            ->get(route('dapur.dashboard', ['tab' => 'cooking']))
            ->assertSee('Cooking Customer')
            ->assertDontSee('Antrean Customer')
            ->assertDontSee('Ready Customer');

        // Tab ready
        $this->actingAs($this->chef1)
            ->get(route('dapur.dashboard', ['tab' => 'ready']))
            ->assertSee('Ready Customer')
            ->assertDontSee('Antrean Customer')
            ->assertDontSee('Cooking Customer');
    }

    public function test_kds_my_tasks_tab_only_shows_orders_locked_by_current_chef(): void
    {
        $myOrder = Order::factory()->create([
            'customer_name' => 'My Task Order',
            'status' => OrderStatus::Dimasak,
        ]);
        OrderLock::create([
            'order_id' => $myOrder->id,
            'user_id' => $this->chef1->id,
            'locked_at' => now(),
            'status' => OrderLockStatus::Locked,
        ]);

        $otherOrder = Order::factory()->create([
            'customer_name' => 'Other Chef Order',
            'status' => OrderStatus::Dimasak,
        ]);
        OrderLock::create([
            'order_id' => $otherOrder->id,
            'user_id' => $this->chef2->id,
            'locked_at' => now(),
            'status' => OrderLockStatus::Locked,
        ]);

        $response = $this->actingAs($this->chef1)
            ->get(route('dapur.dashboard', ['tab' => 'my_tasks']));

        $response->assertStatus(200);
        $response->assertSee('My Task Order');
        $response->assertDontSee('Other Chef Order');
    }

    public function test_kds_search_filters_orders(): void
    {
        $order1 = Order::factory()->create([
            'customer_name' => 'Joko Susilo',
            'status' => OrderStatus::AntreanDapur,
        ]);

        $order2 = Order::factory()->create([
            'customer_name' => 'Gita Gutawa',
            'status' => OrderStatus::AntreanDapur,
        ]);

        $response = $this->actingAs($this->chef1)
            ->get(route('dapur.dashboard', ['search' => 'Susilo']));

        $response->assertStatus(200);
        $response->assertSee($order1->order_code);
        $response->assertSee('Joko Susilo');
        $response->assertDontSee('Gita Gutawa');
    }

    public function test_table_becomes_available_again_when_order_is_completed(): void
    {
        $table = RestaurantTable::factory()->create([
            'table_number' => 'Meja 09',
            'status' => TableStatus::Terisi,
        ]);
        $order = Order::factory()->create([
            'table_id' => $table->id,
            'status' => OrderStatus::SiapSaji,
        ]);

        $this->actingAs($this->chef1)
            ->post(route('dapur.orders.complete', $order));

        $this->assertSame(OrderStatus::Selesai, $order->fresh()->status);
        $this->assertSame(TableStatus::Tersedia, $table->fresh()->status);
    }

    public function test_table_stays_occupied_when_another_order_is_still_active(): void
    {
        $table = RestaurantTable::factory()->create([
            'table_number' => 'Meja 10',
            'status' => TableStatus::Terisi,
        ]);
        $finished = Order::factory()->create([
            'table_id' => $table->id,
            'status' => OrderStatus::SiapSaji,
        ]);
        Order::factory()->create([
            'table_id' => $table->id,
            'status' => OrderStatus::AntreanDapur,
        ]);

        $this->actingAs($this->chef1)
            ->post(route('dapur.orders.complete', $finished));

        $this->assertSame(TableStatus::Terisi, $table->fresh()->status);
    }
}
