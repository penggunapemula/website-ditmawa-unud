@php($hub = [
    'Program mahasiswa' => ['PKM, PPKO, P2MW, dan Pilmapres dalam satu daftar yang bisa disaring dan diunduh.', route('public.services').'#program', 'Buka daftar program'],
    'Informasi kampus' => ['Berita, pengumuman, dan agenda kegiatan kemahasiswaan.', route('public.news.index'), 'Baca informasi'],
    'Sistem terhubung' => ['Akses SIMAK-NG dan portal universitas lainnya dari satu pintu.', route('public.systems'), 'Lihat sistem'],
    'Ruang Mahasiswa' => ['Cari program yang cocok, hitung IP semester, dan pantau persiapan berkas.', route('public.student'), 'Buka ruang mahasiswa'],
    'Organisasi' => ['Kenali susunan dan penanggung jawab tiap unit direktorat.', route('directorate.about').'#organisasi', 'Lihat struktur'],
])
<section class="hub" data-hub>
    <div><h2>Satu sistem informasi untuk urusan kemahasiswaan</h2>
        <div class="hub-tabs">@foreach($hub as $label => $h)<button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-hub-tab="{{ $loop->index }}">{{ $label }}</button>@endforeach</div></div>
    <div class="hub-panels">@foreach($hub as $label => $h)<article @if(!$loop->first) hidden @endif data-hub-panel="{{ $loop->index }}"><h3>{{ $label }}</h3><p>{{ $h[0] }}</p><a class="btn btn-primary" href="{{ $h[1] }}">{{ $h[2] }}</a></article>@endforeach</div>
</section>
