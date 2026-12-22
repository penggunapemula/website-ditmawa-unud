<button type="button" class="org-node is-{{ $tone }}" data-name="{{ $n->name }}" data-info="{{ collect([$n->title, $n->description, $n->email, $n->phone])->filter()->implode("\n") }}">
    @if ($n->photo)<img src="{{ asset('storage/'.$n->photo) }}" alt="">@endif
    <strong>{{ $n->name }}</strong><span>{{ $n->title }}</span>
</button>
