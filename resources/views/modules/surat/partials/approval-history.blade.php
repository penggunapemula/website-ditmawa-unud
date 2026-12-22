@if ($submission->histories->isEmpty())
    <p class="muted" style="padding:1.2rem 1.4rem;font-size:.85rem">Belum ada riwayat.</p>
@else
    <ul class="history">
        @foreach ($submission->histories as $h)
            <li>
                <div class="h-title">{{ $h->title }}</div>
                <div class="h-meta">{{ $h->created_at->copy()->timezone(config('surat.timezone'))->locale('id')->translatedFormat('j M Y, H:i') }} · {{ $h->changedBy?->name ?? 'Sistem' }}@if ($h->from_status) · {{ $h->from_status->label() }} → {{ $h->to_status->label() }}@endif</div>
                @if ($h->note)<div class="h-note">{{ $h->note }}</div>@endif
            </li>
        @endforeach
    </ul>
@endif
