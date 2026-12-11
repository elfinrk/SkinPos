<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';

    protected $primaryKey = 'sku';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'sku',
        'name',
        'type',
        'price',
        'cost_price',
        'stock',
        'exp',
        'sold',
        'is_critical_stock',
        'variants_json',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'cost_price' => 'integer',
            'stock' => 'integer',
            'sold' => 'integer',
            'is_critical_stock' => 'boolean',
            'variants_json' => 'array',
        ];
    }

    public function isService(): bool
    {
        return in_array($this->type, ['Layanan', 'Service', 'Treatment'], true);
    }
}
