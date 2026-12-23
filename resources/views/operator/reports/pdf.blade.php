<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 34px 38px; }
        body { color: #17263d; font-family: DejaVu Sans, sans-serif; font-size: 10px; line-height: 1.55; }
        .eyebrow { color: #35589a; font-size: 9px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        h1 { margin: 5px 0; color: #102b56; font-size: 22px; }
        .muted { color: #637086; }
        .summary { margin: 20px 0 18px; padding: 14px; border-left: 4px solid #e8b83f; background: #f3f6fb; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 9px 10px; border-bottom: 1px solid #e0e6ef; text-align: left; }
        th { background: #edf2fa; color: #102b56; font-size: 9px; text-transform: uppercase; }
        .number { width: 90px; text-align: right; }
        h2 { margin: 22px 0 8px; color: #102b56; font-size: 14px; }
        footer { margin-top: 24px; padding-top: 10px; border-top: 1px solid #dfe5ee; color: #637086; font-size: 8px; }
    </style>
</head>
<body>
    <span class="eyebrow">Direktorat Kemahasiswaan · Universitas Udayana</span>
    <h1>Laporan Program Kemahasiswaan</h1>
    <p class="muted">{{ $categoryLabel }} · {{ $start->translatedFormat('d F Y') }} – {{ $end->translatedFormat('d F Y') }}</p>

    <div class="summary">
        Laporan ini merangkum data pengajuan pada periode yang dipilih. Angka capaian terverifikasi mengikuti status verifikasi yang tercatat di sistem.
    </div>

    <table>
        <thead><tr><th>Program</th><th class="number">Jumlah pengajuan</th><th class="number">Capaian terverifikasi</th></tr></thead>
        <tbody>
            @foreach($metrics as $metric)
                <tr><td>{{ $metric['label'] }}</td><td class="number">{{ number_format($metric['total']) }}</td><td class="number">{{ $metric['detail'] }}</td></tr>
            @endforeach
            <tr><th>Total seluruh program</th><th class="number">{{ number_format($metrics->sum('total')) }}</th><th></th></tr>
        </tbody>
    </table>

    <h2>Perkembangan per {{ $period === 1 ? 'hari' : 'bulan' }}</h2>
    <table>
        <thead><tr><th>Periode</th><th class="number">Pengajuan tercatat</th></tr></thead>
        <tbody>
            @foreach($timeline as $point)
                <tr><td>{{ $point['label'] }}</td><td class="number">{{ number_format($point['count']) }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <footer>Dicetak {{ now()->translatedFormat('d F Y, H:i') }} · Dokumen ini dibuat oleh sistem Direktorat Kemahasiswaan Universitas Udayana.</footer>
</body>
</html>
