<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected $casts = [
        'price' => 'float',
        'rating' => 'float',
        'reviewsCount' => 'integer',
        'gallery' => 'array',
        'specs' => 'array',
        'features' => 'array'
    ];

    protected $attributes = [
        'rating' => 5.0,
        'reviewsCount' => 0
    ];
}
