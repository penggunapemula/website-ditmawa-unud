<?php

namespace App\Modules\Prestasi\Services;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Models\AcademicYear;
use App\Models\User;
use App\Modules\Prestasi\Events\AchievementStatusChanged;
use App\Modules\Prestasi\Models\Achievement;
use App\Support\PrivateFileStorage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AchievementService
{
    public function __construct(private PrivateFileStorage $files) {}

    /** @param  \Illuminate\Http\UploadedFile[]  $documents */
    public function create(User $student, array $data, array $documents = []): Achievement
    {
        return DB::transaction(function () use ($student, $data, $documents) {
            $achievement = Achievement::create($this->attributes($data) + [
                'student_id' => $student->id,
                'academic_year_id' => AcademicYear::current()?->id,
                'status' => AchievementStatus::Draft,
            ]);

            $this->syncMembers($achievement, $data['member_ids'] ?? []);
            $this->storeDocuments($achievement, $documents, $student);
            $this->history($achievement, null, AchievementStatus::Draft, $student);

            return $achievement;
        });
    }

    public function update(Achievement $achievement, User $actor, array $data, array $documents = []): Achievement
    {
        return DB::transaction(function () use ($achievement, $actor, $data, $documents) {
            $achievement->update($this->attributes($data));
            $this->syncMembers($achievement, $data['member_ids'] ?? []);
            $this->storeDocuments($achievement, $documents, $actor);

            return $achievement->refresh();
        });
    }

    /** Mengirim (atau mengirim ulang setelah revisi) pengajuan. */
    public function submit(Achievement $achievement, User $actor): Achievement
    {
        $target = $achievement->status->submitTarget();

        if (! $target) {
            throw ValidationException::withMessages(['status' => 'Pengajuan pada status ini tidak dapat dikirim.']);
        }
        if ($achievement->documents()->doesntExist()) {
            throw ValidationException::withMessages(['documents' => 'Unggah sertifikat/dokumen pendukung sebelum mengirim.']);
        }

        return DB::transaction(function () use ($achievement, $actor, $target) {
            $from = $achievement->status;
            $achievement->update(['status' => $target]);
            $this->history($achievement, $from, $target, $actor);
            AchievementStatusChanged::dispatch($achievement, $from, $target, $actor);

            return $achievement;
        });
    }

    private function attributes(array $data): array
    {
        return [
            'title' => $data['title'],
            'organizer' => $data['organizer'],
            'event_date' => $data['event_date'],
            'rank' => $data['rank'] ?? null,
            'description' => $data['description'] ?? null,
            'category_id' => $data['category_id'],
            'level_id' => $data['level_id'],
            'supervisor_id' => $data['supervisor_id'],
            'is_group' => ! empty($data['member_ids']),
        ];
    }

    private function syncMembers(Achievement $achievement, array $memberIds): void
    {
        $achievement->memberUsers()->sync(collect($memberIds)->mapWithKeys(fn ($id) => [$id => ['role' => 'anggota']])->all());
    }

    private function storeDocuments(Achievement $achievement, array $documents, User $by): void
    {
        foreach ($documents as $file) {
            $achievement->documents()->create(
                $this->files->store($file, "prestasi/{$achievement->id}") + ['uploaded_by' => $by->id]
            );
        }
    }

    private function history(Achievement $a, ?AchievementStatus $from, AchievementStatus $to, ?User $by, ?string $note = null): void
    {
        $a->histories()->create(['from_status' => $from?->value, 'to_status' => $to->value, 'changed_by' => $by?->id, 'note' => $note]);
    }
}
