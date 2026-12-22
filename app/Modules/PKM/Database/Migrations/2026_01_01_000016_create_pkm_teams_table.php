<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkm_teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('pkm_periods')->restrictOnDelete();
            $table->foreignId('scheme_id')->constrained('pkm_schemes')->restrictOnDelete();
            $table->foreignId('leader_id')->constrained('users')->restrictOnDelete();
            $table->string('name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkm_teams');
    }
};
