<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShiftResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cashierName' => $this->cashier_id,
            'status' => $this->status ?? 'closed',
            'initialFloat' => (int) $this->starting_cash,
            'cashSales' => (int) $this->cash_sales,
            'qrisSales' => (int) $this->qris_sales,
            'debitSales' => (int) $this->debit_sales,
            'otherSales' => (int) $this->other_sales,
            'cashIn' => (int) $this->cash_in,
            'cashOut' => (int) $this->cash_out,
            'expectedCash' => (int) $this->expected_cash,
            'actualCash' => (int) $this->actual_cash,
            'discrepancy' => (int) $this->difference,
            'note' => $this->notes,
            'startTime' => $this->shift_start,
            'endTime' => $this->shift_end,
            'date' => $this->shift_date,
        ];
    }
}
