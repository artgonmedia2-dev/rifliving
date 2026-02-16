<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('listing.{id}', function ($user, $id) {
    // Anyone can listen to a public listing pulse, but private data might require auth
    return true; 
});

Broadcast::channel('lead.{id}', function ($user, $id) {
    // Only the assigned agent or admin can listen to specific lead events
    return $user->role === 'admin' || $user->role === 'semsar';
});

Broadcast::channel('chat.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
