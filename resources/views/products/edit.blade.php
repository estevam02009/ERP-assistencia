<x-erp-layout>
    <x-slot:title>Editar Peça - TeckERP</x-slot:title>
    <x-slot:header>Editar Produto: {{ $product->name }} / Produto</x-slot:header>

    <form action="{{ route('products.update', $product) }}"
        method="post"
        class="bg-white p-6 rounded-xl border-slate-200 shadow-sm max-w-xl space-y-6">
        @csrf
        @method('PUT')
        @include('products._form', ['product' => $product])
    >
        <div class="flex justify-end">
            <a href="{{ route('products.index') }}"
                class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-sm font-medium transition-colors">
                Cancelar
            </a>
            <button type="submit"
                class="ml-2 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 text-sm font-medium transition-colors">
                Salvar Produto
            </button>
        </div>
    </form>
</x-erp-layout>
