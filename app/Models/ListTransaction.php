<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListTransaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'transaction_id',
        'type',
        'item_id',
        'service_id',
        'qty',
        'capital_price',
        'selling_price',
        'user_id',
        'mechanic_id',

    ];

    protected $casts = [
        'id' => 'string',
    ];
}
