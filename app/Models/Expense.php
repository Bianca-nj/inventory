<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'expense_name',
        'category',
        'amount',
        'expense_date',
        'notes',
    ];
}
