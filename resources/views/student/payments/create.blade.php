@extends('layouts.student')

@section('content')
@php
$fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ') . ' FCFA';
$min = (int) $balance->minimumNext();
$max = (int) $balance->remaining();
$initialAmount = (int) old('amount', $min);
@endphp

<div class="mx-auto max-w-3xl space-y-6">
    {{-- Retour & En-tête --}}
    <div class="space-y-2">
        <a
            href="{{ route('student.courses.show', $enrollment->id) }}"
            class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 transition hover:text-[#4662bf]">
            <i class="fa-solid fa-arrow-left text-[11px]" aria-hidden="true"></i>
            <span>Retour au cours</span>
        </a>

        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900">
                    Payer mes frais
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $enrollment->trainingSession?->training?->title ?? 'Formation supprimée' }}
                </p>
            </div>

            @if ($balance->isSettled())
            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Soldé
            </span>
            @else
            <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                Solde ouvert
            </span>
            @endif
        </div>
    </div>

    {{-- Message d'erreur session --}}
    @if (session('error'))
    <div role="alert" class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/90 p-4 text-sm text-rose-800">
        <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-600" aria-hidden="true"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- Récapitulatif financier --}}
    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                Montant total
            </dt>
            <dd class="mt-1.5 font-display text-lg font-bold text-slate-900">
                {{ $fcfa($balance->total) }}
            </dd>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                Déjà payé
            </dt>
            <dd class="mt-1.5 font-display text-lg font-bold text-emerald-700">
                {{ $fcfa($balance->paid) }}
            </dd>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                Reste à payer
            </dt>
            <dd class="mt-1.5 font-display text-lg font-bold text-slate-900">
                {{ $fcfa($max) }}
            </dd>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                Minimum pour ce paiement
            </dt>
            <dd class="mt-1.5 font-display text-lg font-bold text-[#4662bf]">
                {{ $fcfa($min) }}
            </dd>
        </div>
    </dl>

    {{-- Règle du premier versement --}}
    @if ($balance->isFirstPayment())
    <div class="flex items-start gap-3 rounded-2xl border border-[#4662bf]/20 bg-[#4662bf]/5 p-4 text-xs leading-relaxed text-slate-700">
        <i class="fa-solid fa-circle-info mt-0.5 text-sm text-[#4662bf]" aria-hidden="true"></i>
        <p>
            Le premier paiement doit représenter au moins la moitié du montant total. Les suivants sont libres, dans la limite du reste à payer.
        </p>
    </div>
    @endif

    {{-- État soldé ou formulaire de saisie --}}
    @if ($balance->isSettled())
    <div class="overflow-hidden rounded-2xl border border-emerald-200/90 bg-white shadow-sm">
        <div class="flex items-start gap-3.5 bg-emerald-50/70 p-6 text-sm text-emerald-800 sm:px-8">
            <i class="fa-solid fa-circle-check mt-0.5 text-base text-emerald-600" aria-hidden="true"></i>
            <div class="space-y-1">
                <p class="font-semibold">Cette inscription est entièrement payée.</p>
                <p class="text-xs text-emerald-700/90">
                    Aucun versement supplémentaire n'est requis pour cette formation.
                </p>
            </div>
        </div>
    </div>
    @else
    <form
        method="POST"
        action="{{ route('student.payments.store', $enrollment->id) }}"
        class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"
        x-data="{
                amount: {{ $initialAmount }},
                min: {{ $min }},
                max: {{ $max }},
                formatFcfa(val) {
                    const num = Number(val);
                    if (!Number.isFinite(num) || num < 0) return '0 FCFA';
                    return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' FCFA';
                }
            }">
        @csrf

        <div class="space-y-5 p-6 sm:p-8">
            <div>
                <h2 class="font-display text-base font-bold text-slate-900">
                    Définir le montant du versement
                </h2>
                <p class="text-xs text-slate-500">
                    Saisissez un montant compris entre {{ $fcfa($min) }} et {{ $fcfa($max) }}.
                </p>
            </div>

            <div>
                <div class="mb-1.5 flex items-center justify-between gap-2">
                    <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Montant (FCFA)
                    </label>
                    <span class="text-xs font-semibold text-[#4662bf]" x-text="formatFcfa(amount)"></span>
                </div>

                <input
                    type="number"
                    id="amount"
                    name="amount"
                    required
                    step="1"
                    min="{{ $min }}"
                    max="{{ $max }}"
                    x-model.number="amount"
                    class="w-full rounded-xl border border-slate-200/80 bg-white px-4 py-2.5 text-sm font-medium text-slate-900 transition focus:border-[#4662bf] focus:outline-none focus:ring-2 focus:ring-[#4662bf]/20">

                @error('amount')
                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror

                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        @click="amount = min"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200/80 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-[#4662bf]/40 hover:bg-[#4662bf]/10 hover:text-[#4662bf]">
                        <span>Minimum ({{ $fcfa($min) }})</span>
                    </button>

                    @if ($max > $min)
                    <button
                        type="button"
                        @click="amount = max"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200/80 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-[#4662bf]/40 hover:bg-[#4662bf]/10 hover:text-[#4662bf]">
                        <span>Solder ({{ $fcfa($max) }})</span>
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse justify-between gap-3 border-t border-slate-200/70 bg-slate-50/70 px-6 py-4 sm:flex-row sm:items-center sm:px-8">
            <p class="text-xs text-slate-400">
                Vous pourrez finaliser le règlement à l'étape suivante.
            </p>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#4662bf] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#3b52a3] focus:outline-none focus:ring-2 focus:ring-[#4662bf]/30">
                <span>Continuer vers le paiement</span>
                <i class="fa-solid fa-arrow-right text-[11px]" aria-hidden="true"></i>
            </button>
        </div>
    </form>
    @endif
</div>
@endsection