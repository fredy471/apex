<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentFormRequest;
use Illuminate\Http\RedirectResponse;
use App\Mail\RegistrationRequestApproved;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\TrainingSession;
use App\Enums\PaymentStatus;
use App\Services\RegistrationEligibilityService;
use App\Models\Training;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use App\Enums\EnrollmentStatus;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $trainingId = $request->input('training_id');

        $students = Student::query()
            ->with([
                'user',
                'sessions.training',
                'payments' => fn($query) => $query
                    ->where('payments.status', PaymentStatus::VALIDE->value),
            ])
            ->withCount('enrollments')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($userQuery) use ($search) {
                    $like = '%' . $search . '%';

                    $userQuery->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhereRaw(
                            "CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, '')) LIKE ?",
                            [$like]
                        );
                });
            })
            ->when(!empty($trainingId), function ($query) use ($trainingId) {
                $query->whereHas('sessions', function ($sessionQuery) use ($trainingId) {
                    $sessionQuery->where('training_id', $trainingId);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $trainings = Training::query()
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('admin.students.index', compact(
            'students',
            'trainings',
            'search',
            'trainingId'
        ));
    }

    public function create(TrainingSession $trainingSession): View
    {
        if (!TrainingSession::available()->where('id', $trainingSession->id)->exists()) {
            abort(403, 'Oups! Cette session n’est plus disponible pour les inscriptions.');
        }

        return view('admin.students.create', compact('trainingSession'));
    }

    public function show(Student $student): View
    {
        $student->load([
            'user',
            'enrollments.trainingSession.training',
            'payments' => fn($query) => $query->where('payments.status', PaymentStatus::VALIDE->value),
        ]);

        $evaluations = Evaluation::query()
            ->whereIn(
                'training_session_id',
                $student->enrollments()->select('training_session_id')
            )
            ->with([
                'trainingSession.training',
                'evaluationResults' => fn($query) => $query->where('student_id', $student->id),
            ])
            ->orderBy('evaluation_date')
            ->orderBy('id')
            ->get();

        return view('admin.students.show', compact('student', 'evaluations'));
    }

    public function store(
        StudentFormRequest $request,
        TrainingSession $trainingSession
    ): RedirectResponse {

        $validated = $request->validated();

        try {
            $user = DB::transaction(function () use ($trainingSession, $validated) {

                // 1. Verrouiller la session
                $lockedSession = TrainingSession::query()
                    ->lockForUpdate()
                    ->findOrFail($trainingSession->id);

                // 2. Vérifier l'éligibilité
                $eligibility = RegistrationEligibilityService::check(
                    $lockedSession,
                    $validated['email']
                );

                if (!$eligibility['eligible']) {
                    throw new \DomainException($eligibility['message']);
                }

                $training = $lockedSession->training()
                    ->lockForUpdate()
                    ->firstOrFail();

                // 3. Créer le compte utilisateur
                $user = User::create([
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'date_of_birth' => $validated['date_of_birth'],
                    'password' => Hash::make(Str::random(20)),
                ]);
                $user->assignRole('student');

                // 4. Créer le profil étudiant
                $student = Student::create([
                    'user_id' => $user->id,
                    'created_by' => auth()->id(),
                ]);

                // 5. Créer l'inscription
                $student->enrollments()->create([
                    'training_session_id' => $lockedSession->id,
                    'status' => EnrollmentStatus::ACTIVE,
                    'amount' => $training->price,
                ]);


                Log::info('Nouvel étudiant créé', [
                    'student_id' => $student->id,
                ]);

                return $user;
            });

            $url = route('password.reset', [
                'token' => Password::broker()->createToken($user),
                'email' => $user->email,
            ]);

            Mail::to($user->email)->queue(
                new RegistrationRequestApproved(
                    firstName: $user->first_name,
                    trainingTitle: $trainingSession->training->title,
                    startDate: $trainingSession->start_date->toDateString(),
                    endDate: $trainingSession->end_date->toDateString(),
                    url: $url,
                    isNewAccount: true,
                )
            );

            return back()->with(
                'success',
                'L’étudiant a été créé avec succès.'
            );
        } catch (\DomainException $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Une erreur est survenue lors de la création. Veuillez réessayer.'
            );
        }
    }
    public function destroy(Student $student): RedirectResponse
    {
        if ($student->enrollments()->exists()) {
            return back()->with(
                'error',
                'Impossible de supprimer cet étudiant : il est déjà inscrit à une session de formation.'
            );
        }

        DB::beginTransaction();

        try {
            $user = $student->user;
            $student->delete();
            if ($user) {
                $user->update([
                    'is_active' => false,
                ]);
            }
            DB::commit();
            Log::info('Étudiant supprimé', ['student_id' => $student->id, 'user_id' => $user?->id,]);
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Erreur lors de la suppression de l’étudiant', [
                'student_id' => $student->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with(
                'error',
                'Une erreur est survenue lors de la suppression. Veuillez réessayer.'
            );
        }

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'L’étudiant a été supprimé avec succès.');
    }
}
