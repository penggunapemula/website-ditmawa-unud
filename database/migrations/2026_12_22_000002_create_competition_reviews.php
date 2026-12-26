<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competition_reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('competition_registration_id')->constrained()->cascadeOnDelete();
            $t->foreignId('reviewer_id')->constrained('users');
            $t->json('scores')->nullable();
            $t->unsignedSmallInteger('total')->nullable();
            $t->text('notes')->nullable();
            $t->dateTime('submitted_at')->nullable();
            $t->timestamps();
            $t->unique(['competition_registration_id', 'reviewer_id'], 'comp_review_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competition_reviews');
    }
};
