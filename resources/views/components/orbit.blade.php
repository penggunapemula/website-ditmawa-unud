{{-- Ornamen "Lingkar Udayana": cincin titik bersimetri empat. Bukan gambar ulang logo. --}}
<svg {{ $attributes->merge(['class' => 'orbit']) }} viewBox="-100 -100 200 200" aria-hidden="true" focusable="false">
    @foreach([[92, 48, 2.2], [72, 32, 1.8], [52, 24, 1.4]] as [$r, $n, $s])
        <g class="orbit-ring">
            @for($i = 0; $i < $n; $i++)
                <circle cx="{{ round($r * cos(2 * M_PI * $i / $n), 2) }}" cy="{{ round($r * sin(2 * M_PI * $i / $n), 2) }}" r="{{ $i % ($n / 4) === 0 ? $s * 2 : $s }}"/>
            @endfor
        </g>
    @endforeach
</svg>
