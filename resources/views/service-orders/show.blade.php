<x-erp-layout>
    <x-slot:title>{{ $serviceOrder->order_number }} - TechERP</x-slot:title>
    <x-slot:header>
        <div class="flex items-center gap-3">
            <span>{{ $serviceOrder->order_number }}</span>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $serviceOrder->status->badgeColor() }}">
                {{ $serviceOrder->status->label() }}
            </span>
        </div>
    </x-slot:header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- COLUNA ESQUERDA (2/3): Dados do Equipamento, Laudo e Orçamento -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Card Cliente e Equipamento -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-xs font-semibold uppercase text-slate-400">Cliente</div>
                        <div class="font-semibold text-slate-900 text-base">{{ $serviceOrder->customer->name }}</div>
                        <div class="text-slate-600">Tel: {{ $serviceOrder->customer->phone }}</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold uppercase text-slate-400">Equipamento</div>
                        <div class="font-semibold text-slate-900 text-base">{{ $serviceOrder->equipment->full_description }}</div>
                        <div class="text-slate-600">Senha: <span class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">{{ $serviceOrder->device_password ?? 'N/I' }}</span></div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-xs text-slate-400 block">Defeito Relatado</span>
                        <p class="text-slate-800 font-medium">{{ $serviceOrder->reported_defect }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block">Acessórios</span>
                        <p class="text-slate-700">{{ $serviceOrder->accessories_included ?? 'Nenhum' }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block">Estado Físico</span>
                        <p class="text-slate-700">{{ $serviceOrder->physical_condition ?? 'Sem observações' }}</p>
                    </div>
                </div>
            </div>

            <!-- Card Laudo Técnico -->
            <form method="POST" action="{{ route('service-orders.update', $serviceOrder) }}"
                  class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                @csrf
                @method('PUT')

                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-slate-800">Diagnóstico e Execução Técnica</h2>
                    <select name="technician_id" class="rounded-lg border-slate-300 text-xs">
                        <option value="">Técnico não atribuído</option>
                        @foreach ($technicians as $tech)
                            <option value="{{ $tech->id }}" @selected($serviceOrder->technician_id === $tech->id)>
                                Técnico: {{ $tech->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Laudo / Diagnóstico Técnico</label>
                        <textarea name="technical_diagnosis" rows="3"
                                  class="w-full rounded-lg border-slate-300 text-sm">{{ $serviceOrder->technical_diagnosis }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Solução Aplicada</label>
                        <textarea name="solution_applied" rows="3"
                                  class="w-full rounded-lg border-slate-300 text-sm">{{ $serviceOrder->solution_applied }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium px-4 py-2 rounded-lg">
                        Salvar Laudo Técnico
                    </button>
                </div>
            </form>

            <!-- Card Peças e Serviços (Orçamento) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-200">
                    <h2 class="font-semibold text-slate-800 mb-4">Peças e Serviços Aplicados</h2>

                    @if (!in_array($serviceOrder->status->value, ['entregue', 'cancelado']))
                        <form method="POST" action="{{ route('service-orders.items.store', $serviceOrder) }}"
                              class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end bg-slate-50 p-4 rounded-lg border border-slate-200">
                            @csrf

                            <div class="md:col-span-3">
                                <label class="block text-xs font-medium text-slate-600 mb-1">Tipo</label>
                                <select id="item_type_select" name="item_type" class="w-full rounded-lg border-slate-300 text-sm">
                                    <option value="servico">Serviço / Mão de Obra</option>
                                    <option value="produto">Peça / Produto</option>
                                </select>
                            </div>

                            <div id="service_field" class="md:col-span-5">
                                <label class="block text-xs font-medium text-slate-600 mb-1">Serviço</label>
                                <select name="service_id" class="w-full rounded-lg border-slate-300 text-sm">
                                    @foreach ($services as $srv)
                                        <option value="{{ $srv->id }}">
                                            {{ $srv->name }} (R$ {{ number_format($srv->base_price, 2, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="product_field" class="md:col-span-5 hidden">
                                <label class="block text-xs font-medium text-slate-600 mb-1">Peça em Estoque</label>
                                <select name="product_id" class="w-full rounded-lg border-slate-300 text-sm">
                                    @foreach ($products as $prod)
                                        <option value="{{ $prod->id }}">
                                            {{ $prod->name }} [Saldo: {{ $prod->stock_quantity }}] (R$ {{ number_format($prod->sale_price, 2, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-medium text-slate-600 mb-1">Qtd</label>
                                <input type="number" name="quantity" value="1" min="1" class="w-full rounded-lg border-slate-300 text-sm">
                            </div>

                            <div class="md:col-span-2">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg">
                                    + Incluir
                                </button>
                            </div>
                        </form>
                    @endif
                </div>

                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 font-medium">Tipo</th>
                            <th class="px-6 py-3 font-medium">Descrição</th>
                            <th class="px-6 py-3 font-medium">Qtd</th>
                            <th class="px-6 py-3 font-medium">Unitário</th>
                            <th class="px-6 py-3 font-medium">Subtotal</th>
                            <th class="px-6 py-3 font-medium text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($serviceOrder->items as $item)
                            <tr>
                                <td class="px-6 py-3 text-xs font-medium">
                                    {{ $item->item_type->label() }}
                                    @if ($item->stock_deducted)
                                        <span class="block text-[10px] text-emerald-600">Baixado do estoque</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 font-medium text-slate-800">{{ $item->description }}</td>
                                <td class="px-6 py-3">{{ $item->quantity }}</td>
                                <td class="px-6 py-3">R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                                <td class="px-6 py-3 font-semibold">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                                <td class="px-6 py-3 text-right">
                                    @if (!in_array($serviceOrder->status->value, ['entregue', 'cancelado']))
                                        <form method="POST" action="{{ route('service-orders.items.destroy', [$serviceOrder, $item]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-medium">
                                                Remover
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-6 text-center text-slate-500">
                                    Nenhuma peça ou serviço lançado ainda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Totais Financeiros -->
                <div class="p-6 bg-slate-50 border-t border-slate-200 flex flex-col items-end space-y-1 text-sm">
                    <div>Peças: <strong>R$ {{ number_format($serviceOrder->products_total, 2, ',', '.') }}</strong></div>
                    <div>Serviços: <strong>R$ {{ number_format($serviceOrder->services_total, 2, ',', '.') }}</strong></div>
                    <div>Desconto: <strong class="text-rose-600">- R$ {{ number_format($serviceOrder->discount, 2, ',', '.') }}</strong></div>
                    <div class="text-lg font-bold text-slate-900 pt-2 border-t border-slate-200">
                        Total Líquido: R$ {{ number_format($serviceOrder->total_amount, 2, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUNA DIREITA (1/3): Status, Faturamento e Histórico -->
        <div class="space-y-6">

            <!-- Alterar Status -->
            @if ($serviceOrder->status->value !== 'entregue')
                <form method="POST" action="{{ route('service-orders.status', $serviceOrder) }}"
                      class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                    @csrf
                    @method('PATCH')

                    <h3 class="font-semibold text-slate-800">Avançar Etapa da OS</h3>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Novo Status</label>
                        <select name="status" class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($statuses as $status)
                                @if ($status->value !== 'entregue')
                                    <option value="{{ $status->value }}" @selected($serviceOrder->status === $status)>
                                        {{ $status->label() }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Observação do Histórico</label>
                        <input type="text" name="notes" placeholder="Ex: Orçamento enviado ao cliente"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 rounded-lg">
                        Atualizar Status
                    </button>
                </form>
            @endif

            <!-- Faturar e Entregar -->
            @if (!in_array($serviceOrder->status->value, ['entregue', 'cancelado']))
                <form method="POST" action="{{ route('service-orders.deliver', $serviceOrder) }}"
                      class="bg-emerald-50 p-6 rounded-xl border border-emerald-200 shadow-sm space-y-4">
                    @csrf

                    <h3 class="font-semibold text-emerald-900">Entregar e Faturar OS</h3>

                    <div>
                        <label class="block text-xs font-medium text-emerald-800 mb-1">Forma de Pagamento</label>
                        <select name="payment_method" class="w-full rounded-lg border-emerald-300 text-sm">
                            @foreach ($paymentMethods as $method)
                                <option value="{{ $method->value }}">{{ $method->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-emerald-800 mb-1">Situação do Recebimento</label>
                        <select name="is_paid_now" class="w-full rounded-lg border-emerald-300 text-sm">
                            <option value="1">Pago na retirada (Baixar agora)</option>
                            <option value="0">Faturado / A receber depois</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2.5 rounded-lg shadow-sm">
                        Concluir Entrega (R$ {{ number_format($serviceOrder->total_amount, 2, ',', '.') }})
                    </button>
                </form>
            @endif

            <!-- Timeline de Auditoria -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="font-semibold text-slate-800 mb-4">Histórico de Movimentações</h3>
                <div class="space-y-4 border-l-2 border-slate-200 pl-4">
                    @foreach ($serviceOrder->logs as $log)
                        <div class="text-xs">
                            <div class="font-semibold text-slate-800">{{ $log->to_status->label() }}</div>
                            @if ($log->notes)
                                <div class="text-slate-600 mt-0.5">{{ $log->notes }}</div>
                            @endif
                            <div class="text-slate-400 mt-1">
                                {{ $log->created_at->format('d/m/Y H:i') }} • {{ $log->user?->name ?? 'Sistema' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        const typeSelect = document.getElementById('item_type_select');
        const serviceField = document.getElementById('service_field');
        const productField = document.getElementById('product_field');

        if (typeSelect) {
            typeSelect.addEventListener('change', () => {
                const isProduct = typeSelect.value === 'produto';
                productField.classList.toggle('hidden', !isProduct);
                serviceField.classList.toggle('hidden', isProduct);
            });
        }
    </script>
</x-erp-layout>