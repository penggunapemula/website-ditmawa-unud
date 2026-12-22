<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('competition_registration_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->unsignedBigInteger('planned');
            $t->timestamps();
        });
        Schema::create('expenses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('budget_item_id')->constrained()->restrictOnDelete();
            $t->unsignedBigInteger('amount');
            $t->date('spent_at');
            $t->string('file_path');
            $t->timestamp('verified_at')->nullable();
            $t->foreignId('verified_by')->nullable()->constrained('users');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('budget_items');
    }
};
