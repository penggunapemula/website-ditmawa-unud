<?php

use App\Models\User;

it('redirects guests to login', function () {
    $this->get(route('prestasi.mahasiswa.index'))->assertRedirect(route('login'));
    $this->get(route('chat.index'))->assertRedirect(route('login'));
});

it('blocks roles from other roles routes', function () {
    $mhs = User::factory()->mahasiswa()->create();
    $dosen = User::factory()->dosen()->create();

    $this->actingAs($mhs)->get(route('prestasi.admin.index'))->assertForbidden();
    $this->actingAs($mhs)->get(route('prestasi.dosen.index'))->assertForbidden();
    $this->actingAs($mhs)->get(route('pkm.admin.index'))->assertForbidden();
    $this->actingAs($dosen)->get(route('prestasi.mahasiswa.index'))->assertForbidden();
    $this->actingAs($dosen)->get(route('pkm.admin.scheme.index'))->assertForbidden();
});

it('allows public pages without login', function () {
    $this->get(route('prestasi.public.index'))->assertOk();
    $this->get(route('pkm.public.index'))->assertOk();
});
