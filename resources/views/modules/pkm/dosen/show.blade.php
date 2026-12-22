@extends('layouts.app')
@section('title', 'Periksa Proposal PKM')
@section('breadcrumb')<x-breadcrumb :items="['Bimbingan PKM' => route('pkm.dosen.supervision'), 'Detail' => null]" />@endsection
@section('content')
<x-page-header :title="$__env->yieldContent('title')" />
<div class="space-y-4">
    <div><x-chat-start :user-id="$submission->team->leader_id" type="bimbingan" context-type="pkm_submission" :context-id="$submission->id" label="Chat dengan Ketua Tim" /></div>
    @include('modules.pkm.partials.detail')
    @can('reviewAsLecturer', $submission)<x-review-form :action="route('pkm.dosen.review', $submission)" title="Keputusan Dosen Pembimbing" />@endcan
</div>
@endsection
