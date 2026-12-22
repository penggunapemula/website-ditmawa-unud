@extends('layouts.app')
@section('title', 'Ajukan Bimbingan')
@section('page', 'guidance')
@push('head') @vite(['resources/css/pages/guidance.css', 'resources/css/pages/surat-create.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Jadwal Bimbingan' => route('guidance.index'), 'Ajukan' => null]" />@endsection
@section('content')
<x-page-header title="Ajukan Bimbingan" desc="Jadwal bimbingan hanya dapat diajukan kepada dosen pembimbing Anda." />
@if ($lecturers->isEmpty())
    <div class="card"><x-empty-state icon="users" title="Belum ada dosen pembimbing" text="Pilih dosen pembimbing lewat pembuatan tim PKM atau pengajuan prestasi terlebih dahulu."><a href="{{ route('pkm.mahasiswa.team.create') }}" class="btn btn-primary btn-sm">Buat tim PKM</a></x-empty-state></div>
@else
<script type="application/json" id="teams-by-lecturer">@json($teamsByLecturer)</script>
<form method="POST" action="{{ route('guidance.store') }}" class="card card-pad" style="max-width:44rem">
    @csrf
    <x-select label="Dosen pembimbing" name="lecturer_id" id="g-lecturer" :options="$lecturers->pluck('name', 'id')->all()" required />
    <div class="field" id="g-team-wrap" hidden><label class="field-label" for="g-team">Terkait tim PKM (opsional)</label><select class="select" name="pkm_team_id" id="g-team"></select></div>
    <x-field label="Topik bimbingan" name="topic" required placeholder="Contoh: Revisi bab metode proposal" />
    <x-field label="Agenda / pertanyaan" name="agenda" type="textarea" />
    <div class="g-split">
        <x-select label="Bentuk" name="mode" :options="['offline' => 'Tatap muka', 'online' => 'Daring']" selected="offline" required />
        <x-field label="Lokasi / tautan" name="location" placeholder="Ruang dosen / tautan meeting" />
    </div>
    <x-field label="Usulan waktu" name="proposed_at" type="datetime-local" required hint="Zona waktu {{ config('surat.timezone_label') }}. Dosen dapat menyetujui atau mengusulkan waktu lain." />
    <div class="row" style="justify-content:flex-end"><a class="btn btn-ghost" href="{{ route('guidance.index') }}">Batal</a><button class="btn btn-primary"><x-icon name="send" /> Kirim permintaan</button></div>
</form>
<script>
const teams = JSON.parse(document.getElementById('teams-by-lecturer').textContent || '{}');
const lec = document.getElementById('g-lecturer'), wrap = document.getElementById('g-team-wrap'), sel = document.getElementById('g-team');
const sync = () => { const list = teams[lec.value] || []; wrap.hidden = !list.length; sel.innerHTML = '<option value="">— Tidak terkait tim —</option>' + list.map(t => `<option value="${t.id}">${t.name.replace(/</g, '&lt;')}</option>`).join(''); };
lec.addEventListener('change', sync); sync();
</script>
@endif
@endsection
