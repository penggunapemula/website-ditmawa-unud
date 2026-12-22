@extends('layouts.app')
@section('title', 'Periksa Proposal PKM')
@section('breadcrumb')<x-breadcrumb :items="['Verifikasi PKM' => route('pkm.admin.index'), 'Detail' => null]" />@endsection
@section('content')
@php use App\Modules\PKM\Enums\PkmStatus; @endphp
<div class="space-y-4">
    <a href="{{ route('pkm.monitoring.show', $submission) }}" class="btn btn-secondary btn-sm">Pembinaan & Monev</a>
    <div><x-chat-start :user-id="$submission->team->leader_id" type="bantuan_admin" context-type="pkm_submission" :context-id="$submission->id" label="Chat dengan Ketua Tim" /></div>
    @include('pkm::partials.detail')
    @if ($submission->nationalSubmissions->isNotEmpty())
        <section class="card card-pad">
            <h2 class="mb-3 text-sm font-semibold">Riwayat submission nasional</h2>
            @foreach ($submission->nationalSubmissions as $nationalSubmission)
                <dl class="grid gap-x-6 gap-y-2 text-sm md:grid-cols-2">
                    <div><dt class="text-slate-500">Kanal eksternal</dt><dd>{{ $nationalSubmission->external_system }}</dd></div>
                    <div><dt class="text-slate-500">Nomor / referensi</dt><dd>{{ $nationalSubmission->external_reference }}</dd></div>
                    <div><dt class="text-slate-500">Tanggal pengajuan</dt><dd>{{ $nationalSubmission->submitted_at->format('d M Y H:i') }}</dd></div>
                    <div><dt class="text-slate-500">Dicatat oleh</dt><dd>{{ $nationalSubmission->submittedBy->name }}</dd></div>
                    @if ($nationalSubmission->result_status)
                        <div><dt class="text-slate-500">Hasil nasional</dt><dd>{{ $nationalSubmission->result_status === 'funded' ? 'Didanai' : 'Tidak didanai' }}</dd></div>
                        <div><dt class="text-slate-500">Tanggal pengumuman</dt><dd>{{ $nationalSubmission->result_announcement_date->format('d M Y') }}</dd></div>
                    @endif
                </dl>
            @endforeach
        </section>
    @endif
    @can('verifyAsAdmin', $submission)<x-review-form :action="route('pkm.admin.verify', $submission)" title="Pemeriksaan Admin (Setuju = masuk seleksi internal)" />@endcan

    @if ($submission->status === PkmStatus::InternalSelection)
        <section class="card card-pad space-y-4">
            <div>
                <h2 class="text-sm font-semibold">Rubrik penilaian periode {{ $submission->team->period->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">Rubrik dikunci setelah reviewer pertama ditugaskan. Nilai total merupakan jumlah skor seluruh kriteria.</p>
            </div>
            @if ($rubricCriteria->isNotEmpty())
                <ul class="space-y-2 text-sm">
                    @foreach ($rubricCriteria as $criterion)
                        <li class="flex justify-between gap-3"><span><b>{{ $criterion->code }} — {{ $criterion->name }}</b>@if ($criterion->description)<span class="block text-slate-500">{{ $criterion->description }}</span>@endif</span><span>Maks. {{ $criterion->maximum_score }}</span></li>
                    @endforeach
                </ul>
            @endif
            @if ($submission->reviewerAssignments->isEmpty())
                <form method="POST" action="{{ route('pkm.admin.rubric.store', $submission) }}" class="grid gap-3 md:grid-cols-2">
                    @csrf
                    <label class="field">Kode kriteria<input class="input" name="code" maxlength="50" required></label>
                    <label class="field">Nama kriteria<input class="input" name="name" maxlength="160" required></label>
                    <label class="field">Skor maksimum<input class="input" name="maximum_score" type="number" min="0.01" step="0.01" required></label>
                    <label class="field">Urutan<input class="input" name="sort_order" type="number" min="0" value="0"></label>
                    <label class="field md:col-span-2">Deskripsi (opsional)<textarea class="input" name="description" rows="2"></textarea></label>
                    <div><button class="btn btn-secondary btn-sm" type="submit">Tambah kriteria</button></div>
                </form>
            @endif
            @if ($rubricCriteria->where('is_active', true)->isNotEmpty())
                <form method="POST" action="{{ route('pkm.admin.reviewer.assign', $submission) }}" class="row">
                    @csrf
                    <label class="field">Tugaskan reviewer
                        <select class="input" name="reviewer_id" required>
                            <option value="">Pilih dosen</option>
                            @foreach ($reviewers as $reviewer)
                                <option value="{{ $reviewer->id }}">{{ $reviewer->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="btn btn-primary btn-sm" type="submit">Tugaskan</button>
                </form>
            @endif
            @if ($submission->reviewerAssignments->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr><th class="text-left">Reviewer</th><th class="text-left">Deklarasi konflik</th><th class="text-left">Status</th><th class="text-left">Penilaian</th></tr></thead>
                        <tbody>
                            @foreach ($submission->reviewerAssignments as $assignment)
                                <tr>
                                    <td>{{ $assignment->reviewer->name }}</td>
                                    <td>{{ $assignment->conflict_status }} @if ($assignment->conflict_notes)<span class="block text-xs text-slate-500">{{ $assignment->conflict_notes }}</span>@endif</td>
                                    <td>{{ $assignment->assignment_status }}</td>
                                    <td>
                                        @if ($assignment->review)
                                            {{ $assignment->review->total_score }} — {{ $assignment->review->recommendation }}
                                            <details class="mt-1"><summary class="cursor-pointer">Rincian skor</summary>
                                                <ul class="mt-1">@foreach ($assignment->review->scores as $score)<li>{{ $score->criterion->name }}: {{ $score->score }} / {{ $score->criterion->maximum_score }}</li>@endforeach</ul>
                                            </details>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
        <form method="POST" action="{{ route('pkm.admin.selection.internal', $submission) }}" class="card card-pad row">
            @csrf <span class="text-sm font-medium">Hasil seleksi internal:</span>
            @if ($reviewReady)
                <button name="passed" value="1" class="btn btn-success btn-sm">Lolos internal</button>
                <button name="passed" value="0" class="btn btn-danger btn-sm">Tidak lolos</button>
            @else
                <span class="text-sm text-slate-500">Lengkapi penugasan, deklarasi konflik, dan penilaian reviewer untuk membuka keputusan.</span>
            @endif
        </form>
    @elseif ($submission->status === PkmStatus::ReadyToSubmit)
        <form method="POST" action="{{ route('pkm.admin.selection.national-submission', $submission) }}" enctype="multipart/form-data" class="card card-pad space-y-3">
            @csrf
            <h2 class="text-sm font-semibold">Catat submission nasional</h2>
            <div class="grid gap-3 md:grid-cols-2">
                <label class="field">Kanal eksternal
                    <input class="input" name="external_system" value="{{ old('external_system', 'Portal Belmawa') }}" maxlength="100" required>
                </label>
                <label class="field">Nomor / referensi submission
                    <input class="input" name="external_reference" value="{{ old('external_reference') }}" maxlength="120" required>
                </label>
                <label class="field">Tanggal dan waktu pengajuan
                    <input class="input" type="datetime-local" name="submitted_at" value="{{ old('submitted_at', now()->format('Y-m-d\TH:i')) }}" required>
                </label>
                <label class="field">Bukti submission (PDF/JPG/PNG, maks. 10 MB)
                    <input class="input" type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                </label>
            </div>
            <div><button class="btn btn-primary btn-sm" type="submit">Simpan bukti pengajuan</button></div>
        </form>
    @elseif ($submission->status === PkmStatus::WaitingExternal)
        <form method="POST" action="{{ route('pkm.admin.selection.external', $submission) }}" enctype="multipart/form-data" class="card card-pad space-y-3">
            @csrf
            <h2 class="text-sm font-semibold">Catat hasil seleksi nasional</h2>
            <div class="grid gap-3 md:grid-cols-2">
                <label class="field">Tanggal pengumuman resmi
                    <input class="input" type="date" name="result_announcement_date" value="{{ old('result_announcement_date') }}" required>
                </label>
                <label class="field">Bukti pengumuman (PDF/JPG/PNG, maks. 10 MB)
                    <input class="input" type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                </label>
            </div>
            <div class="row">
                <button name="funded" value="1" class="btn btn-success btn-sm">Didanai</button>
                <button name="funded" value="0" class="btn btn-danger btn-sm">Tidak didanai</button>
            </div>
        </form>
    @endif
</div>
@endsection
