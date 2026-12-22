@extends('layouts.app')
@section('title', 'Alur Persetujuan')
@section('page', 'surat-admin-workflow')
@push('head') @vite(['resources/css/pages/admin.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Jenis & Alur' => route('surat.admin.types.index'), $type->name => null]" />@endsection
@section('content')
<x-page-header :title="'Alur: '.$type->name" desc="Susun tahapan yang dilalui surat. Tahap Program Studi harus sebelum Dekanat, dan wajib ada minimal satu tahap tanda tangan." />
@if ($inFlight)<div class="alert alert-warning"><x-icon name="alert" /><div>Ada <strong>{{ $inFlight }}</strong> pengajuan yang sedang diproses. Alur tidak dapat disimpan sampai pengajuan tersebut selesai agar posisi tahapnya tidak rusak.</div></div>@endif
<form method="POST" action="{{ route('surat.admin.types.workflow.update', $type) }}" class="card card-pad" style="max-width:44rem">
    @csrf @method('PUT')
    @php($current = old('steps', $type->workflows->pluck('actor')->map->value->all()))
    <ol class="flow-edit" id="steps">
        @foreach ($current as $i => $val)
            <li><select class="select" name="steps[{{ $i }}]">@foreach ($actors as $a)<option value="{{ $a->value }}" @selected($val === $a->value)>{{ $a->label() }}</option>@endforeach</select><button type="button" class="icon-btn" data-remove aria-label="Hapus tahap"><x-icon name="trash" /></button></li>
        @endforeach
    </ol>
    @error('steps')<div class="field-error" style="margin-bottom:.8rem">{{ $message }}</div>@enderror
    <div class="row" style="justify-content:space-between"><button type="button" class="btn btn-secondary btn-sm" id="add-step"><x-icon name="plus" /> Tambah tahap</button>
        <div class="row"><a href="{{ route('surat.admin.types.index') }}" class="btn btn-ghost">Batal</a><button class="btn btn-primary" @disabled($inFlight)>Simpan alur</button></div></div>
</form>
<template id="step-tpl"><li><select class="select" name="steps[__i__]">@foreach ($actors as $a)<option value="{{ $a->value }}">{{ $a->label() }}</option>@endforeach</select><button type="button" class="icon-btn" data-remove aria-label="Hapus tahap">✕</button></li></template>
<script>
const list = document.getElementById('steps');
document.getElementById('add-step').addEventListener('click', () => { list.insertAdjacentHTML('beforeend', document.getElementById('step-tpl').innerHTML.replace('__i__', list.children.length)); });
list.addEventListener('click', e => { if (e.target.closest('[data-remove]')) { e.target.closest('li').remove(); [...list.children].forEach((li, i) => li.querySelector('select').name = `steps[${i}]`); } });
</script>
@endsection
