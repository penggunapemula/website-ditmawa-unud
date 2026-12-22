<?php

namespace App\Modules\Chat\Services;

use App\Modules\Chat\Enums\ConversationStatus;
use App\Models\User;
use App\Modules\Chat\Models\Conversation;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ConversationService
{
    public function __construct(private ChatContactResolver $contacts) {}

    /**
     * Membuat percakapan baru, atau mengembalikan percakapan aktif yang sudah ada
     * (untuk percakapan pribadi dengan tipe & konteks yang sama).
     *
     * @throws AuthorizationException
     */
    public function start(User $creator, array $data): Conversation
    {
        $participants = User::whereIn('id', $data['participant_ids'])->get();
        $isGroup = ! empty($data['is_group']) || $participants->count() > 1;

        if ($isGroup && $creator->isMahasiswa()) {
            throw new AuthorizationException('Percakapan kelompok hanya dapat dibuat oleh dosen atau admin.');
        }
        foreach ($participants as $user) {
            if (! $this->contacts->canContact($creator, $user)) {
                throw new AuthorizationException("Anda tidak memiliki hubungan untuk memulai percakapan dengan {$user->name}.");
            }
        }

        $context = $this->resolveContext($creator, $data['context_type'] ?? null, $data['context_id'] ?? null);

        if (! $isGroup && ($existing = $this->findExisting($creator, $participants->first(), $data['type'], $context))) {
            return $existing;
        }

        return DB::transaction(function () use ($creator, $participants, $data, $isGroup, $context) {
            $conversation = Conversation::create([
                'type' => $data['type'],
                'title' => $data['title'] ?? null,
                'is_group' => $isGroup,
                'context_type' => $context ? array_search($context::class, Relation::morphMap(), true) : null,
                'context_id' => $context?->getKey(),
                'status' => ConversationStatus::Active,
                'created_by' => $creator->id,
            ]);

            foreach ($participants->push($creator)->unique('id') as $user) {
                $conversation->participants()->create(['user_id' => $user->id, 'joined_at' => now()]);
            }

            return $conversation;
        });
    }

    public function complete(Conversation $conversation): Conversation
    {
        $conversation->update(['status' => ConversationStatus::Completed]);

        return $conversation;
    }

    public function markRead(Conversation $conversation, User $user): void
    {
        $conversation->participants()->where('user_id', $user->id)->update(['last_read_at' => now()]);
    }

    private function resolveContext(User $creator, ?string $type, ?int $id)
    {
        if (! $type) {
            return null;
        }
        $class = Relation::getMorphedModel($type);
        $model = $class ? $class::find($id) : null;

        if (! $model || ! Gate::forUser($creator)->allows('view', $model)) {
            throw new AuthorizationException('Anda tidak memiliki akses ke pengajuan yang dirujuk.');
        }

        return $model;
    }

    private function findExisting(User $creator, User $other, string $type, $context): ?Conversation
    {
        return Conversation::query()
            ->where('is_group', false)->where('type', $type)
            ->where('status', ConversationStatus::Active->value)
            ->when($context,
                fn ($q) => $q->where('context_type', array_search($context::class, Relation::morphMap(), true))->where('context_id', $context->getKey()),
                fn ($q) => $q->whereNull('context_type'))
            ->forUser($creator)->forUser($other)
            ->first();
    }
}
