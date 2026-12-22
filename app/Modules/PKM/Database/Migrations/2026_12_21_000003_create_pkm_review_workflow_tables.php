<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkm_rubric_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('pkm_periods')->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('name', 160);
            $table->text('description')->nullable();
            $table->decimal('maximum_score', 7, 2);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['period_id', 'code']);
        });

        Schema::create('pkm_reviewer_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('pkm_submissions')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->string('assignment_status', 24)->default('pending_conflict');
            $table->string('conflict_status', 24)->default('undeclared');
            $table->text('conflict_notes')->nullable();
            $table->timestamp('conflict_declared_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['submission_id', 'is_active']);
            $table->index(['reviewer_id', 'assignment_status']);
        });

        Schema::create('pkm_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->unique()->constrained('pkm_reviewer_assignments')->cascadeOnDelete();
            $table->string('recommendation', 24);
            $table->text('notes')->nullable();
            $table->decimal('total_score', 9, 2);
            $table->dateTime('submitted_at');
            $table->dateTime('locked_at');
            $table->timestamps();
        });

        Schema::create('pkm_review_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained('pkm_reviews')->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained('pkm_rubric_criteria')->restrictOnDelete();
            $table->decimal('score', 7, 2);
            $table->text('comment')->nullable();
            $table->timestamps();
            $table->unique(['review_id', 'criterion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkm_review_scores');
        Schema::dropIfExists('pkm_reviews');
        Schema::dropIfExists('pkm_reviewer_assignments');
        Schema::dropIfExists('pkm_rubric_criteria');
    }
};
