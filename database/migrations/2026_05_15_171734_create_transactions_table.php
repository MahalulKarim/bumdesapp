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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique(); // Contoh: INV-20240516-0001
            $table->decimal('total_price', 15, 2);    // Total belanja
            $table->decimal('pay_amount', 15, 2);     // Uang yang dibayarkan
            $table->decimal('change_amount', 15, 2);  // Kembalian
            $table->foreignId('user_id')->constrained(); // ID Kasir yang login
         
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
