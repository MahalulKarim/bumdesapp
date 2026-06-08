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
        Schema::table('third_party_debts', function (Blueprint $table) {
            // Menambahkan kolom date setelah kolom amount
            $table->date('date')->after('amount')->nullable(); 
        });
    }

    public function down(): void
    {
        Schema::table('third_party_debts', function (Blueprint $table) {
            $table->dropColumn('date');
        });
    }
};
