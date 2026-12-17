<?php

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

it('shows the forgotten-password form in French', function () {
    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('Mot de passe oublié ?')
        ->assertSee('Adresse e-mail')
        ->assertSee(route('password.email'));
});

it('sends a reset notification with a usable link for a known account', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect()
        ->assertSessionHas(
            'status',
            'Si cette adresse est associée à un compte, un courriel contenant les instructions de réinitialisation sera envoyé.'
        );

    $sentNotification = null;
    Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) use (&$sentNotification) {
        $sentNotification = $notification;

        return true;
    });

    $mail = $sentNotification->toMail($user);
    $url = $mail->actionUrl;
    $parts = parse_url($url);
    parse_str($parts['query'] ?? '', $query);

    expect($mail->subject)->toBe('Réinitialisation de votre mot de passe')
        ->and($parts['path'])->toBe('/reset-password/'.$sentNotification->token)
        ->and($query['email'])->toBe($user->email)
        ->and(array_merge($mail->introLines, $mail->outroLines))
        ->toContain('Ce lien est valable pendant 72 heures et ne peut être utilisé qu’une seule fois.');

    $this->get($url)
        ->assertOk()
        ->assertSee('Choisir un nouveau mot de passe')
        ->assertSee($user->email);
});

it('does not disclose whether an email address has an account', function () {
    Notification::fake();

    $this->post(route('password.email'), ['email' => 'unknown@example.test'])
        ->assertRedirect()
        ->assertSessionHas(
            'status',
            'Si cette adresse est associée à un compte, un courriel contenant les instructions de réinitialisation sera envoyé.'
        );

    Notification::assertNothingSent();
});

it('resets the password with the emailed token and allows the user to log in', function () {
    Notification::fake();

    $user = User::factory()->create();
    $this->post(route('password.email'), ['email' => $user->email]);

    $sentNotification = null;
    Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) use (&$sentNotification) {
        $sentNotification = $notification;

        return true;
    });

    $this->post(route('password.store'), [
        'token' => $sentNotification->token,
        'email' => $user->email,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Votre mot de passe a été réinitialisé. Vous pouvez maintenant vous connecter.');

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();

    $loginPage = $this->get(route('login'))
        ->assertOk()
        ->assertSeeText('Votre mot de passe a été réinitialisé. Vous pouvez maintenant vous connecter.');
    expect(substr_count($loginPage->getContent(), 'Votre mot de passe a été réinitialisé. Vous pouvez maintenant vous connecter.'))
        ->toBe(1);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'new-password',
    ])->assertRedirect();

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid or expired reset tokens with a clear message', function () {
    $user = User::factory()->create();

    $this->from(route('password.reset', ['token' => 'invalid-token']))
        ->post(route('password.store'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertRedirect()
        ->assertSessionHasErrors([
            'email' => 'Ce lien de réinitialisation est invalide ou a expiré. Demandez-en un nouveau.',
        ]);
});

it('throttles repeated reset-link requests', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHasNoErrors();

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHasErrors([
            'email' => 'Une demande vient d’être envoyée récemment. Veuillez patienter avant d’en demander une autre.',
        ]);

    Notification::assertSentToTimes($user, ResetPasswordNotification::class, 1);
});
