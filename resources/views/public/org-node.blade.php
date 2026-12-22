<<<<<<< HEAD
<button type="button" class="org-node is-{{ $tone }}" data-name="{{ $n->name }}" data-info="{{ collect([$n->title, $n->description, $n->email, $n->phone])->filter()->implode("\n") }}">
    @if ($n->photo)<img src="{{ asset('storage/'.$n->photo) }}" alt="">@endif
    <strong>{{ $n->name }}</strong><span>{{ $n->title }}</span>
</button>
=======
@php($children = $tree->where('parent_id', $n->id))
<li>
    <button type="button" class="org-node tone-{{ min($depth, 3) }}" data-name="{{ $n->name }}" data-info="{{ collect([$n->title, $n->description, $n->email, $n->phone])->filter()->implode("\n") }}">
        <i class="org-face">@if ($n->photo)<img src="{{ asset('storage/'.$n->photo) }}" alt="">@else<svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="24" r="12" fill="#f4c29b"/><path d="M20 23c0-18 24-18 24 0-6 0-10-3-12-6-2 4-6 6-12 6Z" fill="#25304f"/><path d="M8 64c0-35 48-35 48 0Z" fill="#25304f"/><path d="m27 39 5 6 5-6-1 25h-8Z" fill="#fff"/></svg>@endif</i>
        <span class="org-card"><strong>{{ $n->name }}</strong><small>{{ $n->title }}</small></span>
    </button>
    @if ($children->isNotEmpty())
        <ul @class(['is-stack' => $depth >= 1 && $children->every(fn ($c) => $tree->where('parent_id', $c->id)->isEmpty())])>@foreach ($children as $child)@include('public.org-node', ['n' => $child, 'depth' => $depth + 1])@endforeach</ul>
    @endif
</li>
>>>>>>> main
