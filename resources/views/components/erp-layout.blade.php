<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'ERP Assistência Técnica' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased">
    <div class="min-h-screen flex">
        
        <!-- SIDEBAR LATERAL -->
        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col justify-between shrink-0">
            <div>
                <!-- Logo / Nome da Loja -->
                <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800">
                    <span class="text-lg font-bold tracking-wide text-white">
                        Tech<span class="text-blue-400">ERP</span> OS
                    </span>
                </div>

                <!-- Menu de Navegação -->
                <nav class="p-4 space-y-1 text-sm">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white font-medium' : 'hover:bg-slate-800 text-slate-300' }}">
                        <span>📊</span> Dashboard
                    </a>

                    <div class="pt-4 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Operacional
                    </div>

                    <a href="{{ route('service-orders.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('service-orders.*') ? 'bg-blue-600 text-white font-medium' : 'hover:bg-slate-800 text-slate-300' }}">
                        <span>🔧</span> Ordens de Serviço
                    </a>

                    <a href="{{ route('customers.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('customers.*') ? 'bg-blue-600 text-white font-medium' : 'hover:bg-slate-800 text-slate-300' }}">
                        <span>👥</span> Clientes & Equipamentos
                    </a>

                    <div class="pt-4 pb-1 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Catálogo & Caixa
                    </div>

                    <a href="{{ route('products.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white font-medium' : 'hover:bg-slate-800 text-slate-300' }}">
                        <span>📦</span> Peças & Estoque
                    </a>

                    <a href="{{ route('services.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('services.*') ? 'bg-blue-600 text-white font-medium' : 'hover:bg-slate-800 text-slate-300' }}">
                        <span>🛠️</span> Mão de Obra (Serviços)
                    </a>

                    <a href="{{ route('financial.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('financial.*') ? 'bg-blue-600 text-white font-medium' : 'hover:bg-slate-800 text-slate-300' }}">
                        <span>💰</span> Financeiro
                    </a>
                </nav>
            </div>

            <!-- Rodapé do Usuário Logado -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/50">
                <div class="text-xs text-slate-400">Operador logado:</div>
                <div class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'Técnico' }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">
                        Sair do sistema →
                    </button>
                </form>
            </div>
        </aside>

        <!-- ÁREA PRINCIPAL -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between">
                <h1 class="text-xl font-semibold text-slate-800">
                    {{ $header ?? 'Painel de Controle' }}
                </h1>

                <a href="{{ route('service-orders.create') }}"
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm transition">
                    + Nova Ordem de Serviço
                </a>
            </header>

            <!-- Alertas Globais (Flash Messages) -->
            <main class="flex-1 p-8">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <p class="font-semibold mb-1">Verifique os erros abaixo:</p>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>