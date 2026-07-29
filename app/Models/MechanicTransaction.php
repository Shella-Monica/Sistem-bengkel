<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MechanicTransaction extends Model
{
    use HasFactory;
     protected $fillable = [
        'mechanic_id',
        'transaction_id',
        'list_transaction_id',
        'month',
        'bonus_barang',
        'bonus_jasa',
        'total_bonus'
    ];

    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class, 'mechanic_id', 'id')->withTrashed();
    }
}
