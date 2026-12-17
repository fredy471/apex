<?php

//   import public
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\TrainerController as AdminTrainerController;
use App\Http\Controllers\Admin\TrainingController as AdminTrainingController;
use App\Http\Controllers\Admin\TrainingSessionController as AdminTrainingSessionController;

//  import admin
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AboutController as PublicAboutController;
use App\Http\Controllers\Public\ContactController as PublicContactController;
use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Public\RegistrationController as PublicRegistrationController;
use App\Http\Controllers\Public\TrainingController as PublicTrainingController;

// import student
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;
use App\Http\Controllers\Student\RecordController as StudentRecordController;
use App\Http\Controllers\Student\RegistrationController as StudentRegistrationController;
use App\Http\Controllers\Student\TrainingController as StudentTrainingController;
use App\Http\Controllers\FedaPayWebhookController;

// import trainer
use App\Http\Controllers\Trainer\AttendanceRecordController;
use App\Http\Controllers\Trainer\AttendanceSessionController;
use App\Http\Controllers\Trainer\DashboardController as TrainerDashboardController;
use App\Http\Controllers\Trainer\EvaluationController;
use App\Http\Controllers\Trainer\SessionController as TrainerSessionController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route public
Route::get('/', [PublicHomeController::class, 'index'])->name('public.home');
Route::get('/a-propos', [PublicAboutController::class, 'index'])->name('public.about');
Route::view('/faq', 'public.faq')->name('public.faq');
Route::get('/contact', [PublicContactController::class, 'index'])->name('contact.create');
Route::post('/contact', [PublicContactController::class, 'store'])->name('contact.store');
Route::get('/formations', [PublicTrainingController::class, 'index'])->name('formations.index');
Route::get('/formations/{training}', [PublicTrainingController::class, 'show'])->name('formations.show');
Route::get('/inscription/session/{trainingSession}', [PublicRegistrationController::class, 'create'])->name('registrations.create');
Route::post('/inscription/session/{trainingSession}', [PublicRegistrationController::class, 'store'])->name('registrations.store');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    if ($user->hasRole('trainer')) {
        return redirect()->route('trainer.dashboard');
    }
    if ($user->hasRole('student')) {
        return redirect()->route('student.dashboard');   // ou student.courses.index selon votre groupe
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')->group(function () {

        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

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

Route::middleware(['auth', 'role:trainer'])
    ->prefix('trainer')->name('trainer.')->group(function () {
        Route::get('dashboard', [TrainerDashboardController::class, 'index'])->name('dashboard');

        Route::get('sessions', [TrainerSessionController::class, 'index'])->name('sessions.index');
        Route::get('sessions/{session}', [TrainerSessionController::class, 'show'])
            ->whereNumber('session')->name('sessions.show');

        // Séances : création uniquement (ni modification ni suppression)
        Route::get('sessions/{session}/attendance/create', [AttendanceSessionController::class, 'create'])
            ->whereNumber('session')->name('attendance.create');
        Route::post('sessions/{session}/attendance', [AttendanceSessionController::class, 'store'])
            ->whereNumber('session')->name('attendance.store');
        Route::get('sessions/{session}/attendance/{attendanceSession}', [AttendanceSessionController::class, 'show'])
            ->whereNumber(['session', 'attendanceSession'])->name('attendance.show');

        // Lignes de présence : ajouter, modifier le statut, retirer un étudiant
        Route::post('sessions/{session}/attendance/{attendanceSession}/records', [AttendanceRecordController::class, 'store'])
            ->whereNumber(['session', 'attendanceSession'])->name('attendance.records.store');
        Route::patch('sessions/{session}/attendance/{attendanceSession}/records/{record}', [AttendanceRecordController::class, 'update'])
            ->whereNumber(['session', 'attendanceSession', 'record'])->name('attendance.records.update');
        Route::delete('sessions/{session}/attendance/{attendanceSession}/records/{record}', [AttendanceRecordController::class, 'destroy'])
            ->whereNumber(['session', 'attendanceSession', 'record'])->name('attendance.records.destroy');

        // Évaluations : création uniquement (ni modification ni suppression)
        Route::get('sessions/{session}/evaluations', [EvaluationController::class, 'index'])
            ->whereNumber('session')->name('evaluations.index');
        Route::get('sessions/{session}/evaluations/create', [EvaluationController::class, 'create'])
            ->whereNumber('session')->name('evaluations.create');
        Route::post('sessions/{session}/evaluations', [EvaluationController::class, 'store'])
            ->whereNumber('session')->name('evaluations.store');
        Route::get('sessions/{session}/evaluations/{evaluation}', [EvaluationController::class, 'show'])
            ->whereNumber(['session', 'evaluation'])->name('evaluations.show');
        Route::put('sessions/{session}/evaluations/{evaluation}/results', [EvaluationController::class, 'saveResults'])
            ->whereNumber(['session', 'evaluation'])->name('evaluations.results.save');
    });

Route::middleware(['auth', 'role:student'])
    ->prefix('student')->name('student.')->group(function () {
        Route::resource('trainings', StudentTrainingController::class)->only(['index', 'show']);
        Route::get('/dashboard', [StudentCourseController::class, 'index'])->name('dashboard');
        Route::view('/faq', 'student.contact')->name('contact');

        // Demandes d'inscription
        Route::get('registrations', [StudentRegistrationController::class, 'index'])->name('registrations.index');
        Route::get('trainings/sessions/{trainingSession}/register', [StudentRegistrationController::class, 'create'])->name('registrations.create');
        Route::post('trainings/sessions/{trainingSession}/register', [StudentRegistrationController::class, 'store'])->name('registrations.store');
        Route::delete('registrations/{registration}', [StudentRegistrationController::class, 'destroy'])->name('registrations.destroy');
        Route::get('record', [\App\Http\Controllers\Student\RecordController::class, 'download'])->name('record.download');
        Route::resource('courses', StudentCourseController::class)->only(['index', 'show']);
        Route::get('payments', [StudentPaymentController::class, 'index'])->name('payments.index');

        Route::get('courses/{course}/pay', [StudentPaymentController::class, 'create'])->whereNumber('course')->name('payments.create');
        Route::post('courses/{course}/pay', [StudentPaymentController::class, 'store'])->whereNumber('course')->name('payments.store');
        Route::get('payments/{payment}', [StudentPaymentController::class, 'show'])->whereNumber('payment')->name('payments.show');
        Route::get('payments/{payment}/status', [StudentPaymentController::class, 'status'])->whereNumber('payment')->middleware('throttle:30,1')->name('payments.status');
        Route::get('payments/{payment}/return', [StudentPaymentController::class, 'returned'])->whereNumber('payment')->name('payments.return');
        Route::get('payments/{payment}/failed', [StudentPaymentController::class, 'failed'])->whereNumber('payment')->name('payments.failed');
        Route::get('payments/{payment}/return', [StudentPaymentController::class, 'returned'])->whereNumber('payment')->name('payments.return');
    });
Route::post('/webhooks/fedapay', FedaPayWebhookController::class)
    ->middleware('throttle:120,1')
    ->name('webhooks.fedapay');


require __DIR__ . '/auth.php';
