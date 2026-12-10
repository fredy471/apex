<?php

namespace App\Http\Controllers\Student;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        // Paiements des inscriptions de CET étudiant, sans jointure : pas d'ambiguïté
        // entre payments.amount / enrollments.amount ni entre les deux colonnes status
        $ownPayments = fn() => Payment::query()
            ->whereHas('enrollment', fn($q) => $q->where('student_id', $student->id));

        $payments = $ownPayments()
            ->with([
                'enrollment.trainingSession' => fn($q) => $q->withTrashed(),
                'enrollment.trainingSession.training' => fn($q) => $q->withTrashed(),
            ])
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate(15);

        // Total par statut, calculé en une requête
        $totals = $ownPayments()
            ->select('status', DB::raw('SUM(amount) AS total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('student.payments.index', [
            'payments' => $payments,
            'validated' => (int) ($totals[PaymentStatus::VALIDE->value] ?? 0),
            'pending' => (int) ($totals[PaymentStatus::EN_ATTENTE->value] ?? 0),
        ]);
    }
}
