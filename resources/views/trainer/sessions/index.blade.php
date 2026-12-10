@extends('layouts.trainer')

@section('content')
@php
    $date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
    $totalSessions = $groups->flatten(1)->count();
@endphp

<div class="space-y-8">

    {{-- En-tête de page --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                Espace Formateur
            </span>
            <h1 class="mt-0.5 font-display text-2xl font-bold tracking-tight text-primary">
                Mes sessions
            </h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Retrouvez l'ensemble de vos sessions de formation classées par statut et accédez au suivi de vos groupes.
            </p>
        </div>

        <div class="shrink-0">
            <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                <i class="fa-regular fa-calendar-check text-slate-400"></i>
                <span>{{ $totalSessions }} {{ \Illuminate\Support\Str::plural('session', $totalSessions) }}</span>
            </span>
        </div>
    </div>

    {{-- Groupes de sessions --}}
    @forelse ($groups as $label => $items)
        @php
            $dotTone = match ($label) {
                'En cours' => 'bg-secondary',
                'À venir' => 'bg-primary',
                'Terminées' => 'bg-emerald-500',
                default => 'bg-slate-400',
            };
        @endphp

        <section class="space-y-3.5">
            <div class="flex items-center justify-between border-b border-slate-200/70 pb-2.5">
                <div class="flex items-center gap-2.5">
                    <span class="h-2 w-2 rounded-full {{ $dotTone }}"></span>
                    <h2 class="font-display text-base font-bold text-slate-900">
                        {{ $label }}
                    </h2>
                    <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                        {{ $items->count() }}
                    </span>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($items as $session)
                    <article class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:border-slate-300 hover:shadow-md">
                        <div>
                            <h3 class="font-display text-base font-bold leading-snug text-slate-900">
                                {{ $session->training?->title ?? 'Formation supprimée' }}
                            </h3>

                            <p class="mt-2 inline-flex items-center gap-1.5 text-xs text-slate-500">
                                <i class="fa-regular fa-calendar text-slate-400"></i>
                                <span>{{ $date($session->start_date) }} &rarr; {{ $date($session->end_date) }}</span>
                            </p>

                            <div class="mt-3.5 rounded-xl border border-slate-100 bg-slate-50/60 px-3.5 py-2.5 text-xs">
                                <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                    <i class="fa-solid fa-users text-slate-400"></i>
                                    <span>{{ $session->students_count }} {{ \Illuminate\Support\Str::plural('étudiant inscrit', $session->students_count) }}</span>
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 border-t border-slate-100 pt-3.5">
                            <a href="{{ route('trainer.sessions.show', $session->id) }}"
                               class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-primary/90">
                                <span>Ouvrir</span>
                                <i class="fa-solid fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <div class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-sm">
            <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200/70 bg-slate-50 text-slate-400">
                <i class="fa-regular fa-calendar-xmark text-base"></i>
            </div>
            <p class="font-display text-sm font-bold text-slate-800">
                Aucune session ne vous est attribuée pour le moment.
            </p>
            <p class="mx-auto mt-1 max-w-md text-xs text-slate-400">
                Dès qu'une session vous sera affectée par l'administration, elle apparaîtra ici.
            </p>
        </div>
    @endforelse

</div>
@endsection