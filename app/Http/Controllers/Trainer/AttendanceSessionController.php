<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Trainer\Concerns\ResolvesTrainer;
use App\Models\AttendanceSession;
use App\Models\TrainingSession;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceSessionController extends Controller
{
    use ResolvesTrainer;

    private const SLOT_TAKEN = 'Une séance existe déjà sur ce créneau, ou sur un créneau qui le chevauche, pour cette session.';

    public function create(Request $request, string $session): View|RedirectResponse
    {
        $trainingSession = $this->ownSession($request, $session)->load('training');

        if (! $this->isWritable($trainingSession)) {
            return $this->closed($trainingSession);
        }

        return view('trainer.attendance.create', ['session' => $trainingSession]);
    }

    public function store(Request $request, string $session): RedirectResponse
    {
        $trainingSession = $this->ownSession($request, $session);

        if (! $this->isWritable($trainingSession)) {
            return $this->closed($trainingSession);
        }

        $dateRules = ['required', 'date_format:Y-m-d', 'before_or_equal:today'];
        if ($trainingSession->start_date) {
            $dateRules[] = 'after_or_equal:' . Carbon::parse($trainingSession->start_date)->toDateString();
        }

        if ($trainingSession->end_date) {
            $dateRules[] = 'before_or_equal:' . Carbon::parse($trainingSession->end_date)->toDateString();
        }

        $data = $request->validate([
            'date' => $dateRules,
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ], [
            'date.before_or_equal' => 'La date ne peut pas être dans le futur.',
            'date.after_or_equal' => 'La date ne peut pas précéder le début de la session.',
            'end_time.after' => 'L\'heure de fin doit être postérieure à l\'heure de début.',
        ]);

        try {
            $attendanceSession = DB::transaction(function () use ($trainingSession, $data) {
                // Verrou sur la session : deux créations simultanées passent l'une après l'autre
                TrainingSession::whereKey($trainingSession->id)->lockForUpdate()->firstOrFail();

                // Plusieurs séances le même jour sont permises, mais pas sur des créneaux qui se chevauchent
                $overlap = AttendanceSession::query()
                    ->where('training_session_id', $trainingSession->id)
                    ->where('date', $data['date'])
                    ->where('start_time', '<', $data['end_time'] . ':00')
                    ->where('end_time', '>', $data['start_time'] . ':00')
                    ->exists();

                if ($overlap) {
                    throw new \DomainException(self::SLOT_TAKEN);
                }

                return AttendanceSession::forceCreate([
                    'training_session_id' => $trainingSession->id,
                    'date' => $data['date'],
                    'start_time' => $data['start_time'] . ':00',
                    'end_time' => $data['end_time'] . ':00',
                ]);
            });
        } catch (\DomainException $e) {
            return back()->withInput()->withErrors(['start_time' => $e->getMessage()]);
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors(['start_time' => self::SLOT_TAKEN]);
        }

        return redirect()
            ->route('trainer.attendance.show', [$trainingSession->id, $attendanceSession->id])
            ->with('success', 'Séance créée. Ajoutez maintenant les étudiants présents.');
    }

    public function show(Request $request, string $session, string $attendanceSession): View
    {
        [$trainingSession, $sitting] = $this->ownAttendanceSession($request, $session, $attendanceSession);
        $trainingSession->load('training');

        $records = $sitting->attendanceRecords()->with('student.user')->get()
            ->sortBy(fn($r) => mb_strtolower($this->fullName($r->student)))
            ->values();

        // Étudiants inscrits à cette session et pas encore sur la fiche
        $options = $trainingSession->enrollments()->active()
            ->whereNotIn('student_id', $records->pluck('student_id'))
            ->with('student.user')
            ->get()
            ->map(fn($e) => ['id' => (string) $e->student_id, 'name' => $this->fullName($e->student)])
            ->sortBy(fn($o) => mb_strtolower($o['name']))
            ->values();

        $enrolledCount = $trainingSession->enrollments()->active()->count();

        return view('trainer.attendance.show', [
            'session' => $trainingSession,
            'attendanceSession' => $sitting,
            'records' => $records,
            'options' => $options,
            'enrolledCount' => $enrolledCount,
            'canEdit' => $this->isWritable($trainingSession),
        ]);
    }

    private function closed(TrainingSession $session): RedirectResponse
    {
        return redirect()->route('trainer.sessions.show', $session->id)
            ->with('error', 'Les séances ne peuvent être créées que sur une session en cours.');
    }
}
