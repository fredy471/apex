<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentFormRequest;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Models\TrainingSession;
use App\Enums\PaymentStatus;
use App\Models\Enrollment;
use App\Models\Training;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $trainingId = $request->input('training_id');
        $enrollmentStatus = $request->input('status');

        $students = Student::query()
            ->with([
                'user',
                'session.training',
                'payments' => fn($query) => $query->where('payments.status', PaymentStatus::VALIDE->value),
            ])
            ->withCount('enrollments')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($userQuery) use ($search) {
                    $like = '%' . $search . '%';
                    $userQuery->where('first_name', 'like', $like)
                        ->orWhere('last_name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhereRaw("CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, '')) LIKE ?", [$like]);
                });
            })
            ->when(!empty($trainingId), function ($query) use ($trainingId) {
                $query->whereHas('session', function ($sessionQuery) use ($trainingId) {
                    $sessionQuery->where('training_id', $trainingId);
                });
            })
            ->when(!empty($enrollmentStatus), function ($query) use ($enrollmentStatus) {
                $query->whereHas('enrollments', function ($enrollmentQuery) use ($enrollmentStatus) {
                    $enrollmentQuery->where('status', $enrollmentStatus);
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $trainings = Training::query()->orderBy('title')->get(['id', 'title']);

        return view('admin.students.index', compact(
            'students',
            'trainings',
            'search',
            'trainingId',
            'enrollmentStatus'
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
        return view('admin.students.show', compact('student'));
    }

    public function store(StudentFormRequest $request, TrainingSession $trainingSession): RedirectResponse
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {

            // Verrouillage de la session pour éviter les inscriptions simultanées
            $lockedSession = TrainingSession::whereKey($trainingSession->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Vérification de la disponibilité de la session
            if (!TrainingSession::available()->whereKey($lockedSession->id)->exists()) {
                DB::rollBack();

                return back()->with('error', 'Cette session n’est plus disponible.');
            }

            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'date_of_birth' => $validated['date_of_birth'],
                'password' => bcrypt('defaultpassword'),
            ]);

            // Création du profil étudiant
            $student = Student::create([
                'user_id' => $user->id,
                'created_by' => auth()->id(),
            ]);

            // Création de l'inscription
            $student->enrollments()->create([
                'training_session_id' => $lockedSession->id,
            ]);

            DB::commit();

            Log::info('Nouvel étudiant créé', [
                'student_id' => $student->id,
            ]);

            return back()->with('success', 'L’étudiant a été créé avec succès.');
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Erreur lors de la création de l’étudiant', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Une erreur est survenue lors de la création. Veuillez réessayer.');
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
