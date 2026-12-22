<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->string('default_destination')->nullable();
            // [{key,label,required}] dan [{key,label,type,required,options}]
            $table->json('required_documents')->nullable();
            $table->json('extra_fields')->nullable();
            $table->foreignId('letter_template_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('letter_workflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('letter_type_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('step_order');
            $table->string('actor', 30);
            $table->string('label');
            $table->timestamps();
            $table->unique(['letter_type_id', 'step_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_workflows');
        Schema::dropIfExists('letter_types');
    }
};
