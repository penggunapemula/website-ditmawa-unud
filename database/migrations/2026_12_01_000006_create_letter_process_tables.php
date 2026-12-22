<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_submission_id')->constrained()->cascadeOnDelete();
            $table->string('requirement_key')->nullable();
            $table->string('kind', 20)->default('requirement'); // requirement | attachment | final
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('sha256', 64)->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('revision_no')->default(1);
            $table->timestamps();
        });

        Schema::create('letter_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('letter_workflow_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('step_order');
            $table->string('step_actor', 30);
            $table->unsignedSmallInteger('revision_no');
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('decision', 20); // approved | revision | rejected
            $table->text('note')->nullable();
            $table->dateTime('acted_at');
            $table->timestamps();
            // Mencegah persetujuan ganda pada tahap yang sama.
            $table->unique(['letter_submission_id', 'revision_no', 'step_order'], 'letter_approval_once');
        });

        Schema::create('letter_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('letter_approval_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('step_order');
            $table->unsignedSmallInteger('revision_no');
            $table->foreignId('signer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('signatory_assignment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('signer_name');
            $table->string('signer_position');
            $table->string('signer_identifier')->nullable();
            $table->string('provider', 30)->default('internal');
            $table->string('document_hash', 64);
            $table->string('signature_hash', 64);
            $table->dateTime('signed_at');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('revoked_reason')->nullable();
            $table->timestamps();
            $table->unique(['letter_submission_id', 'revision_no', 'step_order'], 'letter_signature_once');
        });

        Schema::create('letter_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_submission_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->unsignedSmallInteger('from_step_order')->nullable();
            $table->unsignedSmallInteger('to_step_order')->nullable();
            $table->string('title');
            $table->text('note')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('letter_document_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->index(['letter_submission_id', 'id']);
        });

        Schema::create('document_verification_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->foreignId('letter_submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('letter_signature_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('verify_count')->default(0);
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_verification_tokens');
        Schema::dropIfExists('letter_status_histories');
        Schema::dropIfExists('letter_signatures');
        Schema::dropIfExists('letter_approvals');
        Schema::dropIfExists('letter_documents');
    }
};
