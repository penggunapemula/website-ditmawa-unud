@php($u = auth()->user())
<details class="dd">
    <summary class="profile-btn">
        <span class="avatar">{{ $u->initials() }}</span>
        <span class="profile-meta"><strong>{{ \Illuminate\Support\Str::limit($u->name, 22) }}</strong><span>{{ $u->role->label() }}</span></span>
    </summary>
    <div class="dd-panel" style="min-width:15rem">
        <div style="padding:.9rem 1rem"><div style="font-weight:700;font-size:.9rem">{{ $u->name }}</div><div class="muted" style="font-size:.78rem">{{ $u->email }}</div></div>
        <div class="dd-sep"></div>
        @if(Route::has('profile.show'))
            <a href="{{ route('profile.show') }}" class="dd-item"><x-icon name="user" /> Profil saya</a>
        @endif
        @if(Route::has('activity.index'))
            <a href="{{ route('activity.index') }}" class="dd-item"><x-icon name="clock" /> Riwayat aktivitas</a>
        @endif
        <div class="dd-sep"></div>
        @if (config('simak.mode') === 'simak')
            <a href="{{ config('simak.portal_url') }}" class="dd-item"><x-icon name="arrow-right" /> Kembali ke SIMAK-NG</a>
        @else
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="dd-item" style="color:var(--danger)"><x-icon name="logout" /> Keluar</button></form>
        @endif
    </div>
</details>
