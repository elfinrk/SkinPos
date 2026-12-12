<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashierShift extends Model
{
    protected $table = 'cashier_shifts';

    protected $fillable = [
        'user_id',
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
     * Retrieve the currently open shift for the authenticated cashier or create a fresh one.
     */
    public static function currentOpen(User|string|null $owner = null): self
    {
        if ($owner instanceof User) {
            $open = static::where('status', 'open')
                ->where('user_id', $owner->id)
                ->latest('id')
                ->first();

            if ($open) {
                return $open;
            }

            return static::create([
                'user_id' => $owner->id,
                'cashier_id' => $owner->name,
                'status' => 'open',
                'starting_cash' => 0,
                'shift_start' => now()->format('H.i'),
                'shift_date' => now()->format('d/m/Y'),
                'opened_at' => now(),
            ]);
        }

        $name = $owner ?: 'Kasir';
        $open = static::where('status', 'open')
            ->where('cashier_id', $name)
            ->latest('id')
            ->first();

        if ($open) {
            return $open;
        }

        return static::create([
            'cashier_id' => $name,
            'status' => 'open',
            'starting_cash' => 0,
            'shift_start' => now()->format('H.i'),
            'shift_date' => now()->format('d/m/Y'),
            'opened_at' => now(),
        ]);
    }
}
