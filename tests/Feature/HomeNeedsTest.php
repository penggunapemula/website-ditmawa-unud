<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menampilkan pintu masuk menurut kebutuhan mahasiswa di beranda', function () {
    $this->get('/')->assertOk()
        ->assertSee('Mulai dari kebutuhan Anda')
        ->assertSee(route('public.guide'))
        ->assertSee(route('public.counseling'))
        ->assertDontSee('Tenggat terdekat');
});
