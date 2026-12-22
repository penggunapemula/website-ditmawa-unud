<?php

namespace Tests\Feature;

use App\Models\{Competition, CompetitionRegistration, Expense, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_spending_is_capped_and_verified_only_by_admin(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $admin = User::factory()->create(['role' => 'admin']);
        $competition = Competition::create(['name' => 'PPK Ormawa', 'year' => 2027, 'open_at' => today(), 'close_at' => today(), 'target' => 1]);
        $reg = CompetitionRegistration::create(['competition_id' => $competition->id, 'user_id' => $owner->id, 'title' => 'Uji', 'file_path' => 'x.pdf', 'status' => 'IMPLEMENTATION', 'history' => []]);
        $item = $reg->budgetItems()->create(['name' => 'Alat', 'planned' => 1000]);
        $send = fn (int $amount) => $this->actingAs($owner)->post(route('competitions.expenses.add', [$reg, $item]), ['amount' => $amount, 'spent_at' => today()->toDateString(), 'receipt' => UploadedFile::fake()->create('a.pdf', 5, 'application/pdf')]);

        $send(700)->assertSessionHasNoErrors();
        $send(400)->assertSessionHasErrors('amount');
        $expense = Expense::sole();
        $this->actingAs($owner)->post(route('competitions.expenses.verify', $expense))->assertForbidden();
        $this->actingAs($admin)->post(route('competitions.expenses.verify', $expense))->assertRedirect();
        $this->assertNotNull($expense->fresh()->verified_at);
        $this->actingAs($admin)->get(route('competitions.details', $reg))->assertOk()->assertSee('Rp700');

        $url = route('competitions.recognition.request', $reg);
        $this->actingAs($owner)->post($url, ['request' => 'SKS'])->assertForbidden();
        $reg->update(['status' => 'ACHIEVEMENT_VERIFIED']);
        $this->actingAs($owner)->post($url, ['request' => 'SKS'])->assertSessionHasNoErrors();
        $this->actingAs($owner)->put($url, ['status' => 'Disetujui', 'response' => 'x'])->assertForbidden();
        $this->actingAs($admin)->put($url, ['status' => 'Disetujui', 'response' => 'Sesuai'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->get(route('competitions.recap'))->assertOk()->assertSee('Disetujui');
    }
}
