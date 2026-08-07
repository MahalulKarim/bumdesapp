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
        Schema::create('biological_asset_mutations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('biological_asset_id')->constrained('biological_assets')->onDelete('cascade');
            $table->string('type');                       // 'mortalitas', 'panen_sebagian', 'penyesuaian'
            $table->decimal('quantity', 15, 4);           // Jumlah penyusutan/mutasi (Contoh: 0.2500)
            $table->bigInteger('loss_value');             // Nilai kerugian dalam Rupiah
            $table->date('mutation_date');         
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biological_asset_mutations');
    }
};
