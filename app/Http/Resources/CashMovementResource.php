<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashMovementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cashierName' => $this->cashier_id,
            'type' => $this->type,
            'amount' => (int) $this->amount,
            'reason' => $this->reason,
            'time' => $this->movement_time,
            'date' => $this->movement_date,
        ];
    }
}
