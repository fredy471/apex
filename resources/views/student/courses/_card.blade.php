@use('App\Enums\CourseResult')
@use('App\Enums\ConductLevel')
@use('App\Services\StudentProgressService')

@php
$session = $enrollment->trainingSession;
$training = $session?->training;
$teacher = $session?->trainer?->user;

$teacherName = $teacher
? trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '')) ?: 'Non assigné'
: 'Non assigné';

$startFormatted = $session?->start_date
? \Illuminate\Support\Carbon::parse($session->start_date)->format('d/m/Y')
: '—';

$endFormatted = $session?->end_date
? \Illuminate\Support\Carbon::parse($session->end_date)->format('d/m/Y')
: '—';

$fcfa = fn ($n) => number_format((int) $n, 0, ',', ' ') . ' FCFA';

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

$held = (int) ($s['held'] ?? 0);
$attended = (int) ($s['attended'] ?? 0);
$late = (int) ($s['late'] ?? 0);
$ratePercent = ($s['rate'] ?? null) !== null ? (int) min(max(round($s['rate'] * 100), 0), 100) : null;
$remaining = (int) ($s['remaining'] ?? 0);
@endphp

<article class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:border-slate-300/90 hover:shadow-md">

    <div>
        {{-- En-tête : titre & résultat --}}
        <div class="flex items-start justify-between gap-3">
            <h3 class="font-display text-base font-bold leading-snug text-slate-900">
                {{ $training?->title ?? 'Formation supprimée' }}
            </h3>

            <div class="shrink-0">
                <x-badge :tone="$resultTone">
                    {{ ($s['result'] ?? null)?->label() ?? '—' }}
                </x-badge>
            </div>
        </div>

        {{-- Formateur & période --}}
        <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1.5">
                <i class="fa-regular fa-user text-slate-400"></i>
                <span class="font-medium text-slate-700">{{ $teacherName }}</span>
            </span>

            <span class="inline-flex items-center gap-1.5">
                <i class="fa-regular fa-calendar text-slate-400"></i>
                <span>{{ $startFormatted }} &rarr; {{ $endFormatted }}</span>
            </span>
        </div>

        {{-- Grille de mini-cartes d'indicateurs --}}
        <div class="mt-4 space-y-2.5 text-xs">

            {{-- Rangée 1 : Moyenne & Séances réalisées --}}
            <div class="grid grid-cols-2 gap-2.5">
                {{-- Mini-carte Moyenne --}}
                <div class="rounded-xl border border-slate-200/70 bg-slate-50/60 p-3">
                    <div class="flex items-center justify-between text-[11px] font-medium text-slate-500">
                        <span>Moyenne</span>
                        <i class="fa-regular fa-star text-slate-400"></i>
                    </div>
                    <p class="mt-1.5 font-display text-sm font-bold text-slate-900">
                        @if (($s['average'] ?? null) !== null)
                        {{ $s['average'] }} <span class="text-xs font-normal text-slate-400">/ 20</span>
                        @else
                        <span class="font-normal text-slate-400">—</span>
                        @endif
                    </p>
                </div>

                {{-- Mini-carte Séances réalisées --}}
                <div class="rounded-xl border border-slate-200/70 bg-slate-50/60 p-3">
                    <div class="flex items-center justify-between text-[11px] font-medium text-slate-500">
                        <span>Séances</span>
                        <i class="fa-regular fa-clock text-slate-400"></i>
                    </div>
                    <p class="mt-1.5 font-display text-sm font-bold text-slate-900">
                        {{ $held }} <span class="text-xs font-normal text-slate-400">{{ $held > 1 ? 'réalisées' : 'réalisée' }}</span>
                    </p>
                </div>
            </div>

            {{-- Rangée 2 : Présence --}}
            <div class="rounded-xl border border-slate-200/70 bg-slate-50/60 p-3">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                        <i class="fa-solid fa-chart-simple text-slate-400"></i>
                        <span>Présence</span>
                    </span>

                    <span class="font-semibold text-slate-800">
                        @if ($ratePercent !== null)
                        {{ $attended }}/{{ $held }}
                        <span class="ml-1 font-bold text-primary">({{ $ratePercent }} %)</span>
                        @else
                        <span class="font-normal text-slate-400">—</span>
                        @endif
                    </span>
                </div>

                @if ($ratePercent !== null)
                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-200/70">
                    <div class="h-full rounded-full bg-primary transition-all duration-300"
                        style="width: {{ $ratePercent }}%"></div>
                </div>
                @endif
            </div>

            {{-- Rangée 3 : Conduite --}}
            <div class="rounded-xl border border-slate-200/70 bg-slate-50/60 p-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                        <i class="fa-solid fa-shield-halved text-slate-400"></i>
                        <span>Conduite</span>
                    </span>

                    @if ($s['conduct'] ?? null)
                    <x-badge :tone="$conductTone">
                        {{ $s['conduct']->label() }}
                    </x-badge>
                    @else
                    <span class="text-slate-400">—</span>
                    @endif
                </div>

                <p class="mt-1.5 text-[11px] text-slate-500">
                    @if ($s['conduct'] ?? null)
                    {{ $late }} retard(s) enregistré(s) sur {{ $held }} séances
                    @elseif ($held > 0)
                    Non évaluée ({{ StudentProgressService::MIN_SESSIONS_FOR_CONDUCT }} séances min.)
                    @else
                    Aucune séance effectuée pour le moment
                    @endif
                </p>
            </div>

            {{-- Rangée 4 : Paiement --}}
            <div class="rounded-xl border border-slate-200/70 bg-slate-50/60 p-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                        <i class="fa-solid fa-wallet text-slate-400"></i>
                        <span>Paiement</span>
                    </span>

                    <x-badge :tone="$payTone">
                        {{ $payLabel }}
                    </x-badge>
                </div>

                <div class="mt-1.5 flex flex-wrap items-baseline justify-between gap-2">
                    <p class="font-display text-sm font-bold text-slate-900">
                        {{ $fcfa($s['paid'] ?? 0) }}
                        <span class="text-xs font-normal text-slate-400">/ {{ $fcfa($s['price'] ?? 0) }}</span>
                    </p>

                    @if ($remaining > 0)
                    <span class="text-[11px] font-medium text-amber-600">
                        Reste : {{ $fcfa($remaining) }}
                    </span>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- Actions en bas de carte --}}
    <div class="mt-4 flex items-center gap-2">
        <a href="{{ route('student.courses.show', $enrollment) }}"
            aria-label="Suivre le cours {{ $training?->title }}"
            class="group inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-primary/90">
            <span>Voir les details</span>
            <i class="fa-solid fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true"></i>
        </a>

        @if ($remaining > 0)
        <a href="{{ route('student.payments.create', $enrollment->id) }}"
            aria-label="Payer le solde pour {{ $training?->title }}"
            class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl border border-[#4662bf]/30 bg-[#4662bf]/5 px-3.5 py-2.5 text-xs font-bold text-[#4662bf] transition hover:border-[#4662bf]/50 hover:bg-[#4662bf]/10">
            <i class="fa-solid fa-credit-card text-[11px]" aria-hidden="true"></i>
            <span>Payer</span>
        </a>
        @endif
    </div>
</article>