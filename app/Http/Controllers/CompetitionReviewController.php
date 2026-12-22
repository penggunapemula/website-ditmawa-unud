<?php
namespace App\Http\Controllers;

use App\Models\{CompetitionRegistration as Reg, CompetitionReview as Review, User};
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class CompetitionReviewController extends Controller
{
    public function index(Request $r)
    {
        return view('competition-reviews', ['reviews' => Review::with('registration.competition')->where('reviewer_id', $r->user()->id)->orderBy('submitted_at')->get()]);
    }

    public function assign(Request $r, Reg $registration, ActivityLogger $log)
    {
        abort_unless(in_array($registration->status, ['ADMIN_APPROVED', 'UNDER_REVIEW']), 422, 'Belum bisa ditugaskan.');
        $id = $r->validate(['reviewer_id' => 'required|integer'])['reviewer_id'];
        $reviewer = User::where('role', 'dosen')->findOrFail($id);
        Review::firstOrCreate(['competition_registration_id' => $registration->id, 'reviewer_id' => $reviewer->id]);
        $log->log($r->user(), 'competition.reviewer', "Reviewer ditugaskan: {$registration->title}", $registration);

        return back()->with('success', 'Reviewer ditugaskan.');
    }

    public function submit(Request $r, Review $review, ActivityLogger $log)
    {
        abort_unless($review->reviewer_id === $r->user()->id, 403);
        abort_if($review->submitted_at || $review->registration->status !== 'UNDER_REVIEW', 422, 'Penilaian terkunci atau tahap review belum dibuka.');
        $rules = ['notes' => 'required|max:2000', 'no_conflict' => 'accepted', 'scores' => 'required|array'];
        $rubric = Review::rubricFor($review->registration->competition->name);
        foreach (array_keys($rubric) as $k) {
            $rules["scores.$k"] = 'required|integer|between:0,100';
        }
        $data = $r->validate($rules);
        $scores = array_intersect_key($data['scores'], $rubric);
        $total = 0;
        foreach ($rubric as $k => $w) {
            $total += $scores[$k] * $w / 100;
        }
        $review->update(['scores' => $scores, 'total' => (int) round($total), 'notes' => $data['notes'], 'submitted_at' => now()]);
        $log->log($r->user(), 'competition.review', "Penilaian dikirim: {$review->registration->title}", $review->registration);

        return back()->with('success', 'Penilaian terkirim dan dikunci.');
    }
}
