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
        Schema::create('receivables', function (Blueprint $table) {
            $table->id();
           // KUNCI UTAMA: Sambungkan langsung ke ID Transaksi POS
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade'); 
            $table->string('reference_invoice')->unique(); // Tetap pertahankan untuk pencarian cepat
            $table->integer('total_amount'); // Total belanjaan
            $table->integer('paid_amount')->default(0); // Total yang sudah diangsur
            $table->integer('remaining_amount'); // Sisa utang
            $table->date('due_date')->nullable(); // Jatuh tempo
            $table->enum('status', ['belum_bayar', 'dicicil', 'lunas'])->default('belum_bayar');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivables');
    }
};
