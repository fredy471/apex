@extends('layouts.student') 

@section('content')
@php
$totalCourses = $groups->flatten(1)->count();
@endphp

<div class="space-y-6">

    {{-- Messages flash --}}
    @if (session('success'))
    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-800">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-medium text-rose-800">
        {{ session('error') }}
    </div>
    @endif

    {{-- En-tête de page --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-primary text-2xl tracking-tight">Mes cours</h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Suivez l'avancement de vos formations, vos sessions et votre situation financière.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <span class="px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 text-xs font-semibold text-slate-700 shadow-sm">
                {{ $totalCourses }} {{ \Illuminate\Support\Str::plural('inscription', $totalCourses) }}
            </span>
        </div>
    </div>

    {{-- Bandeau reste à payer global --}}
    @if ($remainingTotal > 0)
    <div class="bg-amber-50/80 border border-amber-200/90 rounded-2xl px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-sm">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Situation financière</p>
            <p class="text-sm font-bold text-amber-950 mt-0.5">
                Reste à payer total : {{ number_format((float) $remainingTotal, 0, ',', ' ') }} FCFA
            </p>
        </div>
        <span class="text-xs text-amber-800 font-medium">
            Cumul sur vos inscriptions actives / en cours
        </span>
    </div>
    @endif

    {{-- Groupes de cours --}}
    @forelse ($groups as $status => $items)
    <section class="space-y-3">
        <div class="flex items-center justify-between border-b border-slate-200/70 pb-2">
            <h2 class="font-display font-bold text-slate-900 text-base flex items-center gap-2">
                <span>{{ $labels[$status] ?? ucfirst($status) }}</span>
                <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-slate-100 text-slate-700 border border-slate-200/70">
                    {{ $items->count() }}
                </span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @foreach ($items as $enrollment)
            @include('student.courses._card', [
            'enrollment' => $enrollment,
            's' => $stats[$enrollment->id] ?? [],
            'groupStatus' => $status,
            ])
            @endforeach
        </div>
    </section>
    @empty
    <div class="bg-white border border-slate-200/80 rounded-2xl p-10 text-center shadow-sm">
        <p class="text-sm font-semibold text-slate-700">
            Vous n'êtes inscrit à aucune formation pour le moment.
        </p>
        <p class="text-xs text-slate-400 mt-1">
            Dès qu'une inscription est enregistrée, vos cours apparaîtront ici.
        </p>
    </div>
    @endforelse

</div>
@endsection