@extends('layouts.app')
@section('title', 'Ubah Prestasi')
@section('breadcrumb')<x-breadcrumb :items="['Prestasi' => route('prestasi.mahasiswa.index'), 'Ubah' => null]" />@endsection
@section('content') @include('prestasi::mahasiswa._form') @endsection
