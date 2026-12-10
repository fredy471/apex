<?php

namespace App\Services;

use App\Enums\RegistrationRequestStatus;
use App\Enums\TrainingSessionsStatus;
use App\Models\Enrollment;
use App\Models\RegistrationRequest;
use App\Models\Student;
use App\Models\TrainingSession;
use Illuminate\Database\Eloquent\Builder;

class RegistrationEligibilityService
{
    public static function check(TrainingSession $session, string $email, ?Student $student = null): array
    {

        $email = mb_strtolower(trim($email));

        // Retrouver l'étudiant même s'il n'est pas connecté.
        $studentId = $student?->id
            ?? Student::query()
            ->whereHas('user', fn($q) => $q->where('email', $email))
            ->value('id');

        // 1. Vérifier la disponibilité de la session.
        if (TrainingSession::available()
            ->whereKey($session->id)
            ->doesntExist()
        ) {

            return self::refuse(
                'Cette session de formation a atteint son effectif ou est déjà terminée.'
            );
        }

        // 2. Demande en attente pour la même formation.
        $pending = self::requestsOf($email, $student)
            ->where('status', RegistrationRequestStatus::EN_ATTENTE->value)
            ->whereHas(
                'trainingSession',
                fn($q) =>
                $q->where('training_id', $session->training_id)
            )
            ->exists();

        if ($pending) {
            return self::refuse(
                'Vous avez déjà une demande en attente pour cette formation. Veuillez attendre la réponse avant d\'en soumettre une nouvelle.'
            );
        }

        // Les vérifications d'inscription nécessitent un étudiant identifié.
        if ($studentId !== null) {

            // 3. Déjà inscrit à cette session.
            $enrolledHere = Enrollment::query()
                ->where('student_id', $studentId)
                ->where('training_session_id', $session->id)
                ->active()
                ->exists();

            if ($enrolledHere) {
                return self::refuse('Vous êtes déjà inscrit à cette session.');
            }

            // 4. Une AUTRE session en cours de cette formation est déjà suivie.
            $ongoing = TrainingSession::query()
                ->where('training_id', $session->training_id)
                ->where('status', TrainingSessionsStatus::EN_COURS->value)
                ->whereKeyNot($session->id)
                ->whereHas('enrollments', fn($q) => $q->where('student_id', $studentId)->active())
                ->exists();

            if ($ongoing) {
                return self::refuse('Vous suivez déjà une session en cours de cette formation. Vous devez la terminer avant de vous inscrire à une nouvelle session.');
            }
        }

        // 5. Demande déjà acceptée pour cette session.
        $processedHere = self::requestsOf($email, $student)
            ->where('training_session_id', $session->id)
            ->where('status', RegistrationRequestStatus::TRAITEE->value)
            ->exists();

        if ($processedHere) {
            return self::refuse(
                'Vous avez déjà une demande acceptée pour cette session. Vous avez peut-être annulé votre inscription, mais vous ne pouvez pas soumettre une nouvelle demande pour cette session.'
            );
        }

        return [
            'eligible' => true,
            'message' => null,
        ];
    }

    private static function requestsOf(
        string $email,
        ?Student $student = null
    ): Builder {

        return RegistrationRequest::query()
            ->where(function ($q) use ($email, $student) {
                $q->where('email', $email);

                if ($student !== null) {
                    $q->orWhere('user_id', $student->user_id);
                }
            });
    }

    private static function refuse(string $message): array
    {
        return [
            'eligible' => false,
            'message' => $message,
        ];
    }
}
