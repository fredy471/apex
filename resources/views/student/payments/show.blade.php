@extends('layouts.student')
@section('content')
@use('App\Enums\PaymentStatus')

<a href="{{ route('student.courses.index') }}" class="text-sm text-slate-600 underline hover:text-slate-900">← Mes cours</a>

<h1 class="mt-3 text-2xl font-semibold">Paiement</h1>
<p class="text-sm text-slate-600">{{ $payment->enrollment->trainingSession?->training?->title ?? 'Formation supprimée' }}</p>
<p class="mt-3 text-lg">Montant : <strong>{{ number_format((int) $payment->amount, 0, ',', ' ') }} FCFA</strong></p>

@if (session('error'))
<p class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
    {{ session('error') }}
</p>
@endif

@if ($integrationError)
<p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800" role="alert">
    {{ $integrationError }}
</p>
@endif

<div class="mt-6"
    x-data="{
         status: '{{ $payment->status->value }}',
         polling: false,
         startPolling() {
             if (this.polling || this.status !== 'en_attente') return;
             this.polling = true;
             this.poll();
         },
         async poll() {
             if (!this.polling || this.status !== 'en_attente') return;
             try {
                 const r = await fetch('{{ route('student.payments.status', $payment->id) }}', { headers: { 'Accept': 'application/json' } });
                 if (!r.ok) throw new Error('Status request failed');
                 const data = await r.json();
                 this.status = data.status;
             } catch (e) {}
             if (this.status === 'en_attente') setTimeout(() => this.poll(), 5000);
             else window.location.reload();
         }
     }"
    @click="if ($event.target.closest('.feexpay-button')) startPolling()">

    <!-- @if ($buttonHtml)
    <div id="feexpay-button"></div>
    {!! $buttonHtml !!}
    <p class="mt-3 text-sm text-slate-600">Après le paiement, cette page se met à jour toute seule. Ne payez qu'une fois.</p>
    @elseif ($payment->status === PaymentStatus::VALIDE)
    <x-badge tone="green" class="text-sm">Paiement validé</x-badge>
    <p class="mt-3"><a href="{{ route('student.courses.index') }}" class="underline">Voir mes cours</a></p>
    @else
    <x-badge tone="red" class="text-sm">Paiement non abouti</x-badge>
    <p class="mt-3 flex flex-wrap gap-4">
        <a href="{{ route('student.payments.create', $payment->enrollment_id) }}" class="underline">Réessayer</a>
        <a href="{{ route('student.courses.show', $payment->enrollment_id) }}" class="underline">Retour au cours</a>
    </p>
    @endif -->
    @if (#buttonHtml)
    <button type="button" id="kkiapay-pay"
        class="rounded-xl bg-primary px-5 py-3 text-sm font-bold text-white">
        Payer avec Kkiapay
    </button>
    @endif
</div>
@endsection