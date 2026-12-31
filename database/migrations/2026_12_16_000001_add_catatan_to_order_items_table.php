<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('order_items', 'catatan')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->string('catatan', 255)->nullable()->after('harga');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('order_items', 'catatan')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropColumn('catatan');
            });
        }
    }
};
