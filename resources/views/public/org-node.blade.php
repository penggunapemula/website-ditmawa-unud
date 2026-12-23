@php($children = $tree->where('parent_id', $n->id))
<li>
    <button type="button" class="org-node tone-{{ min($depth, 3) }}" data-name="{{ $n->name }}" data-info="{{ collect([$n->title, $n->description, $n->email, $n->phone])->filter()->implode("\n") }}">
        <i class="org-face">@if ($n->photo)<img src="{{ asset('storage/'.$n->photo) }}" alt="">@else
@include('public.partials.avatar', ['v' => $n->avatar ?? $n->id % 6])
@endif</i>
        <span class="org-card"><strong>{{ $n->name }}</strong><small>{{ $n->title }}</small></span>
    </button>
    @if ($children->isNotEmpty())
        <button type="button" class="org-toggle" data-org-toggle aria-expanded="true">Sembunyikan tim</button>
        <ul @class(['is-stack' => $depth >= 1 && $children->count() > 2 && $children->every(fn ($c) => $tree->where('parent_id', $c->id)->isEmpty())])>@foreach ($children as $child)@include('public.org-node', ['n' => $child, 'depth' => $depth + 1])@endforeach</ul>
    @endif
</li>
