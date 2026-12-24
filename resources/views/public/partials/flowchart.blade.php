@php($phases = [
    'Pendaftaran' => [
        ['start', 'Sosialisasi', 'Baca pedoman, jadwal, dan persyaratan yang diumumkan.'],
        ['step', 'Registrasi dan unggah berkas', 'Bentuk tim bila diperlukan, lalu kirim proposal beserta lampiran.'],
        ['ask', 'Berkas lengkap?', 'Administrasi diperiksa sebelum masuk seleksi.', 'Belum: perbaiki lalu unggah ulang'],
    ],
    'Seleksi' => [
        ['step', 'Seleksi dan review', 'Reviewer menilai proposal sesuai rubrik program.'],
        ['ask', 'Lolos seleksi internal?', 'Hasil seleksi diumumkan oleh Direktorat.', 'Belum: pelajari catatan, coba periode berikutnya'],
        ['step', 'Pembinaan dan finalisasi', 'Tim didampingi pembimbing hingga proposal disetujui.'],
    ],
    'Tingkat nasional' => [
        ['step', 'Pengiriman usulan', 'Usulan dikirim ke tingkat nasional dan buktinya dicatat.'],
        ['ask', 'Lolos nasional?', 'Menunggu hasil dari penyelenggara.', 'Belum: evaluasi bersama pembimbing'],
        ['end', 'Pelaksanaan dan pelaporan', 'Jalankan kegiatan, ikuti monitoring, lalu laporkan capaian.'],
    ],
])
<section id="alur" class="flowchart glass">
    <header><div><h2>Alur pendaftaran</h2><p>Gambaran umum. Ketentuan tiap program mengikuti pedoman tahun berjalan.</p></div><button type="button" class="btn btn-primary" data-flow-play>Putar simulasi</button></header>
    <div class="flow-cols">
        @foreach($phases as $phase => $steps)
            <div><h3>{{ $phase }}</h3>
                <ol>@foreach($steps as $step)<li class="is-{{ $step[0] }}"><button type="button" data-node="{{ $step[2] }}" aria-pressed="false">{{ $step[1] }}</button>@isset($step[3])<small>{{ $step[3] }}</small>@endisset</li>@endforeach</ol>
            </div>
        @endforeach
    </div>
    <div class="flow-detail" aria-live="polite"><strong data-node-title>Pilih satu langkah</strong><p data-node-text>Ketuk kotak pada bagan untuk membaca penjelasannya.</p></div>
</section>
