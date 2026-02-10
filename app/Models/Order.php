<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    
    protected $casts = [
        'estimated_delivery' => 'datetime',
        'payment_details' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
