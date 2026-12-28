<nav class="about-nav wrap" aria-label="Tentang Direktorat">
    @foreach(['directorate.profile' => 'Profil', 'directorate.organization' => 'Organisasi'] as $r => $label)
        <a href="{{ route($r) }}" @if(request()->routeIs($r)) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
