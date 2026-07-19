<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicInvitationController;
use App\Http\Controllers\RsvpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('home');

Route::get('/i/{slug}', [PublicInvitationController::class, 'show'])->name('public.invitation.show');
Route::get('/i/{slug}/confirmation', [RsvpController::class, 'create'])->name('public.rsvp.create');
Route::post('/i/{slug}/confirmation', [RsvpController::class, 'store'])->name('public.rsvp.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('invitations', InvitationController::class);
    Route::get('/invitations/{invitation}/confirmations/pdf', [InvitationController::class, 'confirmationsPdf'])->name('invitations.confirmations.pdf');
    Route::post('/invitations/{invitation}/sections', [InvitationController::class, 'storeSection'])->name('invitations.sections.store');
    Route::post('/invitations/{invitation}/programs', [InvitationController::class, 'storeProgram'])->name('invitations.programs.store');
    Route::post('/invitations/{invitation}/assets', [InvitationController::class, 'storeAsset'])->name('invitations.assets.store');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/clients', [AdminController::class, 'clients'])->name('clients');
        Route::get('/invitations', [AdminController::class, 'invitations'])->name('invitations');
        Route::get('/confirmations', [AdminController::class, 'confirmations'])->name('confirmations');
        Route::get('/confirmations/pdf', [AdminController::class, 'confirmationsPdf'])->name('confirmations.pdf');
        Route::get('/templates', [AdminController::class, 'templates'])->name('templates');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
