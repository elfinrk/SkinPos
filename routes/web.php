<?php

use App\Http\Controllers\CashierController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\MarketingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect(Auth::user()->portalRoute());
    }

    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return redirect(Auth::user()->portalRoute());
})->middleware(['auth', 'active'])->name('dashboard');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/cashier', [CashierController::class, 'index'])
        ->middleware('role:Cashier')
        ->name('cashier.index');

    Route::get('/manager', [ManagerController::class, 'index'])
        ->middleware('role:Manager')
        ->name('manager.index');

    Route::get('/marketing', [MarketingController::class, 'index'])
        ->middleware('role:Marketing')
        ->name('marketing.index');
});

require __DIR__.'/auth.php';
