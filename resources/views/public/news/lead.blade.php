<article class="lead-story">
    <a href="{{ route('public.news.show', $item) }}">
        <figure style="view-transition-name:news-{{ $item->id }}">@if($item->featured_image)<img src="{{ Storage::url($item->featured_image) }}" @if($set = \App\Support\Img::srcset($item->featured_image)) srcset="{{ $set }}" sizes="(min-width: 900px) 700px, 100vw" @endif alt="{{ $item->image_caption ?: $item->title }}" width="800" height="500" loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" @if($eager ?? false) fetchpriority="high" @endif>@else<x-orbit/>@endif</figure>
        <time>{{ $item->published_at?->translatedFormat('d F Y') }} · {{ $item->category?->name ?? 'Umum' }}</time>
        <{{ $level ?? 'h3' }}>{{ $item->title }}</{{ $level ?? 'h3' }}>
        <p>{{ $item->excerpt }}</p>
    </a>
</article>
