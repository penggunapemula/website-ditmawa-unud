<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedSmallInteger('year');
            $t->string('level')->default('Nasional');
            $t->string('mode')->default('tim');
            $t->text('description')->nullable();
            $t->date('open_at');
            $t->date('close_at');
            $t->unsignedInteger('target')->default(10);
            $t->timestamps();
        });
        Schema::create('competition_registrations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('competition_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->string('title');
            $t->text('members')->nullable();
            $t->string('file_path');
            $t->string('status')->default('SUBMITTED_INTERNAL');
            $t->json('history');
            $t->timestamps();
            $t->unique(['competition_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competition_registrations');
        Schema::dropIfExists('competitions');
    }
};
