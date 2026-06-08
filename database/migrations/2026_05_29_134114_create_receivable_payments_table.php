<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('receivable_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receivable_id')->constrained()->onDelete('cascade');
            $table->string('payment_code')->unique(); // Kode transaksi angsuran misal: PAY-REC-0001
            $table->integer('amount_paid'); // Nominal angsuran yang dibayarkan saat itu
            $table->date('payment_date');
            $table->string('payment_method')->default('cash'); // cash, transfer, dll
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivable_payments');
    }
};
