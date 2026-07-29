<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Item extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'category_id',
        'item_name',
        'brand',
        'stock',
        'capital_price',
        'selling_price',
        'image',
    ];

    protected $casts = [
        'id' => 'string',
    ];
}
