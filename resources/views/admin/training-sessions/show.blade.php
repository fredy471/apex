@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto space-y-6">

        {{-- En-tête & navigation --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="items-center gap-3 flex">
                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-slate-900 hover:border-slate-300 transition">
                    &larr;
                </a>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-2xl font-bold text-slate-900">
                            {{ $trainingSession->training->title ?? 'Formation' }}
                        </h1>
                        <span class="px-2.5 py-0.5 text-xs hidden md:flex font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $trainingSession->status?->label() ?? $trainingSession->status?->value ?? 'planifiée' }}
                        </span>
                    </div>
                    <p class="text-sm text-black mt-0.5">
                        Session du {{ \Carbon\Carbon::parse($trainingSession->start_date)->format('d/m/Y') }}
                        au {{ \Carbon\Carbon::parse($trainingSession->end_date)->format('d/m/Y') }}
                    </p>
                    <span class="px-2.5 py-0.5 text-xs flex-1 md:hidden font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $trainingSession->status?->label() ?? $trainingSession->status?->value ?? 'planifiée' }}
                    </span>
                </div>
            </div>

            <div class="flex items-center justify-between gap-2">
                @if(is_null($trainingSession->max_participants) || $registeredCount < $trainingSession->max_participants)
                    <a href="{{ route('admin.training-sessions.students.create', $trainingSession) }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-lg bg-primary hover:bg-[#3b52a3] text-white shadow-sm transition">
                        <span>+ Nouvel étudiant</span>
                    </a>
                    @endif

                    <a href="{{ route('admin.trainings.show', $trainingSession->training_id) }}"
                        class="px-4 py-2 text-xs font-semibold rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 transition">
                        Voir la formation
                    </a>
            </div>
        </div>

        {{-- Cartes KPI --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

            {{-- Cours réalisés --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-sm text-slate-500 font-medium">Cours réalisés</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-3">
                    {{ $completedCourses }}
                </h3>
            </div>

            {{-- Inscrits --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-sm text-slate-500 font-medium">Étudiants inscrits</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-3">
                    {{ $registeredCount }}
                    <span class="text-sm font-normal text-slate-400">
                        / {{ $trainingSession->max_participants ?? '∞' }}
                    </span>
                </h3>
            </div>

            {{-- Montant attendu --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-sm text-slate-500 font-medium">Montant attendu</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-3">
                    {{ number_format($expectedAmount, 0, ',', ' ') }} FCFA
                </h3>
            </div>

            {{-- Montant encaissé --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-sm text-slate-500 font-medium">Montant encaissé</p>
                <h3 class="text-2xl font-bold text-emerald-600 mt-3">
                    {{ number_format($collectedAmount, 0, ',', ' ') }} FCFA
                </h3>
            </div>

            {{-- Reste --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-sm text-slate-500 font-medium">Reste à encaisser</p>
                <h3 class="text-2xl font-bold text-orange-600 mt-3">
                    {{ number_format($remainingAmount, 0, ',', ' ') }} FCFA
                </h3>
            </div>

            {{-- Recouvrement --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex justify-between items-center">
                    <p class="text-sm text-slate-500 font-medium">Recouvrement</p>
                    <span class="text-sm font-bold text-blue-600">
                        {{ number_format($recoveryRate, 1, ',', ' ') }}%
                    </span>
                </div>

                <div class="mt-4 bg-slate-100 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-blue-600 h-full rounded-full"
                        style="width: {{ min($recoveryRate, 100) }}%">
                    </div>
                </div>
            </div>

        </div>

        {{-- Graphiques Chart.js --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Attendu / Encaissé / Reste à encaisser --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Suivi financier</h2>
                        <p class="text-xs text-slate-500">Montant attendu, encaissé et restant (FCFA)</p>
                    </div>
                    <span class="text-xs font-bold text-blue-600">
                        {{ number_format($recoveryRate, 1, ',', ' ') }}%
                    </span>
                </div>
                <div class="h-64 relative">
                    <canvas id="recoveryChart"></canvas>
                </div>
            </div>

            {{-- Répartition par mode de paiement --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Modes de paiement</h2>
                        <p class="text-xs text-slate-500">Espèces, Mobile Money et Virement</p>
                    </div>
                </div>
                <div class="h-64 relative flex items-center justify-center">
                    <canvas id="paymentMethodChart"></canvas>
                </div>
            </div>

        </div>

        {{-- Contenu principal : Infos session + Liste des inscrits --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Colonne gauche : Détails de la session --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">
                        Informations de la session
                    </h2>

                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Formation</dt>
                            <dd class="font-semibold text-slate-800 text-right">
                                {{ $trainingSession->training->title ?? '-' }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Date de début</dt>
                            <dd class="font-medium text-slate-800">
                                {{ \Carbon\Carbon::parse($trainingSession->start_date)->format('d/m/Y') }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Date de fin</dt>
                            <dd class="font-medium text-slate-800">
                                {{ \Carbon\Carbon::parse($trainingSession->end_date)->format('d/m/Y') }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Capacité max</dt>
                            <dd class="font-medium text-slate-800">
                                {{ $trainingSession->max_participants ?? 'Non définie' }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Formateur</dt>
                            <dd class="font-medium text-slate-800">
                                @if($trainingSession->trainer?->user)
                                {{ $trainingSession->trainer->user->first_name }} {{ $trainingSession->trainer->user->last_name }}
                                @else
                                Non assigné
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Colonne droite : Apprenants inscrits --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                        <h2 class="text-base font-bold text-slate-900">
                            Apprenants inscrits ({{ $registeredCount }})
                        </h2>
                    </div>

                    @if($enrollments->isEmpty())
                    <div class="text-center py-10 text-sm text-slate-500">
                        Aucun apprenant inscrit à cette session pour le moment.
                    </div>
                    @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    <th class="py-3 pr-4">Apprenant</th>
                                    <th class="py-3 px-4">Payé / Reste</th>
                                    <th class="py-3 px-4">Progression</th>
                                    <th class="py-3 px-4">Statut</th>
                                    <th class="py-3 pl-4 text-right">Inscription</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @foreach($enrollments as $enrollment)
                                @php
                                $pct = min(round($enrollment->payment_percentage ?? 0), 100);
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3 pr-4">
                                        <div class="font-semibold text-slate-800">
                                            {{ $enrollment->student->user->first_name . ' ' . $enrollment->student->user->last_name ?? 'Apprenant' }}
                                        </div>
                                        <div class="text-xs text-slate-500">
                                            {{ $enrollment->student->user->email ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap text-xs">
                                        <div class="font-semibold text-emerald-600">
                                            Payé : {{ number_format($enrollment->paid_amount ?? 0, 0, ',', ' ') }} FCFA
                                        </div>
                                        <div class="text-orange-600">
                                            Reste : {{ number_format($enrollment->remaining_payment ?? 0, 0, ',', ' ') }} FCFA
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 w-36">
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <span class="font-semibold text-slate-700">{{ $pct }}%</span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                            <div class="bg-emerald-500 h-2 rounded-full"
                                                style="width: {{ $pct }}%"></div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <x-status-badge :status="$enrollment->status ?? 'inscrit'" />
                                    </td>
                                    <td class="py-3 pl-4 text-right text-slate-500 whitespace-nowrap">
                                        {{ optional($enrollment->created_at)->format('d/m/Y') ?? '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>



        {{-- Bloc suppression conditionnelle (visible uniquement si aucun inscrit) --}}
        @if($canDelete)
        <div class="bg-white rounded-2xl border border-rose-200/80 p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        {{-- Icône corbeille --}}
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-sm font-bold text-slate-900">Supprimer cette session</h3>
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                0 inscrit
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Cette session n'a aucun apprenant inscrit. Vous pouvez la retirer définitivement. Cette suppresion est definitive
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.training-sessions.destroy', $trainingSession) }}" method="POST" class="shrink-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold rounded-xl text-rose-700 bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 transition cursor-pointer">
                        <span>Supprimer la session</span>
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const formatFcfa = (value) =>
            new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';

        const recoveryCanvas = document.getElementById('recoveryChart');

        if (recoveryCanvas) {
            new Chart(recoveryCanvas, {
                type: 'bar',
                data: {
                    labels: ['Attendu', 'Encaissé', 'Reste à encaisser'],
                    datasets: [{
                        label: 'Montant (FCFA)',
                        data: [
                            @json((float) $expectedAmount),
                            @json((float) $collectedAmount),
                            @json((float) $remainingAmount)
                        ],
                        backgroundColor: ['#64748b', '#10b981', '#f97316'],
                        borderRadius: 8,
                        maxBarThickness: 54
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => formatFcfa(ctx.parsed.y)
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (val) =>
                                    new Intl.NumberFormat('fr-FR').format(val)
                            }
                        }
                    }
                }
            });
        }

        const paymentCanvas = document.getElementById('paymentMethodChart');

        if (paymentCanvas) {
            new Chart(paymentCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Espèces', 'Mobile Money', 'Virement'],
                    datasets: [{
                        data: [
                            @json((float)($paymentDistribution['especes'] ?? 0)),
                            @json((float)($paymentDistribution['mobile_money'] ?? 0)),
                            @json((float)($paymentDistribution['virement'] ?? 0))
                        ],
                        backgroundColor: ['#3b82f6', '#f59e0b', '#8b5cf6'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) =>
                                    `${ctx.label}: ${formatFcfa(ctx.parsed)}`
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush