<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbstractSubmission;
use App\Models\ConferenceRoom;
use App\Models\PresentationSchedule;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\SimpleXlsx;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ConferenceExportController extends Controller
{
    private function ensureSuperAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->isSuperAdmin(), 403);
    }

    /**
     * Printable / Save-as-PDF Book of Abstracts modeled after standard conference proceedings books.
     */
    public function abstractsPdf(Request $request): View
    {
        $this->ensureSuperAdmin($request);

        $scope = (string) $request->query('scope', 'accepted');
        $track = (string) $request->query('track', '');

        $query = AbstractSubmission::query()
            ->with(['latestReview', 'presentationSchedule.room'])
            ->orderBy('track')
            ->orderBy('code');

        if ($scope === 'accepted') {
            $query->where('status', AbstractSubmission::STATUS_ACCEPTED);
        }

        if ($track !== '') {
            $query->where('track', $track);
        }

        return view('admin.exports.abstracts-book', [
            'site' => SiteSetting::allValues(),
            'submissions' => $query->get(),
            'scope' => $scope,
            'track' => $track,
            'tracks' => AbstractSubmission::TRACKS,
            'generatedAt' => now(),
        ]);
    }

    /**
     * Native Excel (.xlsx) export of abstract submissions with review & room schedule metadata.
     */
    public function abstractsExcel(Request $request): Response
    {
        $this->ensureSuperAdmin($request);

        $scope = (string) $request->query('scope', 'all');
        $track = (string) $request->query('track', '');

        $query = AbstractSubmission::query()
            ->with(['reviewer', 'latestReview', 'presentationSchedule.room'])
            ->orderBy('track')
            ->orderBy('code');

        if ($scope === 'accepted') {
            $query->where('status', AbstractSubmission::STATUS_ACCEPTED);
        }

        if ($track !== '') {
            $query->where('track', $track);
        }

        $headers = [
            'ID Paper',
            'Judul Presentasi',
            'Penulis Utama',
            'Rekan Penulis',
            'Institusi / Afiliasi',
            'Email',
            'WhatsApp',
            'Jalur Riset (Track)',
            'Format',
            'Status',
            'Reviewer',
            'Skor Rata-rata',
            'Rekomendasi Reviewer',
            'Ruangan',
            'Session Chair',
            'Tanggal Presentasi',
            'Jam Presentasi',
            'Kata Kunci',
            'Isi Abstrak',
            'Tanggal Kirim',
        ];

        $rows = [];
        foreach ($query->get() as $item) {
            $review = $item->latestReview;
            $sched = $item->presentationSchedule;

            $rows[] = [
                (string) $item->code,
                (string) $item->title,
                (string) $item->author_name,
                (string) ($item->co_authors ?? ''),
                (string) $item->affiliation,
                (string) $item->author_email,
                (string) $item->phone_whatsapp,
                (string) $item->track,
                $item->formatLabel(),
                $item->statusLabel(),
                (string) ($item->reviewer?->name ?? 'Belum ditugaskan'),
                $review?->averageScore() !== null ? number_format($review->averageScore(), 1) : '',
                $review && $review->isCompleted() ? $review->recommendationLabel() : '',
                (string) ($sched?->room?->name ?? ''),
                (string) ($sched?->effectiveSessionChair() ?? ''),
                $sched ? $sched->formattedDate() : '',
                $sched ? $sched->formattedTimeRange() : '',
                (string) ($item->keywords ?? ''),
                (string) $item->abstract_text,
                $item->submitted_at ? $item->submitted_at->format('Y-m-d H:i') : '',
            ];
        }

        $xlsx = SimpleXlsx::build('Abstrak ICSoLT', $headers, $rows);
        $filename = 'ICSoLT-Abstrak-' . now()->format('Y-m-d') . '.xlsx';

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($xlsx),
        ]);
    }

    /**
     * Printable / Save-as-PDF Program Book (Parallel Sessions grouped by Date -> Room + Session Chair).
     */
    public function schedulesPdf(Request $request): View
    {
        $this->ensureSuperAdmin($request);

        $roomId = (int) $request->query('room', 0);

        $schedulesQuery = PresentationSchedule::query()
            ->with(['room', 'submission'])
            ->orderBy('presentation_date')
            ->orderBy('conference_room_id')
            ->orderBy('start_time');

        if ($roomId > 0) {
            $schedulesQuery->where('conference_room_id', $roomId);
        }

        $schedules = $schedulesQuery->get();

        $groupedByDate = $schedules
            ->groupBy(fn (PresentationSchedule $s) => $s->presentation_date?->toDateString() ?? 'unscheduled')
            ->map(function ($daySlots) {
                $first = $daySlots->first();
                $earliest = $daySlots->min('start_time');
                $latest = $daySlots->max('end_time');

                $rooms = $daySlots
                    ->groupBy('conference_room_id')
                    ->map(function ($roomSlots) {
                        $sorted = $roomSlots->sortBy('start_time')->values();
                        $sample = $sorted->first();

                        return [
                            'room' => $sample->room,
                            'session_label' => $sample->session_label,
                            'session_chair' => $sample->effectiveSessionChair(),
                            'slots' => $sorted,
                        ];
                    })
                    ->sortBy(fn ($entry) => $entry['room']?->code ?? '')
                    ->values();

                return [
                    'date_label' => $first->formattedDate(),
                    'time_window' => ($earliest ? Carbon::parse($earliest)->format('H.i') : '') . ' – ' . ($latest ? Carbon::parse($latest)->format('H.i') : ''),
                    'rooms' => $rooms,
                ];
            })
            ->values();

        return view('admin.exports.program-book', [
            'site' => SiteSetting::allValues(),
            'groupedByDate' => $groupedByDate,
            'rooms' => ConferenceRoom::orderBy('code')->get(),
            'selectedRoomId' => $roomId,
            'totalSlots' => $schedules->count(),
            'generatedAt' => now(),
        ]);
    }

    /**
     * Native Excel (.xlsx) export of parallel presentation schedules with Session Chair.
     */
    public function schedulesExcel(Request $request): Response
    {
        $this->ensureSuperAdmin($request);

        $roomId = (int) $request->query('room', 0);

        $query = PresentationSchedule::query()
            ->with(['room', 'submission'])
            ->orderBy('presentation_date')
            ->orderBy('conference_room_id')
            ->orderBy('start_time');

        if ($roomId > 0) {
            $query->where('conference_room_id', $roomId);
        }

        $headers = [
            'Hari & Tanggal',
            'Jam Mulai',
            'Jam Selesai',
            'Ruangan',
            'Session Chair',
            'Jalur Riset (Track)',
            'Sesi',
            'Urutan Slot',
            'ID Paper',
            'Speaker / Penulis Utama',
            'Rekan Penulis',
            'Institusi / Afiliasi',
            'Judul Presentasi',
            'Lokasi Ruangan',
        ];

        $rows = [];
        foreach ($query->get() as $s) {
            $rows[] = [
                $s->formattedDate(),
                $s->start_time ? Carbon::parse($s->start_time)->format('H.i') : '',
                $s->end_time ? Carbon::parse($s->end_time)->format('H.i') : '',
                (string) ($s->room?->name ?? ''),
                (string) ($s->effectiveSessionChair() ?? ''),
                (string) ($s->room?->track ?? $s->submission?->track ?? ''),
                (string) ($s->session_label ?? ''),
                (int) $s->slot_order,
                (string) ($s->submission?->code ?? ''),
                (string) ($s->submission?->author_name ?? ''),
                (string) ($s->submission?->co_authors ?? ''),
                (string) ($s->submission?->affiliation ?? ''),
                (string) ($s->submission?->title ?? ''),
                (string) ($s->room?->location ?? ''),
            ];
        }

        $xlsx = SimpleXlsx::build('Jadwal Presentasi', $headers, $rows);
        $filename = 'ICSoLT-Jadwal-Presentasi-' . now()->format('Y-m-d') . '.xlsx';

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($xlsx),
        ]);
    }
}
