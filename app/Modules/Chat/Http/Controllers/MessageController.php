<?php

namespace App\Modules\Chat\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Chat\Models\Conversation;
use App\Modules\Chat\Http\Requests\SendMessageRequest;
use App\Modules\Chat\Services\ConversationService;
use App\Modules\Chat\Services\MessageService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /** Polling fallback: mengembalikan potongan HTML pesan baru setelah ID tertentu. */
    public function index(Request $request, Conversation $conversation, ConversationService $conversations)
    {
        $this->authorize('view', $conversation);

        $messages = $conversation->messages()->with(['sender', 'attachments'])
            ->where('id', '>', (int) $request->query('after', 0))->orderBy('id')->get();

        if ($messages->isNotEmpty()) {
            $conversations->markRead($conversation, $request->user());
        }

        return response()->json([
            'last_id' => $messages->last()?->id,
            'count' => $messages->count(),
            'html' => view('chat::partials.messages', ['messages' => $messages])->render(),
            'active' => $conversation->isActive(),
        ]);
    }

    public function store(SendMessageRequest $request, Conversation $conversation, MessageService $service)
    {
        $this->authorize('send', $conversation);

        $message = $service->send($conversation, $request->user(), $request->input('body'), $request->file('attachments', []));

        if ($request->expectsJson()) {
            return response()->json(['id' => $message->id], 201);
        }

        return redirect()->route('chat.show', $conversation);
    }
}
