<?php

namespace App\Modules\PKM\Services;

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Events\PkmStatusChanged;
use App\Modules\PKM\Models\PkmDocument;
use App\Modules\PKM\Models\PkmProposalVersion;
use App\Modules\PKM\Models\PkmSubmission;
use App\Modules\PKM\Models\PkmTeam;
use App\Support\PrivateFileStorage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PkmSubmissionService
{
    public function __construct(private PrivateFileStorage $files) {}

    public function create(User $actor, PkmTeam $team, array $data, array $documents = []): PkmSubmission
    {
        if ($team->submission()->exists()) {
            throw ValidationException::withMessages(['title' => 'Tim ini sudah memiliki proposal.']);
        }

        return DB::transaction(function () use ($actor, $team, $data, $documents) {
            $submission = $team->submission()->create([
                'title' => $data['title'], 'abstract' => $data['abstract'] ?? null, 'status' => PkmStatus::Draft,
            ]);
            $storedDocuments = $this->storeDocuments($submission, $documents, $data['type'] ?? 'draft', $actor);
            $this->createVersion($submission, $actor, $data, 'Versi awal proposal.', $storedDocuments);
            $this->history($submission, null, PkmStatus::Draft, $actor);

            return $submission;
        });
    }

    public function update(PkmSubmission $submission, User $actor, array $data, array $documents = []): PkmSubmission
    {
        return DB::transaction(function () use ($submission, $actor, $data, $documents) {
            $submission = PkmSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());
            $currentVersion = $submission->proposalVersions()->with('documents')->first();
            $submission->update(['title' => $data['title'], 'abstract' => $data['abstract'] ?? null]);
            $storedDocuments = $this->storeDocuments($submission, $documents, $data['type'] ?? 'proposal', $actor);
            $versionDocuments = $storedDocuments->isNotEmpty()
                ? $storedDocuments
                : ($currentVersion?->documents ?? $submission->documents()->get());
            $this->createVersion($submission, $actor, $data, $data['change_note'], $versionDocuments);

            return $submission->refresh();
        });
    }

    /** "Sistem memvalidasi data dan dokumen" lalu status menunggu dosen/admin. */
    public function submit(PkmSubmission $submission, User $actor): PkmSubmission
    {
        return DB::transaction(function () use ($submission, $actor) {
            $submission = PkmSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());
            $target = $submission->status->submitTarget();
            if (! $target) {
                throw ValidationException::withMessages(['status' => 'Proposal pada status ini tidak dapat dikirim.']);
            }
            if ($submission->team->supervisors()->doesntExist()) {
                throw ValidationException::withMessages(['status' => 'Tentukan dosen pembimbing terlebih dahulu.']);
            }
            if ($submission->documents()->doesntExist() || blank($submission->abstract)) {
                throw ValidationException::withMessages(['documents' => 'Lengkapi abstrak dan unggah dokumen proposal sebelum mengirim.']);
            }

            $from = $submission->status;
            $version = $submission->proposalVersions()->with('documents')->first();
            if (! $version) {
                $version = $this->createVersion(
                    $submission,
                    $actor,
                    ['title' => $submission->title, 'abstract' => $submission->abstract],
                    'Snapshot sebelum pengajuan.',
                    $submission->documents()->get(),
                );
            }
            if ($version->documents->isEmpty()) {
                throw ValidationException::withMessages(['documents' => 'Versi proposal aktif harus memiliki dokumen sebelum dikirim.']);
            }
            $version->update(['locked_at' => now()]);
            $submission->update(['status' => $target]);
            $this->history($submission, $from, $target, $actor);
            PkmStatusChanged::dispatch($submission, $from, $target, $actor);

            return $submission;
        });
    }

    /** @return Collection<int, PkmDocument> */
    private function storeDocuments(PkmSubmission $s, array $documents, string $type, User $by): Collection
    {
        $stored = collect();
        foreach ($documents as $file) {
            $stored->push($s->documents()->create($this->files->store($file, "pkm/{$s->id}") + ['type' => $type, 'uploaded_by' => $by->id]));
        }

        return $stored;
    }

    /** @param array{title:string,abstract?:?string} $data
     *  @param Collection<int, PkmDocument> $documents
     */
    private function createVersion(PkmSubmission $submission, User $actor, array $data, string $changeNote, Collection $documents): PkmProposalVersion
    {
        $versionNo = ((int) $submission->proposalVersions()->reorder()->max('version_no')) + 1;
        $version = $submission->proposalVersions()->create([
            'version_no' => $versionNo,
            'title' => $data['title'],
            'abstract' => $data['abstract'] ?? null,
            'change_note' => $changeNote,
            'created_by' => $actor->id,
        ]);
        $version->documents()->sync($documents->pluck('id')->all());

        return $version;
    }

    private function history(PkmSubmission $s, ?PkmStatus $from, PkmStatus $to, ?User $by): void
    {
        $s->histories()->create(['from_status' => $from?->value, 'to_status' => $to->value, 'changed_by' => $by?->id]);
    }
}
