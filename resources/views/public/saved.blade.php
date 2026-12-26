@extends('layouts.public')
@section('title', 'Pengingat Saya')
@section('content')
<x-page-head title="Pengingat Saya" lead="Daftar tersimpan di perangkat ini, diurutkan dari tenggat terdekat."/>
<div class="wrap-narrow section" data-saved-page data-ics="{{ route('public.calendar.ics') }}">
    <a class="btn btn-primary" data-saved-ics hidden><x-icon name="calendar"/>Ekspor tenggat ke kalender</a>
    <ul class="results" data-saved-list></ul>
    <x-empty title="Belum ada yang disimpan" text="Tekan Simpan pada berita, beasiswa, atau agenda." data-saved-empty/>
</div>
@endsection
