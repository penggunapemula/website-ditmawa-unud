<?php

use App\Models\OrganizationalPosition;

it('menampilkan bagan struktur organisasi dari data operator', function () {
    $this->withoutVite();
    $head = OrganizationalPosition::create(['name' => 'Nama Contoh', 'title' => 'Direktur Kemahasiswaan', 'is_active' => true, 'sort_order' => 1]);
    OrganizationalPosition::create(['parent_id' => $head->id, 'name' => 'Staf Contoh', 'title' => 'Koordinator PKM', 'is_active' => true, 'sort_order' => 2]);

    $this->get(route('directorate.organization'))->assertOk()->assertSee('Direktur Kemahasiswaan')->assertSee('Koordinator PKM');
});
