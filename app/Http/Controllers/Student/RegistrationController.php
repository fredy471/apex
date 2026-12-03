<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TrainingSession;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Public\RegistrationFormRequest;
use App\Models\RegistrationRequest;
use App\Enums\RegistrationRequestStatus;
use App\Services\RegistrationEligibilityService;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function create(TrainingSession $trainingSession): View
    {
        $user = auth()->user();
        $trainingSession->load([
            'training',
            'trainer.user',
        ]);
        return view('student.registrations.create', compact('trainingSession', 'user'));
    }


    public function store(
        RegistrationFormRequest $request,
        TrainingSession $trainingSession,
        RegistrationEligibilityService $registrationEligibilityService
    ): RedirectResponse {

        // 1. Vérification du honeypot
        if ($request->filled('full')) {
            return back()->with(
                'error',
                'Erreur lors du traitement. Veuillez réessayer.'
            );
        }

        $validated = $request->validated();

        $user = $request->user();
        $student = $user->student;

        if (!$student) {
            abort(403, 'Profil étudiant introuvable.');
        }

        try {
            DB::transaction(function () use (
                $trainingSession,
                $registrationEligibilityService,
                $validated,
                $user,
                $student
            ) {

                // 2. Verrouiller la session
                $session = TrainingSession::query()
                    ->lockForUpdate()
                    ->findOrFail($trainingSession->id);

                // 3. Vérifier l'éligibilité
                $eligibility = $registrationEligibilityService->check(
                    $session,
                    $user->email,
                    $student
                );

                if (!$eligibility['eligible']) {
                    throw new \DomainException($eligibility['message']);
                }

                // 4. Créer la demande
                RegistrationRequest::create([
                    ...$validated,
                    'user_id' => $user->id,
                    'training_session_id' => $session->id,
                    'status' => RegistrationRequestStatus::EN_ATTENTE,
                ]);
            });
        } catch (\DomainException $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Une erreur est survenue lors de votre demande. Veuillez réessayer.'
            );
        }

        return back()->with(
            'success',
            'Votre demande d’inscription a été envoyée avec succès ! Nous vous contacterons bientôt.'
        );
    }
}
