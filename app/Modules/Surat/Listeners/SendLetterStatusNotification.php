<?php

namespace App\Modules\Surat\Listeners;

use App\Modules\Surat\Events\LetterStatusChanged;
use App\Modules\Surat\Notifications\LetterStatusNotification;
use App\Modules\Surat\Services\SignatoryResolver;

/** Memberi tahu mahasiswa atas setiap perubahan status, dan pelaku tahap berikutnya atas antrean baru. */
class SendLetterStatusNotification
{
    public function __construct(private SignatoryResolver $resolver) {}

    public function handle(LetterStatusChanged $event): void
    {
        $s = $event->submission->loadMissing(['student', 'letterType']);
        $label = $s->letterType->name.' ('.$s->registration_number.')';

        [$title, $message] = match ($event->kind) {
            'submitted' => ['Pengajuan berhasil dikirim', "{$label} mulai diproses. ".($event->toActor?->waitingMessage() ?? '')],
            'resubmitted' => ['Revisi berhasil dikirim', "{$label} dikirim ulang dan kembali diproses dari awal."],
            'forwarded' => [
                $event->fromActor?->isProdi() && ! $event->toActor?->isProdi() ? 'Surat diteruskan ke Dekanat' : 'Surat selesai diperiksa',
                "{$label}. ".($event->toActor?->waitingMessage() ?? ''),
            ],
            'signed' => ['Surat telah ditandatangani', "{$label}. ".($event->toActor?->waitingMessage() ?? 'Menunggu finalisasi.')],
            'revision' => ['Surat memerlukan revisi', "{$label}. Catatan: ".($event->note ?? '-')],
            'rejected' => ['Pengajuan ditolak', "{$label}. Alasan: ".($event->note ?? '-')],
            'completed' => ['Surat selesai dan dapat diunduh', "{$label} sudah ditandatangani dan siap diunduh."],
            default => ['Pengajuan dibatalkan', "{$label} dibatalkan."],
        };

        if ($event->kind !== 'cancelled') {
            $s->student->notify(new LetterStatusNotification($s, $title, $message));
        }

        // Antrean baru untuk pelaku tahap berikutnya.
        if ($event->toActor && in_array($event->kind, ['submitted', 'resubmitted', 'forwarded', 'signed'], true)) {
            $queueTitle = $event->toActor->isSignature() ? 'Surat menunggu tanda tangan Anda' : 'Surat masuk menunggu diproses';
            foreach ($this->resolver->actorsFor($s, $event->toActor) as $user) {
                $user->notify(new LetterStatusNotification($s, $queueTitle, "{$label} — {$s->student->name}"));
            }
        }
    }
}
