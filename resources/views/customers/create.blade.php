<x-erp-layout>
    <x-slot:title>Novo Cliente - TechERP</x-slot:title>
    <x-slot:header>Cadastrar Novo Cliente</x-slot:header>

    <form action="{{ route('customers.store') }}"
        method="post"
        class="bg-white p-6 rounded-xl border border_slate-200 shadow-sm max-w-4xl space-y-6"
    >
        @csrf
        @include('customers._form')

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('customers.index') }}"
                class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium"
            >
                Cancelar
            </a>

            <button type="submit"
                class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium"
            >
                Salvar Cliente
            </button>
        </div>
    </form>
</x-erp-layout>
