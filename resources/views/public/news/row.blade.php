<a class="news-row" href="{{ route('public.news.show', $item) }}">
    @if($item->thumbnail)<img src="{{ Storage::url($item->thumbnail) }}" @if($set = \App\Support\Img::srcset($item->thumbnail)) srcset="{{ $set }}" sizes="120px" @endif alt="" width="120" height="90" loading="lazy">@endif
    <span><time>{{ $item->published_at?->translatedFormat('d M Y') }}</time><strong>{{ $item->title }}</strong></span>
</a>
