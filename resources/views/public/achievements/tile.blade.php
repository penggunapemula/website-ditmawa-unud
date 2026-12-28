<a class="tile" href="{{ route('prestasi.public.show', $item) }}" style="view-transition-name:prestasi-{{ $item->id }}">
    @if($item->photo)<img src="{{ Storage::url($item->photo) }}" alt="" loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" width="400" height="300">@else<x-orbit/>@endif
    <span><small>{{ $item->level?->name }} · {{ $item->event_date->year }}</small><strong>{{ $item->title }}</strong><em>{{ $item->participant_name }}{{ $item->faculty ? ' · '.$item->faculty : '' }}</em></span>
</a>
