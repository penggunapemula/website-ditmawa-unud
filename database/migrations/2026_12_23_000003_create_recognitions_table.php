<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recognitions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('competition_registration_id')->unique()->constrained()->cascadeOnDelete();
            $t->text('request');
            $t->string('status')->default('Diajukan');
            $t->text('response')->nullable();
            $t->foreignId('decided_by')->nullable()->constrained('users');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recognitions');
    }
};
