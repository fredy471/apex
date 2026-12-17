<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistrationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\Enrollment;
use App\Models\TrainingSession;
use App\Enums\RegistrationRequestStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Enums\TrainingSessionsStatus;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationRequestApproved;
use App\Mail\RegistrationRequestRejected;


class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = RegistrationRequest::with('trainingSession.training')->latest();

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Recherche par nom, prénom ou email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(10)->withQueryString();

        // Calcul des indicateurs pour les cartes du haut
        $totalRequests = RegistrationRequest::count();
        $pendingCount = RegistrationRequest::where('status', RegistrationRequestStatus::EN_ATTENTE->value)->count();
        $processedCount = RegistrationRequest::where('status', RegistrationRequestStatus::TRAITEE->value)->count();
        $rejectedCount = RegistrationRequest::where('status', RegistrationRequestStatus::REJETEE->value)->count();

        return view('admin.registration-requests.index', compact(
            'requests',
            'totalRequests',
            'pendingCount',
            'processedCount',
            'rejectedCount'
        ));
    }




    public function approve(RegistrationRequest $registrationRequest): RedirectResponse
    {
        try {
            $user = null;
            $student = null;

            $result = DB::transaction(function () use ($registrationRequest, &$user, &$student) {

                // Verrouillage de la demande
                $registration = RegistrationRequest::whereKey($registrationRequest->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($registration->status !== RegistrationRequestStatus::EN_ATTENTE) {
                    return 'already_processed';
                }

                // Verrouillage de la session
                $session = TrainingSession::whereKey($registration->training_session_id)
                    ->lockForUpdate()
                    ->firstOrFail();


                $sessionStatus = $session->status instanceof \BackedEnum ? $session->status->value : $session->status;

                if ($sessionStatus !== TrainingSessionsStatus::EN_COURS->value) {
                    return 'closed';
                }


                // Vérification de la disponibilité
                if (!TrainingSession::available()
                    ->whereKey($session->id)
                    ->exists()) {
                    return 'full';
                }

                // Récupération du tarif actuel de la formation
                $training = $session->training()
                    ->lockForUpdate()
                    ->firstOrFail();

                // Recherche de l'utilisateur
                $user = User::where('email', $registration->email)->first();

                $isNew = false;

                if (!$user) {
                    $user = User::create([
                        'first_name' => $registration->first_name,
                        'last_name' => $registration->last_name,
                        'email' => $registration->email,
                        'phone' => $registration->phone,
                        'address' => $registration->address,
                        'date_of_birth' => $registration->date_of_birth,
                        'password' => Hash::make(Str::random(20)),
                    ]);

                    $user->assignRole('student');
                    $isNew = true;
                }

                if (!$user->hasRole('student')) {
                    $user->assignRole('student');
                }

                // Création ou récupération de l'étudiant
                $student = Student::firstOrCreate(
                    ['user_id' => $user->id],
                    ['created_by' => auth()->id()]
                );

                // Création de l'inscription avec le tarif actuel
                Enrollment::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'training_session_id' => $session->id,
                    ],
                    [
                        'amount' => $training->price,
                    ]
                );

                // Mise à jour de la demande
                $registration->update([
                    'status' => RegistrationRequestStatus::TRAITEE,
                    'converted_student_id' => $student->id,
                    'user_id' => $user->id,
                    'processed_at' => now(),
                ]);

                $url = $isNew
                    ? route('password.reset', [
                        'token' => Password::broker()->createToken($user),
                        'email' => $user->email,
                    ])
                    : route('login');

                Mail::to($user->email)->queue(
                    new RegistrationRequestApproved(
                        firstName: $registration->first_name,
                        trainingTitle: $training->title,
                        startDate: $session->start_date->toDateString(),
                        endDate: $session->end_date->toDateString(),
                        url: $url,
                        isNewAccount: $isNew,
                    )
                );

                return 'approved';
            });

            if ($result === 'already_processed') {
                return back()->with('error', 'Cette demande a déjà été traitée.');
            }

            if ($result === 'full') {
                return back()->with(
                    'error',
                    'Cette session de formation a déjà atteint l’effectif attendu et n’est plus disponible. Veuillez la rejeter.'
                );
            }

            if($result === 'closed') {
                return back()->with(
                    'error',
                    'Cette session n\'est plus en cours. Veuillez rejeter la demande.'
                );
            }

            Log::info('Demande d’inscription approuvée', [
                'registration_request_id' => $registrationRequest->id,
                'user_id' => $user->id,
                'student_id' => $student->id,
            ]);
        } catch (\Throwable $e) {

            Log::error('Erreur lors du processus d’approbation de la demande', [
                'registration_request_id' => $registrationRequest->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with(
                'error',
                'Une erreur est survenue lors de l’approbation. Veuillez réessayer.'
            );
        }

        return back()->with('success', 'La demande a été approuvée avec succès.');
    }



    public function disapprove(Request $request, RegistrationRequest $registrationRequest): RedirectResponse
    {
        $data = $request->validate(['reason' => 'nullable|string|max:500']);

        try {
            $result = DB::transaction(function () use ($registrationRequest, $data) {
                $registration = RegistrationRequest::whereKey($registrationRequest->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($registration->status !== RegistrationRequestStatus::EN_ATTENTE) {
                    return 'already_processed';
                }

                $registration->update([
                    'status' => RegistrationRequestStatus::REJETEE,
                    'rejection_reason' => $data['reason'] ?? null,
                    'processed_at' => now(),
                ]);

                Mail::to($registration->email)->queue(new RegistrationRequestRejected($registration));

                return 'rejected';
            });
        } catch (\Throwable $e) {
            Log::error('Erreur lors du rejet de la demande', [
                'registration_request_id' => $registrationRequest->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Une erreur est survenue lors du rejet de la demande. Veuillez réessayer.');
        }

        if ($result === 'already_processed') {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $fullname = "{$registrationRequest->first_name} {$registrationRequest->last_name}";
        Log::info('Demande d’inscription rejetée', [
            'registration_request_id' => $registrationRequest->id,
            'fullname' => $fullname,
        ]);

        return back()->with('success', "La demande de {$fullname} a été rejetée.");
    }
}
