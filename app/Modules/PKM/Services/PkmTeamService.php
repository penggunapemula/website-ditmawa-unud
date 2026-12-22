<?php

namespace App\Modules\PKM\Services;

use App\Models\User;
use App\Modules\PKM\Models\PkmPeriod;
use App\Modules\PKM\Models\PkmScheme;
use App\Modules\PKM\Models\PkmTeam;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PkmTeamService
{
    public function create(User $leader, array $data): PkmTeam
    {
        $period = PkmPeriod::findOrFail($data['period_id']);
        $scheme = PkmScheme::findOrFail($data['scheme_id']);
        $memberIds = collect($data['member_ids'] ?? [])->unique()->values();
        $total = $memberIds->count() + 1; // + ketua

        if (! $period->isOpen()) {
            throw ValidationException::withMessages(['period_id' => 'Periode PKM sedang tidak dibuka.']);
        }
        if ($total < $scheme->min_members || $total > $scheme->max_members) {
            throw ValidationException::withMessages([
                'member_ids' => "Skema {$scheme->code} membutuhkan {$scheme->min_members}-{$scheme->max_members} anggota (termasuk ketua).",
            ]);
        }

        return DB::transaction(function () use ($leader, $data, $memberIds) {
            $team = PkmTeam::create([
                'period_id' => $data['period_id'], 'scheme_id' => $data['scheme_id'],
                'leader_id' => $leader->id, 'name' => $data['name'],
            ]);

            $team->members()->create(['user_id' => $leader->id, 'role' => 'ketua']);
            foreach ($memberIds as $id) {
                $team->members()->create(['user_id' => $id, 'role' => 'anggota']);
            }
            $team->supervisors()->create(['lecturer_id' => $data['supervisor_id'], 'role' => 'pembimbing']);

            return $team;
        });
    }
}
