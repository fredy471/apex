@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-4xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
    {{-- Fil d'Ariane & En-tête --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <nav aria-label="Fil d'Ariane" class="mb-2 flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('admin.trainers.index') }}" class="inline-flex items-center gap-1.5 transition hover:text-[#4662bf]">
                    <i class="fa-solid fa-chalkboard-user text-[11px]" aria-hidden="true"></i>
                    <span>Formateurs</span>
                </a>
                <i class="fa-solid fa-chevron-right text-[10px] text-slate-400" aria-hidden="true"></i>
                <span class="text-slate-700">Nouveau formateur</span>
            </nav>

            <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Créer un formateur
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Renseignez les informations du profil pour ajouter un nouveau formateur au centre.
            </p>
        </div>

        <a
            href="{{ route('admin.trainers.index') }}"
            class="inline-flex items-center justify-center gap-2 self-start rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 sm:self-auto"
        >
            <i class="fa-solid fa-arrow-left text-xs text-slate-500" aria-hidden="true"></i>
            <span>Retour à la liste</span>
        </a>
    </div>

    {{-- Alerte globale d'erreur --}}
    @if (session('error'))
        <div
            role="alert"
            class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50/90 p-4 text-sm text-rose-800 shadow-sm"
        >
            <i class="fa-solid fa-circle-exclamation mt-0.5 text-base text-rose-600" aria-hidden="true"></i>
            <div class="flex-1">
                <p class="font-semibold">Impossible d'enregistrer le formateur</p>
                <p class="mt-0.5 text-rose-700">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Formulaire principal --}}
    <form
        method="POST"
        action="{{ route('admin.trainers.store') }}"
        x-data="{ submitting: false }"
        @submit="submitting = true"
        class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"
    >
        @csrf

        <div class="divide-y divide-slate-200/70">
            {{-- Section 1 : Identité et coordonnées --}}
            <div class="space-y-5 p-6 sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#4662bf]/10 text-[#4662bf]">
                        <i class="fa-solid fa-id-card text-sm" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 class="font-display text-base font-semibold text-slate-900">
                            Identité et coordonnées
                        </h2>
                        <p class="text-xs text-slate-500">
                            Informations personnelles et moyens de contact du formateur.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    {{-- Prénom --}}
                    <div>
                        <label for="first_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Prénom <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="first_name"
                                name="first_name"
                                type="text"
                                value="{{ old('first_name') }}"
                                placeholder="Ex. : Aminata"
                                autocomplete="given-name"
                                required
                                @class([
                                    'block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2',
                                    'border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('first_name'),
                                    'border-slate-200/90 focus:border-[#4662bf] focus:ring-[#4662bf]/20' => ! $errors->has('first_name'),
                                ])
                            >
                        </div>
                        @error('first_name')
                            <p role="alert" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <i class="fa-solid fa-circle-exclamation text-[11px]" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Nom --}}
                    <div>
                        <label for="last_name" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Nom <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="last_name"
                            name="last_name"
                            type="text"
                            value="{{ old('last_name') }}"
                            placeholder="Ex. : Mensah"
                            autocomplete="family-name"
                            required
                            @class([
                                'block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2',
                                'border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('last_name'),
                                'border-slate-200/90 focus:border-[#4662bf] focus:ring-[#4662bf]/20' => ! $errors->has('last_name'),
                            ])
                        >
                        @error('last_name')
                            <p role="alert" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <i class="fa-solid fa-circle-exclamation text-[11px]" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Adresse e-mail --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Adresse e-mail <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-regular fa-envelope text-xs" aria-hidden="true"></i>
                            </span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="formateur@exemple.com"
                                autocomplete="email"
                                required
                                @class([
                                    'block w-full rounded-xl border bg-white py-2.5 pl-9 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2',
                                    'border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('email'),
                                    'border-slate-200/90 focus:border-[#4662bf] focus:ring-[#4662bf]/20' => ! $errors->has('email'),
                                ])
                            >
                        </div>
                        @error('email')
                            <p role="alert" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <i class="fa-solid fa-circle-exclamation text-[11px]" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Téléphone --}}
                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Téléphone <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-phone text-xs" aria-hidden="true"></i>
                            </span>
                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                value="{{ old('phone') }}"
                                maxlength="10"
                                placeholder="0197000000"
                                autocomplete="tel"
                                required
                                @class([
                                    'block w-full rounded-xl border bg-white py-2.5 pl-9 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2',
                                    'border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('phone'),
                                    'border-slate-200/90 focus:border-[#4662bf] focus:ring-[#4662bf]/20' => ! $errors->has('phone'),
                                ])
                            >
                        </div>
                        <p class="mt-1 text-xs text-slate-400">10 caractères maximum.</p>
                        @error('phone')
                            <p role="alert" class="mt-1 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <i class="fa-solid fa-circle-exclamation text-[11px]" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Date de naissance --}}
                    <div>
                        <label for="date_of_birth" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Date de naissance <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="date_of_birth"
                            name="date_of_birth"
                            type="date"
                            value="{{ old('date_of_birth') }}"
                            max="{{ now()->subDay()->toDateString() }}"
                            required
                            @class([
                                'block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 transition focus:outline-none focus:ring-2',
                                'border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('date_of_birth'),
                                'border-slate-200/90 focus:border-[#4662bf] focus:ring-[#4662bf]/20' => ! $errors->has('date_of_birth'),
                            ])
                        >
                        @error('date_of_birth')
                            <p role="alert" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <i class="fa-solid fa-circle-exclamation text-[11px]" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Adresse --}}
                    <div>
                        <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">
                            Adresse <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="fa-solid fa-location-dot text-xs" aria-hidden="true"></i>
                            </span>
                            <input
                                id="address"
                                name="address"
                                type="text"
                                value="{{ old('address') }}"
                                placeholder="Quartier, ville..."
                                autocomplete="street-address"
                                required
                                @class([
                                    'block w-full rounded-xl border bg-white py-2.5 pl-9 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2',
                                    'border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('address'),
                                    'border-slate-200/90 focus:border-[#4662bf] focus:ring-[#4662bf]/20' => ! $errors->has('address'),
                                ])
                            >
                        </div>
                        @error('address')
                            <p role="alert" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                                <i class="fa-solid fa-circle-exclamation text-[11px]" aria-hidden="true"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 2 : Expertise pédagogique --}}
            <div class="space-y-5 p-6 sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#4662bf]/10 text-[#4662bf]">
                        <i class="fa-solid fa-graduation-cap text-sm" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 class="font-display text-base font-semibold text-slate-900">
                            Expertise pédagogique
                        </h2>
                        <p class="text-xs text-slate-500">
                            Domaine principal d'intervention du formateur.
                        </p>
                    </div>
                </div>

                <div>
                    <label for="speciality" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Spécialité <span class="text-rose-600" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="speciality"
                        name="speciality"
                        type="text"
                        value="{{ old('speciality') }}"
                        placeholder="Ex. : Développement Web Full-Stack, Bureautique avancée..."
                        required
                        @class([
                            'block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2',
                            'border-rose-300 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' => $errors->has('speciality'),
                            'border-slate-200/90 focus:border-[#4662bf] focus:ring-[#4662bf]/20' => ! $errors->has('speciality'),
                        ])
                    >
                    @error('speciality')
                        <p role="alert" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-rose-600">
                            <i class="fa-solid fa-circle-exclamation text-[11px]" aria-hidden="true"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Pied du formulaire : Actions --}}
        <div class="flex flex-col-reverse gap-3 border-t border-slate-200/70 bg-slate-50/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-end sm:px-8">
            <a
                href="{{ route('admin.trainers.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200/90 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
            >
                Annuler
            </a>

            <button
                type="submit"
                :disabled="submitting"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#4662bf] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#3b53a3] focus:outline-none focus:ring-2 focus:ring-[#4662bf]/40 disabled:cursor-not-allowed disabled:opacity-60"
            >
                <i class="fa-solid fa-user-plus text-xs" x-show="!submitting" aria-hidden="true"></i>
                <i class="fa-solid fa-spinner fa-spin text-xs" x-show="submitting" x-cloak aria-hidden="true"></i>
                <span x-text="submitting ? 'Création en cours...' : 'Créer le formateur'">Créer le formateur</span>
            </button>
        </div>
    </form>
</div>
@endsection