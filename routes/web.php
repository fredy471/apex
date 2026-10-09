<?php
//   import public
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Public\AboutController as PublicAboutController;
use App\Http\Controllers\Public\ContactController as PublicContactController;
use App\Http\Controllers\Public\TrainingController as PublicTrainingController;
use App\Http\Controllers\Public\RegistrationController as PublicRegistrationController;

//  import admin
use App\Http\Controllers\Admin\TrainingController as AdminTrainingController;
use App\Http\Controllers\Admin\TrainingSessionController as AdminTrainingSessionController;
use App\Http\Controllers\Admin\TrainerController as AdminTrainerController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use Illuminate\Support\Facades\Route;

// Route public
Route::get('/', [PublicHomeController::class, 'index'])->name('public.home');
Route::view('/a-propos', 'public.about')->name('public.about');
Route::view('/faq', 'public.faq')->name('public.faq');
Route::get('/contact', [PublicContactController::class, 'index'])->name('contact.create');
Route::post('/contact', [PublicContactController::class, 'store'])->name('contact.store');
Route::get('/formations', [PublicTrainingController::class, 'index'])->name('formations.index');
Route::get('/formations/{training}', [PublicTrainingController::class, 'show'])->name('formations.show');
Route::get('/inscription/session/{trainingSession}', [PublicRegistrationController::class, 'create'])->name('registrations.create');
Route::post('/inscription/session/{trainingSession}', [PublicRegistrationController::class, 'store'])->name('registrations.store');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::resource('trainings', AdminTrainingController::class);
    Route::get('trainings/{training}/create', [AdminTrainingController::class, 'create']);

    Route::resource('training-sessions', AdminTrainingSessionController::class);
    Route::get('training-sessions/{training}/create', [AdminTrainingSessionController::class, 'createForTraining'])
        ->name('training-sessions.create');
    Route::post('training-sessions/{training}/create', [AdminTrainingSessionController::class, 'createForTraining'])
        ->name('training-sessions.create');
   

    Route::resource('trainer', AdminTrainerController::class)->except(['edit']);
    
    Route::resource('registration-requests', AdminRegistrationController::class)->only(['index', 'show', 'approve', 'disapprove']);
    Route::post('registration-requests/{registrationRequest}/approve', [AdminRegistrationController::class, 'approve'])->name('registration-requests.approve');
    Route::post('registration-requests/{registrationRequest}/disapprove', [AdminRegistrationController::class, 'disapprove'])->name('registration-requests.disapprove');

    Route::resource('students', AdminStudentController::class)->only(['index', 'show', 'create', 'destroy']);
});

require __DIR__ . '/auth.php';
