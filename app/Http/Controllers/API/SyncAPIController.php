<?php

namespace App\Http\Controllers\API;

use App\Http\Resources\CashMovementResource;
use App\Http\Resources\ItemResource;
use App\Http\Resources\MemberResource;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PromotionResource;
use App\Http\Resources\ShiftResource;
use App\Http\Resources\StockLogResource;
use App\Http\Resources\TherapistResource;
use App\Models\CashierShift;
use App\Models\CashMovement;
use App\Models\Item;
use App\Models\Member;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\StockAuditLog;
use App\Models\StoreSetting;
use App\Models\Therapist;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncAPIController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $role = $request->user()?->role;

        $payload = [
            'inventory' => ItemResource::collection(Item::orderBy('sku')->get())->resolve(),
            'orders' => OrderResource::collection(Order::orderByDesc('created_at')->orderByDesc('order_number')->limit(200)->get())->resolve(),
            'members' => MemberResource::collection(Member::orderBy('phone')->get())->resolve(),
            'promotions' => PromotionResource::collection(Promotion::orderByDesc('created_at')->orderBy('code')->get())->resolve(),
            'therapists' => TherapistResource::collection(Therapist::where('is_active', true)->orderBy('name')->get())->resolve(),
            'settings' => StoreSetting::current(),
        ];

        if (in_array($role, ['Cashier', 'Manager'], true)) {
            $payload['stockLogs'] = StockLogResource::collection(StockAuditLog::orderByDesc('id')->limit(150)->get())->resolve();
            $payload['cashMovements'] = CashMovementResource::collection(CashMovement::orderByDesc('id')->limit(100)->get())->resolve();
        }

        if ($role === 'Cashier') {
            $payload['activeShift'] = (new ShiftResource(CashierShift::currentOpen($request->user()?->name ?? 'Kasir')))->resolve();
        }

        if ($role === 'Manager') {
            $payload['shifts'] = ShiftResource::collection(CashierShift::where('status', 'closed')->orderByDesc('id')->limit(100)->get())->resolve();
            $payload['staff'] = User::orderBy('role')->orderBy('name')->get(['id', 'name', 'email', 'role', 'is_active']);
        }

        return $this->sendResponse($payload, 'Sinkronisasi data berhasil.');
    }
}
