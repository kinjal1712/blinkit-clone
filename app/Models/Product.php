<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Subcategory;

class Product extends Model
{
    protected $fillable=[
        'category_id','subcategory_id',
        'name','slug','sku',
        'brand',
        'description',
        'tags','status',
        'image','video'
    ];

    public function category()
    {
        return $this->belongsTO(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
}
