<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\CloseShiftRequest;
use App\Http\Requests\OpenShiftRequest;
use App\Http\Resources\ShiftResource;
use App\Models\CashierShift;
use App\Models\CashMovement;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ShiftAPIController extends BaseController
{
    public function index(): JsonResponse
    {
        $shifts = CashierShift::where('status', 'closed')->orderByDesc('id')->get();

        return $this->sendResponse(
            ShiftResource::collection($shifts),
            'Data laporan shift berhasil diambil.'
        );
    }

    public function open(OpenShiftRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $shift = CashierShift::currentOpen($user);
        $shift->update([
            'user_id' => $user?->id,
            'cashier_id' => ($validated['cashier_name'] ?? null) ?: ($user?->name ?? 'Kasir'),
            'starting_cash' => (int) $validated['starting_cash'],
        ]);

        return $this->sendResponse(
            (new ShiftResource($shift->fresh()))->resolve(),
            "Modal shift {$shift->cashier_id} diperbarui."
        );
    }

    public function close(CloseShiftRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $closedShift = DB::transaction(function () use ($validated, $request) {
            $user = $request->user();
            $shift = CashierShift::where('status', 'open')
                ->when($user, fn ($q) => $q->where('user_id', $user->id))
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if (! $shift) {
                $shift = CashierShift::currentOpen($user);
            }

            $shiftCompleted = Order::where('shift_id', $shift->id)
                ->where('status', 'completed')
                ->get();

            $cashSales = 0;
            $qrisSales = 0;
            $debitSales = 0;
            $otherSales = 0;

            foreach ($shiftCompleted as $order) {
                $payments = $order->payments_json;
                if (! empty($payments) && is_array($payments)) {
                    foreach ($payments as $p) {
                        $amt = (int) ($p['amount'] ?? 0);
                        match ($p['method'] ?? 'Cash') {
                            'Cash' => $cashSales += $amt,
                            'QRIS' => $qrisSales += $amt,
                            'Debit' => $debitSales += $amt,
                            default => $otherSales += $amt,
                        };
                    }
                } else {
                    match ($order->payment_method) {
                        'Cash' => $cashSales += $order->total_amount,
                        'QRIS' => $qrisSales += $order->total_amount,
                        'Debit' => $debitSales += $order->total_amount,
                        default => $otherSales += $order->total_amount,
                    };
                }
            }

            $cashIn = (int) CashMovement::where('shift_id', $shift->id)->where('type', 'in')->sum('amount');
            $cashOut = (int) CashMovement::where('shift_id', $shift->id)->where('type', 'out')->sum('amount');

            $expectedCash = $shift->starting_cash + $cashSales + $cashIn - $cashOut;
            $actualCash = (int) $validated['actual_cash'];
            $difference = $actualCash - $expectedCash;

            $shift->update([
                'status' => 'closed',
                'cash_sales' => $cashSales,
                'qris_sales' => $qrisSales,
                'debit_sales' => $debitSales,
                'other_sales' => $otherSales,
                'cash_in' => $cashIn,
                'cash_out' => $cashOut,
                'expected_cash' => $expectedCash,
                'actual_cash' => $actualCash,
                'difference' => $difference,
                'notes' => ($validated['notes'] ?? null) ?: 'Tutup shift normal',
                'shift_end' => now()->format('H.i'),
                'closed_at' => now(),
            ]);

            return $shift->fresh();
        });

        return $this->sendResponse(
            new ShiftResource($closedShift),
            'Laporan shift berhasil disimpan.',
            201
        );
    }
}
