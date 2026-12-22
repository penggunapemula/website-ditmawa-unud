@extends('layouts.app')
@section('title', $template->exists ? 'Ubah Template' : 'Template Baru')
@section('page', 'surat-admin-template-form')
@push('head') @vite(['resources/css/pages/admin.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Template' => route('surat.admin.templates.index'), ($template->exists ? 'Ubah' : 'Baru') => null]" />@endsection
@section('content')
<x-page-header :title="$template->exists ? 'Ubah: '.$template->name : 'Template Baru'" />
<div class="dash-grid" style="display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:1.4rem;align-items:start">
<form method="POST" action="{{ $template->exists ? route('surat.admin.templates.update', $template) : route('surat.admin.templates.store') }}" class="card card-pad">
    @csrf @if ($template->exists) @method('PUT') @endif
    <x-field label="Nama template" name="name" :value="$template->name" required />
    <div class="field"><label class="field-label" for="body">Isi surat<span class="req">*</span></label>
        <textarea class="textarea mono" id="body" name="body" rows="16" required>{{ old('body', $template->body) }}</textarea>
        @error('body')<div class="field-error">{{ $message }}</div>@enderror
        <div class="field-hint">Baris berawalan <code>&gt;</code> dibuat dua kolom: <code>&gt; Nama | @{{nama}}</code></div></div>
    <label class="check" style="margin-bottom:1rem"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->is_active))> Aktif</label>
    <div class="row" style="justify-content:flex-end"><a href="{{ route('surat.admin.templates.index') }}" class="btn btn-ghost">Batal</a><button class="btn btn-primary">Simpan</button></div>
</form>
<aside class="card card-pad"><div class="card-title" style="margin-bottom:.6rem">Placeholder tersedia</div>
    <p class="muted" style="font-size:.8rem;margin:0 0 .8rem">Klik untuk menyisipkan ke isi surat.</p>
    <div class="placeholder-list">@foreach ($placeholders as $k => $desc)<code data-insert="@{{{{ $k }}}}" title="{{ $desc }}">@{{{{ $k }}}}</code>@endforeach</div></aside>
</div>
<script>document.querySelectorAll('[data-insert]').forEach(c => c.addEventListener('click', () => { const t = document.getElementById('body'); const s = t.selectionStart; t.setRangeText(c.dataset.insert, s, t.selectionEnd, 'end'); t.focus(); }));</script>
@endsection
