@props(['id', 'title', 'url', 'type', 'date' => null])
<button type="button" class="btn btn-ghost" data-save="{{ json_encode(compact('id', 'title', 'url', 'type', 'date')) }}" aria-pressed="false"><x-icon name="bookmark"/><span data-save-label>Simpan</span></button>
