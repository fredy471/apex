<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentFormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::with('user')
            ->withCount('enrollments')
            ->latest()
            ->get();
        return view('admin.students.index', compact('students'));
    }


    public function create(): View
    {
        return view('admin.students.create');
    }

    public function show(Student $student): View
    {
        $student->load([
            'user',
            'enrollments.trainingSession.training',
            'payments',
        ]);
        return view('admin.students.show', compact('student'));
    }

    public function store(StudentFormRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'date_of_birth' => $validated['date_of_birth'],
                'password' => bcrypt('defaultpassword'),
            ]);
            $student = Student::create([
                'user_id' => $user->id,
                'created_by' => auth()->id(),
                'training_session_id' => $validated['training_session_id'],
            ]);

            DB::commit();
            Log::info('Nouvel étudiant créé', ['student_id' => $student->id]);
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Erreur lors de la création de l’étudiant', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Une erreur est survenue lors de la création. Veuillez réessayer.');
        }

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'L’étudiant a été créé avec succès.');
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
