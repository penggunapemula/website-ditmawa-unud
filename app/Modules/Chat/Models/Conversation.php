<?php

namespace App\Modules\Chat\Models;

use App\Modules\Chat\Enums\ConversationStatus;
use App\Modules\Chat\Enums\ConversationType;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Conversation extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => ConversationType::class,
            'status' => ConversationStatus::class,
            'is_group' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conversation_participants')->withPivot(['joined_at', 'last_read_at']);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /** Pengajuan prestasi / PKM yang dibahas (morph map: achievement, pkm_submission). */
    public function context(): MorphTo
    {
        return $this->morphTo('context', 'context_type', 'context_id');
    }

    public function scopeForUser(Builder $q, User $user): Builder
    {
        return $q->whereHas('participants', fn (Builder $p) => $p->where('user_id', $user->id));
    }

    public function isParticipant(User $user): bool
    {
        return $this->participants()->where('user_id', $user->id)->exists();
    }

    public function isActive(): bool
    {
        return $this->status === ConversationStatus::Active;
    }

    /** Nama percakapan dari sudut pandang pengguna tertentu. */
    public function displayTitle(User $viewer): string
    {
        if ($this->title) {
            return $this->title;
        }

        return $this->users->where('id', '!=', $viewer->id)->pluck('name')->join(', ') ?: 'Percakapan';
    }
}
