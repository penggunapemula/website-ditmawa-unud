@extends('layouts.public')
@section('title', 'Cek Kelengkapan Berkas')
@section('content')
<x-page-head title="Cek Kelengkapan Berkas" lead="Tandai yang sudah siap. Tidak ada dokumen yang diunggah."/>
<div class="wrap-narrow section">
    @php($any = false)
    @foreach($scholarships as $s)
        @if($list = array_merge($s->lines('requirements'), $s->lines('documents')))@php($any = true)<details class="accordion"><summary>{{ $s->name }}</summary>@include('public.partials.checklist', ['key' => 'beasiswa-'.$s->id, 'items' => $list])</details>@endif
    @endforeach
    @foreach($services as $s)
        @if($list = array_values(array_filter(array_map('trim', preg_split('/\R/', $s->requirements)))))@php($any = true)<details class="accordion"><summary>{{ $s->name }}</summary>@include('public.partials.checklist', ['key' => 'layanan-'.$s->id, 'items' => $list])</details>@endif
    @endforeach
    @unless($any)<x-empty title="Belum ada daftar persyaratan" text="Daftar muncul setelah operator mengisi persyaratan beasiswa atau layanan."/>@endunless
</div>
@endsection
