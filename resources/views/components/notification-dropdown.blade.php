@php
    $user = auth()->user();
    $count = $user->unreadNotifications()->count();
    $items = $user->notifications()->latest()->limit(6)->get();
@endphp
<details class="dd">
    <summary class="icon-btn bell" aria-label="Notifikasi">
        <x-icon name="bell" />
        @if ($count)<span class="bell-dot">{{ $count > 9 ? '9+' : $count }}</span>@endif
    </summary>
    <div class="dd-panel" style="width:21rem;max-width:calc(100vw - 2rem)">
        <div class="dd-head"><span>Notifikasi</span>
            @if ($count)
                <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="link" style="background:none;border:0;cursor:pointer;font-size:.78rem">Tandai semua dibaca</button></form>
            @endif
        </div>
        <div class="notif-list">
            @forelse ($items as $n)
                <form method="POST" action="{{ route('notifications.read', $n->id) }}">@csrf
                    <button class="notif-item" @style(['opacity:.6' => $n->read_at])>
                        <strong>{{ $n->data['title'] ?? 'Notifikasi' }}</strong>
                        <span>{{ \Illuminate\Support\Str::limit($n->data['message'] ?? '', 90) }}</span>
                        <span>{{ $n->created_at->diffForHumans() }}</span>
                    </button>
                </form>
            @empty
                <p style="padding:1.4rem 1rem;text-align:center;font-size:.85rem" class="muted">Belum ada notifikasi.</p>
            @endforelse
        </div>
        <div class="dd-sep"></div>
        <a href="{{ route('notifications.index') }}" class="dd-item" style="justify-content:center;font-weight:600">Lihat semua notifikasi</a>
    </div>
</details>
