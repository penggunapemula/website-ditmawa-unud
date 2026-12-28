<?php

use App\Models\Faq;

it('memberi saran pencarian dari data yang aktif saja', function () {
    Faq::create(['question' => 'Bagaimana cara mengajukan cuti?', 'answer' => 'Lewat SIMAK.', 'is_active' => true]);
    Faq::create(['question' => 'Cuti yang disembunyikan', 'answer' => '-', 'is_active' => false]);

    $this->getJson(route('public.search.suggest', ['q' => 'cuti']))->assertOk()
        ->assertJsonCount(1, 'items')
        ->assertJsonPath('items.0.group', 'Tanya jawab');
});

it('tidak memberi saran untuk satu huruf', function () {
    $this->getJson(route('public.search.suggest', ['q' => 'c']))->assertOk()->assertExactJson(['items' => []]);
});
