<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PromotionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->code,
            'code' => $this->code,
            'name' => $this->name,
            'type' => $this->type,
            'discount_type' => $this->discount_type ?? 'percent',
            'value' => $this->value_detail,
            'min_purchase' => (int) $this->min_purchase,
            'valid_until' => $this->valid_until ? $this->valid_until->format('Y-m-d') : null,
            'quota' => $this->quota !== null ? (int) $this->quota : null,
            'usage' => (int) $this->claims_count,
            'status' => $this->is_active ? 'Active' : 'Inactive',
            'is_active' => (bool) $this->is_active,
        ];
    }
}
