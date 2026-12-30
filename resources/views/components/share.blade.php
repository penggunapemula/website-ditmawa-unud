@props(['url', 'title'])
<div class="share">
    <button type="button" class="btn btn-ghost" data-share="{{ $url }}" data-share-title="{{ $title }}" hidden><x-icon name="share"/>Bagikan</button>
    <a class="btn btn-ghost" href="https://wa.me/?text={{ rawurlencode($title.' '.$url) }}" target="_blank" rel="noopener"><x-icon name="share"/>Bagikan ke WhatsApp</a>
    <button type="button" class="btn btn-ghost" data-copy="{{ $url }}"><x-icon name="copy"/>Salin tautan</button>
</div>
