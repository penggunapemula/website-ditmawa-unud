@extends('layouts.public')
@section('title', 'Perjalanan Pendaftaran')
@section('content')
<x-page-head title="Perjalanan Pendaftaran" lead="Ikuti titik emas dari persiapan sampai pengumuman. Klik langkah untuk melihat rinciannya."/>
<div class="wrap section">
    @if($flows->isEmpty())<x-empty title="Alur belum diterbitkan"/>@else<x-flowchart :flows="$flows" :active="$active"/>@endif
</div>
@endsection
