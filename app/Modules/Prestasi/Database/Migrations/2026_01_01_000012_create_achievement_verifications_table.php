<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievement_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('verifier_id')->constrained('users')->restrictOnDelete();
            $table->string('stage');
            $table->string('decision');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['achievement_id', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievement_verifications');
    }
};
