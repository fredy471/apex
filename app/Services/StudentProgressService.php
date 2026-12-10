<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\ConductLevel;
use App\Enums\CourseResult;
use App\Enums\PaymentStatus;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentProgressService
{
    public const STATUS_UPCOMING = 'a_venir';
    public const STATUS_FINISHED = 'terminee';

    public const MIN_ATTENDANCE_PERCENT = 50;   // présence strictement supérieure à 50 %
    public const PASS_AVERAGE = 10;             // moyenne sur 20 (à confirmer)
    public const MIN_SESSIONS_FOR_CONDUCT = 3;  // doit rester supérieur ou égal à 1

    /**
     * @param Collection $enrollments inscriptions avec trainingSession.training déjà chargées
     * @return array<int, array> indexé par l'identifiant de l'inscription
     */
    public function forEnrollments(Student $student, Collection $enrollments): array
    {
        if ($enrollments->isEmpty()) {
            return [];
        }

        $sessionIds = $enrollments->pluck('training_session_id')->unique()->values();
        $enrollmentIds = $enrollments->pluck('id');

        // 1. Séances réalisées par session
        $held = DB::table('attendance_sessions')
            ->whereIn('training_session_id', $sessionIds)
            ->select('training_session_id', DB::raw('COUNT(*) AS total'))
            ->groupBy('training_session_id')
            ->pluck('total', 'training_session_id');

        // 2. Enregistrements de présence de l'étudiant, comptés par session et par statut
        $attendance = DB::table('attendance_records as ar')
            ->join('attendance_sessions as s', 's.id', '=', 'ar.attendance_session_id')
            ->where('ar.student_id', $student->id)
            ->whereIn('s.training_session_id', $sessionIds)
            ->select('s.training_session_id', 'ar.status', DB::raw('COUNT(*) AS total'))
            ->groupBy('s.training_session_id', 'ar.status')
            ->get()
            ->groupBy('training_session_id');

        // 3. Nombre d'évaluations par session
        $evaluations = DB::table('evaluations')
            ->whereIn('training_session_id', $sessionIds)
            ->select('training_session_id', DB::raw('COUNT(*) AS total'))
            ->groupBy('training_session_id')
            ->pluck('total', 'training_session_id');

        // 4. Notes de l'étudiant : nombre de notes saisies et moyenne, par session
        $notes = DB::table('evaluation_results as er')
            ->join('evaluations as e', 'e.id', '=', 'er.evaluation_id')
            ->where('er.student_id', $student->id)
            ->whereIn('e.training_session_id', $sessionIds)
            ->select('e.training_session_id', DB::raw('COUNT(*) AS noted'), DB::raw('AVG(er.note) AS average'))
            ->groupBy('e.training_session_id')
            ->get()
            ->keyBy('training_session_id');

        // 5. Paiements validés par inscription
        $paid = DB::table('payments')
            ->whereIn('enrollment_id', $enrollmentIds)
            ->where('status', PaymentStatus::VALIDE->value)
            ->select('enrollment_id', DB::raw('SUM(amount) AS total'))
            ->groupBy('enrollment_id')
            ->pluck('total', 'enrollment_id');

        return $enrollments->mapWithKeys(function ($enrollment) use ($held, $attendance, $evaluations, $notes, $paid) {
            $session = $enrollment->trainingSession;
            $sid = $session->id;

            // Présences
            $heldCount = (int) $held->get($sid, 0);
            $rows = $attendance->get($sid, collect())->pluck('total', 'status');
            $onTime = (int) $rows->get(AttendanceStatus::PRESENT->value, 0);
            $late = (int) $rows->get(AttendanceStatus::RETARD->value, 0);
            $attended = $onTime + $late;                    // un retard compte comme présence
            $absent = max(0, $heldCount - $attended);       // absent explicite ou sans enregistrement
            $rate = $heldCount > 0 ? $attended / $heldCount : null;

            // Notes
            $evaluationCount = (int) $evaluations->get($sid, 0);
            $noteRow = $notes->get($sid);
            $noted = (int) ($noteRow->noted ?? 0);
            $average = $noteRow ? round((float) $noteRow->average, 2) : null;

            // Argent : en FCFA, donc des entiers. Le prix figé à l'inscription fait foi.
            $price = (int) ($enrollment->amount
                ?? $session->training->price
                ?? 0);
            $paidTotal = (int) $paid->get($enrollment->id, 0);
            $remaining = max(0, $price - $paidTotal);

            // Statut de la session : valable que le champ soit un texte ou un enum
            $sessionStatus = (string) ($session->status instanceof \BackedEnum ? $session->status->value : $session->status);

            return [$enrollment->id => [
                'held' => $heldCount,
                'attended' => $attended,
                'on_time' => $onTime,
                'late' => $late,
                'absent' => $absent,
                'rate' => $rate,                            // entre 0 et 1, ou null
                'conduct' => $heldCount >= self::MIN_SESSIONS_FOR_CONDUCT
                    ? ConductLevel::fromCounts($late, $heldCount)
                    : null,
                'evaluations' => $evaluationCount,
                'noted' => $noted,
                'average' => $average,
                'result' => $this->result($sessionStatus, $heldCount, $attended, $evaluationCount, $noted, $average),
                'price' => $price,
                'paid' => $paidTotal,
                'remaining' => $remaining,
                'payment_status' => $remaining === 0 ? 'solde' : ($paidTotal > 0 ? 'partiel' : 'impaye'),
            ]];
        })->all();
    }

    private function result(
        string $sessionStatus,
        int $held,
        int $attended,
        int $evaluationCount,
        int $noted,
        ?float $average,
    ): CourseResult {
        if ($sessionStatus === self::STATUS_UPCOMING) {
            return CourseResult::A_VENIR;
        }
        if ($sessionStatus !== self::STATUS_FINISHED) {
            return CourseResult::EN_COURS;
        }
        if ($held === 0) {
            return CourseResult::EN_ATTENTE;         // aucune séance enregistrée : pas de jugement possible
        }
        // Présence strictement supérieure à 50 %, en entiers (pas d'erreur d'arrondi)
        if ($attended * 100 <= self::MIN_ATTENDANCE_PERCENT * $held) {
            return CourseResult::NON_ADMIS;         // la présence suffit à trancher
        }
        if ($evaluationCount === 0 || $noted < $evaluationCount) {
            return CourseResult::EN_ATTENTE;         // notes encore incomplètes
        }

        return $average >= self::PASS_AVERAGE ? CourseResult::ADMIS : CourseResult::NON_ADMIS;
    }
}
