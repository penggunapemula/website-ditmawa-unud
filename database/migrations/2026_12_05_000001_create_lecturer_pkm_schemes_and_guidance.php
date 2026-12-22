<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skema PKM yang dapat dibimbing seorang dosen (dikelola Admin).
        Schema::create('lecturer_pkm_schemes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecturer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('scheme_id')->constrained('pkm_schemes')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['lecturer_id', 'scheme_id']);
        });

        Schema::table('lecturer_profiles', function (Blueprint $table) {
            $table->string('expertise', 255)->nullable()->after('faculty_id');
        });

        // Jadwal & logbook bimbingan mahasiswa dengan dosen pembimbing.
        Schema::create('guidance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pkm_team_id')->nullable()->constrained('pkm_teams')->nullOnDelete();
            $table->string('topic', 200);
            $table->text('agenda')->nullable();
            $table->string('mode', 20)->default('offline'); // offline | online
            $table->string('location', 200)->nullable();
            $table->dateTime('proposed_at');
            $table->timestamp('scheduled_at')->nullable();
            $table->string('status', 20)->default('requested')->index(); // requested|scheduled|rejected|completed|cancelled
            $table->text('lecturer_note')->nullable();
            $table->text('result_notes')->nullable();
            $table->text('next_steps')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['lecturer_id', 'status']);
            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guidance_sessions');
        Schema::table('lecturer_profiles', fn (Blueprint $t) => $t->dropColumn('expertise'));
        Schema::dropIfExists('lecturer_pkm_schemes');
    }
};
