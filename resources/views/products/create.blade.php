<x-erp-layout>
    <x-slot:title>Nova Peça</x-slot:title>
    <x-slot:header>Cadastrar Peça / Produto</x-slot:header>

    <form action="{{ route('products.store') }}"
        method="post"
        class="bg-white p-6 rounded-xl border-slate-200 shadow-sm max-w-xl space-y-6">
        @csrf
        @include('products._form', ['product' => null])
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
