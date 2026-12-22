<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkm_proposal_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('pkm_submissions')->cascadeOnDelete();
            $table->unsignedInteger('version_no');
            $table->string('title');
            $table->text('abstract')->nullable();
            $table->text('change_note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
            $table->unique(['submission_id', 'version_no']);
        });

        Schema::create('pkm_proposal_version_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('version_id')->constrained('pkm_proposal_versions')->cascadeOnDelete();
            $table->foreignId('document_id')->constrained('pkm_documents')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['version_id', 'document_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkm_proposal_version_documents');
        Schema::dropIfExists('pkm_proposal_versions');
    }
};
