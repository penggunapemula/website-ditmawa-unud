<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkm_supervisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('pkm_teams')->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained('users')->restrictOnDelete();
            $table->string('role')->default('pembimbing');
            $table->timestamps();
            $table->unique(['team_id', 'lecturer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkm_supervisors');
    }
};
