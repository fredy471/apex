<x-mail::message>
# Bonjour {{ $registrationRequest->first_name }},

Nous avons le plaisir de vous informer que votre demande d'inscription a été **acceptée**.

<x-mail::panel>
**Formation :** {{ $registrationRequest->trainingSession->training->title }}<br>
**Début :** {{ \Carbon\Carbon::parse($registrationRequest->trainingSession->start_date)->translatedFormat('d F Y') }}<br>
**Fin :** {{ \Carbon\Carbon::parse($registrationRequest->trainingSession->end_date)->translatedFormat('d F Y') }}
</x-mail::panel>

@if ($isNewAccount)
Un espace personnel a été créé pour vous. Pour l'activer, **definissez votre mot de passe** en cliquant sur le bouton ci-dessous.

<x-mail::button :url="$url" color="success">
Créer mon mot de passe
</x-mail::button>

Ce lien est personnel, utilisable une seule fois et valable {{ round(config('auth.passwords.users.expire') / 1440) }} jours. S'il a expiré, utilisez la fonction « Mot de passe oublié » de la page de connexion avec cette adresse e-mail.
@else
Vous pouvez dès maintenant accéder à votre espace personnel avec votre compte et suivre les cours.

<x-mail::button :url="$url" color="success">
Me connecter
</x-mail::button>
@endif

Cordialement,<br>
L'équipe {{ config('app.name') }}
</x-mail::message>