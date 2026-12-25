<?php

namespace App\Enums;

enum ServiceOrderStatus: string
{
    case OPEN = 'aberto';
    case DIAGNOSING = 'em_diagnostico';
    case WAITING_APPROVAL = 'aguardando_aprovacao';
    case APPROVED = 'aprovado';
    case IN_PROGRESS = 'em_execucao';
    case WAITING_PARTS = 'aguardando_peca';
    case COMPLETED = 'concluido';
    case DELIVERED = 'entregue';
    case CANCELED = 'cancelado';

    /**
     * Rotulo amigavel para para exibição nas telas e PDfs
     */
    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Aberto',
            self::DIAGNOSING => 'Em Diagnóstico',
            self::WAITING_APPROVAL => 'Aguardando Aprovação',
            self::APPROVED => 'Aprovado',
            self::IN_PROGRESS => 'Em Execução',
            self::WAITING_PARTS => 'Aguardando Peça',
            self::COMPLETED => 'Concluído',
            self::DELIVERED => 'Entregue',
            self::CANCELED => 'Cancelado',
        };
    }

    /**
     * Classes Taiwind CSS para badges de status na interface
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::OPEN => 'bg-slate-100 text-slate-800',
            self::DIAGNOSING => 'bg-blue-100 text-blue-800',
            self::WAITING_APPROVAL => 'bg-amber-100 text-amber-800',
            self::APPROVED => 'bg-cyan-100 text-cyan-800',
            self::IN_PROGRESS => 'bg-indigo-100 text-indigo-800',
            self::WAITING_PARTS => 'bg-orange-100 text-orange-800',
            self::COMPLETED => 'bg-emerald-100 text-emerald-800',
            self::DELIVERED => 'bg-green-100 text-green-800',
            self::CANCELED => 'bg-red-100 text-red-800',
        };
    }

    /**
     * * Indica se o status exige que as peças já estejam baixadas/reservadas no estoque.
     */
    public function holdsStock(): bool
    {
        return in_array($this, [
            self::APPROVED,
            self::IN_PROGRESS,
            self::WAITING_PARTS,
            self::COMPLETED,
            self::DELIVERED,
        ], true);
    }
}
