    @php($exists = Storage::disk('public')->exists($d->file_path))
    <li><x-icon name="file-text"/><div><{{ $level }}>{{ $d->title }}</{{ $level }}><p>{{ $d->description }}</p><small>{{ $d->category }} · {{ strtoupper(pathinfo($d->original_filename, PATHINFO_EXTENSION)) }} · {{ Number::fileSize($d->file_size) }} · {{ $d->published_at?->translatedFormat('d M Y') }} · {{ $d->download_count }} unduhan</small></div>
        @if($exists)
            <div class="actions">@if($d->mime_type === 'application/pdf')<a class="btn btn-ghost" href="{{ route('public.documents.download', [$d, 'lihat' => 1]) }}" target="_blank" rel="noopener" data-doc-preview="{{ $d->title }}">Pratinjau</a>@endif<a class="btn btn-primary" href="{{ route('public.documents.download', $d) }}"><x-icon name="download"/>Unduh</a></div>
        @else<x-badge tone="danger">Berkas tidak tersedia</x-badge>@endif
    </li>
