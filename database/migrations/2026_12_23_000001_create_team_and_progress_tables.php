<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $t) {
            $t->id();
            $t->foreignId('competition_registration_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unique(['competition_registration_id', 'user_id']);
        });
        Schema::create('progress_reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('competition_registration_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('percent')->nullable();
            $t->text('note');
            $t->string('file_path')->nullable();
            $t->timestamps();
            $t->unique(['competition_registration_id', 'percent']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_reports');
        Schema::dropIfExists('team_members');
    }
};
