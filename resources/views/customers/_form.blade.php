<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Nome Completo / Razão Social *</label>
        <input type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" required
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">CPF ou CNPJ</label>
        <input type="text" name="document" value="{{ old('document', $customer->document ?? '') }}"
               placeholder="000.000.000-00"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Telefone Principal *</label>
        <input type="text" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" required
               placeholder="(84) 99999-0000"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">WhatsApp</label>
        <input type="text" name="whatsapp" value="{{ old('whatsapp', $customer->whatsapp ?? '') }}"
               placeholder="5584999990000"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">E-mail</label>
        <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">CEP</label>
        <input type="text" name="zip_code" value="{{ old('zip_code', $customer->zip_code ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Rua / Logradouro</label>
        <input type="text" name="street" value="{{ old('street', $customer->street ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Número</label>
        <input type="text" name="number" value="{{ old('number', $customer->number ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Bairro</label>
        <input type="text" name="neighborhood" value="{{ old('neighborhood', $customer->neighborhood ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Cidade</label>
        <input type="text" name="city" value="{{ old('city', $customer->city ?? '') }}"
               class="w-full rounded-lg border-slate-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Estado (UF)</label>
        <input type="text" name="state" maxlength="2" value="{{ old('state', $customer->state ?? '') }}"
               placeholder="RN"
               class="w-full rounded-lg border-slate-300 text-sm uppercase">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Observações Internas</label>
    <textarea name="notes" rows="2" class="w-full rounded-lg border-slate-300 text-sm">{{ old('notes', $customer->notes ?? '') }}</textarea>
</div>
