<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use App\Models\Training;
use Illuminate\Http\Request;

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
        return view('public.formations.index', compact('trainings'));
    }

    public function show(Training $training): View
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

        return view(
            'public.formations.show',
            compact('training', 'nextSession')
        );
    }
}
