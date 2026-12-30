<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rotas de Ordem de Serviço + Ações da bancada
    Route::resource('service-orders', ServiceOrderController::class);
    Route::post('service-orders/{serviceOrder}/items', [ServiceOrderController::class, 'addItem'])
        ->name('service-orders.items.store');
    Route::delete('service-orders/{serviceOrder}/items/{item}', [ServiceOrderController::class, 'removeItem'])
        ->name('service-orders.items.destroy');
    Route::patch('service-orders/{serviceOrder}/status', [ServiceOrderController::class, 'changeStatus'])
        ->name('service-orders.status');
    Route::patch('service-orders/{serviceOrder}/discount', [ServiceOrderController::class, 'updateDiscount'])
        ->name('service-orders.discount');
    Route::post('service-orders/{serviceOrder}/deliver', [ServiceOrderController::class, 'deliver'])
        ->name('service-orders.deliver');

    // Cadastros Auxiliares e Financeiro
    Route::resource('customers', CustomerController::class);
    Route::post('customers/{customer}/equipments', [CustomerController::class, 'storeEquipment'])
        ->name('customers.equipments.store');
    Route::delete('customers/{customer}/equipments/{equipment}', [CustomerController::class, 'destoyEquipment'])
        ->name('customers.equipments.destroy');

    Route::resource('products', ProductController::class);
    Route::post('products/{move-stock}', [ProductController::class, 'moveStock'])
        ->name('products.move-stock');

    Route::resource('services', ServiceController::class);
    Route::get('/financial', [FinancialTransactionController::class, 'index'])->name('financial.index');

    // Perfil Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
