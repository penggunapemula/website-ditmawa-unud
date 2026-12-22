<section class="portals" aria-labelledby="portals-title">
    <h2 id="portals-title">Portal terkait</h2>
    <div class="portal-grid">
        @foreach(config('portals') as $portal)
            <a class="quick-access-card" href="{{ $portal['url'] }}" target="_blank" rel="noopener noreferrer">
                <strong>{{ $portal['name'] }}</strong>
                <span>{{ $portal['desc'] }}</span>
            </a>
        @endforeach
    </div>
</section>
