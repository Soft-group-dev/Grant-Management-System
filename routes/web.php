<?php

use App\Http\Controllers\GrantFormController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/form', [PageController::class, 'form'])
    ->name('form')
    ->middleware('auth');
Route::get('/results', [PageController::class, 'results'])
    ->name('results')
    ->middleware('auth');
Route::delete('/results/notifications', [PageController::class, 'clearNotifications'])
    ->name('results.notifications.clear')
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::get('/notifications/poll', [PageController::class, 'pollNotifications'])
    ->name('notifications.poll')
    ->middleware(['auth', 'verified', 'role:superadmin']);

Route::post('/grant/ranges', [GrantFormController::class, 'saveRanges'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::post('/grant/assign', [GrantFormController::class, 'assignGrants'])
    ->middleware(['auth', 'verified', 'role:superadmin']);

    Route::resource('grant-application', GrantFormController::class)
    ->except(['store','destroy', 'update'])
    ->middleware(['auth', 'verified', 'role:superadmin,registrator,admin']);
    Route::post('/grant-application', [GrantFormController::class, 'store'])
    ->middleware(['auth', 'verified', ]); 
Route::match(['put', 'patch'], '/grant-application/{id}', [GrantFormController::class, 'update'])
    ->name('grant-application.update')
    ->middleware('auth');
Route::delete('/grant-application/{id}', [GrantFormController::class, 'destroy'])
    ->name('grant-application.destroy')
    ->middleware('auth');
Route::post('/information/faculties', [InformationController::class, 'storeFaculty'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::put('/information/faculties/{faculty}', [InformationController::class, 'updateFaculty'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::delete('/information/faculties/{faculty}', [InformationController::class, 'destroyFaculty'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::post('/information/directions', [InformationController::class, 'storeDirection'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::put('/information/directions/{direction}', [InformationController::class, 'updateDirection'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::delete('/information/directions/{direction}', [InformationController::class, 'destroyDirection'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::post('/information/groups', [InformationController::class, 'storeGroup'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::put('/information/groups/{group}', [InformationController::class, 'updateGroup'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::delete('/information/groups/{group}', [InformationController::class, 'destroyGroup'])
    ->middleware(['auth', 'verified', 'role:superadmin']);
Route::resource('information', InformationController::class)->only(['index', 'store', 'update', 'destroy'])
    ->middleware(['auth', 'verified', 'role:superadmin']);

Route::patch('/grants/{id}/registrar', [GrantFormController::class, 'updateRegistrar'])
    ->middleware(['auth', 'verified', 'role:superadmin,registrator']);
Route::patch('/grants/{id}/admin', [GrantFormController::class, 'updateAdmin'])
    ->middleware(['auth', 'verified', 'role:superadmin,admin']);
Route::patch('/grants/{id}/dean', [GrantFormController::class, 'updateDean'])
    ->middleware(['auth', 'verified', 'role:superadmin,admin']);
Route::get('/grants/{id}/file/{type}', [GrantFormController::class, 'viewFile'])
    ->name('grants.file.preview')
    ->middleware(['auth', 'verified', 'role:superadmin,admin']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')
        ->middleware('role:superadmin,registrator,admin')
        ->name('dashboard');
    Route::get('grant/table', [GrantFormController::class, 'scoredApplications'])
        ->middleware('role:superadmin')
        ->name('tables.basic');
    Route::get('grant/rejected', [GrantFormController::class, 'rejectedApplications'])
        ->middleware('role:superadmin')
        ->name('grant.rejected');
    Route::inertia('others/profile', 'Others/UserProfile')
        ->middleware('role:superadmin')
        ->name('others.profile');
    Route::inertia('pages/blank', 'Pages/BlankPage')
        ->middleware('role:superadmin')
        ->name('pages.blank');
});

Route::middleware(['auth', 'verified', 'role:superadmin'])->group(function () {
    Route::resource('users', UserManagementController::class)->only(['index', 'store', 'update', 'destroy']);
});

require __DIR__.'/settings.php';
