<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\ServiceOrderStatus;
use App\Enums\TransactionType;
use App\Models\FinancialTransaction;
use App\Models\Product;
use App\Models\ServiceOrder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $openOrdersCount = ServiceOrder::whereNotIn('status', [
            ServiceOrderStatus::DELIVERED,
            ServiceOrderStatus::CANCELED,
        ])->count();

        $waitingApprovalCount = ServiceOrder::where('status', ServiceOrderStatus::WAITING_APPROVAL)->count();

        $lowStockProducts = Product::whereColumn('stock_quantity', '<=', 'min_stock_alert')
            ->where('is_active', true)
            ->get();

        $monthlyRevenue = FinancialTransaction::where('type', TransactionType::INCOME)
            ->where('status', PaymentStatus::PAID)
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $recentOrders = ServiceOrder::with(['customer', 'equipment', 'technician'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'openOrdersCount',
            'waitingApprovalCount',
            'lowStockProducts',
            'monthlyRevenue',
            'recentOrders'
        ));
    }
}