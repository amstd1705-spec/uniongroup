<?php

namespace App\Http\Controllers;

use App\Models\ConferenceJournal;
use App\Models\ConferenceProceeding;
use App\Support\AvatarUpload;
use App\Support\ConferenceMailer;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublicPublicationController extends Controller
{
    public function applyJournal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(ConferenceJournal::CATEGORIES))],
            'e_issn' => ['nullable', 'string', 'max:60'],
            'p_issn' => ['nullable', 'string', 'max:60'],
            'abbreviation' => ['required', 'string', 'max:60'],
            'full_name' => ['required', 'string', 'max:255'],
            'publisher' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'min:15', 'max:3000'],
            'url_journal' => ['required', 'url', 'max:500'],
            'url_current' => ['nullable', 'url', 'max:500'],
            'url_indexing' => ['nullable', 'url', 'max:500'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $coverPath = $request->hasFile('cover')
            ? AvatarUpload::storePublicationCover($request->file('cover'), 'journal-' . $validated['abbreviation'])
            : null;

        $journal = ConferenceJournal::create([
            'category' => $validated['category'],
            'e_issn' => trim((string) ($validated['e_issn'] ?? '')) ?: null,
            'p_issn' => trim((string) ($validated['p_issn'] ?? '')) ?: null,
            'abbreviation' => $validated['abbreviation'],
            'full_name' => $validated['full_name'],
            'publisher' => $validated['publisher'],
            'short_description' => $validated['short_description'],
            'cover_path' => $coverPath,
            'url_journal' => $validated['url_journal'],
            'url_current' => trim((string) ($validated['url_current'] ?? '')) ?: null,
            'url_indexing' => trim((string) ($validated['url_indexing'] ?? '')) ?: null,
            'sort_order' => 100,
            'is_visible' => false,
            'status' => 'pending',
        ]);

        ConferenceMailer::notifySecretariat(
            subject: "[ICSoLT] New Journal Registration: {$journal->abbreviation}",
            kicker: 'Journals Portal',
            heading: 'New Journal Pending Review',
            paragraphs: [$journal->short_description],
            details: array_filter([
                'Abbreviation' => $journal->abbreviation,
                'Full Name' => $journal->full_name,
                'Category' => $journal->categoryLabel(),
                'Publisher' => $journal->publisher,
                'URL' => $journal->url_journal,
            ]),
            actionLabel: 'Approve / Reject in Admin',
            actionUrl: url('/portal/admin?tab=publikasi&sub=journals'),
        );

        Site::clearCache();

        return redirect(url('/journal') . '#register-journal-form')->with(
            'journal_success',
            __('Thank you! Your journal registration has been recorded in the ICSoLT database and will be reviewed by our team before public listing.')
        );
    }

    public function applyProceeding(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'e_isbn' => ['nullable', 'string', 'max:80'],
            'p_isbn' => ['nullable', 'string', 'max:80'],
            'abbreviation' => ['required', 'string', 'max:60'],
            'full_name' => ['required', 'string', 'max:255'],
            'conference_name' => ['required', 'string', 'max:255'],
            'publisher' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'min:15', 'max:3000'],
            'url_proceedings' => ['required', 'url', 'max:500'],
            'url_indexing' => ['nullable', 'url', 'max:500'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);

        $coverPath = $request->hasFile('cover')
            ? AvatarUpload::storePublicationCover($request->file('cover'), 'proceeding-' . $validated['abbreviation'])
            : null;

        $proc = ConferenceProceeding::create([
            'e_isbn' => trim((string) ($validated['e_isbn'] ?? '')) ?: null,
            'p_isbn' => trim((string) ($validated['p_isbn'] ?? '')) ?: null,
            'abbreviation' => $validated['abbreviation'],
            'full_name' => $validated['full_name'],
            'conference_name' => $validated['conference_name'],
            'publisher' => $validated['publisher'],
            'short_description' => $validated['short_description'],
            'cover_path' => $coverPath,
            'url_proceedings' => $validated['url_proceedings'],
            'url_indexing' => trim((string) ($validated['url_indexing'] ?? '')) ?: null,
            'sort_order' => 100,
            'is_visible' => false,
            'status' => 'pending',
        ]);

        ConferenceMailer::notifySecretariat(
            subject: "[ICSoLT] New Proceeding Registration: {$proc->abbreviation}",
            kicker: 'Proceeding Portal',
            heading: 'New Proceeding Pending Review',
            paragraphs: [$proc->short_description],
            details: array_filter([
                'Abbreviation' => $proc->abbreviation,
                'Full Name' => $proc->full_name,
                'Conference' => $proc->conference_name,
                'Publisher' => $proc->publisher,
                'URL' => $proc->url_proceedings,
            ]),
            actionLabel: 'Approve / Reject in Admin',
            actionUrl: url('/portal/admin?tab=publikasi&sub=proceedings'),
        );

        Site::clearCache();

        return redirect(url('/proceedings') . '#register-proceeding-form')->with(
            'proceeding_success',
            __('Thank you! Your proceeding registration has been recorded in the ICSoLT database and will be reviewed by our team before public listing.')
        );
    }
}
