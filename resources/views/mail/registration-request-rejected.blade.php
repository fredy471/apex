<x-mail::message>
# Bonjour {{ $registrationRequest->first_name }},

Après examen de votre dossier, nous sommes au regret de vous informer que votre demande d'inscription n'a **pas pu être retenue**.

@if ($registrationRequest->rejection_reason)
<x-mail::panel>
**Motif :** {{ $registrationRequest->rejection_reason }}
</x-mail::panel>
@endif

Pour toute question, répondez simplement à ce message.

Cordialement,<br>
L'équipe {{ config('app.name') }}
</x-mail::message>