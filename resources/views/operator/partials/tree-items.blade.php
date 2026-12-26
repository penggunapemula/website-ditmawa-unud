@php($ids = $tree->modelKeys())
@foreach($tree->filter(fn ($row) => $parent === null ? ! in_array($row->parent_id, $ids) : $row->parent_id === $parent) as $node)
    <li data-id="{{ $node->id }}">
        <div class="tree-row" draggable="true" tabindex="0"><x-icon name="grip"/><span>{{ $resource->title($node) }}</span></div>
        <ul>@include('operator.partials.tree-items', ['parent' => $node->id])</ul>
    </li>
@endforeach
