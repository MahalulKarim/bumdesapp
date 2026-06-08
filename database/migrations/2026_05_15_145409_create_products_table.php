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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('sku')->unique();
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(5);
            $table->string('product_source')->nullable();
            
            // Harga Modal
            $table->decimal('purchase_price', 15, 2); 
            
            // Variasi Harga Jual
            $table->decimal('price_common', 15, 2); // Harga Umum
            $table->decimal('price_member', 15, 2); // Harga Khusus Member
            $table->decimal('price_wholesale', 15, 2); // Harga Grosir

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
