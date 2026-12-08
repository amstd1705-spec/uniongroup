<?php

use App\Http\Controllers\Admin\ConferenceExportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PublicCommitteeController;
use App\Http\Controllers\PublicPublicationController;
use App\Http\Controllers\PublicSubmissionController;
use App\Http\Controllers\Portal\AdminDashboardController;
use App\Http\Controllers\Portal\KeuanganDashboardController;
use App\Http\Controllers\Portal\PesertaDashboardController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\ReviewerDashboardController;
use App\Support\Site;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])
    ->whereIn('locale', array_keys(config('localization.supported', [])))
    ->name('locale.switch');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::redirect('/admin/login', '/login');
Route::redirect('/admin', '/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::middleware(['auth'])->patch('/portal/profile', [ProfileController::class, 'update'])->name('portal.profile.update');

Route::middleware(['auth'])->prefix('admin/exports')->name('admin.exports.')->group(function () {
    Route::get('/abstracts/pdf', [ConferenceExportController::class, 'abstractsPdf'])->name('abstracts.pdf');
    Route::get('/abstracts/excel', [ConferenceExportController::class, 'abstractsExcel'])->name('abstracts.excel');
    Route::get('/schedules/pdf', [ConferenceExportController::class, 'schedulesPdf'])->name('schedules.pdf');
    Route::get('/schedules/excel', [ConferenceExportController::class, 'schedulesExcel'])->name('schedules.excel');
});

// Super Admin Portal (Unified Editorial Workspace — No Filament)
Route::middleware(['portal.role:super_admin'])->prefix('portal/admin')->name('portal.admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index']);

    Route::post('/abstracts', [AdminDashboardController::class, 'storeAbstract'])->name('.abstracts.store');
    Route::patch('/abstracts/{submission}', [AdminDashboardController::class, 'updateAbstract'])->name('.abstracts.update');
    Route::post('/abstracts/{submission}/assign', [AdminDashboardController::class, 'assignReviewer'])->name('.abstracts.assign');
    Route::post('/abstracts/{submission}/decide', [AdminDashboardController::class, 'finalDecision'])->name('.abstracts.decide');
    Route::post('/abstracts/{submission}/visibility', [AdminDashboardController::class, 'toggleAbstractVisibility'])->name('.abstracts.visibility');
    Route::delete('/abstracts/{submission}', [AdminDashboardController::class, 'destroyAbstract'])->name('.abstracts.destroy');

    Route::post('/committee', [AdminDashboardController::class, 'storeCommittee'])->name('.committee.store');
    Route::patch('/committee/{committeeMember}', [AdminDashboardController::class, 'updateCommittee'])->name('.committee.update');
    Route::post('/committee/{committeeMember}/approve', [AdminDashboardController::class, 'approveCommittee'])->name('.committee.approve');
    Route::post('/committee/{committeeMember}/reject', [AdminDashboardController::class, 'rejectCommittee'])->name('.committee.reject');
    Route::post('/committee/{committeeMember}/visibility', [AdminDashboardController::class, 'toggleCommitteeVisibility'])->name('.committee.visibility');
    Route::delete('/committee/{committeeMember}', [AdminDashboardController::class, 'destroyCommittee'])->name('.committee.destroy');

    Route::patch('/enquiries/{enquiry}', [AdminDashboardController::class, 'updateEnquiry'])->name('.enquiries.update');
    Route::post('/enquiries/{enquiry}/publish-partner', [AdminDashboardController::class, 'publishEnquiryAsPartner'])->name('.enquiries.publish-partner');
    Route::post('/enquiries/{enquiry}/reject-partner', [AdminDashboardController::class, 'rejectEnquiryAsPartner'])->name('.enquiries.reject-partner');
    Route::delete('/enquiries/{enquiry}', [AdminDashboardController::class, 'destroyEnquiry'])->name('.enquiries.destroy');

    Route::post('/partners', [AdminDashboardController::class, 'storePartner'])->name('.partners.store');
    Route::patch('/partners/{conferencePartner}', [AdminDashboardController::class, 'updatePartner'])->name('.partners.update');
    Route::post('/partners/{conferencePartner}/approve', [AdminDashboardController::class, 'approvePartner'])->name('.partners.approve');
    Route::post('/partners/{conferencePartner}/reject', [AdminDashboardController::class, 'rejectPartner'])->name('.partners.reject');
    Route::post('/partners/{conferencePartner}/visibility', [AdminDashboardController::class, 'togglePartnerVisibility'])->name('.partners.visibility');
    Route::delete('/partners/{conferencePartner}', [AdminDashboardController::class, 'destroyPartner'])->name('.partners.destroy');

    Route::post('/journals', [AdminDashboardController::class, 'storeJournal'])->name('.journals.store');
    Route::patch('/journals/{conferenceJournal}', [AdminDashboardController::class, 'updateJournal'])->name('.journals.update');
    Route::post('/journals/{conferenceJournal}/approve', [AdminDashboardController::class, 'approveJournal'])->name('.journals.approve');
    Route::post('/journals/{conferenceJournal}/reject', [AdminDashboardController::class, 'rejectJournal'])->name('.journals.reject');
    Route::post('/journals/{conferenceJournal}/visibility', [AdminDashboardController::class, 'toggleJournalVisibility'])->name('.journals.visibility');
    Route::delete('/journals/{conferenceJournal}', [AdminDashboardController::class, 'destroyJournal'])->name('.journals.destroy');

    Route::post('/proceedings', [AdminDashboardController::class, 'storeProceeding'])->name('.proceedings.store');
    Route::patch('/proceedings/{conferenceProceeding}', [AdminDashboardController::class, 'updateProceeding'])->name('.proceedings.update');
    Route::post('/proceedings/{conferenceProceeding}/approve', [AdminDashboardController::class, 'approveProceeding'])->name('.proceedings.approve');
    Route::post('/proceedings/{conferenceProceeding}/reject', [AdminDashboardController::class, 'rejectProceeding'])->name('.proceedings.reject');
    Route::post('/proceedings/{conferenceProceeding}/visibility', [AdminDashboardController::class, 'toggleProceedingVisibility'])->name('.proceedings.visibility');
    Route::delete('/proceedings/{conferenceProceeding}', [AdminDashboardController::class, 'destroyProceeding'])->name('.proceedings.destroy');

    Route::post('/news/gallery', [AdminDashboardController::class, 'storeNewsGallery'])->name('.news.gallery.store');
    Route::patch('/news/gallery/{index}', [AdminDashboardController::class, 'updateNewsGallery'])->name('.news.gallery.update');
    Route::delete('/news/gallery/{index}', [AdminDashboardController::class, 'destroyNewsGallery'])->name('.news.gallery.destroy');
    Route::post('/news/articles', [AdminDashboardController::class, 'storeNewsArticle'])->name('.news.articles.store');
    Route::patch('/news/articles/{index}', [AdminDashboardController::class, 'updateNewsArticle'])->name('.news.articles.update');
    Route::delete('/news/articles/{index}', [AdminDashboardController::class, 'destroyNewsArticle'])->name('.news.articles.destroy');

    Route::post('/rooms', [AdminDashboardController::class, 'storeRoom'])->name('.rooms.store');
    Route::patch('/rooms/{room}', [AdminDashboardController::class, 'updateRoom'])->name('.rooms.update');
    Route::delete('/rooms/{room}', [AdminDashboardController::class, 'destroyRoom'])->name('.rooms.destroy');

    Route::post('/schedules', [AdminDashboardController::class, 'storeSchedule'])->name('.schedules.store');
    Route::post('/schedules/auto', [AdminDashboardController::class, 'autoScheduleRoom'])->name('.schedules.auto');
    Route::delete('/schedules/{schedule}', [AdminDashboardController::class, 'destroySchedule'])->name('.schedules.destroy');

    Route::post('/invoices', [KeuanganDashboardController::class, 'storeInvoice'])->name('.invoices.store');
    Route::post('/invoices/{invoice}/verify', [KeuanganDashboardController::class, 'verifyInvoice'])->name('.invoices.verify');
    Route::post('/invoices/{invoice}/reject', [KeuanganDashboardController::class, 'rejectInvoice'])->name('.invoices.reject');
    Route::delete('/invoices/{invoice}', [KeuanganDashboardController::class, 'destroyInvoice'])->name('.invoices.destroy');
    Route::get('/invoices/export', [KeuanganDashboardController::class, 'exportExcel'])->name('.invoices.export');

    Route::post('/users', [AdminDashboardController::class, 'storeUser'])->name('.users.store');
    Route::patch('/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('.users.update');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('.users.destroy');

    Route::post('/settings', [AdminDashboardController::class, 'saveSettings'])->name('.settings.save');
    Route::post('/settings/reset', [AdminDashboardController::class, 'resetSettings'])->name('.settings.reset');

    Route::post('/navbar', [AdminDashboardController::class, 'saveNavbar'])->name('.navbar.save');
    Route::post('/navbar/reset', [AdminDashboardController::class, 'resetNavbar'])->name('.navbar.reset');

    Route::post('/pages/sync', [AdminDashboardController::class, 'syncPages'])->name('.pages.sync');
    Route::post('/pages/upload-media', [AdminDashboardController::class, 'uploadPageMedia'])->name('.pages.upload-media');
    Route::get('/pages/{sitePage}/edit', [AdminDashboardController::class, 'editPage'])->name('.pages.edit');
    Route::patch('/pages/{sitePage}', [AdminDashboardController::class, 'updatePage'])->name('.pages.update');
    Route::post('/pages/{sitePage}/reset', [AdminDashboardController::class, 'resetPage'])->name('.pages.reset');
});

