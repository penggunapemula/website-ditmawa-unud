@props(['headers', 'filter' => true])
<div class="table-wrap" @if ($filter) data-filterable @endif>
    <table class="table">
        <thead><tr>@foreach ($headers as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
        <tbody>{{ $slot }}</tbody>
    </table>
</div>
