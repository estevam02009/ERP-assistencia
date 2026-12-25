<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ServiceOrderItemType;
use App\Enums\ServiceOrderStatus;
use App\Enums\StockMovementType;
use App\Enums\TransactionType;
use App\Models\FinancialTransaction;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\ServiceOrderLog;
use DomainException;
use Illuminate\Support\Facades\DB;

class ServiceOrderService
{
    public function __construct(
        protected StockService $stockService
    ) {}

    /**
     * Abre uma nova Ordem de Serviço com numeração sequencial anual e log inicial.
     */
    public function createOrder(array $data, int $createdByUserId): ServiceOrder
    {
        return DB::transaction(function () use ($data, $createdByUserId) {
            $orderNumber = $this->generateNextOrderNumber();

            $order = ServiceOrder::create([
                'order_number' => $orderNumber,
                'customer_id' => $data['customer_id'],
                'equipment_id' => $data['equipment_id'],
                'technician_id' => $data['technician_id'] ?? null,
                'created_by' => $createdByUserId,
                'status' => ServiceOrderStatus::OPEN,
                'reported_defect' => $data['reported_defect'],
                'device_password' => $data['device_password'] ?? null,
                'accessories_included' => $data['accessories_included'] ?? null,
                'physical_condition' => $data['physical_condition'] ?? null,
                'estimated_completion_date' => $data['estimated_completion_date'] ?? null,
                'warranty_days' => $data['warranty_days'] ?? 90,
            ]);

            ServiceOrderLog::create([
                'service_order_id' => $order->id,
                'user_id' => $createdByUserId,
                'from_status' => null,
                'to_status' => ServiceOrderStatus::OPEN,
                'notes' => 'Ordem de Serviço aberta na recepção.',
            ]);

            return $order;
        });
    }

    /**
     * Adiciona uma peça ou serviço à OS, baixa estoque se já estiver aprovada e recalcula totais.
     */
    public function addItem(
        ServiceOrder $order,
        ServiceOrderItemType $type,
        int $referenceId,
        int $quantity = 1,
        ?float $customUnitPrice = null,
        ?int $userId = null
    ): ServiceOrderItem {
        if (in_array($order->status, [ServiceOrderStatus::DELIVERED, ServiceOrderStatus::CANCELED], true)) {
            throw new DomainException('Não é possível adicionar itens a uma OS já entregue ou cancelada.');
        }

        return DB::transaction(function () use ($order, $type, $referenceId, $quantity, $customUnitPrice, $userId) {
            if ($type === ServiceOrderItemType::PRODUCT) {
                $product = Product::findOrFail($referenceId);
                $unitPrice = $customUnitPrice ?? (float) $product->sale_price;
                $description = $product->name;
                $productId = $product->id;
                $serviceId = null;
            } else {
                $service = Service::findOrFail($referenceId);
                $unitPrice = $customUnitPrice ?? (float) $service->base_price;
                $description = $service->name;
                $productId = null;
                $serviceId = $service->id;
            }

            $item = $order->items()->create([
                'item_type' => $type,
                'product_id' => $productId,
                'service_id' => $serviceId,
                'description' => $description,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => round($unitPrice * $quantity, 2),
                'stock_deducted' => false,
            ]);

            // Se a OS já está em status que retém peças, baixa o estoque imediatamente
            if ($type === ServiceOrderItemType::PRODUCT && $order->status->holdsStock()) {
                $this->deductItemStock($order, $item, $userId);
            }

            $this->recalculateTotals($order);

            return $item;
        });
    }

    /**
     * Remove um item da OS e estorna o estoque caso já tenha sido baixado.
     */
    public function removeItem(ServiceOrderItem $item, ?int $userId = null): void
    {
        $order = $item->serviceOrder;

        if (in_array($order->status, [ServiceOrderStatus::DELIVERED, ServiceOrderStatus::CANCELED], true)) {
            throw new DomainException('Não é possível remover itens de uma OS já entregue ou cancelada.');
        }

        DB::transaction(function () use ($item, $order, $userId) {
            if ($item->item_type === ServiceOrderItemType::PRODUCT && $item->stock_deducted && $item->product) {
                $this->stockService->move(
                    product: $item->product,
                    type: StockMovementType::RETURN_OS,
                    quantity: $item->quantity,
                    userId: $userId,
                    serviceOrderId: $order->id,
                    reason: "Remoção de item da {$order->order_number}"
                );
            }

            $item->delete();
            $this->recalculateTotals($order);
        });
    }

