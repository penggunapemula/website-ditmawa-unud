@props(['title' => 'Keterangan', 'open' => false])
{{-- Panel lipat berkepala abu-abu ala SIMAK-NG untuk penjelasan status/aturan. --}}
<details class="info-panel" @if ($open) open @endif>
    <summary><x-icon name="alert" /> <span>{{ $title }}</span><b class="plus" aria-hidden="true">+</b></summary>
    <div class="info-panel-body">{{ $slot }}</div>
</details>
