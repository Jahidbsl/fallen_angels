<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    protected $casts = [
        'images'          => 'array',
        'variant_options' => 'array',
        'variants'        => 'array',
        'tags'            => 'array',
        'is_active'       => 'boolean',
        'featured'        => 'boolean',
        'in_stock'        => 'boolean',
        'on_sale'         => 'boolean',
        'price'           => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'weight'          => 'decimal:2',
        'height'          => 'decimal:2',
        'width'           => 'decimal:2',
        'length'          => 'decimal:2',
    ];
    public function category()
    {
        return $this->belongsTo(category::class);
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function offer()
    {
        return $this->hasOne(Offer::class);
    }
}
