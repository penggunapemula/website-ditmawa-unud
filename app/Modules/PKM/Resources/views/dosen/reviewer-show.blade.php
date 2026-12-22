@extends('layouts.app')
@section('title', 'Review Proposal PKM')
@section('breadcrumb')<x-breadcrumb :items="['Review Proposal PKM' => route('pkm.dosen.reviewer.index'), 'Detail' => null]" />@endsection
@section('content')
<div class="space-y-4">
    <section class="card card-pad">
        <h1 class="text-lg font-semibold">{{ $assignment->submission->title }}</h1>
        <p class="mt-1 text-sm text-slate-500">{{ $assignment->submission->team->name }} · {{ $assignment->submission->team->scheme->code }} · {{ $assignment->submission->team->period->name }}</p>
        @if ($assignment->conflict_status === \App\Modules\PKM\Models\PkmReviewerAssignment::CONFLICT_UNDECLARED)
            <p class="mt-3 text-sm">Sebelum melihat berkas, nyatakan apakah Anda memiliki konflik kepentingan terhadap tim atau proposal ini.</p>
        @endif
    </section>

    @if ($assignment->conflict_status === \App\Modules\PKM\Models\PkmReviewerAssignment::CONFLICT_UNDECLARED)
        <form method="POST" action="{{ route('pkm.dosen.reviewer.conflict', $assignment) }}" class="card card-pad space-y-3">
            @csrf
            <label class="field">Catatan konflik (wajib bila menyatakan konflik)
                <textarea class="input" name="notes" rows="3" maxlength="2000">{{ old('notes') }}</textarea>
            </label>
            <div class="row">
                <button class="btn btn-success btn-sm" type="submit" name="has_conflict" value="0">Tidak ada konflik</button>
                <button class="btn btn-danger btn-sm" type="submit" name="has_conflict" value="1">Saya memiliki konflik</button>
            </div>
        </form>
    @elseif ($assignment->conflict_status === \App\Modules\PKM\Models\PkmReviewerAssignment::CONFLICT_NONE)
        @include('pkm::partials.detail', ['submission' => $assignment->submission])
        @if ($assignment->review)
            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Penilaian terkirim dan terkunci</h2>
                <p class="mt-2 text-sm">Skor total: <strong>{{ $assignment->review->total_score }}</strong> · Rekomendasi: {{ $assignment->review->recommendation }}</p>
                @if ($assignment->review->notes)<p class="mt-2 text-sm">{{ $assignment->review->notes }}</p>@endif
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($assignment->review->scores as $score)
                        <li>{{ $score->criterion->name }}: {{ $score->score }} / {{ $score->criterion->maximum_score }} @if ($score->comment)<span class="block text-slate-500">{{ $score->comment }}</span>@endif</li>
                    @endforeach
                </ul>
            </section>
        @else
            <form method="POST" action="{{ route('pkm.dosen.reviewer.submit', $assignment) }}" class="card card-pad space-y-4">
                @csrf
                <h2 class="text-sm font-semibold">Rubrik penilaian</h2>
                @foreach ($criteria as $index => $criterion)
                    <fieldset class="rounded border border-slate-200 p-3">
                        <legend class="px-1 text-sm font-medium">{{ $criterion->code }} — {{ $criterion->name }} <span class="text-slate-500">(maks. {{ $criterion->maximum_score }})</span></legend>
                        @if ($criterion->description)<p class="mb-2 text-sm text-slate-500">{{ $criterion->description }}</p>@endif
                        <input type="hidden" name="scores[{{ $index }}][criterion_id]" value="{{ $criterion->id }}">
                        <div class="grid gap-3 md:grid-cols-2">
                            <label class="field">Skor
                                <input class="input" type="number" name="scores[{{ $index }}][score]" min="0" max="{{ $criterion->maximum_score }}" step="0.01" required>
                            </label>
                            <label class="field">Komentar kriteria (opsional)
                                <input class="input" name="scores[{{ $index }}][comment]" maxlength="2000">
                            </label>
                        </div>
                    </fieldset>
                @endforeach
                <label class="field">Rekomendasi
                    <select class="input" name="decision" required>
                        <option value="approved">Direkomendasikan</option>
                        <option value="needs_revision">Perlu revisi</option>
                        <option value="rejected">Tidak direkomendasikan</option>
                    </select>
                </label>
                <label class="field">Catatan review
                    <textarea class="input" name="notes" rows="4" maxlength="5000"></textarea>
                </label>
                <p class="text-xs text-slate-500">Penilaian tidak dapat diubah setelah dikirim. Koreksi memerlukan mekanisme pembukaan kembali yang tercatat.</p>
                <button class="btn btn-primary" type="submit">Kirim dan kunci penilaian</button>
            </form>
        @endif
    @else
        <section class="card card-pad">
            <h2 class="text-sm font-semibold">Konflik kepentingan dicatat</h2>
            <p class="mt-2 text-sm text-slate-500">Akses dokumen telah ditutup. Admin akan menugaskan reviewer pengganti.</p>
        </section>
    @endif
</div>
@endsection
