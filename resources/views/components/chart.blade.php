@props(['data', 'type' => 'bar', 'title'])
@php
    $data = collect($data);
    $max = max(1, (int) $data->max());
    $sum = max(1, (int) $data->sum());
    $colors = ['#1526B0', '#F2D200', '#8A98EE', '#0B1680', '#B39B00', '#2A3FD0', '#454D73', '#DDE1FB'];
    $n = max(1, $data->count());
@endphp
<figure {{ $attributes->merge(['class' => 'chart chart-'.$type]) }} data-chart>
    <figcaption>{{ $title }}</figcaption>
    @if($data->sum() === 0)
        <x-empty title="Belum ada data" text="Tidak ada angka untuk filter ini."/>
    @elseif($type === 'donut')
        <div class="donut">
            <svg viewBox="0 0 42 42" role="img" aria-label="{{ $title }}">
                @php($offset = 25)
                @foreach($data->values() as $i => $value)
                    @php($pct = $value / $sum * 100)
                    <circle cx="21" cy="21" r="15.915" fill="none" stroke="{{ $colors[$i % 8] }}" stroke-width="6" stroke-dasharray="{{ $pct }} {{ 100 - $pct }}" stroke-dashoffset="{{ $offset }}" data-tip="{{ $data->keys()[$i] }}: {{ $value }}" tabindex="0"/>
                    @php($offset = fmod($offset - $pct + 100, 100))
                @endforeach
                <text x="21" y="23" text-anchor="middle">{{ $data->sum() }}</text>
            </svg>
            <ul>@foreach($data as $label => $value)<li><i style="background:{{ $colors[$loop->index % 8] }}"></i>{{ $label }} <b>{{ $value }}</b></li>@endforeach</ul>
        </div>
    @elseif($type === 'line')
        @php($pts = $data->values()->map(fn ($v, $i) => [round($n === 1 ? 300 : 20 + $i * 560 / ($n - 1), 1), round(180 - $v / $max * 150, 1)]))
        <svg viewBox="0 0 600 210" role="img" aria-label="{{ $title }}">
            <path class="grid" d="M20 30H580M20 105H580M20 180H580"/>
            <polyline class="line" pathLength="1" points="{{ $pts->map(fn ($p) => implode(',', $p))->join(' ') }}"/>
            @foreach($pts as $i => [$x, $y])
                <circle class="dot" cx="{{ $x }}" cy="{{ $y }}" r="5" data-tip="{{ $data->keys()[$i] }}: {{ $data->values()[$i] }}" tabindex="0"/>
                @if($n <= 6 || $i % 2 === 0)<text x="{{ $x }}" y="202" text-anchor="middle">{{ $data->keys()[$i] }}</text>@endif
            @endforeach
        </svg>
    @else
        <ul class="bars">
            @foreach($data as $label => $value)
                <li data-tip="{{ $label }}: {{ $value }}" tabindex="0"><span>{{ $label }}</span><i><b style="--w:{{ round($value / $max * 100) }}%"></b></i><em>{{ $value }}</em></li>
            @endforeach
        </ul>
    @endif
    <details><summary>Tabel angka</summary>
        <table><thead><tr><th scope="col">Kelompok</th><th scope="col">Jumlah</th></tr></thead>
        <tbody>@foreach($data as $label => $value)<tr><td>{{ $label }}</td><td>{{ $value }}</td></tr>@endforeach</tbody></table>
    </details>
</figure>
