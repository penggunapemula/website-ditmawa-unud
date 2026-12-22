<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pkm_national_submissions', function (Blueprint $table) {
            $table->string('result_status', 20)->nullable();
            $table->date('result_announcement_date')->nullable();
            $table->foreignId('result_evidence_document_id')->nullable()->constrained('pkm_documents')->restrictOnDelete();
            $table->foreignId('result_recorded_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pkm_national_submissions', function (Blueprint $table) {
            $table->dropForeign(['result_evidence_document_id']);
            $table->dropForeign(['result_recorded_by']);
            $table->dropColumn([
                'result_status',
                'result_announcement_date',
                'result_evidence_document_id',
                'result_recorded_by',
            ]);
        });
    }
};
