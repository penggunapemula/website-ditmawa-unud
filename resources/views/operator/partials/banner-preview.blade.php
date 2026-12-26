<div class="banner-previews wide" data-banner-preview>
    @foreach(['desktop' => 'Pratinjau desktop', 'phone' => 'Pratinjau ponsel'] as $size => $caption)
        <figure class="{{ $size }}">
            <figcaption>{{ $caption }}</figcaption>
            <div @class(['banner', 'has-image' => $item->image])>
                <img @if($item->image) src="{{ Storage::url($item->image) }}" @else hidden @endif alt="" width="1200" height="400">
                <div><h2 data-bind="title">{{ old('title', $item->title) }}</h2><p data-bind="subtitle">{{ old('subtitle', $item->subtitle) }}</p><span class="btn btn-amber" data-bind="button_text" @if(! old('button_url', $item->button_url)) hidden @endif>{{ old('button_text', $item->button_text) ?: 'Buka informasi' }}</span></div>
            </div>
        </figure>
    @endforeach
</div>
