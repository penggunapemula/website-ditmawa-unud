<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Catatan data contoh supaya contoh:hapus tidak pernah menyentuh data operator. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sample_records', function (Blueprint $t) {
            $t->id();
            $t->string('model');
            $t->unsignedBigInteger('record_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sample_records');
    }
};
