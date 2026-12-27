<x-erp-layout>
    <x-slot:title>{{ $customer->name }} - TechERP</x-slot:title>
    <x-slot:header>Ficha do Cliente</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Dados Cadastrais (1/3) -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4 h-fit">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">{{ $customer->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $customer->document ?? 'Documento não informado' }}</p>
                </div>
                <a href="{{ route('customers.edit', $customer) }}"
                   class="text-xs font-medium text-blue-600 hover:underline">
                    Editar
                </a>
            </div>

            <div class="border-t border-slate-100 pt-4 space-y-2 text-sm">
                <div><span class="text-slate-400">Telefone:</span> <strong>{{ $customer->phone }}</strong></div>
                <div><span class="text-slate-400">WhatsApp:</span> {{ $customer->whatsapp ?? '—' }}</div>
                <div><span class="text-slate-400">E-mail:</span> {{ $customer->email ?? '—' }}</div>
                <div>
                    <span class="text-slate-400">Endereço:</span>
                    {{ $customer->street ? "{$customer->street}, {$customer->number} - {$customer->neighborhood}, {$customer->city}/{$customer->state}" : '—' }}
                </div>
            </div>
        </div>

        <!-- Equipamentos e Histórico de OS (2/3) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Formulário Rápido para Vincular Novo Equipamento -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="font-semibold text-slate-800 mb-4">Adicionar Equipamento do Cliente</h3>

                <form method="POST" action="{{ route('customers.equipments.store', $customer) }}"
                      class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Tipo *</label>
                        <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="Notebook">Notebook</option>
                            <option value="Desktop">Desktop / PC</option>
                            <option value="All-in-One">All-in-One</option>
                            <option value="Impressora">Impressora</option>
                            <option value="Monitor">Monitor</option>
                            <option value="Nobreak">Nobreak</option>
                            <option value="Outro">Outro</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Marca *</label>
                        <input type="text" name="brand" required placeholder="Ex: Dell, Acer, Lenovo"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Modelo *</label>
                        <input type="text" name="model" required placeholder="Ex: Aspire 3 A315"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Número de Série (S/N)</label>
                        <input type="text" name="serial_number" placeholder="Opcional"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Configuração / Especificações</label>
                        <input type="text" name="specifications" placeholder="Ex: Core i5, 8GB RAM, SSD 256GB"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div class="md:col-span-3 flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                            + Vincular Equipamento
                        </button>
                    </div>
                </form>
            </div>

            <!-- Lista de Equipamentos Cadastrados -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 font-semibold text-slate-800">
                    Equipamentos Cadastrados ({{ $customer->equipments->count() }})
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse ($customer->equipments as $eq)
                        <div class="p-6 flex items-center justify-between gap-4">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $eq->full_description }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $eq->specifications ?? 'Sem especificações registradas' }}</div>
                            </div>

                            <div class="flex items-center gap-3">
                                <a href="{{ route('service-orders.create') }}"
                                   class="text-xs font-medium px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">
                                    Abrir OS
                                </a>

                                @if ($eq->serviceOrders->isEmpty())
                                    <form method="POST" action="{{ route('customers.equipments.destroy', [$customer, $eq]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-600 hover:underline">
                                            Excluir
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-sm text-slate-500 text-center">
                            Nenhum equipamento cadastrado para este cliente.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Histórico de OS do Cliente -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 font-semibold text-slate-800">
                    Histórico de Ordens de Serviço ({{ $customer->serviceOrders->count() }})
                </div>

                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 font-medium">Nº OS</th>
                            <th class="px-6 py-3 font-medium">Equipamento</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium">Valor</th>
                            <th class="px-6 py-3 font-medium text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($customer->serviceOrders as $os)
                            <tr>
                                <td class="px-6 py-3 font-semibold">{{ $os->order_number }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $os->equipment->brand }} {{ $os->equipment->model }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $os->status->badgeColor() }}">
                                        {{ $os->status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-3">R$ {{ number_format($os->total_amount, 2, ',', '.') }}</td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('service-orders.show', $os) }}" class="text-blue-600 hover:underline text-xs font-medium">
                                        Ver OS
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-slate-500">
                                    Nenhuma OS registrada para este cliente.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-erp-layout>
