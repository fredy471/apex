<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Training;
use Illuminate\View\View;
use App\Services\RegistrationEligibilityService;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Training::query()
            ->whereHas('trainingSessions', function ($query) {
                $query->available();
            });

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $trainings = $query
            ->with([
                'trainingSessions' => function ($query) {
                    $query->available()->orderBy('start_date');
                },
            ])
            ->latest()
            ->get();
        return view('student.trainings.index', compact('trainings'));
    }

    public function show(Training $training, RegistrationEligibilityService $eligibilityService): View
    {
        $training->load([
            'objectives',
            'trainingSessions' => function ($query) {
                $query->upcomingPublic()
                    ->with('trainer.user')
                    ->withCount('enrollments');
            },
        ]);

        $nextSession = $training->trainingSessions->first();
        $result = null;
        if (auth()->check() && auth()->user()->hasRole('student') && $nextSession) {
            $student = auth()->user()->student;
            if ($student) {
                $result = $eligibilityService->check($student, $nextSession);
            }
        }
        return view('student.trainings.show', compact('training', 'nextSession', 'result'));
    }
}
