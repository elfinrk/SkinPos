<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'itemId' => $this->item_id,
            'itemName' => $this->item_name,
            'item' => $this->item_name,
            'user' => $this->user_name,
            'type' => $this->change_type,
            'qty' => (int) $this->quantity,
            'reason' => $this->reason,
            'supplierName' => $this->supplier_name,
            'systemStock' => $this->system_stock,
            'physicalStock' => $this->physical_stock,
            'time' => $this->log_time,
            'date' => $this->log_date,
        ];
    }
}
