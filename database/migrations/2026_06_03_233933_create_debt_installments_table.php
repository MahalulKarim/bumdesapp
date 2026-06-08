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
        Schema::create('debt_installments', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel utang utama
            $table->foreignId('third_party_debt_id')->constrained('third_party_debts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); // Siapa admin yang mencatat
            $table->bigInteger('amount_paid'); // Nominal angsuran
            $table->date('payment_date'); // Tanggal bayar cicilan
            $table->string('reference_proof')->nullable(); // Nota / Nomor bukti bayar
            $table->text('note')->nullable(); // Catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debt_installments');
    }
};
