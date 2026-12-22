@extends('layouts.app')
@section('title', 'Perbaiki Pengajuan')
@section('page', 'surat-create')
@push('head') @vite(['resources/css/pages/surat-create.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Pengajuan Surat' => route('surat.mahasiswa.index'), $submission->registration_number => route('surat.mahasiswa.show', $submission), 'Revisi' => null]" />@endsection
@section('content')
<x-page-header :title="'Perbaiki: '.$submission->letterType->name" desc="Setelah dikirim ulang, proses persetujuan dimulai dari awal dan tanda tangan sebelumnya dinyatakan tidak berlaku." />
@if ($submission->last_note)<div class="alert alert-warning"><x-icon name="alert" /><div><strong>Catatan dari petugas</strong><br>{{ $submission->last_note }}</div></div>@endif

<form method="POST" action="{{ route('surat.mahasiswa.update', $submission) }}" enctype="multipart/form-data" class="card" style="max-width:56rem" novalidate>
    @csrf @method('PUT')
    <section class="form-section">
        <div class="form-grid">
            <div class="field full"><label class="field-label" for="purpose">Tujuan pembuatan surat<span class="req">*</span></label><input class="input @error('purpose') is-invalid @enderror" id="purpose" name="purpose" value="{{ old('purpose', $submission->purpose) }}" required>@error('purpose')<div class="field-error">{{ $message }}</div>@enderror</div>
            <div class="field full"><label class="field-label" for="necessity">Keperluan surat<span class="req">*</span></label><textarea class="textarea @error('necessity') is-invalid @enderror" id="necessity" name="necessity" required>{{ old('necessity', $submission->necessity) }}</textarea>@error('necessity')<div class="field-error">{{ $message }}</div>@enderror</div>
            <div class="field"><label class="field-label" for="addressed_to">Ditujukan kepada<span class="req">*</span></label><input class="input @error('addressed_to') is-invalid @enderror" id="addressed_to" name="addressed_to" value="{{ old('addressed_to', $submission->addressed_to) }}" required>@error('addressed_to')<div class="field-error">{{ $message }}</div>@enderror</div>
            <div class="field"><label class="field-label" for="submission_date">Tanggal pengajuan<span class="req">*</span></label><input class="input @error('submission_date') is-invalid @enderror" id="submission_date" type="date" name="submission_date" value="{{ old('submission_date', $submission->submission_date->toDateString()) }}" max="{{ now()->toDateString() }}" required>@error('submission_date')<div class="field-error">{{ $message }}</div>@enderror</div>
            @foreach ($submission->letterType->extraFields() as $f)
                @php($val = old('form.'.$f['key'], $submission->form_data[$f['key']] ?? ''))
                <div class="field"><label class="field-label" for="form_{{ $f['key'] }}">{{ $f['label'] }}@if ($f['required'])<span class="req">*</span>@endif</label>
                    @if (($f['type'] ?? 'text') === 'textarea')<textarea class="textarea" id="form_{{ $f['key'] }}" name="form[{{ $f['key'] }}]">{{ $val }}</textarea>
                    @elseif (($f['type'] ?? '') === 'select')<select class="select" id="form_{{ $f['key'] }}" name="form[{{ $f['key'] }}]"><option value=""></option>@foreach ($f['options'] ?? [] as $o)<option @selected($val === $o)>{{ $o }}</option>@endforeach</select>
                    @else<input class="input" id="form_{{ $f['key'] }}" type="{{ in_array($f['type'], ['date', 'number']) ? $f['type'] : 'text' }}" name="form[{{ $f['key'] }}]" value="{{ $val }}">@endif
                    @error('form.'.$f['key'])<div class="field-error">{{ $message }}</div>@enderror</div>
            @endforeach
            <div class="field full"><label class="field-label" for="additional_info">Informasi tambahan</label><textarea class="textarea" id="additional_info" name="additional_info">{{ old('additional_info', $submission->additional_info) }}</textarea></div>
        </div>
    </section>
    <section class="form-section">
        <div class="section-title">Dokumen persyaratan</div>
        @forelse ($submission->letterType->requiredDocuments() as $d)
            <div class="field"><label class="field-label">{{ $d['label'] }}@if ($d['required'])<span class="req">*</span>@endif</label>
                <label class="dropzone"><input type="file" name="documents[{{ $d['key'] }}]" accept=".pdf,.jpg,.jpeg,.png"><x-icon name="upload" />
                    <span class="dropzone-text"><strong data-file-name>{{ isset($existing[$d['key']]) ? 'Berkas saat ini: '.$existing[$d['key']]->original_name : 'Pilih berkas' }}</strong>{{ isset($existing[$d['key']]) ? 'Unggah berkas baru hanya jika ingin menggantinya' : 'PDF, JPG, atau PNG · maks. 5 MB' }}</span></label>
                @error('documents.'.$d['key'])<div class="field-error">{{ $message }}</div>@enderror</div>
        @empty<p class="muted" style="font-size:.85rem">Tidak ada dokumen unggahan.</p>@endforelse
    </section>
    <div class="form-actions"><a href="{{ route('surat.mahasiswa.show', $submission) }}" class="btn btn-ghost">Batal</a><button class="btn btn-primary"><x-icon name="send" /> Kirim ulang</button></div>
</form>
@endsection
