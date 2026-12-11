<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAuditLog extends Model
{
    protected $table = 'stock_audit_logs';

    protected $fillable = [
        'item_id',
        'item_name',
        'user_name',
        'change_type',
        'quantity',
        'reason',
        'supplier_name',
        'system_stock',
        'physical_stock',
        'log_time',
        'log_date',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'system_stock' => 'integer',
            'physical_stock' => 'integer',
        ];
    }
}
