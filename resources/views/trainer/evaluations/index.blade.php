@extends('layouts.trainer')

@section('content')
@php
$date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
@endphp

<div class="space-y-8">

    {{-- 1. Navigation & En-tête --}}
    <header class="space-y-4">
        <div>
            <a href="{{ route('trainer.sessions.show', $session->id) }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900">
                <i class="fa-solid fa-arrow-left text-[11px] text-slate-400"></i>
                <span>Retour à la session</span>
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Suivi pédagogique
                    </span>
                    <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-primary">
                        Évaluations
                    </h1>
                    <p class="mt-1.5 inline-flex items-center gap-1.5 text-xs text-slate-500">
                        <i class="fa-solid fa-graduation-cap text-secondary"></i>
                        <span class="font-medium text-slate-700">{{ $session->training?->title ?? 'Formation supprimée' }}</span>
                    </p>
                </div>

                <div class="shrink-0">
                    @if ($canWrite)
                    <a href="{{ route('trainer.evaluations.create', $session->id) }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-primary/90">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>Nouvelle évaluation</span>
                    </a>
                    @else
                    <x-badge tone="slate">Lecture seule : session non en cours</x-badge>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- 2. Liste des évaluations --}}
    <section aria-labelledby="evaluations-title" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 id="evaluations-title" class="font-display text-base font-bold text-slate-900">
                Liste des évaluations
            </h2>
            <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                {{ $evaluations->count() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <caption class="sr-only">Évaluations de cette session</caption>
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th scope="col" class="px-5 py-3.5">Évaluation</th>
                        <th scope="col" class="px-5 py-3.5">Date</th>
                        <th scope="col" class="px-5 py-3.5">Notes saisies</th>
                        <th scope="col" class="px-5 py-3.5 text-right"><span class="sr-only">Action</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($evaluations as $evaluation)
                    @php
                    $isComplete = $evaluation->graded_count >= $enrolledCount && $enrolledCount > 0;
                    @endphp
                    <tr class="transition-colors hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                            {{ $evaluation->title }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-regular fa-calendar text-[11px] text-slate-400"></i>
                                <span>{{ $date($evaluation->evaluation_date) }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <span class="font-semibold text-slate-900">
                                    {{ $evaluation->graded_count }} / {{ $enrolledCount }}
                                </span>
                                <x-badge :tone="$isComplete ? 'green' : 'amber'">
                                    {{ $isComplete ? 'Complète' : 'Incomplète' }}
                                </x-badge>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('trainer.evaluations.show', [$session->id, $evaluation->id]) }}"
                                class="inline-flex items-center gap-1.5 font-semibold text-primary transition hover:text-primary/80">
                                <span>{{ $canWrite ? 'Saisir les notes' : 'Voir les notes' }}</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-slate-400">
                            Aucune évaluation pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection