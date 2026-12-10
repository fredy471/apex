<?php

namespace App\Http\Controllers\Trainer\Concerns;

use App\Enums\TrainingSessionsStatus;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\TrainingSession;
use Illuminate\Http\Request;



trait ResolvesTrainer
{
    public const WRITE_GRACE_DAYS = 7;

    protected function trainer(Request $request): Trainer
    {
        $trainer = $request->user()->trainer;
        abort_unless($trainer, 403, 'Profil formateur introuvable.');

        return $trainer;
    }

    /** Session attribuée à CE formateur : celle d'un collègue ou un identifiant inexistant donne une 404. */
    protected function ownSession(Request $request, string $id): TrainingSession
    {
        abort_unless(ctype_digit($id), 404);

        return $this->trainer($request)->sessions()->findOrFail($id);
    }

    /** Séance d'une session du formateur : on la cherche à travers la session déjà vérifiée. */
    protected function ownAttendanceSession(Request $request, string $session, string $id): array
    {
        abort_unless(ctype_digit($id), 404);

        $trainingSession = $this->ownSession($request, $session);

        return [$trainingSession, $trainingSession->attendanceSessions()->findOrFail($id)];
    }

    protected function statusOf(TrainingSession $session): string
    {
        return $session->status instanceof \BackedEnum ? $session->status->value : (string) $session->status;
    }

    /** Séances, présences et notes ne se saisissent que sur une session en cours. */
    protected function isOngoing(TrainingSession $session): bool
    {
        return $this->statusOf($session) === TrainingSessionsStatus::EN_COURS->value;
    }

    protected function fullName(?Student $student): string
    {
        $user = $student?->user;
        $name = trim(($user?->last_name ?? '') . ' ' . ($user?->first_name ?? ''));

        return $name !== '' ? $name : 'Étudiant supprimé';
    }

    protected function ownEvaluation(Request $request, string $session, string $id): array
    {
        abort_unless(ctype_digit($id), 404);

        $trainingSession = $this->ownSession($request, $session);

        return [$trainingSession, $trainingSession->evaluations()->findOrFail($id)];
    }

    /** Création d'évaluations et saisie de notes. Un seul endroit à modifier si la règle change. */

    protected function canGrade(TrainingSession $session): bool
    {
        return $this->isWritable($session);
    }


    /** Saisie permise : session en cours, ou terminée depuis moins de WRITE_GRACE_DAYS jours. */
    protected function isWritable(TrainingSession $session): bool
    {
        $status = $this->statusOf($session);

        if ($status === TrainingSessionsStatus::EN_COURS->value) {
            return true;
        }

        return $status === TrainingSessionsStatus::TERMINEE->value
            && $session->end_date
            && \Illuminate\Support\Carbon::parse($session->end_date)->addDays(self::WRITE_GRACE_DAYS)->endOfDay()->isFuture();
    }
}
