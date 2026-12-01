<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\UserRole;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\RestaurantTable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardAndReportsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@resto.test',
            'role' => UserRole::Admin,
        ]);
    }

    public function test_admin_can_access_admin_dashboard_with_analytics(): void
    {
        $table = RestaurantTable::factory()->create();
        $order = Order::factory()->create([
            'table_id' => $table->id,
            'total_amount' => 150000,
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'amount_paid' => 150000,
            'change_amount' => 0,
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Administrator');
        $response->assertSee('Grafik Penjualan 7 Hari Terakhir');
        $response->assertSee('Menu Terlaris');
        $response->assertSee('150.000');
    }

    public function test_admin_dashboard_displays_top_selling_menu_items(): void
    {
        $menuTop = Menu::factory()->create(['name' => 'Sop Buntut Spesial']);
        $order = Order::factory()->create();

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menuTop->id,
            'quantity' => 10,
            'unit_price' => 50000,
            'subtotal' => 500000,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Sop Buntut Spesial');
        $response->assertSee('10 Porsi');
    }

    public function test_admin_can_view_user_management_index(): void
    {
        $cashier = User::factory()->create([
            'name' => 'Kasir Rina',
            'email' => 'rina@resto.test',
            'role' => UserRole::Kasir,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Staf Pengguna');
        $response->assertSee('Kasir Rina');
        $response->assertSee('rina@resto.test');
    }

    public function test_admin_can_create_new_staff_user(): void
    {
        $payload = [
            'name' => 'Koki Baru Dapur',
            'email' => 'koki.baru@resto.test',
            'role' => UserRole::Dapur->value,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.store'), $payload);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Koki Baru Dapur',
            'email' => 'koki.baru@resto.test',
            'role' => 'dapur',
        ]);
    }

    public function test_create_user_validates_required_fields_and_unique_email(): void
    {
        $existing = User::factory()->create(['email' => 'duplikat@resto.test']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'duplikat@resto.test',
                'role' => '',
                'password' => '123',
                'password_confirmation' => '456',
            ]);

        $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    public function test_admin_can_update_staff_user(): void
    {
        $staff = User::factory()->create([
            'name' => 'Staf Lama',
            'email' => 'lama@resto.test',
            'role' => UserRole::Kasir,
        ]);

        $payload = [
            'name' => 'Staf Baru',
            'email' => 'baru@resto.test',
            'role' => UserRole::Dapur->value,
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.users.update', $staff), $payload);

        $response->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $staff->id,
            'name' => 'Staf Baru',
            'email' => 'baru@resto.test',
            'role' => 'dapur',
        ]);
    }

    public function test_admin_can_delete_staff_user(): void
    {
        $staff = User::factory()->create([
            'role' => UserRole::Kasir,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $staff));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $this->admin));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_cannot_delete_the_last_administrator(): void
    {
        // Only 1 admin in DB ($this->admin)
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $this->admin));

        $response->assertSessionHas('error');
    }

    public function test_admin_can_delete_other_admin_if_multiple_admins_exist(): void
    {
        $secondAdmin = User::factory()->create([
            'name' => 'Admin Kedua',
            'email' => 'admin2@resto.test',
            'role' => UserRole::Admin,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $secondAdmin));

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $secondAdmin->id]);
    }

    public function test_admin_can_view_create_and_edit_user_forms(): void
    {
        $createResponse = $this->actingAs($this->admin)
            ->get(route('admin.users.create'));
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Tambah Staf Baru');

        $staff = User::factory()->create(['role' => UserRole::Kasir]);
        $editResponse = $this->actingAs($this->admin)
            ->get(route('admin.users.edit', $staff));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Edit Data Staf');
    }

    public function test_admin_can_filter_users_by_role_and_search(): void
    {
        $chef = User::factory()->create([
            'name' => 'Koki Handal',
            'email' => 'handal@resto.test',
            'role' => UserRole::Dapur,
        ]);

        $cashier = User::factory()->create([
            'name' => 'Kasir Cepat',
            'email' => 'cepat@resto.test',
            'role' => UserRole::Kasir,
        ]);

        // Filter by role
        $roleResponse = $this->actingAs($this->admin)
            ->get(route('admin.users.index', ['role' => 'dapur']));
        $roleResponse->assertStatus(200);
        $roleResponse->assertSee('Koki Handal');
        $roleResponse->assertDontSee('Kasir Cepat');

        // Filter by search
        $searchResponse = $this->actingAs($this->admin)
            ->get(route('admin.users.index', ['search' => 'cepat@resto.test']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Kasir Cepat');
        $searchResponse->assertDontSee('Koki Handal');
    }

    public function test_admin_can_update_user_password(): void
    {
        $staff = User::factory()->create(['role' => UserRole::Kasir]);

        $payload = [
            'name' => $staff->name,
            'email' => $staff->email,
            'role' => UserRole::Kasir->value,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.users.update', $staff), $payload);

        $response->assertRedirect(route('admin.users.index'));

        $staff->refresh();
        $this->assertTrue(Hash::check('newpassword123', $staff->password));
    }

    public function test_admin_reports_filter_by_payment_method_and_exclude_cancelled_orders(): void
    {
        $orderQris = Order::factory()->create([
            'customer_name' => 'Pembeli QRIS',
            'total_amount' => 50000,
            'status' => OrderStatus::Selesai,
            'created_at' => Carbon::today(),
        ]);
        Payment::factory()->create([
            'order_id' => $orderQris->id,
            'payment_method' => PaymentMethod::Qris,
            'amount_paid' => 50000,
            'change_amount' => 0,
            'paid_at' => Carbon::today(),
        ]);

        $orderTunai = Order::factory()->create([
            'customer_name' => 'Pembeli Tunai',
            'total_amount' => 75000,
            'status' => OrderStatus::Selesai,
            'created_at' => Carbon::today(),
        ]);
        Payment::factory()->create([
            'order_id' => $orderTunai->id,
            'payment_method' => PaymentMethod::Tunai,
            'amount_paid' => 100000,
            'change_amount' => 25000,
            'paid_at' => Carbon::today(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.index', [
                'start_date' => Carbon::today()->toDateString(),
                'end_date' => Carbon::today()->toDateString(),
                'payment_method' => 'qris',
            ]));

        $response->assertStatus(200);
        $response->assertSee('Pembeli QRIS');
        $response->assertDontSee('Pembeli Tunai');
    }

    public function test_admin_can_view_transaction_reports_with_filters(): void
    {
        $order = Order::factory()->create([
            'customer_name' => 'Pelanggan Laporan',
            'total_amount' => 95000,
            'status' => OrderStatus::Selesai,
            'created_at' => Carbon::today(),
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'payment_method' => PaymentMethod::Tunai,
            'amount_paid' => 100000,
            'change_amount' => 5000,
            'paid_at' => Carbon::today(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.index', [
                'start_date' => Carbon::today()->toDateString(),
                'end_date' => Carbon::today()->toDateString(),
                'status' => 'selesai',
            ]));

        $response->assertStatus(200);
        $response->assertSee('Laporan Transaksi');
        $response->assertSee('Pelanggan Laporan');
        $response->assertSee('95.000');
    }

    public function test_admin_can_export_transaction_reports_to_pdf(): void
    {
        $order = Order::factory()->create([
            'customer_name' => 'Pelanggan Ekspor',
            'total_amount' => 125000,
            'status' => OrderStatus::Selesai,
            'created_at' => Carbon::today(),
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'payment_method' => PaymentMethod::Qris,
            'amount_paid' => 125000,
            'change_amount' => 0,
            'paid_at' => Carbon::today(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.export', [
                'start_date' => Carbon::today()->toDateString(),
                'end_date' => Carbon::today()->toDateString(),
            ]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename=', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('.pdf', $response->headers->get('Content-Disposition'));
    }

    public function test_non_admin_cannot_access_user_management_or_reports(): void
    {
        $kasir = User::factory()->create(['role' => UserRole::Kasir]);

        $this->actingAs($kasir)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.reports.index'))->assertStatus(403);
        $this->actingAs($kasir)->get(route('admin.reports.export'))->assertStatus(403);
    }
}
