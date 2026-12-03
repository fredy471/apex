@extends('layouts.student')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-10 sm:py-14">

    <div class="mx-auto max-w-5xl">
        {{-- En-tête --}}
        <div class="mb-8 text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                <span class="h-2 w-2 rounded-full bg-blue-300"></span>
                Inscription aux formations
            </span>

            <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Donnez un nouvel élan à votre avenir
            </h1>

            <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">
                Complétez vos informations pour soumettre votre demande
                d'inscription à la formation de votre choix.
            </p>
        </div>

        {{-- Contenu principal --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-5">

            {{-- Récapitulatif de la formation --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">

                {{-- Bandeau --}}
                <div class="bg-gradient-to-br from-blue-800 via-blue-700 to-indigo-700 px-6 py-7 text-white">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-blue-100">
                            Formation sélectionnée
                        </span>

                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 12v5c4.5 3 9.5 3 14 0v-5M21 9v6" />
                            </svg>
                        </span>
                    </div>

                    <h2 class="mt-5 text-2xl font-bold leading-tight">
                        {{ $trainingSession->training->title ?? $trainingSession->name }}
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-blue-100">
                        {{ $trainingSession->training->description ?? $trainingSession->description ?? 'Développez vos compétences et préparez votre avenir professionnel.' }}
                    </p>
                </div>

                <div class="p-6">

                    {{-- Prix --}}
                    <div class="rounded-xl border border-blue-100 bg-blue-50/70 p-5">
                        <p class="text-sm font-medium text-slate-600">
                            Frais de formation
                        </p>

                        <p class="mt-2 text-3xl font-extrabold tracking-tight text-black-800">
                            {{ number_format((float) ($trainingSession->training->price ?? $trainingSession->price ?? 0), 0, ',', ' ') }}
                            <span class="text-base font-bold">FCFA</span>
                        </p>
                    </div>

                    {{-- Informations de la session --}}
                    <div class="mt-6">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">
                            Informations pratiques
                        </h3>

                        <div class="mt-4 space-y-5">

                            @if($trainingSession->start_date)
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-slate-500">
                                        Date de début
                                    </p>
                                    <p class="mt-1 font-semibold text-slate-800">
                                        {{ \Carbon\Carbon::parse($trainingSession->start_date)->format('d/m/Y') }}
                                    </p>
                                </div>
                            </div>
                            @endif

                            @if($trainingSession->end_date)
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-700">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-slate-500">
                                        Date de fin
                                    </p>
                                    <p class="mt-1 font-semibold text-slate-800">
                                        {{ \Carbon\Carbon::parse($trainingSession->end_date)->format('d/m/Y') }}
                                    </p>
                                </div>
                            </div>
                            @endif

                            @if($trainingSession->location)
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-slate-500">
                                        Lieu de formation
                                    </p>
                                    <p class="mt-1 font-semibold text-slate-800">
                                        {{ $trainingSession->location }}
                                    </p>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>

                    <div class="mt-6 border-t border-slate-100 pt-5">
                        <p class="text-sm leading-6 text-slate-500">
                            Vérifiez les informations de cette session avant
                            de poursuivre votre inscription.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Formulaire --}}
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-3">


                <div class="border-b border-slate-100 px-6 py-6 sm:px-8">
                    <p class="text-sm font-semibold text-secondary">
                        ÉTAPE 1 — VOS INFORMATIONS
                    </p>

                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                        Créer votre demande
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Renseignez vos coordonnées pour permettre à notre
                        équipe de traiter votre demande.
                    </p>
                </div>

                <form method="POST" action="{{ route('student.registrations.store', $trainingSession) }}" class="p-6 sm:p-8">
                    @csrf

                    <div class="space-y-5">

                        {{-- honeypot--}}
                        <div class="">
                            <input type="text" name="full" hidden />
                        </div>

                        {{-- Nom et prénom --}}
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <x-input name="first_name" type="text" required="true" autofocus autocomplete="given-name" label="Prénom" value="{{ old('first_name', $user->first_name ?? '') }}"
                                    placeholder="Ex. : John" readonly />
                            </div>

                            <div>
                                <x-input name="last_name" type="text" required="true" autocomplete="family-name" label="Nom de famille" value="{{ old('last_name', $user->last_name ?? '') }}"
                                    placeholder="Ex. : Doe" readonly />
                            </div>
                        </div>

                        {{-- Date de naissance --}}
                        <div>
                            <x-input name="date_of_birth" type="date" required="true" autocomplete="bday" label="Date de naissance"
                                value="{{ old('date_of_birth', $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('Y-m-d') : '') }}" readonly />
                        </div>

                        {{-- Email --}}
                        <div>
                            <x-input name="email" type="email" required="true" autocomplete="email" label="Adresse e-mail" value="{{ old('email', $user->email ?? '') }}"
                                placeholder="johndoe@exemple.com" readonly />
                        </div>

                        {{-- Téléphone --}}
                        <div>
                            <x-input name="phone" type="tel" required="true" autocomplete="tel" label="Numéro de téléphone" value="{{ old('phone', $user->phone ?? '') }}"
                                placeholder="Ex. : +229 01 XX XX XX XX" readonly />
                        </div>

                        {{-- Adresse --}}
                        <div>
                            <x-input name="address" type="text" required="true" autocomplete="street-address" label="Adresse de résidence"
                                value="{{ old('address', $user->address ?? '') }}" placeholder="Ville, quartier, rue..." readonly />
                        </div>
                    </div>

                    {{-- Information de confidentialité --}}
                    <div class="mt-6 flex items-start gap-3 rounded-xl bg-slate-50 p-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 11c.828 0 1.5-.672 1.5-1.5S12.828 8 12 8s-1.5.672-1.5 1.5S11.172 11 12 11z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 11V7a7 7 0 0114 0v4m-14 0h14v10H5V11z" />
                        </svg>

                        <p class="text-xs leading-5 text-slate-600">
                            Vos informations sont nécessaires au traitement
                            de votre demande d'inscription.
                        </p>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <a href="{{ route('login') }}"
                            class="text-center text-sm font-medium text-slate-600 transition hover:text-secondary">
                            Déjà inscrit ?
                            <span class="font-semibold underline underline-offset-4">
                                Se connecter
                            </span>
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-secondary px-6 py-3.5 text-sm font-bold text-white shadow-sm transition focus:outline-none focus:ring-2 focus:ring-secondary">
                            Soumettre ma demande
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </form>
            </section>

        </div>

        <p class="mt-8 text-center text-xs text-slate-400">
            Apex — Votre avenir commence par une décision.
        </p>

    </div>
</div>
@endsection