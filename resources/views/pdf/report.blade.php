<style>
@page{margin:36px 36px 48px}body{font:11px DejaVu Sans;color:#17263D}table{width:100%;border-collapse:collapse;margin-bottom:14px}
.kop td{border:0;border-bottom:3px solid #F2C200;padding-bottom:8px}.kop img{width:56px}.kop b{font-size:15px;color:#132A4F}
h1{font-size:16px;color:#132A4F}h2{font-size:12px;color:#27498B;margin:14px 0 6px}th{background:#132A4F;color:#fff;text-align:left}.data td,.data th{border:1px solid #E5EAF0;padding:5px}
.bar{background:#27498B;height:10px}.bars td{padding:2px 4px;border:0}
</style>
<table class="kop"><tr>@if($logo)<td style="width:66px"><img src="{{ $logo }}" alt=""></td>@endif<td><b>UNIVERSITAS UDAYANA</b><br>Direktorat Kemahasiswaan</td></tr></table>
<h1>Rekapitulasi Kemahasiswaan</h1>
<p>Periode: {{ $period }}@if($faculty) · Fakultas {{ $faculty }}@endif<br>Dicetak: {{ now()->translatedFormat('d F Y H.i') }} WITA</p>
<h2>Ringkasan</h2>
<table class="data"><tr><th>Data</th><th>Jumlah</th><th>Sumber</th></tr>@foreach($metrics as $m)<tr><td>{{ $m['label'] }}</td><td>{{ $m['total'] }}</td><td>{{ $m['sample'] ? 'Data contoh' : 'Database website' }}</td></tr>@endforeach</table>
@foreach($metrics as $m)
    @php($byYear = \App\Support\Stats::sum($m['rows'], 'year'))
    @php($max = max(1, (int) $byYear->max()))
    <h2>{{ $m['label'] }} per tahun @if($m['sample'])(Data contoh)@endif</h2>
    @if($byYear->isEmpty())<p>Tidak ada data.</p>@else
    <table class="bars">@foreach($byYear as $y => $v)<tr><td style="width:50px">{{ $y }}</td><td style="width:70%"><div class="bar" style="width:{{ round($v / $max * 100) }}%"></div></td><td>{{ $v }}</td></tr>@endforeach</table>
    @php($byGroup = \App\Support\Stats::sum($m['rows'], 'group'))
    @if($byGroup->isNotEmpty())<table class="data"><tr><th>Kelompok</th><th>Jumlah</th></tr>@foreach($byGroup as $g => $v)<tr><td>{{ $g }}</td><td>{{ $v }}</td></tr>@endforeach</table>@endif
    @endif
@endforeach
