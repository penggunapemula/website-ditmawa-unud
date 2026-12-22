@props(['items'])
<nav class="crumbs" aria-label="Breadcrumb">
    @foreach ($items as $label => $url)
        @php([$label, $url] = is_array($url) ? [$url['label'], $url['route'] ?? null] : [$label, $url])
        @if ($url)<a href="{{ $url }}">{{ $label }}</a><span class="sep">/</span>
        @else<span class="here">{{ $label }}</span>@endif
    @endforeach
</nav>
