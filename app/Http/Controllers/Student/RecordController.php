<?php

namespace App\Http\Controllers\Student;


use App\Http\Controllers\Controller;
use App\Services\StudentProgressService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;



class RecordController extends Controller
{
    public function __construct(private readonly StudentProgressService $progress) {}

    public function download(Request $request): Response
    {
        $user = $request->user();
        $student = $user->student;      // l'identité vient de la session, jamais de l'URL
        abort_unless($student, 403);

        $enrollments = $student->enrollments()
            ->active()
            ->whereHas('trainingSession')
            ->with([
                'trainingSession.training' => fn($q) => $q->withTrashed(),
                'trainingSession.trainer.user',
            ])
            ->get();

        $stats = $this->progress->forEnrollments($student, $enrollments);

        // Règle 9 : seules les inscriptions entièrement payées figurent sur la fiche
        $settled = $enrollments->filter(fn($e) => $stats[$e->id]['remaining'] === 0)->values();

        if ($settled->isEmpty()) {
            return back()->with('error', 'Votre fiche étudiant sera disponible une fois votre inscription entièrement payée.');
        }

        // Notes de l'étudiant pour toutes les sessions concernées, en une seule requête
        $grades = DB::table('evaluations as e')
            ->leftJoin('evaluation_results as er', function ($join) use ($student) {
                $join->on('er.evaluation_id', '=', 'e.id')->where('er.student_id', '=', $student->id);
            })
            ->whereIn('e.training_session_id', $settled->pluck('training_session_id'))
            ->orderBy('e.evaluation_date')->orderBy('e.id')
            ->select('e.training_session_id', 'e.title', 'e.evaluation_date', 'er.note')
            ->get()
            ->groupBy('training_session_id');

        $pdf = Pdf::loadView('pdf.student-record', [
            'user' => $user,
            'student' => $student,
            'enrollments' => $settled,
            'unsettledCount' => $enrollments->count() - $settled->count(),
            'stats' => $stats,
            'grades' => $grades,
            'logo' => $this->logoDataUri(),
            'issuedAt' => now(),
        ])->setPaper('a4');

        return $pdf->download('fiche-etudiant-' . Str::slug($user->last_name . ' ' . $user->first_name) . '.pdf');
    }

    /** Le logo est intégré au document : pas de chargement distant, donc pas d'option dompdf à activer. */
    private function logoDataUri(): ?string
    {
        $path = public_path('images/logo.png');   // à adapter à l'emplacement réel de votre logo

        return is_file($path) ? 'data:image/png;base64,' . base64_encode(file_get_contents($path)) : null;
    }
}
