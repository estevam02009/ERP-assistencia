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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // Nome do serviço
            $table->text('description')->nullable(); // Descrição do serviço
            $table->decimal('base_price', 10, 2)->nullable(); // Preço do serviço
            $table->integer('estimated_minutes')->nullable(); // Tempo estimado em minutos para a execução do serviço
            $table->integer('warranty_days')->default(90); // Garantia do serviço em dias
            $table->boolean('is_active')->default(true); // Indica se o serviço está ativo ou inativo
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
