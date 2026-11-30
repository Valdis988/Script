<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VeterinarianController;
use App\Http\Controllers\VeterinarianServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ЗАХИЩЕНІ МАРШРУТИ
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Профіль
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Керування ветеринарами
    Route::get('/veterinarians/admin', [VeterinarianController::class, 'admin'])
        ->name('veterinarians.admin');
    Route::get('/veterinarians/{veterinarian}/services', [VeterinarianServiceController::class, 'edit'])
        ->name('veterinarians.services.edit');
    Route::put('/veterinarians/{veterinarian}/services', [VeterinarianServiceController::class, 'update'])
        ->name('veterinarians.services.update');
    Route::resource('veterinarians', VeterinarianController::class)
        ->except(['index', 'show']);

    // Керування країнами
    Route::resource('country', CountryController::class)
        ->except(['index', 'show']);

    // Керування блогом
    Route::get('/blog/admin', [BlogController::class, 'admin'])->name('blog.admin');
    Route::get('/blog/{blog}/tags', [BlogController::class, 'tags'])->name('blog.tags');
    Route::post('/blog/{blog}/tags', [BlogController::class, 'tagsStore'])->name('blog.tags.store');
    Route::resource('blog', BlogController::class)->except(['index', 'show']);

    // Фільтри та користувачі
    Route::resource('filters', FilterController::class)->except(['show']);
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});

/*
|--------------------------------------------------------------------------
| ПУБЛІЧНІ МАРШРУТИ
|--------------------------------------------------------------------------
*/
Route::view('/', 'welcome')->name('welcome');
Route::view('/about', 'site.about')->name('site.about');
Route::view('/contact', 'site.contact')->name('site.contact');
Route::get('/services', [ServiceController::class, 'index'])->name('services');

Route::get('/veterinarians', [VeterinarianController::class, 'index'])->name('veterinarians.index');
Route::get('/veterinarians/{veterinarian}', [VeterinarianController::class, 'show'])->name('veterinarians.show');

Route::get('/country', [CountryController::class, 'index'])->name('country.index');
Route::get('/country/{country}', [CountryController::class, 'show'])->name('country.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/say/{message?}', [SiteController::class, 'say'])->name('site.say');

Route::get('/entry', [SiteController::class, 'entry'])->name('entry.form');
Route::post('/entry', [SiteController::class, 'entryStore'])->name('entry.store');

Route::get('/booking', [SiteController::class, 'booking'])->name('booking.form');
Route::post('/booking', [SiteController::class, 'bookingStore'])->name('booking.store');

Route::get('/stats', [StatsController::class, 'pages'])->name('stats.pages');
Route::get('/stats/detail', [StatsController::class, 'detail'])->name('stats.detail');
Route::get('/stats/veterinarians', [StatsController::class, 'veterinarians'])->name('stats.veterinarians');

// Маршрути входу, реєстрації, виходу (Breeze)
require __DIR__ . '/auth.php';
