<?php

namespace App\Modules\Chat\Services;

use App\Modules\Chat\Enums\GuidanceStatus;
use App\Models\User;
use App\Modules\Chat\Models\GuidanceSession;
use App\Modules\Chat\Notifications\GuidanceNotification;
use App\Modules\PKM\Models\PkmTeam;
use App\Support\ActivityLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Alur jadwal bimbingan: ajukan → (terima|tolak) → selesai (logbook). Semua langkah divalidasi di server. */
class GuidanceService
{
    public function __construct(private ChatContactResolver $contacts, private ActivityLogger $log) {}

    /** @param array<string,mixed> $data lecturer_id, pkm_team_id?, topic, agenda?, mode, location?, proposed_at */
    public function request(User $student, array $data): GuidanceSession
    {
        $lecturer = User::findOrFail($data['lecturer_id']);
        // Bimbingan hanya dengan dosen pembimbing mahasiswa tersebut.
        if (! $lecturer->isDosen() || ! $this->contacts->canContact($student, $lecturer)) {
            throw new AuthorizationException('Bimbingan hanya dapat dijadwalkan dengan dosen pembimbing Anda.');
        }
        if (! empty($data['pkm_team_id'])) {
            $team = PkmTeam::findOrFail($data['pkm_team_id']);
            if (! $team->members()->where('user_id', $student->id)->exists() || ! $team->supervisors()->where('lecturer_id', $lecturer->id)->exists()) {
                throw ValidationException::withMessages(['pkm_team_id' => 'Tim PKM tidak sesuai dengan dosen yang dipilih.']);
            }
        }

        $session = GuidanceSession::create([
            'student_id' => $student->id, 'lecturer_id' => $lecturer->id, 'pkm_team_id' => $data['pkm_team_id'] ?? null,
            'topic' => $data['topic'], 'agenda' => $data['agenda'] ?? null,
            'mode' => $data['mode'], 'location' => $data['location'] ?? null,
            'proposed_at' => $data['proposed_at'], 'status' => GuidanceStatus::Requested,
        ]);
        $lecturer->notify(new GuidanceNotification($session, 'Permintaan bimbingan baru', "{$student->name} mengajukan bimbingan: {$session->topic}"));
        $this->log->log($student, 'guidance.requested', "Mengajukan bimbingan kepada {$lecturer->name}: {$session->topic}", $session);

        return $session;
    }

    public function accept(GuidanceSession $session, User $lecturer, ?\DateTimeInterface $scheduledAt, ?string $location, ?string $note): GuidanceSession
    {
        return $this->transition($session, $lecturer, [GuidanceStatus::Requested], function (GuidanceSession $s) use ($scheduledAt, $location, $note) {
            $s->update(['status' => GuidanceStatus::Scheduled, 'scheduled_at' => $scheduledAt ?? $s->proposed_at, 'location' => $location ?: $s->location, 'lecturer_note' => $note, 'decided_at' => now()]);
        }, 'Bimbingan disetujui', fn (GuidanceSession $s) => 'Dijadwalkan '.$s->scheduled_at->copy()->timezone(config('kemahasiswaan.timezone'))->locale('id')->translatedFormat('j F Y, H:i').' '.config('kemahasiswaan.timezone_label'), 'guidance.accepted');
    }

    public function reject(GuidanceSession $session, User $lecturer, string $note): GuidanceSession
    {
        return $this->transition($session, $lecturer, [GuidanceStatus::Requested], function (GuidanceSession $s) use ($note) {
            $s->update(['status' => GuidanceStatus::Rejected, 'lecturer_note' => $note, 'decided_at' => now()]);
        }, 'Permintaan bimbingan ditolak', fn () => "Alasan: {$note}", 'guidance.rejected');
    }

    public function complete(GuidanceSession $session, User $lecturer, string $result, ?string $next): GuidanceSession
    {
        return $this->transition($session, $lecturer, [GuidanceStatus::Scheduled], function (GuidanceSession $s) use ($result, $next) {
            $s->update(['status' => GuidanceStatus::Completed, 'result_notes' => $result, 'next_steps' => $next, 'completed_at' => now()]);
        }, 'Bimbingan selesai — logbook diperbarui', fn () => 'Hasil bimbingan telah dicatat oleh dosen.', 'guidance.completed');
    }

    /** Pembatalan oleh mahasiswa (selama masih terbuka) atau dosen (untuk sesi terjadwal). */
    public function cancel(GuidanceSession $session, User $by, ?string $note = null): GuidanceSession
    {
        return DB::transaction(function () use ($session, $by, $note) {
            $s = GuidanceSession::whereKey($session->id)->lockForUpdate()->firstOrFail();
            $isParty = in_array($by->id, [$s->student_id, $s->lecturer_id], true);
            if (! $isParty || ! $s->status->isOpen()) {
                throw new AuthorizationException('Sesi ini tidak dapat dibatalkan.');
            }
            $s->update(['status' => GuidanceStatus::Cancelled, 'lecturer_note' => $by->id === $s->lecturer_id ? $note : $s->lecturer_note]);
            $other = $by->id === $s->student_id ? $s->lecturer : $s->student;
            $other->notify(new GuidanceNotification($s, 'Bimbingan dibatalkan', "{$by->name} membatalkan sesi bimbingan: {$s->topic}"));
            $this->log->log($by, 'guidance.cancelled', "Membatalkan bimbingan: {$s->topic}", $s);

            return $s;
        });
    }

    /** @param array<int,GuidanceStatus> $from */
    private function transition(GuidanceSession $session, User $lecturer, array $from, callable $apply, string $title, callable $message, string $action): GuidanceSession
    {
        return DB::transaction(function () use ($session, $lecturer, $from, $apply, $title, $message, $action) {
            $s = GuidanceSession::whereKey($session->id)->lockForUpdate()->firstOrFail();
            if ($s->lecturer_id !== $lecturer->id) {
                throw new AuthorizationException('Hanya dosen pembimbing yang dapat memproses sesi ini.');
            }
            if (! in_array($s->status, $from, true)) {
                throw ValidationException::withMessages(['status' => 'Status sesi sudah berubah. Muat ulang halaman.']);
            }
            $apply($s);
            $s->student->notify(new GuidanceNotification($s, $title, $s->topic.' — '.$message($s)));
            $this->log->log($lecturer, $action, "{$title}: {$s->topic} ({$s->student->name})", $s);

            return $s->refresh();
        });
    }
}
