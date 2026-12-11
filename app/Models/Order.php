<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $primaryKey = 'order_number';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'order_number',
        'cashier_id',
        'shift_id',
        'therapist_name',
        'therapist_commission',
        'member_id',
        'bill_label',
        'items_json',
        'member_json',
        'subtotal',
        'total_cost',
        'discount_amount',
        'manual_discount_amount',
        'tax_amount',
        'service_charge_amount',
        'total_amount',
        'payment_method',
        'payments_json',
        'status',
        'cancel_reason',
        'voucher_json',
        'amount_paid',
        'change_due',
        'order_time',
        'order_date',
    ];

    protected function casts(): array
    {
        return [
            'shift_id' => 'integer',
            'items_json' => 'array',
            'member_json' => 'array',
            'voucher_json' => 'array',
            'payments_json' => 'array',
            'subtotal' => 'integer',
            'total_cost' => 'integer',
            'discount_amount' => 'integer',
            'manual_discount_amount' => 'integer',
            'tax_amount' => 'integer',
            'service_charge_amount' => 'integer',
            'therapist_commission' => 'integer',
            'total_amount' => 'integer',
            'amount_paid' => 'integer',
            'change_due' => 'integer',
        ];
    }
}
