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

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('training.{lectureId}.{groupId}', function ($user, $lectureId, $groupId) {
    return \App\Models\LectureChatUser::where('lecture_id', $lectureId)
        ->where('group_id', $groupId)
        ->where('user_id', $user->id)
        ->where('status', 'joined')
        ->exists();
});

