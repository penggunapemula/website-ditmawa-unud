<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pembersihan setelah modul Surat dihapus.
 * Aman dijalankan pada database lama (berisi tabel surat) maupun database baru (tidak ada yang dihapus).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach ([
            'letter_status_histories', 'document_verification_tokens', 'letter_signatures', 'letter_approvals',
            'letter_documents', 'letter_submissions', 'letter_workflows', 'signatory_assignments',
            'letter_types', 'letter_templates', 'staff_profiles', 'lecturer_pkm_scheme',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        // Role petugas hanya dipakai modul Surat; akunnya ikut dihapus.
        DB::table('users')->whereIn('role', ['petugas_prodi', 'petugas_dekanat'])->delete();

        // Notifikasi lama milik modul Surat.
        DB::table('notifications')->where('type', 'like', '%Letter%')->delete();

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Tidak dapat dikembalikan: modul Surat sudah dihapus dari kode.
    }
};
