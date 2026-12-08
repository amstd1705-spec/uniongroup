<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AbstractReview;
use App\Models\AbstractSubmission;
use App\Models\CommitteeMember;
use App\Models\ConferenceRoom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $viewMode = (string) $request->query('view', 'review');
        $filter = (string) $request->query('filter', 'all');
        $trackFilter = (string) $request->query('track', '');
        $search = trim((string) $request->query('q', ''));
        $selectedId = (int) $request->query('paper', 0);

        $reviewerTrack = CommitteeMember::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->whereNotNull('track')
            ->where('track', '!=', '')
            ->value('track');

        $allAssignedQuery = AbstractSubmission::query()
            ->where('reviewer_id', $user->id);

        if ($reviewerTrack) {
            $allAssignedQuery->where('track', $reviewerTrack);
        }

        $allAssigned = $allAssignedQuery
            ->with([
                'reviews' => fn ($query) => $query->where('reviewer_id', $user->id),
                'presentationSchedule.room',
                'approver',
            ])
            ->orderByRaw("CASE WHEN status IN ('submitted', 'under_review') THEN 0 WHEN status = 'reviewed' THEN 1 ELSE 2 END")
            ->orderByDesc('submitted_at')
            ->get();

        $completedCount = $allAssigned->filter(fn (AbstractSubmission $item) => $item->reviews->first()?->isCompleted())->count();
        $totalCount = $allAssigned->count();
        $pendingCount = $totalCount - $completedCount;

        $completedReviews = $allAssigned
            ->map(fn (AbstractSubmission $item) => $item->reviews->first())
            ->filter(fn ($review) => $review && $review->isCompleted());

        $averageScoreGiven = $completedReviews->isNotEmpty()
            ? round((float) $completedReviews->map(fn (AbstractReview $review) => $review->averageScore())->filter()->avg(), 1)
            : null;

        $filtered = $allAssigned->filter(function (AbstractSubmission $item) use ($filter, $trackFilter, $search): bool {
            $isDone = (bool) $item->reviews->first()?->isCompleted();

            if ($filter === 'pending' && $isDone) {
                return false;
            }

            if ($filter === 'completed' && ! $isDone) {
                return false;
            }

            if ($trackFilter !== '' && $item->track !== $trackFilter) {
                return false;
            }

            if ($search !== '') {
                $hay = mb_strtolower(implode(' ', [
                    $item->code ?? '',
                    $item->title ?? '',
                    $item->author_name ?? '',
                    $item->affiliation ?? '',
                    $item->track ?? '',
                ]));
                if (! str_contains($hay, mb_strtolower($search))) {
                    return false;
                }
            }

            return true;
        })->values();

        $activePaper = $filtered->firstWhere('id', $selectedId)
            ?? $allAssigned->firstWhere('id', $selectedId)
            ?? $filtered->first()
            ?? $allAssigned->first();

        $activeReview = $activePaper?->reviews->first();

        $roomsWithSchedules = ConferenceRoom::query()
            ->where('is_active', true)
            ->with(['schedules.submission'])
            ->orderBy('code')
            ->get();

        $totalScheduledSlots = $roomsWithSchedules->sum(fn (ConferenceRoom $room) => $room->schedules->count());

        return view('portal.reviewer.index', [
            'user' => $user,
            'reviewerTrack' => $reviewerTrack,
            'viewMode' => $viewMode,
            'papers' => $filtered,
            'activePaper' => $activePaper,
            'activeReview' => $activeReview,
            'roomsWithSchedules' => $roomsWithSchedules,
            'totalScheduledSlots' => $totalScheduledSlots,
            'filter' => $filter,
            'trackFilter' => $trackFilter,
            'search' => $search,
            'tracks' => $allAssigned->pluck('track')->unique()->values(),
            'summary' => [
                'total' => $totalCount,
                'completed' => $completedCount,
                'pending' => $pendingCount,
                'progress_percent' => $totalCount > 0 ? (int) round(($completedCount / $totalCount) * 100) : 0,
                'average_score' => $averageScoreGiven,
            ],
        ]);
    }

    public function storeReview(Request $request, AbstractSubmission $submission): RedirectResponse
    {
        $user = $request->user();

        abort_unless((int) $submission->reviewer_id === (int) $user->id, 403);

        $reviewerTrack = CommitteeMember::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->whereNotNull('track')
            ->where('track', '!=', '')
            ->value('track');
        abort_if($reviewerTrack && $submission->track !== $reviewerTrack, 403, 'Naskah ini berada di luar jalur riset Anda.');

        $validated = $request->validate([
            'originality_score' => ['required', 'integer', 'between:1,5'],
            'methodology_score' => ['required', 'integer', 'between:1,5'],
            'relevance_score' => ['required', 'integer', 'between:1,5'],
            'clarity_score' => ['required', 'integer', 'between:1,5'],
            'recommendation' => ['required', 'in:accept,minor_revision,major_revision,reject'],
            'comments_for_author' => ['required', 'string', 'min:15', 'max:4000'],
            'confidential_notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'comments_for_author.min' => 'Catatan untuk penulis minimal 15 karakter agar masukan bermanfaat.',
        ]);

        AbstractReview::updateOrCreate(
            [
                'abstract_submission_id' => $submission->id,
                'reviewer_id' => $user->id,
            ],
            [
                'originality_score' => (int) $validated['originality_score'],
                'methodology_score' => (int) $validated['methodology_score'],
                'relevance_score' => (int) $validated['relevance_score'],
                'clarity_score' => (int) $validated['clarity_score'],
                'recommendation' => $validated['recommendation'],
                'comments_for_author' => $validated['comments_for_author'],
                'confidential_notes' => $validated['confidential_notes'] ?? null,
                'reviewed_at' => now(),
            ]
        );

        // Reviewer sends recommendation to Super Admin for final approval (OK / Revision / Reject).
        if (! in_array($submission->status, [AbstractSubmission::STATUS_ACCEPTED, AbstractSubmission::STATUS_REJECTED], true)) {
            $submission->update(['status' => AbstractSubmission::STATUS_REVIEWED]);
        }

        return redirect()
            ->route('portal.reviewer', ['paper' => $submission->id])
            ->with('portal_success', "Penilaian untuk {$submission->code} tersimpan dan diteruskan ke Super Admin untuk persetujuan final.");
    }
}
