<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = AuthController::currentUser($request);
        if ($user === null) {
            return redirect()->route('login');
        }

        $role = $user['role'];

        $panels = match ($role) {
            User::ROLE_SUPER_ADMIN => [
                'subtitle' => 'Full platform administration across committee, review, participant, and finance operations.',
                'stats' => [
                    ['label' => 'Active user roles', 'value' => '4'],
                    ['label' => 'Conference tracks', 'value' => '4'],
                    ['label' => 'Languages active', 'value' => '9'],
                    ['label' => 'Edition status', 'value' => '2027 Proposed'],
                ],
                'items' => [
                    ['title' => 'User & Role Management', 'detail' => 'Super Admin, Reviewer, Peserta, and Keuangan accounts configured.', 'status' => 'Active'],
                    ['title' => 'Committee & Speaker Applications', 'detail' => 'Review incoming nominations for Steering, Scientific, Organising, and Keynote panels.', 'status' => 'Open'],
                    ['title' => 'Programme & Venue Controls', 'detail' => 'Session 1 & Session 2 schedules, Nusa Dua venue & accommodation catalogue.', 'status' => 'Draft'],
                ],
            ],
            User::ROLE_REVIEWER => [
                'subtitle' => 'Peer-review queue for abstracts, full papers, and track quality assurance.',
                'stats' => [
                    ['label' => 'Assigned abstracts', 'value' => '6'],
                    ['label' => 'Completed reviews', 'value' => '2'],
                    ['label' => 'Pending reviews', 'value' => '4'],
                    ['label' => 'Primary track', 'value' => 'Track 1–4'],
                ],
                'items' => [
                    ['title' => 'ABS-2027-014 · Living Heritage & Community Tourism in Bali', 'detail' => 'Track 3 · Evaluation criteria: originality, methodology, relevance.', 'status' => 'Pending Review'],
                    ['title' => 'ABS-2027-019 · Multilingual Linguistic Landscapes in Nusa Dua', 'detail' => 'Track 2 · Evaluation criteria: theoretical clarity, empirical evidence.', 'status' => 'Pending Review'],
                    ['title' => 'ABS-2027-022 · AI Literacy in Humanities Higher Education', 'detail' => 'Track 4 · Completed recommendation: Accept with minor revisions.', 'status' => 'Reviewed'],
                ],
            ],
            User::ROLE_KEUANGAN => [
                'subtitle' => 'Registration fee invoices, bank transfer verification, and sponsorship settlements.',
                'stats' => [
                    ['label' => 'Early presenter rate', 'value' => 'US$ 320'],
                    ['label' => 'Student rate', 'value' => 'US$ 220'],
                    ['label' => 'Virtual presenter', 'value' => 'US$ 160'],
                    ['label' => 'Pending verifications', 'value' => '3'],
                ],
                'items' => [
                    ['title' => 'INV-2027-0102 · In-person Presenter (Early)', 'detail' => 'Bank transfer (TT) proof uploaded — awaiting secretariat & finance match.', 'status' => 'Awaiting Verification'],
                    ['title' => 'INV-2027-0108 · Student Presenter (In-person)', 'detail' => 'Student ID verified · Invoice settled in USD.', 'status' => 'Verified'],
                    ['title' => 'INV-2027-0115 · Co-Host Institutional Contribution', 'detail' => 'Agreement signed · Scheduled international wire.', 'status' => 'Invoiced'],
                ],
            ],
            default => [
                'subtitle' => 'Track your abstract submission, registration status, payment receipt, and additional programme itinerary.',
                'stats' => [
                    ['label' => 'Participant status', 'value' => 'Peserta'],
                    ['label' => 'Submission deadline', 'value' => '30 Apr 2027'],
                    ['label' => 'Early rate closes', 'value' => '15 Jun 2027'],
                    ['label' => 'Conference dates', 'value' => '19–21 Aug 2027'],
                ],
                'items' => [
                    ['title' => 'Abstract Submission', 'detail' => 'Prepare and submit your 150–250 word abstract with WhatsApp contact details.', 'status' => 'Ready'],
                    ['title' => 'Registration & Payment', 'detail' => 'Select in-person (Bali) or virtual mode and view payment instructions.', 'status' => 'Provisional'],
                    ['title' => 'Additional Program Itinerary', 'detail' => 'Plan multi-day cultural visits and select destinations you want to explore.', 'status' => 'Open'],
                ],
            ],
        };

        return view('auth.dashboard', [
            'user' => $user,
            'panels' => $panels,
        ]);
    }
}
