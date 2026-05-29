<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\DeliveryTracking;

class Order extends Model
{
    protected $guarded=[];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function tracking()
    {
        return $this->hasOne(DeliveryTracking::class);
    }
}
