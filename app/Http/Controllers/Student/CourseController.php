<?php

namespace App\Http\Controllers\Student;

use App\Enums\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Student;
use App\Services\StudentProgressService;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CourseController extends Controller
{
    /** Groupes de « Mes cours », dans l'ordre d'affichage */
    private const GROUPS = [
        'en_cours' => 'En cours',
        'a_venir' => 'À venir',
        'terminee' => 'Terminées',
        'autres' => 'Autres',
    ];

    public function __construct(private readonly StudentProgressService $progress) {}

    public function index(Request $request): View
    {
        $student = $this->student($request);

        $enrollments = $this->enrollments($student)->get();
        $stats = $this->progress->forEnrollments($student, $enrollments);

        $groups = collect(self::GROUPS)
            ->map(function ($label, $status) use ($enrollments) {
                $group = $enrollments->filter(fn($e) => $this->statusOf($e) === $status);
                $startDate = fn($e) => $e->trainingSession->start_date;

                // à venir : la plus proche d'abord ; les autres groupes : la plus récente d'abord
                return ($status === 'a_venir' ? $group->sortBy($startDate) : $group->sortByDesc($startDate))->values();
            })
            ->filter(fn($group) => $group->isNotEmpty());

        return view('student.courses.index', [
            'groups' => $groups,
            'labels' => self::GROUPS,
            'stats' => $stats,
            'remainingTotal' => collect($stats)->sum('remaining'),
        ]);
    }

    public function show(Request $request, string $course): View
    {
        abort_unless(ctype_digit($course), 404);

        $student = $this->student($request);

        // Recherche à travers les inscriptions de l'étudiant : celle d'un autre donne une 404
        $enrollment = $this->enrollments($student)->findOrFail($course);
        $session = $enrollment->trainingSession;

        $stats = $this->progress->forEnrollments($student, collect([$enrollment]))[$enrollment->id];

        // Toutes les séances de la session, avec le statut de CET étudiant.
        // La condition sur l'étudiant est dans la jointure : dans un where(), elle supprimerait
        // les séances sans enregistrement, donc ses absences.
        $attendance = DB::table('attendance_sessions as s')
            ->leftJoin('attendance_records as ar', function ($join) use ($student) {
                $join->on('ar.attendance_session_id', '=', 's.id')
                    ->where('ar.student_id', '=', $student->id);
            })
            ->where('s.training_session_id', $session->id)
            ->orderBy('s.date')
            ->orderBy('s.start_time')
            ->select('s.date', 's.start_time', 's.end_time', 'ar.status')
            ->get()
            ->map(fn($row) => (object) [
                'date' => $row->date,
                'start_time' => $row->start_time,
                'end_time' => $row->end_time,
                // pas d'enregistrement = absent
                'status' => AttendanceStatus::tryFrom((string) $row->status) ?? AttendanceStatus::ABSENT,
            ]);

        $evaluations = DB::table('evaluations as e')
            ->leftJoin('evaluation_results as er', function ($join) use ($student) {
                $join->on('er.evaluation_id', '=', 'e.id')
                    ->where('er.student_id', '=', $student->id);
            })
            ->where('e.training_session_id', $session->id)
            ->orderBy('e.evaluation_date')
            ->select('e.title', 'e.evaluation_date', 'er.note')
            ->get();

        $payments = Payment::where('enrollment_id', $enrollment->id)
            ->orderByDesc('payment_date')
            ->get();

        return view('student.courses.show', compact(
            'enrollment',
            'session',
            'stats',
            'attendance',
            'evaluations',
            'payments'
        ));
    }

    private function enrollments(Student $student): HasMany
    {
        return $student->enrollments()
            ->active()
            ->whereHas('trainingSession')      // exclut les sessions supprimées
            ->with([
                'trainingSession.training' => fn($query) => $query->withTrashed(),
                'trainingSession.trainer.user',
            ]);
    }

    /** État de la session, lu sur training_sessions (l'inscription, elle, reste « active » à vie) */
    private function statusOf($enrollment): string
    {
        $status = $enrollment->trainingSession->status;
        $value = $status instanceof \BackedEnum ? $status->value : (string) $status;

        return array_key_exists($value, self::GROUPS) ? $value : 'autres';
    }

    private function student(Request $request): Student
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        return $student;
    }
}
