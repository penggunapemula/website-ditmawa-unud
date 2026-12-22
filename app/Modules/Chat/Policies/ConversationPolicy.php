<?php

namespace App\Modules\Chat\Policies;

use App\Models\User;
use App\Modules\Chat\Models\Conversation;

class ConversationPolicy
{
    /** Pengguna hanya dapat mengakses percakapan yang diikutinya. */
    public function view(User $user, Conversation $conversation): bool
    {
        return $conversation->isParticipant($user);
    }

    public function send(User $user, Conversation $conversation): bool
    {
        return $this->view($user, $conversation) && $conversation->isActive();
    }

    /** Hanya pembuat percakapan atau admin (peserta) yang dapat menyelesaikan. */
    public function complete(User $user, Conversation $conversation): bool
    {
        return $this->view($user, $conversation) && ($user->isAdmin() || $conversation->created_by === $user->id);
    }
}
