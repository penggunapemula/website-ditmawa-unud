<?php

use App\Models\User;
use App\Modules\Chat\Models\ConversationParticipant;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', fn (User $user, int $id) => $user->id === $id);

// Private channel percakapan: hanya peserta yang boleh subscribe.
Broadcast::channel('conversations.{conversationId}', function (User $user, int $conversationId) {
    return ConversationParticipant::where('conversation_id', $conversationId)->where('user_id', $user->id)->exists();
});
