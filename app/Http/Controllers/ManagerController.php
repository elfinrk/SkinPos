<?php

namespace App\Http\Controllers;

use App\Http\Resources\CashMovementResource;
use App\Http\Resources\ItemResource;
use App\Http\Resources\OrderResource;
use App\Http\Resources\ShiftResource;
use App\Http\Resources\StockLogResource;
use App\Http\Resources\TherapistResource;
use App\Models\CashierShift;
use App\Models\CashMovement;
use App\Models\Item;
use App\Models\Order;
use App\Models\StockAuditLog;
use App\Models\StoreSetting;
use App\Models\Therapist;
use App\Models\User;
use Illuminate\View\View;

class ManagerController extends Controller
{
    public function index(): View
    {
        return view('manager.index', [
            'initialOrders' => OrderResource::collection(Order::orderByDesc('created_at')->orderByDesc('order_number')->limit(200)->get())->resolve(),
            'initialInventory' => ItemResource::collection(Item::orderBy('sku')->get())->resolve(),
            'initialStockLogs' => StockLogResource::collection(StockAuditLog::orderByDesc('id')->limit(150)->get())->resolve(),
            'initialShifts' => ShiftResource::collection(CashierShift::where('status', 'closed')->orderByDesc('id')->limit(100)->get())->resolve(),
            'initialCashMovements' => CashMovementResource::collection(CashMovement::orderByDesc('id')->limit(100)->get())->resolve(),
            'initialTherapists' => TherapistResource::collection(Therapist::orderBy('name')->get())->resolve(),
            'initialSettings' => StoreSetting::current(),
            'initialStaff' => User::orderBy('role')->orderBy('name')->get(['id', 'name', 'username', 'email', 'role', 'is_active']),
        ]);
    }
}
