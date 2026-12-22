<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkm_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->unique()->constrained('pkm_teams')->restrictOnDelete();
            $table->string('title');
            $table->text('abstract')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('simbelmawa_recorded_at')->nullable();
            $table->timestamp('external_result_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkm_submissions');
    }
};
