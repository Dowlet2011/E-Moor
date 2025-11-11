<?php

namespace App\Models;

use Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'attribute_id',
        'color_id',
        'size_id',
        'name',
        'description',
        'price',
        'is_discount',
        'discount_percent',
        'is_new',
        'is_stock',
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function attribute() {
        return $this->belongsTo(Attribute::class);
    }

    public function size() {
        return $this->belongsTo(Size::class);
    }

    public function color() {
        return $this->belongsTo(Color::class);
    }
}
