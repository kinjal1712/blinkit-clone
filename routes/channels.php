<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('orders.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('notifications.{id}',function($user,$id){
    return (int) $user->id === (int) $id;
});

Broadcast::channel('tracking.{userId}',function($user,$userId){
    return(int) $user->id === (int) $userId;
});