<?php

namespace Tests\Feature;

use App\Models\CafeTable;
use App\Models\Menu;
use App\Models\User;
use Database\Seeders\TableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TableManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_table_seeder_seeds_50_available_tables(): void
    {
        $this->seed(TableSeeder::class);

        $this->assertDatabaseCount('cafe_tables', 50);
        $this->assertSame(50, CafeTable::available()->count());
        $this->assertSame(0, CafeTable::occupied()->count());
        $this->assertDatabaseHas('cafe_tables', ['table_number' => 1, 'status' => 'available']);
        $this->assertDatabaseHas('cafe_tables', ['table_number' => 50, 'status' => 'available']);
    }

    public function test_buyer_payment_page_renders_50_tables_with_accessible_buttons(): void
    {
        $this->seed(TableSeeder::class);
        CafeTable::where('table_number', 8)->update(['status' => 'occupied']);

        $response = $this->get(route('pembayaran'));

        $response->assertOk();
        $response->assertSee('aria-label="Meja 1, Tersedia"', false);
        $response->assertSee('aria-label="Meja 8, Terisi"', false);
        $response->assertSee('aria-label="Meja 50, Tersedia"', false);
    }

    public function test_tables_status_endpoint_returns_50_tables(): void
    {
        $this->seed(TableSeeder::class);
        CafeTable::whereIn('table_number', [3, 12])->update(['status' => 'occupied']);

        $response = $this->getJson(route('tables.status'));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'available_count' => 48,
                'occupied_count' => 2,
                'total' => 50,
            ])
            ->assertJsonCount(50, 'tables');
    }

    public function test_dine_in_checkout_requires_available_table_and_marks_it_occupied(): void
    {
        $this->seed(TableSeeder::class);
        $menu = Menu::create([
            'kategori' => 'kopi',
            'nama' => 'Kopi Butter',
            'harga' => 18000,
            'is_available' => true,
        ]);

        // Missing table_number fails for dine-in
        $missingTableResp = $this->postJson(route('pembayaran.checkout'), [
            'customer_name' => 'Dinda',
            'order_type' => 'dine-in',
            'payment_method' => 'Tunai di Kasir',
            'items' => [
                ['id' => $menu->id, 'name' => $menu->nama, 'price' => 18000, 'qty' => 1],
            ],
        ]);
        $missingTableResp->assertStatus(422)
            ->assertJsonValidationErrors(['table_number']);

        // Occupied table fails with conflict
        CafeTable::where('table_number', 5)->update(['status' => 'occupied']);
        $occupiedResp = $this->postJson(route('pembayaran.checkout'), [
            'customer_name' => 'Dinda',
            'order_type' => 'dine-in',
            'table_number' => 5,
            'payment_method' => 'Tunai di Kasir',
            'items' => [
                ['id' => $menu->id, 'name' => $menu->nama, 'price' => 18000, 'qty' => 1],
            ],
        ]);
        $occupiedResp->assertStatus(422)
            ->assertJson([
                'success' => false,
                'table_conflict' => true,
            ]);

        // Available table succeeds and flips to occupied
        $successResp = $this->postJson(route('pembayaran.checkout'), [
            'customer_name' => 'Dinda',
            'order_type' => 'dine-in',
            'table_number' => 8,
            'payment_method' => 'Tunai di Kasir',
            'items' => [
                ['id' => $menu->id, 'name' => $menu->nama, 'price' => 18000, 'qty' => 2],
            ],
        ]);
        $successResp->assertOk()
            ->assertJson([
                'success' => true,
                'order' => [
                    'table_number' => '8',
                    'order_type' => 'dine_in',
                ],
            ]);

        $this->assertDatabaseHas('cafe_tables', ['table_number' => 8, 'status' => 'occupied']);
        $this->assertDatabaseHas('orders', ['customer_name' => 'Dinda', 'table_number' => '8', 'order_type' => 'dine_in']);
    }

    public function test_take_away_checkout_succeeds_without_table_number(): void
    {
        $this->seed(TableSeeder::class);
        $menu = Menu::create([
            'kategori' => 'minuman',
            'nama' => 'Teh Tarik',
            'harga' => 18000,
            'is_available' => true,
        ]);

        $resp = $this->postJson(route('pembayaran.checkout'), [
            'customer_name' => 'Budi',
            'order_type' => 'take-away',
            'table_number' => null,
            'payment_method' => 'Tunai di Kasir',
            'items' => [
                ['id' => $menu->id, 'name' => $menu->nama, 'price' => 18000, 'qty' => 1],
            ],
        ]);

        $resp->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('orders', ['customer_name' => 'Budi', 'order_type' => 'take_away', 'table_number' => null]);
        $this->assertSame(50, CafeTable::available()->count());
    }

    public function test_admin_can_view_toggle_and_reset_tables(): void
    {
        $this->seed(TableSeeder::class);
        $admin = User::factory()->create();

        // Guest redirected
        $this->get(route('admin.tables.index'))->assertRedirect(route('admin.login'));

        // Authenticated admin sees page
        $this->actingAs($admin)
            ->get(route('admin.tables.index'))
            ->assertOk()
            ->assertSee('Kelola Meja')
            ->assertSee('Kosongkan Semua Meja');

        // Toggle table 12 -> occupied
        $toggleResp = $this->actingAs($admin)
            ->patchJson(route('admin.tables.toggle', ['tableNumber' => 12]));

        $toggleResp->assertOk()
            ->assertJson([
                'success' => true,
                'table' => ['table_number' => 12, 'status' => 'occupied'],
                'available_count' => 49,
                'occupied_count' => 1,
            ]);
        $this->assertDatabaseHas('cafe_tables', ['table_number' => 12, 'status' => 'occupied']);

        // Toggle table 12 -> available
        $toggleBackResp = $this->actingAs($admin)
            ->patchJson(route('admin.tables.toggle', ['tableNumber' => 12]));
        $toggleBackResp->assertOk()
            ->assertJson([
                'success' => true,
                'table' => ['table_number' => 12, 'status' => 'available'],
                'available_count' => 50,
                'occupied_count' => 0,
            ]);

        // Occupy several tables then reset all
        CafeTable::whereIn('table_number', [1, 2, 3, 25, 50])->update(['status' => 'occupied']);
        $resetResp = $this->actingAs($admin)
            ->postJson(route('admin.tables.reset'));

        $resetResp->assertOk()
            ->assertJson([
                'success' => true,
                'available_count' => 50,
                'occupied_count' => 0,
            ]);
        $this->assertSame(50, CafeTable::available()->count());
    }

    public function test_cancelling_unpaid_qris_dine_in_order_releases_table(): void
    {
        $this->seed(TableSeeder::class);
        $menu = Menu::create([
            'kategori' => 'kopi',
            'nama' => 'Kopi Butter',
            'harga' => 18000,
            'is_available' => true,
        ]);

        $checkoutResp = $this->postJson(route('pembayaran.checkout'), [
            'customer_name' => 'Rina',
            'order_type' => 'dine-in',
            'table_number' => 15,
            'payment_method' => 'QRIS Dinamis',
            'items' => [
                ['id' => $menu->id, 'name' => $menu->nama, 'price' => 18000, 'qty' => 1],
            ],
        ]);
        $checkoutResp->assertOk();
        $this->assertDatabaseHas('cafe_tables', ['table_number' => 15, 'status' => 'occupied']);

        $orderId = $checkoutResp->json('order.order_id');
        $cancelResp = $this->postJson(route('pembayaran.cancel'), ['order_id' => $orderId]);
        $cancelResp->assertOk()->assertJson(['success' => true, 'deleted' => true]);

        $this->assertDatabaseHas('cafe_tables', ['table_number' => 15, 'status' => 'available']);
    }
}
