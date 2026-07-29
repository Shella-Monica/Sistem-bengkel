<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartTransaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'type',
        'item_id',
        'service_id',
        'mechanic_id',
        'qty',
        'user_id',
        'price',
    ];

    protected $casts = [
        'id' => 'string',
    ];
}
