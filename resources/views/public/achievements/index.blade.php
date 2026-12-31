@extends('layouts.public')
@section('title', 'Prestasi Mahasiswa')
@section('content')
<x-page-head title="Prestasi Mahasiswa" lead="Capaian yang sudah diverifikasi dan diterbitkan Direktorat."/>
<div class="wrap section">
    <form class="toolbar glass" action="{{ route('prestasi.public.index') }}" data-autosubmit data-ajax-filter="#prestasi-hasil">
        <label class="sr-only" for="q">Cari</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Cari prestasi atau nama">
        @foreach(['tingkat' => ['Semua tingkat', $levels->pluck('name', 'id')], 'kategori' => ['Semua kategori', $categories->pluck('name', 'id')], 'fakultas' => ['Semua fakultas', collect(config('ditmawa.faculties'))->mapWithKeys(fn ($f) => [$f => $f])], 'tahun' => ['Semua tahun', $years->mapWithKeys(fn ($y) => [$y => $y])], 'urut' => ['Terbaru', collect(['lama' => 'Terlama', 'nama' => 'Nama A-Z'])]] as $name => [$all, $options])
            <label class="sr-only" for="f-{{ $name }}">{{ $name }}</label><select id="f-{{ $name }}" name="{{ $name }}"><option value="">{{ $all }}</option>@foreach($options as $v => $l)<option value="{{ $v }}" @selected((string) request($name) === (string) $v)>{{ $l }}</option>@endforeach</select>
        @endforeach
        <button class="btn btn-primary">Terapkan</button>
        <button type="button" class="btn btn-ghost" data-layout-toggle="#prestasi-list" aria-pressed="false">Tampilan daftar</button>
    </form>
    <div id="prestasi-hasil" class="hasil">
    @if($items->isEmpty())<x-empty title="Belum ada prestasi yang cocok" text="Longgarkan filter untuk melihat hasil lain."><a class="btn btn-ghost" href="{{ route('prestasi.public.index') }}">Hapus filter</a></x-empty>@endif
    <div class="mosaic" id="prestasi-list">@foreach($items as $item)@include('public.achievements.tile', ['item' => $item, 'eager' => $loop->index < 2])@endforeach</div>
    {{ $items->links('pagination') }}
    </div>
</div>
@endsection
