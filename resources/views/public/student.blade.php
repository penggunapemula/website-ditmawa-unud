@extends('layouts.public')
@section('title', 'Ruang Mahasiswa')
@section('content')
<section class="k-head"><h1>Ruang Mahasiswa</h1><p>Alat bantu untuk memilih program, menghitung IP, dan menyiapkan berkas. Semua isian tersimpan hanya di perangkat Anda.</p></section>
<div class="tool-tabs" role="group" aria-label="Pilih alat">
    <button type="button" data-tool="cari" aria-pressed="true">Cari program</button>
    <button type="button" data-tool="ip" aria-pressed="false">Kalkulator IP</button>
    <button type="button" data-tool="siap" aria-pressed="false">Persiapan berkas</button>
</div>
<section class="tool" data-panel="cari">
    <h2>Apa yang ingin Anda kerjakan?</h2>
    <div class="choices">
        @foreach(['PKM' => 'Meneliti atau membuat karya bersama tim', 'PPKO' => 'Membangun desa bersama organisasi', 'P2MW' => 'Mengembangkan usaha yang saya rintis', 'PILMAPRES' => 'Berkompetisi sebagai mahasiswa berprestasi'] as $key => $label)
            <button type="button" data-goal="{{ $key }}" data-title="{{ config("programs.$key.title") }}" data-url="{{ route('public.services', ['kategori' => $key]) }}#program">{{ $label }}</button>
        @endforeach
    </div>
    <div class="result" data-goal-result hidden aria-live="polite"><h3></h3><p></p><a class="btn btn-primary">Lihat daftar skema</a></div>
</section>
<section class="tool" data-panel="ip" hidden>
    <h2>Kalkulator IP semester</h2>
    <p>Isi SKS dan nilai tiap mata kuliah. Sesuaikan bobot dengan pedoman akademik program studi Anda.</p>
    <div data-courses></div>
    <button type="button" class="btn btn-secondary" data-add-course>Tambah mata kuliah</button>
    <p class="ip-score" aria-live="polite">IP <output data-ip>0.00</output> dari <output data-sks>0</output> SKS</p>
</section>
<section class="tool" data-panel="siap" hidden>
    <h2>Persiapan berkas</h2>
    <p>Daftar bantu umum. Persyaratan resmi mengikuti pedoman program pada tahun berjalan.</p>
    <progress data-progress max="6" value="0"></progress> <output data-progress-text></output>
    <ul class="checks">
        @foreach(['Baca pedoman program terbaru', 'Pastikan status mahasiswa aktif', 'Tentukan anggota tim dan dosen pendamping', 'Susun proposal atau naskah', 'Siapkan lampiran dan tanda tangan', 'Periksa format lalu unggah sebelum tenggat'] as $i => $item)
            <li><label><input type="checkbox" data-check="{{ $i }}"> {{ $item }}</label></li>
        @endforeach
    </ul>
</section>
@endsection
