<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ContactFormFieldController;
use App\Http\Controllers\Admin\ContactManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/contact-form');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.fields.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('fields', ContactFormFieldController::class);
    Route::post('/fields/{id}', [ContactFormFieldController::class, 'update'])->name('fields.update');
    Route::get('/contacts', [ContactManagementController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{id}', [ContactManagementController::class, 'show'])->name('contacts.show');
    Route::get('/contacts/{id}/edit', [ContactManagementController::class, 'edit'])->name('contacts.edit');
    Route::post('/contacts/{id}', [ContactManagementController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{id}', [ContactManagementController::class, 'destroy'])->name('contacts.destroy');
    Route::post('/contacts/merge', [ContactManagementController::class, 'merge'])->name('contacts.merge');
});
Route::get('/contact-form', [ContactController::class, 'show'])->name('contact.show');
Route::post('/submit-contact', [ContactController::class, 'store'])->name('contact.store');

require __DIR__.'/auth.php';
