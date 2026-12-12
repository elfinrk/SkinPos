<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\StoreCashMovementRequest;
use App\Http\Resources\CashMovementResource;
use App\Models\CashierShift;
use App\Models\CashMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CashMovementAPIController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $query = CashMovement::orderByDesc('id');

        if ($request->user()?->role === 'Cashier') {
            $shift = CashierShift::currentOpen($request->user());
            $query->where('shift_id', $shift->id);
        }

        $movements = $query->limit(100)->get();

        return $this->sendResponse(
            CashMovementResource::collection($movements),
            'Data kas masuk/keluar berhasil diambil.'
        );
    }

    public function store(StoreCashMovementRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $shift = CashierShift::currentOpen($request->user());

        $movement = CashMovement::create([
            'cashier_id' => ($validated['cashier_name'] ?? null) ?: $shift->cashier_id,
            'shift_id' => $shift->id,
            'type' => $validated['type'],
            'amount' => (int) $validated['amount'],
            'reason' => $validated['reason'],
            'movement_time' => now()->format('H.i'),
            'movement_date' => $shift->shift_date ?? now()->format('d/m/Y'),
        ]);

        return $this->sendResponse(
            new CashMovementResource($movement),
            $validated['type'] === 'in' ? 'Kas masuk berhasil dicatat.' : 'Kas keluar berhasil dicatat.',
            201
        );
    }
}
