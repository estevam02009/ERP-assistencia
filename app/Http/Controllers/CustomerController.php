<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCustomerRequest;
use App\Models\Customer;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Customer::withCount(['equipments', 'serviceOrders'])->orderBy('name');

        if ($request->filled('search' . '%')) {
            $term = '%' . $request->string('search') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('document', 'like', $term)
                    ->orWhere('phone', 'like', $term);
            });
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::create($request->validated());

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Cliente cadastrado! Agora você já pode adicionar os equipamentos dele.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer): View
    {
        $customer->load([
            'equipments.serviceOrders',
            'serviceOrders.equipment',
            'serviceOrders.technician',
        ]);

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customers.show', $customer)
            ->with('success', 'dados do cliente atualizados com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->serviceOrders()->exists()) {
            return back()->with('error', 'Não é possível excluir um cliente que possui Ordens de Serviço vinculadas');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Cliente removido com sucesso.');
    }

    public function storeEquipment(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'type'              =>  ['required', 'string', 'max:60'],
            'brand'             =>  ['required', 'string', 'max:60'],
            'model'             =>  ['required', 'string', 'max:100'],
            'serial_number'     =>  ['nullable', 'string', 'max:100'],
            'patrimony_code'    =>  ['nullable', 'string'],
        ]);

        $customer->equipments()->create($validated);

        return back()->with('success', 'Equipamento vinculado ao cliente com sucesso.');
    }

    public function destroyEquipment(Customer $customer, Equipment $equipment) : RedirecResponse
    {
        abort_if($equipment->customer_id !== $customer->id, 404);

        if ($equipment->serviceOrders()->exists()) {
            return back()->with('error', 'este equipamento possui histórico de OS e não pode ser removido.');
        }

        $equipment->delete();

        return back()->with('success', 'Equipamento removido.');
    }
}
