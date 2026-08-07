<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
    {
        // KITA TIDAK MENYENTUH TABEL PRODUCTS LAGI AGAR AMAN

        // 1. Tabel Induk Pembelian Kulakan
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_code')->unique();
            $table->string('supplier_name')->nullable();
            $table->string('payment_status')->default('tunai'); 
            $table->bigInteger('total_amount')->default(0);
            $table->bigInteger('pay_amount')->default(0);
            $table->bigInteger('debt_amount')->default(0);
            $table->date('date')->nullable();
            $table->date('due_date')->nullable();
            $table->foreignId('user_id')->constrained('users');
          
            $table->timestamps();
        });

        // 2. Tabel Detail Item Pembelian
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->integer('qty');
            $table->bigInteger('cost_price'); // Harga beli item pada nota ini
            $table->bigInteger('subtotal');
           
            $table->timestamps();
        });

        // 3. Tabel Kartu Stok
        Schema::create('stock_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('type', 30); // pembelian, panen, penjualan, penyesuaian
             $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('date'); // Tanggal penyerahan modal
            $table->integer('qty_in')->default(0);
            $table->integer('qty_out')->default(0);
            $table->integer('stock_snapshot');
            $table->bigInteger('cost_price')->default(0); // Nilai modal saat mutasi
            $table->string('reference_reference')->nullable();
            $table->text('notes')->nullable();
           
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_mutations');
        Schema::dropIfExists('purchase_details');
        Schema::dropIfExists('purchases');
    }
};
