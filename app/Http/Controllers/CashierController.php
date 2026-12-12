<?php

namespace App\Http\Controllers;

use App\Http\Resources\CashMovementResource;
use App\Http\Resources\ItemResource;
use App\Http\Resources\MemberResource;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PromotionResource;
use App\Http\Resources\ShiftResource;
use App\Http\Resources\TherapistResource;
use App\Models\CashierShift;
use App\Models\CashMovement;
use App\Models\Item;
use App\Models\Member;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\Therapist;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CashierController extends Controller
{
    public function index(Request $request): View
    {
        $shift = CashierShift::currentOpen($request->user());

        $cashierOrders = Order::where(function ($q) use ($shift) {
            $q->where('shift_id', $shift->id)
                ->orWhere('status', 'pending')
                ->orWhereDate('created_at', today());
        })->orderByDesc('created_at')->orderByDesc('order_number')->limit(100)->get();

        return view('cashier.index', [
            'initialInventory' => ItemResource::collection(Item::orderBy('sku')->get())->resolve(),
            'initialOrders' => OrderResource::collection($cashierOrders)->resolve(),
            'initialMembers' => MemberResource::collection(Member::orderBy('phone')->get())->resolve(),
            'initialPromos' => PromotionResource::collection(Promotion::orderByDesc('created_at')->orderBy('code')->get())->resolve(),
            'initialCashMovements' => CashMovementResource::collection(CashMovement::where('shift_id', $shift->id)->orderByDesc('id')->limit(100)->get())->resolve(),
            'initialTherapists' => TherapistResource::collection(Therapist::where('is_active', true)->orderBy('name')->get())->resolve(),
            'initialSettings' => StoreSetting::current(),
            'activeShift' => (new ShiftResource($shift))->resolve(),
        ]);
    }
}
