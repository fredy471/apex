@extends('layouts.trainer')

@section('content')
@php
$date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';

$tiles = [
[
'label' => 'Formations',
'value' => $trainings->count(),
'icon' => 'fa-graduation-cap',
'accent' => 'text-primary',
],
[
'label' => 'Sessions en cours',
'value' => $current->count(),
'icon' => 'fa-chalkboard-user',
'accent' => 'text-secondary',
],
[
'label' => 'Étudiants encadrés',
'value' => $studentsCount,
'icon' => 'fa-users',
'accent' => 'text-primary',
],
[
'label' => 'Prochains cours',
'value' => $upcoming->count(),
'icon' => 'fa-calendar-days',
'accent' => 'text-secondary',
],
];
@endphp

<div class="space-y-8">

    {{-- 1. En-tête --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                Espace Formateur
            </span>
            <h1 class="mt-0.5 font-display text-2xl font-bold tracking-tight text-primary">
                Tableau de bord
            </h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Bonjour <strong class="font-semibold text-slate-800">{{ auth()->user()->first_name }}</strong>, retrouvez ici vos sessions actives et votre suivi pédagogique.
            </p>
        </div>

        <div class="shrink-0">
            <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                <span class="h-2 w-2 rounded-full {{ $current->count() > 0 ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                <span>{{ $current->count() }} {{ \Illuminate\Support\Str::plural('session active', $current->count()) }}</span>
            </span>
        </div>
    </div>

    {{-- 2. Indicateurs clés --}}
    <section aria-label="Indicateurs clés" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($tiles as $tile)
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-colors hover:border-slate-300/90">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">{{ $tile['label'] }}</span>
                <i class="fa-solid {{ $tile['icon'] }} text-xs {{ $tile['accent'] }}"></i>
            </div>
            <p class="mt-2 font-display text-2xl font-bold text-slate-900">
                {{ $tile['value'] }}
            </p>
        </div>
        @endforeach
    </section>

    {{-- 3. Sessions en cours --}}
    <section aria-labelledby="current-title" class="space-y-3.5">
        <div class="flex items-center justify-between border-b border-slate-200/70 pb-2.5">
            <div class="flex items-center gap-2.5">
                <span class="h-2 w-2 rounded-full bg-secondary"></span>
                <h2 id="current-title" class="font-display text-base font-bold text-slate-900">
                    Sessions en cours
                </h2>
                <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                    {{ $current->count() }}
                </span>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            @forelse ($current as $session)
            <article class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:border-slate-300 hover:shadow-md">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="font-display text-base font-bold leading-snug text-slate-900">
                            {{ $session->training?->title ?? 'Formation supprimée' }}
                        </h3>
                        <span class="shrink-0 rounded-full border border-secondary/20 bg-secondary/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-secondary">
                            En cours
                        </span>
                    </div>

                    <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-calendar text-slate-400"></i>
                            <span>{{ $date($session->start_date) }} &rarr; {{ $date($session->end_date) }}</span>
                        </span>

                        <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                            <i class="fa-solid fa-user-graduate text-slate-400"></i>
                            <span>{{ $session->students_count }} {{ \Illuminate\Support\Str::plural('étudiant inscrit', $session->students_count) }}</span>
                        </span>
                    </div>
                </div>

                @if (\Illuminate\Support\Facades\Route::has('trainer.sessions.show'))
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <a href="{{ route('trainer.sessions.show', $session->id) }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-primary/90 sm:w-auto">
                        <span>Ouvrir la session</span>
                        <i class="fa-solid fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
                    </a>
                </div>
                @endif
            </article>
            @empty
            <div class="md:col-span-2 rounded-2xl border border-slate-200/80 bg-white p-8 text-center shadow-sm">
                <p class="font-display text-sm font-bold text-slate-700">
                    Aucune session en cours.
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Les sessions actives qui vous sont assignées apparaîtront ici.
                </p>
            </div>
            @endforelse
        </div>
    </section>

    {{-- 4. Prochains cours & Mes formations --}}
    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Prochains cours --}}
        <section aria-labelledby="upcoming-title" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 id="upcoming-title" class="font-display text-base font-bold text-slate-900">
                    Prochains cours
                </h2>
                <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                    {{ $upcoming->count() }}
                </span>
            </div>

            <ul class="divide-y divide-slate-100 text-xs">
                @forelse ($upcoming as $session)
                <li class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/60">
                    <span class="font-semibold text-slate-800">
                        {{ $session->training?->title ?? 'Formation supprimée' }}
                    </span>
                    <span class="inline-flex shrink-0 items-center gap-1.5 text-[11px] font-medium text-slate-500">
                        <i class="fa-regular fa-calendar text-secondary"></i>
                        <span>Début le {{ $date($session->start_date) }}</span>
                    </span>
                </li>
                @empty
                <li class="px-5 py-8 text-center text-slate-400">
                    Aucune session à venir.
                </li>
                @endforelse
            </ul>
        </section>

        {{-- Mes formations --}}
        <section aria-labelledby="trainings-title" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 id="trainings-title" class="font-display text-base font-bold text-slate-900">
                    Mes formations
                </h2>
                <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                    {{ $trainings->count() }}
                </span>
            </div>

            <ul class="divide-y divide-slate-100 text-xs">
                @forelse ($trainings as $training)
                <li class="flex items-center gap-2.5 px-5 py-3.5 transition-colors hover:bg-slate-50/60">
                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-primary"></span>
                    <span class="font-semibold text-slate-800">{{ $training->title }}</span>
                </li>
                @empty
                <li class="px-5 py-8 text-center text-slate-400">
                    Aucune formation attribuée.
                </li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection