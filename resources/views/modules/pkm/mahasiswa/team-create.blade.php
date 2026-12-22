@extends('layouts.app')
@section('title', 'Buat Tim PKM')
@section('page', 'pkm')
@push('head') @vite(['resources/css/pages/pkm.css', 'resources/css/pages/surat-create.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['PKM' => route('pkm.mahasiswa.index'), 'Buat Tim' => null]" />@endsection
@section('content')
<x-page-header title="Buat Tim PKM" desc="Pilih skema, lalu dosen pembimbing yang menangani skema tersebut di fakultas Anda." />
@if ($periods->isEmpty())<div class="alert alert-warning"><x-icon name="alert" /><div>Saat ini tidak ada periode PKM yang dibuka.</div></div>@endif
<script type="application/json" id="lecturers-by-scheme">@json($lecturersByScheme)</script>
<script type="application/json" id="old-supervisor">@json(old('supervisor_id'))</script>

<form method="POST" action="{{ route('pkm.mahasiswa.team.store') }}" class="form-layout" id="pkm-team-form">
    @csrf
    <div class="card">
        <section class="form-section">
            <div class="section-title"><span class="n">1</span> Informasi tim</div>
            <x-field label="Nama tim" name="name" required />
            <x-select label="Periode" name="period_id" :options="$periods->pluck('name', 'id')->all()" required />
        </section>
        <section class="form-section">
            <div class="section-title"><span class="n">2</span> Skema & dosen pembimbing</div>
            <x-select label="Skema PKM" name="scheme_id" id="scheme-select" :options="$schemes->mapWithKeys(fn ($s) => [$s->id => $s->code.' — '.$s->name.' ('.$s->min_members.'-'.$s->max_members.' orang)'])->all()" required />
            <div class="field">
                <label class="field-label" for="supervisor_id">Dosen pembimbing<span class="req">*</span></label>
                <select class="select @error('supervisor_id') is-invalid @enderror" id="supervisor_id" name="supervisor_id" required disabled><option value="">Pilih skema terlebih dahulu</option></select>
                <div class="field-hint" id="supervisor-hint">Hanya dosen {{ $faculty?->name ?? 'fakultas Anda' }} yang ditetapkan membimbing skema terpilih.</div>
                @error('supervisor_id')<div class="field-error">{{ $message }}</div>@enderror
            </div>
            <div id="supervisor-cards" class="scheme-grid"></div>
        </section>
        <section class="form-section">
            <div class="section-title"><span class="n">3</span> Anggota tim</div>
            <x-select label="Anggota tim (tidak termasuk Anda sebagai ketua)" name="member_ids" multiple :options="$students->pluck('name', 'id')->all()" />
        </section>
        <div class="form-actions"><a class="btn btn-ghost" href="{{ route('pkm.mahasiswa.index') }}">Batal</a><button class="btn btn-primary"><x-icon name="check-circle" /> Buat tim</button></div>
    </div>
    <aside class="card side-card card-pad">
        <div class="card-title" style="margin-bottom:.4rem">Aturan pemilihan dosen</div>
        <ul class="req-list"><li>Dosen berasal dari <strong>fakultas yang sama</strong> dengan Anda.</li><li>Dosen harus <strong>menangani skema</strong> yang Anda pilih (mis. PKM-K, GFT, KC).</li><li>Daftar dosen mengikuti skema secara otomatis.</li></ul>
    </aside>
</form>
@push('scripts') @vite(['resources/js/modules/pkm.js']) @endpush
@endsection
