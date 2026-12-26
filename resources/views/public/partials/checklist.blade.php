<div class="checklist" data-checklist="{{ $key }}">
    <p class="muted"><span data-check-count>0</span> dari {{ count($items) }} siap. Centang hanya tersimpan di perangkat ini.</p>
    @foreach($items as $i => $text)
        <label><input type="checkbox" value="{{ md5($text) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path pathLength="1" d="m5 12 5 5L19 7"/></svg><span>{{ $text }}</span></label>
    @endforeach
</div>
