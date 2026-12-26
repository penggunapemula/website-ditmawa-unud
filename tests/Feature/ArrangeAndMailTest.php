<?php

use App\Models\User;
use App\Models\WebsiteMenu;
use Illuminate\Auth\Notifications\ResetPassword;

it('menyimpan susunan menu bertingkat', function () {
    $a = WebsiteMenu::create(['label' => 'A', 'sort_order' => 1, 'is_active' => true]);
    $b = WebsiteMenu::create(['label' => 'B', 'sort_order' => 2, 'is_active' => true]);

    $this->actingAs(operator())->postJson(route('operator.cms.arrange', 'menu'), ['items' => [['id' => $b->id, 'parent_id' => null], ['id' => $a->id, 'parent_id' => $b->id]]])->assertOk();

    expect($a->fresh()->parent_id)->toBe($b->id)->and($b->fresh()->sort_order)->toBe(1);
});

it('menolak susunan yang melingkar atau terlalu dalam', function () {
    $items = collect(['A', 'B', 'C'])->map(fn ($label) => WebsiteMenu::create(['label' => $label, 'sort_order' => 1, 'is_active' => true]));
    [$a, $b, $c] = $items->all();
    $this->actingAs(operator());

    $this->postJson(route('operator.cms.arrange', 'menu'), ['items' => [['id' => $a->id, 'parent_id' => $b->id], ['id' => $b->id, 'parent_id' => $a->id]]])->assertStatus(422);
    $this->postJson(route('operator.cms.arrange', 'menu'), ['items' => [['id' => $a->id, 'parent_id' => null], ['id' => $b->id, 'parent_id' => $a->id], ['id' => $c->id, 'parent_id' => $b->id]]])->assertStatus(422);
});

it('menampilkan pratinjau banner desktop dan ponsel', function () {
    $this->actingAs(operator())->get(route('operator.cms.create', 'banner'))->assertOk()->assertSee('Pratinjau desktop')->assertSee('Pratinjau ponsel');
});

it('membuat email atur ulang sandi berbahasa Indonesia dengan lockup Unud', function () {
    $user = User::factory()->create();
    $mail = (new ResetPassword('token-uji'))->toMail($user);

    expect($mail->subject)->toContain('Atur ulang kata sandi')->and($mail->view)->toBe('emails.reset-password');
});
