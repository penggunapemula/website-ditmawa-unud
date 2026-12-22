@extends('layouts.app')
@section('title', 'Ajukan Surat')
@section('page', 'surat-create')
@push('head') @vite(['resources/css/pages/surat-create.css', 'resources/js/pages/surat-create.js']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Pengajuan Surat' => route('surat.mahasiswa.index'), 'Ajukan baru' => null]" />@endsection
@section('content')
@php
    $profile = $student->studentProfile;
    $typesJson = $types->mapWithKeys(fn ($t) => [$t->id => [
        'description' => $t->description, 'requirements' => $t->requirements, 'destination' => $t->default_destination,
        'documents' => $t->requiredDocuments(), 'fields' => $t->extraFields(),
        'steps' => $t->workflows->map(fn ($w) => $w->actor->label())->values(),
    ]]);
    $pre = old('letter_type_id', $selected ?: null);
@endphp
<x-page-header title="Ajukan Surat" desc="Pilih jenis surat, lengkapi isian dan dokumen persyaratan. Data diri diambil otomatis dari profil Anda." />

<script type="application/json" id="letter-types-data">@json($typesJson)</script>
<script type="application/json" id="old-input">@json(['form' => old('form', [])])</script>

<form method="POST" action="{{ route('surat.mahasiswa.store') }}" enctype="multipart/form-data" class="form-layout" novalidate>
    @csrf
    <div class="card">
        <section class="form-section">
            <div class="section-title"><span class="n">1</span> Data mahasiswa</div>
            <dl class="identity">
                <div><dt>Nama lengkap</dt><dd>{{ $student->name }}</dd></div>
                <div><dt>NIM</dt><dd>{{ $profile?->nim ?? '-' }}</dd></div>
                <div><dt>Program studi</dt><dd>{{ $profile?->studyProgram?->name }} ({{ $profile?->studyProgram?->level }})</dd></div>
                <div><dt>Fakultas</dt><dd>{{ $profile?->studyProgram?->faculty?->name }}</dd></div>
                <div><dt>Angkatan</dt><dd>{{ $profile?->entry_year }}</dd></div>
                <div><dt>Email · Telepon</dt><dd>{{ $student->email }} · {{ $profile?->phone ?? '-' }}</dd></div>
            </dl>
            <p class="field-hint" style="margin-top:.6rem">Data tidak sesuai? Perbarui telepon di <a class="link" href="{{ route('profile.show') }}">profil</a> atau hubungi admin.</p>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="n">2</span> Jenis & keperluan surat</div>
            <div class="field">
                <label class="field-label" for="letter_type_id">Jenis surat<span class="req">*</span></label>
                <select class="select @error('letter_type_id') is-invalid @enderror" id="letter_type_id" name="letter_type_id" required>
                    <option value="">— Pilih jenis surat —</option>
                    @foreach ($types as $t)<option value="{{ $t->id }}" @selected($pre == $t->id)>{{ $t->name }}</option>@endforeach
                </select>
                @error('letter_type_id')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-grid">
                <div class="field full"><label class="field-label" for="purpose">Tujuan pembuatan surat<span class="req">*</span></label>
                    <input class="input @error('purpose') is-invalid @enderror" id="purpose" name="purpose" value="{{ old('purpose') }}" maxlength="200" required placeholder="Contoh: Pendaftaran beasiswa">@error('purpose')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field full"><label class="field-label" for="necessity">Keperluan surat<span class="req">*</span></label>
                    <textarea class="textarea @error('necessity') is-invalid @enderror" id="necessity" name="necessity" maxlength="2000" required placeholder="Jelaskan keperluan surat ini">{{ old('necessity') }}</textarea>@error('necessity')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label class="field-label" for="addressed_to">Ditujukan kepada<span class="req">*</span></label>
                    <input class="input @error('addressed_to') is-invalid @enderror" id="addressed_to" name="addressed_to" value="{{ old('addressed_to') }}" maxlength="200" required>@error('addressed_to')<div class="field-error">{{ $message }}</div>@enderror</div>
                <div class="field"><label class="field-label" for="submission_date">Tanggal pengajuan<span class="req">*</span></label>
                    <input class="input @error('submission_date') is-invalid @enderror" id="submission_date" type="date" name="submission_date" value="{{ old('submission_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>@error('submission_date')<div class="field-error">{{ $message }}</div>@enderror</div>
            </div>
            <div id="extra-fields" class="form-grid"></div>
            <div class="field"><label class="field-label" for="additional_info">Informasi tambahan <span class="muted">(opsional)</span></label>
                <textarea class="textarea" id="additional_info" name="additional_info" maxlength="2000">{{ old('additional_info') }}</textarea></div>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="n">3</span> Dokumen persyaratan</div>
            <div id="doc-fields"><p class="muted" style="font-size:.85rem">Pilih jenis surat untuk melihat dokumen yang diperlukan.</p></div>
        </section>

        <div class="form-actions">
            <a href="{{ route('surat.mahasiswa.index') }}" class="btn btn-ghost">Batal</a>
            <button class="btn btn-primary" id="submit-btn" disabled><x-icon name="send" /> Kirim pengajuan</button>
        </div>
    </div>

    <aside class="card side-card card-pad" id="type-panel" hidden>
        <div class="card-title" style="margin-bottom:.3rem">Tentang surat ini</div>
        <p class="muted" id="type-desc" style="font-size:.84rem;margin:0 0 1rem"></p>
        <div class="card-title" style="font-size:.84rem;margin-bottom:.3rem">Persyaratan</div>
        <p id="type-req" class="req-list" style="padding:0;margin:0 0 1rem"></p>
        <div class="card-title" style="font-size:.84rem;margin-bottom:.3rem">Alur persetujuan</div>
        <ul class="steps-mini" id="type-steps"></ul>
    </aside>
</form>
@endsection
