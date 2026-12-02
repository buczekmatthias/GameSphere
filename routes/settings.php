<?php

use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::redirect('settings', '/settings/profile')->middleware('auth');

Route::middleware('auth')->name('settings.')->group(function () {

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('settings/profile/update-avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update.picture');
    Route::patch('settings/profile/remove-avatar', [ProfileController::class, 'removeAvatar'])->name('profile.update.picture.remove');
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('settings/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('settings/appearance', function () {
        return Inertia::render('app/settings/Appearance');
    })->name('appearance');
});
