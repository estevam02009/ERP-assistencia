<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\StockMovement;
use DomainException;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Registra uma movimentação de estoque e atualiza o saldo do produto de forma atômica.
     *
     * @throws DomainException Se houver tentativa de saída maior que o saldo disponível.
     */
    public function move(
        Product $product,
        StockMovementType $type,
        int $quantity,
        ?int $userId = null,
        ?int $serviceOrderId = null,
        ?float $unitCost = null,
        ?string $reason = null
    ): StockMovement {
        if ($quantity <= 0) {
            throw new DomainException('A quantidade da movimentação deve ser maior que zero.');
        }

        return DB::transaction(function () use (
            $product,
            $type,
            $quantity,
            $userId,
            $serviceOrderId,
            $unitCost,
            $reason
        ) {
            // Bloqueia a linha do produto no banco até o fim da transação
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            $previousBalance = $lockedProduct->stock_quantity;
            $delta = $quantity * $type->multiplier();
            $newBalance = $previousBalance + $delta;

            if ($newBalance < 0) {
                throw new DomainException(
                    "Estoque insuficiente para '{$lockedProduct->name}'. Disponível: {$previousBalance}, solicitado: {$quantity}."
                );
            }

            $lockedProduct->update([
                'stock_quantity' => $newBalance,
                'cost_price' => ($type === StockMovementType::ENTRY && $unitCost !== null)
                    ? $unitCost
                    : $lockedProduct->cost_price,
            ]);

            return StockMovement::create([
                'product_id' => $lockedProduct->id,
                'service_order_id' => $serviceOrderId,
                'user_id' => $userId,
                'type' => $type,
                'quantity' => $quantity,
                'previous_balance' => $previousBalance,
                'new_balance' => $newBalance,
                'unit_cost' => $unitCost ?? $lockedProduct->cost_price,
                'reason' => $reason ?? $type->label(),
            ]);
        });
    }
}