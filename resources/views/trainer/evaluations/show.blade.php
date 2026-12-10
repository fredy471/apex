@extends('layouts.trainer')

@section('content')
@php
$date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
$plain = fn ($n) => rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');

$gradedCount = $results->count();
$enrolledTotal = $students->count();
@endphp

<div class="space-y-8">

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
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="space-y-1.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Saisie des notes
                    </span>
                    <h1 class="font-display text-2xl font-bold tracking-tight text-primary">
                        {{ $evaluation->title }}
                    </h1>
                    <p class="inline-flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                        <i class="fa-solid fa-graduation-cap text-secondary"></i>
                        <span class="font-medium text-slate-700">{{ $session->training?->title ?? 'Formation supprimée' }}</span>
                        <span>·</span>
                        <i class="fa-regular fa-calendar text-slate-400"></i>
                        <strong class="font-semibold text-slate-800">{{ $date($evaluation->evaluation_date) }}</strong>
                    </p>

                    @if ($evaluation->description)
                    <p class="pt-1 text-xs leading-relaxed text-slate-600">
                        {{ $evaluation->description }}
                    </p>
                    @endif
                </div>

                <div class="shrink-0">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/70 bg-slate-100/80 px-3 py-1 text-xs font-bold text-slate-700">
                        <i class="fa-solid fa-list-check text-[11px] text-primary"></i>
                        <span>{{ $gradedCount }} / {{ $enrolledTotal }} note(s) saisie(s)</span>
                    </span>
                </div>
            </div>
        </div>

        @unless ($canWrite)
        <div class="flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/80 px-4 py-3 text-xs text-slate-600" role="note">
            <i class="fa-solid fa-lock text-slate-400"></i>
            <span>Cette session n'est plus en cours : les notes sont en lecture seule.</span>
        </div>
        @endunless
    </header>

    {{-- 2. Formulaire de saisie des notes --}}
    <form method="POST"
        action="{{ route('trainer.evaluations.results.save', [$session->id, $evaluation->id]) }}"
        class="space-y-4"
        x-data="{
              fillZero() {
                  if (! confirm('Mettre 0 dans toutes les cases vides ?')) return;
                  this.$root.querySelectorAll('input[data-note]').forEach(i => { if (i.value === '') i.value = '0'; });
              }
          }">
        @csrf
        @method('PUT')

        @if ($canWrite)
        <div class="flex flex-col justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white px-5 py-3.5 shadow-2xs sm:flex-row sm:items-center">
            <button type="button"
                @click="fillZero()"
                class="inline-flex items-center gap-2 text-xs font-bold text-primary transition hover:text-primary/80 cursor-pointer">
                <i class="fa-solid fa-rotate-left text-[11px] text-secondary"></i>
                <span>Mettre 0 dans les cases vides (absents)</span>
            </button>

            <span class="text-xs text-slate-400">
                Seules les cases modifiées sont enregistrées.
            </span>
        </div>
        @endif

        <section aria-label="Notes de l'évaluation" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs">
                    <caption class="sr-only">Notes de l'évaluation {{ $evaluation->title }}</caption>
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                            <th scope="col" class="px-5 py-3.5">Étudiant</th>
                            <th scope="col" class="px-5 py-3.5">Note / 20</th>
                            <th scope="col" class="px-5 py-3.5">Dernière modification</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($students as $student)
                        @php
                        $result = $results->get($student->id);
                        $value = old('notes.'.$student->id, $result ? $plain($result->note) : '');
                        $edited = $result && $result->updated_at && $result->created_at && $result->updated_at->gt($result->created_at);
                        @endphp

                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                                <label for="note-{{ $student->id }}" class="cursor-pointer">
                                    {{ $student->name }}
                                </label>
                            </td>

                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <input type="number"
                                        id="note-{{ $student->id }}"
                                        name="notes[{{ $student->id }}]"
                                        data-note
                                        inputmode="decimal"
                                        min="0"
                                        max="20"
                                        step="0.25"
                                        value="{{ $value }}"
                                        @disabled(! $canWrite)
                                        class="w-24 rounded-xl border border-slate-200/90 bg-slate-50/40 px-3 py-1.5 text-xs font-bold text-slate-900 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10 disabled:bg-slate-50 disabled:text-slate-400">
                                    <span class="text-[11px] font-medium text-slate-400">/ 20</span>
                                </div>
                            </td>

                            <td class="px-5 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                @if ($edited)
                                <span class="inline-flex items-center gap-1.5 text-slate-600">
                                    <i class="fa-regular fa-clock text-[11px] text-slate-400"></i>
                                    <span>Modifiée le {{ $result->updated_at->format('d/m/Y à H:i') }}</span>
                                </span>
                                @else
                                <span class="text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-slate-400">
                                Aucun étudiant inscrit pour le moment.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @if ($canWrite && $students->isNotEmpty())
        <div class="flex justify-end pt-1">
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-primary/90 cursor-pointer">
                <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                <span>Enregistrer les notes</span>
            </button>
        </div>
        @endif
    </form>
</div>
@endsection