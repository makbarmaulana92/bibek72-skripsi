<?php

namespace Tests\Feature;

use App\Enums\TableStatus;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TableManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin can view tables index page.
     */
    public function test_admin_can_view_tables_index_page(): void
    {
        $admin = User::factory()->admin()->create();
        RestaurantTable::factory()->count(3)->create();

        $response = $this->actingAs($admin)->get(route('admin.tables.index'));

        $response->assertStatus(200);
        $response->assertSee('Meja Restoran');
    }

    /**
     * Test admin can create a new restaurant table with auto-generated qr_token.
     */
    public function test_admin_can_create_table(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.tables.store'), [
            'table_number' => 'Meja VIP 01',
            'capacity' => 6,
            'status' => 'tersedia',
        ]);

        $response->assertRedirect(route('admin.tables.index'));

        $table = RestaurantTable::where('table_number', 'Meja VIP 01')->first();
        $this->assertNotNull($table);
        $this->assertEquals(6, $table->capacity);
        $this->assertNotEmpty($table->qr_token);
        $this->assertEquals(TableStatus::Tersedia, $table->status);
    }

    /**
     * Test table creation validates unique table number.
     */
    public function test_table_creation_requires_unique_table_number(): void
    {
        $admin = User::factory()->admin()->create();
        RestaurantTable::factory()->create(['table_number' => 'Meja 99']);

        $response = $this->actingAs($admin)->post(route('admin.tables.store'), [
            'table_number' => 'Meja 99',
            'capacity' => 4,
        ]);

        $response->assertSessionHasErrors('table_number');
    }

    /**
     * Test admin can update table data.
     */
    public function test_admin_can_update_table(): void
    {
        $admin = User::factory()->admin()->create();
        $table = RestaurantTable::factory()->create([
            'table_number' => 'Meja 10',
            'capacity' => 4,
            'status' => TableStatus::Tersedia,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.tables.update', $table), [
            'table_number' => 'Meja 10 Updated',
            'capacity' => 8,
            'status' => 'terisi',
        ]);

        $response->assertRedirect(route('admin.tables.index'));
        $this->assertDatabaseHas('restaurant_tables', [
            'id' => $table->id,
            'table_number' => 'Meja 10 Updated',
            'capacity' => 8,
            'status' => 'terisi',
        ]);
    }

    /**
     * Test admin can view table QR Code print page.
     */
    public function test_admin_can_view_table_qrcode_print_page(): void
    {
        $admin = User::factory()->admin()->create();
        $table = RestaurantTable::factory()->create(['table_number' => 'Meja 05']);

        $response = $this->actingAs($admin)->get(route('admin.tables.qrcode', $table));

        $response->assertStatus(200);
        $response->assertSee('Meja 05');
        $response->assertSee('<svg', false);
        $response->assertSee('Pindai QR Code untuk Memesan');
    }

    /**
     * Test admin can download table QR Code as SVG file.
     */
    public function test_admin_can_download_table_qrcode_svg(): void
    {
        $admin = User::factory()->admin()->create();
        $table = RestaurantTable::factory()->create(['table_number' => 'Meja 08']);

        $response = $this->actingAs($admin)->get(route('admin.tables.qrcode.download', $table));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'image/svg+xml');
        $response->assertHeader('Content-Disposition', 'attachment; filename="meja-08-qrcode.svg"');
        $this->assertStringContainsString('<svg', $response->getContent());
    }

    /**
     * Test admin can delete table.
     */
    public function test_admin_can_delete_table(): void
    {
        $admin = User::factory()->admin()->create();
        $table = RestaurantTable::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.tables.destroy', $table));

        $response->assertRedirect(route('admin.tables.index'));
        $this->assertDatabaseMissing('restaurant_tables', [
            'id' => $table->id,
        ]);
    }
}
