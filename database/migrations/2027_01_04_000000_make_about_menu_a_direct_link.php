<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/* Menu "Tentang" menjadi tautan langsung. Subitem hanya dinonaktifkan, tidak dihapus. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('website_menus')->whereNull('parent_id')->where('label', 'Tentang')->pluck('id') as $id) {
            DB::table('website_menus')->where('parent_id', $id)->update(['is_active' => false]);
            DB::table('website_menus')->where('id', $id)->update(['route_name' => 'directorate.profile', 'url' => null, 'is_dropdown' => false]);
        }
    }

    public function down(): void {}
};
