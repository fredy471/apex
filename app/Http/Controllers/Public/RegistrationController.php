<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\RegistrationRequest;
use App\Http\Requests\Public\RegistrationFormRequest;
use App\Models\TrainingSession;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RegistrationController extends Controller
{
    /**
     * Affiche le formulaire d'inscription pour une formation spécifique.
     */
    public function create(TrainingSession $trainingSession): View
    {
        return view('public.registrations.create', compact('trainingSession'));
    }

    /**
     * Traite les informations et enregistre la demande d'inscription.
     */
    public function store(RegistrationFormRequest  $request, $trainingSession): RedirectResponse
    {
        if (!TrainingSession::available()
            ->whereKey($trainingSession)
            ->exists()) {
            return redirect()->back()->with(['error' => 'Cette session de formation n\'est plus disponible.']);
        }
        $validated = $request->validated();
        $validated['training_session_id'] = $trainingSession->id;
        RegistrationRequest::create($validated);

        return redirect()->route('home')->with('success', 'Votre demande d\'inscription a été envoyée avec succès ! Nous vous contacterons bientôt.');
    }
}
