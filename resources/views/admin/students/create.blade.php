@extends('layouts.admin')

@section('content')
@php
$enrolledActive = $trainingSession->enrollments()
->where('status', 'active')
->count();

$max = $trainingSession->max_participants;
$remaining = !is_null($max) ? max($max - $enrolledActive, 0) : null;
$price = $trainingSession->price ?? $trainingSession->training?->price;
@endphp

<div class="space-y-6">

    {{-- Messages flash --}}
    @if (session('error'))
    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-medium text-rose-800">
        {{ session('error') }}
    </div>
    @endif

    {{-- En-tête de page --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.training-sessions.show', $trainingSession) }}"
                title="Retour à la session"
                class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white border border-slate-200/80 text-slate-600 hover:text-slate-900 hover:border-slate-300 shadow-sm transition">
                &larr;
            </a>
            <div>
                <h1 class="font-display font-bold text-primary text-2xl tracking-tight">
                    Nouvel étudiant — Session
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Créez un étudiant et inscrivez-le directement à la session sélectionnée.
                </p>
            </div>
        </div>

        <a href="{{ route('admin.training-sessions.show', $trainingSession) }}"
            class="inline-flex items-center justify-center px-4 py-2.5 text-xs font-bold rounded-xl bg-white border border-slate-200/80 text-slate-700 hover:bg-slate-50 shadow-sm transition">
            Retour à la session
        </a>
    </div>

    {{-- Partie 1 : Informations de la session de formation --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Informations de la session</span>
                <h2 class="text-base font-bold text-slate-900 mt-0.5">
                    {{ $trainingSession->training?->title ?? 'Formation' }}
                </h2>
            </div>

            <div class="shrink-0">
                <x-status-badge :status="$trainingSession->status ?? 'planifiée'" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-4 text-xs">
            <div>
                <p class="text-slate-400 font-medium">Période</p>
                <p class="font-semibold text-slate-800 mt-0.5">
                    Du {{ \Carbon\Carbon::parse($trainingSession->start_date)->format('d/m/Y') }}
                    au {{ \Carbon\Carbon::parse($trainingSession->end_date)->format('d/m/Y') }}
                </p>
            </div>

            <div>
                <p class="text-slate-400 font-medium">Formateur</p>
                <p class="font-semibold text-slate-800 mt-0.5">
                    {{ $trainingSession->trainer?->user ? trim($trainingSession->trainer->user->first_name . ' ' . $trainingSession->trainer->user->last_name) : 'Non assigné' }}
                </p>
            </div>

            <div>
                <p class="text-slate-400 font-medium">Tarif de la session</p>
                <p class="font-semibold text-slate-800 mt-0.5">
                    {{ !is_null($price) ? number_format((float) $price, 0, ',', ' ') . ' FCFA' : '-' }}
                </p>
            </div>

            <div>
                <p class="text-slate-400 font-medium">Places disponibles</p>
                <p class="font-semibold {{ (!is_null($remaining) && $remaining <= 0) ? 'text-rose-600' : 'text-emerald-600' }} mt-0.5">
                    @if (!is_null($remaining))
                    {{ $remaining }} place(s) restante(s) ({{ $enrolledActive }}/{{ $max }})
                    @else
                    Capacité illimitée ({{ $enrolledActive }} actif(s))
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- Partie 2 : Formulaire de création de l'étudiant --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
        <div class="pb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Informations de l'étudiant</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Renseignez les coordonnées de l'étudiant à créer pour cette session.
            </p>
        </div>

        <form action="{{ route('admin.training-sessions.students.store', $trainingSession) }}" method="POST" class="mt-5 space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                {{-- Prénom --}}
                <div>
                    <label for="first_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Prénom <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        id="first_name"
                        name="first_name"
                        value="{{ old('first_name') }}"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/20 outline-none transition">
                    @error('first_name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nom --}}
                <div>
                    <label for="last_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nom <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        id="last_name"
                        name="last_name"
                        value="{{ old('last_name') }}"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/20 outline-none transition">
                    @error('last_name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Adresse email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/20 outline-none transition">
                    @error('email')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Téléphone --}}
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Téléphone<span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/20 outline-none transition">
                    @error('phone')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Adresse --}}
                <div>
                    <label for="first_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Adresse de location<span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        id="address"
                        name="address"
                        value="{{ old('address') }}"                     
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/20 outline-none transition">
                    @error('address')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                 {{-- Date de naissance --}}
                <div>
                    <label for="date_of_birth" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Date de naissance <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        id="date_of_birth"
                        name="date_of_birth"
                        value="{{ old('date_of_birth') }}"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/20 outline-none transition">
                    @error('date_of_birth')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.training-sessions.show', $trainingSession) }}"
                    class="px-4 py-2.5 text-xs font-semibold rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                    Annuler
                </a>
                <button type="submit"
                    class="px-5 py-2.5 text-xs font-bold rounded-xl bg-[#4662bf] hover:bg-[#3b52a3] text-white shadow-sm transition cursor-pointer">
                    Enregistrer l'étudiant
                </button>
            </div>
        </form>
    </div>
</div>
@endsection