<?php

use App\Enums\ServiceOrderStatus;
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
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 20)->unique(); // Ex: OS-2026-0001
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('equipment_id')->constrained('equipments')->restrictOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();

            $table->string('status', 30)->default(ServiceOrderStatus::OPEN->value)->index();

            // Dados de entrada / triagem
            $table->text('reported_defect'); // Defeito relatado pelo cliente
            $table->string('device_password', 100)->nullable(); // Senha do SO ou BIOS
            $table->text('accessories_included')->nullable(); // Ex: Fonte original, mochila
            $table->text('physical_condition')->nullable(); // Checklist visual: riscos, tela trincada

            // Laudo e execução técnica
            $table->text('technical_diagnosis')->nullable(); // Laudo técnico encontrado na bancada
            $table->text('solution_applied')->nullable(); // Procedimento realizado
            $table->text('internal_notes')->nullable(); // Observações visíveis apenas para a equipe

            // Totais financeiros da OS
            $table->decimal('products_total', 10, 2)->default(0);
            $table->decimal('services_total', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);

            // Prazos e garantia
            $table->integer('warranty_days')->default(90);
            $table->date('estimated_completion_date')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
