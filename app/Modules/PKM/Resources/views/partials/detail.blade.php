@php $team = $submission->team; @endphp
<div class="card card-pad">
    <div class="mb-3 flex items-start justify-between gap-3">
        <h2 class="text-lg font-semibold">{{ $submission->title }}</h2>
        <x-status-badge :status="$submission->status" />
    </div>
    <dl class="grid gap-x-6 gap-y-2 text-sm md:grid-cols-2">
        <div><dt class="text-slate-500">Tim</dt><dd>{{ $team->name }}</dd></div>
        <div><dt class="text-slate-500">Skema / Periode</dt><dd>{{ $team->scheme->code }} / {{ $team->period->name }}</dd></div>
        <div><dt class="text-slate-500">Dosen pembimbing</dt><dd>{{ $team->supervisorUsers->pluck('name')->join(', ') ?: '-' }}</dd></div>
        <div><dt class="text-slate-500">Anggota</dt><dd>{{ $team->memberUsers->pluck('name')->join(', ') }}</dd></div>
        <div class="md:col-span-2"><dt class="text-slate-500">Abstrak</dt><dd class="whitespace-pre-line">{{ $submission->abstract ?? '-' }}</dd></div>
        @if ($submission->simbelmawa_recorded_at)
            <div><dt class="text-slate-500">Dicatat ke SIMBELMAWA</dt><dd>{{ $submission->simbelmawa_recorded_at->format('d M Y') }}</dd></div>
        @endif
    </dl>
    <h3 class="mb-2 mt-5 text-sm font-semibold">Dokumen</h3>
    <x-document-list :documents="$submission->documents" route="pkm.document.download" />
    @if ($submission->proposalVersions->isNotEmpty())
        <h3 class="mb-2 mt-5 text-sm font-semibold">Versi proposal</h3>
        <div class="space-y-3">
            @foreach ($submission->proposalVersions as $version)
                <section class="rounded border border-slate-200 p-3 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <strong>Versi {{ $version->version_no }} — {{ $version->title }}</strong>
                        @if ($version->locked_at)<span class="text-xs text-slate-500">Terkunci {{ $version->locked_at->format('d M Y H:i') }}</span>@endif
                    </div>
                    <p class="mt-1 text-slate-600">{{ $version->change_note ?: 'Tidak ada catatan perubahan.' }}</p>
                    <x-document-list :documents="$version->documents" route="pkm.document.download" />
                </section>
            @endforeach
        </div>
    @endif
    @if ($submission->verifications->isNotEmpty())
        <h3 class="mb-2 mt-5 text-sm font-semibold">Catatan verifikasi</h3>
        <ul class="space-y-2 text-sm">
            @foreach ($submission->verifications as $v)
                <li class="rounded bg-slate-50 p-2"><b>{{ $v->verifier->name }}</b> ({{ $v->stage->value === 'lecturer' ? 'Dosen' : 'Admin' }}) — {{ $v->decision->label() }}
                    @if ($v->notes)<div class="text-slate-600">{{ $v->notes }}</div>@endif</li>
            @endforeach
        </ul>
    @endif
    <h3 class="mb-2 mt-5 text-sm font-semibold">Riwayat status</h3>
    <ul class="space-y-1 text-xs text-slate-600">
        @foreach ($submission->histories as $h)
            <li>{{ $h->created_at->format('d M Y H:i') }} — {{ $h->to_status->label() }} @if ($h->changer)(oleh {{ $h->changer->name }})@endif</li>
        @endforeach
    </ul>
</div>
