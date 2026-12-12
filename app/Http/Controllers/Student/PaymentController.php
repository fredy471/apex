<?php

namespace App\Http\Controllers\Student;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Services\EnrollmentBalance;
use App\Services\FeexPayService;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        $payments = Payment::query()
            ->whereHas('enrollment', fn ($query) => $query->where('student_id', $student->id))
            ->with('enrollment.trainingSession.training')
            ->latest('payment_date')
            ->latest('id')
            ->paginate(15);

        $pending = Payment::query()
            ->whereHas('enrollment', fn ($query) => $query->where('student_id', $student->id))
            ->where('status', PaymentStatus::EN_ATTENTE)
            ->sum('amount');

        $validated = $student->payments()
            ->where('payments.status', PaymentStatus::VALIDE)
            ->sum('payments.amount');

        return view('student.payments.index', compact('payments', 'validated', 'pending'));
    }

    public function create(Request $request, string $course): View|RedirectResponse
    {
        $enrollment = $this->enrollment($request, $course);

        // Un paiement est déjà en cours : on y retourne au lieu d'en refuser un second
        $pending = $enrollment->payments()->where('status', PaymentStatus::EN_ATTENTE->value)->latest('id')->first();

        if ($pending) {
            return redirect()->route('student.payments.show', $pending->id);
        }

        $enrollment->load('trainingSession.training');

        return view('student.payments.create', [
            'enrollment' => $enrollment,
            'balance' => EnrollmentBalance::of($enrollment),
        ]);
    }

    public function store(Request $request, string $course, PaymentService $payments): RedirectResponse
    {
        $enrollment = $this->enrollment($request, $course);   // jamais d'identifiant d'inscription pris dans la requête

        $data = $request->validate(['amount' => ['required', 'integer', 'min:1']]);   // le seul champ libre

        try {
            $payment = $payments->start($enrollment, (int) $data['amount']);
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('student.payments.show', $payment->id);
    }

    public function show(Request $request, string $payment, FeexPayService $feexpay): View
    {
        $payment = $this->ownPayment($request, $payment)->load('enrollment.trainingSession.training');
        $integrationError = $feexpay->configurationError();

        $buttonHtml = $payment->status === PaymentStatus::EN_ATTENTE && $integrationError === null
            ? $feexpay->buttonHtml(
                $payment,
                'feexpay-button',
                route('student.payments.return', $payment->id),
                route('student.payments.failed', $payment->id),
            )
            : null;

        return view('student.payments.show', compact('payment', 'buttonHtml', 'integrationError'));
    }

    /** Interrogée toutes les 5 secondes par la page d'attente. */
    public function status(Request $request, string $payment, PaymentService $payments): JsonResponse
    {
        $result = $payments->confirm($this->ownPayment($request, $payment));

        return response()->json(['status' => $result->status->value]);
    }

    /** Retour du navigateur après paiement : ce qu'il transmet n'est qu'une piste, la preuve vient de FeexPay. */
    public function returned(Request $request, string $payment, PaymentService $payments): RedirectResponse
    {
        Log::info('Retour FeexPay (succès)', ['query' => $request->query()]);   // temporaire : découvrir les paramètres réels

        $model = $this->ownPayment($request, $payment);
        $reference = $request->query('reference');                               // À CONFIRMER : nom réel du paramètre

        $payments->confirm($model, is_string($reference) ? $reference : null);

        return redirect()->route('student.payments.show', $model->id);
    }

    public function failed(Request $request, string $payment): RedirectResponse
    {
        Log::info('Retour FeexPay (échec)', ['query' => $request->query()]);

        return redirect()->route('student.payments.show', $this->ownPayment($request, $payment)->id)
            ->with('error', 'Le paiement n\'a pas abouti. Vous pouvez réessayer.');
    }

    /** L'inscription d'un autre étudiant donne une 404, sans révéler que l'identifiant existe. */
    private function enrollment(Request $request, string $id): Enrollment
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        return $student->enrollments()->active()->findOrFail($id);
    }

    private function ownPayment(Request $request, string $id): Payment
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        return Payment::whereHas('enrollment', fn ($q) => $q->where('student_id', $student->id))->findOrFail($id);
    }
}
