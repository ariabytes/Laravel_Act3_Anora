<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    protected $fillable = [
        'order_id',
        'status'
    ];

    public function orders()
    {
        return $this->belongsTo(Orders::class);
    }
}
