<?php

use App\Mail\RegistrationRequestApproved;
use App\Models\RegistrationRequest;
use App\Models\Student;
use App\Models\Training;
use App\Models\TrainingSession;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('student', 'web');
    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');

    $this->training = Training::factory()->create([
        'title' => 'Formation de test',
        'price' => 75000,
    ]);

    $this->session = TrainingSession::factory()->create([
        'training_id' => $this->training->id,
        'trainer_id' => null,
        'start_date' => now()->subDay(),
        'end_date' => now()->addMonth(),
        'max_participants' => 10,
        'status' => 'en_cours',
    ]);
});

it('sends a usable password setup link when an admin approves a new student', function () {
    Mail::fake();

    $registration = RegistrationRequest::factory()->create([
        'training_session_id' => $this->session->id,
        'email' => 'new-student@example.test',
    ]);

    $this->actingAs($this->admin)
        ->post(route('admin.registration-requests.approve', $registration))
        ->assertRedirect();

    $queuedMail = null;
    Mail::assertQueued(RegistrationRequestApproved::class, function ($mail) use (&$queuedMail) {
        $queuedMail = $mail;

        return $mail->hasTo('new-student@example.test') && $mail->isNewAccount;
    });

    expect($queuedMail)->not->toBeNull()
        ->and($queuedMail->url)->toContain('/reset-password/');

    $parts = parse_url($queuedMail->url);
    parse_str($parts['query'] ?? '', $query);
    $token = basename($parts['path']);

    expect($query['email'])->toBe('new-student@example.test')
        ->and(html_entity_decode($queuedMail->render()))->toContain($queuedMail->url);

    Auth::logout();

    $this->get($queuedMail->url)->assertOk();
    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $query['email'],
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('login'));
});

it('sends the login link when an admin approves an existing student', function () {
    Mail::fake();

    $registration = RegistrationRequest::factory()->create([
        'training_session_id' => $this->session->id,
        'email' => 'existing-student@example.test',
    ]);

    $user = User::factory()->create(['email' => $registration->email]);
    $user->assignRole('student');
    Student::factory()->create(['user_id' => $user->id]);

    $this->actingAs($this->admin)
        ->post(route('admin.registration-requests.approve', $registration))
        ->assertRedirect();

    Mail::assertQueued(RegistrationRequestApproved::class, function ($mail) {
        return $mail->hasTo('existing-student@example.test')
            && ! $mail->isNewAccount
            && $mail->url === route('login')
            && str_contains(html_entity_decode($mail->render()), route('login'));
    });
});

it('sends a usable password setup link when an admin creates a student directly', function () {
    Mail::fake();

    $this->actingAs($this->admin)
        ->post(route('admin.training-sessions.students.store', $this->session), [
            'first_name' => 'Nouveau',
            'last_name' => 'Étudiant',
            'phone' => '1234567890',
            'address' => 'Adresse de test',
            'email' => 'direct-student@example.test',
            'date_of_birth' => '2000-01-01',
            'training_session_id' => $this->session->id,
        ])
        ->assertSessionHas('success');

    $user = User::query()->where('email', 'direct-student@example.test')->firstOrFail();
    expect($user->hasRole('student'))->toBeTrue();

    $queuedMail = null;
    Mail::assertQueued(RegistrationRequestApproved::class, function ($mail) use (&$queuedMail) {
        $queuedMail = $mail;

        return $mail->hasTo('direct-student@example.test') && $mail->isNewAccount;
    });

    expect($queuedMail)->not->toBeNull()
        ->and($queuedMail->url)->toContain('/reset-password/')
        ->and(html_entity_decode($queuedMail->render()))->toContain($queuedMail->url);

    $enrollment = $user->student->enrollments()->firstOrFail();
    expect((float) $enrollment->amount)->toBe(75000.0);
});
