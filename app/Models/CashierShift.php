<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashierShift extends Model
{
    protected $table = 'cashier_shifts';

    protected $fillable = [
        'cashier_id',
        'status',
        'starting_cash',
        'cash_sales',
        'qris_sales',
        'debit_sales',
        'other_sales',
        'cash_in',
        'cash_out',
        'expected_cash',
        'actual_cash',
        'difference',
        'notes',
        'shift_start',
        'shift_end',
        'shift_date',
        'opened_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'starting_cash' => 'integer',
            'cash_sales' => 'integer',
            'qris_sales' => 'integer',
            'debit_sales' => 'integer',
            'other_sales' => 'integer',
            'cash_in' => 'integer',
            'cash_out' => 'integer',
            'expected_cash' => 'integer',
            'actual_cash' => 'integer',
            'difference' => 'integer',
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /**
     * Retrieve the currently open shift or create a fresh one (Majoo-style shift isolation).
     */
    public static function currentOpen(string $defaultCashierName = 'Kasir'): self
    {
        $open = static::where('status', 'open')->latest('id')->first();

        if ($open) {
            return $open;
        }

        return static::create([
            'cashier_id' => $defaultCashierName,
            'status' => 'open',
            'starting_cash' => 0,
            'shift_start' => now()->format('H.i'),
            'shift_date' => now()->format('d/m/Y'),
            'opened_at' => now(),
        ]);
    }
}
