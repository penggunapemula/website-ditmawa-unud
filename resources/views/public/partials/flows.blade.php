<section class="flows" aria-labelledby="flows-title">
    <h2 id="flows-title">Alur Pendaftaran</h2>
    @foreach(['Prestasi' => ['Unggah bukti prestasi', 'Verifikasi dosen pembimbing', 'Verifikasi admin', 'Tampil di galeri'], 'PKM' => ['Bentuk tim', 'Pilih dosen pembimbing', 'Ajukan proposal', 'Bimbingan dan logbook']] as $title => $steps)
        <h3>{{ $title }}</h3>
        <ol>@foreach($steps as $step)<li>{{ $step }}</li>@endforeach</ol>
    @endforeach
</section>
