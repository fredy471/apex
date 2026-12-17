@extends('layouts.admin')

@section('content')
@php
    $user = $student->user;
    $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))
        ?: ($user->name ?? 'Étudiant');

    $enrollments = $student->enrollments;
    $totalPaid = $student->payments->sum('amount');

    $expectedAmount = $enrollments->sum(function ($enrollment) {
        $session = $enrollment->trainingSession;
        return (float) ($session->price ?? $session->training?->price ?? 0);
    });

    $remainingAmount = max($expectedAmount - $totalPaid, 0);
@endphp

<div class="space-y-6">

    <!-- En-tête de page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.students.index') }}"
               title="Retour à la liste"
               class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-slate-200/80 text-slate-600 hover:text-slate-900 hover:border-slate-300 shadow-sm transition">
                &larr;
            </a>
            <div>
                <h1 class="font-display font-bold text-primary text-2xl tracking-tight">{{ $fullName }}</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Fiche détaillée de l'étudiant, de ses inscriptions et de son suivi financier.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.students.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/80 text-xs font-bold rounded-xl shadow-sm transition">
                Tous les étudiants
            </a>
        </div>
    </div>

    <!-- Cartes indicateurs -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Inscriptions</p>
            <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ $enrollments->count() }}</p>
            <p class="text-xs text-slate-500 mt-1">Session(s) associée(s)</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total payé (validé)</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1.5">
                {{ number_format($totalPaid, 0, ',', ' ') }} FCFA
            </p>
            <p class="text-xs text-slate-500 mt-1">{{ $student->payments->count() }} paiement(s) validé(s)</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Reste à payer (estimé)</p>
            <p class="text-2xl font-bold text-amber-600 mt-1.5">
                {{ number_format($remainingAmount, 0, ',', ' ') }} FCFA
            </p>
            <p class="text-xs text-slate-500 mt-1">
                Sur {{ number_format($expectedAmount, 0, ',', ' ') }} FCFA attendu
            </p>
        </div>
    </div>

    <!-- Contenu principal : Infos étudiant + Inscriptions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Colonne gauche : Informations personnelles -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm space-y-4 h-fit">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200/60 flex items-center justify-center text-slate-700 font-bold text-sm shrink-0">
                    {{ mb_strtoupper(mb_substr($fullName, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <h2 class="font-bold text-slate-900 text-base truncate">{{ $fullName }}</h2>
                    <p class="text-xs text-slate-500 truncate">{{ $user->email ?? 'Email non renseigné' }}</p>
                </div>
            </div>

            <dl class="space-y-3 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-400 font-medium">Téléphone</dt>
                    <dd class="font-semibold text-slate-800">{{ $user->phone ?? $student->phone ?? 'Non renseigné' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <dt class="text-slate-400 font-medium">Inscrit le</dt>
                    <dd class="font-semibold text-slate-800">
                        {{ $student->created_at ? $student->created_at->format('d/m/Y') : '-' }}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Colonne droite : Formations & sessions -->
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-900 text-sm">Formations et sessions</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Historique des inscriptions de l'étudiant.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/70 text-slate-400 border-b border-slate-100 uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-5 font-semibold">Formation</th>
                            <th class="py-3 px-5 font-semibold">Période</th>
                            <th class="py-3 px-5 font-semibold">Statut</th>
                            <th class="py-3 px-5 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($enrollments as $enrollment)
                            @php
                                $session = $enrollment->trainingSession;
                                $training = $session?->training;
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5">
                                    <p class="font-bold text-slate-900 text-sm">
                                        {{ $training->title ?? 'Formation' }}
                                    </p>
                                    @if($enrollment->enrolled_at)
                                        <p class="text-[11px] text-slate-400">
                                            Inscrit le {{ \Carbon\Carbon::parse($enrollment->enrolled_at)->format('d/m/Y') }}
                                        </p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                    @if($session?->start_date && $session?->end_date)
                                        Du {{ \Carbon\Carbon::parse($session->start_date)->format('d/m/Y') }}
                                        au {{ \Carbon\Carbon::parse($session->end_date)->format('d/m/Y') }}
                                    @else
                                        <span class="text-slate-400 italic">Dates non définies</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    @if(is_object($enrollment->status) && method_exists($enrollment->status, 'label'))
                                        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-700 border border-slate-200/80">
                                            {{ $enrollment->status->label() }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-700 border border-slate-200/80">
                                            {{ $enrollment->status?->value ?? $enrollment->status ?? 'En cours' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    @if($session && \Illuminate\Support\Facades\Route::has('admin.training-sessions.show'))
                                        <a href="{{ route('admin.training-sessions.show', $session) }}"
                                           class="inline-flex items-center px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg font-semibold transition">
                                            Session
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-slate-400 text-xs">
                                    Aucune inscription enregistrée pour cet étudiant.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Résultats des évaluations -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900 text-sm">Résultats des évaluations</h2>
            <p class="text-xs text-slate-500 mt-0.5">Notes de cet étudiant pour les sessions auxquelles il est inscrit.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 border-b border-slate-100 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5 font-semibold">Formation</th>
                        <th class="py-3 px-5 font-semibold">Évaluation</th>
                        <th class="py-3 px-5 font-semibold">Date</th>
                        <th class="py-3 px-5 font-semibold text-right">Résultat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($evaluations as $evaluation)
                        @php
                            $note = $evaluation->evaluationResults->first()?->note;
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3.5 px-5 font-semibold text-slate-800">
                                {{ $evaluation->trainingSession?->training?->title ?? 'Formation supprimée' }}
                                @if($evaluation->trainingSession?->start_date)
                                    <p class="mt-1 text-[11px] font-normal text-slate-400">
                                        Session du {{ $evaluation->trainingSession->start_date->format('d/m/Y') }}
                                        @if($evaluation->trainingSession->end_date)
                                            au {{ $evaluation->trainingSession->end_date->format('d/m/Y') }}
                                        @endif
                                    </p>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-slate-900">
                                {{ $evaluation->title }}
                            </td>
                            <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                {{ $evaluation->evaluation_date?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="py-3.5 px-5 text-right font-bold text-slate-900 whitespace-nowrap">
                                {{ $note !== null
                                    ? rtrim(rtrim(number_format((float) $note, 2, ',', ''), '0'), ',') . ' / 20'
                                    : 'Non noté' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400 text-xs">
                                Aucune évaluation enregistrée pour les sessions de cet étudiant.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Historique des paiements validés -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900 text-sm">Paiements validés</h2>
            <p class="text-xs text-slate-500 mt-0.5">Liste des versements confirmés pour cet étudiant.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 border-b border-slate-100 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5 font-semibold">Date</th>
                        <th class="py-3 px-5 font-semibold">Formation</th>
                        <th class="py-3 px-5 font-semibold">Mode de paiement</th>
                        <th class="py-3 px-5 font-semibold text-right">Montant</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($student->payments as $payment)
                        @php
                            $paymentEnrollment = $enrollments->firstWhere('id', $payment->enrollment_id);
                            $paymentTrainingTitle = $paymentEnrollment?->trainingSession?->training?->title ?? '-';
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                {{ $payment->created_at ? $payment->created_at->format('d/m/Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-slate-800">
                                {{ $paymentTrainingTitle }}
                            </td>
                            <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                {{ $payment->payment_method ?? $payment->method ?? '-' }}
                            </td>
                            <td class="py-3.5 px-5 text-right font-bold text-emerald-600 whitespace-nowrap">
                                {{ number_format((float) $payment->amount, 0, ',', ' ') }} FCFA
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400 text-xs">
                                Aucun paiement validé pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection