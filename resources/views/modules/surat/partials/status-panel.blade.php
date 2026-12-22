<div @class(['status-head', 'is-done' => $submission->status->value === 'completed', 'is-bad' => in_array($submission->status->value, ['rejected', 'cancelled'])])>
    <x-status-badge :status="$submission->status" />
    <div class="big">{{ $submission->statusMessage() }}</div>
    <div class="reg">{{ $submission->registration_number }}@if ($submission->letter_number) · No. {{ $submission->letter_number }}@endif</div>
    <div class="progress-lg" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><i style="width: {{ $progress }}%"></i></div>
</div>
@if ($submission->status->value === 'revision' && $submission->last_note)
    <div class="alert alert-warning alert-note"><x-icon name="alert" /><div><strong>Catatan revisi</strong><br>{{ $submission->last_note }}</div></div>
@elseif ($submission->status->value === 'rejected' && $submission->last_note)
    <div class="alert alert-danger alert-note"><x-icon name="x" /><div><strong>Alasan penolakan</strong><br>{{ $submission->last_note }}</div></div>
@endif
@include('modules.surat.partials.timeline', ['timeline' => $timeline])
