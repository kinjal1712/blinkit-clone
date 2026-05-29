<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeliveryTracking;
use App\Models\Order;
use App\Events\DeliveryLocationUpdated;

class DeliveryTrackingController extends Controller
{
    public function updateLocation(Request $request,Order $order)
    {
        $tracking = DeliveryTracking::UpdateOrCreate(
            [
                'order_id'=>$order->id
            ],
            [
                'latitude'=>$request->latitude,
                'longitude'=>$request->longitude
            ]
        );

        broadcast(new DeliveryLocationUpdated($tracking))->toOthers();

        return response()->json([
            'success'=>true,
            'message'=>'Location Updated',
            'tracking'=>$tracking,
        ]);
    }
}
