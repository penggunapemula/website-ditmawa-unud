@extends('layouts.app')
@section('title', $item->exists ? 'Ubah proposal' : 'Tambah proposal')
@section('content')
@if($schemes->isEmpty() || $periods->isEmpty())<p class="note note-warn">Buat <a href="{{ route('pkm.admin.scheme.index') }}">skema</a> dan <a href="{{ route('pkm.admin.period.index') }}">periode</a> terlebih dahulu.</p>@endif
<form method="post" class="panel form" action="{{ $item->exists ? route('pkm.admin.update', $item) : route('pkm.admin.store') }}" data-dirty data-busy>@csrf @if($item->exists) @method('put') @endif
    <label for="title">Judul proposal</label><input id="title" name="title" value="{{ old('title', $item->title) }}" required>
    <label for="abstract">Abstrak</label><textarea id="abstract" name="abstract" rows="4">{{ old('abstract', $item->abstract) }}</textarea>
    <label for="team_name">Nama tim</label><input id="team_name" name="team_name" value="{{ old('team_name', $item->team?->name) }}" required>
    <label for="scheme_id">Skema</label><select id="scheme_id" name="scheme_id" required>@foreach($schemes as $s)<option value="{{ $s->id }}" @selected((int) old('scheme_id', $item->team?->scheme_id) === $s->id)>{{ $s->code }} · {{ $s->name }}</option>@endforeach</select>
    <label for="period_id">Periode</label><select id="period_id" name="period_id" required>@foreach($periods as $s)<option value="{{ $s->id }}" @selected((int) old('period_id', $item->team?->period_id) === $s->id)>{{ $s->name }}</option>@endforeach</select>
    <label for="leader_name">Ketua</label><input id="leader_name" name="leader_name" value="{{ old('leader_name', $item->team?->leader_name ?? $item->team?->leader?->name) }}" required>
    <label for="leader_nim">NIM ketua (tidak tampil di publik)</label><input id="leader_nim" name="leader_nim" value="{{ old('leader_nim', $item->team?->leader_nim) }}">
    <label for="faculty">Fakultas</label><select id="faculty" name="faculty"><option value="">Pilih</option>@foreach(config('ditmawa.faculties') as $f)<option @selected(old('faculty', $item->team?->faculty) === $f)>{{ $f }}</option>@endforeach</select>
    <label for="member_names">Anggota (satu per baris)</label><textarea id="member_names" name="member_names" rows="4">{{ old('member_names', $item->team?->member_names) }}</textarea>
    <label for="supervisor_name">Dosen pendamping</label><input id="supervisor_name" name="supervisor_name" value="{{ old('supervisor_name', $item->team?->supervisor_name) }}">
    <div class="form-actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-ghost" href="{{ route('pkm.admin.index') }}">Batal</a></div>
</form>
@endsection
