<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $guarded = ['id'];
    public function item() { return $this->belongsTo(BudgetItem::class, 'budget_item_id'); }
}
