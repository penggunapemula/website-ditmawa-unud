<li class="step-edit" draggable="true">
    <x-icon name="drag"/>
    <label>Judul<input name="steps[{{ $i }}][title]" value="{{ $step['title'] }}" maxlength="120"></label>
    <label>Bentuk<select name="steps[{{ $i }}][shape]">@foreach(['start' => 'Mulai', 'step' => 'Proses', 'ask' => 'Keputusan', 'end' => 'Selesai'] as $k => $l)<option value="{{ $k }}" @selected($step['shape'] === $k)>{{ $l }}</option>@endforeach</select></label>
    <label>Fase<select name="steps[{{ $i }}][phase]">@foreach(['Persiapan', 'Pendaftaran', 'Verifikasi', 'Pengumuman'] as $l)<option @selected($step['phase'] === $l)>{{ $l }}</option>@endforeach</select></label>
    <label>Tugas<select name="steps[{{ $i }}][lane]">@foreach(['mahasiswa' => 'Mahasiswa', 'direktorat' => 'Direktorat'] as $k => $l)<option value="{{ $k }}" @selected($step['lane'] === $k)>{{ $l }}</option>@endforeach</select></label>
    <label class="wide">Penjelasan<textarea name="steps[{{ $i }}][text]" rows="2">{{ $step['text'] }}</textarea></label>
    <label>Dokumen<input name="steps[{{ $i }}][docs]" value="{{ $step['docs'] }}"></label>
    <label>Tenggat<input name="steps[{{ $i }}][due]" value="{{ $step['due'] }}"></label>
    <label>Tautan<input type="url" name="steps[{{ $i }}][url]" value="{{ $step['url'] }}"></label>
    <label>Jika jawaban Tidak<input name="steps[{{ $i }}][no]" value="{{ $step['no'] }}"></label>
    <button type="button" class="btn btn-danger-ghost" data-repeater-remove>Hapus langkah</button>
</li>
