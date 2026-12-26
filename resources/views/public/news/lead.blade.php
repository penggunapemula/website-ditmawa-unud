<article class="lead-story">
    <a href="{{ route('public.news.show', $item) }}">
        <figure style="view-transition-name:news-{{ $item->id }}">@if($item->featured_image)<img src="{{ Storage::url($item->featured_image) }}" alt="{{ $item->image_caption ?: $item->title }}" width="800" height="500" loading="lazy">@else<x-orbit/>@endif</figure>
        <time>{{ $item->published_at?->translatedFormat('d F Y') }} · {{ $item->category?->name ?? 'Umum' }}</time>
        <h3>{{ $item->title }}</h3>
        <p>{{ $item->excerpt }}</p>
    </a>
</article>
