{{-- $type, $indexRoute, $createRoute, $tabs, $status, $rows, $paginator --}}
<div class="op-head"><div><h1>{{ ucfirst($type) }}</h1><p>Cari, terbitkan, ubah, atau hapus {{ $type }} dari satu layar.</p></div><a class="btn btn-primary op-new" href="{{ $createRoute }}">+ Tulis {{ $type }}</a></div>
<nav class="op-tabs" aria-label="Status">@foreach($tabs as $key => [$label, $total])<a href="{{ route($indexRoute, array_filter(['status' => $key])) }}" @class(['is-active' => $status === $key])>{{ $label }} <b>{{ $total }}</b></a>@endforeach</nav>
<form class="op-search" method="GET" action="{{ route($indexRoute) }}" data-no-loading>
    @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
    <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul {{ $type }}, lalu tekan Enter" aria-label="Cari judul">
</form>
<form id="bulk" method="POST" action="{{ route('operator.content.bulk', $type) }}" data-no-loading data-bulk>@csrf</form>
<div class="op-bulk" data-bulk-bar>
    <label><input type="checkbox" data-check-all> Pilih semua</label>
    <span data-bulk-count></span>
    @if($status === 'trash')
        <button form="bulk" name="action" value="restore" class="btn btn-secondary btn-sm" disabled>Pulihkan</button>
    @else
        <button form="bulk" name="action" value="publish" class="btn btn-secondary btn-sm" disabled>Terbitkan</button>
        <button form="bulk" name="action" value="unpublish" class="btn btn-secondary btn-sm" disabled>Jadikan draf</button>
        <button form="bulk" name="action" value="delete" class="btn btn-danger btn-sm" data-ask="Hapus {{ $type }} yang dipilih?" disabled>Hapus</button>
    @endif
</div>
<ul class="op-list">
    @forelse($rows as $row)
        <li>
            <input type="checkbox" form="bulk" name="ids[]" value="{{ $row['id'] }}" aria-label="Pilih {{ $row['title'] }}" data-row>
            @if($row['image'])<img src="{{ asset('storage/'.$row['image']) }}" alt="">@else<span class="op-thumb">{{ mb_substr($row['title'], 0, 1) }}</span>@endif
            <div><strong>{{ $row['title'] }}</strong><small>{{ $row['meta'] }}</small></div>
            <span @class(['pill', 'open' => $row['live']])>{{ $row['state'] }}</span>
            <div class="op-actions">
                @foreach($status === 'trash' ? ['restore' => 'Pulihkan'] : ($row['live'] ? ['unpublish' => 'Tarik'] : ['publish' => 'Terbitkan']) as $action => $label)
                    <form method="POST" action="{{ route('operator.content.bulk', $type) }}" data-no-loading>@csrf<input type="hidden" name="ids[]" value="{{ $row['id'] }}"><button name="action" value="{{ $action }}" class="btn btn-secondary btn-sm">{{ $label }}</button></form>
                @endforeach
                @if($status !== 'trash')
                    <a class="btn btn-secondary btn-sm" href="{{ $row['edit'] }}">Ubah</a>
                    <form method="POST" action="{{ $row['destroy'] }}" data-no-loading>@csrf @method('DELETE')<button class="btn btn-danger btn-sm" data-ask="Hapus “{{ $row['title'] }}”?">Hapus</button></form>
                @endif
            </div>
        </li>
    @empty
        <li class="op-empty">Tidak ada {{ $type }} di sini. <a href="{{ $createRoute }}">Tulis {{ $type }} baru</a></li>
    @endforelse
</ul>
{{ $paginator->links() }}
