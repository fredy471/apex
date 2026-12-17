<?php

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Training;
use App\Models\TrainingSession;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;

it('creates a payment without allowing an amount below the minimum', function () {
    $student = Student::factory()->create();
    $training = Training::factory()->create(['price' => 100000]);
    $session = TrainingSession::factory()->create([
        'training_id' => $training->id,
        'trainer_id' => null,
    ]);
    $enrollment = Enrollment::query()->create([
        'student_id' => $student->id,
        'training_session_id' => $session->id,
        'amount' => 100000,
        'status' => 'active',
        'enrolled_at' => now(),
    ]);

    $payments = app(PaymentService::class);

    expect(fn () => $payments->start($enrollment, 49999))
        ->toThrow(DomainException::class);

    $payment = $payments->start($enrollment, 60000);

    expect((int) $payment->amount)->toBe(60000)
        ->and($payment->status->value)->toBe('en_attente');
});

it('renders the payment history for the authenticated student', function () {
    $user = User::factory()->create();
    $student = Student::factory()->create(['user_id' => $user->id]);
    Role::findOrCreate('student', 'web');
    $user->assignRole('student');

    $response = $this->actingAs($user)->get(route('student.payments.index'));

    $response->assertOk();
});

it('renders the FeexPay button without blocking it on a server-side shop lookup', function () {
    $user = User::factory()->create();
    $student = Student::factory()->create(['user_id' => $user->id]);
    $training = Training::factory()->create(['price' => 100000]);
    $session = TrainingSession::factory()->create([
        'training_id' => $training->id,
        'trainer_id' => null,
    ]);
    $enrollment = Enrollment::query()->create([
        'student_id' => $student->id,
        'training_session_id' => $session->id,
        'amount' => 100000,
        'status' => 'active',
        'enrolled_at' => now(),
    ]);
    $payment = Payment::query()->create([
        'enrollment_id' => $enrollment->id,
        'amount' => 50000,
        'payment_date' => today(),
        'payment_method' => PaymentMethod::MOBILE_MONEY,
        'reference' => 'test-payment-reference',
        'status' => PaymentStatus::EN_ATTENTE,
    ]);
    Role::findOrCreate('student', 'web');
    $user->assignRole('student');

    config()->set('services.feexpay.shop_id', 'sandbox-shop');
    config()->set('services.feexpay.api_key', 'sandbox-api-key');
    config()->set('services.feexpay.mode', 'SANDBOX');

    Http::fake([
        'https://api-v2.feexpay.me/api/shop/*/get_shop' => Http::response([], 404),
    ]);

    $response = $this->actingAs($user)->get(route('student.payments.show', $payment));

    $response->assertOk()
        ->assertSee('id_custom_button', false)
        ->assertSee('FeexPayButton.init', false)
        ->assertDontSee('Cette boutique FeexPay est introuvable');

    Http::assertNothingSent();
});

it('rejects a webhook with an invalid signature', function () {
    config()->set('services.fedapay.webhook_secret', 'test-webhook-secret');
    $timestamp = time();
    $payload = '{"name":"transaction.approved","object":{"id":"562586"}}';

    $this->call('POST', route('webhooks.fedapay'), [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X_FEDAPAY_SIGNATURE' => "t={$timestamp},s=invalid",
    ], $payload)->assertBadRequest();
});
