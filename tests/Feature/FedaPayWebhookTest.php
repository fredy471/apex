<?php

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Training;
use App\Models\TrainingSession;
use App\Services\PaymentService;

it('reconciles a transaction when the webhook id is nested in its object', function () {
    $student = Student::factory()->create();
    $training = Training::factory()->create();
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
        'reference' => 'nested-webhook-transaction',
        'fedapay_transaction_id' => '562586',
        'status' => PaymentStatus::EN_ATTENTE,
    ]);

    $paymentService = Mockery::mock(PaymentService::class);
    $paymentService->shouldReceive('confirm')
        ->once()
        ->withArgs(fn (Payment $received) => $received->is($payment));
    $this->app->instance(PaymentService::class, $paymentService);

    $secret = 'test-webhook-secret';
    config()->set('services.fedapay.webhook_secret', $secret);
    $payload = json_encode([
        'name' => 'transaction.approved',
        'object' => ['id' => '562586'],
    ], JSON_THROW_ON_ERROR);
    $timestamp = time();
    $signature = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);

    $this->call('POST', route('webhooks.fedapay'), [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X_FEDAPAY_SIGNATURE' => "t={$timestamp},s={$signature}",
    ], $payload)->assertOk()
        ->assertJson(['received' => true]);
});