// Keuangan Portal (Unified Editorial Workspace)
Route::middleware(['portal.role:keuangan'])->prefix('portal/keuangan')->name('portal.keuangan')->group(function () {
    Route::get('/', [KeuanganDashboardController::class, 'index']);
    Route::post('/invoices', [KeuanganDashboardController::class, 'storeInvoice'])->name('.invoices.store');
    Route::post('/invoices/{invoice}/verify', [KeuanganDashboardController::class, 'verifyInvoice'])->name('.invoices.verify');
    Route::post('/invoices/{invoice}/reject', [KeuanganDashboardController::class, 'rejectInvoice'])->name('.invoices.reject');
    Route::delete('/invoices/{invoice}', [KeuanganDashboardController::class, 'destroyInvoice'])->name('.invoices.destroy');
    Route::get('/export', [KeuanganDashboardController::class, 'exportExcel'])->name('.export');
});

Route::middleware(['portal.role:reviewer'])->prefix('portal/reviewer')->group(function () {
    Route::get('/', [ReviewerDashboardController::class, 'index'])->name('portal.reviewer');
    Route::post('/submissions/{submission}/review', [ReviewerDashboardController::class, 'storeReview'])
        ->name('portal.reviewer.review');
});

Route::middleware(['portal.role:peserta'])->prefix('portal/peserta')->group(function () {
    Route::get('/', [PesertaDashboardController::class, 'index'])->name('portal.peserta');
    Route::post('/abstracts', [PesertaDashboardController::class, 'storeAbstract'])
        ->name('portal.peserta.abstracts.store');
    Route::patch('/invoices/{invoice}/package', [PesertaDashboardController::class, 'changePackage'])
        ->name('portal.peserta.invoices.package');
    Route::post('/invoices/{invoice}/confirm', [PesertaDashboardController::class, 'confirmPayment'])
        ->name('portal.peserta.invoices.confirm');
    Route::post('/itineraries', [PesertaDashboardController::class, 'storeItinerary'])
        ->name('portal.peserta.itineraries.store');
    Route::post('/itineraries/{itinerary}/toggle', [PesertaDashboardController::class, 'toggleItinerary'])
        ->name('portal.peserta.itineraries.toggle');
    Route::delete('/itineraries/{itinerary}', [PesertaDashboardController::class, 'destroyItinerary'])
        ->name('portal.peserta.itineraries.destroy');
    Route::patch('/profile', [PesertaDashboardController::class, 'updateProfile'])
        ->name('portal.peserta.profile.update');
});

