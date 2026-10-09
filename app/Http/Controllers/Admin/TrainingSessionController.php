<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TrainingSessionFormRequest;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class TrainingSessionController extends Controller
{
    public function index(): View
    {
        $trainingSessions = TrainingSession::with([
            'training',
            'trainer.user',
        ])
            ->withCount('enrollments')
            ->latest('start_date')
            ->get();

        return view(
            'admin.training-sessions.index',
            compact('trainingSessions')
        );
    }

    public function create(): View
    {
        $trainings = Training::orderBy('title')->get();

        $trainers = Trainer::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.training-sessions.create', compact(
            'trainings',
            'trainers'
        ));
    }

    public function createForTraining(Training $training): View
    {
        $trainers = Trainer::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.training-sessions.create', compact('training', 'trainers'));
    }

    public function store(TrainingSessionFormRequest $request): RedirectResponse
    {
        $vallidated = $request->validated();
        TrainingSession::create($vallidated);

        return redirect()
            ->route('admin.training-sessions.index')
            ->with('success', 'La session de formation a été créée avec succès.');
    }

    public function show(TrainingSession $trainingSession): View
    {
        $trainingSession->load([
            'training',
            'trainer.user',
            'enrollments.student.user',
        ])->loadCount('enrollments');

        $registeredCount = $trainingSession->enrollments_count;

        $remainingPlaces = $trainingSession->max_participants !== null
            ? max($trainingSession->max_participants - $registeredCount, 0)
            : null;

        return view('admin.training-sessions.show', compact(
            'trainingSession',
            'registeredCount',
            'remainingPlaces'
        ));
    }

    public function edit(TrainingSession $trainingSession): View
    {
        $trainings = Training::orderBy('title')->get();
        $trainers = Trainer::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.training-sessions.edit', compact('trainingSession', 'trainings', 'trainers'));
    }

    public function update(TrainingSessionFormRequest $request, TrainingSession $trainingSession): RedirectResponse
    {
        $trainingSession->update($request->validated());
        return redirect()
            ->route('admin.training-sessions.show', $trainingSession)
            ->with('success', 'La session de formation a été modifiée avec succès.');
    }

    public function destroy(TrainingSession $trainingSession): RedirectResponse
    {
        if ($trainingSession->enrollments()->exists()) {
            return redirect()->back()->with('error', 'Cette session ne peut pas être supprimée car des etudiants y sont déjà inscrits.');
        }

        try {
            $trainingSession->delete();
            Log::info('session de formation supprime avec success', ['training_session_id' => $trainingSession->id]);
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de la session', [
                'training_session_id' => $trainingSession->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }

        return redirect()
            ->route('admin.training-sessions.index')
            ->with('success', 'La session de formation a été supprimée avec succès.');
    }
}
