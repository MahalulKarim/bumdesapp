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
        Schema::create('payables', function (Blueprint $table) {
            $table->id();
            // Sambungkan ke ID transaksi pembelian/restock toko (sesuaikan nama tabel indukmu, misal: purchases)
            $table->foreignId('purchase_id')->constrained()->onDelete('cascade'); 
            $table->string('reference_number')->unique(); // Nomor Nota Beli / PO dari Supplier
            $table->string('supplier_name'); // Nama Vendor / Supplier
            $table->integer('total_amount'); // Total harga beli barang
            $table->integer('paid_amount')->default(0); // Uang muka / nominal yang sudah kita bayar
            $table->integer('remaining_amount'); // Sisa utang kita ke supplier
            $table->date('due_date')->nullable(); // Jatuh tempo pembayaran utang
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
        Schema::dropIfExists('payables');
    }
};
