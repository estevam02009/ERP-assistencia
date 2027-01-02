<x-erp-layout>
    <x-slot:title>Pças e Estoque - TechERP</x-slot:title>
    <x-slot:header>Catálogo de Peça e Estoque</x-slot:header>

    <div class="flex flex-wrap justify-between items-center gaap-4 mb-6">
        <form action="{{ route('products.index') }}" method="post" class="flex flex-wrap gap-3 items-center flex-1">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Nome, SKU ou código de barras..." class="w-64 rounded-lg border-slate-300 text-sm">

            <select name="category_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Todas as Categorias </option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->is)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <label for=""
                class="inline-flex items-center gap-2 text-sm text-slate-700 bg-white px-3 py-2 rounded-lg border border-slate-300 cursor-pointer">
                <input type="checkbox" name="low_stock" value="1" @selected(request('low_stock'))
                    class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                <span>Apenas estoque baixo</span>
            </label>

            <button type="submit"
                class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-lg">
                Filtrar
            </button>
        </form>

        <a href="{{ route('products.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font font-medium px-4 py-2 rounded-lg shadow-sm"
        >
            + Nova Peça / Produto
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden ">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 border-b  border-slate-200">
                <tr>
                    <th class="px-6 py-3 font-medium">SKU</th>
                    <th class="px-6 py-3 font-medium">Peça / Produto</th>
                    <th class="px-6 py-3 font-medium">Localização</th>
                    <th class="px-6 py-3 font-medium">Custo</th>
                    <th class="px-6 py-3 font-medium">Venda</th>
                    <th class="px-6 py-3 font-medium text-center">Saldo Atual</th>
                    <th class="px-6 py-3 font-medium text-right">Ações</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-200">
                @forelse ($products as $product)
                    <tr class=""hover:bg-slate-50 {{ !$product->is_active ? 'opacity-50' : '' }}"">
                        <td class="px-6 py-4 font-mono text-xs text-slate-600"> {{ $product->sku ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-900">{{ $product->name }}</div>
                            <div class="text-xs text-slate-500">{{ $product->category?->name ?? 'Sem Categoria' }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $product->location ?? '-' }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900">{{ number_format($product->sale_price, 2, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            @if ($product->isLowStock())
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                    {{ $product->stock_quantity }} un (Min: {{ $product->min_stock_alert }})
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                    {{ $product->stock_quantity }} un
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('products.show', $product) }}"
                                class="text-blue-600 hover:blue-800 font-medium"
                            >
                                Estoque e Kardex
                            </a>
                            <a href="{{ route('products.edit', $product) }}"
                                class="txt-slate-600 hover:text-slate-900 font-medium"
                            >
                                Editar
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                            Nenhuma peça ou produto encontrado
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-4 py-4 border-t border-slate-200">
            {{ $products->links() }}
        </div>
    </div>
</x-erp-layout>
