<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('categories', 'station')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('station', 20)->default('kitchen')->after('nama_kategori');
            });

            DB::table('categories')
                ->whereIn('nama_kategori', ['Coffee', 'Non-Coffee'])
                ->update(['station' => 'bar']);

            DB::table('categories')
                ->whereIn('nama_kategori', ['Food', 'Snack'])
                ->update(['station' => 'kitchen']);
        }

        if (!Schema::hasColumn('order_items', 'status_item')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->string('status_item', 30)->default('diproses')->after('harga');
            });

            // Sync existing completed/ready orders so historical items match parent order status
            DB::statement("
                UPDATE order_items oi
                INNER JOIN orders o ON o.id = oi.order_id
                SET oi.status_item = CASE
                    WHEN o.status_order IN ('siap_diambil', 'selesai') THEN o.status_order
                    ELSE 'diproses'
                END
            ");
        }

        // Update kitchen user display name and ensure dedicated bar account exists
        DB::table('users')
            ->where('email', 'kitchen@namdu.com')
            ->update(['name' => 'Kitchen Namdu']);

        $barExists = DB::table('users')->where('email', 'bar@namdu.com')->exists();
        if (!$barExists) {
            DB::table('users')->insert([
                'name' => 'Bar Namdu',
                'email' => 'bar@namdu.com',
                'password' => Hash::make('password'),
                'role' => 'bar',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('order_items', 'status_item')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('status_item');
            });
        }

        if (Schema::hasColumn('categories', 'station')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('station');
            });
        }
    }
};
