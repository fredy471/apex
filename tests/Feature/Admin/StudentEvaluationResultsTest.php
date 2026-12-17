<?php

use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\EvaluationResult;
use App\Models\Student;
use App\Models\Training;
use App\Models\TrainingSession;
use App\Models\User;
use Spatie\Permission\Models\Role;

it('shows only the viewed student evaluation results on the admin profile', function () {
    Role::findOrCreate('admin', 'web');
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $student = Student::factory()->create();
    $otherStudent = Student::factory()->create();
    $training = Training::factory()->create(['title' => 'Développement Web']);
    $session = TrainingSession::factory()->create([
        'training_id' => $training->id,
        'trainer_id' => null,
    ]);

    foreach ([$student, $otherStudent] as $enrolledStudent) {
        Enrollment::query()->create([
            'student_id' => $enrolledStudent->id,
            'training_session_id' => $session->id,
            'amount' => 100000,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);
    }

    $gradedEvaluation = Evaluation::query()->create([
        'training_session_id' => $session->id,
        'title' => 'Évaluation commune',
        'description' => 'Évaluation de test',
        'evaluation_date' => '2026-12-01',
    ]);
    EvaluationResult::query()->create([
        'evaluation_id' => $gradedEvaluation->id,
        'student_id' => $otherStudent->id,
        'note' => 4.25,
    ]);
    EvaluationResult::query()->create([
        'evaluation_id' => $gradedEvaluation->id,
        'student_id' => $student->id,
        'note' => 15.5,
    ]);

    Evaluation::query()->create([
        'training_session_id' => $session->id,
        'title' => 'Évaluation sans note',
        'description' => 'Évaluation non notée',
        'evaluation_date' => '2026-12-10',
    ]);

    $response = $this->actingAs($admin)
        ->get(route('admin.students.show', $student));

    $response->assertOk()
        ->assertSee('Résultats des évaluations')
        ->assertSee('Développement Web')
        ->assertSee('Évaluation commune')
        ->assertSee('15,5 / 20')
        ->assertSee('Évaluation sans note')
        ->assertSee('Non noté')
        ->assertDontSee('4,25 / 20');
});
