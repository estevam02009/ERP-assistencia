<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\StockMovementType;
use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{

    public function __construct(
        protected StockService $stockService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Product::with('category')->orderBy('name');

        if ($request->filled('search')) {
            $term  = '%' . $request->string('search') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('sku', 'like', $term)
                    ->orWhere('barcode', 'like', $term);
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id') );
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stock_quantity', '<=', 'min_stock_alert');
        }

        $products = $query->paginate('15')->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['stock_quantity'] = 0; // Saldo inicial sempre entra via StockService

        $initiaStock = (int) $request->input('initial_stock', 0);

        $product = Product::create($data);

        if ($initialStock > 0) {
           $this->stockService->move(
                product: $product,
                type: StockMovementType::ENTRY,
                quantity: $initialStock,
                userId: $request->user()->id,
                unitCost: (float) $product->cost_price,
                reason: 'Saldo inical cadastrado'
           );
        }

        return redirect()->route('product.show', $product)
            ->with('success', 'Peça/Produto cadstrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        $product->load([
            'category',
            'stockMovements' => fn ($q) => $q->with(['user', 'serviceOrder'])->latest(),
        ]);

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProductRequest $request, Product $product): RedirectRespose
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $product->update($data);

        return redirect()->route('products.show', $product)
            ->with('success', 'dados do produto atualizados.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->stockMovements()->exists()) {
            return back()->with('error', 'Este produto possui movimentações no kardex e não pode ser excluido (inative-o na edição.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produto removido.');
    }

    public function moveStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'type'  =>  ['required', Rule::in([
                StockMovementType::entry->value,
                StockMovementType::ADJUSTMENT->value,
            ])],
            'quantity'  =>  ['required', 'integer', 'min:1'],
            'unit_cost' =>  ['nullable', 'numeric', 'min:0'],
            'reason'    =>  ['requred', 'string', 'max:255'],
        ]);

        try {
            $this->stockService->move(
                product: $product,
                type: StockMovementType::from($validated['type']),
                quantity: (int) $validated['quantity'],
                userId: $request->user()->id,
                unitCost: isset($validated['unit_cost']) && $validated['unit_cost']
                    ? (float) $validated['unit_cost']
                    : null,
                reason: $validated['reason']
            );

            return back()->with('success', 'Movimentação de estoque registrado no Kardex.');

        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