    /**
     * Altera o status da OS, gerenciando baixa ou estorno de estoque e gravando log de auditoria.
     */
    public function changeStatus(
        ServiceOrder $order,
        ServiceOrderStatus $newStatus,
        ?int $userId = null,
        ?string $notes = null
    ): ServiceOrder {
        if ($order->status === $newStatus) {
            return $order;
        }

        if ($order->status === ServiceOrderStatus::DELIVERED) {
            throw new DomainException('Uma Ordem de Serviço já entregue não pode ter seu status alterado.');
        }

        return DB::transaction(function () use ($order, $newStatus, $userId, $notes) {
            $oldStatus = $order->status;

            // 1. Se o novo status exige retenção de peças, baixa itens pendentes
            if ($newStatus->holdsStock()) {
                $order->load('items.product');
                foreach ($order->items as $item) {
                    if ($item->item_type === ServiceOrderItemType::PRODUCT && ! $item->stock_deducted) {
                        $this->deductItemStock($order, $item, $userId);
                    }
                }
            }

            // 2. Se a OS foi cancelada, estorna todas as peças já baixadas
            if ($newStatus === ServiceOrderStatus::CANCELED) {
                $order->load('items.product');
                foreach ($order->items as $item) {
                    if ($item->item_type === ServiceOrderItemType::PRODUCT && $item->stock_deducted && $item->product) {
                        $this->stockService->move(
                            product: $item->product,
                            type: StockMovementType::RETURN_OS,
                            quantity: $item->quantity,
                            userId: $userId,
                            serviceOrderId: $order->id,
                            reason: "Estorno por cancelamento da {$order->order_number}"
                        );
                        $item->update(['stock_deducted' => false]);
                    }
                }
            }

            // 3. Atualiza timestamps de marcos do ciclo de vida
            $updates = ['status' => $newStatus];

            if ($newStatus === ServiceOrderStatus::APPROVED && $order->approved_at === null) {
                $updates['approved_at'] = now();
            }

            if ($newStatus === ServiceOrderStatus::COMPLETED && $order->completed_at === null) {
                $updates['completed_at'] = now();
            }

            $order->update($updates);

            ServiceOrderLog::create([
                'service_order_id' => $order->id,
                'user_id' => $userId,
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'notes' => $notes,
            ]);

            return $order->fresh();
        });
    }

    /**
     * Finaliza a entrega ao cliente e gera o lançamento financeiro no caixa/contas a receber.
     */
    public function deliverAndBill(
        ServiceOrder $order,
        PaymentMethod $paymentMethod,
        bool $isPaidNow = true,
        ?string $dueDate = null,
        ?int $userId = null
    ): ServiceOrder {
        if ($order->status === ServiceOrderStatus::DELIVERED) {
            throw new DomainException('Esta Ordem de Serviço já foi entregue e faturada.');
        }

        if ($order->status === ServiceOrderStatus::CANCELED) {
            throw new DomainException('Não é possível faturar uma Ordem de Serviço cancelada.');
        }

        return DB::transaction(function () use ($order, $paymentMethod, $isPaidNow, $dueDate, $userId) {
            // Garante que as peças foram baixadas antes da entrega
            if (! $order->status->holdsStock()) {
                $this->changeStatus($order, ServiceOrderStatus::COMPLETED, $userId, 'Conclusão automática na entrega.');
                $order->refresh();
            }

            $oldStatus = $order->status;

            $order->update([
                'status' => ServiceOrderStatus::DELIVERED,
                'completed_at' => $order->completed_at ?? now(),
                'delivered_at' => now(),
            ]);

            ServiceOrderLog::create([
                'service_order_id' => $order->id,
                'user_id' => $userId,
                'from_status' => $oldStatus,
                'to_status' => ServiceOrderStatus::DELIVERED,
                'notes' => "Equipamento entregue e faturado ({$paymentMethod->label()}).",
            ]);

            FinancialTransaction::create([
                'service_order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'user_id' => $userId,
                'type' => TransactionType::INCOME,
                'status' => $isPaidNow ? PaymentStatus::PAID : PaymentStatus::PENDING,
                'payment_method' => $paymentMethod,
                'description' => "Faturamento {$order->order_number} - {$order->customer->name}",
                'amount' => $order->total_amount,
                'due_date' => $dueDate ?? now()->toDateString(),
                'paid_at' => $isPaidNow ? now() : null,
            ]);

            return $order->fresh();
        });
    }

    /**
     * Recalcula os subtotais de peças, serviços e valor líquido da OS.
     */
    public function recalculateTotals(ServiceOrder $order, ?float $discount = null): ServiceOrder
    {
        $order->load('items');

        $productsTotal = $order->items
            ->where('item_type', ServiceOrderItemType::PRODUCT)
            ->sum('subtotal');

        $servicesTotal = $order->items
            ->where('item_type', ServiceOrderItemType::SERVICE)
            ->sum('subtotal');

        $appliedDiscount = $discount !== null ? $discount : (float) $order->discount;
        $totalAmount = max(0, round(($productsTotal + $servicesTotal) - $appliedDiscount, 2));

        $order->update([
            'products_total' => $productsTotal,
            'services_total' => $servicesTotal,
            'discount' => $appliedDiscount,
            'total_amount' => $totalAmount,
        ]);

        return $order;
    }

    /**
     * Executa a baixa individual de um item de produto e marca como baixado.
     */
    protected function deductItemStock(ServiceOrder $order, ServiceOrderItem $item, ?int $userId): void
    {
        if (! $item->product) {
            throw new DomainException("Produto vinculado ao item '{$item->description}' não encontrado.");
        }

        $this->stockService->move(
            product: $item->product,
            type: StockMovementType::EXIT_OS,
            quantity: $item->quantity,
            userId: $userId,
            serviceOrderId: $order->id,
            reason: "Consumo na {$order->order_number}"
        );

        $item->update(['stock_deducted' => true]);
    }

    /**
     * Gera numeração sequencial por ano: OS-2026-0001
     */
    protected function generateNextOrderNumber(): string
    {
        $year = now()->year;
        $prefix = "OS-{$year}-";

        $lastOrder = ServiceOrder::withTrashed()
            ->where('order_number', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->orderByDesc('id')
            ->first();

        $nextSequence = 1;

        if ($lastOrder) {
            $lastNumber = (int) str_replace($prefix, '', $lastOrder->order_number);
            $nextSequence = $lastNumber + 1;
        }

        return $prefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}