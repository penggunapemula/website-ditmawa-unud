@extends('layouts.app')
@section('title', 'Pembinaan dan Monev PKM')
@section('breadcrumb')<x-breadcrumb :items="['PKM' => null, 'Pembinaan & Monev' => null]" />@endsection
@section('content')
@php
    $kindLabels = [
        'mentoring_session' => 'Sesi pembinaan',
        'action_item' => 'Tindak lanjut',
        'milestone' => 'Milestone',
        'progress_report' => 'Laporan progres',
        'finding' => 'Temuan',
        'follow_up' => 'Tindak lanjut temuan',
    ];
    $isAdmin = auth()->user()->isAdmin();
@endphp
<div class="space-y-4">
    <section class="card card-pad">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold">{{ $submission->title }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $submission->team->name }} · {{ $submission->team->scheme->name }} · {{ $submission->team->period->name }}</p>
            </div>
            @if ($isAdmin)
                <a class="btn btn-secondary btn-sm" href="{{ route('pkm.admin.show', $submission) }}">Kembali ke proposal</a>
            @elseif (auth()->user()->isDosen() && $submission->team->isSupervisedBy(auth()->user()))
                <a class="btn btn-secondary btn-sm" href="{{ route('pkm.dosen.show', $submission) }}">Kembali ke proposal</a>
            @elseif ($isMember)
                <a class="btn btn-secondary btn-sm" href="{{ route('pkm.mahasiswa.submission.show', $submission) }}">Kembali ke proposal</a>
            @endif
        </div>
    </section>

    @if ($isAdmin)
        <section class="card card-pad space-y-3">
            <h2 class="text-sm font-semibold">Penugasan mentor</h2>
            <form method="POST" action="{{ route('pkm.monitoring.mentor', $submission) }}" class="row">
                @csrf
                <label class="field">Pilih dosen mentor
                    <select class="input" name="mentor_id" required>
                        <option value="">Pilih dosen aktif</option>
                        @foreach ($mentors as $mentor)
                            <option value="{{ $mentor->id }}">{{ $mentor->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="btn btn-primary btn-sm" type="submit">Tugaskan mentor</button>
            </form>
            <ul class="space-y-1 text-sm">
                @forelse ($submission->monitoringAssignments as $assignment)
                    <li>{{ $assignment->mentor->name }} — {{ $assignment->is_active ? 'Aktif' : 'Tidak aktif' }} (ditugaskan {{ $assignment->assigned_at->format('d M Y') }})</li>
                @empty
                    <li class="text-slate-500">Belum ada mentor yang ditugaskan.</li>
                @endforelse
            </ul>
        </section>
    @endif

    @if ($isCoach)
        <section class="card card-pad space-y-3">
            <div>
                <h2 class="text-sm font-semibold">Catat pembinaan / Monev</h2>
                <p class="mt-1 text-sm text-slate-500">Catat sesi, milestone, temuan, atau tindak lanjut beserta penanggung jawab dan tenggatnya.</p>
            </div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('pkm.monitoring.entries.store', $submission) }}" class="grid gap-3 md:grid-cols-2">
                @csrf
                <label class="field">Jenis catatan
                    <select class="input" name="kind" required>
                        <option value="mentoring_session">Sesi pembinaan</option>
                        <option value="action_item">Tindak lanjut</option>
                        <option value="milestone">Milestone</option>
                        <option value="finding">Temuan Monev</option>
                        <option value="follow_up">Tindak lanjut temuan</option>
                    </select>
                </label>
                <label class="field">Judul<input class="input" name="title" maxlength="180" required></label>
                <label class="field">Tenggat / jadwal<input class="input" name="due_at" type="datetime-local"></label>
                <label class="field">Penanggung jawab (untuk tindak lanjut)
                    <select class="input" name="assigned_to">
                        <option value="">Tidak ditentukan</option>
                        @foreach ($submission->team->memberUsers as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Temuan yang ditindaklanjuti
                    <select class="input" name="parent_id">
                        <option value="">Pilih jika jenis tindak lanjut temuan</option>
                        @foreach ($findings as $finding)
                            <option value="{{ $finding->id }}">{{ $finding->title }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Progres (0–100%)
                    <input class="input" name="progress_percent" type="number" min="0" max="100">
                </label>
                <label class="field">Tingkat temuan
                    <select class="input" name="severity">
                        <option value="">Tidak berlaku</option>
                        <option value="low">Rendah</option>
                        <option value="medium">Sedang</option>
                        <option value="high">Tinggi</option>
                    </select>
                </label>
                <label class="field md:col-span-2">Catatan / hasil / bukti<textarea class="input" name="body" rows="3" maxlength="5000"></textarea></label>
                <label class="field md:col-span-2">Lampiran bukti (PDF/JPG/PNG, maks. 10 MB per file)
                    <input class="input" name="evidence[]" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" multiple>
                </label>
                <div><button class="btn btn-primary btn-sm" type="submit">Simpan catatan</button></div>
            </form>
        </section>
    @endif

    @if ($isMember)
        <section class="card card-pad space-y-3">
            <h2 class="text-sm font-semibold">Kirim laporan progres</h2>
            <form method="POST" enctype="multipart/form-data" action="{{ route('pkm.monitoring.entries.store', $submission) }}" class="grid gap-3 md:grid-cols-2">
                @csrf
                <input type="hidden" name="kind" value="progress_report">
                <label class="field">Judul laporan<input class="input" name="title" maxlength="180" required></label>
                <label class="field">Progres keseluruhan (0–100%)
                    <input class="input" name="progress_percent" type="number" min="0" max="100" required>
                </label>
                @if ($milestones->isNotEmpty())
                    <label class="field md:col-span-2">Milestone yang dilaporkan
                        <select class="input" name="parent_id">
                            <option value="">Laporan progres umum</option>
                            @foreach ($milestones as $milestone)
                                <option value="{{ $milestone->id }}">{{ $milestone->title }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
                <label class="field md:col-span-2">Ringkasan progres dan kendala<textarea class="input" name="body" rows="3" maxlength="5000" required></textarea></label>
                <label class="field md:col-span-2">Lampiran laporan (PDF/JPG/PNG, maks. 10 MB per file)
                    <input class="input" name="evidence[]" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" multiple>
                </label>
                <div><button class="btn btn-primary btn-sm" type="submit">Kirim laporan</button></div>
            </form>
        </section>
        @if ($findings->isNotEmpty())
            <section class="card card-pad space-y-3">
                <h2 class="text-sm font-semibold">Tindak lanjuti temuan</h2>
                <form method="POST" action="{{ route('pkm.monitoring.entries.store', $submission) }}" class="grid gap-3 md:grid-cols-2">
                    @csrf
                    <input type="hidden" name="kind" value="follow_up">
                    <label class="field">Temuan
                        <select class="input" name="parent_id" required>
                            <option value="">Pilih temuan</option>
                            @foreach ($findings as $finding)
                                <option value="{{ $finding->id }}">{{ $finding->title }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="field">Judul tindak lanjut<input class="input" name="title" maxlength="180" required></label>
                    <label class="field md:col-span-2">Catatan<textarea class="input" name="body" rows="3" maxlength="5000"></textarea></label>
                    <div><button class="btn btn-primary btn-sm" type="submit">Catat tindak lanjut</button></div>
                </form>
            </section>
        @endif
    @endif

    <section class="card card-pad space-y-3">
        <div>
            <h2 class="text-sm font-semibold">Riwayat pembinaan dan Monev</h2>
            <p class="mt-1 text-sm text-slate-500">Mencakup sesi, laporan progres, milestone, temuan, dan tindak lanjut proposal.</p>
        </div>
        <div class="space-y-3">
            @forelse ($submission->monitoringEntries as $entry)
                <article class="rounded border border-slate-200 p-3 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="badge badge-info">{{ $kindLabels[$entry->kind] ?? $entry->kind }}</span>
                            <strong class="ml-1">{{ $entry->title }}</strong>
                        </div>
                        <span class="text-xs text-slate-500">{{ $entry->created_at->format('d M Y H:i') }}</span>
                    </div>
                    @if ($entry->body)<p class="mt-2 whitespace-pre-line text-slate-700">{{ $entry->body }}</p>@endif
                    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                        <span>Pencatat: {{ $entry->creator?->name ?? 'Akun dihapus' }}</span>
                        @if ($entry->assignee)<span>Penanggung jawab: {{ $entry->assignee->name }}</span>@endif
                        @if ($entry->due_at)<span>Tenggat/jadwal: {{ $entry->due_at->format('d M Y H:i') }}</span>@endif
                        @if (!is_null($entry->progress_percent))<span>Progres: {{ $entry->progress_percent }}%</span>@endif
                        @if ($entry->severity)<span>Tingkat temuan: {{ ucfirst($entry->severity) }}</span>@endif
                        @if ($entry->parent)<span>Terkait: {{ $entry->parent->title }}</span>@endif
                        @if ($entry->completed_at)<span>Selesai: {{ $entry->completed_at->format('d M Y H:i') }}</span>@endif
                    </div>
                    @if ($entry->evidence->isNotEmpty())
                        <ul class="mt-2 space-y-1">
                            @foreach ($entry->evidence as $evidence)
                                <li><a class="text-blue-700 underline" href="{{ route('pkm.monitoring.evidence.download', $evidence) }}">{{ $evidence->original_name }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                    @if (in_array($entry->kind, ['action_item', 'milestone', 'follow_up'], true) && $entry->status !== 'completed')
                        @if ($entry->assigned_to === auth()->id() || $isCoach)
                            <form method="POST" action="{{ route('pkm.monitoring.entries.complete', [$submission, $entry]) }}" class="mt-2">
                                @csrf<button class="btn btn-secondary btn-sm" type="submit">Tandai selesai</button>
                            </form>
                        @endif
                    @endif
                </article>
            @empty
                <p class="text-sm text-slate-500">Belum ada aktivitas pembinaan atau Monev.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
