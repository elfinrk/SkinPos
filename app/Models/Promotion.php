<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $table = 'promotions';

    protected $primaryKey = 'code';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'code',
        'name',
        'type',
        'discount_type',
        'value_detail',
        'min_purchase',
        'valid_until',
        'quota',
        'claims_count',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_purchase' => 'integer',
            'valid_until' => 'date:Y-m-d',
            'quota' => 'integer',
            'claims_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
