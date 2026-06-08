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
        Schema::table('products', function (Blueprint $table) {
            // bahan_baku = untuk pakan/material (masuk gudang)
            // produk_jual = untuk barang retail (bisa discan di kasir)
            $table->enum('product_type', ['bahan_baku', 'produk_jual'])->default('produk_jual')->after('product_source');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('product_type');
        });
    }
};
