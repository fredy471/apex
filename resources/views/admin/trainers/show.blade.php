@extends('layouts.admin')

@section('content')
@php
    $user = $trainer->user;
    $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))
        ?: ($user->name ?? 'Formateur');

    $creatorUser = $trainer->creator;
    $creatorName = $creatorUser
        ? (trim(($creatorUser->first_name ?? '') . ' ' . ($creatorUser->last_name ?? '')) ?: ($creatorUser->name ?? 'Admin'))
        : null;

    $totalSessions = $sessions->count();
    $totalAttendanceSessions = $sessions->sum('attendance_sessions_count');
    $activeSessionsCount = $sessions->filter(function ($session) {
        $statusVal = is_object($session->status) ? ($session->status->value ?? '') : (string) $session->status;
        return in_array(mb_strtolower($statusVal), ['en_cours', 'en cours', 'active', 'in_progress'], true);
    })->count();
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

    {{-- En-tête de navigation & actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.trainers.index') }}"
               title="Retour à la liste des formateurs"
               class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-slate-200/80 text-slate-600 hover:text-slate-900 hover:border-slate-300 shadow-sm transition">
                &larr;
            </a>
            <div>
                <h1 class="font-display font-bold text-primary text-2xl tracking-tight">Fiche formateur</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Profil pédagogique, coordonnées et historique des sessions animées.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            @if (\Illuminate\Support\Facades\Route::has('admin.trainers.edit'))
                <a href="{{ route('admin.trainers.edit', $trainer) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#4662bf] hover:bg-[#3b52a3] text-white text-xs font-bold rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Modifier le profil</span>
                </a>
            @endif

            <a href="{{ route('admin.trainers.index') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/80 text-xs font-bold rounded-xl shadow-sm transition">
                Tous les formateurs
            </a>
        </div>
    </div>

    {{-- Bandeau profil formateur --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 pb-5 border-b border-slate-100">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-14 h-14 rounded-2xl bg-[#4662bf]/10 border border-[#4662bf]/20 text-[#4662bf] font-display font-bold text-lg flex items-center justify-center shrink-0">
                    {{ mb_strtoupper(mb_substr($fullName, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h2 class="text-lg font-bold text-slate-900 truncate">{{ $fullName }}</h2>
                        @if ($user?->is_active)
                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Compte actif
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                Compte inactif
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $user->email ?? 'Adresse email non renseignée' }}
                        @if (!empty($user->phone ?? $trainer->phone))
                            <span class="mx-2 text-slate-300">•</span>
                            <span>{{ $user->phone ?? $trainer->phone }}</span>
                        @endif
                    </p>
                </div>
            </div>

            @if (!empty($trainer->specialty ?? $trainer->speciality))
                <div class="lg:text-right shrink-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Spécialité</span>
                    <span class="inline-block mt-1 px-3 py-1 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200/70">
                        {{ $trainer->specialty ?? $trainer->speciality }}
                    </span>
                </div>
            @endif
        </div>

        {{-- Métadonnées complémentaires --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 text-xs">
            <div>
                <span class="text-slate-400 font-medium">Date d'ajout</span>
                <p class="font-semibold text-slate-800 mt-0.5">
                    {{ $trainer->created_at ? $trainer->created_at->format('d/m/Y à H:i') : '-' }}
                </p>
            </div>
            <div>
                <span class="text-slate-400 font-medium">Ajouté par</span>
                <p class="font-semibold text-slate-800 mt-0.5">
                    {{ $creatorName ?? 'Système / Administration' }}
                </p>
            </div>
            <div>
                <span class="text-slate-400 font-medium">Identifiant formateur</span>
                <p class="font-semibold text-slate-800 mt-0.5">#{{ $trainer->id }}</p>
            </div>
        </div>

        @if (!empty($trainer->bio))
            <div class="mt-4 pt-4 border-t border-slate-100">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Présentation / Bio</span>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $trainer->bio }}</p>
            </div>
        @endif
    </div>

    {{-- 3 cartes indicateurs clés --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sessions assignées</p>
            <p class="text-2xl font-bold text-slate-900 mt-1.5">{{ $totalSessions }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Historique global du formateur</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Séances de cours</p>
            <p class="text-2xl font-bold text-[#4662bf] mt-1.5">{{ $totalAttendanceSessions }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Séances enregistrées sur l'ensemble des sessions</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sessions en cours</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1.5">{{ $activeSessionsCount }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Activité pédagogique active</p>
        </div>
    </div>

    {{-- Tableau des sessions animées --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-900 text-sm">Sessions de formation animées</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Détail des sessions rattachées à ce formateur et nombre de séances planifiées/réalisées.
                </p>
            </div>
            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/70">
                {{ $totalSessions }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 border-b border-slate-100 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5 font-semibold">Formation</th>
                        <th class="py-3 px-5 font-semibold">Période</th>
                        <th class="py-3 px-5 font-semibold text-center">Séances</th>
                        <th class="py-3 px-5 font-semibold">Statut</th>
                        <th class="py-3 px-5 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sessions as $session)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-5">
                                <p class="font-bold text-slate-900 text-sm">
                                    {{ $session->training?->title ?? 'Formation' }}
                                </p>
                                @if (!is_null($session->price))
                                    <p class="text-[11px] text-slate-400">
                                        {{ number_format((float) $session->price, 0, ',', ' ') }} FCFA
                                    </p>
                                @endif
                            </td>

                            <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                                @if ($session->start_date && $session->end_date)
                                    Du {{ \Carbon\Carbon::parse($session->start_date)->format('d/m/Y') }}
                                    <span class="text-slate-400">au</span>
                                    {{ \Carbon\Carbon::parse($session->end_date)->format('d/m/Y') }}
                                @else
                                    <span class="text-slate-400 italic">Dates non définies</span>
                                @endif
                            </td>

                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-[#4662bf] border border-blue-200/70">
                                    {{ $session->attendance_sessions_count ?? 0 }}
                                </span>
                            </td>

                            <td class="py-4 px-5 whitespace-nowrap">
                                <x-status-badge :status="$session->status ?? 'planifiée'" />
                            </td>

                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                @if (\Illuminate\Support\Facades\Route::has('admin.training-sessions.show'))
                                    <a href="{{ route('admin.training-sessions.show', $session) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg transition hover:border-[#4662bf] hover:text-[#4662bf]">
                                        Voir la session
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-sm font-medium">Aucune session assignée à ce formateur pour le moment.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection