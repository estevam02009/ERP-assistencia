<?php

namespace App\Enums;

enum StockMovementType: string
{
    case ENTRY = 'entrada';           // Compra de fornecedor / ajuste positivo
    case EXIT_OS = 'saida_os';        // Consumo em Ordem de Serviço
    case EXIT_SALE = 'saida_venda';   // Venda direta no balcão
    case RETURN_OS = 'estorno_os';    // Devolução ao estoque por cancelamento/remoção da OS
    case ADJUSTMENT = 'ajuste';       // Quebra, perda ou inventário

    public function label(): string
    {
        return match ($this) {
            self::ENTRY => 'Entrada de Estoque',
            self::EXIT_OS => 'Saída para OS',
            self::EXIT_SALE => 'Venda de Balcão',
            self::RETURN_OS => 'Estorno de OS',
            self::ADJUSTMENT => 'Ajuste Manual',
        };
    }

    /**
     * Define se a operação soma (+1) ou subtrai (-1) do saldo atual.
     */
    public function multiplier(): int
    {
        return match ($this) {
            self::ENTRY, self::RETURN_OS => 1,
            self::EXIT_OS, self::EXIT_SALE, self::ADJUSTMENT => -1,
        };
    }
}