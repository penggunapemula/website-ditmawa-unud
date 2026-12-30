@extends('layouts.app')
@section('title', $group === 'profile' ? 'Profil Direktorat' : 'Pengaturan')
@section('content')
<form method="post" action="{{ route('operator.settings.update') }}" enctype="multipart/form-data" class="form panel" data-dirty data-busy data-tabs>
    @csrf @method('put')
    <input type="hidden" name="group" value="{{ $group }}">
    <div class="segmented" role="tablist" data-segmented>@foreach($tabs as $key => [$title])<button type="button" role="tab" aria-controls="tab-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $title }}</button>@endforeach</div>
    @foreach($tabs as $key => [$title, $fields])
        <fieldset id="tab-{{ $key }}" role="tabpanel" @if(! $loop->first) hidden @endif><legend class="sr-only">{{ $title }}</legend>
            @if($key === 'asisten')
                <p class="note">{{ \App\Support\Assistant\Assistant::configured() ? 'Kunci AI terpasang. Uji sambungan dengan perintah: php artisan ai:cek' : 'Kunci AI belum dipasang: chat menjawab dari data website saja. Isi GEMINI_API_KEY di .env (lihat README).' }}@if($aiError = cache('ai-error')) <br>Kendala terakhir: {{ $aiError }}@endif</p>
                <p class="muted">Asisten sudah membaca layanan, beasiswa, ormawa, alur, agenda, pengumuman, berita, dokumen, dan tanya jawab yang terbit. Tulis di sini hal lain yang perlu ia ketahui. Jangan masukkan data pribadi.</p>
            @endif
            @foreach($fields as $name => [$label, $type])
                <label for="s-{{ $name }}">{{ $label }}</label>
                @if($type === 'textarea')<textarea id="s-{{ $name }}" name="{{ $name }}" rows="5">{{ old($name, $values[$name] ?? '') }}</textarea>
                @elseif($type === 'image')<input id="s-{{ $name }}" type="file" name="{{ $name }}" accept="image/png,image/jpeg,image/webp" data-max="2097152">
                @else<input id="s-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $values[$name] ?? '') }}">@endif
                @error($name)<p class="field-error">{{ $message }}</p>@enderror
            @endforeach
        </fieldset>
    @endforeach
    <div class="form-actions"><button class="btn btn-primary">Simpan</button><button type="button" class="btn btn-ghost" data-settings-preview>Pratinjau sebelum simpan</button></div>
</form>
<dialog class="modal wide" id="settings-preview" aria-label="Pratinjau pengaturan"><h2>Pratinjau</h2><dl class="facts" data-preview-list></dl><div class="actions"><button type="button" class="btn btn-ghost" data-close>Kembali menyunting</button></div></dialog>
@endsection
