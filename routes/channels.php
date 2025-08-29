<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{receive_id}', function ($user, $receive_id) {
    return (int) $user->id === (int) $receive_id;
});
