<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Pembayaran QRIS dibuat oleh pelanggan sebelum ada kasir yang memverifikasi,
     * jadi cashier_id harus boleh kosong sampai verifikasi dilakukan.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->foreignId('cashier_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $table->foreignId('cashier_id')->nullable(false)->change();
        });
    }
};
