@extends('layouts.trainer')

@section('content')
@use('App\Enums\AttendanceStatus')

@php
    $date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
    $hour = fn ($h) => $h
        ? ($h instanceof \DateTimeInterface
            ? $h->format('H:i')
            : (\Illuminate\Support\Carbon::parse((string) $h)->format('H:i')))
        : '—';

    $presentCount = $records->count();
    $ratePercent = $enrolledCount > 0
        ? (int) min(max(round(($presentCount / $enrolledCount) * 100), 0), 100)
        : 0;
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
                <div class="space-y-1.5">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Suivi des présences
                    </span>
                    <h1 class="font-display text-2xl font-bold tracking-tight text-primary">
                        Fiche de présence
                    </h1>
                    <p class="text-sm font-medium text-slate-700">
                        {{ $session->training?->title ?? 'Formation supprimée' }}
                    </p>
                    <p class="inline-flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                        <i class="fa-regular fa-calendar text-secondary"></i>
                        <strong class="font-semibold text-slate-800">{{ $date($attendanceSession->date) }}</strong>
                        <span>de</span>
                        <strong class="font-semibold text-slate-800">{{ $hour($attendanceSession->start_time) }}</strong>
                        <span>à</span>
                        <strong class="font-semibold text-slate-800">{{ $hour($attendanceSession->end_time) }}</strong>
                    </p>
                </div>

                {{-- Compteur synthétique --}}
                <div class="w-full shrink-0 rounded-2xl border border-slate-200/70 bg-slate-50/70 px-4 py-3 sm:w-52">
                    <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <span>Pointage</span>
                        <span class="text-primary">{{ $ratePercent }} %</span>
                    </div>
                    <p class="mt-1 font-display text-sm font-bold text-slate-900">
                        {{ $presentCount }} <span class="font-normal text-slate-500">sur {{ $enrolledCount }} inscrit(s)</span>
                    </p>
                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-200/70">
                        <div class="h-full rounded-full bg-primary transition-all duration-300"
                             style="width: {{ $ratePercent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- 2. Ajout d'étudiants présents ou alerte lecture seule --}}
    @if ($canEdit)
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="ajout-title">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                <div>
                    <h2 id="ajout-title" class="font-display text-base font-bold text-slate-900">
                        Ajouter des étudiants présents
                    </h2>
                    <p class="mt-0.5 text-sm text-slate-500">
                        Sélectionnez les étudiants présents à cette séance pour les ajouter à la fiche de présence.
                    </p>
                </div>
                <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                    {{ $options->count() }} {{ \Illuminate\Support\Str::plural('disponible', $options->count()) }}
                </span>
            </div>

            @if ($options->isEmpty())
                <div class="mt-4 flex items-center gap-2.5 rounded-xl border border-slate-200/70 bg-slate-50/70 px-4 py-3 text-xs text-slate-600">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>Tous les étudiants inscrits sont déjà sur la liste.</span>
                </div>
            @else
                <form method="POST"
                      action="{{ route('trainer.attendance.records.store', [$session->id, $attendanceSession->id]) }}"
                      class="mt-4 space-y-3.5"
                      x-data="{
                          q: '',
                          options: @js($options),
                          picked: [],
                          get visible() {
                              const needle = this.q.trim().toLowerCase();
                              if (!needle) return this.options;
                              return this.options.filter(o => o.name.toLowerCase().includes(needle));
                          },
                          toggleAll() {
                              const ids = this.visible.map(o => o.id);
                              const allOn = ids.length > 0 && ids.every(id => this.picked.includes(id));
                              this.picked = allOn
                                  ? this.picked.filter(id => !ids.includes(id))
                                  : [...new Set([...this.picked, ...ids])];
                          }
                      }">
                    @csrf

                    <label for="search" class="sr-only">Rechercher un étudiant</label>
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                        <input type="search"
                               id="search"
                               x-model="q"
                               placeholder="Rechercher un étudiant par nom..."
                               class="w-full rounded-xl border border-slate-200/90 bg-slate-50/40 py-2.5 pl-9 pr-4 text-xs text-slate-900 placeholder-slate-400 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10">
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <button type="button"
                                @click="toggleAll()"
                                class="inline-flex items-center gap-1.5 font-semibold text-primary transition hover:text-primary/80 cursor-pointer">
                            <i class="fa-solid fa-check-double text-[11px]"></i>
                            <span>Tout sélectionner / désélectionner</span>
                        </button>

                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                            <span x-text="picked.length"></span> sélectionné(s)
                        </span>
                    </div>

                    <ul class="max-h-64 divide-y divide-slate-100 overflow-y-auto rounded-xl border border-slate-200/80 bg-white text-xs">
                        <template x-for="o in visible" :key="o.id">
                            <li>
                                <label class="flex cursor-pointer items-center gap-3 px-4 py-2.5 transition-colors hover:bg-slate-50/80">
                                    <input type="checkbox"
                                           :value="o.id"
                                           x-model="picked"
                                           class="h-4 w-4 rounded border-slate-300 text-primary focus:ring-primary/30">
                                    <span class="font-medium text-slate-800" x-text="o.name"></span>
                                </label>
                            </li>
                        </template>

                        <li x-show="visible.length === 0" class="px-4 py-6 text-center text-slate-400">
                            Aucun résultat trouvé.
                        </li>
                    </ul>

                    <template x-for="id in picked" :key="id">
                        <input type="hidden" name="student_ids[]" :value="id">
                    </template>

                    <div class="pt-1">
                        <button type="submit"
                                :disabled="picked.length === 0"
                                :class="picked.length === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-primary/90 cursor-pointer'"
                                class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-xs font-bold text-white shadow-sm transition">
                            <i class="fa-solid fa-user-plus text-[11px]"></i>
                            <span>Ajouter à la liste</span>
                        </button>
                    </div>
                </form>
            @endif
        </section>
    @else
        <div class="flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/80 px-4 py-3 text-xs text-slate-600" role="note">
            <i class="fa-solid fa-lock text-slate-400"></i>
            <span>Cette session n'est plus en cours : la fiche est en lecture seule.</span>
        </div>
    @endif

    {{-- 3. Étudiants sur la liste --}}
    <section class="space-y-3" aria-labelledby="liste-title">
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 id="liste-title" class="font-display text-base font-bold text-slate-900">
                    Étudiants sur la liste
                </h2>
                <span class="rounded-full border border-slate-200/70 bg-slate-100/80 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                    {{ $presentCount }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs">
                    <caption class="sr-only">Étudiants présents à cette séance</caption>
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                            <th scope="col" class="px-5 py-3.5">Étudiant</th>
                            <th scope="col" class="px-5 py-3.5">Statut</th>
                            <th scope="col" class="px-5 py-3.5 text-right"><span class="sr-only">Retirer</span></th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($records as $record)
                            @php
                                $name = $record->student?->user
                                    ? trim(($record->student->user->last_name ?? '') . ' ' . ($record->student->user->first_name ?? ''))
                                    : 'Étudiant supprimé';
                                $current = $record->status instanceof AttendanceStatus
                                    ? $record->status
                                    : AttendanceStatus::tryFrom((string) $record->status);
                            @endphp

                            <tr class="transition-colors hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                                    {{ $name }}
                                </td>

                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <form method="POST"
                                          action="{{ route('trainer.attendance.records.update', [$session->id, $attendanceSession->id, $record->id]) }}"
                                          class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="status-{{ $record->id }}" class="sr-only">Statut de {{ $name }}</label>
                                        <select id="status-{{ $record->id }}"
                                                name="status"
                                                onchange="this.form.requestSubmit()"
                                                @disabled(! $canEdit)
                                                class="rounded-xl border border-slate-200/90 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:bg-slate-50 disabled:text-slate-400">
                                            @foreach ([AttendanceStatus::PRESENT, AttendanceStatus::RETARD] as $option)
                                                <option value="{{ $option->value }}" @selected($current === $option)>
                                                    {{ $option->label() }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <noscript>
                                            <button type="submit" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                OK
                                            </button>
                                        </noscript>
                                    </form>
                                </td>

                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    @if ($canEdit)
                                        <form method="POST"
                                              action="{{ route('trainer.attendance.records.destroy', [$session->id, $attendanceSession->id, $record->id]) }}"
                                              onsubmit="return confirm('Retirer cet étudiant de la liste ?')"
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-xl border border-transparent text-red-600 transition hover:border-red-200/80 hover:bg-red-50 hover:text-red-700 cursor-pointer"
                                                    aria-label="Retirer {{ $name }} de la liste">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-slate-400">
                                    Aucun étudiant sur la liste pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <p class="flex items-center gap-2 px-1 text-xs text-black">
            <i class="fa-solid fa-circle-info text-secondary"></i>
            <span>Un étudiant qui ne figure pas sur la liste est compté absent à cette séance.</span>
        </p>
    </section>
</div>
@endsection