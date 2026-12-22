<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkm_national_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->unique()->constrained('pkm_submissions')->cascadeOnDelete();
            $table->string('external_system', 100);
            $table->string('external_reference', 120);
            $table->dateTime('submitted_at');
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('evidence_document_id')->constrained('pkm_documents')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkm_national_submissions');
    }
};
