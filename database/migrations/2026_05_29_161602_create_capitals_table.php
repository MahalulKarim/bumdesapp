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
        Schema::create('capitals', function (Blueprint $table) {
            $table->id();
            $table->string('capital_code')->unique(); // Contoh: MDL-20260001
            $table->string('source'); // Contoh: "Pemerintah Desa", "Investor A"
            $table->decimal('amount', 15, 2); // Nominal modal uang mentah
            $table->date('date'); // Tanggal penyerahan modal
            $table->text('description')->nullable(); // Catatan tambahan
            $table->foreignId('user_id')->constrained('users'); // Siapa admin yang input
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capitals');
    }
};
