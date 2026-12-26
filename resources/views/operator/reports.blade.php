@extends('layouts.app')
@section('title', 'Statistik dan Cetak Laporan')
@section('content')<div data-stats>@include('public.partials.stats', ['route' => 'operator.reports.index', 'pdfRoute' => 'operator.reports.export'])</div>@endsection
