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
        $this->get(route('directorate.organization'))->assertOk()->assertSee('Direktur Kemahasiswaan')->assertSee('Koordinator PKM')->assertSee('Penasihat Riset');
    }
}
