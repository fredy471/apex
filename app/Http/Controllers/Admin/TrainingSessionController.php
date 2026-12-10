<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TrainingSessionsStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TrainingSessionFormRequest;
use App\Models\Trainer;
use App\Models\Training;
use App\Models\TrainingSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use App\Enums\EnrollmentStatus;
use App\Enums\PaymentStatus;
use Illuminate\Support\Facades\DB;

class TrainingSessionController extends Controller
{
    public function index(): View
    {
        $sessions = TrainingSession::with([
            'training',
            'trainer.user',
        ])
            ->withCount('enrollments')
            ->latest('start_date')
            ->paginate(12);

        return view(
            'admin.training-sessions.index',
            compact('sessions')
        );
    }

    public function create(): View
    {
        $trainings = Training::orderBy('title')->get();

        $trainers = Trainer::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.training-sessions.create', compact(
            'trainings',
            'trainers'
        ));
    }


    public function show(TrainingSession $trainingSession): View
    {
        // Informations principales de la session
        $trainingSession->load([
            'training',
            'trainer.user',
        ]);

        // Inscriptions actives, étudiants et paiements validés
        $enrollments = $trainingSession->enrollments()
            ->where('status', EnrollmentStatus::ACTIVE->value)
            ->with([
                'student.user',
                'payments' => fn($query) => $query
                    ->where('status', PaymentStatus::VALIDE->value),
            ])
            ->get();

        // Nombre de cours réellement réalisés
        $completedCourses = $trainingSession->attendanceSessions()
            ->whereHas('attendanceRecords')
            ->count();

        // Nombre d'inscriptions actives
        $registeredCount = $enrollments->count();

        // Places restantes
        $remainingPlaces = $trainingSession->max_participants !== null
            ? max($trainingSession->max_participants - $registeredCount, 0)
            : null;

        // Montant total attendu : somme des montants individuels
        $expectedAmount = $enrollments->sum('amount');

        // Montant total encaissé
        $collectedAmount = $enrollments->sum(
            fn($enrollment) => $enrollment->payments->sum('amount')
        );

        // Reste à encaisser
        $remainingAmount = max($expectedAmount - $collectedAmount, 0);

        // Taux global de recouvrement
        $recoveryRate = $expectedAmount > 0
            ? ($collectedAmount / $expectedAmount) * 100
            : 0;

        // Répartition des paiements par méthode
        $paymentDistribution = collect([
            'especes' => 0,
            'mobile_money' => 0,
            'virement' => 0,
        ]);

        $canDelete = ! $trainingSession->enrollments()->exists()
            && ! $trainingSession->attendanceSessions()->exists();

        foreach ($enrollments as $enrollment) {
            foreach ($enrollment->payments as $payment) {
                $method = $payment->payment_method->value;

                if ($paymentDistribution->has($method)) {
                    $paymentDistribution[$method] += $payment->amount;
                }
            }
        }

        // Progression financière individuelle
        foreach ($enrollments as $enrollment) {

            // Total payé par l'étudiant
            $paidAmount = $enrollment->payments->sum('amount');

            // Reste à payer
            $remainingPayment = max(
                $enrollment->amount - $paidAmount,
                0
            );

            // Pourcentage payé
            $paymentPercentage = $enrollment->amount > 0
                ? ($paidAmount / $enrollment->amount) * 100
                : 0;

            // Attributs temporaires pour la vue
            $enrollment->paid_amount = $paidAmount;
            $enrollment->remaining_payment = $remainingPayment;
            $enrollment->payment_percentage = $paymentPercentage;
        }

        return view('admin.training-sessions.show', compact(
            'trainingSession',
            'enrollments',
            'completedCourses',
            'registeredCount',
            'remainingPlaces',
            'expectedAmount',
            'collectedAmount',
            'remainingAmount',
            'recoveryRate',
            'paymentDistribution',
            'canDelete'
        ));
    }


    public function store(TrainingSessionFormRequest $request, Training $training): RedirectResponse
    {
        $validated = $request->validated();
        $validated['training_id'] = $training->id;
        // $validated['status'] = TrainingSessionsStatus::EN_COURS->value;
        TrainingSession::create($validated);

        return redirect()
            ->route('admin.trainings.show', $training)
            ->with('success', 'La session de formation a été créée avec succès.');
    }



    public function edit(TrainingSession $trainingSession): View
    {
        $trainings = Training::orderBy('title')->get();
        $trainers = Trainer::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.training-sessions.edit', compact('trainingSession', 'trainings', 'trainers'));
    }

    public function update(TrainingSessionFormRequest $request, TrainingSession $trainingSession): RedirectResponse
    {
        $validated = $request->validated();

        // Vérifier si l'administrateur veut annuler la session
        if (
            $validated['status'] === TrainingSessionsStatus::ANNULEE->value
            && $trainingSession->enrollments()->exists()
        ) {
            return back()
                ->withErrors([
                    'status' => 'Impossible d’annuler cette session : des inscriptions y sont déjà associées.'
                ])
                ->withInput();
        }
        $trainingSession->update($validated);
        return redirect()
            ->route('admin.training-sessions.show', $trainingSession)
            ->with('success', 'La session de formation a été modifiée avec succès.');
    }


    public function destroy(TrainingSession $trainingSession): RedirectResponse
    {
        if ($trainingSession->enrollments()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Cette session ne peut pas être supprimée car des étudiants y sont déjà inscrits.');
        }

        // Optionnel : bloquer aussi si des séances de cours ont déjà été créées/réalisées
        if ($trainingSession->attendanceSessions()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Cette session ne peut pas être supprimée car des séances de cours y sont rattachées.');
        }

        $trainingId = $trainingSession->training_id;

        try {
            DB::transaction(function () use ($trainingSession) {
                // Double vérification à l'intérieur de la transaction
                if ($trainingSession->enrollments()->lockForUpdate()->exists()) {
                    throw new \RuntimeException('Enrollments exist during deletion.');
                }

                $trainingSession->delete();
            });

            Log::info('Session de formation supprimée avec succès', [
                'training_session_id' => $trainingSession->id,
                'training_id' => $trainingId,
            ]);

            if ($trainingId) {
                return redirect()
                    ->route('admin.trainings.show', $trainingId)
                    ->with('success', 'La session de formation a été supprimée avec succès.');
            }

            return redirect()
                ->route('admin.training-sessions.index')
                ->with('success', 'La session de formation a été supprimée avec succès.');
        } catch (\RuntimeException $e) {
            return redirect()
                ->back()
                ->with('error', 'Cette session ne peut pas être supprimée car des étudiants y sont déjà inscrits.');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression de la session', [
                'training_session_id' => $trainingSession->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
                ->route('admin.training-sessions.index')
                ->with('error', 'Une erreur est survenue lors de la suppression de la session de formation.');
        }
    }
}
