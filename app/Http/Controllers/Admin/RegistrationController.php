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
use App\Enums\RegistrationRequestStatus;


class RegistrationController extends Controller
{
    public function index()
    {
        $waiting = RegistrationRequest::where('status', 'en_attente')->get();
        $validated = RegistrationRequest::where('status', 'validée')->get();
        $rejected = RegistrationRequest::where('status', 'rejetée')->get();

        return view('admin.registrations.index', compact('waiting', 'validated', 'rejected'));
    }

    public function show(RegistrationRequest $registration): View
    {
        return view('admin.registrations.show', compact('registration'));
    }


    public function approve(RegistrationRequest $registrationRequest): RedirectResponse
    {
        if ($registrationRequest->status !== RegistrationRequestStatus::EN_ATTENTE) {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }

        try {
            DB::transaction(function () use ($registrationRequest, &$user, &$student) {

                $user = User::where('email', $registrationRequest->email)->first();

                if (!$user) {
                    $tempPassword = Str::random(8);

                    $user = User::create([
                        'first_name' => $registrationRequest->first_name,
                        'last_name' => $registrationRequest->last_name,
                        'email' => $registrationRequest->email,
                        'phone' => $registrationRequest->phone,
                        'address' => $registrationRequest->address,
                        'date_of_birth' => $registrationRequest->date_of_birth,
                        'password' => Hash::make($tempPassword),
                    ]);

                    $user->assignRole('student');

                    // TODO : notifier l'utilisateur pour définir son mot de passe.
                }

                $student = Student::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'created_by' => auth()->id(),
                    ]
                );

                Enrollment::firstOrCreate([
                    'student_id' => $student->id,
                    'training_session_id' => $registrationRequest->training_session_id,
                ]);

                $registrationRequest->update([
                    'status' => RegistrationRequestStatus::TRAITEE,
                    'converted_student_id' => $student->id,
                ]);
            });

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

        return redirect()
            ->route('admin.registration-requests.index')
            ->with('success', 'La demande a été approuvée avec succès.');
    }


    public function disapprove(RegistrationRequest $registrationRequest): RedirectResponse
    {
        if ($registrationRequest->status !== RegistrationRequestStatus::EN_ATTENTE) {
            return back()->with('error', 'Cette demande a déjà été traitée.');
        }
        $fullname = "{$registrationRequest->first_name} {$registrationRequest->last_name}";
        try {
            $registrationRequest->update([
                'status' => RegistrationRequestStatus::REJETEE,
            ]);

            Log::info('Demande d’inscription rejetée', [
                'registration_request_id' => $registrationRequest->id,
                'fullname' => $fullname,
            ]);
        } catch (\Throwable $e) {
            Log::error('Erreur lors du rejet de la demande', [
                'registration_request_id' => $registrationRequest->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error','Une erreur est survenue lors du rejet de la demande. Veuillez réessayer.');
        }

        return redirect()
            ->route('admin.registration-requests.index')
            ->with('success', "La demande de {$fullname} a été rejetée.");
    }
}
