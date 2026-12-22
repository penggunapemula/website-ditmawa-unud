@php
    $comps = \App\Models\Competition::whereDate('close_at', '>=', today())->orderBy('close_at')->get();
    $next = $comps->first(fn ($c) => $c->isOpen());
    $stats = ['Kompetisi aktif' => $comps->filter->isOpen()->count(), 'Pendaftaran' => \App\Models\CompetitionRegistration::count(), 'Prestasi terverifikasi' => \App\Modules\Prestasi\Models\Achievement::where('status', \App\Modules\Prestasi\Enums\AchievementStatus::Approved)->count()];
    $steps = ['Perencanaan' => 'Periode, jadwal, dan persyaratan ditetapkan.', 'Sosialisasi' => 'Pedoman dan jadwal diumumkan.', 'Registrasi' => 'Mahasiswa mendaftar dan mengunggah berkas.', 'Verifikasi administrasi' => 'Kelengkapan diperiksa; yang kurang diperbaiki.', 'Seleksi internal' => 'Proposal disaring di tingkat universitas.', 'Review' => 'Reviewer menilai sesuai rubrik.', 'Penetapan' => 'Proposal terpilih diumumkan.', 'Pembinaan' => 'Tim didampingi pembimbing.', 'Finalisasi' => 'Proposal disempurnakan dan disetujui.', 'Submission nasional' => 'Usulan dikirim dan buktinya dicatat.', 'Hasil nasional' => 'Hasil seleksi nasional diumumkan.', 'Pelaksanaan' => 'Kegiatan yang lolos dijalankan.', 'Monitoring' => 'Kemajuan dan laporan dipantau.', 'Prestasi dan evaluasi' => 'Capaian diverifikasi dan dievaluasi.'];
@endphp
<section class="lp-hero">
    <div>
        <img src="{{ asset('images/unud-logo.png') }}" alt="Logo Universitas Udayana" width="72">
        <h1>{{ $banner->title ?? 'Prestasi mahasiswa Udayana dimulai di sini' }}</h1>
        <p>{{ $banner->subtitle ?? 'Kompetisi, PKM, bimbingan, dan prestasi dalam satu sistem.' }}</p>
        <a class="btn btn-glass" href="#kompetisi">Lihat kompetisi</a>
    </div>
    @if ($next)
        <aside class="lp-next"><small>Tenggat terdekat</small><h2>{{ $next->name }} {{ $next->year }}</h2><p data-deadline="{{ $next->close_at->copy()->endOfDay()->toIso8601String() }}"></p></aside>
    @endif
</section>
<section class="lp-stats">@foreach ($stats as $label => $n)<div><strong>{{ $n }}</strong><span>{{ $label }}</span></div>@endforeach</section>
<section class="directorate-section" id="kompetisi">
    <h2>Kalender kompetisi</h2>
    <div class="lp-filter" role="group" aria-label="Saring peserta">@foreach (['' => 'Semua', 'tim' => 'Tim', 'individu' => 'Individu'] as $k => $label)<button type="button" class="btn btn-secondary" data-filter="{{ $k }}" aria-pressed="{{ $k === '' ? 'true' : 'false' }}">{{ $label }}</button>@endforeach</div>
    <div class="comp-grid">
        @forelse ($comps as $c)
            <article class="card comp" data-mode="{{ $c->mode }}"><span class="badge {{ $c->isOpen() ? 'badge-success' : 'badge-neutral' }}">{{ $c->isOpen() ? 'Dibuka' : 'Segera' }}</span><h2>{{ $c->name }} {{ $c->year }}</h2><p class="muted">{{ $c->description }}</p><p>Ditutup {{ $c->close_at->translatedFormat('d F Y') }}</p></article>
        @empty
            <p>Jadwal kompetisi belum diumumkan.</p>
        @endforelse
    </div>
</section>
<section class="directorate-section">
    <h2>Alur dari pendaftaran sampai prestasi</h2>
    <ol class="flow">@foreach ($steps as $name => $text)<li><i aria-hidden="true">{{ $loop->iteration }}</i><div><h3>{{ $name }}</h3><p>{{ $text }}</p></div></li>@endforeach</ol>
</section>
