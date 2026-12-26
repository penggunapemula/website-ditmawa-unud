<!DOCTYPE html>
<html lang="id">
<head>@include('layouts.head', ['site' => app(\App\Support\Settings::class)])<meta name="robots" content="noindex"></head>
<body class="public"><main class="article wrap-narrow">
    <p class="note note-warn">Pratinjau {{ $resource->label }}. Belum disimpan.</p>
    @foreach($rows as $label => $value)
        @if($loop->first)<h1>{{ $value }}</h1>@else<h2>{{ $label }}</h2><div class="prose">{!! nl2br(e($value)) !!}</div>@endif
    @endforeach
</main></body>
</html>
