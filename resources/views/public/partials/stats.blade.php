<form class="toolbar glass" action="{{ route($route) }}" data-ajax-filter="[data-stats]">
    <label class="sr-only" for="tahun">Tahun</label><select id="tahun" name="tahun"><option value="">Semua tahun</option>@foreach($years as $y)<option @selected($year === $y)>{{ $y }}</option>@endforeach</select>
    <label class="sr-only" for="fakultas">Fakultas</label><select id="fakultas" name="fakultas"><option value="">Semua fakultas</option>@foreach(config('ditmawa.faculties') as $f)<option @selected($faculty === $f)>{{ $f }}</option>@endforeach</select>
    <label class="sr-only" for="jenis">Jenis</label><select id="jenis" name="jenis"><option value="">Semua data</option>@foreach(\App\Support\Stats::METRICS as $k => $l)<option value="{{ $k }}" @selected($only === $k)>{{ $l }}</option>@endforeach</select>
    <button class="btn btn-primary">Terapkan</button>
    <a class="btn btn-ghost" href="{{ route('statistics.preview', $query) }}" target="_blank" rel="noopener"><x-icon name="eye"/>Pratinjau</a>
    <a class="btn btn-ghost" href="{{ route($pdfRoute, $query) }}"><x-icon name="download"/>PDF</a>
    <a class="btn btn-ghost" href="{{ route('statistics.csv', $query) }}">CSV</a>
    <button type="button" class="btn btn-ghost" data-print><x-icon name="print"/>Cetak</button>
</form>
<dl class="kpis">
    @foreach($metrics as $m)<div class="glass"><dt>{{ $m['label'] }}</dt><dd data-count="{{ $m['total'] }}">{{ $m['total'] }}</dd><dd class="sumber">@if($m['sample'])<x-sample/>@else<small>Database website</small>@endif</dd></div>@endforeach
</dl>
<div class="charts">
    @foreach($metrics as $key => $m)
        <div class="chart-card">
            @if($m['sample'])<x-sample/>@endif
            @if($key === 'prestasi')
                <x-chart :data="\App\Support\Stats::sum($m['rows'], 'group')" title="Prestasi per tingkat"/>
                <x-chart type="line" :data="\App\Support\Stats::sum($m['rows'], 'year')" title="Prestasi per tahun"/>
                <x-chart :data="\App\Support\Stats::sum($m['rows'], 'faculty')" title="Prestasi per fakultas"/>
            @elseif($key === 'beasiswa' || $key === 'ormawa')
                <x-chart type="donut" :data="\App\Support\Stats::sum($m['rows'], 'group')" :title="$m['label'].' per jenis'"/>
            @else
                <x-chart type="line" :data="\App\Support\Stats::sum($m['rows'], 'year')" :title="$m['label'].' per tahun'"/>
            @endif
        </div>
    @endforeach
</div>
<h2>Tabel rekap</h2>
<div class="table-wrap"><table class="table stack">
    <thead><tr><th scope="col">Data</th><th scope="col">Tahun</th><th scope="col">Jumlah</th><th scope="col">Sumber</th></tr></thead>
    <tbody>
        @foreach($metrics as $m)@foreach(\App\Support\Stats::sum($m['rows'], 'year')->sortKeysDesc() as $y => $v)<tr><td data-label="Data">{{ $m['label'] }}</td><td data-label="Tahun">{{ $y }}</td><td data-label="Jumlah">{{ $v }}</td><td data-label="Sumber">{{ $m['sample'] ? 'Data contoh' : 'Database website' }}</td></tr>@endforeach @endforeach
    </tbody>
</table></div>
