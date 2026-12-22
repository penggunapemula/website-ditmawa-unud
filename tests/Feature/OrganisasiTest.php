<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganisasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_bagan_tampil(): void
    {
        $this->withoutVite();
        $this->seed(\Database\Seeders\OrganisasiSeeder::class);
<<<<<<< HEAD
        $this->get(route('directorate.organization'))->assertOk()->assertSee('Direktur Kemahasiswaan')->assertSee('Koordinator PKM')->assertSee('Penasihat Riset');
=======
        $this->get(route('directorate.about'))->assertOk()->assertSee('Direktur Kemahasiswaan')->assertSee('Koordinator PKM')->assertSee('Penasihat Riset');
>>>>>>> main
    }
}
