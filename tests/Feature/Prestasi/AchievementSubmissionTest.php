<?php

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Models\User;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementCategory;
use App\Modules\Prestasi\Models\AchievementLevel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    $this->student = User::factory()->mahasiswa()->create();
    $this->lecturer = User::factory()->dosen()->create();
    $this->payload = fn () => [
        'title' => 'Juara 1 Hackathon', 'organizer' => 'Kemendikbud', 'event_date' => now()->subDay()->toDateString(), 'rank' => 'Juara 1',
        'category_id' => AchievementCategory::create(['name' => 'Akademik'])->id,
        'level_id' => AchievementLevel::create(['name' => 'Nasional', 'sort_order' => 3])->id,
        'supervisor_id' => $this->lecturer->id,
        'documents' => [UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf')],
    ];
});

it('stores a draft with private documents and status history', function () {
    $this->actingAs($this->student)->post(route('prestasi.mahasiswa.store'), ($this->payload)())->assertRedirect();

    $a = Achievement::firstOrFail();
    expect($a->status)->toBe(AchievementStatus::Draft)->and($a->student_id)->toBe($this->student->id);
    expect($a->documents)->toHaveCount(1);
    Storage::disk('local')->assertExists($a->documents->first()->file_path);
    expect($a->histories)->toHaveCount(1);
});

it('validates required fields and file type', function () {
    $bad = ($this->payload)();
    $bad['documents'] = [UploadedFile::fake()->create('virus.exe', 10)];
    unset($bad['title']);

    $this->actingAs($this->student)->post(route('prestasi.mahasiswa.store'), $bad)->assertSessionHasErrors(['title', 'documents.0']);
});

it('submits to lecturer and notifies the supervisor', function () {
    $a = Achievement::factory()->create(['student_id' => $this->student->id, 'supervisor_id' => $this->lecturer->id]);
    $a->documents()->create(['original_name' => 'a.pdf', 'file_path' => 'x/a.pdf', 'file_size' => 1]);

    $this->actingAs($this->student)->post(route('prestasi.mahasiswa.submit', $a))->assertRedirect();

    expect($a->fresh()->status)->toBe(AchievementStatus::WaitingLecturer);
    expect($this->lecturer->notifications)->toHaveCount(1);
});

it('refuses submit without documents', function () {
    $a = Achievement::factory()->create(['student_id' => $this->student->id, 'supervisor_id' => $this->lecturer->id]);

    $this->actingAs($this->student)->post(route('prestasi.mahasiswa.submit', $a))->assertSessionHasErrors('documents');
    expect($a->fresh()->status)->toBe(AchievementStatus::Draft);
});

it('prevents students from editing others achievements or locked ones', function () {
    $other = Achievement::factory()->create();
    $locked = Achievement::factory()->status(AchievementStatus::WaitingLecturer)->create(['student_id' => $this->student->id]);

    $this->actingAs($this->student)->get(route('prestasi.mahasiswa.edit', $other))->assertForbidden();
    $this->actingAs($this->student)->get(route('prestasi.mahasiswa.edit', $locked))->assertForbidden();
});
