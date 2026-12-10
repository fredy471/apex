@extends('layouts.student')
@section('content')
@use('App\Enums\PaymentStatus')

<a href="{{ route('student.courses.index') }}" class="text-sm text-slate-600 underline hover:text-slate-900">← Mes cours</a>

<h1 class="mt-3 text-2xl font-semibold">Paiement</h1>
<p class="text-sm text-slate-600">{{ $payment->enrollment->trainingSession?->training?->title ?? 'Formation supprimée' }}</p>
<p class="mt-3 text-lg">Montant : <strong>{{ number_format((int) $payment->amount, 0, ',', ' ') }} FCFA</strong></p>

<div class="mt-6"
    x-data="{
         status: '{{ $payment->status->value }}',
         async poll() {
             if (this.status !== 'en_attente') return;
             try {
                 const r = await fetch('{{ route('student.payments.status', $payment->id) }}', { headers: { 'Accept': 'application/json' } });
                 this.status = (await r.json()).status;
             } catch (e) {}
             if (this.status === 'en_attente') setTimeout(() => this.poll(), 5000);
             else window.location.reload();
         }
     }"
    x-init="poll()">

    @if ($buttonHtml)
    <div id="feexpay-button"></div>
    {!! $buttonHtml !!}
    <p class="mt-3 text-sm text-slate-600">Après le paiement, cette page se met à jour toute seule. Ne payez qu'une fois.</p>
    @elseif ($payment->status === PaymentStatus::VALIDE)
    <x-badge tone="green" class="text-sm">Paiement validé</x-badge>
    <p class="mt-3"><a href="{{ route('student.courses.index') }}" class="underline">Voir mes cours</a></p>
    @else
    <x-badge tone="red" class="text-sm">Paiement non abouti</x-badge>
    <p class="mt-3"><a href="{{ route('student.courses.index') }}" class="underline">Retour à mes cours</a></p>
    @endif
</div>
@endsection