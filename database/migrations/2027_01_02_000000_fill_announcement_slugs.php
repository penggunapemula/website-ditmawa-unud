<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Pengumuman dari versi lama bisa belum punya slug, padahal halaman detail memakainya. */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('announcements')->whereNull('slug')->orWhere('slug', '')->orderBy('id')->get(['id', 'title'])
            ->each(fn ($row) => DB::table('announcements')->where('id', $row->id)->update(['slug' => (Str::slug($row->title) ?: 'pengumuman').'-'.$row->id]));
    }

    public function down(): void {}
};
