<?php

use App\Models\User;
use App\Modules\Chat\Services\ChatContactResolver;
use Tests\TestCase;

uses(TestCase::class, Illuminate\Foundation\Testing\RefreshDatabase::class);

it('lets admin contact lecturers but never students; blocks self and inactive users', function () {
    $r = new ChatContactResolver;
    $admin = User::factory()->admin()->create();

    expect($r->canContact($admin, User::factory()->dosen()->create()))->toBeTrue()
        ->and($r->canContact($admin, User::factory()->mahasiswa()->create()))->toBeFalse()
        ->and($r->canContact($admin, $admin))->toBeFalse()
        ->and($r->canContact($admin, User::factory()->inactive()->create()))->toBeFalse();
});

it('keeps guidance exclusive to lecturers: students cannot contact admin or other students', function () {
    $r = new ChatContactResolver;
    $student = User::factory()->mahasiswa()->create();

    expect($r->canContact($student, User::factory()->admin()->create()))->toBeFalse()
        ->and($r->canContact($student, User::factory()->mahasiswa()->create()))->toBeFalse();
    // Daftar kontak mahasiswa tanpa pembimbing kosong; admin tidak pernah muncul.
    User::factory()->admin()->create();
    expect($r->contactableUsers($student))->toBeEmpty();
});

it('blocks student to unrelated lecturer', function () {
    expect((new ChatContactResolver)->canContact(User::factory()->mahasiswa()->create(), User::factory()->dosen()->create()))->toBeFalse();
});
