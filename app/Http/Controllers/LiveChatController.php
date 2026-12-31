<?php

namespace App\Http\Controllers;

use App\Support\Assistant\Assistant;
use App\Support\Settings;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LiveChatController extends Controller
{
    /* ---------- Pengunjung: hanya percakapan yang ada di sesinya sendiri. ---------- */

    public function messages(Request $request, Settings $settings)
    {
        $chat = $this->own($request);
        if (! $chat) {
            return ['messages' => [], 'open' => $settings->isOpenNow(), 'status' => null, 'unread' => 0];
        }
        $after = max(0, (int) $request->query('after'));
        if ($request->boolean('read')) {
            $this->markRead($chat->id, 'visitor_read_id');
            $unread = 0;
        } else {
            $unread = DB::table('live_chat_messages')->where('live_chat_id', $chat->id)->where('sender', '!=', 'user')->where('id', '>', $chat->visitor_read_id)->count();
        }

        return ['messages' => $this->history($chat->id, $after), 'open' => $settings->isOpenNow(), 'status' => $chat->status, 'unread' => $unread];
    }

    public function send(Request $request, Assistant $assistant)
    {
        $data = $request->validate([
            'body' => 'required|string|max:1000',
            'mode' => 'required|in:ai,operator',
            'client_id' => 'nullable|string|regex:/^[A-Za-z0-9-]{8,40}$/',
        ]);
        $id = $this->own($request)?->id;
        if (! $id) {
            $id = DB::table('live_chats')->insertGetId(['name' => 'Pengunjung', 'mode' => $data['mode'], 'created_at' => now(), 'updated_at' => now()]);
            $request->session()->put('live_chat', $id);
        }

        // Kirim ulang dengan client_id yang sama tidak membuat pesan ganda.
        $clientId = $data['client_id'] ?? null;
        $sent = $clientId ? DB::table('live_chat_messages')->where('live_chat_id', $id)->where('client_id', $clientId)->value('id') : null;
        if (! $sent) {
            DB::table('live_chats')->where('id', $id)->update(['mode' => $data['mode'], 'status' => 'aktif', 'closed_at' => null, 'updated_at' => now()]);
            try {
                $sent = $this->add($id, 'user', $data['body'], client: $clientId);
            } catch (UniqueConstraintViolationException) {
                return $this->state($id);
            }
        }

        if ($data['mode'] === 'ai') {
            // Kunci mencegah dua permintaan bersamaan menghasilkan dua jawaban.
            Cache::lock("live-chat-ai:{$id}", 60)->get(function () use ($assistant, $request, $id, $sent) {
                if (DB::table('live_chat_messages')->where('live_chat_id', $id)->where('id', '>', $sent)->where('sender', 'ai')->exists()) {
                    return;
                }
                $answer = $assistant->answer($this->history($id), $request->session()->getId().'|'.$request->ip());
                $this->add($id, 'ai', $answer['text'], $answer['sources']);
            });
        }

        return $this->state($id);
    }

    public function rate(Request $request)
    {
        $data = $request->validate(['id' => 'required|integer', 'helpful' => 'required|boolean']);
        $chat = $this->own($request);
        abort_unless($chat && DB::table('live_chat_messages')->where('live_chat_id', $chat->id)->where('id', $data['id'])->where('sender', 'ai')->update(['helpful' => $data['helpful']]), 404);

        return ['ok' => true];
    }

    /* ---------- Operator ---------- */

    public function inbox(Request $request)
    {
        $chat = DB::table('live_chats')->find((int) $request->query('chat'));
        if ($chat) {
            $this->markRead($chat->id, 'operator_read_id');
        }

        return view('operator.live-chat', [
            'list' => $this->chatList('', ''),
            'active' => $chat ? $this->detail($chat->id) : null,
            'messages' => $chat ? $this->history($chat->id) : [],
            'templates' => DB::table('live_chat_templates')->orderBy('title')->get(),
        ]);
    }

    public function operatorMessages(Request $request, int $chat)
    {
        abort_unless(DB::table('live_chats')->where('id', $chat)->exists(), 404);
        if (! $request->boolean('background')) {
            $this->markRead($chat, 'operator_read_id');
        }

        return ['messages' => $this->history($chat, max(0, (int) $request->query('after'))), 'chat' => $this->detail($chat)];
    }

    public function operatorChats(Request $request)
    {
        return $this->chatList((string) $request->query('filter'), (string) $request->query('q'));
    }

    public function reply(Request $request, int $chat)
    {
        abort_unless(DB::table('live_chats')->where('id', $chat)->exists(), 404);
        $data = $request->validate(['body' => 'required|string|max:2000', 'client_id' => 'nullable|string|regex:/^[A-Za-z0-9-]{8,40}$/']);
        $clientId = $data['client_id'] ?? null;
        if (! $clientId || ! DB::table('live_chat_messages')->where('live_chat_id', $chat)->where('client_id', $clientId)->exists()) {
            $this->add($chat, 'operator', $data['body'], client: $clientId);
            DB::table('live_chats')->where('id', $chat)->update(['mode' => 'operator', 'status' => 'aktif', 'closed_at' => null, 'updated_at' => now()]);
        }
        $this->markRead($chat, 'operator_read_id');

        return $request->expectsJson()
            ? ['messages' => $this->history($chat), 'chat' => $this->detail($chat)]
            : redirect()->route('live-chat.inbox', ['chat' => $chat]);
    }

    public function status(Request $request, int $chat)
    {
        abort_unless(DB::table('live_chats')->where('id', $chat)->exists(), 404);
        $status = $request->validate(['status' => 'required|in:aktif,selesai'])['status'];
        DB::table('live_chats')->where('id', $chat)->update(['status' => $status, 'closed_at' => $status === 'selesai' ? now() : null]);

        return $request->expectsJson() ? ['chat' => $this->detail($chat)] : redirect()->route('live-chat.inbox', ['chat' => $chat]);
    }

    public function saveTemplate(Request $request, ?int $template = null)
    {
        $data = $request->validate(['title' => 'required|string|max:60', 'body' => 'required|string|max:2000']);
        if ($template) {
            abort_unless(DB::table('live_chat_templates')->where('id', $template)->exists(), 404);
            DB::table('live_chat_templates')->where('id', $template)->update($data + ['updated_at' => now()]);
        } else {
            $template = DB::table('live_chat_templates')->insertGetId($data + ['created_at' => now(), 'updated_at' => now()]);
        }

        return $request->expectsJson()
            ? ['template' => ['id' => $template] + $data]
            : redirect()->route('live-chat.inbox')->with('success', 'Template disimpan.');
    }

    public function deleteTemplate(Request $request, int $template)
    {
        abort_unless(DB::table('live_chat_templates')->where('id', $template)->delete(), 404);

        return $request->expectsJson() ? ['ok' => true] : redirect()->route('live-chat.inbox')->with('success', 'Template dihapus.');
    }

    /* ---------- Bantu ---------- */

    private function own(Request $request): ?object
    {
        $id = $request->session()->get('live_chat');

        return $id ? DB::table('live_chats')->find($id) : null;
    }

    private function state(int $id): array
    {
        $this->markRead($id, 'visitor_read_id');

        return ['messages' => $this->history($id), 'status' => 'aktif', 'unread' => 0];
    }

    private function markRead(int $chat, string $column): void
    {
        $last = (int) DB::table('live_chat_messages')->where('live_chat_id', $chat)->max('id');
        DB::table('live_chats')->where('id', $chat)->where($column, '<', $last)->update([$column => $last]);
    }

    /** Daftar percakapan untuk operator: maksimal 100, terbaru di atas. */
    private function chatList(string $filter, string $search): array
    {
        $lastId = '(select max(id) from live_chat_messages m where m.live_chat_id = live_chats.id)';
        $waiting = "live_chats.status = 'aktif' and live_chats.mode = 'operator' and (select sender from live_chat_messages where id = {$lastId}) = 'user'";
        $search = trim(mb_substr($search, 0, 80));

        $rows = DB::table('live_chats')
            ->select('live_chats.*')
            ->selectRaw('(select count(*) from live_chat_messages u where u.live_chat_id = live_chats.id and u.sender = ? and u.id > live_chats.operator_read_id) as unread', ['user'])
            ->selectRaw("(select body from live_chat_messages where id = {$lastId}) as preview")
            ->selectRaw("(select sender from live_chat_messages where id = {$lastId}) as last_sender")
            // Lama menunggu dihitung dari pesan pertama yang belum dijawab operator.
            ->selectRaw('(select min(w.created_at) from live_chat_messages w where w.live_chat_id = live_chats.id and w.sender = ? and w.id > coalesce((select max(o.id) from live_chat_messages o where o.live_chat_id = live_chats.id and o.sender = ?), 0)) as waiting_since', ['user', 'operator'])
            ->when($filter === 'belum', fn ($q) => $q->whereRaw($waiting))
            ->when($filter === 'aktif', fn ($q) => $q->where('status', 'aktif'))
            ->when($filter === 'selesai', fn ($q) => $q->where('status', 'selesai'))
            ->when($search !== '', function ($q) use ($search) {
                // Tanda seru sebagai karakter escape berlaku sama di SQLite dan MySQL.
                $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';
                $number = (int) ltrim($search, '#');
                $q->where(fn ($w) => $w->whereRaw("live_chats.name like ? escape '!'", [$like])
                    ->orWhereExists(fn ($e) => $e->from('live_chat_messages')->whereColumn('live_chat_id', 'live_chats.id')->whereRaw("body like ? escape '!'", [$like]))
                    ->when($number > 0, fn ($n) => $n->orWhere('live_chats.id', $number)));
            })
            ->orderByDesc('updated_at')->orderByDesc('id')->limit(100)->get();

        return [
            'chats' => $rows->map(function ($c) {
                $isWaiting = $c->status === 'aktif' && $c->mode === 'operator' && $c->last_sender === 'user';

                return [
                    'id' => (int) $c->id, 'name' => $c->name, 'label' => $c->name.' #'.$c->id, 'mode' => $c->mode, 'status' => $c->status,
                    'preview' => mb_strimwidth((string) $c->preview, 0, 80, '...'), 'at' => $this->iso($c->updated_at),
                    'unread' => (int) $c->unread, 'waiting_since' => $isWaiting ? $this->iso($c->waiting_since) : null,
                ];
            })->all(),
            // Angka untuk judul tab tidak ikut terpengaruh filter maupun pencarian.
            'unread' => DB::table('live_chats')->join('live_chat_messages', 'live_chats.id', '=', 'live_chat_messages.live_chat_id')
                ->where('sender', 'user')->whereColumn('live_chat_messages.id', '>', 'operator_read_id')->count(),
            'waiting' => DB::table('live_chats')->whereRaw($waiting)->count(),
        ];
    }

    private function detail(int $id): array
    {
        $c = DB::table('live_chats')->find($id);

        return ['id' => (int) $c->id, 'name' => $c->name, 'label' => $c->name.' #'.$c->id, 'mode' => $c->mode, 'status' => $c->status,
            'created_at' => $this->iso($c->created_at), 'closed_at' => $this->iso($c->closed_at),
            'count' => DB::table('live_chat_messages')->where('live_chat_id', $id)->count()];
    }

    private function iso(?string $time): ?string
    {
        return $time ? Carbon::parse($time, config('app.timezone'))->toIso8601String() : null;
    }

    private function add(int $id, string $sender, string $body, array $sources = [], ?string $client = null): int
    {
        return DB::table('live_chat_messages')->insertGetId(['live_chat_id' => $id, 'sender' => $sender, 'body' => $body, 'client_id' => $client, 'sources' => $sources ? json_encode($sources) : null, 'created_at' => now(), 'updated_at' => now()]);
    }

    private function history(int $id, int $after = 0): array
    {
        return DB::table('live_chat_messages')->where('live_chat_id', $id)->where('id', '>', $after)->orderBy('id')
            ->get(['id', 'sender', 'body', 'sources', 'client_id', 'helpful', 'created_at'])
            ->map(function ($message) {
                $message->id = (int) $message->id;
                $message->sources = json_decode($message->sources ?? '[]', true);
                $message->helpful = $message->helpful === null ? null : (bool) $message->helpful;
                $message->at = $this->iso($message->created_at);
                unset($message->created_at);

                return $message;
            })->all();
    }
}
