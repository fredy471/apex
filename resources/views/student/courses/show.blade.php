@extends('layouts.student')

@section('content')
@use('App\Enums\AttendanceStatus')
@use('App\Enums\CourseResult')
@use('App\Enums\ConductLevel')
@use('App\Enums\PaymentStatus')
@use('App\Services\StudentProgressService')

@php
$s = $stats;
$training = $session->training;
$teacher = $session->trainer?->user;

$teacherName = $teacher
? (trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '')) ?: 'Non assigné')
: 'Non assigné';

$fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ') . ' FCFA';
$date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
$hour = fn ($h) => $h ? substr($h, 0, 5) : '—';
$note = fn ($n) => $n === null
? 'Non noté'
: rtrim(rtrim(number_format((float) $n, 2, ',', ''), '0'), ',') . ' / 20';

$resultTone = match ($s['result'] ?? null) {
CourseResult::ADMIS => 'green',
CourseResult::NON_ADMIS => 'red',
CourseResult::EN_ATTENTE => 'amber',
CourseResult::EN_COURS => 'blue',
default => 'slate',
};

$conductTone = ($s['conduct'] ?? null) ? match ($s['conduct']) {
ConductLevel::GREEN => 'green',
ConductLevel::YELLOW => 'amber',
ConductLevel::RED => 'red',
} : null;

$paymentStatus = $s['payment_status'] ?? null;
$payTone = ['solde' => 'green', 'partiel' => 'amber', 'impaye' => 'red'][$paymentStatus] ?? 'slate';
$payLabel = ['solde' => 'Soldé', 'partiel' => 'Partiel', 'impaye' => 'Impayé'][$paymentStatus] ?? '—';

$ratePercent = ($s['rate'] ?? null) !== null
? (int) min(max(round($s['rate'] * 100), 0), 100)
: null;
@endphp

