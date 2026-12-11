<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashMovement extends Model
{
    protected $table = 'cash_movements';

    protected $fillable = [
        'cashier_id',
        'shift_id',
        'type',
        'amount',
        'reason',
        'movement_time',
        'movement_date',
    ];

    protected function casts(): array
    {
        return [
            'shift_id' => 'integer',
            'amount' => 'integer',
        ];
    }
}
