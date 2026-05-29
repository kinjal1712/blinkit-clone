<?php

namespace App\Models;
use App\Models\Product;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'label',
        'price',
        'stock',
        'discount_percentage',
        'discounted_price',
        'is_offer_active',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
