<x-erp-layout>
    <x-slot:title>Clientes - TechERP</x-slot:title>
    <x-slot:header>Clientes e Equipamentos</x-slot:header>

    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <form action="{{ route('customers.index') }}" method="get" class="flex gap-2 flex-1 max-w-md">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Buscar por nome, CPF/CNPJ ou telefone..."
                class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500"
            >

            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-lg">
                Buscar
            </button>
        </form>

        <a href="{{ route('customers.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg"
        >
            + Novo Cliente
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class=" bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">Cliente / Razão Social</th>
                    <th class="px-6 py-3 font-medium">CPF / CNPJ</th>
                    <th class="px-6 py-3 font-medium">Telefone / Whatsapp</th>
                    <th class="px-6 py-3 font-medium text-center">Cidade/UF</th>
                    <th class="px-6 py-3 font-medium text-center">OS</th>
                    <th class="px-6 py-3 font-medium text-right">Ações</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-200">
                @forelse ($customers as $customer)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $customer->name }}</td>
                        <td class="px-6 py-4 text-slate-600"> {{ $customer->document ?? '-' }} </td>
                        <td class="px-6 py-4 text-slate-600"> {{ $customer->phone }} </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $customer->city ? "{$customer->city}/{$customer->state}" : '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                {{ $customer->equipments_count }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                {{ $customer->service_orders_count }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('customers.show', $customer) }}" class="text-slate-600 hover:text-slate-900 font-medium">
                                Ficha e Máquinas
                            </a>
                            <a href="{{ route('customers.edit', $customer) }}" class="text-slate-600 hover:text-slate-900 font-medium">
                                Editar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-3 text-center text-slate-500">
                            Nenhum cliente encontrado
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4 border-t border-slate-200">
            {{ $customers->links() }}
        </div>
    </div>
</x-erp-layout>
