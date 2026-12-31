<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Ingredient;
use App\Models\MenuIngredient;
use App\Models\IngredientLog;
use App\Models\Order;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RecipeStockManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;
    protected Table $table;
    protected Menu $menu;
    protected Ingredient $coffeeIngredient;
    protected Ingredient $milkIngredient;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Admin User
        $this->admin = User::firstOrCreate(['email' => 'admin_test@test.com'], [
            'name' => 'Admin Test',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Create Table
        $this->table = Table::firstOrCreate(['nomor_meja' => 'Meja Test 99'], [
            'status_meja' => 'kosong'
        ]);

        // Create Category & Menu
        $category = Category::create(['nama_kategori' => 'Coffee']);
        $this->menu = Menu::create([
            'category_id' => $category->id,
            'nama_menu' => 'Es Kopi Susu',
            'harga' => 20000,
            'stok' => 50,
            'status' => 'tersedia'
        ]);

        // Create Raw Materials
        $this->coffeeIngredient = Ingredient::create([
            'kode_bahan' => 'ING-TEST-01',
            'nama_bahan' => 'Biji Kopi Espresso',
            'satuan' => 'gram',
            'stok' => 100, // 100 gram
            'stok_minimal' => 20,
            'harga_satuan' => 100,
        ]);

        $this->milkIngredient = Ingredient::create([
            'kode_bahan' => 'ING-TEST-02',
            'nama_bahan' => 'Susu UHT',
            'satuan' => 'ml',
            'stok' => 1000, // 1000 ml
            'stok_minimal' => 200,
            'harga_satuan' => 20,
        ]);

        // Recipe: 1 Es Kopi Susu requires 18g Biji Kopi + 100ml Susu UHT
        MenuIngredient::create([
            'menu_id' => $this->menu->id,
            'ingredient_id' => $this->coffeeIngredient->id,
            'jumlah_dibutuhkan' => 18,
        ]);

        MenuIngredient::create([
            'menu_id' => $this->menu->id,
            'ingredient_id' => $this->milkIngredient->id,
            'jumlah_dibutuhkan' => 100,
        ]);
    }

    public function test_admin_can_view_and_create_ingredient(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.ingredients.index'));
        $response->assertStatus(200);
        $response->assertSee('Biji Kopi Espresso');

        $storeResponse = $this->actingAs($this->admin)->post(route('admin.ingredients.store'), [
            'nama_bahan' => 'Sirup Vanila',
            'satuan' => 'ml',
            'stok' => 500,
            'stok_minimal' => 50,
            'harga_satuan' => 50,
        ]);

        $storeResponse->assertRedirect(route('admin.ingredients.index'));
        $this->assertDatabaseHas('ingredients', [
            'nama_bahan' => 'Sirup Vanila',
            'stok' => 500,
        ]);
    }

    public function test_automatic_stock_deduction_on_checkout(): void
    {
        // Simulate scanned table session
        session(['table_id' => $this->table->id]);

        $cart = [
            ['id' => $this->menu->id, 'qty' => 2]
        ];

        // 2 portions require:
        // Biji Kopi: 2 * 18 = 36 gram -> remaining stock: 100 - 36 = 64
        // Susu UHT: 2 * 100 = 200 ml -> remaining stock: 1000 - 200 = 800

        $response = $this->post(route('pelanggan.checkout'), [
            'cart_items' => json_encode($cart),
            'nama_pemesan' => 'Budi Testing',
            'metode_bayar' => 'tunai',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', ['nama_pemesan' => 'Budi Testing']);

        // Assert Raw Material stock reduced
        $this->assertEquals(64, $this->coffeeIngredient->fresh()->stok);
        $this->assertEquals(800, $this->milkIngredient->fresh()->stok);

        // Assert Audit Logs created
        $this->assertDatabaseHas('ingredient_logs', [
            'ingredient_id' => $this->coffeeIngredient->id,
            'tipe' => 'keluar',
            'jumlah' => 36,
            'stok_sesudah' => 64,
        ]);
    }

    public function test_checkout_fails_when_raw_material_stock_insufficient(): void
    {
        session(['table_id' => $this->table->id]);

        // Attempt to order 10 portions:
        // Requires 10 * 18 = 180g Biji Kopi (we only have 100g)
        $cart = [
            ['id' => $this->menu->id, 'qty' => 10]
        ];

        $response = $this->post(route('pelanggan.checkout'), [
            'cart_items' => json_encode($cart),
            'nama_pemesan' => 'User Rakus',
            'metode_bayar' => 'tunai',
        ]);

        $response->assertSessionHas('error');
        // Stock should remain untouched
        $this->assertEquals(100, $this->coffeeIngredient->fresh()->stok);
    }

    public function test_stock_restoration_on_order_deletion(): void
    {
        session(['table_id' => $this->table->id]);

        // Place order for 1 portion
        $cart = [['id' => $this->menu->id, 'qty' => 1]];
        $this->post(route('pelanggan.checkout'), [
            'cart_items' => json_encode($cart),
            'nama_pemesan' => 'Order To Delete',
            'metode_bayar' => 'tunai',
        ]);

        $order = Order::where('nama_pemesan', 'Order To Delete')->first();
        $this->assertEquals(82, $this->coffeeIngredient->fresh()->stok);

        // Admin deletes order
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.orders.destroy', $order->id));
        $deleteResponse->assertRedirect();

        // Stock restored back to 100
        $this->assertEquals(100, $this->coffeeIngredient->fresh()->stok);
    }
}
