{{-- Daftar surat petugas (dipakai Prodi & Dekanat). Variabel: $area, $submissions, $tabs, $counts, $filters, $types, $statuses --}}
<x-page-header :title="$area === 'prodi' ? 'Surat Masuk Program Studi' : 'Surat Masuk Dekanat'" :desc="$area === 'prodi' ? 'Periksa kelengkapan, beri catatan, dan teruskan surat mahasiswa Program Studi Anda.' : 'Proses surat dari seluruh program studi dalam fakultas Anda.'">
    <a href="{{ route('reports.index') }}" class="btn btn-secondary"><x-icon name="chart" /> Laporan</a>
</x-page-header>

<nav class="tabs" aria-label="Antrean">
    @foreach ($tabs as $key => $label)
        <a href="{{ route("surat.{$area}.index", ['tab' => $key] + request()->only(['q', 'type'])) }}" @class(['tab', 'is-active' => $filters['tab'] === $key])>{{ $label }} <span class="tab-count">{{ $counts[$key] }}</span></a>
    @endforeach
</nav>

<form method="GET" class="filters">
    <input type="hidden" name="tab" value="{{ $filters['tab'] }}">
    <input class="input grow" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama, NIM, atau nomor registrasi…">
    <select class="select" name="type"><option value="">Semua jenis surat</option>@foreach ($types as $t)<option value="{{ $t->id }}" @selected(($filters['type'] ?? '') == $t->id)>{{ $t->name }}</option>@endforeach</select>
    <select class="select" name="status"><option value="">Semua status</option>@foreach ($statuses as $st)<option value="{{ $st->value }}" @selected(($filters['status'] ?? '') === $st->value)>{{ $st->label() }}</option>@endforeach</select>
    <button class="btn btn-secondary"><x-icon name="filter" /> Terapkan</button>
</form>

<x-data-table :headers="['Mahasiswa', 'Jenis surat', $area === 'dekanat' ? 'Prodi' : 'Tahap', 'Status', 'Diperbarui', '']">
    @forelse ($submissions as $s)
        <tr>
            <td><div class="row" style="flex-wrap:nowrap"><span class="avatar">{{ $s->student->initials() }}</span><div><div class="cell-title">{{ $s->student->name }}</div><div class="cell-sub">{{ $s->student->studentProfile?->nim }}</div></div></div></td>
            <td><div class="cell-title">{{ $s->letterType->name }}</div><div class="cell-sub">{{ $s->registration_number }}</div></td>
            <td>@if ($area === 'dekanat')<span class="prodi-tag">{{ $s->studyProgram->code }}</span>@else<span class="cell-sub" style="font-size:.8rem">{{ $s->currentActor()?->label() ?? '—' }}</span>@endif</td>
            <td><x-status-badge :status="$s->status" /></td>
            <td class="muted" style="font-size:.8rem;white-space:nowrap">{{ $s->updated_at->diffForHumans() }}</td>
            <td style="text-align:right"><a class="btn btn-secondary btn-sm" href="{{ route("surat.{$area}.show", $s) }}">{{ ($filters['tab'] ?? '') === 'tindakan' ? 'Proses' : 'Detail' }}</a></td>
        </tr>
    @empty
        <tr><td colspan="6"><x-empty-state icon="inbox" title="Tidak ada surat" text="Tidak ada surat yang sesuai dengan tab dan filter saat ini." /></td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$submissions" />
