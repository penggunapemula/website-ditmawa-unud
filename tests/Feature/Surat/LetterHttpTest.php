<?php

use App\Models\Announcement;
use App\Models\User;
use App\Modules\Surat\Enums\LetterStatus;
use App\Modules\Surat\Models\LetterSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\SuratFixture;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('local');
    $this->fx = SuratFixture::make();
});

function postLetter(string $code = 'SKA', ?User $as = null)
{
    $fx = test()->fx;
    $files = [];
    foreach ($fx->type($code)->requiredDocuments() as $d) {
        if ($d['required']) {
            $files[$d['key']] = UploadedFile::fake()->create($d['key'].'.pdf', 80, 'application/pdf');
        }
    }

    return test()->actingAs($as ?? $fx->student)->post(route('surat.mahasiswa.store'), $fx->payload($code) + ['letter_type_id' => $fx->type($code)->id, 'documents' => $files]);
}

it('renders every role dashboard and shared pages', function () {
    Announcement::create(['title' => 'Info uji', 'body' => 'Isi', 'category' => 'info', 'is_published' => true, 'published_at' => now()]);
    postLetter()->assertRedirect();

    foreach ([
        'student' => ['dashboard.mahasiswa', 'surat.mahasiswa.index', 'surat.mahasiswa.create', 'documents.index', 'profile.show', 'activity.index', 'notifications.index', 'chat.index'],
        'petugasProdi' => ['dashboard.petugas_prodi', 'surat.prodi.index', 'reports.index'],
        'petugasDekanat' => ['dashboard.petugas_dekanat', 'surat.dekanat.index', 'reports.index'],
        'kaprodi' => ['dashboard.dosen', 'surat.dosen.index'],
        'admin' => ['dashboard.admin', 'surat.admin.index', 'surat.admin.types.index', 'surat.admin.types.create', 'surat.admin.templates.index', 'surat.admin.templates.create', 'surat.admin.signatories.index', 'admin.users.index', 'admin.users.create', 'admin.announcements.index', 'admin.announcements.create', 'reports.index', 'activity.index'],
    ] as $who => $routes) {
        foreach ($routes as $name) {
            $this->actingAs($this->fx->$who)->get(route($name))->assertOk();
        }
    }
});

it('runs the full letter flow over HTTP and serves the signed pdf', function () {
    $fx = $this->fx;
    postLetter('SKA')->assertRedirect();
    $s = LetterSubmission::firstOrFail();

    $this->actingAs($fx->student)->get(route('surat.mahasiswa.show', $s))->assertOk()->assertSee('Menunggu pemeriksaan Petugas Program Studi');
    $this->actingAs($fx->student)->getJson(route('surat.mahasiswa.status', $s))->assertOk()->assertJsonStructure(['version', 'status', 'html']);

    // Prodi memeriksa dan meneruskan.
    $this->actingAs($fx->petugasProdi)->get(route('surat.prodi.show', $s))->assertOk()->assertSee('Berkas lengkap, teruskan');
    $this->actingAs($fx->petugasProdi)->get(route('surat.pdf', $s))->assertOk()->assertHeader('Content-Type', 'application/pdf');
    $this->actingAs($fx->petugasProdi)->post(route('surat.prodi.forward', $s), ['expected_step' => 1, 'note' => 'OK'])->assertRedirect(route('surat.prodi.index'));

    // Kaprodi menandatangani: kata sandi salah ditolak, benar berhasil.
    $this->actingAs($fx->kaprodi)->get(route('surat.dosen.show', $s))->assertOk();
    $this->actingAs($fx->kaprodi)->get(route('surat.dosen.sign', $s))->assertOk()->assertSee('persetujuan elektronik internal', false);
    $this->actingAs($fx->kaprodi)->post(route('surat.dosen.sign.store', $s), ['expected_step' => 2, 'password' => 'salah', 'confirm' => 1])->assertSessionHasErrors('password');
    expect($s->refresh()->status)->toBe(LetterStatus::InProcess);
    $this->actingAs($fx->kaprodi)->post(route('surat.dosen.sign.store', $s), ['expected_step' => 2, 'password' => 'password', 'confirm' => 1])->assertRedirect(route('surat.dosen.index'));

    $s->refresh();
    expect($s->status)->toBe(LetterStatus::Completed);

    $this->actingAs($fx->student)->get(route('surat.mahasiswa.show', $s))->assertOk()->assertSee('Unduh surat');
    $this->actingAs($fx->student)->get(route('surat.final', $s))->assertOk()->assertDownload();
    $this->actingAs($fx->student)->get(route('surat.pdf', $s))->assertOk();
    $this->actingAs($fx->student)->get(route('documents.index'))->assertOk()->assertSee($s->letter_number);

    // Verifikasi publik tanpa login.
    auth()->logout();
    $token = $s->signatures->first()->verificationToken->token;
    $this->get(route('surat.verify', $token))->assertOk()->assertSee('Dokumen terverifikasi');
    $this->get(route('surat.verify', 'tidakada123'))->assertOk()->assertSee('tidak ditemukan');
    $this->get(route('surat.verify.index'))->assertOk();
    $this->post(route('surat.verify.lookup'), ['token' => url('/verifikasi/'.$token)])->assertRedirect(route('surat.verify', $token));
});

