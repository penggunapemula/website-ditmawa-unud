<?php

use App\Models\Scholarship;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->seed();
    $this->actingAs(operator());
});

it('mengekspor laporan sebagai PDF', function (string $url) {
    $response = $this->get($url)->assertOk();

    expect($response->headers->get('content-type'))->toContain('pdf');
    expect(substr($response->getContent() ?: $response->streamedContent(), 0, 4))->toBe('%PDF');
})->with(['/operator/laporan/pdf', '/statistik/pdf?tahun=2026']);

it('menyimpan pengaturan dan profil', function () {
    $this->put(route('operator.settings.update'), ['group' => 'site', 'site_name' => 'Ditmawa', 'contact_email' => 'uji@example.org'])->assertSessionHasNoErrors();
    $this->put(route('operator.settings.update'), ['group' => 'profile', 'vision' => 'Visi uji'])->assertSessionHasNoErrors();

    $this->get('/direktorat/profil')->assertSee('Visi uji');
});

it('mengimpor beasiswa dari CSV sebagai draf', function () {
    $csv = "Nama,Penyelenggara,Jenis,Tanggal buka,Tanggal tutup,Deskripsi,Persyaratan,Dokumen,Tautan resmi\nBeasiswa Impor,Uji,".Scholarship::TYPES[0].",2026-01-01,2026-12-31,,,,\n";
    $before = Scholarship::count();

    $this->get(route('operator.import.template', 'beasiswa'))->assertOk();
    $this->post(route('operator.import.preview', 'beasiswa'), ['file' => UploadedFile::fake()->createWithContent('b.csv', $csv)])->assertOk()->assertSee('Beasiswa Impor');
    $this->post(route('operator.import.store', 'beasiswa'))->assertRedirect();

    expect(Scholarship::count())->toBe($before + 1);
    expect(Scholarship::where('name', 'Beasiswa Impor')->first()->is_published)->toBeFalsy();
});

it('mengelola proposal PKM sampai monitoring', function () {
    $this->post(route('operator.cms.store', 'pkm-skema'), ['code' => 'PKM-RE', 'name' => 'Riset Eksakta', 'min_members' => 3, 'max_members' => 5, 'is_active' => 1]);
    $this->post(route('operator.cms.store', 'pkm-periode'), ['name' => 'PKM 2026', 'year' => 2026, 'open_at' => '2026-01-01T00:00', 'close_at' => '2026-12-31T00:00', 'is_active' => 1]);
    $data = ['title' => 'Proposal Uji', 'team_name' => 'Tim Uji', 'scheme_id' => PkmScheme::value('id'), 'period_id' => PkmPeriod::value('id'), 'leader_name' => 'Ketua'];
    expect($data['scheme_id'])->not->toBeNull();
    expect($data['period_id'])->not->toBeNull();

    $this->get(route('pkm.admin.create'))->assertOk();
    $this->post(route('pkm.admin.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
    $item = PkmSubmission::first();
    $this->get(route('pkm.admin.edit', $item))->assertOk();
    $this->put(route('pkm.admin.update', $item), $data)->assertSessionHasNoErrors();
    $this->post(route('pkm.admin.status', $item), ['status' => 'funded', 'note' => 'Lolos'])->assertSessionHasNoErrors();
    $this->post(route('pkm.monitoring.entries.store', $item), ['title' => 'Minggu 1', 'progress_percent' => 20])->assertSessionHasNoErrors();
    $this->get(route('pkm.admin.show', $item))->assertOk()->assertSee('Minggu 1');
    $this->get(route('pkm.monitoring.index'))->assertOk()->assertSee('Proposal Uji');
});

it('mengunggah media dan membuat cadangan', function () {
    $this->post(route('operator.media.store'), ['files' => [UploadedFile::fake()->image('foto.jpg', 2400, 1200)]])->assertSessionHasNoErrors();
    $this->get(route('operator.media.index'))->assertOk();
    $response = $this->post(route('operator.backup.download'))->assertOk();

    expect($response->headers->get('content-disposition'))->toContain('.zip');
});

it('memperbarui akun hanya dengan kata sandi lama yang benar', function () {
    $data = ['name' => 'Baru', 'email' => auth()->user()->email, 'password' => 'kata-sandi-baru-123', 'password_confirmation' => 'kata-sandi-baru-123'];

    $this->put(route('operator.account.update'), $data + ['current_password' => 'salah'])->assertSessionHasErrors('current_password');
    $this->put(route('operator.account.update'), $data + ['current_password' => 'kata-sandi-uji'])->assertSessionHasNoErrors();
});

it('membuka halaman alat operator', function (string $path) {
    $this->get($path)->assertOk();
})->with(['/operator/dashboard', '/operator/dashboard?bulan=1', '/operator/laporan', '/operator/log', '/operator/sampah', '/operator/aspirasi', '/operator/profil', '/operator/cadangan', '/operator/pengaturan', '/operator/profil-direktorat', '/live-chat/operator', '/pkm/monitoring', '/pkm/admin/skema', '/pkm/admin/periode']);
