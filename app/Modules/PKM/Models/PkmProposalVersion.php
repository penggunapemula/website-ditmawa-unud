<?php

namespace App\Modules\PKM\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PkmProposalVersion extends Model
{
    protected $fillable = ['submission_id', 'version_no', 'title', 'abstract', 'change_note', 'created_by', 'locked_at'];

    protected function casts(): array
    {
        return ['locked_at' => 'datetime'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(PkmSubmission::class, 'submission_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(PkmDocument::class, 'pkm_proposal_version_documents', 'version_id', 'document_id')->withTimestamps();
    }
}
