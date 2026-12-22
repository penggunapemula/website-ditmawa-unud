<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();
            $table->string('letter_number')->nullable()->unique();
            $table->foreignId('letter_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_id')->constrained('users')->restrictOnDelete();
            // Snapshot lokasi akademik saat pengajuan: dasar pembatasan akses petugas.
            $table->foreignId('study_program_id')->constrained()->restrictOnDelete();
            $table->foreignId('faculty_id')->constrained()->restrictOnDelete();
            $table->string('purpose');
            $table->text('necessity');
            $table->string('addressed_to');
            $table->date('submission_date');
            $table->text('additional_info')->nullable();
            $table->json('form_data')->nullable();
            $table->json('student_snapshot')->nullable();
            // Isi surat dibekukan saat pengajuan agar perubahan template tidak mengubah dokumen berjalan.
            $table->longText('rendered_body')->nullable();
            $table->string('status', 30)->index();
            $table->unsignedSmallInteger('current_step_order')->nullable();
            $table->unsignedSmallInteger('revision_no')->default(1);
            $table->text('last_note')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('final_pdf_path')->nullable();
            $table->string('final_pdf_hash', 64)->nullable();
            $table->timestamps();
            $table->index(['faculty_id', 'status']);
            $table->index(['study_program_id', 'status']);
            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_submissions');
    }
};
