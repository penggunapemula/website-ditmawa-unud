<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Hanya menambah: tidak ada kolom atau tabel lama yang diubah atau dihapus. */
return new class extends Migration
{
    private const SOFT = ['announcements', 'agendas', 'services', 'faqs', 'galleries', 'documents', 'banners', 'external_links', 'organizational_positions', 'website_menus', 'competitions'];

    public function up(): void
    {
        foreach (self::SOFT as $name) {
            Schema::table($name, fn (Blueprint $t) => $t->softDeletes());
        }
        Schema::table('achievements', function (Blueprint $t) {
            $t->softDeletes();
            $t->string('participant_name')->nullable();
            $t->string('nim', 30)->nullable();
            $t->string('faculty')->nullable();
            $t->string('photo')->nullable();
        });
        Schema::table('pkm_teams', function (Blueprint $t) {
            $t->string('leader_name')->nullable();
            $t->string('leader_nim', 30)->nullable();
            $t->string('faculty')->nullable();
            $t->text('member_names')->nullable();
            $t->string('supervisor_name')->nullable();
        });
        Schema::table('services', function (Blueprint $t) {
            $t->string('category', 60)->nullable();
            $t->string('participants')->nullable();
            $t->string('contact')->nullable();
            $t->string('attachment')->nullable();
        });
        Schema::table('competitions', function (Blueprint $t) {
            $t->string('program', 20)->nullable();
            $t->string('registration_url')->nullable();
        });
        Schema::table('external_links', function (Blueprint $t) {
            $t->timestamp('checked_at')->nullable();
            $t->string('check_result')->nullable();
        });

        Schema::create('scholarships', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('provider');
            $t->string('type', 40)->default('Prestasi');
            $t->text('description')->nullable();
            $t->text('coverage')->nullable();
            $t->text('requirements')->nullable();
            $t->text('documents')->nullable();
            $t->date('open_at');
            $t->date('close_at');
            $t->string('official_url')->nullable();
            $t->unsignedInteger('recipients')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('organizations', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('type', 30)->default('UKM');
            $t->string('level', 30)->default('Universitas');
            $t->string('faculty')->nullable();
            $t->string('interest', 60)->nullable();
            $t->text('description')->nullable();
            $t->text('activities')->nullable();
            $t->string('logo')->nullable();
            $t->string('contact')->nullable();
            $t->string('social_url')->nullable();
            $t->boolean('is_recruiting')->default(false);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('aspirations', function (Blueprint $t) {
            $t->id();
            $t->string('ticket', 20)->unique();
            $t->string('secret_hash');
            $t->string('category', 40);
            $t->text('body');
            $t->string('name')->nullable();
            $t->string('contact')->nullable();
            $t->string('attachment')->nullable();
            $t->string('status', 20)->default('Baru')->index();
            $t->text('reply')->nullable();
            $t->timestamp('replied_at')->nullable();
            $t->timestamps();
        });
        Schema::create('flows', function (Blueprint $t) {
            $t->id();
            $t->string('program', 30);
            $t->string('title');
            $t->json('steps');
            $t->string('register_url')->nullable();
            $t->boolean('is_sample')->default(true);
            $t->boolean('is_published')->default(false);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('stories', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('photo')->nullable();
            $t->text('body');
            $t->foreignId('achievement_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('has_consent')->default(false);
            $t->boolean('is_published')->default(false);
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('guides', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('url')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('page_feedback', function (Blueprint $t) {
            $t->id();
            $t->string('path')->index();
            $t->boolean('helpful');
            $t->timestamps();
        });
        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->string('path');
            $t->string('name');
            $t->string('mime', 100)->nullable();
            $t->unsignedBigInteger('size')->default(0);
            $t->timestamps();
        });
        Schema::create('sample_stats', function (Blueprint $t) {
            $t->id();
            $t->string('metric', 30)->index();
            $t->unsignedSmallInteger('year');
            $t->string('faculty')->nullable();
            $t->string('label')->nullable();
            $t->unsignedInteger('value');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['sample_stats', 'media', 'page_feedback', 'guides', 'stories', 'flows', 'aspirations', 'organizations', 'scholarships'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
