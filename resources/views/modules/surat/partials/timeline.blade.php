@php
    $icons = ['done' => 'check-circle', 'current' => 'clock', 'revision' => 'refresh', 'rejected' => 'x', 'pending' => 'clock'];
@endphp
<ol class="tl">
    @foreach ($timeline as $node)
        <li class="tl-item is-{{ $node['state'] }}">
            <span class="tl-dot"><x-icon :name="$icons[$node['state']]" /></span>
            <div class="tl-body">
                <h4>{{ $node['title'] }}</h4>
                @if ($node['description'])<div class="tl-desc">{{ $node['description'] }}</div>@endif
                @if ($node['at'])<div class="tl-meta">{{ $node['at']->copy()->timezone(config('surat.timezone'))->locale('id')->translatedFormat('j M Y, H:i') }} {{ config('surat.timezone_label') }}@if ($node['by']) · {{ $node['by'] }}@endif</div>@endif
                @if ($node['note'])<div class="tl-note">{{ $node['note'] }}</div>@endif
            </div>
        </li>
    @endforeach
</ol>
