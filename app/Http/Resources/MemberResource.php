<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'phone' => $this->phone,
            'name' => $this->name,
            'dob' => $this->birth_date ? $this->birth_date->format('Y-m-d') : null,
            'discount' => (float) $this->discount_rate,
            'status_label' => $this->status_label,
        ];
    }
}
