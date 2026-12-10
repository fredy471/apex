<?php

namespace App\Http\Controllers\Trainer;

use App\Enums\TrainingSessionsStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Trainer\Concerns\ResolvesTrainer;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use ResolvesTrainer;

    public function index(Request $request): View
    {
        $trainer = $this->trainer($request);

        // Toutes ses sessions, avec le nombre d'étudiants inscrits (inscriptions actives)
        $sessions = $trainer->sessions()
            ->with('training')
            ->withCount(['enrollments as students_count' => fn($q) => $q->active()])
            ->orderBy('start_date')
            ->get();

        $statusOf = fn($s) => $s->status instanceof \BackedEnum ? $s->status->value : (string) $s->status;

        $current = $sessions
            ->filter(fn($s) => $statusOf($s) === TrainingSessionsStatus::EN_COURS->value)
            ->values();

        $upcoming = $sessions
            ->filter(fn($s) => $statusOf($s) === TrainingSessionsStatus::A_VENIR->value
                && $s->start_date && Carbon::parse($s->start_date)->isFuture())
            ->take(5)
            ->values();

        // Étudiants distincts inscrits (actifs) dans ses sessions en cours
        $studentsCount = Enrollment::query()
            ->active()
            ->whereIn('training_session_id', $current->pluck('id'))
            ->distinct()
            ->count('student_id');

        // Formations dans lesquelles il intervient
        $trainings = $sessions->pluck('training')->filter()->unique('id')->values();

        return view('trainer.dashboard', compact('current', 'upcoming', 'studentsCount', 'trainings'));
    }
}
