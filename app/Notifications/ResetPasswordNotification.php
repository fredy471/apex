<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token) {}

    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);
        $broker = config('auth.defaults.passwords');
        $expiresInHours = (int) ceil(config("auth.passwords.{$broker}.expire") / 60);

        return (new MailMessage)
            ->subject('Réinitialisation de votre mot de passe')
            ->greeting("Bonjour {$notifiable->first_name},")
            ->line('Nous avons reçu une demande de réinitialisation du mot de passe associé à votre compte.')
            ->action('Choisir un nouveau mot de passe', $url)
            ->line("Ce lien est valable pendant {$expiresInHours} heures et ne peut être utilisé qu’une seule fois.")
            ->line('Si vous n’êtes pas à l’origine de cette demande, vous pouvez ignorer ce message.')
            ->salutation('L’équipe '.config('app.name'));
    }
}
