<?php

namespace App\Http\Controllers\Trainer;

use App\Enums\AttendanceStatus;
use App\Enums\TrainingSessionsStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Trainer\Concerns\ResolvesTrainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SessionController extends Controller
{
    use ResolvesTrainer;

    public function index(Request $request): View
    {
        $sessions = $this->trainer($request)->sessions()
            ->with('training')
            ->withCount(['enrollments as students_count' => fn($q) => $q->active()])
            ->orderByDesc('start_date')
            ->get();

        $known = [TrainingSessionsStatus::EN_COURS->value, TrainingSessionsStatus::A_VENIR->value, 'terminee'];

        $groups = collect([
            'En cours' => fn($s) => $this->statusOf($s) === TrainingSessionsStatus::EN_COURS->value,
            'À venir' => fn($s) => $this->statusOf($s) === TrainingSessionsStatus::A_VENIR->value,
            'Terminées' => fn($s) => $this->statusOf($s) === 'terminee',
            'Autres' => fn($s) => ! in_array($this->statusOf($s), $known, true),
        ])
            ->map(fn($filter) => $sessions->filter($filter)->values())
            ->filter(fn($items) => $items->isNotEmpty());

        return view('trainer.sessions.index', compact('groups'));
    }

    public function show(Request $request, string $session): View
    {
        $trainingSession = $this->ownSession($request, $session)->load('training');

        $enrollments = $trainingSession->enrollments()->active()->with('student.user')->get();

        $attendanceSessions = $trainingSession->attendanceSessions()
            ->withCount('attendanceRecords')
            ->orderByDesc('date')->orderByDesc('start_time')
            ->get();

        $held = $attendanceSessions->count();

        // Présences par étudiant (présent ou en retard), en une requête
        $attendance = DB::table('attendance_records as ar')
            ->join('attendance_sessions as s', 's.id', '=', 'ar.attendance_session_id')
            ->where('s.training_session_id', $trainingSession->id)
            ->whereIn('ar.status', [AttendanceStatus::PRESENT->value, AttendanceStatus::RETARD->value])
            ->select(
                'ar.student_id',
                DB::raw('COUNT(*) AS attended'),
                DB::raw("SUM(CASE WHEN ar.status = '" . AttendanceStatus::RETARD->value . "' THEN 1 ELSE 0 END) AS late")
            )
            ->groupBy('ar.student_id')
            ->get()->keyBy('student_id');

        // Moyennes par étudiant, en une requête
        $averages = DB::table('evaluation_results as er')
            ->join('evaluations as e', 'e.id', '=', 'er.evaluation_id')
            ->where('e.training_session_id', $trainingSession->id)
            ->select('er.student_id', DB::raw('AVG(er.note) AS average'))
            ->groupBy('er.student_id')
            ->get()->keyBy('student_id');

        $students = $enrollments->map(function ($enrollment) use ($attendance, $averages, $held) {
            $a = $attendance->get($enrollment->student_id);
            $m = $averages->get($enrollment->student_id);
            $attended = (int) ($a->attended ?? 0);

            return (object) [
                'name' => $this->fullName($enrollment->student),
                'email' => $enrollment->student?->user?->email,
                'attended' => $attended,
                'late' => (int) ($a->late ?? 0),
                'rate' => $held > 0 ? $attended / $held : null,
                'average' => $m ? round((float) $m->average, 2) : null,
            ];
        })->sortBy(fn($s) => mb_strtolower($s->name))->values();

        return view('trainer.sessions.show', [
            'session' => $trainingSession,
            'students' => $students,
            'attendanceSessions' => $attendanceSessions,
            'held' => $held,
            'canWrite' => $this->isWritable($trainingSession),
        ]);
    }
}
