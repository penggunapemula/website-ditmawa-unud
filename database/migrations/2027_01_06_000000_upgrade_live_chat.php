<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Hanya menambah kolom dan tabel; percakapan lama tetap utuh. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('live_chats', function (Blueprint $t) {
            $t->string('status', 10)->default('aktif')->index();
            $t->timestamp('closed_at')->nullable();
            $t->unsignedBigInteger('operator_read_id')->default(0);
            $t->unsignedBigInteger('visitor_read_id')->default(0);
        });
        Schema::table('live_chat_messages', function (Blueprint $t) {
            $t->string('client_id', 40)->nullable();
            $t->boolean('helpful')->nullable();
            $t->unique(['live_chat_id', 'client_id']);
        });
        Schema::create('live_chat_templates', function (Blueprint $t) {
            $t->id();
            $t->string('title', 60);
            $t->text('body');
            $t->timestamps();
        });
        // Percakapan lama dianggap sudah dibaca agar tidak mendadak bertanda baru.
        foreach (DB::table('live_chat_messages')->selectRaw('live_chat_id, max(id) as last')->groupBy('live_chat_id')->get() as $row) {
            DB::table('live_chats')->where('id', $row->live_chat_id)->update(['operator_read_id' => $row->last, 'visitor_read_id' => $row->last]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('live_chat_templates');
        Schema::table('live_chat_messages', function (Blueprint $t) {
            $t->dropUnique(['live_chat_id', 'client_id']);
            $t->dropColumn(['client_id', 'helpful']);
        });
        Schema::table('live_chats', function (Blueprint $t) {
            $t->dropIndex(['status']);
            $t->dropColumn(['status', 'closed_at', 'operator_read_id', 'visitor_read_id']);
        });
    }
};
