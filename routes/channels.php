<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Private Channel Example: Only authenticated user can listen to their order
Broadcast::channel('orders.{orderId}', function ($user, $orderId) {
    return true; // Simplified: check if user is authorized for this order
});

// Presence Channel Example: Returns user data for online tracking in chat room
Broadcast::channel('chat-room.{roomId}', function ($user, $roomId) {
    if ($user) {
        return ['id' => $user->id, 'name' => $user->name];
    }
});
