<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CabinetController;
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
| ЗАХИЩЕНІ МАРШРУТИ (потрібен вхід; конкретні права перевіряють політики)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Електронний кабінет
    Route::get('/cabinet', [CabinetController::class, 'index'])->name('cabinet');

    // Профіль
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Керування ветеринарами (VeterinarianPolicy)
    Route::get('/veterinarians/admin', [VeterinarianController::class, 'admin'])
        ->name('veterinarians.admin');
    Route::get('/veterinarians/{veterinarian}/services', [VeterinarianServiceController::class, 'edit'])
        ->name('veterinarians.services.edit');
    Route::put('/veterinarians/{veterinarian}/services', [VeterinarianServiceController::class, 'update'])
        ->name('veterinarians.services.update');
    Route::resource('veterinarians', VeterinarianController::class)
        ->except(['index', 'show']);

    // Керування блогом (BlogPolicy)
    Route::get('/blog/admin', [BlogController::class, 'admin'])->name('blog.admin');
    Route::get('/blog/{blog}/tags', [BlogController::class, 'tags'])->name('blog.tags');
    Route::post('/blog/{blog}/tags', [BlogController::class, 'tagsStore'])->name('blog.tags.store');
    Route::resource('blog', BlogController::class)->except(['index', 'show']);

    // Фільтри
    Route::resource('filters', FilterController::class)->except(['show']);
});


Route::middleware(['auth', 'permission:manageCountries'])->group(function () {
    Route::resource('country', CountryController::class)
        ->except(['index', 'show']);
});


Route::middleware(['auth', 'permission:viewStats'])->group(function () {
    Route::get('/stats', [StatsController::class, 'pages'])->name('stats.pages');
    Route::get('/stats/detail', [StatsController::class, 'detail'])->name('stats.detail');
    Route::get('/stats/veterinarians', [StatsController::class, 'veterinarians'])->name('stats.veterinarians');
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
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

// Маршрути входу, реєстрації, виходу
require __DIR__ . '/auth.php';
