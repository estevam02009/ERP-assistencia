<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\ServiceOrderItemType;
use App\Enums\ServiceOrderStatus;
use App\Http\Requests\StoreServiceOrderRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\User;
use App\Services\ServiceOrderService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceOrderController extends Controller
{
    public function __construct(
        protected ServiceOrderService $orderService
    ) {}

    public function index(Request $request): View
    {
        $query = ServiceOrder::with(['customer', 'equipment', 'technician'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $term = '%' . $request->string('search') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', $term)
                  ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $term));
            });
        }

        $orders = $query->paginate(15)->withQueryString();
        $statuses = ServiceOrderStatus::cases();

        return view('service-orders.index', compact('orders', 'statuses'));
    }

    public function create(): View
    {
        $customers = Customer::with('equipments')->orderBy('name')->get();
        $technicians = User::orderBy('name')->get();

        return view('service-orders.create', compact('customers', 'technicians'));
    }

    public function store(StoreServiceOrderRequest $request): RedirectResponse
    {
        $order = $this->orderService->createOrder(
            $request->validated(),
            $request->user()->id
        );

        return redirect()
            ->route('service-orders.show', $order)
            ->with('success', "Ordem de Serviço {$order->order_number} aberta com sucesso!");
    }

    public function show(ServiceOrder $serviceOrder): View
    {
        $serviceOrder->load([
            'customer',
            'equipment',
            'technician',
            'creator',
            'items.product',
            'items.service',
            'logs.user',
            'financialTransactions',
        ]);

        $products = Product::where('is_active', true)->orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $technicians = User::orderBy('name')->get();
        $statuses = ServiceOrderStatus::cases();
        $paymentMethods = PaymentMethod::cases();

        return view('service-orders.show', compact(
            'serviceOrder',
            'products',
            'services',
            'technicians',
            'statuses',
            'paymentMethods'
        ));
    }

    public function update(Request $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $validated = $request->validate([
            'technician_id' => ['nullable', 'exists:users,id'],
            'technical_diagnosis' => ['nullable', 'string'],
            'solution_applied' => ['nullable', 'string'],
            'internal_notes' => ['nullable', 'string'],
        ]);

        $serviceOrder->update($validated);

        return back()->with('success', 'Laudo técnico e observações atualizados.');
    }

    public function addItem(Request $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $validated = $request->validate([
            'item_type' => ['required', Rule::enum(ServiceOrderItemType::class)],
            'product_id' => ['required_if:item_type,produto', 'nullable', 'exists:products,id'],
            'service_id' => ['required_if:item_type,servico', 'nullable', 'exists:services,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'custom_unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $type = ServiceOrderItemType::from($validated['item_type']);
        $referenceId = $type === ServiceOrderItemType::PRODUCT
            ? (int) $validated['product_id']
            : (int) $validated['service_id'];

        try {
            $this->orderService->addItem(
                order: $serviceOrder,
                type: $type,
                referenceId: $referenceId,
                quantity: (int) $validated['quantity'],
                customUnitPrice: isset($validated['custom_unit_price']) && $validated['custom_unit_price'] !== ''
                    ? (float) $validated['custom_unit_price']
                    : null,
                userId: $request->user()->id
            );

            return back()->with('success', 'Item adicionado ao orçamento.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function removeItem(Request $request, ServiceOrder $serviceOrder, ServiceOrderItem $item): RedirectResponse
    {
        abort_if($item->service_order_id !== $serviceOrder->id, 404);

        try {
            $this->orderService->removeItem($item, $request->user()->id);
            return back()->with('success', 'Item removido da Ordem de Serviço.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateDiscount(Request $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $validated = $request->validate([
            'discount' => ['required', 'numeric', 'min:0'],
        ]);

        $this->orderService->recalculateTotals($serviceOrder, (float) $validated['discount']);

        return back()->with('success', 'Desconto atualizado.');
    }

    public function changeStatus(Request $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(ServiceOrderStatus::class)],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->orderService->changeStatus(
                order: $serviceOrder,
                newStatus: ServiceOrderStatus::from($validated['status']),
                userId: $request->user()->id,
                notes: $validated['notes'] ?? null
            );

            return back()->with('success', 'Status da Ordem de Serviço atualizado.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function deliver(Request $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'is_paid_now' => ['required', 'boolean'],
            'due_date' => ['nullable', 'date'],
        ]);

        try {
            $this->orderService->deliverAndBill(
                order: $serviceOrder,
                paymentMethod: PaymentMethod::from($validated['payment_method']),
                isPaidNow: (bool) $validated['is_paid_now'],
                dueDate: $validated['due_date'] ?? null,
                userId: $request->user()->id
            );

            return back()->with('success', 'Equipamento entregue e lançamento financeiro gerado!');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}