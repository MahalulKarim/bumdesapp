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
        Schema::create('biological_assets', function (Blueprint $table) {
            $table->id();

          $table->foreignId('user_id')->constrained();
            $table->string('batch_code')->unique(); 
            $table->string('name');                // Contoh: Benih Lele Sangkuriang, Ayam Coklat
            
            // Menggunakan decimal(15,4) untuk presisi tonase/berat
            $table->decimal('initial_quantity', 15, 4);   // Contoh input: 3.5000
            $table->decimal('current_quantity', 15, 4);   // Sisa saat ini setelah mortalitas/panen
            $table->string('unit', 50);                   // Contoh: 'ton', 'kg', 'ekor'
            
            $table->bigInteger('purchase_cost');   
            $table->bigInteger('salvage_value');   // Bisa diisi 0 jika benih ikan dianggap habis tanpa nilai sisa
            $table->date('purchase_date');         
            $table->integer('estimated_life');     // Umur sik
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biological_assets');
    }
};
