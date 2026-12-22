@php($snap = $submission->student_snapshot ?? [])
<dl class="kv" style="padding:1.2rem 1.4rem">
    <dt>Jenis surat</dt><dd>{{ $submission->letterType->name }}</dd>
    <dt>Tujuan</dt><dd>{{ $submission->purpose }}</dd>
    <dt>Keperluan</dt><dd>{{ $submission->necessity }}</dd>
    <dt>Ditujukan kepada</dt><dd>{{ $submission->addressed_to }}</dd>
    <dt>Tanggal pengajuan</dt><dd>{{ $submission->submission_date->locale('id')->translatedFormat('j F Y') }}</dd>
    @foreach ($submission->letterType->extraFields() as $f)
        @if ($submission->formValue($f) !== '')<dt>{{ $f['label'] }}</dt><dd>{{ $submission->formValue($f) }}</dd>@endif
    @endforeach
    @if ($submission->additional_info)<dt>Info tambahan</dt><dd>{{ $submission->additional_info }}</dd>@endif
    @if ($showStudent ?? false)
        <dt>Mahasiswa</dt><dd>{{ $snap['name'] ?? $submission->student->name }} ({{ $snap['nim'] ?? '-' }})</dd>
        <dt>Program studi</dt><dd>{{ $snap['study_program'] ?? '' }} · {{ $snap['faculty'] ?? '' }}</dd>
        <dt>Kontak</dt><dd>{{ $snap['email'] ?? '' }} · {{ $snap['phone'] ?? '-' }}</dd>
    @endif
    @if ($submission->revision_no > 1)<dt>Revisi</dt><dd>ke-{{ $submission->revision_no }}</dd>@endif
</dl>
