@props(['title', 'text' => null])
<div {{ $attributes->merge(['class' => 'empty']) }}>
    <x-orbit/>
    <strong>{{ $title }}</strong>
    @if($text)<p>{{ $text }}</p>@endif
    {{ $slot }}
</div>
