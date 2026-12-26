@extends('layouts.public')
@section('title', 'Statistik Kemahasiswaan')
@section('content')
<x-page-head title="Statistik dan Rekapitulasi" :lead="$period.' · diperbarui '.now()->translatedFormat('d F Y H.i').' WITA. Hanya data agregat.'"/>
<div class="wrap section" data-stats>@include('public.partials.stats', ['route' => 'statistics', 'pdfRoute' => 'statistics.pdf'])</div>
@endsection
