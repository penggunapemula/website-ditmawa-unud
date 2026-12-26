@php($kids = $all->where('parent_id', $node->id))
<li>
    <div class="org-node">
        <button type="button" class="org-card" data-person="{{ json_encode(['name' => $node->name, 'title' => $node->title, 'desc' => $node->description, 'contact' => trim($node->email.' '.$node->phone), 'photo' => $node->photo ? Storage::url($node->photo) : null]) }}">
            @if($node->photo)<img src="{{ Storage::url($node->photo) }}" alt="" width="56" height="56" loading="lazy">@else<span class="avatar">{{ Str::of($node->name)->substr(0, 1)->upper() }}</span>@endif
            <strong>{{ $node->name }}</strong><small>{{ $node->title }}</small>
        </button>
        @if($kids->isNotEmpty())<button type="button" class="org-toggle" aria-expanded="true" aria-label="Buka atau tutup cabang {{ $node->title }}"><x-icon name="chevron-down"/></button>@endif
    </div>
    @if($kids->isNotEmpty() && $depth < 8)<ul>@foreach($kids as $kid)@include('public.partials.org-node', ['node' => $kid, 'all' => $all, 'depth' => $depth + 1])@endforeach</ul>@endif
</li>
