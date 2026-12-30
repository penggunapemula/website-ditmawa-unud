@extends('layouts.app')
@section('title', $resource->label)
@section('content')
<div class="page-actions">
    <a class="btn btn-primary" href="{{ route('operator.cms.create', $resource->key) }}"><x-icon name="plus"/>Tambah</a>
    @if($resource->import)<a class="btn btn-ghost" href="{{ route('operator.import.form', $resource->key) }}"><x-icon name="upload"/>Impor</a>@endif
</div>
<form class="toolbar">
    <label class="sr-only" for="q">Cari</label><input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Cari {{ Str::lower($resource->label) }}">
    @foreach($resource->filters() as $name => [$label, $options])
        <label class="sr-only" for="f-{{ $name }}">{{ $label }}</label><select id="f-{{ $name }}" name="{{ $name }}"><option value="">{{ $label }}: semua</option>@foreach($options as $v => $l)<option value="{{ $v }}" @selected((string) request($name) === (string) $v)>{{ $l }}</option>@endforeach</select>
    @endforeach
    <button class="btn btn-ghost">Terapkan</button>
</form>
@if($items->isEmpty())
    <x-empty title="Belum ada data" text="Tambahkan data pertama, atau hapus filter yang sedang dipakai."><a class="btn btn-primary" href="{{ route('operator.cms.create', $resource->key) }}">Tambah {{ Str::lower($resource->label) }}</a></x-empty>
@else
<form id="bulk" method="post" action="{{ route('operator.content.bulk', $resource->key) }}" class="bulk" data-confirm="Jalankan aksi pada data terpilih?">@csrf
    <label class="sr-only" for="action">Aksi massal</label><select id="action" name="action" required><option value="">Aksi massal</option>@if($resource->publish)<option value="publish">Terbitkan</option><option value="unpublish">Tarik ke draf atau arsip</option>@endif<option value="delete">Hapus</option></select>
    <button class="btn btn-ghost">Jalankan</button>
</form>
@if($tree) @include('operator.partials.tree') @endif
@if($reorderable)<p class="muted">Seret baris untuk mengubah urutan.</p>@endif
<div class="table-wrap"><table class="table stack">
    <thead><tr><th class="col-pick"><label class="pick"><input type="checkbox" data-check-all aria-label="Pilih semua"></label></th>
        @foreach($columns as $key => $column)<th scope="col">@if(in_array($key, $sortable))<a href="{{ request()->fullUrlWithQuery(['urut' => $key, 'arah' => $sort === $key && $direction === 'asc' ? 'desc' : 'asc']) }}">{{ $column[0] }}@if($sort === $key) {{ $direction === 'asc' ? '↑' : '↓' }}@endif</a>@else{{ $column[0] }}@endif</th>@endforeach
        <th scope="col">Aksi</th></tr></thead>
    <tbody @if($reorderable) data-sortable="{{ route('operator.cms.reorder', $resource->key) }}" @endif>
        @foreach($items as $item)
            <tr data-id="{{ $item->getKey() }}" @class(['is-new' => session('highlight') === $item->getKey()]) @if($reorderable) draggable="true" @endif>
                <td class="col-pick" data-label="Pilih"><label class="pick"><input type="checkbox" name="ids[]" value="{{ $item->getKey() }}" form="bulk" aria-label="Pilih {{ $resource->title($item) }}"></label></td>
                @foreach($columns as $key => $column)
                    @php($value = data_get($item, $key))
                    <td data-label="{{ $column[0] }}">
                        @switch($column[1] ?? 'text')
                            @case('image') @if($value)<img src="{{ Storage::url($value) }}" alt="" width="64" height="48" loading="lazy">@else<x-icon name="image"/>@endif @break
                            @case('bool') <x-badge :tone="$value ? 'success' : 'muted'">{{ $value ? 'Ya' : 'Tidak' }}</x-badge> @break
                            @case('date') {{ $value?->translatedFormat('d M Y') }} @break
                            @case('datetime') {{ $value?->translatedFormat('d M Y H.i') }} @break
                            @case('size') {{ Number::fileSize((int) $value) }} @break
                            @case('badge') <x-badge>{{ $value }}</x-badge> @break
                            @case('status')
                                @php($raw = $value instanceof BackedEnum ? $value->value : $value)
                                <x-badge :tone="in_array($raw, ['published', 'approved']) ? 'success' : ($raw === 'archived' ? 'muted' : 'amber')">{{ ['published' => 'Terbit', 'approved' => 'Terbit', 'draft' => 'Draf', 'archived' => 'Arsip'][$raw] ?? $raw }}</x-badge>
                                @break
                            @case('state') @php($s = $item->state()) <x-badge :tone="['dibuka' => 'success', 'segera' => 'info'][$s] ?? 'muted'">{{ ucfirst($s) }}</x-badge> @break
                            @default {{ Str::limit((string) $value, 70) }}
                        @endswitch
                    </td>
                @endforeach
                <td class="row-actions" data-label="Aksi">
                    <a class="btn btn-ghost" href="{{ route('operator.cms.edit', [$resource->key, $item->getKey()]) }}">Ubah</a>
                    @if($url = $resource->previewUrl($item))<a class="btn btn-ghost" href="{{ $url }}" target="_blank" rel="noopener">{{ $resource->key === 'agenda' ? 'Lihat di kalender' : 'Lihat' }}</a>@endif
                    @if($resource->publish)
                        @php($live = (($state = $item->{$resource->publish[0]}) instanceof BackedEnum ? $state->value : $state) == $resource->publish[1])
                        <form method="post" action="{{ route('operator.content.bulk', $resource->key) }}">@csrf<input type="hidden" name="ids[]" value="{{ $item->getKey() }}"><input type="hidden" name="action" value="{{ $live ? 'unpublish' : 'publish' }}"><button class="btn btn-ghost">{{ $live ? 'Sembunyikan' : 'Terbitkan' }}</button></form>
                    @endif
                    @if($resource->duplicable)<form method="post" action="{{ route('operator.cms.duplicate', [$resource->key, $item->getKey()]) }}">@csrf<button class="btn btn-ghost">Gandakan</button></form>@endif
                    @if($resource->key === 'tautan')<form method="post" action="{{ route('operator.links.test', $item) }}">@csrf<button class="btn btn-ghost">Uji tautan</button></form>@endif
                    @if($resource->key === 'jadwal' && $item->state() === 'dibuka')
                        <form method="post" action="{{ route('operator.schedule.update', $item) }}" data-confirm="Tutup pendaftaran ini sekarang?">@csrf @method('put')
                            @foreach(['name' => $item->name, 'program' => $item->program ?: 'Lainnya', 'year' => $item->year, 'mode' => $item->mode, 'open_at' => min($item->open_at, today()->subDay())->toDateString(), 'close_at' => today()->subDay()->toDateString(), 'registration_url' => $item->registration_url, 'description' => $item->description] as $n => $v)<input type="hidden" name="{{ $n }}" value="{{ $v }}">@endforeach
                            <button class="btn btn-ghost">Tutup</button></form>
                    @endif
                    <form method="post" action="{{ route('operator.cms.destroy', [$resource->key, $item->getKey()]) }}" data-confirm="Hapus “{{ $resource->title($item) }}”?">@csrf @method('delete')<button class="btn btn-danger-ghost">Hapus</button></form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table></div>
{{ $items->links('pagination') }}
@endif
@endsection
