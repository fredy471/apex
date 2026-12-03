<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\RegistrationRequest;
use App\Http\Requests\Public\RegistrationFormRequest;
use App\Models\TrainingSession;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use App\Services\RegistrationEligibilityService;
use Illuminate\Support\Facades\DB;
use App\Enums\RegistrationRequestStatus;
use Illuminate\Validation\ValidationException;


class RegistrationController extends Controller
{
    /**
     * Affiche le formulaire d'inscription pour une formation spécifique.
     */
    public function create(TrainingSession $trainingSession): View
    {
        $trainingSession->load('training', 'trainer');
        return view('public.registrations.create', compact('trainingSession'));
    }

    /**
     * Traite les informations et enregistre la demande d'inscription.
     */


    public function store(RegistrationFormRequest $request, TrainingSession $trainingSession): RedirectResponse
    {
        if ($request->filled('full')) {
            return back()->with(
                'error',
                'Erreur lors du traitement. Veuillez réessayer.'
            );
        }
        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated, $trainingSession) {

                // Verrouiller la session
                $session = TrainingSession::query()
                    ->lockForUpdate()
                    ->findOrFail($trainingSession->id);

                // Vérifier l'éligibilité
                $eligibility = RegistrationEligibilityService::check(
                    $session,
                    $validated['email']
                );

                if (!$eligibility['eligible']) {
                    throw ValidationException::withMessages([
                        'email' => $eligibility['message'],
                    ]);
                }

                // Créer la demande
                RegistrationRequest::create([
                    ...$validated,
                    'training_session_id' => $session->id,
                    'status' => RegistrationRequestStatus::EN_ATTENTE,
                ]);
            });
        } catch (ValidationException $e) {
            return back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la demande d’inscription publique', [
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Une erreur est survenue. Veuillez réessayer.'
            );
        }

        return back()->with(
            'success',
            'Votre demande d’inscription a été envoyée avec succès ! Nous vous contacterons bientôt.'
        );
    }
}
