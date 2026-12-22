@extends('layouts.app')
@section('title', 'Periksa Prestasi')
@section('breadcrumb')<x-breadcrumb :items="['Verifikasi Prestasi' => route('prestasi.admin.index'), 'Detail' => null]" />@endsection
@section('content')
<div class="space-y-4">
    <div><x-chat-start :user-id="$achievement->student_id" type="bantuan_admin" context-type="achievement" :context-id="$achievement->id" label="Chat dengan Mahasiswa" /></div>
    @include('prestasi::partials.detail')
    @can('verifyAsAdmin', $achievement)<x-review-form :action="route('prestasi.admin.verify', $achievement)" title="Keputusan Admin (Setuju = dipublikasikan)" />@endcan
</div>
@endsection
