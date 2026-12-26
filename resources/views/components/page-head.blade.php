@props(['title', 'lead' => null])
<header {{ $attributes->merge(['class' => 'page-head']) }}>
    <x-orbit/>
    <div class="wrap">
        <h1>{{ $title }}</h1>
        @if($lead)<p>{{ $lead }}</p>@endif
        {{ $slot }}
    </div>
</header>
