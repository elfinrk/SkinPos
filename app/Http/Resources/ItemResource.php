<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isManager = $request->user()?->role === 'Manager';

        return [
            'id' => $this->sku,
            'sku' => $this->sku,
            'name' => $this->name,
            'type' => $this->type,
            'price' => (int) $this->price,
            'cost_price' => $this->when($isManager, (int) $this->cost_price),
            'stock' => (int) $this->stock,
            'exp' => $this->exp,
            'sold' => (int) $this->sold,
            'is_critical_stock' => (bool) $this->is_critical_stock,
            'variants' => $this->variants_json ?? [],
        ];
    }
}
