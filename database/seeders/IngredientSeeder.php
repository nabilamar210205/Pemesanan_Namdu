<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\MenuIngredient;
use App\Models\IngredientLog;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Ingredients
        $ingredientsData = [
            [
                'kode_bahan' => 'ING-001',
                'nama_bahan' => 'Bijih Kopi Espresso',
                'satuan' => 'gram',
                'stok' => 5000,
                'stok_minimal' => 500,
                'harga_satuan' => 150,
                'deskripsi' => 'Bijih kopi blend Arabika & Robusta roasting medium dark'
            ],
            [
                'kode_bahan' => 'ING-002',
                'nama_bahan' => 'Susu UHT Fresh Milk',
                'satuan' => 'ml',
                'stok' => 10000,
                'stok_minimal' => 2000,
                'harga_satuan' => 20,
                'deskripsi' => 'Susu cair segar pasteurisasi full cream'
            ],
            [
                'kode_bahan' => 'ING-003',
                'nama_bahan' => 'Sirup Gula Aren',
                'satuan' => 'ml',
                'stok' => 3000,
                'stok_minimal' => 500,
                'harga_satuan' => 30,
                'deskripsi' => 'Sirup gula aren murni tanpa pemanis buatan'
            ],
            [
                'kode_bahan' => 'ING-004',
                'nama_bahan' => 'Bubuk Matcha Premium',
                'satuan' => 'gram',
                'stok' => 1000,
                'stok_minimal' => 200,
                'harga_satuan' => 200,
                'deskripsi' => 'Bubuk matcha hijau asli impor Jepang'
            ],
            [
                'kode_bahan' => 'ING-005',
                'nama_bahan' => 'Sirup Buah Peach',
                'satuan' => 'ml',
                'stok' => 2000,
                'stok_minimal' => 300,
                'harga_satuan' => 40,
                'deskripsi' => 'Sirup konsentrat rasa peach'
            ],
            [
                'kode_bahan' => 'ING-006',
                'nama_bahan' => 'Daun Teh Hitam',
                'satuan' => 'gram',
                'stok' => 2000,
                'stok_minimal' => 300,
                'harga_satuan' => 50,
                'deskripsi' => 'Daun teh hitam kualiatas premium'
            ],
            [
                'kode_bahan' => 'ING-007',
                'nama_bahan' => 'Beras Putih Premium',
                'satuan' => 'gram',
                'stok' => 10000,
                'stok_minimal' => 2000,
                'harga_satuan' => 15,
                'deskripsi' => 'Beras putih pulen kualitas super'
            ],
            [
                'kode_bahan' => 'ING-008',
                'nama_bahan' => 'Daging Ayam Fillet',
                'satuan' => 'gram',
                'stok' => 3000,
                'stok_minimal' => 500,
                'harga_satuan' => 45,
                'deskripsi' => 'Fillet dada ayam segar'
            ],
            [
                'kode_bahan' => 'ING-009',
                'nama_bahan' => 'Telur Ayam Negeri',
                'satuan' => 'pcs',
                'stok' => 100,
                'stok_minimal' => 20,
                'harga_satuan' => 2000,
                'deskripsi' => 'Telur ayam segar ukuran sedang'
            ],
            [
                'kode_bahan' => 'ING-010',
                'nama_bahan' => 'Kentang Goreng Beku (Shoestring)',
                'satuan' => 'gram',
                'stok' => 5000,
                'stok_minimal' => 1000,
                'harga_satuan' => 35,
                'deskripsi' => 'French fries potongan shoestring'
            ],
            [
                'kode_bahan' => 'ING-011',
                'nama_bahan' => 'Roti Tawar Tebal',
                'satuan' => 'pcs',
                'stok' => 50,
                'stok_minimal' => 10,
                'harga_satuan' => 1000,
                'deskripsi' => 'Lembaran roti tawar kasino tebal'
            ],
            [
                'kode_bahan' => 'ING-012',
                'nama_bahan' => 'Keju Cheddar Parut',
                'satuan' => 'gram',
                'stok' => 1000,
                'stok_minimal' => 200,
                'harga_satuan' => 80,
                'deskripsi' => 'Blok keju cheddar siap parut'
            ],
            [
                'kode_bahan' => 'ING-013',
                'nama_bahan' => 'Meses Cokelat',
                'satuan' => 'gram',
                'stok' => 1500,
                'stok_minimal' => 300,
                'harga_satuan' => 50,
                'deskripsi' => 'Butiran meses cokelat premium'
            ],
        ];

        $ingredients = [];
        foreach ($ingredientsData as $data) {
            $ing = Ingredient::create($data);
            $ingredients[$data['kode_bahan']] = $ing;

            // Log initial stock
            IngredientLog::create([
                'ingredient_id' => $ing->id,
                'user_id' => null,
                'tipe' => 'masuk',
                'jumlah' => $ing->stok,
                'stok_sebelum' => 0,
                'stok_sesudah' => $ing->stok,
                'keterangan' => 'Stok awal sistem',
            ]);
        }

        // 2. Attach Recipes to Menus
        $recipesMap = [
            'Kopi Susu Gula Aren' => [
                'ING-001' => 18,  // 18g Kopi
                'ING-002' => 120, // 120ml Susu
                'ING-003' => 25,  // 25ml Gula Aren
            ],
            'Americano' => [
                'ING-001' => 18,  // 18g Kopi
            ],
            'Cafe Latte' => [
                'ING-001' => 18,  // 18g Kopi
                'ING-002' => 150, // 150ml Susu
            ],
            'Matcha Latte' => [
                'ING-004' => 15,  // 15g Matcha
                'ING-002' => 150, // 150ml Susu
            ],
            'Iced Peach Tea' => [
                'ING-006' => 10,  // 10g Daun Teh
                'ING-005' => 30,  // 30ml Sirup Peach
            ],
            'Nasi Goreng Namdu' => [
                'ING-007' => 150, // 150g Beras
                'ING-008' => 50,  // 50g Ayam
                'ING-009' => 1,   // 1 pcs Telur
            ],
            'French Fries' => [
                'ING-010' => 150, // 150g Kentang
            ],
            'Roti Bakar Cokelat Keju' => [
                'ING-011' => 2,   // 2 pcs Roti
                'ING-012' => 30,  // 30g Keju
                'ING-013' => 25,  // 25g Meses
            ],
        ];

        foreach ($recipesMap as $menuName => $recipeItems) {
            $menu = Menu::where('nama_menu', $menuName)->first();
            if (!$menu) continue;

            foreach ($recipeItems as $kodeBahan => $jumlah) {
                if (isset($ingredients[$kodeBahan])) {
                    MenuIngredient::create([
                        'menu_id' => $menu->id,
                        'ingredient_id' => $ingredients[$kodeBahan]->id,
                        'jumlah_dibutuhkan' => $jumlah,
                        'catatan' => null
                    ]);
                }
            }
        }
    }
}
