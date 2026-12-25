<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'dinheiro';
    case PIX = 'pix';
    case CREDIT_CARD = 'cartao_de_credito';
    case DEBIT_CARD = 'cartao_de_debito';  
    case BANK_TRANSFER = 'transferencia_bancaria';
    case BOLETO = 'boleto';

    public function label(): string
    {
        return match ($this) {
            self::CASH => 'Dinheiro',
            self::PIX => 'Pix',
            self::CREDIT_CARD => 'Cartão de Crédito',
            self::DEBIT_CARD => 'Cartão de Débito',
            self::BANK_TRANSFER => 'Transferência Bancária',
            self::BOLETO => 'Boleto Bancário',
        };
    }
}
