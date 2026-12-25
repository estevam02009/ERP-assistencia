<x-erp-layout>
    <x-slot:title>Ordens de Serviço - TechERP</x-slot:title>
    <x-slot:header>Ordens de serviço</x-slot:header>

    {{-- Barra de filtros --}}
    <form action="{{ route('service-orders.index') }}" method="GET"
        class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-6 flex flex-wrap gap-4 items-end"
    >

        <div class="flex-1 min-w-[220px]">
            <label class="block text-xs font-medium text-slate-600">Buscar por Nº OS ou Cliente</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ex: OS-2026-0001 ou Ana...">
        </div>

        <div class="w-56">
            <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
            <select name="status" class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Todos os status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-lg">
                Filtrar
            </button>
            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('service-orders.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg">
                    Limpar
                </a>
            @endif
        </div>

    </form>

    {{-- TABELA --}}
    <div class="bg-white rounded-xl borderr border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-medium">Nº OS</th>
                        <th class="px-6 py-3 font-medium">Cliente</th>
                        <th class="px-6 py-3 font-medium">Equipamento</th>
                        <th class="px-6 py-3 font-medium">Técnico</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium">Total</th>
                        <th class="px-6 py-3 font-medium text-right">Ações</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $order->order_number }}</td>
                            <td class="px-6 py-4">{{ $order->customer->name }}</td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $order->equipment->type }} {{ $order->equipment->brand }} {{ $order->equipment->model }}
                            </td>
                            <td class="px-6 py-4 text-slate-600"> {{ $order->technician?->name ?? 'Não atribuido' }} </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $order->status->badgeColor() }}">
                                    {{ $order->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium">R$ {{ number_format($order->total_amount, 2, ',', '.') }} </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('service-orders.show', $order) }}"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium text-xs"
                                >
                                    Gerenciar Bancada
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                Nenhuma Ordem de Serviço encontrada
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-200">
            {{ $orders->links() }}
        </div>
    </div> 
</x-erp-layout>