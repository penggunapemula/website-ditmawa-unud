@extends('layouts.app')
@section('title', 'Ajukan Prestasi')
@section('breadcrumb')<x-breadcrumb :items="['Prestasi' => route('prestasi.mahasiswa.index'), 'Ajukan' => null]" />@endsection
@section('content') @include('modules.prestasi.mahasiswa._form', ['achievement' => null]) @endsection
