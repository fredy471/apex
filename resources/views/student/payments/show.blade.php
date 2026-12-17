@extends('layouts.student')

@section('content')
@use('App\Enums\PaymentStatus')

<div class="mx-auto max-w-3xl space-y-6">
    {{-- Fil de retour & En-tête --}}
    <div class="space-y-2">
        <a
            href="{{ route('student.courses.index') }}"
            class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 transition hover:text-[#4662bf]">
            <i class="fa-solid fa-arrow-left text-[11px]" aria-hidden="true"></i>
            <span>Retour à mes cours</span>
        </a>

        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900">
                    Paiement de la formation
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $payment->enrollment->trainingSession?->training?->title ?? 'Formation supprimée' }}
                </p>
            </div>

            <span class="inline-flex items-center rounded-full border border-slate-200/80 bg-slate-100/80 px-3 py-1 text-xs font-bold text-slate-700">
                
            </span>
        </div>
    </div>

    {{-- Messages d'erreur / intégration --}}
    @if (session('error'))
    <div role="alert" class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/90 p-4 text-sm text-rose-800">
        <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-600" aria-hidden="true"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    @if ($integrationError)
    <div role="alert" class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50/90 p-4 text-sm text-amber-800">
        <i class="fa-solid fa-triangle-exclamation mt-0.5 text-amber-600" aria-hidden="true"></i>
        <span>{{ $integrationError }}</span>
    </div>
    @endif

    {{-- Carte de lancement du paiement --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-200/70 bg-slate-50/60 p-6 sm:flex-row sm:items-center sm:px-8">
            <div class="space-y-1">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Montant à régler
                </p>
                <p class="font-display text-2xl font-bold text-slate-900">
                    {{ number_format((int) $payment->amount, 0, ',', ' ') }}
                    <span class="text-sm font-semibold text-slate-500">FCFA</span>
                </p>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                En attente de règlement
            </span>
        </div>

        <div class="space-y-5 p-6 sm:p-8">
            <p class="text-sm text-slate-600">
                Cliquez sur le bouton ci-dessous pour ouvrir la page de paiement et finaliser votre inscription.
            </p>

            @if ($paymentUrl)
            <div>
                <a
                    href="{{ $paymentUrl }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#4662bf] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#3b52a3] focus:outline-none focus:ring-2 focus:ring-[#4662bf]/30">
                    <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
                    <span>Procéder au paiement</span>
                </a>
            </div>
            @else
            <p class="rounded-xl border border-slate-200/70 bg-slate-50 px-4 py-3 text-xs text-slate-500">
                Le lien de paiement est indisponible pour le moment.
            </p>
            @endif
        </div>
    </div>
</div>
@endsection