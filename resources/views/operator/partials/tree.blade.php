<section class="panel tree-panel" aria-labelledby="tree-title">
    <h2 id="tree-title">Susunan {{ Str::lower($resource->label) }}</h2>
    <p class="muted">Seret butir ke atas atau bawah butir lain untuk mengubah urutan, atau ke tengahnya untuk menjadikannya bawahan. Dengan papan ketik: Alt + panah atas atau bawah untuk urutan, Alt + panah kanan atau kiri untuk tingkat.</p>
    <ul class="tree" data-tree="{{ route('operator.cms.arrange', $resource->key) }}" data-depth="{{ $resource->treeDepth }}">
        @include('operator.partials.tree-items', ['parent' => null])
    </ul>
</section>
