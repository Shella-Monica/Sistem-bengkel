<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartPurchase extends Model
{
    use HasFactory;
    protected $fillable = [
        'item_id',
        'qty',
        'price',
        'description',
        'user_id',
    ];

    protected $casts = [
        'id' => 'string',
    ];
}
