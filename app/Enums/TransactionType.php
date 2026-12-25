<?php

namespace App\Enums;

enum TransactionType: string
{
    case INCOME = 'receita';
    case EXPENSE = 'despesa';

    public function label(): string
    {
        return match ($this) {
            self::INCOME => 'Receita (Entrada)',
            self::EXPENSE => 'Despesa (Saída)',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::INCOME => 'bg-emerald-100 text-emerald-800',
            self::EXPENSE => 'bg-rose-100 text-rose-800',
        };
    }
}
