@props(['flows', 'active' => null])
@php
    $active = $flows->firstWhere('program', $active)?->program ?? $flows->first()?->program;
@endphp
<div class="journey" data-journey>
    <div class="segmented" role="tablist" aria-label="Pilih program" data-segmented>
        @foreach($flows as $flow)
            <button type="button" role="tab" id="tab-{{ $flow->id }}" aria-controls="flow-{{ $flow->id }}" aria-selected="{{ $flow->program === $active ? 'true' : 'false' }}">{{ $flow->program }}</button>
        @endforeach
    </div>
    @foreach($flows as $flow)
        <section class="flow" id="flow-{{ $flow->id }}" role="tabpanel" aria-labelledby="tab-{{ $flow->id }}" data-flow @if($flow->program !== $active) hidden @endif>
            <div class="flow-track" data-flow-track style="--steps:{{ count($flow->steps) }}"><div class="flow-pin">
            <header class="flow-head">
                <h3>{{ $flow->title }}</h3>
                @if($flow->is_sample)<x-sample/>@endif
                <div class="flow-controls glass">
                    <button type="button" data-flow-prev aria-label="Langkah sebelumnya"><x-icon name="chevron-left"/></button>
                    <button type="button" data-flow-play aria-label="Putar atau jeda"><x-icon name="play" class="is-play"/><x-icon name="pause" class="is-pause"/></button>
                    <button type="button" data-flow-next aria-label="Langkah berikutnya"><x-icon name="chevron-right"/></button>
                    <button type="button" data-flow-reset aria-label="Ulangi dari awal"><x-icon name="refresh"/></button>
                    <label class="sr-only" for="speed-{{ $flow->id }}">Kecepatan</label>
                    <select id="speed-{{ $flow->id }}" data-flow-speed><option value="2600">Lambat</option><option value="1600" selected>Sedang</option><option value="900">Cepat</option></select>
                </div>
            </header>
            <div class="flow-progress" role="progressbar" aria-label="Kemajuan" aria-valuemin="1" aria-valuemax="{{ count($flow->steps) }}" aria-valuenow="1" data-flow-bar><b></b></div>
            <div class="flow-stage">
                <div class="flow-map" tabindex="-1">
                    <div class="flow-canvas">
                    <svg class="flow-lines" aria-hidden="true"><path class="flow-base"/><path class="flow-done"/><path class="flow-back"/><circle class="flow-dot" r="8"/></svg>
                    <div class="flow-lanes" aria-hidden="true"><span>Tugas mahasiswa</span><span>Tugas Direktorat</span></div>
                    <ol>
                        @foreach($flow->steps as $i => $step)
                            <li class="node node-{{ $step['shape'] }} lane-{{ $step['lane'] }}" style="--row:{{ $i + 1 }}">
                                <button type="button" data-node="{{ $i }}">
                                    <small>{{ $step['phase'] }} · {{ $step['lane'] === 'direktorat' ? 'Direktorat' : 'Mahasiswa' }}</small>
                                    <span>{{ $step['title'] }}</span>
                                    <svg class="tick" viewBox="0 0 24 24" aria-hidden="true"><path pathLength="1" d="m5 12 5 5L19 7"/></svg>
                                </button>
                                @if($step['shape'] === 'ask')
                                    <div class="ask-choice"><button type="button" data-answer="yes">Ya</button><button type="button" data-answer="no">Tidak</button></div>
                                    <p class="ask-no" hidden>{{ $step['no'] ?: 'Kembali ke tahap perbaikan' }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                    </div>
                </div>
                <aside class="flow-panel glass" aria-live="polite">
                    @foreach($flow->steps as $i => $step)
                        <article data-panel="{{ $i }}" @if($i) hidden @endif>
                            <p class="muted">Langkah {{ $i + 1 }} dari {{ count($flow->steps) }}</p>
                            <h4>{{ $step['title'] }}</h4>
                            <p>{{ $step['text'] }}</p>
                            @if($step['docs'])<p><b>Dokumen:</b> {{ $step['docs'] }}</p>@endif
                            @if($step['due'])<p><b>Tenggat:</b> {{ $step['due'] }}</p>@endif
                            @if($step['url'])<a href="{{ $step['url'] }}" target="_blank" rel="noopener">Buka tautan terkait</a>@endif
                        </article>
                    @endforeach
                </aside>
            </div>
            </div></div>
            <div class="flow-finish" hidden>
                <x-orbit/>
                <h4>Alur selesai</h4>
                <p>Berkas yang perlu disiapkan: {{ collect($flow->steps)->pluck('docs')->filter()->unique()->join(', ') ?: 'ikuti pedoman program' }}.</p>
                @if($flow->register_url)<a class="btn btn-primary" href="{{ $flow->register_url }}" target="_blank" rel="noopener">Daftar {{ $flow->program }}</a>
                @else<a class="btn btn-primary" href="{{ route('public.systems') }}">Buka sistem pendaftaran</a>@endif
            </div>
        </section>
    @endforeach
</div>
