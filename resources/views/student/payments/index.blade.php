@extends('layouts.student')
@section('content')
@php
use App\Enums\PaymentStatus;

$fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ').' FCFA';
@endphp

<div class="mb-6 grid gap-4 sm:grid-cols-2">
    <div class="rounded-lg border p-4">
        <p class="text-sm text-gray-600">Total validé</p>
        <p class="text-xl font-semibold">{{ $fcfa($validated) }}</p>
    </div>
    <div class="rounded-lg border p-4">
        <p class="text-sm text-gray-600">En attente de validation</p>
        <p class="text-xl font-semibold">{{ $fcfa($pending) }}</p>
    </div>
</div>

<div class="overflow-x-auto">
    <table class="min-w-full text-left text-sm">
        <caption class="sr-only">Historique de vos paiements</caption>
        <thead>
            <tr class="border-b">
                <th scope="col" class="px-3 py-2">Date</th>
                <th scope="col" class="px-3 py-2">Formation</th>
                <th scope="col" class="px-3 py-2">Montant</th>
                <th scope="col" class="px-3 py-2">Mode</th>
                <th scope="col" class="px-3 py-2">Référence</th>
                <th scope="col" class="px-3 py-2">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
            <tr class="border-b">
                <td class="px-3 py-2 whitespace-nowrap">{{ $payment->payment_date ? \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d/m/Y') : '—' }}</td>
                <td class="px-3 py-2">{{ $payment->enrollment->trainingSession?->training?->title ?? 'Formation supprimée' }}</td>
                <td class="px-3 py-2 whitespace-nowrap">{{ $fcfa($payment->amount) }}</td>
                <td class="px-3 py-2">{{ $payment->payment_method?->label() ?? '—' }}</td>
                <td class="px-3 py-2 font-mono text-xs">{{ $payment->reference ?? '—' }}</td>
                <td class="px-3 py-2">
                    <a href="{{ route('student.payments.show', $payment->id) }}" class="inline-block">
                        <x-status-badge :status="$payment->status ?? '—'" />
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-3 py-4 text-center">Aucun paiement enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $payments->links() }}
@endsection