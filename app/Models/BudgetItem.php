<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetItem extends Model
{
    protected $guarded = ['id'];
    public function registration() { return $this->belongsTo(CompetitionRegistration::class, 'competition_registration_id'); }
    public function expenses() { return $this->hasMany(Expense::class); }
}
