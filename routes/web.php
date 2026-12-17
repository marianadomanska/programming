<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\FilterController;

Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/say/{message?}',
    [SiteController::class, 'say']
)->name('site.say');

Route::get(
    '/entry',
    [SiteController::class, 'entry']
)->name('entry.form');

Route::post(
    '/entry',
    [SiteController::class, 'entryStore']
)->name('entry.store');
Route::view(
    '/about',
    'site.about'
)->name('site.about');

Route::view(
    '/contact',
    'site.contact'
)->name('site.contact');


Route::get('/masters', [SiteController::class, 'masters'])->name('site.masters');

Route::post('/masters', [SiteController::class, 'masterBooking'])->name('masters.booking');
Route::resource('country', CountryController::class);
Route::resource('services', ServiceController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::resource('services', ServiceController::class)
    ->only(['index', 'show']);
Route::get('/stats', [StatsController::class, 'pages'])
->name('stats.pages');
Route::get('/stats/detail', [StatsController::class, 'detail'])
->name('stats.detail');
Route::get('/stats/services', [StatsController::class, 'popularServices'])
    ->name('stats.services');
Route::middleware('auth')->group(function () {
    Route::get('/blog/admin', [BlogController::class, 'admin'])
        ->name('blog.admin');

    Route::get('/blog/{blog}/tags', [BlogController::class, 'tags'])
        ->name('blog.tags');

    Route::post('/blog/{blog}/tags', [BlogController::class, 'tagsStore'])
        ->name('blog.tags.store');

    Route::resource('blog', BlogController::class)
        ->except(['index', 'show']);

    Route::resource('filters', FilterController::class)
        ->except(['show']);
});

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/{blog}', [BlogController::class, 'show'])
    ->name('blog.show');

Route::view('/dashboard', 'dashboard')
    ->middleware('auth')
    ->name('dashboard');

require __DIR__ . '/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [\App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [\App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
});


Route::get('/cabinet', [\App\Http\Controllers\CabinetController::class, 'index'])
    ->middleware('auth')
    ->name('cabinet.index');