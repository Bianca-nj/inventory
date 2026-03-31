<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'report_date',
        'total_revenue',
        'total_units_sold',
        'total_restock_cost',
        'total_expenses',
        'net_profit',
        'best_selling_product',
        'low_stock_items',
    ];

    protected $casts = [
        'low_stock_items' => 'array',
    ];
}
