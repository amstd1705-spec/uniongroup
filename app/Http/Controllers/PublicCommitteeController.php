<?php

namespace App\Http\Controllers;

use App\Models\CommitteeMember;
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
            'first_name' => ['nullable', 'string', 'max:120'],
            'last_name' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'organisation' => ['required', 'string', 'max:255'],
            'committee_division' => ['required', 'string', 'max:120'],
            'track' => [$isReviewer ? 'required' : 'nullable', 'string', 'max:255'],
            'interest' => ['required', 'string', 'min:15', 'max:3000'],
        ]);

        $division = $validated['committee_division'];
        $roleTitle = match ($division) {
            'Scientific Committee / Peer Reviewer' => 'Scientific Peer Reviewer',
            'Session Chair / Moderator' => 'Session Chair / Moderator',
            'Organising Committee (Operations & Hospitality)' => 'Organising Committee',
            'Advisory / Steering Contributor' => 'Steering Contributor',
            default => $division,
        };

        CommitteeMember::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'],
            'affiliation' => $validated['organisation'],
            'division' => $division,
            'role_title' => $roleTitle,
            'track' => $isReviewer ? ($validated['track'] ?? null) : null,
            'bio' => $validated['interest'],
            'photo' => 'images/portraits/member-' . random_int(1, 8) . '.svg',
            'status' => CommitteeMember::STATUS_PENDING,
            'is_visible' => false,
        ]);

        return back()->with(
            'public_success',
            $isReviewer
                ? __('Thank you! Your reviewer application has been submitted. Once approved by the Super Admin, your Reviewer Portal account will be activated automatically.')
                : __('Thank you! Your committee application has been recorded and is now awaiting Super Admin approval.')
        );
    }
}
