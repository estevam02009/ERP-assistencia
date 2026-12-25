<x-erp-layout>
    <x-slot:title>Dashboard - TechERP</x-slot:title>
    <x-slot:header>Visão Geral da Assistência</x-slot:header>

    <!-- Cards de KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-sm font-medium text-slate-500">OS Ativas na Bancada</div>
            <div class="mt-2 text-3xl font-bold text-slate-900">{{ $openOrdersCount }}</div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-sm font-medium text-slate-500">Aguardando Aprovação</div>
            <div class="mt-2 text-3xl font-bold text-amber-600">{{ $waitingApprovalCount }}</div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-sm font-medium text-slate-500">Peças em Estoque Mínimo</div>
            <div class="mt-2 text-3xl font-bold {{ $lowStockProducts->count() > 0 ? 'text-rose-600' : 'text-slate-900' }}">
                {{ $lowStockProducts->count() }}
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="text-sm font-medium text-slate-500">Receita Recebida (Mês)</div>
            <div class="mt-2 text-3xl font-bold text-emerald-600">
                R$ {{ number_format($monthlyRevenue, 2, ',', '.') }}
            </div>
        </div>
    </div>

    <!-- Tabela de Últimas Ordens de Serviço -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">Últimas Ordens de Serviço</h2>
            <a href="{{ route('service-orders.index') }}" class="text-sm text-blue-600 hover:underline">
                Ver todas →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-medium">Nº OS</th>
                        <th class="px-6 py-3 font-medium">Cliente</th>
                        <th class="px-6 py-3 font-medium">Equipamento</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium">Total</th>
                        <th class="px-6 py-3 font-medium text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-900">
                                {{ $order->order_number }}
                            </td>
                            <td class="px-6 py-4">{{ $order->customer->name }}</td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $order->equipment->brand }} {{ $order->equipment->model }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $order->status->badgeColor() }}">
                                    {{ $order->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium">
                                R$ {{ number_format($order->total_amount, 2, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('service-orders.show', $order) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Abrir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                Nenhuma Ordem de Serviço cadastrada ainda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-erp-layout>