it('blocks IDOR and cross-scope access', function () {
    $fx = $this->fx;
    postLetter()->assertRedirect();
    $s = LetterSubmission::firstOrFail();
    $otherStudent = $fx->student($fx->te, '2508562002');
    $otherProdi = User::factory()->petugasProdi()->create();
    $otherProdi->staffProfile()->create(['study_program_id' => $fx->te->id, 'faculty_id' => $fx->faculty->id]);
    $randomDosen = User::factory()->dosen()->create();

    $this->actingAs($otherStudent)->get(route('surat.mahasiswa.show', $s))->assertForbidden();
    $this->actingAs($otherStudent)->get(route('surat.pdf', $s))->assertForbidden();
    $this->actingAs($otherStudent)->get(route('surat.document.download', $s->documents->first()))->assertForbidden();
    $this->actingAs($otherStudent)->post(route('surat.mahasiswa.cancel', $s))->assertForbidden();
    $this->actingAs($otherProdi)->get(route('surat.prodi.show', $s))->assertForbidden();
    $this->actingAs($otherProdi)->post(route('surat.prodi.forward', $s), ['expected_step' => 1])->assertForbidden();
    $this->actingAs($randomDosen)->get(route('surat.dosen.show', $s))->assertForbidden();
    $this->actingAs($fx->student)->get(route('surat.prodi.index'))->assertForbidden();     // role salah
    $this->actingAs($fx->student)->get(route('surat.admin.types.index'))->assertForbidden();
    $this->actingAs($fx->petugasProdi)->get(route('admin.users.index'))->assertForbidden();
    auth()->logout();
    $this->get(route('surat.mahasiswa.index'))->assertRedirect(route('login'));              // belum login
    $this->actingAs($fx->student);

    // Final PDF belum tersedia sebelum surat selesai.
    $this->actingAs($fx->student)->get(route('surat.final', $s))->assertForbidden();
});

it('validates the dynamic form: required documents, extra fields, file type and size', function () {
    $fx = $this->fx;
    $base = $fx->payload('PKL') + ['letter_type_id' => $fx->type('PKL')->id];

    $this->actingAs($fx->student)->post(route('surat.mahasiswa.store'), $base)
        ->assertSessionHasErrors(['documents.ktm', 'documents.proposal']);

    $bad = $base;
    unset($bad['form']['instansi']);
    $bad['documents'] = ['ktm' => UploadedFile::fake()->create('x.exe', 10), 'proposal' => UploadedFile::fake()->create('big.pdf', 9000, 'application/pdf')];
    $this->actingAs($fx->student)->post(route('surat.mahasiswa.store'), $bad)->assertSessionHasErrors(['form.instansi']);
    expect(LetterSubmission::count())->toBe(0);

    // Jenis surat nonaktif tidak dapat diajukan.
    $fx->type('SKM')->update(['is_active' => false]);
    $this->actingAs($fx->student)->post(route('surat.mahasiswa.store'), $fx->payload('SKM') + ['letter_type_id' => $fx->type('SKM')->id])->assertSessionHasErrors('letter_type_id');
});

it('lets the student revise after a revision request via HTTP', function () {
    $fx = $this->fx;
    postLetter()->assertRedirect();
    $s = LetterSubmission::firstOrFail();

    $this->actingAs($fx->petugasProdi)->post(route('surat.prodi.revise', $s), ['expected_step' => 1, 'note' => ''])->assertSessionHasErrors('note');
    $this->actingAs($fx->petugasProdi)->post(route('surat.prodi.revise', $s), ['expected_step' => 1, 'note' => 'KTM tidak terbaca, mohon unggah ulang'])->assertRedirect();

    $this->actingAs($fx->student)->get(route('surat.mahasiswa.show', $s))->assertOk()->assertSee('KTM tidak terbaca');
    $this->actingAs($fx->student)->get(route('surat.mahasiswa.edit', $s))->assertOk();
    $this->actingAs($fx->student)->put(route('surat.mahasiswa.update', $s), $fx->payload('SKA') + ['documents' => ['ktm' => UploadedFile::fake()->create('ktm2.pdf', 40, 'application/pdf')]])->assertRedirect(route('surat.mahasiswa.show', $s));
    expect($s->refresh()->revision_no)->toBe(2)->and($s->status)->toBe(LetterStatus::InProcess);
});

