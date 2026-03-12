<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

/*  Broadcast::channel('private-channel{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});  */


Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('manage.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});


Broadcast::channel('public-chat', function () {
    return true;
}); 



/* Broadcast::channel('manage.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
}); */


/* Broadcast::channel('private-channel.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
}); */
