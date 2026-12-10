@extends('layouts.student')

@section('content')
@php
    $totalCourses = $groups->flatten(1)->count();
    $groupsCount = $groups->count();
@endphp

<div class="space-y-7">

    {{-- En-tête de page --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-primary">
                Mes cours
            </h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Suivez l'avancement de vos formations, vos sessions et votre situation financière.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                <i class="fa-solid fa-layer-group text-slate-400"></i>
                <span>{{ $totalCourses }} {{ \Illuminate\Support\Str::plural('inscription', $totalCourses) }}</span>
            </span>

            @if ($groupsCount > 0)
                <span class="hidden sm:inline-flex items-center gap-2 rounded-xl border border-slate-200/70 bg-slate-50/80 px-3 py-2 text-xs font-medium text-slate-500">
                    <i class="fa-solid fa-folder-open text-slate-400"></i>
                    <span>{{ $groupsCount }} {{ \Illuminate\Support\Str::plural('catégorie', $groupsCount) }}</span>
                </span>
            @endif
        </div>
    </div>

    {{-- Bandeau reste à payer global --}}
    @if ($remainingTotal > 0)
        <div class="flex flex-col justify-between gap-3 rounded-2xl border border-amber-200/80 bg-amber-50/60 px-5 py-4 shadow-sm sm:flex-row sm:items-center">
            <div class="flex items-start gap-3">
                <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-amber-200/80 bg-white text-amber-600">
                    <i class="fa-solid fa-wallet text-xs"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">
                        Situation financière
                    </p>
                    <p class="mt-0.5 font-display text-sm font-bold text-slate-900">
                        Reste à payer total :
                        <span class="text-amber-700">
                            {{ number_format((float) $remainingTotal, 0, ',', ' ') }} FCFA
                        </span>
                    </p>
                </div>
            </div>

            <span class="text-xs font-medium text-amber-800/80">
                Cumul sur vos inscriptions actives
            </span>
        </div>
    @endif

    {{-- Groupes de cours --}}
    <div class="space-y-8">
        @forelse ($groups as $status => $items)
            <section class="space-y-3.5">
                <div class="flex items-center justify-between border-b border-slate-200/70 pb-2.5">
                    <div class="flex items-center gap-2.5">
                        <span class="h-2 w-2 rounded-full {{ match($status) {
                            'en_cours' => 'bg-primary',
                            'a_venir' => 'bg-amber-500',
                            'terminee' => 'bg-emerald-500',
                            default => 'bg-slate-400',
                        } }}"></span>

                        <h2 class="font-display text-base font-bold text-slate-900">
                            {{ $labels[$status] ?? ucfirst($status) }}
                        </h2>

                        <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                            {{ $items->count() }}
                        </span>
                    </div>

                    <span class="hidden sm:inline text-[11px] text-slate-400">
                        {{ $items->count() > 1 ? 'Sessions' : 'Session' }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    @foreach ($items as $enrollment)
                        @include('student.courses._card', [
                            'enrollment' => $enrollment,
                            's' => $stats[$enrollment->id] ?? [],
                        ])
                    @endforeach
                </div>
            </section>
        @empty
            <div class="rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-sm">
                <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200/70 bg-slate-50 text-slate-400">
                    <i class="fa-solid fa-graduation-cap text-base"></i>
                </div>
                <p class="font-display text-sm font-bold text-slate-800">
                    Vous n'êtes inscrit à aucune formation pour le moment.
                </p>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-400">
                    Dès qu'une inscription est validée, vos cours, votre progression et vos paiements apparaîtront ici.
                </p>

                @if (\Illuminate\Support\Facades\Route::has('student.trainings.index'))
                    <a href="{{ route('student.trainings.index') }}"
                       class="mt-4 inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-primary/90">
                        <span>Découvrir les formations</span>
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </a>
                @endif
            </div>
        @endforelse
    </div>

</div>
@endsection