<div class="space-y-7">

    {{-- 1. En-tête --}}
    <header class="space-y-4">
        <div>
            <a href="{{ route('student.courses.index') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900">
                <i class="fa-solid fa-arrow-left text-[11px] text-slate-400"></i>
                <span>Retour à mes cours</span>
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Suivi de formation
                    </span>
                    <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-primary">
                        {{ $training?->title ?? 'Formation supprimée' }}
                    </h1>
                </div>

                <div class="shrink-0">
                    <x-badge :tone="$resultTone" class="text-xs">
                        {{ ($s['result'] ?? null)?->label() ?? '—' }}
                    </x-badge>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-slate-100 pt-3.5 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5">
                    <i class="fa-regular fa-user text-slate-400"></i>
                    <span>Formateur :</span>
                    <strong class="font-semibold text-slate-800">{{ $teacherName }}</strong>
                </span>

                <span class="inline-flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-slate-400"></i>
                    <span>Session du <strong class="font-semibold text-slate-800">{{ $date($session->start_date) }}</strong> au <strong class="font-semibold text-slate-800">{{ $date($session->end_date) }}</strong></span>
                </span>

                <span class="inline-flex items-center gap-1.5">
                    <i class="fa-regular fa-clock text-slate-400"></i>
                    <span>Inscrit le <strong class="font-semibold text-slate-800">{{ $date($enrollment->enrolled_at) }}</strong></span>
                </span>
            </div>
        </div>
    </header>

    {{-- 2. Synthèse --}}
    <section aria-labelledby="synthese-title">
        <h2 id="synthese-title" class="sr-only">Synthèse</h2>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            {{-- Présence --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <span>Présence</span>
                    <i class="fa-solid fa-chart-simple text-slate-400"></i>
                </div>

                @if ($ratePercent !== null)
                <p class="mt-2 font-display text-2xl font-bold text-slate-900">
                    {{ $ratePercent }} <span class="text-sm font-semibold text-primary">%</span>
                </p>
                <p class="mt-1 text-xs font-medium text-slate-600">
                    {{ $s['attended'] }} / {{ $s['held'] }} séances
                </p>
                <p class="mt-0.5 text-[11px] text-slate-400">
                    {{ $s['late'] }} en retard · {{ $s['absent'] }} absence(s)
                </p>
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-primary transition-all duration-300"
                        style="width: {{ $ratePercent }}%"></div>
                </div>
                @else
                <p class="mt-2 font-display text-2xl font-bold text-slate-400">—</p>
                <p class="mt-1 text-xs text-slate-400">Aucune séance enregistrée</p>
                @endif
            </div>

            {{-- Moyenne --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <span>Moyenne</span>
                    <i class="fa-regular fa-star text-slate-400"></i>
                </div>

                <p class="mt-2 font-display text-2xl font-bold text-slate-900">
                    {{ ($s['average'] ?? null) !== null ? $note($s['average']) : '—' }}
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $s['noted'] ?? 0 }} note(s) sur {{ $s['evaluations'] ?? 0 }} évaluation(s)
                </p>
            </div>

            {{-- Conduite --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <span>Conduite</span>
                    <i class="fa-solid fa-shield-halved text-slate-400"></i>
                </div>

                @if ($s['conduct'] ?? null)
                <div class="mt-2.5">
                    <x-badge :tone="$conductTone" class="text-xs">
                        {{ $s['conduct']->label() }}
                    </x-badge>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    {{ $s['late'] }} retard(s) sur {{ $s['held'] }} séances
                </p>
                @elseif (($s['held'] ?? 0) > 0)
                <p class="mt-2 font-display text-2xl font-bold text-slate-400">—</p>
                <p class="mt-1 text-xs text-slate-400">
                    Non évaluée ({{ StudentProgressService::MIN_SESSIONS_FOR_CONDUCT }} séances min.)
                </p>
                @else
                <p class="mt-2 font-display text-2xl font-bold text-slate-400">—</p>
                <p class="mt-1 text-xs text-slate-400">Aucune séance effectuée</p>
                @endif
            </div>

            {{-- Paiement --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <span>Paiement</span>
                    <i class="fa-solid fa-wallet text-slate-400"></i>
                </div>

                <p class="mt-2 font-display text-base font-bold text-slate-900">
                    {{ $fcfa($s['paid'] ?? 0) }}
                    <span class="text-xs font-normal text-slate-400">/ {{ $fcfa($s['price'] ?? 0) }}</span>
                </p>

                <div class="mt-2">
                    <x-badge :tone="$payTone">{{ $payLabel }}</x-badge>
                </div>

                @if (($s['remaining'] ?? 0) > 0)
                <p class="mt-2 text-xs font-semibold text-amber-600">
                    Reste à payer : {{ $fcfa($s['remaining']) }}
                </p>
                @endif
            </div>
        </div>
    </section>

    {{-- 3. Séances --}}
    <section aria-labelledby="seances-title" class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 id="seances-title" class="font-display text-base font-bold text-slate-900">
                Séances
            </h2>
            <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                {{ $attendance->count() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <caption class="sr-only">Vos présences aux séances de cette session</caption>
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th scope="col" class="px-5 py-3">Date</th>
                        <th scope="col" class="px-5 py-3">Horaire</th>
                        <th scope="col" class="px-5 py-3 text-right">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($attendance as $row)
                    @php
                    $tone = match ($row->status) {
                    AttendanceStatus::PRESENT => 'green',
                    AttendanceStatus::RETARD => 'amber',
                    default => 'red',
                    };
                    @endphp
                    <tr class="transition hover:bg-slate-50/50">
                        <td class="px-5 py-3 font-medium text-slate-800 whitespace-nowrap">
                            {{ $date($row->date) }}
                        </td>
                        <td class="px-5 py-3 text-slate-600 whitespace-nowrap">
                            {{ $hour($row->start_time) }} &ndash; {{ $hour($row->end_time) }}
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-badge :tone="$tone">{{ $row->status->label() }}</x-badge>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-slate-400">
                            Aucune séance enregistrée pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 4. Évaluations --}}
    <section aria-labelledby="evaluations-title" class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 id="evaluations-title" class="font-display text-base font-bold text-slate-900">
                Évaluations
            </h2>
            <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                {{ $evaluations->count() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <caption class="sr-only">Vos notes aux évaluations de cette session</caption>
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th scope="col" class="px-5 py-3">Évaluation</th>
                        <th scope="col" class="px-5 py-3">Date</th>
                        <th scope="col" class="px-5 py-3 text-right">Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($evaluations as $evaluation)
                    <tr class="transition hover:bg-slate-50/50">
                        <td class="px-5 py-3 font-semibold text-slate-900">
                            {{ $evaluation->title }}
                        </td>
                        <td class="px-5 py-3 text-slate-600 whitespace-nowrap">
                            {{ $date($evaluation->evaluation_date) }}
                        </td>
                        <td class="px-5 py-3 text-right font-bold text-slate-900 whitespace-nowrap">
                            {{ $note($evaluation->note) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-slate-400">
                            Aucune évaluation pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 5. Paiements --}}
    <section aria-labelledby="paiements-title" class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 id="paiements-title" class="font-display text-base font-bold text-slate-900">
                Paiements
            </h2>
            <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                {{ $payments->count() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <caption class="sr-only">Historique des paiements de cette inscription</caption>
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th scope="col" class="px-5 py-3">Date</th>
                        <th scope="col" class="px-5 py-3">Montant</th>
                        <th scope="col" class="px-5 py-3">Mode</th>
                        <th scope="col" class="px-5 py-3">Référence</th>
                        <th scope="col" class="px-5 py-3 text-right">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $payment)
                    @php
                    $tone = match ($payment->status) {
                    PaymentStatus::VALIDE => 'green',
                    PaymentStatus::EN_ATTENTE => 'amber',
                    default => 'red',
                    };
                    @endphp
                    <tr class="transition hover:bg-slate-50/50">
                        <td class="px-5 py-3 text-slate-600 whitespace-nowrap">
                            {{ $date($payment->payment_date) }}
                        </td>
                        <td class="px-5 py-3 font-bold text-slate-900 whitespace-nowrap">
                            {{ $fcfa($payment->amount) }}
                        </td>
                        <td class="px-5 py-3 text-slate-600 whitespace-nowrap">
                            {{ $payment->payment_method?->label() ?? '—' }}
                        </td>
                        <td class="px-5 py-3 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                            {{ $payment->reference ?? '—' }}
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <x-badge :tone="$tone">{{ $payment->status->label() }}</x-badge>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-400">
                            Aucun paiement enregistré.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/50 px-5 py-3.5 text-xs">
            <span class="text-slate-600">
                Total validé : <strong class="font-bold text-slate-900">{{ $fcfa($s['paid'] ?? 0) }}</strong>
            </span>
            <span class="text-slate-600">
                Reste à payer : <strong class="font-bold {{ ($s['remaining'] ?? 0) > 0 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $fcfa($s['remaining'] ?? 0) }}</strong>
            </span>
        </div>
    </section>

    {{-- 6. Règle d'admission --}}
    <div class="flex items-start gap-3 rounded-xl border border-slate-200/70 bg-slate-50/60 px-4 py-3.5 text-xs text-slate-500">
        <i class="fa-solid fa-circle-info mt-0.5 text-slate-400"></i>
        <p>
            <strong class="font-semibold text-slate-700">Règle d'admission :</strong>
            présence supérieure à {{ StudentProgressService::MIN_ATTENDANCE_PERCENT }} %
            et moyenne d'au moins {{ StudentProgressService::PASS_AVERAGE }} / 20, une fois la session terminée.
        </p>
    </div>
</div>
@endsection