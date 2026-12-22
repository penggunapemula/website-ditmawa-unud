@php($primary = app(\App\Support\Navigation::class)->primary(auth()->user()))
<nav class="bottom-nav" aria-label="Menu cepat">
    @foreach ($primary as $item)
        @php($active = request()->routeIs(...explode('|', $item['match'])))
        <a href="{{ route($item['route']) }}" @class(['bn-item', 'is-active' => $active]) @if ($active) aria-current="page" @endif>
            <x-icon :name="$item['icon']" />
            <span>{{ $item['short'] ?? $item['label'] }}</span>
            @isset($item['badge'])<i class="bn-badge">{{ $item['badge'] }}</i>@endisset
        </a>
    @endforeach
    <button type="button" class="bn-item" data-nav-toggle aria-label="Buka semua menu"><x-icon name="menu" /><span>Menu</span></button>
</nav>
