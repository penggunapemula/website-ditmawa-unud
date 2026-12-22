@php $a = $achievement ?? null; @endphp
<form method="POST" enctype="multipart/form-data" action="{{ $a ? route('prestasi.mahasiswa.update', $a) : route('prestasi.mahasiswa.store') }}" class="card card-pad" style="max-width:42rem" id="achievement-form">
    @csrf
    @if ($a) @method('PUT') @endif
    <x-field label="Nama prestasi / lomba" name="title" :value="$a?->title" />
    <x-field label="Penyelenggara" name="organizer" :value="$a?->organizer" />
    <div class="grid gap-4 md:grid-cols-2">
        <x-field label="Tanggal" name="event_date" type="date" :value="$a?->event_date?->format('Y-m-d')" />
        <x-field label="Capaian (mis. Juara 1)" name="rank" :value="$a?->rank" />
        <x-select label="Kategori" name="category_id" :options="$categories->pluck('name', 'id')->all()" :selected="$a?->category_id" />
        <x-select label="Tingkat" name="level_id" :options="$levels->pluck('name', 'id')->all()" :selected="$a?->level_id" />
    </div>
    <x-select label="Dosen verifikator / pembimbing" name="supervisor_id" :options="$lecturers->pluck('name', 'id')->all()" :selected="$a?->supervisor_id" />
    <x-field label="Deskripsi" name="description" type="textarea" :value="$a?->description" />
    <label class="mb-2 flex items-center gap-2 text-sm"><input type="checkbox" id="is-group-toggle" @checked(old('member_ids', $a?->memberUsers->pluck('id')->all()))> Prestasi kelompok</label>
    <div id="member-block" class="hidden">
        <x-select label="Anggota kelompok (tahan Ctrl/Cmd untuk memilih banyak)" name="member_ids" multiple :options="$students->pluck('name', 'id')->all()" :selected="$a?->memberUsers->pluck('id')->all()" />
    </div>
    <x-field label="Sertifikat & dokumen pendukung (PDF/JPG/PNG, maks 5 MB)" name="documents" type="file" />
    @if ($a?->documents->isNotEmpty())<div class="mb-4"><x-document-list :documents="$a->documents" route="prestasi.document.download" /></div>@endif
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('prestasi.mahasiswa.index') }}" class="ml-2 text-sm text-slate-600">Batal</a>
</form>
@push('scripts') @vite(['resources/js/modules/prestasi.js']) @endpush
