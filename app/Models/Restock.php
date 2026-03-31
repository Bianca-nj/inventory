<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restock extends Model
{
    protected $fillable = [
        'product_id',
        'quantity_added',
        'cost_per_unit',
        'total_cost',
        'restock_date',
        'notes',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
