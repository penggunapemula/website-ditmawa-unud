@extends('layouts.app')
@section('title', ($item->exists ? 'Ubah ' : 'Tambah ').$resource->label)
@section('content')
<form method="post" enctype="multipart/form-data" class="form form-grid panel" data-dirty data-busy
      action="{{ $item->exists ? route('operator.cms.update', [$resource->key, $item->getKey()]) : route('operator.cms.store', $resource->key) }}">
    @csrf @if($item->exists) @method('put') @endif
    @foreach($fields as $field)
        @php
            $name = $field->name;
            $raw = $item->{$name} ?? null;
            $raw = $raw instanceof BackedEnum ? $raw->value : $raw;
            $value = old($name, $raw instanceof DateTimeInterface ? $raw->format($field->type === 'date' ? 'Y-m-d' : 'Y-m-d\TH:i') : $raw);
            $required = in_array('required', $field->rules, true);
        @endphp
        <div @class(['field', 'wide' => $field->wide, 'has-error' => $errors->has($name) || $errors->has("$name.*")])>
            @if($field->type === 'checkbox')
                <label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked(old('_token') ? old($name) : ($item->exists ? $raw : str_starts_with($name, 'is_') && ! in_array($name, ['is_featured', 'is_published', 'is_recruiting'])))> {{ $field->label }}</label>
            @else
                <label for="f-{{ $name }}">{{ $field->label }}@if($required)<span aria-hidden="true"> *</span>@endif</label>
                @if($field->type === 'select')
                    <select id="f-{{ $name }}" name="{{ $name }}" @required($required)><option value="">Pilih</option>@foreach($field->options as $v => $l)<option value="{{ $v }}" @selected((string) $value === (string) $v)>{{ $l }}</option>@endforeach</select>
                @elseif(in_array($field->type, ['textarea', 'rich']))
                    <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $field->type === 'rich' ? 14 : 4 }}" @required($required)>{{ $value }}</textarea>
                @elseif($field->type === 'image')
                    <div class="dropzone" data-dropzone>
                        @if($raw)<img src="{{ Storage::url($raw) }}" alt="Gambar saat ini" data-preview>@else<img alt="Pratinjau" data-preview hidden>@endif
                        <input id="f-{{ $name }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" data-max="{{ \App\Support\UploadLimit::bytes(4194304) }}">
                        <small>Seret gambar ke sini atau pilih berkas. JPG, PNG, atau WebP, maksimal {{ \App\Support\UploadLimit::label(4194304) }}.</small>
                    </div>
                    @if($library->isNotEmpty())<label for="f-{{ $name }}-lib">Atau pakai dari Pustaka Media</label><select id="f-{{ $name }}-lib" name="{{ $name }}_library"><option value="">Tidak dipakai</option>@foreach($library as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach</select>@endif
                @elseif($field->type === 'images')
                    <div class="dropzone" data-dropzone><input id="f-{{ $name }}" type="file" name="{{ $name }}[]" multiple accept="image/jpeg,image/png,image/webp" data-max="{{ \App\Support\UploadLimit::bytes(4194304) }}"><small>Seret banyak foto ke sini.</small></div>
                    @if($item->exists && $item->images->isNotEmpty())
                        <ul class="photo-edit" data-sortable-fields>@foreach($item->images as $p)<li draggable="true"><img src="{{ Storage::url($p->image_path) }}" alt="" width="96" height="72"><input name="foto[{{ $p->id }}][caption]" value="{{ $p->caption }}" placeholder="Keterangan" aria-label="Keterangan foto"><input type="hidden" name="foto[{{ $p->id }}][sort_order]" value="{{ $p->sort_order }}" data-order><label class="check"><input type="checkbox" name="foto[{{ $p->id }}][hapus]" value="1"> Hapus</label></li>@endforeach</ul>
                    @endif
                @elseif($field->type === 'file')
                    <input id="f-{{ $name }}" type="file" name="{{ $name }}" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" @required($required) data-max="{{ \App\Support\UploadLimit::bytes(10485760) }}" data-file-preview>
                    <small>PDF, Word, Excel, atau PowerPoint, maksimal {{ \App\Support\UploadLimit::label(10485760) }}.</small>
                    @if($item->exists && ($item->original_filename ?? $raw))<small>Berkas saat ini: {{ $item->original_filename ?? basename($raw) }}@if($resource->key === 'dokumen') · <a href="{{ route('operator.documents.file', $item) }}" target="_blank" rel="noopener">Lihat berkas</a>@endif</small>@endif
                @elseif($field->type === 'steps')
                    @include('operator.partials.steps', ['steps' => old($name, $item->steps ?? [])])
                @else
                    <input id="f-{{ $name }}" name="{{ $name }}" type="{{ ['datetime' => 'datetime-local', 'date' => 'date', 'number' => 'number', 'url' => 'url', 'email' => 'email'][$field->type] ?? 'text' }}" value="{{ $value }}" @required($required)>
                @endif
            @endif
            @if($field->help)<small>{{ $field->help }}</small>@endif
            @error($name)<p class="field-error">{{ $message }}</p>@enderror
            @error("$name.*")<p class="field-error">{{ $message }}</p>@enderror
        </div>
    @endforeach
    @if($resource->key === 'banner') @include('operator.partials.banner-preview') @endif
    <div class="form-actions wide">
        <button class="btn btn-primary">Simpan</button>
        <button class="btn btn-ghost" formaction="{{ route('operator.cms.preview', array_filter(['section' => $resource->key, 'id' => $item->getKey()])) }}" formtarget="_blank" formnovalidate data-preview-button>Pratinjau</button>
        <a class="btn btn-ghost" href="{{ \App\Support\Navigation::url($resource->key) }}">Batal</a>
    </div>
</form>
@endsection
