<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Administrator Namdu',
            'email' => 'admin@namdu.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir Namdu',
            'email' => 'kasir@namdu.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        User::create([
            'name' => 'Kitchen Namdu',
            'email' => 'kitchen@namdu.com',
            'password' => Hash::make('password'),
            'role' => 'kitchen',
        ]);

        User::create([
            'name' => 'Bar Namdu',
            'email' => 'bar@namdu.com',
            'password' => Hash::make('password'),
            'role' => 'bar',
        ]);

        User::create([
            'name' => 'Host Lapangan Namdu',
            'email' => 'host@namdu.com',
            'password' => Hash::make('password'),
            'role' => 'host',
        ]);


        // 2. Seed Categories
        $coffee = Category::create(['nama_kategori' => 'Coffee', 'station' => 'bar']);
        $nonCoffee = Category::create(['nama_kategori' => 'Non-Coffee', 'station' => 'bar']);
        $food = Category::create(['nama_kategori' => 'Food', 'station' => 'kitchen']);
        $snack = Category::create(['nama_kategori' => 'Snack', 'station' => 'kitchen']);

        // 3. Seed Menus
        // Coffee
        Menu::create([
            'category_id' => $coffee->id,
            'nama_menu' => 'Kopi Susu Gula Aren',
            'deskripsi' => 'Espresso dengan susu segar dan sirup gula aren pilihan.',
            'harga' => 18000.00,
            'gambar' => 'menus/24TUlqj4pB3HYESWRGK2NngO1tRQ1uWDarOwPUZX.webp',
            'stok' => 50,
            'status' => 'tersedia'
        ]);

        Menu::create([
            'category_id' => $coffee->id,
            'nama_menu' => 'Americano',
            'deskripsi' => 'Espresso shot ganda dengan air mineral panas atau dingin.',
            'harga' => 15000.00,
            'gambar' => 'menus/2KDTQ6cnsLwDLr19NJWcmvCYaeMlDEZ6OZYaGJwB.webp',
            'stok' => 100,
            'status' => 'tersedia'
        ]);

        Menu::create([
            'category_id' => $coffee->id,
            'nama_menu' => 'Cafe Latte',
            'deskripsi' => 'Espresso dengan steamed milk lembut dan foam tipis.',
            'harga' => 20000.00,
            'gambar' => 'menus/4pHPHWzziQBdjVT3HLqJzMPNKXrZmr5mdFJLytCI.jpg',
            'stok' => 40,
            'status' => 'tersedia'
        ]);

        // Non-Coffee
        Menu::create([
            'category_id' => $nonCoffee->id,
            'nama_menu' => 'Matcha Latte',
            'deskripsi' => 'Bubuk matcha premium Jepang dengan susu segar hangat atau dingin.',
            'harga' => 22000.00,
            'gambar' => 'menus/8FpDgTu2RUqT0eUQB6Ob0dG1wSgakjLCxFqOcu1u.webp',
            'stok' => 30,
            'status' => 'tersedia'
        ]);

        Menu::create([
            'category_id' => $nonCoffee->id,
            'nama_menu' => 'Iced Peach Tea',
            'deskripsi' => 'Teh hitam segar rasa buah persik manis dengan potongan buah.',
            'harga' => 17000.00,
            'gambar' => 'menus/AWYvOjBMBSRnTymjNjtQSIr1fFWnMSOxivNlDH6l.webp',
            'stok' => 60,
            'status' => 'tersedia'
        ]);

        // Food
        Menu::create([
            'category_id' => $food->id,
            'nama_menu' => 'Nasi Goreng Namdu',
            'deskripsi' => 'Nasi goreng khas Namdu dengan telur mata sapi, ayam suwir, dan kerupuk.',
            'harga' => 25000.00,
            'gambar' => 'menus/eGas28YHpBrNXgNBbarohF0rdnLH0wxFUfoZYBkk.webp',
            'stok' => 20,
            'status' => 'tersedia'
        ]);

        Menu::create([
            'category_id' => $food->id,
            'nama_menu' => 'Mie Goreng Spesial',
            'deskripsi' => 'Mie goreng bumbu rempah dengan telur, bakso, dan sayuran segar.',
            'harga' => 22000.00,
            'gambar' => 'menus/eMxAablByZT4pTl5V6SpFJxCLzEe5PqQrYp0moKB.webp',
            'stok' => 25,
            'status' => 'tersedia'
        ]);

        // Snack
        Menu::create([
            'category_id' => $snack->id,
            'nama_menu' => 'French Fries',
            'deskripsi' => 'Kentang goreng renyah bumbu garam gurih dengan saus sambal.',
            'harga' => 15000.00,
            'gambar' => 'menus/mCPNkqDNrusHfWHQ9I1WL6FCT0sDBXoZcjsXayzC.webp',
            'stok' => 40,
            'status' => 'tersedia'
        ]);

        Menu::create([
            'category_id' => $snack->id,
            'nama_menu' => 'Roti Bakar Cokelat Keju',
            'deskripsi' => 'Roti bakar empuk diisi meses cokelat dan taburan keju cheddar parut melimpah.',
            'harga' => 18000.00,
            'gambar' => 'menus/pZmhh74HBT9asWxX1sBTMC2iTgzMGwNTDuZUCVo3.webp',
            'stok' => 15,
            'status' => 'tersedia'
        ]);

        // 4. Seed Tables
        for ($i = 1; $i <= 10; $i++) {
            Table::create([
                'nomor_meja' => 'Meja ' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'qr_code' => null,
                'status_meja' => 'kosong',
            ]);
        }

        // 5. Seed Ingredients & Recipes
        $this->call(IngredientSeeder::class);
    }
}
