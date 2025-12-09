<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat', function ($user) {
    if (auth()->check()) {
        return ['id' => $user->id, 'name' => $user->name];
    }
}
);
