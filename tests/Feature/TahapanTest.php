<?php
namespace Tests\Feature;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class TahapanTest extends TestCase
{
    public function test_penanda_tahap(): void
    {
        $this->assertStringContainsString('Perlu revisi', Blade::render('<x-stage-track status="revision_admin" />'));
        $this->assertSame(4, substr_count(Blade::render('<x-stage-track status="approved" type="prestasi" />'), 'is-done'));
    }
}
