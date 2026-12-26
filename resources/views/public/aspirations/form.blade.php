<form method="post" action="{{ route('aspirations.store') }}" enctype="multipart/form-data" class="form" data-busy data-live-validate>
    @csrf
    <label for="category">Kategori</label>
    <select id="category" name="category" required>@foreach(\App\Models\Aspiration::CATEGORIES as $c)<option @selected(old('category') === $c)>{{ $c }}</option>@endforeach</select>
    <label for="body">Isi pesan</label>
    <textarea id="body" name="body" rows="5" minlength="10" maxlength="5000" required aria-describedby="body-help">{{ old('body') }}</textarea>
    <small id="body-help" data-counter="body">Minimal 10 karakter.</small>
    @error('body')<p class="field-error">{{ $message }}</p>@enderror
    <label for="name">Nama (opsional)</label><input id="name" name="name" value="{{ old('name') }}" maxlength="100">
    <label for="contact">Email atau nomor yang bisa dihubungi (opsional)</label><input id="contact" name="contact" value="{{ old('contact') }}" maxlength="150">
    <label for="attachment">Lampiran (JPG, PNG, atau PDF, maksimal 4 MB)</label><input id="attachment" type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf">
    @error('attachment')<p class="field-error">{{ $message }}</p>@enderror
    <input type="text" name="website" class="sr-only" tabindex="-1" autocomplete="off" aria-hidden="true">
    <p class="note note-warn">Untuk kasus kekerasan, hubungi Satgas resmi kampus. {{ app(\App\Support\Settings::class)->taskforce_contact }}</p>
    <p class="muted">Data Anda hanya dibaca operator. <a href="{{ route('public.privacy') }}">Kebijakan privasi</a></p>
    <button class="btn btn-primary">Kirim</button>
</form>
