@props(['userId', 'type' => 'bimbingan', 'contextType' => null, 'contextId' => null, 'label' => 'Chat'])
<form method="POST" action="{{ route('chat.store') }}" class="inline">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="participant_ids[]" value="{{ $userId }}">
    @if ($contextType)
        <input type="hidden" name="context_type" value="{{ $contextType }}">
        <input type="hidden" name="context_id" value="{{ $contextId }}">
    @endif
    <button class="rounded border border-blue-700 px-3 py-1.5 text-sm text-blue-700 hover:bg-blue-50">💬 {{ $label }}</button>
</form>
