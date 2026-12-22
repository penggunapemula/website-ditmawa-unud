@props(['documents', 'route'])
<ul class="space-y-1 text-sm">
    @forelse ($documents as $doc)
        <li><a class="text-blue-700 hover:underline" href="{{ route($route, $doc) }}">📎 {{ $doc->original_name }}</a>
            <span class="text-xs text-slate-500">({{ number_format($doc->file_size / 1024, 0) }} KB)</span></li>
    @empty
        <li class="text-slate-500">Belum ada dokumen.</li>
    @endforelse
</ul>
