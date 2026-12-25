<x-erp-layout>
    <x-slot:title>Nova Ordem de Serviço - TechERP</x-slot:title>
    <x-slot:header>Abertura de Ordem de Serviço (Triagem)</x-slot:header>

    <form method="POST" action="{{ route('service-orders.store') }}"
          class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm max-w-4xl space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Cliente *</label>
                <select id="customer_select" name="customer_id" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Selecione o cliente...</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}"
                                data-equipments='@json($customer->equipments)'
                                @selected(old('customer_id') == $customer->id)>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Equipamento *</label>
                <select id="equipment_select" name="equipment_id" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Selecione primeiro o cliente...</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Técnico Responsável</label>
                <select name="technician_id" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">A definir na bancada</option>
                    @foreach ($technicians as $tech)
                        <option value="{{ $tech->id }}" @selected(old('technician_id') == $tech->id)>
                            {{ $tech->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Previsão de Entrega</label>
                <input type="date" name="estimated_completion_date" value="{{ old('estimated_completion_date') }}"
                       class="w-full rounded-lg border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Garantia Padrão (dias) *</label>
                <input type="number" name="warranty_days" value="{{ old('warranty_days', 90) }}" min="0" required
                       class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Defeito Relatado pelo Cliente *</label>
            <textarea name="reported_defect" rows="3" required
                      placeholder="Descreva os sintomas informados pelo cliente..."
                      class="w-full rounded-lg border-slate-300 text-sm">{{ old('reported_defect') }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Senha do Sistema / BIOS</label>
                <input type="text" name="device_password" value="{{ old('device_password') }}"
                       placeholder="Ex: 1234 ou Sem senha"
                       class="w-full rounded-lg border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Acessórios Deixados</label>
                <input type="text" name="accessories_included" value="{{ old('accessories_included') }}"
                       placeholder="Ex: Carregador, cabo de força, bag"
                       class="w-full rounded-lg border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Checklist Físico na Entrada</label>
                <input type="text" name="physical_condition" value="{{ old('physical_condition') }}"
                       placeholder="Ex: Riscos na tampa, falta parafuso"
                       class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('service-orders.index') }}"
               class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium">
                Cancelar
            </a>
            <button type="submit"
                    class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium shadow-sm">
                Abrir Ordem de Serviço
            </button>
        </div>
    </form>

    <script>
        const customerSelect = document.getElementById('customer_select');
        const equipmentSelect = document.getElementById('equipment_select');

        function populateEquipments() {
            const option = customerSelect.options[customerSelect.selectedIndex];
            const equipments = option && option.dataset.equipments ? JSON.parse(option.dataset.equipments) : [];

            equipmentSelect.innerHTML = '<option value="">Selecione o equipamento...</option>';
            equipments.forEach(eq => {
                const sn = eq.serial_number ? ` (S/N: ${eq.serial_number})` : '';
                const opt = document.createElement('option');
                opt.value = eq.id;
                opt.textContent = `${eq.type} ${eq.brand} ${eq.model}${sn}`;
                equipmentSelect.appendChild(opt);
            });
        }

        customerSelect.addEventListener('change', populateEquipments);
        if (customerSelect.value) populateEquipments();
    </script>
</x-erp-layout>