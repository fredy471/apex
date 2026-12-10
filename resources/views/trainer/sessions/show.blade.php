@extends('layouts.trainer')

@section('content')
@php
    $date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
    $hour = fn ($h) => $h
        ? ($h instanceof \DateTimeInterface
            ? $h->format('H:i')
            : (\Illuminate\Support\Carbon::parse((string) $h)->format('H:i')))
        : '—';
    $totalStudents = $students->count();
@endphp

<div class="space-y-8">

    {{-- 1. Navigation & En-tête --}}
    <header class="space-y-4">
        <div>
            <a href="{{ route('trainer.sessions.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900">
                <i class="fa-solid fa-arrow-left text-[11px] text-slate-400"></i>
                <span>Retour à mes sessions</span>
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Détail de session
                    </span>
                    <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-primary">
                        {{ $session->training?->title ?? 'Formation supprimée' }}
                    </h1>
                    <p class="mt-1.5 inline-flex items-center gap-1.5 text-xs text-slate-500">
                        <i class="fa-regular fa-calendar text-secondary"></i>
                        <span>Session du <strong class="font-semibold text-slate-800">{{ $date($session->start_date) }}</strong> au <strong class="font-semibold text-slate-800">{{ $date($session->end_date) }}</strong></span>
                    </p>
                </div>

                <div class="shrink-0">
                    @if ($canWrite)
                        <a href="{{ route('trainer.attendance.create', $session->id) }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-primary/90">
                            <i class="fa-solid fa-plus text-[11px]"></i>
                            <span>Nouvelle séance</span>
                        </a>
                    @else
                        <x-badge tone="slate">Lecture seule : session non en cours</x-badge>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- 2. Synthèse --}}
    <section aria-label="Synthèse de la session" class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Étudiants inscrits</span>
                <i class="fa-solid fa-users text-xs text-primary"></i>
            </div>
            <p class="mt-2 font-display text-2xl font-bold text-slate-900">
                {{ $totalStudents }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Séances réalisées</span>
                <i class="fa-regular fa-calendar-check text-xs text-secondary"></i>
            </div>
            <p class="mt-2 font-display text-2xl font-bold text-slate-900">
                {{ $held }}
            </p>
        </div>
    </section>

    {{-- Incitation UX contextuelle à la création de séance --}}
    @if ($canWrite)
        <div class="flex flex-col justify-between gap-3 rounded-2xl border border-primary/15 bg-primary/[0.03] px-5 py-3.5 sm:flex-row sm:items-center">
            <div class="flex items-center gap-3 text-xs text-slate-700">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-primary/10 bg-white text-primary shadow-2xs">
                    <i class="fa-regular fa-pen-to-square text-xs"></i>
                </span>
                <p>
                    <strong class="font-semibold text-slate-900">Vous avez fait cours ?</strong>
                    Enregistrez votre passage pour faire l'appel des étudiants.
                </p>
            </div>

            <a href="{{ route('trainer.attendance.create', $session->id) }}"
               class="group inline-flex shrink-0 items-center gap-1.5 text-xs font-bold text-primary transition hover:text-primary/80">
                <span>Cliquez ici pour créer la séance</span>
                <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
            </a>
        </div>
    @endif

    {{-- 3. Séances --}}
    <section aria-labelledby="seances-title" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 id="seances-title" class="font-display text-base font-bold text-slate-900">
                Séances
            </h2>
            <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                {{ $attendanceSessions->count() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <caption class="sr-only">Séances de cette session</caption>
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th scope="col" class="px-5 py-3.5">Date</th>
                        <th scope="col" class="px-5 py-3.5">Horaire</th>
                        <th scope="col" class="px-5 py-3.5">Étudiants sur la liste</th>
                        <th scope="col" class="px-5 py-3.5 text-right"><span class="sr-only">Action</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($attendanceSessions as $sitting)
                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                                {{ $date($sitting->date) }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                                {{ $hour($sitting->start_time) }} – {{ $hour($sitting->end_time) }}
                            </td>
                            <td class="px-5 py-3.5 font-medium text-slate-700 whitespace-nowrap">
                                {{ $sitting->attendance_records_count }} / {{ $totalStudents }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('trainer.attendance.show', [$session->id, $sitting->id]) }}"
                                   class="inline-flex items-center gap-1.5 font-semibold text-primary transition hover:text-primary/80">
                                    <span>Fiche de présence</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-500">
                                <p>Aucune séance enregistrée pour le moment.</p>
                                @if ($canWrite)
                                    <a href="{{ route('trainer.attendance.create', $session->id) }}"
                                       class="mt-2 inline-flex items-center gap-1.5 font-bold text-primary hover:underline">
                                        <span>Vous avez fait cours ? Cliquez ici pour créer la séance</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- 4. Mes étudiants --}}
    <section aria-labelledby="etudiants-title" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div class="flex items-center gap-2.5">
                <h2 id="etudiants-title" class="font-display text-base font-bold text-slate-900">
                    Mes étudiants
                </h2>
                <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                    {{ $totalStudents }}
                </span>
            </div>

            <a href="{{ route('trainer.evaluations.index', $session->id) }}"
               class="group inline-flex items-center gap-2 rounded-xl border border-slate-200/90 bg-white px-3.5 py-2 text-xs font-bold text-primary shadow-2xs transition hover:border-primary/30 hover:bg-primary/[0.03]">
                <i class="fa-solid fa-clipboard-check text-[11px] text-secondary"></i>
                <span>Évaluations</span>
                <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <caption class="sr-only">Étudiants inscrits à cette session</caption>
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th scope="col" class="px-5 py-3.5">Étudiant</th>
                        <th scope="col" class="px-5 py-3.5">E-mail</th>
                        <th scope="col" class="px-5 py-3.5">Présence</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Moyenne</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                                {{ $student->name }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">
                                {{ $student->email ?? '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                                @if ($student->rate !== null)
                                    <span class="font-semibold text-slate-900">{{ $student->attended }} / {{ $held }}</span>
                                    <span class="ml-1 font-bold text-primary">({{ round($student->rate * 100) }} %)</span>
                                    @if ($student->late > 0)
                                        <span class="ml-1.5 text-[11px] text-amber-600">· {{ $student->late }} retard(s)</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-slate-900 whitespace-nowrap">
                                @if ($student->average !== null)
                                    {{ $student->average }} <span class="font-normal text-slate-400">/ 20</span>
                                @else
                                    <span class="font-normal text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-400">
                                Aucun étudiant inscrit pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection