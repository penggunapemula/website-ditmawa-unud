@if (session('success'))
    <div class="toast-stack" data-toast-stack>
        <div class="toast toast-success" role="status"><x-icon name="check-circle" size="20" /><span>{{ session('success') }}</span><button type="button" data-toast-close aria-label="Tutup"><x-icon name="x" size="16" /></button></div>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger" role="alert"><x-icon name="alert" /><div>{{ session('error') }}</div></div>
@endif
@if ($errors->any() && ! request()->routeIs('login'))
    <div class="alert alert-danger" role="alert"><x-icon name="alert" />
        <div>@if ($errors->count() > 1)<strong>Periksa kembali isian Anda:</strong>@endif
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    </div>
@endif
