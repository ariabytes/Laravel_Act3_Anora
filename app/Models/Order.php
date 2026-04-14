<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'rice_id',
        'quantity',
        'total_amount',

    ];

    public function rice()
    {
        return $this->belongsTo(Rice::class, 'rice_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }
}
