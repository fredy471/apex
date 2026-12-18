<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Enums\RegistrationRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\RegistrationRequest;
use App\Models\Training;
use App\Models\TrainingSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use LogicException;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('period', '6months');

        $startDate = match ($period) {
            '12months' => now()->subMonths(11)->startOfMonth(),
            'year' => now()->startOfYear(),
            default => now()->subMonths(5)->startOfMonth(),
        };

        // 1. Sessions presque complètes
        $fullSessions = TrainingSession::with('training')
            ->where('start_date', '>=', now())
            ->where('max_participants', '>', 0)
            ->whereHas('enrollments', function ($query) {
                $query->where('status', EnrollmentStatus::ACTIVE->value);
            })
            ->withCount([
                'enrollments as enrollments_count' => function ($query) {
                    $query->where('status', EnrollmentStatus::ACTIVE->value);
                },
            ])
            ->get()
            ->map(function ($session) {
                $session->percentage = round(
                    ($session->enrollments_count / $session->max_participants) * 100
                );

                $session->remaining = max(
                    0,
                    $session->max_participants - $session->enrollments_count
                );

                return $session;
            })
            ->sort(function ($a, $b) {
                return ($b->percentage <=> $a->percentage)
                    ?: ($a->remaining <=> $b->remaining);
            })
            ->take(5);

        // 2. Dernières inscriptions validées/confirmées
        $recentInscriptions = Enrollment::with(['trainingSession.training', 'student.user'])
            ->where('status', EnrollmentStatus::ACTIVE)
            ->latest()
            ->take(5)
            ->get();

        // 3. Demandes d'inscription en attente (pour le tableau d'action rapide)
        $pendingInscriptions = RegistrationRequest::with('trainingSession.training')
            ->where('status', RegistrationRequestStatus::EN_ATTENTE->value)
            ->latest()
            ->take(5)
            ->get();

        // 4. Statistiques globales (KPIs du haut de la maquette)
        $totalUsers = User::count();
        $totalTrainings = Training::count();
        $totalSessions = TrainingSession::count();

        // 5. CHART 1 : EVOLUTION MENSUELLE DES INSCRIPTIONS

        $monthExpression = match (DB::getDriverName()) {
            'pgsql' => "TO_CHAR(COALESCE(enrolled_at, created_at), 'YYYY-MM')",
            'sqlite' => "strftime('%Y-%m', COALESCE(enrolled_at, created_at))",
            'mysql', 'mariadb' => "DATE_FORMAT(COALESCE(enrolled_at, created_at), '%Y-%m')",
            'sqlsrv' => "FORMAT(COALESCE(enrolled_at, created_at), 'yyyy-MM')",
            default => throw new LogicException('Unsupported database driver for the enrollment chart.'),
        };

        $monthlyEnrollments = Enrollment::query()
            ->where('status', EnrollmentStatus::ACTIVE->value)
            ->whereBetween(
                DB::raw('COALESCE(enrolled_at, created_at)'),
                [$startDate, now()->endOfDay()]
            )
            ->selectRaw("$monthExpression as month")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        // Génération de tous les mois de la période.
        // Les mois sans inscription auront une valeur de 0.
        $months = collect();
        $currentMonth = Carbon::parse($startDate)->startOfMonth();

        while ($currentMonth <= now()->startOfMonth()) {
            $monthKey = $currentMonth->format('Y-m');
            $months->push([
                'label' => $currentMonth->locale('fr')->translatedFormat('M Y'),
                'total' => (int) ($monthlyEnrollments[$monthKey] ?? 0),
            ]);
            $currentMonth->addMonth();
        }

        $enrollmentChartLabels = $months->pluck('label')->values();
        $enrollmentChartData = $months->pluck('total')->values();

        // 6. CHART 2 : REPARTITION DES DEMANDES D'INSCRIPTION
        // Comptage de toutes les demandes par statut.

        $requestStats = RegistrationRequest::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // Les labels et les valeurs sont dans le même ordre.
        $requestChartLabels = ['En attente', 'Traitées', 'Rejetées'];

        $requestChartData = [
            (int) ($requestStats[RegistrationRequestStatus::EN_ATTENTE->value] ?? 0),
            (int) ($requestStats[RegistrationRequestStatus::TRAITEE->value] ?? 0),
            (int) ($requestStats[RegistrationRequestStatus::REJETEE->value] ?? 0),
        ];

        // 7. CHART 3 : APPRENANTS PAR FORMATION

        // COUNT DISTINCT évite de compter plusieurs fois
        // le même apprenant dans une même formation.

        $studentsByTraining = DB::table('enrollments')
            ->join('training_sessions', 'enrollments.training_session_id', '=', 'training_sessions.id')
            ->join('trainings', 'training_sessions.training_id', '=', 'trainings.id')
            ->where('enrollments.status', EnrollmentStatus::ACTIVE->value)
            ->select('trainings.id', 'trainings.title')
            ->selectRaw('COUNT(DISTINCT enrollments.student_id) as total')
            ->groupBy('trainings.id', 'trainings.title')
            ->orderByDesc('total')
            ->get();

        $trainingChartLabels = $studentsByTraining
            ->pluck('title')
            ->values();

        $trainingChartData = $studentsByTraining
            ->pluck('total')
            ->map(fn ($total) => (int) $total)
            ->values();

        return view('admin.dashboard', compact(
            'period',
            'startDate',
            'fullSessions',
            'recentInscriptions',
            'pendingInscriptions',
            'totalUsers',
            'totalTrainings',
            'totalSessions',
            'enrollmentChartLabels',
            'enrollmentChartData',
            'requestChartLabels',
            'requestChartData',
            'trainingChartLabels',
            'trainingChartData'
        ));
    }
}
