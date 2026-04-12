<?php

use App\Http\Controllers\GrantFormController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;


Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/form', [PageController::class, 'form'])->name('form')->middleware('auth');
Route::get('/results', [PageController::class, 'results'])->name('results')->middleware('auth');

Route::post('/grant/ranges', [GrantFormController::class, 'saveRanges']);
Route::post('/grant/assign', [GrantFormController::class, 'assignGrants']);

Route::resource('grant-application', GrantFormController::class)->middleware('auth');

Route::patch('/grants/{id}/registrar', [GrantFormController::class, 'updateRegistrar']);
Route::patch('/grants/{id}/admin', [GrantFormController::class, 'updateAdmin']);
Route::patch('/grants/{id}/dean', [GrantFormController::class, 'updateDean']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
