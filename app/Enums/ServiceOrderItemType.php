<?php

namespace App\Enums;

enum ServiceOrderItemType: string
{
    case PRODUCT = 'produto';
    case SERVICE = 'servico';

    public function label(): string
    {
        return match ($this) {
            self::PRODUCT => 'Peça / Produto',
            self::SERVICE => 'Serviço / Mão de Obra',
        };
    }

    public function affectsStock(): bool
    {
        return $this === self::PRODUCT;
    }
}
