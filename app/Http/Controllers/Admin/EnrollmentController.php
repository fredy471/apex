<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Contracts\View\View;
use App\Models\Student;
use App\Models\TrainingSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Enums\TrainingSessionsStatus;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $enrollments = Enrollment::with([
            'student.user',
            'trainingSession.training',
        ])->latest()->get();

        return view('admin.enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'training_session_id' => ['required', 'exists:training_sessions,id'],
        ]);

        $student = Student::findOrFail($validated['student_id']);

        $trainingSession = TrainingSession::withCount('enrollments')
            ->findOrFail($validated['training_session_id']);

        if ($trainingSession->status !== TrainingSessionsStatus::OUVERTE) {
            return back()->with(
                'error',
                'Cette session n’accepte pas de nouvelles inscriptions.'
            );
        }

        if (
            $trainingSession->max_participants !== null &&
            $trainingSession->enrollments_count >= $trainingSession->max_participants
        ) {
            return back()->with(
                'error',
                'Cette session a atteint sa capacité maximale.'
            );
        }

        if ($student->enrollments()
            ->where('training_session_id', $trainingSession->id)
            ->exists()
        ) {
            return back()->with(
                'error',
                'Cet étudiant est déjà inscrit à cette session.'
            );
        }

        DB::transaction(function () use ($student, $trainingSession) {
            Enrollment::create([
                'student_id' => $student->id,
                'training_session_id' => $trainingSession->id,
            ]);
        });

        return redirect()
            ->route('admin.enrollments.index')
            ->with('success', 'L’étudiant a été inscrit avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
