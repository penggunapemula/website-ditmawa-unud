<?php

namespace App\Modules\Chat\Http\Controllers;

use App\Modules\Chat\Enums\GuidanceStatus;
use App\Http\Controllers\Controller;
use App\Modules\Chat\Models\GuidanceSession;
use App\Modules\Chat\Http\Requests\GuidanceRequest;
use App\Modules\Chat\Services\ChatContactResolver;
use App\Modules\Chat\Services\GuidanceService;
use App\Modules\PKM\Models\PkmTeam;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** Jadwal & logbook bimbingan. Mahasiswa mengajukan; dosen pembimbing memutuskan dan mencatat hasil. */
class GuidanceController extends Controller
{
    public const TABS = ['akan-datang' => 'Akan Datang', 'menunggu' => 'Menunggu Dosen', 'logbook' => 'Logbook', 'semua' => 'Semua'];

    public function __construct(private GuidanceService $service) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $tab = array_key_exists($request->query('tab', ''), self::TABS) ? $request->query('tab') : 'akan-datang';
        $base = GuidanceSession::involving($user)->with(['student.studentProfile', 'lecturer', 'team']);

        $counts = [
            'akan-datang' => (clone $base)->where('status', GuidanceStatus::Scheduled->value)->count(),
            'menunggu' => (clone $base)->where('status', GuidanceStatus::Requested->value)->count(),
            'logbook' => (clone $base)->where('status', GuidanceStatus::Completed->value)->count(),
            'semua' => (clone $base)->count(),
        ];
        $query = match ($tab) {
            'akan-datang' => (clone $base)->where('status', GuidanceStatus::Scheduled->value)->orderBy('scheduled_at'),
            'menunggu' => (clone $base)->where('status', GuidanceStatus::Requested->value)->orderBy('proposed_at'),
            'logbook' => (clone $base)->where('status', GuidanceStatus::Completed->value)->orderByDesc('completed_at'),
            default => (clone $base)->latest('id'),
        };

        return view('chat::guidance.index', [
            'sessions' => $query->paginate(10)->withQueryString(), 'tabs' => self::TABS, 'tab' => $tab, 'counts' => $counts,
        ]);
    }

    public function create(Request $request, ChatContactResolver $contacts)
    {
        $user = $request->user();
        $lecturers = $contacts->contactableUsers($user);
        $teams = PkmTeam::visibleTo($user)->with('supervisors')->get();

        return view('chat::guidance.create', [
            'lecturers' => $lecturers,
            'teamsByLecturer' => $teams->flatMap(fn ($t) => $t->supervisors->map(fn ($s) => ['lecturer' => $s->lecturer_id, 'id' => $t->id, 'name' => $t->name]))->groupBy('lecturer')->map->values(),
        ]);
    }

    public function store(GuidanceRequest $request): RedirectResponse
    {
        abort_unless($request->user()->isMahasiswa(), 403);
        try {
            $this->service->request($request->user(), $request->validated());
        } catch (AuthorizationException $e) {
            return back()->withInput()->withErrors(['lecturer_id' => $e->getMessage()]);
        }

        return redirect()->route('guidance.index', ['tab' => 'menunggu'])->with('success', 'Permintaan bimbingan dikirim. Anda akan diberi tahu setelah dosen menanggapi.');
    }

    public function accept(GuidanceRequest $request, GuidanceSession $session): RedirectResponse
    {
        $this->authorize('decide', $session);
        $d = $request->validated();

        return $this->run(fn () => $this->service->accept($session, $request->user(), isset($d['scheduled_at']) ? \Carbon\Carbon::parse($d['scheduled_at']) : null, $d['location'] ?? null, $d['note'] ?? null), 'Bimbingan dijadwalkan.', 'akan-datang');
    }

    public function reject(GuidanceRequest $request, GuidanceSession $session): RedirectResponse
    {
        $this->authorize('decide', $session);

        return $this->run(fn () => $this->service->reject($session, $request->user(), $request->validated('note')), 'Permintaan bimbingan ditolak.', 'menunggu');
    }

    public function complete(GuidanceRequest $request, GuidanceSession $session): RedirectResponse
    {
        $this->authorize('decide', $session);
        $d = $request->validated();

        return $this->run(fn () => $this->service->complete($session, $request->user(), $d['result_notes'], $d['next_steps'] ?? null), 'Hasil bimbingan dicatat di logbook.', 'logbook');
    }

    public function cancel(GuidanceRequest $request, GuidanceSession $session): RedirectResponse
    {
        $this->authorize('cancel', $session);

        return $this->run(fn () => $this->service->cancel($session, $request->user(), $request->input('note')), 'Sesi bimbingan dibatalkan.', 'semua');
    }

    private function run(callable $action, string $success, string $tab): RedirectResponse
    {
        try {
            $action();
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (AuthorizationException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return redirect()->route('guidance.index', ['tab' => $tab])->with('success', $success);
    }
}
