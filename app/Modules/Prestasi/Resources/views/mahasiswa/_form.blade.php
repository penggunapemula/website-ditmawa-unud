@php $a = $achievement ?? null; @endphp
<x-page-header :title="$a ? 'Ubah Prestasi' : 'Ajukan Prestasi'" desc="Lengkapi data prestasi dan unggah bukti. Dosen pembimbing dan admin akan memverifikasinya sebelum tampil di galeri." />
<div class="form-layout">
<form method="POST" enctype="multipart/form-data" action="{{ $a ? route('prestasi.mahasiswa.update', $a) : route('prestasi.mahasiswa.store') }}" class="card" id="achievement-form">
    @csrf
    @if ($a) @method('PUT') @endif
    <section class="form-section">
    <div class="section-title"><span class="n">1</span> Data prestasi</div>
    <x-field label="Nama prestasi / lomba" name="title" :value="$a?->title" />
    <x-field label="Penyelenggara" name="organizer" :value="$a?->organizer" />
    <div class="form-grid">
        <x-field label="Tanggal" name="event_date" type="date" :value="$a?->event_date?->format('Y-m-d')" />
        <x-field label="Capaian (mis. Juara 1)" name="rank" :value="$a?->rank" />
        <x-select label="Kategori" name="category_id" :options="$categories->pluck('name', 'id')->all()" :selected="$a?->category_id" />
        <x-select label="Tingkat" name="level_id" :options="$levels->pluck('name', 'id')->all()" :selected="$a?->level_id" />
    </div>
    <x-select label="Dosen verifikator / pembimbing" name="supervisor_id" :options="$lecturers->pluck('name', 'id')->all()" :selected="$a?->supervisor_id" />
    <x-field label="Deskripsi" name="description" type="textarea" :value="$a?->description" />
    <label class="check" style="margin-bottom:1rem"><input type="checkbox" id="is-group-toggle" @checked(old('member_ids', $a?->memberUsers->pluck('id')->all()))> Prestasi kelompok</label>
    <div id="member-block" class="hidden">
        <x-select label="Anggota kelompok (tahan Ctrl/Cmd untuk memilih banyak)" name="member_ids" multiple :options="$students->pluck('name', 'id')->all()" :selected="$a?->memberUsers->pluck('id')->all()" />
    </div>
    </section>
    <section class="form-section">
    <div class="section-title"><span class="n">2</span> Bukti pendukung</div>
    <x-field label="Sertifikat & dokumen pendukung (PDF/JPG/PNG, maks 5 MB)" name="documents" type="file" />
    @if ($a?->documents->isNotEmpty())<div class="mb-4"><x-document-list :documents="$a->documents" route="prestasi.document.download" /></div>@endif
    </section>
    <div class="form-actions"><a href="{{ route('prestasi.mahasiswa.index') }}" class="btn btn-ghost">Batal</a><button class="btn btn-primary">Simpan</button></div>
</form>
<aside class="card card-pad side-card">
    <div class="card-title" style="margin-bottom:.8rem">Alur verifikasi</div>
    <ol class="steps-mini"><li><span>1</span> Anda mengajukan prestasi</li><li><span>2</span> Dosen pembimbing memverifikasi</li><li><span>3</span> Admin memeriksa &amp; menyetujui</li><li><span>4</span> Dipublikasikan di galeri</li></ol>
    <div class="card-title" style="margin:1.2rem 0 .6rem">Dokumen yang diterima</div>
    <ul class="req-list"><li>Sertifikat / piagam (PDF, JPG, PNG)</li><li>Maksimal 5 MB per berkas</li><li>Foto kegiatan atau surat tugas bila ada</li></ul>
</aside>
</div>
@push('scripts') @vite(['app/Modules/Prestasi/Resources/js/prestasi.js']) @endpush
