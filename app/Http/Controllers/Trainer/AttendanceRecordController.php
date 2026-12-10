<?php

namespace App\Http\Controllers\Trainer;

use App\Enums\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Trainer\Concerns\ResolvesTrainer;
use App\Models\AttendanceRecord;
use App\Models\TrainingSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceRecordController extends Controller
{
    use ResolvesTrainer;

    /** Ajoute les étudiants cochés (statut « présent » par défaut). */
    public function store(Request $request, string $session, string $attendanceSession): RedirectResponse
    {
        [$trainingSession, $sitting] = $this->ownAttendanceSession($request, $session, $attendanceSession);

        if ($response = $this->refuseIfClosed($trainingSession)) {
            return $response;
        }

        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1', 'max:500'],
            'student_ids.*' => ['integer', 'distinct'],
        ], [
            'student_ids.required' => 'Sélectionnez au moins un étudiant.',
        ]);

        $ids = array_map('intval', $data['student_ids']);

        // Seuls les étudiants inscrits à CETTE session sont acceptés
        $enrolled = $trainingSession->enrollments()->active()->whereIn('student_id', $ids)->pluck('student_id');

        if ($enrolled->count() !== count($ids)) {
            return back()->with('error', 'Certains étudiants ne sont pas inscrits à cette session.');
        }

        $now = now();
        $rows = array_map(fn($id) => [
            'attendance_session_id' => $sitting->id,
            'student_id' => $id,
            'status' => AttendanceStatus::PRESENT->value,
            'created_at' => $now,
            'updated_at' => $now,
        ], $ids);

        // L'index unique (séance, étudiant) fait ignorer un doublon, donc un double clic est sans effet
        $added = AttendanceRecord::query()->insertOrIgnore($rows);

        return back()->with('success', $added . ' étudiant(s) ajouté(s) à la liste.');
    }

    /** Change le statut d'un étudiant déjà sur la liste (présent ou en retard). */
    public function update(Request $request, string $session, string $attendanceSession, string $record): RedirectResponse
    {
        [$trainingSession, $sitting] = $this->ownAttendanceSession($request, $session, $attendanceSession);

        if ($response = $this->refuseIfClosed($trainingSession)) {
            return $response;
        }

        $data = $request->validate([
            'status' => ['required', Rule::in([AttendanceStatus::PRESENT->value, AttendanceStatus::RETARD->value])],
        ]);

        $sitting->attendanceRecords()->findOrFail($record)
            ->forceFill(['status' => $data['status']])
            ->save();

        return back()->with('success', 'Statut mis à jour.');
    }

    /** Retire un étudiant de la liste : il compte alors comme absent à cette séance. */
    public function destroy(Request $request, string $session, string $attendanceSession, string $record): RedirectResponse
    {
        [$trainingSession, $sitting] = $this->ownAttendanceSession($request, $session, $attendanceSession);

        if ($response = $this->refuseIfClosed($trainingSession)) {
            return $response;
        }

        $sitting->attendanceRecords()->findOrFail($record)->delete();

        return back()->with('success', 'Étudiant retiré de la liste.');
    }

    private function refuseIfClosed(TrainingSession $session): ?RedirectResponse
    {
        return $this->isWritable($session)
            ? null
            : back()->with('error', 'Cette session n\'est plus en cours : la fiche est en lecture seule.');
    }
}
