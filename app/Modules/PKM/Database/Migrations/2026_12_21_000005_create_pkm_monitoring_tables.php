<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkm_monitoring_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('pkm_submissions')->cascadeOnDelete();
            $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->dateTime('assigned_at');
            $table->timestamps();
            $table->unique(['submission_id', 'mentor_id']);
        });

        Schema::create('pkm_monitoring_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('pkm_submissions')->cascadeOnDelete();
            $table->foreignId('assignment_id')->nullable()->constrained('pkm_monitoring_assignments')->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('pkm_monitoring_entries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kind', 32);
            $table->string('title', 180);
            $table->text('body')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->unsignedTinyInteger('progress_percent')->nullable();
            $table->string('severity', 16)->nullable();
            $table->string('status', 20)->default('open');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['submission_id', 'kind', 'created_at']);
        });

        Schema::create('pkm_monitoring_evidence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entry_id')->constrained('pkm_monitoring_entries')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkm_monitoring_evidence');
        Schema::dropIfExists('pkm_monitoring_entries');
        Schema::dropIfExists('pkm_monitoring_assignments');
    }
};
