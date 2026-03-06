<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('candidate.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id && $user->role === 'candidate';
});

Broadcast::channel('company.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id && $user->role === 'company';
});
