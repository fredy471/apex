@extends('layouts.trainer')

@section('content')
@php
$min = $session->start_date ? \Illuminate\Support\Carbon::parse($session->start_date)->toDateString() : null;
$max = $session->end_date ? \Illuminate\Support\Carbon::parse($session->end_date)->toDateString() : null;

$minLabel = $session->start_date ? \Illuminate\Support\Carbon::parse($session->start_date)->format('d/m/Y') : null;
$maxLabel = $session->end_date ? \Illuminate\Support\Carbon::parse($session->end_date)->format('d/m/Y') : null;
@endphp

<div class="mx-auto max-w-2xl space-y-8">

    {{-- 1. Navigation & En-tête --}}
    <header class="space-y-4">
        <div>
            <a href="{{ route('trainer.evaluations.index', $session->id) }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900">
                <i class="fa-solid fa-arrow-left text-[11px] text-slate-400"></i>
                <span>Retour aux évaluations</span>
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                Suivi pédagogique
            </span>
            <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-primary">
                Nouvelle évaluation
            </h1>
            @if ($session->training?->title)
            <p class="mt-1.5 inline-flex items-center gap-1.5 text-xs text-slate-500">
                <i class="fa-solid fa-graduation-cap text-secondary"></i>
                <span class="font-medium text-slate-700">{{ $session->training->title }}</span>
            </p>
            @endif
        </div>
    </header>

    {{-- 2. Avertissement métier --}}
    <div class="flex items-start gap-3 rounded-2xl border border-amber-200/80 bg-amber-50/70 px-4 py-3.5 text-xs leading-relaxed text-amber-900" role="note">
        <i class="fa-solid fa-triangle-exclamation mt-0.5 shrink-0 text-amber-600"></i>
        <p>
            Une évaluation ne peut être <strong class="font-semibold">ni modifiée ni supprimée</strong> après sa création, et elle devra être notée pour tous les inscrits avant que les résultats de la session puissent être calculés. Vérifiez le titre et la date avant de valider.
        </p>
    </div>

    {{-- 3. Formulaire de création --}}
    <section aria-label="Formulaire de création d'évaluation" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
        <form method="POST" action="{{ route('trainer.evaluations.store', $session->id) }}" class="space-y-5">
            @csrf

            {{-- Titre --}}
            <div>
                <label for="title" class="block text-xs font-bold text-slate-700">
                    Titre <span class="text-red-500">*</span>
                </label>
                <input type="text"
                    id="title"
                    name="title"
                    required
                    maxlength="255"
                    value="{{ old('title') }}"
                    placeholder="Ex. : Évaluation pratique n°1 — HTML & CSS"
                    class="mt-1.5 w-full rounded-xl border border-slate-200/90 bg-slate-50/40 px-3.5 py-2.5 text-xs text-slate-900 placeholder-slate-400 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10">
                @error('title')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                    <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            {{-- Date --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label for="evaluation_date" class="block text-xs font-bold text-slate-700">
                        Date <span class="text-red-500">*</span>
                    </label>
                    @if ($minLabel && $maxLabel)
                    <span class="text-[11px] text-slate-400">
                        Du {{ $minLabel }} au {{ $maxLabel }}
                    </span>
                    @endif
                </div>
                <input type="date"
                    id="evaluation_date"
                    name="evaluation_date"
                    required
                    value="{{ old('evaluation_date', now()->toDateString()) }}"
                    @if ($min) min="{{ $min }}" @endif
                    @if ($max) max="{{ $max }}" @endif
                    class="mt-1.5 w-full rounded-xl border border-slate-200/90 bg-slate-50/40 px-3.5 py-2.5 text-xs text-slate-900 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10">
                @error('evaluation_date')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                    <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700">
                    Description <span class="font-normal text-slate-400">(facultative)</span>
                </label>
                <textarea id="description"
                    name="description"
                    rows="3"
                    maxlength="1000"
                    placeholder="Précisions sur le barème, les compétences évaluées ou les consignes..."
                    class="mt-1.5 w-full rounded-xl border border-slate-200/90 bg-slate-50/40 px-3.5 py-2.5 text-xs text-slate-900 placeholder-slate-400 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10">{{ old('description') }}</textarea>
                @error('description')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                    <i class="fa-solid fa-circle-exclamation text-[11px]"></i>
                    <span>{{ $message }}</span>
                </p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('trainer.evaluations.index', $session->id) }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900">
                    Annuler
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-primary/90 cursor-pointer">
                    <i class="fa-solid fa-check text-[11px]"></i>
                    <span>Créer l'évaluation</span>
                </button>
            </div>
        </form>
    </section>

</div>
@endsection