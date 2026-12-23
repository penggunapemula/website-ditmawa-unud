@extends('layouts.app')
@section('title', 'Laporan & Analitik')
@section('breadcrumb')
<x-breadcrumb :items="[['label'=>'CMS Direktorat','route'=>route('operator.dashboard')],['label'=>'Laporan & Analitik']]" />
@endsection
@section('content')
<x-page-header title="Laporan & Analitik" description="Pantau perkembangan program kemahasiswaan dan unduh ringkasan resmi sesuai kebutuhan." />

<section class="operator-report-intro">
    <div>
        <span class="operator-kicker">Pusat data kemahasiswaan</span>
        <h2>Ringkasan capaian mahasiswa</h2>
        <p>Data dihitung dari pengajuan yang tercatat selama {{ $start->translatedFormat('d F Y') }} hingga {{ $end->translatedFormat('d F Y') }}.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('operator.reports.export', ['period' => $period, 'category' => $category]) }}">Unduh laporan PDF</a>
</section>

<form class="operator-report-filters" method="get" action="{{ route('operator.reports.index') }}">
    <label>Periode laporan
        <select class="input" name="period">
            <option value="1" @selected($period === 1)>1 bulan terakhir</option>
            <option value="6" @selected($period === 6)>6 bulan terakhir</option>
            <option value="12" @selected($period === 12)>1 tahun terakhir</option>
        </select>
    </label>
    <label>Program yang dipantau
        <select class="input" name="category">
            @foreach($categories as $value => $label)
                <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Terapkan filter</button>
</form>

<section class="operator-metric-grid" aria-label="Ringkasan program">
    @foreach($metrics as $key => $metric)
        <article class="operator-metric operator-metric-{{ $key }}">
            <span>{{ $metric['label'] }}</span>
            <strong>{{ number_format($metric['total']) }}</strong>
            <small>{{ $metric['detail'] }}</small>
        </article>
    @endforeach
</section>

<section class="operator-chart-card">
    <div class="operator-chart-heading">
        <div><span class="operator-kicker">Tren pengajuan</span><h2>{{ $categoryLabel }}</h2></div>
        <span class="operator-chart-period">{{ $period === 1 ? '30 hari terakhir' : $period.' bulan terakhir' }}</span>
    </div>
    @php($hasActivity = collect($timeline)->sum('count') > 0)
    @if($hasActivity)
        <div class="operator-chart" role="img" aria-label="Grafik jumlah pengajuan per {{ $period === 1 ? 'hari' : 'bulan' }}">
            @foreach($timeline as $point)
                <div class="operator-chart-column" title="{{ $point['label'] }}: {{ $point['count'] }}">
                    <span class="operator-chart-value">{{ $point['count'] ?: '' }}</span>
                    <span class="operator-chart-bar" style="height: {{ $point['count'] ? max(8, round($point['count'] / $maxCount * 100)) : 3 }}%"></span>
                    <small>{{ $point['label'] }}</small>
                </div>
            @endforeach
        </div>
    @else
        <div class="operator-chart-empty">
            <strong>Belum ada data pada periode ini</strong>
            <p>Data akan muncul otomatis setelah pengajuan program tercatat.</p>
        </div>
    @endif
</section>

<section class="operator-report-note">
    <strong>Tentang angka pada laporan</strong>
    <p>Prestasi dihitung dari pengajuan prestasi mahasiswa, PKM dari proposal yang tersimpan, serta P2MW dan Pilmapres dari pendaftaran kompetisi dengan nama program terkait. Capaian tervalidasi mengikuti status verifikasi yang tercatat di sistem.</p>
</section>
@endsection
