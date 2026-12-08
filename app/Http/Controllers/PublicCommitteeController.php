<?php

namespace App\Http\Controllers;

use App\Models\CommitteeMember;
use App\Support\AvatarUpload;
use App\Support\ConferenceMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicCommitteeController extends Controller
{
    public function apply(Request $request): RedirectResponse
    {
        $enquiryType = (string) $request->input('enquiry_type', 'committee');
        $isReviewer = $enquiryType === 'reviewer';

        $fullName = trim((string) $request->input('first_name', '') . ' ' . (string) $request->input('last_name', ''));
        if ($fullName !== '') {
            $request->merge(['name' => $fullName]);
        }

        $validated = $request->validate([
            'academic_title' => ['nullable', 'string', 'max:80'],
            'first_name' => ['nullable', 'string', 'max:120'],
            'last_name' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'organisation' => ['required', 'string', 'max:255'],
            'committee_division' => ['required', 'string', 'max:120'],
            'track' => [$isReviewer ? 'required' : 'nullable', 'string', 'max:255'],
            'profile_link' => ['nullable', 'url', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'interest' => ['required', 'string', 'min:15', 'max:3000'],
        ]);

        $photoPath = 'images/portraits/member-' . random_int(1, 8) . '.svg';
        if ($request->hasFile('photo')) {
            $photoPath = AvatarUpload::store($request->file('photo'), $isReviewer ? 'reviewer' : 'committee');
        }

        $division = $validated['committee_division'];
        $roleTitle = match ($division) {
            'Reviewer', 'Scientific Committee / Peer Reviewer' => 'Reviewer',
            'Session Chair', 'Session Chair / Moderator' => 'Session Chair',
            'Conference Chair' => 'Conference Chair',
            'Co-Chair' => 'Co-Chair',
            'Advisory' => 'Advisory',
            'Steering Committee', 'Advisory / Steering Contributor' => 'Steering Committee',
            'Organising Committee', 'Organising Committee (Operations & Hospitality)' => 'Organising Committee',
            'Scientific Committee' => 'Scientific Committee',
            default => $division,
        };

        $member = CommitteeMember::create([
            'academic_title' => trim((string) ($validated['academic_title'] ?? '')) ?: null,
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'],
            'affiliation' => $validated['organisation'],
            'division' => $division,
            'role_title' => $roleTitle,
            'track' => $isReviewer ? ($validated['track'] ?? null) : null,
            'profile_link' => trim((string) ($validated['profile_link'] ?? '')) ?: null,
            'bio' => $validated['interest'],
            'photo' => $photoPath,
            'status' => CommitteeMember::STATUS_PENDING,
            'is_visible' => false,
        ]);

        $details = array_filter([
            'Name' => $member->displayName(),
            'Role' => $member->role_title,
            'Institution' => $member->affiliation,
            'Research Track' => $member->track ?: null,
            'Profile Link' => $member->profile_link ?: null,
        ]);

        ConferenceMailer::sendSafe(
            recipientEmail: $member->email,
            subject: $isReviewer
                ? 'ICSoLT 2027 · Reviewer Application Received'
                : 'ICSoLT 2027 · Committee Application Received',
            kicker: $isReviewer ? 'Reviewer Registration' : 'Committee Registration',
            heading: $isReviewer ? 'Reviewer Application Recorded' : 'Committee Application Recorded',
            greeting: 'Dear ' . $member->displayName() . ',',
            paragraphs: [
                $isReviewer
                    ? 'Thank you for applying to serve as a Reviewer / Session Chair for ICSoLT 2027. Your application has been recorded and is now under review by our admin team.'
                    : 'Thank you for registering to join the ICSoLT 2027 Committee. Your application has been recorded for review and public committee listing.',
                'You will receive a follow-up email once your application has been reviewed.',
            ],
            details: $details,
            footnote: 'This is an automated confirmation from the ICSoLT 2027 Secretariat.',
        );

        ConferenceMailer::notifySecretariat(
            subject: '[ICSoLT] New ' . ($isReviewer ? 'Reviewer' : 'Committee') . ' Registration: ' . $member->displayName(),
            kicker: 'New Application',
            heading: 'New ' . ($isReviewer ? 'Reviewer' : 'Committee') . ' Submission',
            paragraphs: ['A new application has been submitted and is awaiting review in the Admin Portal.'],
            details: $details + ['Email' => $member->email, 'WhatsApp' => $member->phone],
            actionLabel: 'Open Admin Portal',
            actionUrl: url('/portal/admin?tab=' . ($isReviewer ? 'reviewer' : 'komite')),
        );

        return back()->with(
            'public_success',
            $isReviewer
                ? __('Thank you! Your reviewer application is recorded in the ICSoLT for review and public listing. Once approved by our admin, your Reviewer Portal account will be activated automatically.')
                : __('Thank you! Your committee application is recorded in the ICSoLT for review and public listing.')
        );
    }
}
