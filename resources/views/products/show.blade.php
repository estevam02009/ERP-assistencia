<x-erp-layout>
    <x-slot:title>{{ $product->name }} - TechERP</x-slot:title>
    <x-slot:header>Ficha de Estoque & Kardex</x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Coluna Esquerda: Resumo e Formulário de Movimentação -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-mono text-slate-400">{{ $product->sku ?? 'SEM SKU' }}</span>
                        <h2 class="text-lg font-bold text-slate-900">{{ $product->name }}</h2>
                        <p class="text-xs text-slate-500">{{ $product->category?->name ?? 'Sem categoria' }}</p>
                    </div>
                    <a href="{{ route('products.edit', $product) }}" class="text-xs text-blue-600 hover:underline font-medium">
                        Editar
                    </a>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-sm text-slate-500">Saldo Físico Atual:</span>
                    <span class="text-2xl font-bold {{ $product->isLowStock() ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ $product->stock_quantity }} un
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2 pt-2 text-xs text-slate-600">
                    <div class="bg-slate-50 p-2.5 rounded-lg">
                        <span class="block text-slate-400">Custo Unitário</span>
                        <strong>R$ {{ number_format($product->cost_price, 2, ',', '.') }}</strong>
                    </div>
                    <div class="bg-slate-50 p-2.5 rounded-lg">
                        <span class="block text-slate-400">Preço Venda</span>
                        <strong>R$ {{ number_format($product->sale_price, 2, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            <!-- Formulário de Entrada / Ajuste Manual -->
            <form method="POST" action="{{ route('products.move-stock', $product) }}"
                  class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                @csrf

                <h3 class="font-semibold text-slate-800">Registrar Movimentação</h3>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tipo de Operação *</label>
                    <select name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="entrada">Entrada de Compra (+)</option>
                        <option value="ajuste">Ajuste / Baixa por Perda (-)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Quantidade *</label>
                        <input type="number" name="quantity" min="1" value="1" required
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Custo Unit. (R$)</label>
                        <input type="number" step="0.01" name="unit_cost" value="{{ $product->cost_price }}"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Motivo / Nº Nota Fiscal *</label>
                    <input type="text" name="reason" required placeholder="Ex: Compra NF 4521 - Distribuidora"
                           class="w-full rounded-lg border-slate-300 text-sm">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg">
                    Confirmar Movimentação
                </button>
            </form>
        </div>

        <!-- Coluna Direita (2/3): Histórico Kardex -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden h-fit">
            <div class="px-6 py-4 border-b border-slate-200 font-semibold text-slate-800">
                Extrato de Movimentações (Kardex)
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-medium">Data/Hora</th>
                            <th class="px-5 py-3 font-medium">Operação</th>
                            <th class="px-5 py-3 font-medium">Qtd</th>
                            <th class="px-5 py-3 font-medium">Saldo</th>
                            <th class="px-5 py-3 font-medium">Origem / Motivo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($product->stockMovements as $mov)
                            <tr>
                                <td class="px-5 py-3 text-xs text-slate-500">
                                    {{ $mov->created_at->format('d/m/Y H:i') }}
                                    <span class="block text-[11px]">{{ $mov->user?->name ?? 'Sistema' }}</span>
                                </td>
                                <td class="px-5 py-3 font-medium">{{ $mov->type->label() }}</td>
                                <td class="px-5 py-3 font-semibold {{ $mov->type->multiplier() > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $mov->type->multiplier() > 0 ? '+' : '-' }}{{ $mov->quantity }}
                                </td>
                                <td class="px-5 py-3 text-xs text-slate-600">
                                    {{ $mov->previous_balance }} → <strong>{{ $mov->new_balance }}</strong>
                                </td>
                                <td class="px-5 py-3 text-xs text-slate-700">
                                    {{ $mov->reason }}
                                    @if ($mov->serviceOrder)
                                        <a href="{{ route('service-orders.show', $mov->serviceOrder) }}"
                                           class="ml-1 text-blue-600 hover:underline font-semibold">
                                            ({{ $mov->serviceOrder->order_number }})
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                    Nenhuma movimentação registrada para esta peça.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-erp-layout>
