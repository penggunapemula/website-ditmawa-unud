<?php

namespace App\Modules\Surat\Services;

use App\Modules\Surat\Enums\ApprovalDecision;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Models\LetterSubmission;

/**
 * Menyusun timeline perjalanan surat untuk ditampilkan (state: done | current | pending | revision | rejected).
 * Tahap diambil dari alur jenis surat, sehingga setiap jenis surat memiliki timeline berbeda.
 */
class LetterTimelineService
{
    /** @return array<int,array{title:string,description:?string,state:string,at:?\Carbon\CarbonInterface,by:?string,note:?string}> */
    public function build(LetterSubmission $s): array
    {
        $s->loadMissing(['letterType.workflows', 'approvals.actor', 'signatures']);
        $approvals = $s->approvals->where('revision_no', $s->revision_no)->keyBy('step_order');

        $nodes = [[
            'title' => 'Pengajuan dikirim',
            'description' => 'Nomor registrasi '.$s->registration_number.($s->revision_no > 1 ? " · revisi ke-{$s->revision_no}" : ''),
            'state' => 'done', 'at' => $s->submitted_at, 'by' => $s->student?->name, 'note' => null,
        ]];

        foreach ($s->letterType->workflows as $step) {
            $approval = $approvals->get($step->step_order);
            $node = ['title' => $step->actor->label(), 'description' => null, 'state' => 'pending', 'at' => null, 'by' => null, 'note' => null];

            if ($approval) {
                $node['at'] = $approval->acted_at;
                $node['by'] = $approval->actor?->name;
                $node['note'] = $approval->note;
                $node['state'] = match ($approval->decision) {
                    ApprovalDecision::Approved => 'done',
                    ApprovalDecision::Revision => 'revision',
                    ApprovalDecision::Rejected => 'rejected',
                };
                $node['description'] = $approval->decision === ApprovalDecision::Approved
                    ? ($step->actor->isSignature() ? 'Ditandatangani secara elektronik' : 'Pemeriksaan selesai')
                    : $approval->decision->label();
            } elseif ($s->status === LetterStatus::InProcess && $s->current_step_order === $step->step_order) {
                $node['state'] = 'current';
                $node['description'] = $step->actor->waitingMessage();
            }
            $nodes[] = $node;
        }

        $nodes[] = [
            'title' => 'Surat selesai dan siap diunduh',
            'description' => $s->status === LetterStatus::Completed ? $s->letter_number : null,
            'state' => $s->status === LetterStatus::Completed ? 'done' : 'pending',
            'at' => $s->completed_at, 'by' => null, 'note' => null,
        ];

        return $nodes;
    }

    /** Persentase kemajuan untuk progress bar. */
    public function progress(LetterSubmission $s): int
    {
        $nodes = $this->build($s);
        $done = collect($nodes)->where('state', 'done')->count();

        return (int) round($done / count($nodes) * 100);
    }
}
