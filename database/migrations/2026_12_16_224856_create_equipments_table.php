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
        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->string('type', 50); // Tipo de equipamento
            $table->string('brand', 50); // Marca do equipamento
            $table->string('model', 50); // Modelo do equipamento
            $table->string('serial_number', 100)->nullable()->index(); // Número de série do equipamento
            $table->string('patrimony_code', 60)->nullable(); // Código de patrimônio  do equipamento
            $table->text('specifications')->nullable(); // Especificações do equipamento
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