it('lets admin configure types, workflow, templates, signatories and exports csv', function () {
    $fx = $this->fx;
    $admin = $fx->admin;

    $this->actingAs($admin)->get(route('surat.admin.types.workflow', $fx->type('SKA')))->assertOk();
    // Alur harus punya tahap tanda tangan.
    $this->actingAs($admin)->put(route('surat.admin.types.workflow.update', $fx->type('SKA')), ['steps' => ['prodi_review']])->assertSessionHasErrors('steps');
    $this->actingAs($admin)->put(route('surat.admin.types.workflow.update', $fx->type('SKA')), ['steps' => ['prodi_review', 'dekanat_review', 'dekanat_sign']])->assertRedirect();
    expect($fx->type('SKA')->workflows()->count())->toBe(3);

    // Jenis surat baru.
    $this->actingAs($admin)->post(route('surat.admin.types.store'), ['code' => 'tes', 'name' => 'Surat Uji', 'is_active' => 1, 'documents' => [['label' => 'Berkas A', 'required' => 1]], 'fields' => [['label' => 'Pilihan X', 'type' => 'select', 'options' => 'a, b', 'required' => 1]]])->assertRedirect();
    $type = \App\Modules\Surat\Models\LetterType::where('code', 'TES')->firstOrFail();
    expect($type->extraFields()[0]['options'])->toBe(['a', 'b'])->and($type->workflows)->toHaveCount(2);

    // Alur tidak dapat diubah saat ada pengajuan berjalan.
    postLetter('SKM')->assertRedirect();
    $this->actingAs($admin)->put(route('surat.admin.types.workflow.update', $fx->type('SKM')), ['steps' => ['prodi_review', 'prodi_sign']])->assertSessionHasErrors('steps');

    $this->actingAs($admin)->post(route('surat.admin.templates.store'), ['name' => 'T', 'body' => 'Halo {{nama}}', 'is_active' => 1])->assertRedirect();

    // Penandatangan: hanya dosen aktif; student tidak boleh.
    $this->actingAs($admin)->post(route('surat.admin.signatories.store'), ['user_id' => $fx->student->id, 'actor' => 'prodi_sign', 'study_program_id' => $fx->ti->id, 'position_title' => 'X'])->assertSessionHasErrors('user_id');
    $this->actingAs($admin)->post(route('surat.admin.signatories.store'), ['user_id' => $fx->kaprodi->id, 'actor' => 'prodi_sign', 'position_title' => 'X'])->assertSessionHasErrors('study_program_id');

    $csv = $this->actingAs($admin)->get(route('reports.export'));
    $csv->assertOk();
    expect($csv->streamedContent())->toContain('No. Registrasi')->toContain('SRT-');
    $this->actingAs($fx->petugasProdi)->get(route('reports.export'))->assertOk();
});

it('creates and updates users with role profiles and protects the last admin from self-demotion', function () {
    $fx = $this->fx;
    $this->actingAs($fx->admin)->post(route('admin.users.store'), ['name' => 'Staf Baru', 'email' => 'staf@unud.ac.id', 'password' => 'rahasia123', 'role' => 'petugas_prodi', 'study_program_id' => $fx->te->id, 'is_active' => 1])->assertRedirect();
    $staf = User::where('email', 'staf@unud.ac.id')->firstOrFail();
    expect($staf->staffProfile->study_program_id)->toBe($fx->te->id)->and($staf->staffProfile->faculty_id)->toBe($fx->faculty->id);

    $this->actingAs($fx->admin)->put(route('admin.users.update', $fx->admin), ['name' => 'A', 'email' => $fx->admin->email, 'role' => 'mahasiswa', 'is_active' => 1])->assertSessionHasErrors();
    expect($fx->admin->fresh()->role->value)->toBe('admin');
});

it('searches only within the user access scope', function () {
    $fx = $this->fx;
    postLetter()->assertRedirect();
    $other = $fx->student($fx->te, '2508569999');
    postLetter('SKA', $other)->assertRedirect();

    $mine = $this->actingAs($fx->student)->get(route('search', ['q' => 'beasiswa']));
    $mine->assertOk()->assertSee('SRT-');
    expect(substr_count($mine->getContent(), 'class="search-hit"'))->toBe(1);

    $prodi = $this->actingAs($fx->petugasProdi)->get(route('search', ['q' => 'beasiswa']));
    expect(substr_count($prodi->getContent(), 'class="search-hit"'))->toBe(1);
    $this->actingAs($fx->student)->get(route('search', ['q' => '2508569999']))->assertOk();
    expect(substr_count($this->actingAs($fx->student)->get(route('search', ['q' => '2508569999']))->getContent(), 'class="search-hit"'))->toBe(0);
});

it('rate limits login attempts and keeps old demo roles working', function () {
    $fx = $this->fx;
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('login.attempt'), ['email' => $fx->student->email, 'password' => 'salah']);
    }
    $this->post(route('login.attempt'), ['email' => $fx->student->email, 'password' => 'password'])->assertSessionHasErrors('email');

    auth()->logout();
    $this->post(route('login.attempt'), ['email' => $fx->petugasDekanat->email, 'password' => 'password'])->assertRedirect(route('dashboard.petugas_dekanat'));
});
