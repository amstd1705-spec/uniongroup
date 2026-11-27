<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Support\Site;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])
    ->whereIn('locale', array_keys(config('localization.supported', [])))
    ->name('locale.switch');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::view('/', 'home')->name('home');
Route::view('/abstract-submission', 'forms.abstract-submission')->name('submission');
Route::view('/registration', 'forms.registration')->name('registration');

// Content pages (Conference Info, Join Conference, Host and Co-Host, News, Additional Program, Contact).
// Their URLs, titles and text live in resources/content/ and the menu tree in resources/content/menu.php.
foreach (array_keys(Site::pages()) as $path) {
    Route::get($path, [PageController::class, 'show'])
        ->defaults('path', $path)
        ->name(Site::routeName($path));
}

// Old participation URLs now redirect to the new Join Conference pages.
Route::get('/participate/{role}', function (string $role) {
    $targets = [
        'presenter' => 'join/presenter/call-for-papers',
        'attendee' => 'join/attendee/attendee-fee',
        'co-host' => 'join/co-host/co-host-registration',
        'sponsor' => 'join/sponsor/sponsor-registration',
        'partner' => 'join/partner',
    ];

    abort_unless(array_key_exists($role, $targets), 404);

    return redirect(url($targets[$role]), 301);
})->where('role', 'presenter|attendee|co-host|sponsor|partner')->name('participate.show');
