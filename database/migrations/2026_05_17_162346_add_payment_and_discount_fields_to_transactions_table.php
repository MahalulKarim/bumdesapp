<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
           $table->enum('payment_method', ['cash', 'transfer','qris'])->default('cash')->after('invoice_code');
            $table->enum('payment_status', ['lunas', 'kredit'])->default('lunas')->after('payment_method');
            $table->integer('discount_amount')->default(0)->after('total_price'); // Menyimpan nominal diskon (Rp)
            $table->integer('grand_total')->default(0)->after('discount_amount'); // Total setelah diskon (Total - Diskon)
            $table->integer('debt_amount')->default(0)->after('change_amount');   // Sisa utang jika kredit (Grand Total - Bayar Awal)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            //
            $table->dropColumn(['payment_method', 'payment_status', 'discount_amount', 'grand_total', 'debt_amount']);
        });
    }
};
