<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING = 'pendente';
    case PAID = 'pago';
    case OVERDUE = 'atrasado';
    case CANCELED = 'cancelado';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pendente',
            self::PAID => 'Pago',
            self::OVERDUE => 'Atrasado',
            self::CANCELED => 'Cancelado',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => 'bg-amber-100 text-amber-800',
            self::PAID => 'bg-green-100 text-green-800',
            self::OVERDUE => 'bg-red-100 text-red-800',
            self::CANCELED => 'bg-slate-100 text-slate-800',
        };
    }
}
