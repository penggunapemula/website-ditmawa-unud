@extends('layouts.app')
@section('title', 'Proposal PKM')
@section('breadcrumb')<x-breadcrumb :items="['PKM' => route('pkm.mahasiswa.index'), $team->name => route('pkm.mahasiswa.team.show', $team), 'Proposal' => null]" />@endsection
@section('content')
<form method="POST" enctype="multipart/form-data" class="card card-pad" style="max-width:42rem"
      action="{{ $submission ? route('pkm.mahasiswa.submission.update', $submission) : route('pkm.mahasiswa.submission.store', $team) }}">
    @csrf
    @if ($submission) @method('PUT') @endif
    <x-field label="Judul proposal" name="title" :value="$submission?->title" />
    <x-field label="Abstrak" name="abstract" type="textarea" :value="$submission?->abstract" />
    @if ($submission)
        <x-field label="Catatan perubahan untuk versi ini" name="change_note" type="textarea" />
    @endif
    <x-select label="Jenis dokumen yang diunggah" name="type" :options="['draft' => 'Draft (untuk bimbingan)', 'proposal' => 'Proposal', 'final' => 'Proposal final']" :selected="old('type', $submission?->latestProposalVersion?->documents?->first()?->type ?? 'draft')" />
    <x-field label="Dokumen versi ini (PDF/DOC/DOCX, maks 10 MB)" name="documents" type="file" />
    @if ($submission?->documents->isNotEmpty())<div class="mb-4"><x-document-list :documents="$submission->documents" route="pkm.document.download" /></div>@endif
    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
