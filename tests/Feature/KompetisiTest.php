<?php
namespace Tests\Feature;
use App\Models\{Competition, CompetitionRegistration, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KompetisiTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_daftar_dan_verifikasi(): void
    {
        $this->withoutVite();
        Storage::fake('local');
        $this->seed([\Database\Seeders\UserSeeder::class, \Database\Seeders\KompetisiSeeder::class]);
        $mhs = User::where('role', 'mahasiswa')->first();
        $admin = User::where('role', 'admin')->first();
        $c = Competition::where('name', 'P2MW')->first();

        $this->actingAs($mhs)->post(route('competitions.register', $c), ['title' => 'Usaha Kopi', 'members' => '1 A', 'file' => UploadedFile::fake()->create('p.pdf', 10, 'application/pdf')])->assertSessionHasNoErrors();
        $reg = CompetitionRegistration::firstOrFail();
        $this->post(route('competitions.advance', $reg), ['status' => 'ADMIN_REVIEW'])->assertForbidden();
        $this->get(route('competitions.index'))->assertOk();
        $this->get(route('competitions.portfolio'))->assertOk();

        $this->actingAs($admin)->post(route('competitions.advance', $reg), ['status' => 'CLOSED'])->assertSessionHasErrors('status');
        $this->post(route('competitions.advance', $reg), ['status' => 'ADMIN_REVIEW'])->assertSessionHasNoErrors();
        $this->post(route('competitions.advance', $reg), ['status' => 'RETURNED'])->assertSessionHasErrors('note');
        $this->get(route('competitions.index'))->assertOk();
        $this->get(route('competitions.export'))->assertOk();
    }

    public function test_review_dan_landing(): void
    {
        $this->withoutVite();
        $this->seed([\Database\Seeders\UserSeeder::class, \Database\Seeders\KompetisiSeeder::class]);
        $mhs = User::where('role', 'mahasiswa')->first();
        $admin = User::where('role', 'admin')->first();
        $dosen = User::where('role', 'dosen')->first();
        $reg = CompetitionRegistration::create(['competition_id' => Competition::first()->id, 'user_id' => $mhs->id, 'title' => 'Uji', 'file_path' => 'x.pdf', 'status' => 'UNDER_REVIEW', 'history' => []]);

        $this->get('/')->assertOk()->assertSee('Kalender kompetisi');
        $this->actingAs($admin)->post(route('competitions.advance', $reg), ['status' => 'REVIEW_COMPLETED'])->assertSessionHasErrors('status');
        $this->post(route('competitions.reviews.assign', $reg), ['reviewer_id' => $dosen->id])->assertSessionHasNoErrors();
        $this->get(route('competitions.index'))->assertOk();
        $review = \App\Models\CompetitionReview::firstOrFail();
        $data = ['scores' => ['Kreativitas' => 80, 'Kelayakan' => 80, 'Dampak' => 80, 'Penulisan' => 80], 'notes' => 'Baik', 'no_conflict' => 1];
        $this->actingAs($dosen)->get(route('competitions.reviews'))->assertOk();
        $this->post(route('competitions.reviews.submit', $review), $data)->assertSessionHasNoErrors();
        $this->assertSame(80, $review->fresh()->total);
        $this->post(route('competitions.reviews.submit', $review), $data)->assertStatus(422);
        $this->actingAs($admin)->post(route('competitions.advance', $reg), ['status' => 'REVIEW_COMPLETED'])->assertSessionHasNoErrors();
        $this->actingAs($mhs)->get(route('competitions.index'))->assertOk()->assertSee('Nilai rata-rata');
    }
}
