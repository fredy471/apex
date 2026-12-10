@extends('layouts.trainer')

@section('content')
@php
    $minDate = $session->start_date ? \Illuminate\Support\Carbon::parse($session->start_date)->toDateString() : null;
    $maxDate = now()->toDateString();
@endphp

<div class="space-y-7" x-data="{ submitting: false }">

    {{-- 1. Navigation & En-tête --}}
    <header class="space-y-4">
        <div>
            <a href="{{ route('trainer.sessions.show', $session->id) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-900">
                <i class="fa-solid fa-arrow-left text-[11px] text-slate-400"></i>
                <span>Retour à la session</span>
            </a>
        </div>

        <div>
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                Gestion des présences
            </span>
            <h1 class="mt-0.5 font-display text-2xl font-bold tracking-tight text-primary">
                Nouvelle séance
            </h1>
            <p class="mt-0.5 text-sm text-slate-500">
                {{ $session->training?->title ?? 'Formation' }}
            </p>
        </div>
    </header>

    {{-- 2. Avertissement avant création --}}
    <div class="max-w-2xl flex items-start gap-3 rounded-2xl border border-amber-200/80 bg-amber-50/70 p-4 text-xs text-amber-950 shadow-2xs" role="note">
        <div class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl border border-amber-200/80 bg-white text-amber-600">
            <i class="fa-solid fa-triangle-exclamation text-xs"></i>
        </div>
        <p class="leading-relaxed">
            <strong class="font-bold">Attention :</strong> une séance ne peut être ni modifiée ni supprimée après sa création. Vérifiez attentivement la date et les horaires avant de valider.
        </p>
    </div>

    {{-- 3. Formulaire de création --}}
    <div class="max-w-2xl rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-7">
        <form method="POST"
              action="{{ route('trainer.attendance.store', $session->id) }}"
              @submit="submitting = true"
              class="space-y-5">
            @csrf

            {{-- Date --}}
            <div>
                <label for="date" class="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                    <i class="fa-regular fa-calendar text-secondary"></i>
                    <span>Date</span>
                </label>

                <input type="date"
                       id="date"
                       name="date"
                       required
                       value="{{ old('date', $maxDate) }}"
                       max="{{ $maxDate }}"
                       @if ($minDate) min="{{ $minDate }}" @endif
                       class="w-full rounded-2xl border border-slate-200/90 bg-slate-50/40 px-4 py-3 text-sm text-slate-900 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10 {{ $errors->has('date') ? 'border-red-400 bg-red-50/20 focus:ring-red-200' : '' }}">

                @error('date')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Horaires --}}
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="start_time" class="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                        <i class="fa-regular fa-clock text-slate-400"></i>
                        <span>Heure de début</span>
                    </label>

                    <input type="time"
                           id="start_time"
                           name="start_time"
                           required
                           value="{{ old('start_time') }}"
                           class="w-full rounded-2xl border border-slate-200/90 bg-slate-50/40 px-4 py-3 text-sm text-slate-900 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10 {{ $errors->has('start_time') ? 'border-red-400 bg-red-50/20 focus:ring-red-200' : '' }}">

                    @error('start_time')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_time" class="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                        <i class="fa-regular fa-clock text-slate-400"></i>
                        <span>Heure de fin</span>
                    </label>

                    <input type="time"
                           id="end_time"
                           name="end_time"
                           required
                           value="{{ old('end_time') }}"
                           class="w-full rounded-2xl border border-slate-200/90 bg-slate-50/40 px-4 py-3 text-sm text-slate-900 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10 {{ $errors->has('end_time') ? 'border-red-400 bg-red-50/20 focus:ring-red-200' : '' }}">

                    @error('end_time')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit"
                        :disabled="submitting"
                        :class="submitting ? 'opacity-80 cursor-not-allowed' : 'hover:bg-primary/90 cursor-pointer'"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-xs font-bold text-white shadow-sm transition">
                    <template x-if="!submitting">
                        <span class="inline-flex items-center gap-2">
                            <i class="fa-solid fa-check text-[11px]"></i>
                            <span>Créer la séance</span>
                        </span>
                    </template>
                    <template x-if="submitting">
                        <span class="inline-flex items-center gap-2">
                            <i class="fa-solid fa-circle-notch fa-spin text-[11px]"></i>
                            <span>Création...</span>
                        </span>
                    </template>
                </button>

                <a href="{{ route('trainer.sessions.show', $session->id) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>

</div>
@endsection