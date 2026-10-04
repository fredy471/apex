<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\TrainingController;
use App\Http\Controllers\Public\RegistrationController;
use Illuminate\Support\Facades\Route;

// Route public
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::view('/a-propos', 'public.about')->name('public.about');
Route::view('/faq', 'public.faq')->name('public.faq');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/formations', [TrainingController::class, 'index'])->name('formations.index');
Route::get('/formations/{training}', [TrainingController::class, 'show'])->name('formations.show');
Route::get('/inscription/session/{trainingSession}',[RegistrationController::class, 'create'])->name('registrations.create');
Route::post('/inscription/session/{trainingSession}',[RegistrationController::class, 'store'])->name('registrations.store');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
