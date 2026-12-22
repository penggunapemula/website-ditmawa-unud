@extends('layouts.app')
@section('title', 'Periksa Prestasi')
@section('breadcrumb')<x-breadcrumb :items="['Verifikasi Prestasi' => route('prestasi.dosen.index'), 'Detail' => null]" />@endsection
@section('content')
<x-page-header :title="$__env->yieldContent('title')" />
<div class="space-y-4">
    <div><x-chat-start :user-id="$achievement->student_id" type="bimbingan" context-type="achievement" :context-id="$achievement->id" label="Chat dengan Mahasiswa" /></div>
    @include('modules.prestasi.partials.detail')
    @can('reviewAsLecturer', $achievement)<x-review-form :action="route('prestasi.dosen.review', $achievement)" title="Keputusan Dosen" />@endcan
</div>
@endsection
