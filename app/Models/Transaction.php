<?php

namespace App\Models;
use App\Models\Balance;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'code',
        'plate_number',
        'pay',
        'mechanic_id',
        'user_id',
        'price_total',
        'draft_status',
    ];

   public function mechanic()
{
    return $this->belongsTo(Mechanic::class, 'mechanic_id');
}


    protected $casts = [
        'id' => 'string',
    ];
}
