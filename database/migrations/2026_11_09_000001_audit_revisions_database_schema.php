<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations based on Pak Musawarman's database audit recommendations.
     */
    public function up(): void
    {
        // 1. Audit Poin 1: Hapus kolom foto_face_verification dari tabel users
        if (Schema::hasColumn('users', 'foto_face_verification')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('foto_face_verification');
            });
        }

        // 2. Audit Poin 5: Tambahkan table_token pada tabel tables untuk mitigasi celah IDOR
        if (!Schema::hasColumn('tables', 'table_token')) {
            Schema::table('tables', function (Blueprint $table) {
                $table->string('table_token', 64)->nullable()->unique()->after('nomor_meja');
            });

            // Generate token unik untuk meja-meja yang sudah ada
            $existingTables = DB::table('tables')->get();
            foreach ($existingTables as $tbl) {
                $token = 'tbl_' . Str::random(24);
                DB::table('tables')->where('id', $tbl->id)->update([
                    'table_token' => $token,
                    'qr_code' => url('/dine-in/table/' . $token)
                ]);
            }
        }

        // 3. Audit Poin 4: Tambahkan atribut transaksi kasir pada tabel payments
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'nominal_diterima')) {
                $table->decimal('nominal_diterima', 12, 2)->nullable()->after('status_bayar');
            }
            if (!Schema::hasColumn('payments', 'uang_kembalian')) {
                $table->decimal('uang_kembalian', 12, 2)->nullable()->after('nominal_diterima');
            }
            if (!Schema::hasColumn('payments', 'waktu_transaksi')) {
                $table->timestamp('waktu_transaksi')->nullable()->after('uang_kembalian');
            }
            if (!Schema::hasColumn('payments', 'kasir_id')) {
                $table->foreignId('kasir_id')->nullable()->after('waktu_transaksi')->constrained('users')->onDelete('set null');
            }
        });

        // 4. Audit Poin 3: Hapus tabel redundan sales_reports (diganti query agregasi dinamis)
        Schema::dropIfExists('sales_reports');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate sales_reports
        if (!Schema::hasTable('sales_reports')) {
            Schema::create('sales_reports', function (Blueprint $table) {
                $table->id();
                $table->date('tanggal')->unique();
                $table->integer('total_transaksi')->default(0);
                $table->decimal('total_pendapatan', 15, 2)->default(0.00);
                $table->timestamps();
            });
        }

        // Drop payment audit columns
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'kasir_id')) {
                $table->dropForeign(['kasir_id']);
                $table->dropColumn('kasir_id');
            }
            if (Schema::hasColumn('payments', 'waktu_transaksi')) {
                $table->dropColumn('waktu_transaksi');
            }
            if (Schema::hasColumn('payments', 'uang_kembalian')) {
                $table->dropColumn('uang_kembalian');
            }
            if (Schema::hasColumn('payments', 'nominal_diterima')) {
                $table->dropColumn('nominal_diterima');
            }
        });

        // Drop table_token from tables
        if (Schema::hasColumn('tables', 'table_token')) {
            Schema::table('tables', function (Blueprint $table) {
                $table->dropColumn('table_token');
            });
        }

        // Restore foto_face_verification to users
        if (!Schema::hasColumn('users', 'foto_face_verification')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('foto_face_verification')->nullable()->after('role');
            });
        }
    }
};

