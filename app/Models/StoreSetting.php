<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $table = 'store_settings';

    protected $fillable = [
        'clinic_name',
        'clinic_address',
        'tax_rate',
        'service_charge_rate',
        'therapist_commission_rate',
    ];

    protected function casts(): array
    {
        return [
            'tax_rate' => 'float',
            'service_charge_rate' => 'float',
            'therapist_commission_rate' => 'float',
        ];
    }

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'clinic_name' => 'Esthetic Rosereve Japan',
            'clinic_address' => 'Jakarta Selatan',
            'tax_rate' => 0,
            'service_charge_rate' => 0,
            'therapist_commission_rate' => 10,
        ]);
    }
}
