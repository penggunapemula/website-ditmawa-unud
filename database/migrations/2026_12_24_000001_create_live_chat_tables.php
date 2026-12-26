<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_chats', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('mode', 10);
            $t->timestamps();
        });
        Schema::create('live_chat_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('live_chat_id')->constrained()->cascadeOnDelete();
            $t->string('sender', 10);
            $t->text('body');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_chat_messages');
        Schema::dropIfExists('live_chats');
    }
};
