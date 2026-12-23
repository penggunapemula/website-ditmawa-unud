<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class LiveChatController extends Controller
{
    public function messages(Request $r)
    {
        return ['messages' => $this->history((int) $r->session()->get('live_chat'))];
    }

    public function send(Request $r)
    {
        $data = $r->validate(['body' => 'required|string|max:1000', 'mode' => 'required|in:ai,operator']);
        $id = $r->session()->get('live_chat');
        if (! $id || ! DB::table('live_chats')->where('id', $id)->exists()) {
            $id = DB::table('live_chats')->insertGetId(['name' => $r->user()?->name ?? 'Pengunjung', 'mode' => $data['mode'], 'created_at' => now(), 'updated_at' => now()]);
            $r->session()->put('live_chat', $id);
        }
        DB::table('live_chats')->where('id', $id)->update(['mode' => $data['mode'], 'updated_at' => now()]);
        $this->add($id, 'user', $data['body']);
        if ($data['mode'] === 'ai') {
            $answer = $this->ask($id);
            if ($answer) {
                $this->add($id, 'ai', $answer);
            } else {
                DB::table('live_chats')->where('id', $id)->update(['mode' => 'operator']);
                $this->add($id, 'ai', 'Asisten AI belum tersedia. Pesan Anda diteruskan ke operator.');
            }
        }
        return ['messages' => $this->history($id)];
    }

    public function inbox(Request $r)
    {
        abort_unless($r->user()->isAdmin(), 403);
        $chats = DB::table('live_chats')->orderByDesc('updated_at')->limit(50)->get();
        $active = $chats->firstWhere('id', (int) $r->query('chat'));
        return view('live-chat.inbox', ['chats' => $chats, 'active' => $active, 'messages' => $active ? $this->history($active->id) : []]);
    }

    public function operatorMessages(Request $r, int $chat)
    {
        abort_unless($r->user()->isAdmin(), 403);
        abort_unless(DB::table('live_chats')->where('id', $chat)->exists(), 404);

        return ['messages' => $this->history($chat)];
    }

    public function operatorChats(Request $r)
    {
        abort_unless($r->user()->isAdmin(), 403);

        return ['chats' => DB::table('live_chats')->orderByDesc('updated_at')->limit(50)->get()];
    }

    public function reply(Request $r, int $chat)
    {
        abort_unless($r->user()->isAdmin(), 403);
        abort_unless(DB::table('live_chats')->where('id', $chat)->exists(), 404);
        $data = $r->validate(['body' => 'required|string|max:2000']);
        $this->add($chat, 'operator', $data['body']);
        DB::table('live_chats')->where('id', $chat)->update(['mode' => 'operator', 'updated_at' => now()]);
        return redirect()->route('live-chat.inbox', ['chat' => $chat]);
    }

    private function add(int $id, string $sender, string $body): void
    {
        DB::table('live_chat_messages')->insert(['live_chat_id' => $id, 'sender' => $sender, 'body' => $body, 'created_at' => now(), 'updated_at' => now()]);
    }

    private function history(int $id): array
    {
        return DB::table('live_chat_messages')->where('live_chat_id', $id)->orderBy('id')->get(['sender', 'body'])->all();
    }

    private function ask(int $id): ?string
    {
        if (! $key = config('services.anthropic.key')) {
            return null;
        }
        $messages = collect($this->history($id))->take(-12)
            ->skipWhile(fn ($m) => $m->sender !== 'user')
            ->map(fn ($m) => ['role' => $m->sender === 'user' ? 'user' : 'assistant', 'content' => $m->body])->values()->all();
        try {
            $res = Http::withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])->timeout(30)
                ->post('https://api.anthropic.com/v1/messages', [
                    'model' => config('services.anthropic.model'), 'max_tokens' => 500, 'messages' => $messages,
                    'system' => 'Anda asisten layanan Direktorat Kemahasiswaan Universitas Udayana. Jawab singkat dalam bahasa pengguna, tanpa markdown. Jangan mengarang jadwal, syarat, atau kebijakan; jika tidak yakin, sarankan tombol Operator.',
                ]);
            return $res->successful() ? $res->json('content.0.text') : null;
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }
}