Route::view('/', 'home')->name('home');
Route::view('/abstract-submission', 'forms.abstract-submission')->name('submission');
Route::post('/abstract-submission', [PublicSubmissionController::class, 'submitAbstract'])->name('submission.store');
Route::view('/registration', 'forms.registration')->name('registration');
Route::post('/registration', [PublicSubmissionController::class, 'submitRegistration'])->name('registration.store');
Route::post('/committee/apply', [PublicCommitteeController::class, 'apply'])->name('committee.apply');
Route::post('/enquiry/submit', [PublicSubmissionController::class, 'submitEnquiry'])->name('enquiry.submit');
Route::post('/publications/journal/apply', [PublicPublicationController::class, 'applyJournal'])->name('publications.journal.apply');
Route::post('/publications/proceeding/apply', [PublicPublicationController::class, 'applyProceeding'])->name('publications.proceeding.apply');

Route::redirect('/journals', '/journal', 301);
Route::redirect('/proceeding', '/proceedings', 301);

// Content pages (Conference Info, Join Conference, Host and Co-Host, News, Additional Program, Contact).
// Their URLs, titles and text live in resources/content/ and the menu tree in resources/content/menu.php.
foreach (array_keys(Site::rawContentPages()) as $path) {
    Route::get($path, [PageController::class, 'show'])
        ->defaults('path', $path)
        ->name(Site::routeName($path));
}

// Old participation URLs now redirect to the new Join Conference pages.
Route::get('/participate/{role}', function (string $role) {
    $targets = [
        'presenter' => 'join/presenter/call-for-papers',
        'attendee' => 'join/attendee/attendee-fee',
        'co-host' => 'join/partner/co-host',
        'sponsor' => 'join/sponsor/sponsor-registration',
        'partner' => 'join/partner/host',
        'committee' => 'join/committee',
        'reviewer' => 'join/reviewer',
    ];

    abort_unless(array_key_exists($role, $targets), 404);

    return redirect(url($targets[$role]), 301);
})->where('role', 'presenter|attendee|co-host|sponsor|partner|committee|reviewer')->name('participate.show');
