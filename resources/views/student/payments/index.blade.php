@extends('layouts.student')

@section('content')
@php
use App\Enums\PaymentStatus;

$fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ') . ' FCFA';
@endphp

<div class="mx-auto max-w-6xl space-y-6">
    {{-- En-tête de la page --}}
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900">
                Mes paiements
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Suivez vos versements validés, ceux en attente de confirmation et l'historique de vos transactions.
            </p>
        </div>

        <a
            href="{{ route('student.courses.index') }}"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-[#4662bf]/40 hover:text-[#4662bf]">
            <i class="fa-solid fa-graduation-cap text-[11px]" aria-hidden="true"></i>
            <span>Voir mes cours</span>
        </a>
    </div>

    {{-- Cartes de synthèse financière --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Total validé
                </p>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fa-solid fa-circle-check text-xs" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-2 font-display text-xl font-bold text-slate-900">
                {{ $fcfa($validated) }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    En attente de validation
                </p>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <i class="fa-solid fa-clock text-xs" aria-hidden="true"></i>
                </span>
            </div>
            <p class="mt-2 font-display text-xl font-bold text-slate-900">
                {{ $fcfa($pending) }}
            </p>
        </div>
    </div>

    {{-- Tableau d'historique --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="border-b border-slate-200/70 bg-slate-50/60 px-6 py-4">
            <h2 class="font-display text-base font-bold text-slate-900">
                Historique des paiements
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/70 text-left text-sm">
                <caption class="sr-only">Historique de vos paiements</caption>
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Date
                        </th>
                        <th scope="col" class="px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Formation
                        </th>
                        <th scope="col" class="px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Montant
                        </th>
                        <th scope="col" class="px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Mode
                        </th>
                        <th scope="col" class="px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Référence
                        </th>
                        <th scope="col" class="px-5 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            Statut
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 bg-white">
                    @forelse ($payments as $payment)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-slate-600">
                            {{ $payment->payment_date ? \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d/m/Y') : '—' }}
                        </td>
                        <td class="px-5 py-3.5 font-medium text-slate-900">
                            {{ $payment->enrollment->trainingSession?->training?->title ?? 'Formation supprimée' }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 font-display text-sm font-bold text-slate-900">
                            {{ $fcfa($payment->amount) }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-600">
                            {{ $payment->payment_method?->label() ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-slate-500">
                            {{ $payment->reference ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <a
                                href="{{ route('student.payments.show', $payment->id) }}"
                                class="inline-flex items-center rounded-full transition hover:opacity-85"
                                title="Voir les détails du paiement">
                                <x-status-badge :status="$payment->status ?? '—'" />
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center">
                            <div class="mx-auto flex max-w-sm flex-col items-center gap-2">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                    <i class="fa-solid fa-receipt text-sm" aria-hidden="true"></i>
                                </span>
                                <p class="text-sm font-semibold text-slate-700">
                                    Aucun paiement enregistré
                                </p>
                                <p class="text-xs text-slate-400">
                                    Vos transactions apparaîtront ici dès votre premier règlement.
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
        <div class="border-t border-slate-200/70 bg-slate-50/50 px-5 py-3.5">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection