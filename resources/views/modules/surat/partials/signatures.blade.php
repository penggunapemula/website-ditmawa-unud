@foreach ($submission->signatures as $sig)
    <div @class(['sig-badge', 'is-revoked' => ! $sig->isActive()])>
        <x-icon :name="$sig->isActive() ? 'badge-check' : 'x'" />
        <div><strong>{{ $sig->signer_name }}</strong><br><span class="muted">{{ $sig->signer_position }} · {{ $sig->signed_at->copy()->timezone(config('surat.timezone'))->format('d/m/Y H:i') }} {{ config('surat.timezone_label') }}@if (! $sig->isActive()) · dicabut: {{ $sig->revoked_reason }}@endif</span></div>
    </div>
@endforeach
