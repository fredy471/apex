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
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// import trainer
// use App\Http\Controllers\Trainer\DashboardController as TrainerDashboardController;
// use App\Http\Controllers\Trainer\TrainingController as TrainerTrainingController;
// use App\Http\Controllers\Trainer\TrainingSessionController as TrainerTrainingSessionController;
// // import student
// use App\Http\Controllers\Student\DashboardController as StudentDashboardController;

// import student
use App\Http\Controllers\Student\TrainingController as StudentTrainingController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\RegistrationController as StudentRegistrationController;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;
use App\Http\Controllers\Student\RecordController as StudentRecordController;
use Illuminate\Support\Facades\Route;

// Route public
Route::get('/', [PublicHomeController::class, 'index'])->name('public.home');
Route::get('/a-propos', [PublicAboutController::class, 'index'])->name('public.about');
Route::get('/faq', [PublicAboutController::class, 'faq'])->name('public.faq');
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

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('trainings', AdminTrainingController::class);
    Route::post('trainings/{training}/sessions', [AdminTrainingSessionController::class, 'store'])
        ->name('trainings.sessions.store');

    Route::resource('training-sessions', AdminTrainingSessionController::class);
    Route::get('training-sessions/{trainingSession}/students/create', [AdminStudentController::class, 'create'])
        ->name('training-sessions.students.create');
    Route::post('/training-sessions/{trainingSession}/students', [AdminStudentController::class, 'store'])
        ->name('training-sessions.students.store');

    Route::get('training-sessions/{trainingSession}/annulate', [AdminTrainingSessionController::class, 'annulate'])->name('training-sessions.annulate');

    Route::resource('trainers', AdminTrainerController::class)->except(['edit']);

    Route::resource('registration-requests', AdminRegistrationController::class)
        ->only(['index', 'show']);
    Route::get('registration-requests/{registrationRequest}/approve', [AdminRegistrationController::class, 'approve'])->name('registration-requests.approve');
    Route::post('registration-requests/{registrationRequest}/approve', [AdminRegistrationController::class, 'approve'])->name('registration-requests.approve');
    Route::get('registration-requests/{registrationRequest}/disapprove', [AdminRegistrationController::class, 'disapprove'])->name('registration-requests.disapprove');
    Route::post('registration-requests/{registrationRequest}/disapprove', [AdminRegistrationController::class, 'disapprove'])->name('registration-requests.disapprove');

    Route::resource('students', AdminStudentController::class)->only(['index', 'show', 'create', 'destroy']);
});

// Route::middleware(['auth', 'role:trainer'])->name('trainer.')->group(function () {
//     Route::get('/trainer/dashboard', [TrainerDashboardController::class, 'index'])->name('dashboard');
//     Route::resource('trainings', TrainerTrainingController::class);
//     Route::resource('training-sessions', TrainerTrainingSessionController::class);
//     Route::resource('registration-requests', TrainerRegistrationController::class)->only(['index', 'show']);
// });

Route::middleware(['auth', 'role:student'])
    ->prefix('student')->name('student.')->group(function () {
        Route::resource('trainings', StudentTrainingController::class)->only(['index', 'show']);
        Route::resource('courses', StudentCourseController::class)->only(['index', 'show']);

        // Demandes d'inscription
        Route::get('/registrations/create/{trainingSession}', [StudentRegistrationController::class, 'create'])
        ->name('registrations.create');
        Route::post('/registrations/{trainingSession}', [StudentRegistrationController::class, 'store'])
            ->name('registrations.store');
        Route::get('payments', [StudentPaymentController::class, 'index'])->name('payments.index');
        Route::get('record', [StudentRecordController::class, 'download'])->name('record.download');
        Route::resource('courses', StudentCourseController::class)->only(['index', 'show']);
    });

require __DIR__ . '/auth.php';
