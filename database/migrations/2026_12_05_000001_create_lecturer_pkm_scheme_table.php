<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lecturer_pkm_scheme', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecturer_profile_id')->constrained('lecturer_profiles')->cascadeOnDelete();
            $table->foreignId('pkm_scheme_id')->constrained('pkm_schemes')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['lecturer_profile_id', 'pkm_scheme_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lecturer_pkm_scheme');
    }
};
