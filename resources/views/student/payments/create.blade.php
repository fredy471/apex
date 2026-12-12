@extends('layouts.student')
@section('content')
@php
$fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ').' FCFA';
$min = $balance->minimumNext();
$max = $balance->remaining();
@endphp

<a href="{{ route('student.courses.show', $enrollment->id) }}" class="text-sm text-slate-600 underline hover:text-slate-900">← Retour au cours</a>

<h1 class="mt-3 text-2xl font-semibold">Payer mes frais</h1>
<p class="text-sm text-slate-600">{{ $enrollment->trainingSession?->training?->title ?? 'Formation supprimée' }}</p>

@if (session('error'))
<p class="mt-4 max-w-xl rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
    {{ session('error') }}
</p>
@endif

<dl class="mt-4 grid max-w-xl gap-3 text-sm sm:grid-cols-2">
    <div class="rounded-lg border border-slate-200 bg-white p-3">
        <dt class="text-slate-600">Total</dt>
        <dd class="font-semibold">{{ $fcfa($balance->total) }}</dd>
    </div>
    <div class="rounded-lg border border-slate-200 bg-white p-3">
        <dt class="text-slate-600">Déjà payé</dt>
        <dd class="font-semibold">{{ $fcfa($balance->paid) }}</dd>
    </div>
    <div class="rounded-lg border border-slate-200 bg-white p-3">
        <dt class="text-slate-600">Reste à payer</dt>
        <dd class="font-semibold">{{ $fcfa($max) }}</dd>
    </div>
    <div class="rounded-lg border border-slate-200 bg-white p-3">
        <dt class="text-slate-600">Minimum pour ce paiement</dt>
        <dd class="font-semibold">{{ $fcfa($min) }}</dd>
    </div>
</dl>

@if ($balance->isFirstPayment())
<p class="mt-3 max-w-xl text-sm text-slate-600">Le premier paiement doit représenter au moins la moitié du montant total. Les suivants sont libres, dans la limite du reste à payer.</p>
@endif

@if ($balance->isSettled())
<p class="mt-6"><x-badge tone="green">Cette inscription est entièrement payée.</x-badge></p>
@else
<form method="POST" action="{{ route('student.payments.store', $enrollment->id) }}" class="mt-6 max-w-xl" x-data="{ amount: {{ $min }} }">
    @csrf

    <label for="amount" class="block text-sm font-medium">Montant (FCFA)</label>
    <input type="number" id="amount" name="amount" required step="1"
        min="{{ $min }}" max="{{ $max }}" x-model.number="amount"
        value="{{ old('amount', $min) }}"
        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
    @error('amount') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror

    <div class="mt-2 flex gap-3 text-sm">
        <button type="button" @click="amount = {{ $min }}" class="underline">Minimum</button>
        <button type="button" @click="amount = {{ $max }}" class="underline">Solder</button>
    </div>

    <button type="submit" class="mt-4 rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
        Continuer vers le paiement
    </button>
</form>
@endif
@endsection