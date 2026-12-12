<?php

use App\Http\Controllers\API\CashMovementAPIController;
use App\Http\Controllers\API\ItemAPIController;
use App\Http\Controllers\API\MemberAPIController;
use App\Http\Controllers\API\OrderAPIController;
use App\Http\Controllers\API\PromotionAPIController;
use App\Http\Controllers\API\SettingAPIController;
use App\Http\Controllers\API\ShiftAPIController;
use App\Http\Controllers\API\StaffAPIController;
use App\Http\Controllers\API\StockLogAPIController;
use App\Http\Controllers\API\SyncAPIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/health', function () {
    try {
        DB::select('SELECT 1');

        return response()->json([
            'ok' => true,
            'database' => config('database.connections.'.config('database.default').'.database'),
            'users_count' => Schema::hasTable('users') ? DB::table('users')->count() : -1,
        ]);
    } catch (Throwable $e) {
        return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
    }
});

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Unified single-request polling endpoint
    Route::get('/sync', [SyncAPIController::class, 'index']);

    Route::get('/inventory', [ItemAPIController::class, 'index']);
    Route::post('/inventory', [ItemAPIController::class, 'store'])
        ->middleware('role:Manager');
    Route::put('/inventory/{item}', [ItemAPIController::class, 'update'])
        ->middleware('role:Manager');
    Route::delete('/inventory/{item}', [ItemAPIController::class, 'destroy'])
        ->middleware('role:Manager');
    Route::post('/inventory/mutate', [ItemAPIController::class, 'mutateStock'])
        ->middleware('role:Manager');

    Route::get('/members', [MemberAPIController::class, 'index']);
    Route::post('/members', [MemberAPIController::class, 'store'])
        ->middleware('role:Cashier,Manager,Marketing');

    Route::get('/promotions', [PromotionAPIController::class, 'index']);
    Route::post('/promotions', [PromotionAPIController::class, 'store'])
        ->middleware('role:Marketing,Manager');
    Route::patch('/promotions/{promotion}/toggle', [PromotionAPIController::class, 'toggle'])
        ->middleware('role:Marketing,Manager');
    Route::delete('/promotions/{promotion}', [PromotionAPIController::class, 'destroy'])
        ->middleware('role:Marketing,Manager');

    Route::get('/orders', [OrderAPIController::class, 'index'])
        ->middleware('role:Cashier,Manager');
    Route::post('/orders', [OrderAPIController::class, 'store'])
        ->middleware('role:Cashier');
    Route::delete('/orders/{order}/open-bill', [OrderAPIController::class, 'cancelOpenBill'])
        ->middleware('role:Cashier');
    Route::post('/orders/{order}/complete', [OrderAPIController::class, 'complete'])
        ->middleware('role:Cashier,Manager');
    Route::post('/orders/{order}/request-void', [OrderAPIController::class, 'requestVoid'])
        ->middleware('role:Cashier');
    Route::post('/orders/{order}/approve-void', [OrderAPIController::class, 'approveVoid'])
        ->middleware('role:Manager');
    Route::post('/orders/{order}/reject-void', [OrderAPIController::class, 'rejectVoid'])
        ->middleware('role:Manager');
    Route::post('/orders/{order}/force-void', [OrderAPIController::class, 'forceVoid'])
        ->middleware('role:Manager');

    Route::get('/shifts', [ShiftAPIController::class, 'index'])
        ->middleware('role:Manager');
    Route::post('/shifts/open', [ShiftAPIController::class, 'open'])
        ->middleware('role:Cashier');
    Route::post('/shifts/close', [ShiftAPIController::class, 'close'])
        ->middleware('role:Cashier');

    Route::get('/cash-movements', [CashMovementAPIController::class, 'index'])
        ->middleware('role:Cashier,Manager');
    Route::post('/cash-movements', [CashMovementAPIController::class, 'store'])
        ->middleware('role:Cashier,Manager');

    Route::get('/settings', [SettingAPIController::class, 'show']);
    Route::put('/settings', [SettingAPIController::class, 'update'])
        ->middleware('role:Manager');
    Route::post('/therapists', [SettingAPIController::class, 'storeTherapist'])
        ->middleware('role:Manager');
    Route::delete('/therapists/{therapist}', [SettingAPIController::class, 'destroyTherapist'])
        ->middleware('role:Manager');

    Route::get('/staff', [StaffAPIController::class, 'index'])
        ->middleware('role:Manager');
    Route::post('/staff', [StaffAPIController::class, 'store'])
        ->middleware('role:Manager');
    Route::patch('/staff/{user}/toggle', [StaffAPIController::class, 'toggleActive'])
        ->middleware('role:Manager');
    Route::delete('/staff/{user}', [StaffAPIController::class, 'destroy'])
        ->middleware('role:Manager');

    Route::get('/stock-logs', [StockLogAPIController::class, 'index'])
        ->middleware('role:Manager');
});
