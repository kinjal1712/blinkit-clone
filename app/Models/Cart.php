<?php

namespace App\Models;
use App\Models\User;
use App\Models\CartItem;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable=[
        'user_id'
    ];
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
    public function user()
    {
        return $this->belongsTO(User::class);
    }
}
