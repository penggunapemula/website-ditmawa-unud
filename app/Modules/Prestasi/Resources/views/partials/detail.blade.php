<div class="card card-pad">
    <div class="mb-3 flex items-start justify-between gap-3">
        <h2 class="text-lg font-semibold">{{ $achievement->title }}</h2>
        <x-status-badge :status="$achievement->status" />
    </div>
    <dl class="grid gap-x-6 gap-y-2 text-sm md:grid-cols-2">
        <div><dt class="text-slate-500">Pengaju</dt><dd>{{ $achievement->student->name }}</dd></div>
        <div><dt class="text-slate-500">Dosen verifikator</dt><dd>{{ $achievement->supervisor?->name ?? '-' }}</dd></div>
        <div><dt class="text-slate-500">Penyelenggara</dt><dd>{{ $achievement->organizer }}</dd></div>
        <div><dt class="text-slate-500">Tanggal</dt><dd>{{ $achievement->event_date->translatedFormat('d F Y') }}</dd></div>
        <div><dt class="text-slate-500">Kategori / Tingkat</dt><dd>{{ $achievement->category->name }} / {{ $achievement->level->name }}</dd></div>
        <div><dt class="text-slate-500">Capaian</dt><dd>{{ $achievement->rank ?? '-' }}</dd></div>
        <div class="md:col-span-2"><dt class="text-slate-500">Anggota kelompok</dt><dd>{{ $achievement->memberUsers->pluck('name')->join(', ') ?: '-' }}</dd></div>
        <div class="md:col-span-2"><dt class="text-slate-500">Deskripsi</dt><dd class="whitespace-pre-line">{{ $achievement->description ?? '-' }}</dd></div>
    </dl>
    <h3 class="mb-2 mt-5 text-sm font-semibold">Dokumen</h3>
    <x-document-list :documents="$achievement->documents" route="prestasi.document.download" />
    @if ($achievement->verifications->isNotEmpty())
        <h3 class="mb-2 mt-5 text-sm font-semibold">Catatan verifikasi</h3>
        <ul class="space-y-2 text-sm">
            @foreach ($achievement->verifications as $v)
                <li class="rounded bg-slate-50 p-2"><b>{{ $v->verifier->name }}</b> ({{ $v->stage->value === 'lecturer' ? 'Dosen' : 'Admin' }}) — {{ $v->decision->label() }}
                    @if ($v->notes)<div class="text-slate-600">{{ $v->notes }}</div>@endif</li>
            @endforeach
        </ul>
    @endif
    <h3 class="mb-2 mt-5 text-sm font-semibold">Riwayat status</h3>
    <ul class="space-y-1 text-xs text-slate-600">
        @foreach ($achievement->histories as $h)
            <li>{{ $h->created_at->format('d M Y H:i') }} — {{ $h->to_status->label() }} @if ($h->changer)(oleh {{ $h->changer->name }})@endif</li>
        @endforeach
    </ul>
</div>
