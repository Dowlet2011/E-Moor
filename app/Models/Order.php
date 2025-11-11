<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'total_amount',
        'shipping_address',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
