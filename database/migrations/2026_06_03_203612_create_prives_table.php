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
        Schema::create('prives', function (Blueprint $table) {
            $table->id();
            $table->string('prive_code')->unique(); // Contoh: PRV-20260603-001
            $table->string('destination'); // Keperluan penarikan / nama penarik
            $table->decimal('amount', 15, 2); // Nominal penarikan
            $table->date('date'); // Tanggal penarikan
            $table->text('description')->nullable(); // Keterangan tambahan
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Siapa admin yang mencatat
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prives');
    }
};
