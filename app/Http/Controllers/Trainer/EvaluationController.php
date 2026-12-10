<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Trainer\Concerns\ResolvesTrainer;
use App\Models\Evaluation;
use App\Models\EvaluationResult;
use App\Models\TrainingSession;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    use ResolvesTrainer;

    public function index(Request $request, string $session): View
    {
        $trainingSession = $this->ownSession($request, $session)->load('training');

        $enrolledIds = $trainingSession->enrollments()->active()->pluck('student_id');

        $evaluations = $trainingSession->evaluations()
            ->withCount(['evaluationResults as graded_count' => fn ($q) => $q->whereIn('student_id', $enrolledIds)])
            ->orderBy('evaluation_date')->orderBy('id')
            ->get();

        return view('trainer.evaluations.index', [
            'session' => $trainingSession,
            'evaluations' => $evaluations,
            'enrolledCount' => $enrolledIds->count(),
            'canWrite' => $this->canGrade($trainingSession),
        ]);
    }

    public function create(Request $request, string $session): View|RedirectResponse
    {
        $trainingSession = $this->ownSession($request, $session)->load('training');

        if (! $this->canGrade($trainingSession)) {
            return $this->closed($trainingSession);
        }

        return view('trainer.evaluations.create', ['session' => $trainingSession]);
    }

    public function store(Request $request, string $session): RedirectResponse
    {
        $trainingSession = $this->ownSession($request, $session);

        if (! $this->canGrade($trainingSession)) {
            return $this->closed($trainingSession);
        }

        $dateRules = ['required', 'date_format:Y-m-d'];
        if ($trainingSession->start_date) {
            $dateRules[] = 'after_or_equal:'.Carbon::parse($trainingSession->start_date)->toDateString();
        }
        if ($trainingSession->end_date) {
            $dateRules[] = 'before_or_equal:'.Carbon::parse($trainingSession->end_date)->toDateString();
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255',
                Rule::unique('evaluations', 'title')->where('training_session_id', $trainingSession->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'evaluation_date' => $dateRules,
        ], [
            'title.unique' => 'Une évaluation porte déjà ce titre dans cette session.',
            'evaluation_date.after_or_equal' => 'La date ne peut pas précéder le début de la session.',
            'evaluation_date.before_or_equal' => 'La date ne peut pas dépasser la fin de la session.',
        ]);

        try {
            $evaluation = DB::transaction(function () use ($trainingSession, $data) {
                // Verrou sur la session : deux créations simultanées passent l'une après l'autre
                TrainingSession::whereKey($trainingSession->id)->lockForUpdate()->firstOrFail();

                return Evaluation::forceCreate([
                    'training_session_id' => $trainingSession->id,
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'evaluation_date' => $data['evaluation_date'],
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors(['title' => 'Une évaluation porte déjà ce titre dans cette session.']);
        }

        return redirect()
            ->route('trainer.evaluations.show', [$trainingSession->id, $evaluation->id])
            ->with('success', 'Évaluation créée. Saisissez maintenant les notes.');
    }

    public function show(Request $request, string $session, string $evaluation): View
    {
        [$trainingSession, $evaluation] = $this->ownEvaluation($request, $session, $evaluation);
        $trainingSession->load('training');

        $students = $trainingSession->enrollments()->active()->with('student.user')->get()
            ->map(fn ($e) => (object) ['id' => $e->student_id, 'name' => $this->fullName($e->student)])
            ->sortBy(fn ($s) => mb_strtolower($s->name))
            ->values();

        $results = $evaluation->evaluationResults()->whereIn('student_id', $students->pluck('id'))->get()->keyBy('student_id');

        return view('trainer.evaluations.show', [
            'session' => $trainingSession,
            'evaluation' => $evaluation,
            'students' => $students,
            'results' => $results,
            'canWrite' => $this->canGrade($trainingSession),
        ]);
    }

    /** Enregistre les notes saisies. Une case vide est ignorée : une note existante se modifie, elle ne s'efface pas. */
    public function saveResults(Request $request, string $session, string $evaluation): RedirectResponse
    {
        [$trainingSession, $evaluation] = $this->ownEvaluation($request, $session, $evaluation);

        if (! $this->canGrade($trainingSession)) {
            return back()->with('error', 'Cette session n\'est plus en cours : les notes sont en lecture seule.');
        }

        // Virgule ou point accepté ; les cases vides sont ignorées
        $notes = collect($request->input('notes', []))
            ->map(fn ($v) => is_string($v) ? str_replace(',', '.', trim($v)) : $v)
            ->filter(fn ($v) => $v !== null && $v !== '');

        $validator = Validator::make(['notes' => $notes->all()], [
            'notes' => ['array', 'max:500'],
            'notes.*' => ['numeric', 'between:0,20', 'decimal:0,2'],
        ], [
            'notes.*.numeric' => 'Chaque note doit être un nombre.',
            'notes.*.between' => 'Chaque note doit être comprise entre 0 et 20.',
            'notes.*.decimal' => 'Une note ne peut avoir que deux décimales au maximum.',
        ]);

        if ($validator->fails()) {
            return back()->withInput()->with('error', $validator->errors()->first());
        }

        // Seuls les étudiants inscrits à CETTE session sont acceptés
        $enrolledIds = $trainingSession->enrollments()->active()->pluck('student_id')->map(fn ($id) => (int) $id);
        $ids = $notes->keys()->map(fn ($k) => ctype_digit((string) $k) ? (int) $k : -1);

        if ($ids->diff($enrolledIds)->isNotEmpty()) {
            return back()->withInput()->with('error', 'Certains étudiants ne sont pas inscrits à cette session.');
        }

        // On n'écrit que ce qui change : la date de dernière modification reste fiable
        $existing = $evaluation->evaluationResults()->whereIn('student_id', $ids)->get()->keyBy('student_id');
        $now = now();

        $rows = $notes
            ->map(fn ($value, $studentId) => [
                'evaluation_id' => $evaluation->id,
                'student_id' => (int) $studentId,
                'note' => (float) $value,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->filter(fn ($row) => ! $existing->has($row['student_id'])
                || (float) $existing[$row['student_id']]->note !== $row['note'])
            ->values()
            ->all();

        if ($rows === []) {
            return back()->with('success', 'Aucune modification à enregistrer.');
        }

        EvaluationResult::query()->upsert($rows, ['evaluation_id', 'student_id'], ['note', 'updated_at']);

        return back()->with('success', count($rows).' note(s) enregistrée(s).');
    }

    private function closed(TrainingSession $session): RedirectResponse
    {
        return redirect()->route('trainer.sessions.show', $session->id)
            ->with('error', 'Les évaluations ne peuvent être créées et notées que sur une session en cours.');
    }
}