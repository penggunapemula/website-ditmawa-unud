<?php

namespace App\Modules\Chat\Http\Controllers;

use App\Modules\Chat\Enums\ConversationType;
use App\Http\Controllers\Controller;
use App\Modules\Chat\Models\Conversation;
use App\Modules\Chat\Http\Requests\CreateConversationRequest;
use App\Modules\Chat\Services\ChatContactResolver;
use App\Modules\Chat\Services\ConversationService;
use App\Modules\Chat\Services\MessageService;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function __construct(private ConversationService $service) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $conversations = Conversation::forUser($user)
            ->with(['users', 'latestMessage.sender', 'participants' => fn ($q) => $q->where('user_id', $user->id)])
            ->withCount(['messages as unread_count' => fn ($q) => $q
                ->where('sender_id', '!=', $user->id)
                ->whereRaw('messages.sent_at > COALESCE((select last_read_at from conversation_participants cp where cp.conversation_id = messages.conversation_id and cp.user_id = ?), \'1970-01-01\')', [$user->id])])
            ->orderByDesc('updated_at')->get();

        return view('chat::index', compact('conversations'));
    }

    public function create(Request $request, ChatContactResolver $contacts)
    {
        return view('chat::create', [
            'contacts' => $contacts->contactableUsers($request->user()),
            'types' => ConversationType::cases(),
        ]);
    }

    public function store(CreateConversationRequest $request, MessageService $messages)
    {
        $conversation = $this->service->start($request->user(), $request->validated());

        if (filled($request->input('body'))) {
            $messages->send($conversation, $request->user(), $request->input('body'));
        }

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation)
    {
        $this->authorize('view', $conversation);
        $this->service->markRead($conversation, $request->user());

        $conversation->load(['users', 'context']);
        $messages = $conversation->messages()->with(['sender', 'attachments'])->orderBy('id')->limit(200)->get();

        return view('chat::show', compact('conversation', 'messages'));
    }

    public function complete(Conversation $conversation)
    {
        $this->authorize('complete', $conversation);
        $this->service->complete($conversation);

        return redirect()->route('chat.show', $conversation)->with('success', 'Percakapan ditandai selesai. Riwayat tetap tersimpan.');
    }
}
