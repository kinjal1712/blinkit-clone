<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
Use App\Models\Category;
use App\Models\Product;

class Subcategory extends Model
{
    protected $fillable=[
        'category_id','name','slug','image'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
