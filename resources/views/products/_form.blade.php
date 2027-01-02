<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Nome da Peça / Produto *</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
               placeholder="Ex: SSD NVMe 500GB Kingston NV2"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Categoria</label>
        <select name="category_id" class="w-full rounded-lg border-slate-300 text-sm">
            <option value="">Sem categoria</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Código Interno (SKU)</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}"
               placeholder="Ex: SSD-NV2-500"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Código de Barras (EAN)</label>
        <input type="text" name="barcode" value="{{ old('barcode', $product->barcode ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Localização Física</label>
        <input type="text" name="location" value="{{ old('location', $product->location ?? '') }}"
               placeholder="Ex: Gaveta A3, Prateleira 2"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Preço de Custo (R$) *</label>
        <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $product->cost_price ?? '0.00') }}" required
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Preço de Venda (R$) *</label>
        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '0.00') }}" required
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Alerta Estoque Mínimo *</label>
        <input type="number" name="min_stock_alert" value="{{ old('min_stock_alert', $product->min_stock_alert ?? 2) }}" required
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    @if (!isset($product))
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Saldo Inicial</label>
            <input type="number" name="initial_stock" value="{{ old('initial_stock', 0) }}" min="0"
                   class="w-full rounded-lg border-slate-300 text-sm">
        </div>
    @endif
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Especificações / Descrição</label>
    <textarea name="description" rows="2" class="w-full rounded-lg border-slate-300 text-sm">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="flex items-center gap-2">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1"
           @checked(old('is_active', $product->is_active ?? true))
           class="rounded border-slate-300 text-blue-600">
    <label for="is_active" class="text-sm text-slate-700">Produto ativo para uso nas Ordens de Serviço</label>
</div>
