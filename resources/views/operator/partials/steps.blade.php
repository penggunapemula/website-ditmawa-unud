@php($blank = ['title' => '', 'shape' => 'step', 'phase' => 'Persiapan', 'lane' => 'mahasiswa', 'text' => '', 'docs' => '', 'due' => '', 'url' => '', 'no' => ''])
<div data-repeater>
    <ol data-sortable-fields>
        @foreach(array_values($steps ?: [$blank]) as $i => $step)
            @include('operator.partials.step', ['i' => $i, 'step' => $step + $blank])
        @endforeach
    </ol>
    <template>@include('operator.partials.step', ['i' => '__i__', 'step' => $blank])</template>
    <button type="button" class="btn btn-ghost" data-repeater-add><x-icon name="plus"/>Tambah langkah</button>
</div>
