<?php

namespace App\Http\Controllers\Student;

use App\Enums\RegistrationRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StudentFormRequest;
use App\Models\RegistrationRequest;
use App\Models\Student;
use App\Models\TrainingSession;
use App\Services\RegistrationEligibilityService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $this->student($request);

        $registrations = RegistrationRequest::query()
            ->ownedBy($request->user())
            ->with([
                'trainingSession' => fn($q) => $q->withTrashed(),
                'trainingSession.training' => fn($q) => $q->withTrashed(),
                'trainingSession.trainer.user',
            ])
            ->latest()
            ->paginate(10);

        return view('student.registrations.index', compact('registrations'));
    }

    public function create(Request $request, TrainingSession $trainingSession): View|RedirectResponse
    {
        $student = $this->student($request);
        $user = $request->user();

        // On n'affiche pas un formulaire qui mènerait à un refus
        $eligibility = RegistrationEligibilityService::check($trainingSession, $user->email, $student);

        if (! $eligibility['eligible']) {
            return redirect()->route('student.registrations.index')->with('error', $eligibility['message']);
        }
        $trainingSession->load('training');

        return view('student.registrations.create', compact('trainingSession', 'user'));
    }

    public function store(StudentFormRequest $request, TrainingSession $trainingSession): RedirectResponse
    {
        // 1. Honeypot
        if ($request->filled('full')) {
            return back()->with('error', 'Erreur lors du traitement. Veuillez réessayer.');
        }

        $student = $this->student($request);
        $user = $request->user();
        try {
            DB::transaction(function () use ($trainingSession, $student, $user) {
                // 2. Verrou sur l'étudiant : ses demandes simultanées passent l'une après l'autre
                Student::whereKey($student->id)->lockForUpdate()->firstOrFail();

                $session = TrainingSession::findOrFail($trainingSession->id);

                // 3. Éligibilité, refaite dans la transaction
                $eligibility = RegistrationEligibilityService::check($session, $user->email, $student);

                if (! $eligibility['eligible']) {
                    throw new \DomainException($eligibility['message']);
                }

                // 4. L'identité vient du compte connecté, jamais de la requête.
                //    forceFill() est sans risque ici : aucune de ces valeurs ne vient de l'utilisateur,
                //    et il évite qu'un champ absent de $fillable soit ignoré sans erreur.
                $data = [
                    'user_id' => $user->id,
                    'training_session_id' => $session->id,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'address' => $user->address,
                    'date_of_birth' => $user->date_of_birth,
                    'status' => RegistrationRequestStatus::EN_ATTENTE,
                    'rejection_reason' => null,
                    'processed_at' => null,
                    'converted_student_id' => null,
                ];

                // 5. Une demande refusée pour cette session existe peut-être : la contrainte unique
                //    (e-mail + session) interdit une seconde ligne, donc on la réactive.
                //    Le service a déjà écarté les demandes en attente et acceptées.
                $request = RegistrationRequest::where('email', $user->email)
                    ->where('training_session_id', $session->id)
                    ->first() ?? new RegistrationRequest();

                $request->forceFill($data);

                if ($request->exists) {
                    $request->created_at = now();   // la date d'envoi affichée est celle de la nouvelle demande
                }

                $request->save();
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (UniqueConstraintViolationException) {
            return back()->with('error', 'Une demande existe déjà pour cette session.');
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Une erreur est survenue lors de votre demande. Veuillez réessayer.');
        }

        return redirect()->route('student.registrations.index')
            ->with('success', 'Votre demande d\'inscription a été envoyée avec succès ! Nous vous contacterons bientôt.');
    }

    public function destroy(Request $request, string $registration): RedirectResponse
    {
        abort_unless(ctype_digit($registration), 404);
        $this->student($request);

        $result = DB::transaction(function () use ($request, $registration) {
            // Recherche limitée aux demandes de cet utilisateur : celle d'un autre donne une 404
            $item = RegistrationRequest::query()
                ->ownedBy($request->user())
                ->lockForUpdate()
                ->findOrFail($registration);

            if ($item->status !== RegistrationRequestStatus::EN_ATTENTE) {
                return 'already_processed';
            }

            $item->delete();   // la table n'a pas de deleted_at : la ligne disparaît, ce qui libère la contrainte unique

            return 'deleted';
        });

        return $result === 'deleted'
            ? back()->with('success', 'Votre demande a été annulée.')
            : back()->with('error', 'Cette demande a déjà été traitée et ne peut plus être annulée.');
    }

    private function student(Request $request): Student
    {
        $student = $request->user()->student;
        abort_unless($student, 403, 'Profil étudiant introuvable.');

        return $student;
    }
}
