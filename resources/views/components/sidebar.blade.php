@php($groups = app(\App\Support\Navigation::class)->for(auth()->user()))
@php($me = auth()->user())
@php($homeRoute = $me->isAdmin() ? 'operator.dashboard' : 'home')
<aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
    <a href="{{ route($homeRoute) }}" class="sidebar-brand">
        <x-brand />
    </a>
    <nav class="sidebar-nav">
        @foreach ($groups as $group)
            <div class="nav-group">
                <div class="nav-label">{{ $group['label'] }}</div>
                @foreach ($group['items'] as $item)
                    @continue(!Route::has($item['route']))
                    @php($active = request()->routeIs(...explode('|', $item['match'])))
                    <a href="{{ route($item['route']) }}" class="nav-link {{ $active ? 'is-active' : '' }}" @if ($active) aria-current="page" @endif title="{{ $item['label'] }}">
                        <x-icon :name="$item['icon']" />
                        <span>{{ $item['label'] }}</span>
                        @isset($item['badge'])<span class="nav-badge">{{ $item['badge'] }}</span>@endisset
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>
    <a href="{{ route('home') }}" class="nav-link" title="Beranda Publik"><x-icon name="home" /><span>Beranda Publik</span></a>
    @if(Route::has('profile.show'))
        <a href="{{ route('profile.show') }}" class="sidebar-user">
            <span class="avatar">{{ $me->initials() }}</span>
            <span class="sidebar-user-meta"><strong>{{ \Illuminate\Support\Str::limit($me->name, 24) }}</strong><span>{{ $me->role->label() }}</span></span>
        </a>
    @endif
</aside>
