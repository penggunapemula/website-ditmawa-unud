@extends('layouts.app')
@section('title', $submission->registration_number)
@section('page', 'surat-detail')
@push('head') @vite(['resources/css/pages/surat-detail.css', 'resources/css/pages/dosen.css', 'resources/css/pages/dekanat.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Surat Masuk' => route('surat.dekanat.index'), $submission->registration_number => null]" />@endsection
@section('content')
<x-page-header :title="$__env->yieldContent('title')" />
@include('modules.surat.staff._show')
@endsection
