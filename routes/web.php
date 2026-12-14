<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\FindController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\RtiController;
use App\Http\Controllers\Admin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Contact Us
Route::get('/contact/inquiry', [ContactController::class, 'inquiry'])->name('contact.inquiry');
Route::post('/contact/inquiry', [ContactController::class, 'submitInquiry'])
    ->middleware('throttle:5,1')
    ->name('contact.inquiry.submit');
Route::get('/contact/head-office', [ContactController::class, 'headOffice'])->name('contact.head-office');
Route::get('/contact/regional-office', [ContactController::class, 'regionalOffice'])->name('contact.regional-office');

// Downloads – categories and documents from Admin → Downloads
Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads');
Route::get('/downloads/category/{category}', [DownloadController::class, 'category'])->whereNumber('category')->name('downloads.category');
Route::get('/downloads/{download}/file/{language}', [DownloadController::class, 'languageFile'])->whereNumber('download')->whereIn('language', ['en', 'si', 'ta'])->name('downloads.file.language');
Route::get('/downloads/{download}', [DownloadController::class, 'file'])->whereNumber('download')->name('downloads.file');

// Right to Information (TODO: page content to be supplied)
Route::get('/right-to-information', [RtiController::class, 'index'])->name('rti');

// FAQ
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::post('/faq/ask', [FaqController::class, 'ask'])
    ->middleware('throttle:5,1')
    ->name('faq.ask');

// News & Events
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{news}', [NewsController::class, 'show'])->whereNumber('news')->name('news.show');
Route::get('/news/{news}/documents/{document}', [NewsController::class, 'document'])
    ->whereNumber(['news', 'document'])
    ->name('news.documents.show');
Route::get('/events/{event}', [NewsController::class, 'showEvent'])->whereNumber('event')->name('events.show');

// Event Calendar (shown on every page) – month data
Route::get('/calendar/month', [CalendarController::class, 'month'])
    ->middleware('throttle:120,1')
    ->name('calendar.month');

// About Us & Subcategories
Route::prefix('about')->name('about')->group(function () {
    Route::get('/', [AboutController::class, 'index']);
    Route::get('/overview', [AboutController::class, 'overview'])->name('.overview');
    Route::get('/organization-chart', [AboutController::class, 'organizationChart'])->name('.organization-chart');
    Route::get('/aims', [AboutController::class, 'aims'])->name('.aims');
    Route::get('/citizen-charter', [AboutController::class, 'citizenCharter'])->name('.citizen-charter');
});

// Services & Subcategories
Route::prefix('services')->name('services')->group(function () {
    Route::get('/', [ServicesController::class, 'index']);
    Route::get('/title-registration', [ServicesController::class, 'titleRegistration'])->name('.title-registration');
    Route::get('/land-registration', [ServicesController::class, 'landRegistration'])->name('.land-registration');
});

// Find Page
Route::get('/find', [FindController::class, 'index'])->name('find');
Route::get('/find/search', [FindController::class, 'search'])
    ->middleware('throttle:30,1')
    ->name('find.search');
Route::get('/find/search-nic', [FindController::class, 'searchByNic'])
    ->middleware('throttle:30,1')
    ->name('find.search-nic');

/*
|--------------------------------------------------------------------------
| Admin Panel  (/admin)
|--------------------------------------------------------------------------
| Create the first admin with:  php artisan admin:create
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Login / logout
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.submit');
    });
    Route::post('/logout', [Admin\AuthController::class, 'logout'])->middleware('auth')->name('logout');

    // Protected admin pages
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('news', Admin\NewsController::class);
        Route::resource('events', Admin\EventController::class);
        Route::resource('faqs', Admin\FaqController::class)->except('show');
        Route::post('/calendar/sync', [Admin\CalendarController::class, 'sync'])->name('calendar.sync');
        Route::patch('/calendar/{calendar}/visibility', [Admin\CalendarController::class, 'toggleVisibility'])->name('calendar.visibility');
        Route::resource('calendar', Admin\CalendarController::class)->except('show');
        Route::get('/head-office-details', [Admin\HeadOfficeDetailsController::class, 'edit'])->name('head-office-details.edit');
        Route::put('/head-office-details', [Admin\HeadOfficeDetailsController::class, 'update'])->name('head-office-details.update');
        Route::resource('head-office', Admin\HeadOfficeDivisionController::class)->except('show');
        Route::post('/regional-offices/commissioner-photo', [Admin\RegionalOfficeController::class, 'updateCommissionerPhoto'])
            ->name('regional-offices.commissioner-photo.update');
        Route::delete('/regional-offices/commissioner-photo', [Admin\RegionalOfficeController::class, 'removeCommissionerPhoto'])
            ->name('regional-offices.commissioner-photo.destroy');
        Route::resource('regional-offices', Admin\RegionalOfficeController::class)->except('show');
        Route::resource('rti-officers', Admin\RtiOfficerController::class)->except('show');
        Route::resource('ministers', Admin\MinisterController::class)->except('show');
        Route::get('/values/vision-mission', [Admin\VisionMissionController::class, 'edit'])->name('values.vision-mission.edit');
        Route::put('/values/vision-mission', [Admin\VisionMissionController::class, 'update'])->name('values.vision-mission.update');
        Route::resource('values', Admin\CoreValueController::class)->except('show');
        Route::get('/citizen-charter', [Admin\CitizenCharterController::class, 'edit'])->name('citizen-charter.edit');
        Route::put('/citizen-charter', [Admin\CitizenCharterController::class, 'update'])->name('citizen-charter.update');
        Route::delete('/citizen-charter', [Admin\CitizenCharterController::class, 'destroy'])->name('citizen-charter.destroy');
        Route::resource('download-categories', Admin\DownloadCategoryController::class)->except('show')
            ->names('downloads.categories')->parameters(['download-categories' => 'category']);
        Route::resource('downloads', Admin\DownloadController::class)->except('show');
        Route::resource('related-links', Admin\RelatedLinkController::class)->except('show');
        Route::get('/social-media', [Admin\SocialLinksController::class, 'edit'])->name('social-links.edit');
        Route::put('/social-media', [Admin\SocialLinksController::class, 'update'])->name('social-links.update');

        Route::get('/messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{message}', [Admin\MessageController::class, 'update'])->name('messages.update');
        Route::delete('/messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [Admin\ProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
