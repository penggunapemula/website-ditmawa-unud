@extends('layouts.public')
@section('title', 'Informasi Beasiswa')
@section('content')
<x-page-head title="Beasiswa" lead="Diurutkan dari tenggat terdekat. Status dihitung otomatis dari tanggal.">
    <form class="toolbar glass">
        <label class="sr-only" for="q">Cari beasiswa</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Nama atau penyelenggara">
        <label class="sr-only" for="jenis">Jenis</label><select id="jenis" name="jenis"><option value="">Semua jenis</option>@foreach(\App\Models\Scholarship::TYPES as $t)<option @selected(request('jenis') === $t)>{{ $t }}</option>@endforeach</select>
        <label class="sr-only" for="status">Status</label><select id="status" name="status"><option value="">Semua status</option>@foreach(['dibuka', 'segera', 'ditutup'] as $t)<option value="{{ $t }}" @selected(request('status') === $t)>{{ ucfirst($t) }}</option>@endforeach</select>
        <button class="btn btn-primary">Cari</button>
    </form>
</x-page-head>
<div class="wrap section">
    <nav class="chips" aria-label="Status beasiswa">
        @foreach(['' => 'Semua', 'dibuka' => 'Dibuka', 'segera' => 'Segera', 'ditutup' => 'Ditutup'] as $value => $label)
            <a href="{{ route('scholarships.index', array_filter(['q' => request('q'), 'jenis' => request('jenis'), 'status' => $value])) }}" @if((string) request('status') === $value) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <p class="actions"><a class="btn btn-ghost" href="https://beasiswa.unud.ac.id" target="_blank" rel="noopener"><x-icon name="external"/>Beasiswa Unud</a><a class="btn btn-ghost" href="https://kip-kuliah.kemdiktisaintek.go.id" target="_blank" rel="noopener"><x-icon name="external"/>KIP Kuliah</a></p>
    @if($items->isEmpty())<x-empty title="Belum ada beasiswa yang cocok" text="Ubah filter atau periksa kanal resmi di atas."/>@endif
    <ul class="deadlines">
        @foreach($items as $s)
            @php($state = $s->state())
            @php($span = max(1, $s->open_at->diffInDays($s->close_at)))
            <li>
                <div class="ring" style="--p:{{ $state === 'dibuka' ? min(100, round($s->daysLeft() / $span * 100)) : ($state === 'segera' ? 100 : 0) }}"><b>{{ $state === 'dibuka' ? $s->daysLeft() : '–' }}</b><small>{{ $state === 'dibuka' ? 'hari lagi' : $state }}</small></div>
                <div><h2><a href="{{ route('scholarships.show', $s->slug) }}">{{ $s->name }}</a></h2><p>{{ $s->provider }} · {{ $s->type }}</p><p class="muted">{{ $s->open_at->translatedFormat('d M Y') }} sampai {{ $s->close_at->translatedFormat('d M Y') }}</p>
                    @if($need = array_merge($s->lines('requirements'), $s->lines('documents')))<details class="syarat"><summary>Lihat syarat</summary><ul>@foreach($need as $line)<li>{{ $line }}</li>@endforeach</ul></details>@endif
                </div>
                <x-badge :tone="['dibuka' => 'success', 'segera' => 'info', 'ditutup' => 'muted'][$state]">{{ ucfirst($state) }}</x-badge>
                <x-save :id="'beasiswa-'.$s->id" :title="$s->name" :url="route('scholarships.show', $s->slug)" type="Beasiswa" :date="$s->close_at->toDateString()"/>
            </li>
        @endforeach
    </ul>
</div>
@endsection
