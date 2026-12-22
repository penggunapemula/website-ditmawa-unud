@props(['icon' => 'inbox', 'title', 'text' => null])
<div class="empty">
    <span class="empty-icon"><x-icon :name="$icon" /></span>
    <div class="empty-title">{{ $title }}</div>
    @if ($text)<div class="empty-text">{{ $text }}</div>@endif
    {{ $slot }}
</div>
