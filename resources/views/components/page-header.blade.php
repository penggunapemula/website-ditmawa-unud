@props(['title', 'desc' => null, 'description' => null, 'actions' => []])
<div class="page-head">
    <div><h1 class="page-title">{{ $title }}</h1>@if ($desc ?? $description)<p class="page-desc">{{ $desc ?? $description }}</p>@endif</div>
    @if ($actions || trim((string) $slot) !== '')<div class="page-actions">{{ $slot }}@foreach ($actions as $a)<a class="btn btn-primary" href="{{ $a['route'] }}">{{ $a['label'] }}</a>@endforeach</div>@endif
</div>
