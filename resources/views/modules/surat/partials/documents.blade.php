@php($docs = $submission->documents->where('revision_no', $submission->revision_no))
@if ($docs->isEmpty())
    <p class="muted" style="padding:1.2rem 1.4rem;font-size:.85rem">Tidak ada dokumen unggahan.</p>
@else
    <ul class="doc-list">
        @foreach ($docs as $d)
            <li><span class="doc-ico"><x-icon name="paperclip" /></span>
                <span class="doc-name"><strong>{{ $d->original_name }}</strong><span>{{ collect($submission->letterType->requiredDocuments())->firstWhere('key', $d->requirement_key)['label'] ?? 'Dokumen' }} · {{ number_format($d->file_size / 1024, 0) }} KB</span></span>
                <a href="{{ route('surat.document.download', $d) }}" class="btn btn-secondary btn-sm"><x-icon name="download" /> Unduh</a></li>
        @endforeach
    </ul>
@endif
