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
            'members' => MemberResource::collection(Member::orderBy('phone')->get())->resolve(),
            'promotions' => PromotionResource::collection(Promotion::orderByDesc('created_at')->orderBy('code')->get())->resolve(),
            'settings' => StoreSetting::current(),
        ];

        if ($role === 'Cashier') {
            $shift = CashierShift::currentOpen($request->user());
            $cashierOrders = Order::where(function ($q) use ($shift) {
                $q->where('shift_id', $shift->id)
                    ->orWhere('status', 'pending')
                    ->orWhereDate('created_at', today());
            })->orderByDesc('created_at')->orderByDesc('order_number')->limit(100)->get();

            $payload['orders'] = OrderResource::collection($cashierOrders)->resolve();
            $payload['cashMovements'] = CashMovementResource::collection(CashMovement::where('shift_id', $shift->id)->orderByDesc('id')->limit(100)->get())->resolve();
            $payload['therapists'] = TherapistResource::collection(Therapist::where('is_active', true)->orderBy('name')->get())->resolve();
            $payload['activeShift'] = (new ShiftResource($shift))->resolve();
        }

        if ($role === 'Marketing') {
            $memberOrders = Order::whereNotNull('member_id')->where('status', 'completed')->orderByDesc('created_at')->limit(200)->get();
            $payload['orders'] = OrderResource::collection($memberOrders)->resolve();
        }

        if ($role === 'Manager') {
            $payload['orders'] = OrderResource::collection(Order::orderByDesc('created_at')->orderByDesc('order_number')->limit(200)->get())->resolve();
            $payload['therapists'] = TherapistResource::collection(Therapist::orderBy('name')->get())->resolve();
            $payload['stockLogs'] = StockLogResource::collection(StockAuditLog::orderByDesc('id')->limit(150)->get())->resolve();
            $payload['cashMovements'] = CashMovementResource::collection(CashMovement::orderByDesc('id')->limit(100)->get())->resolve();
            $payload['shifts'] = ShiftResource::collection(CashierShift::where('status', 'closed')->orderByDesc('id')->limit(100)->get())->resolve();
            $payload['staff'] = User::orderBy('role')->orderBy('name')->get(['id', 'name', 'username', 'email', 'role', 'is_active']);
        }

        return $this->sendResponse($payload, 'Sinkronisasi data berhasil.');
    }
}
