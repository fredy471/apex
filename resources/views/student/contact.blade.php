@extends('layouts.student')

@section('content')
@php
    $user = auth()->user();
    $defaultName = old('name') ?? ($user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : '');
    $defaultEmail = old('email') ?? ($user->email ?? '');

    $now = now();
    $dayOfWeek = $now->dayOfWeek;
    $hour = (int) $now->format('H');
    $isOpenNow = ($dayOfWeek >= 1 && $dayOfWeek <= 5 && $hour >= 8 && $hour < 18)
              || ($dayOfWeek === 6 && $hour >= 9 && $hour < 14);
@endphp

<div class="space-y-9"
     x-data="{
         selectedTopic: @js(old('subject', '')),
         submitting: false
     }">

    {{-- 1. HERO OUVERT (sans carte) + STATS SÉPARÉES PAR DES FILETS --}}
    <section class="border-b border-slate-200/80 pb-8">
        <div class="flex flex-col justify-between gap-7 lg:flex-row lg:items-end">
            <div class="max-w-2xl space-y-2.5">
                <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-secondary">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
                    <span>Assistance Étudiant</span>
                </div>

                <h1 class="font-display text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Une question sur votre parcours ? Écrivez-nous simplement.
                </h1>

                <p class="text-sm leading-relaxed text-slate-500">
                    Notre secrétariat pédagogique vous accompagne pour vos séances, votre progression, vos paiements et vos attestations.
                </p>
            </div>

            {{-- Statistiques sans cartes : simples colonnes séparées --}}
            <div class="flex shrink-0 items-center divide-x divide-slate-200/80 pt-1 lg:pt-0">
                <div class="pr-5">
                    <p class="font-display text-xl font-extrabold text-primary">&lt; 2h</p>
                    <p class="text-[11px] text-slate-500">Réponse moyenne</p>
                </div>

                <div class="px-5">
                    <p class="font-display text-xl font-extrabold text-slate-900">6j / 7</p>
                    <p class="text-[11px] text-slate-500">Disponibilité</p>
                </div>

                <div class="pl-5">
                    <p class="font-display text-xl font-extrabold text-secondary">98 %</p>
                    <p class="text-[11px] text-slate-500">Demandes résolues</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. CANAUX DIRECTS OUVERTS (sans fond ni bordure, empilés avant le formulaire sur mobile) --}}
    <section aria-label="Canaux de contact direct" class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        {{-- Campus --}}
        <a href="https://maps.google.com/?q=Akpakpa,Cotonou,Benin"
           target="_blank"
           rel="noopener noreferrer"
           class="group flex items-start gap-3.5 py-1">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary transition-colors duration-200 group-hover:bg-primary group-hover:text-white">
                <i class="fa-solid fa-location-dot text-sm"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Campus</span>
                <p class="mt-0.5 font-display text-sm font-bold text-slate-900 transition-colors group-hover:text-primary">
                    Akpakpa, Cotonou
                </p>
                <p class="mt-0.5 inline-flex items-center gap-1 text-xs text-slate-500">
                    <span>Voir l'itinéraire</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-primary"></i>
                </p>
            </div>
        </a>

        {{-- WhatsApp --}}
        <a href="https://wa.me/2290153540323"
           target="_blank"
           rel="noopener noreferrer"
           class="group flex items-start gap-3.5 py-1">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary/10 text-secondary transition-colors duration-200 group-hover:bg-secondary group-hover:text-white">
                <i class="fa-brands fa-whatsapp text-base"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-widest text-secondary">WhatsApp direct</span>
                <p class="mt-0.5 font-display text-sm font-bold text-slate-900 transition-colors group-hover:text-secondary">
                    +229 01 53 54 03 23
                </p>
                <p class="mt-0.5 inline-flex items-center gap-1 text-xs text-slate-500">
                    <span>Discuter maintenant</span>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 transition-transform group-hover:translate-x-1 group-hover:text-secondary"></i>
                </p>
            </div>
        </a>

        {{-- Email --}}
        <a href="mailto:apexformation@gmail.com"
           class="group flex items-start gap-3.5 py-1">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary transition-colors duration-200 group-hover:bg-primary group-hover:text-white">
                <i class="fa-regular fa-envelope text-sm"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Email officiel</span>
                <p class="mt-0.5 truncate font-display text-sm font-bold text-slate-900 transition-colors group-hover:text-primary">
                    apexformation@gmail.com
                </p>
                <p class="mt-0.5 inline-flex items-center gap-1 text-xs text-slate-500">
                    <span>Envoyer un courriel</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-400 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-primary"></i>
                </p>
            </div>
        </a>
    </section>

    {{-- 3. FORMULAIRE (carte principale) + COLONNE LATÉRALE ÉDITORIALE --}}
    <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

        {{-- Formulaire --}}
        <div class="lg:col-span-8 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="font-display text-lg font-bold text-slate-900">
                    Envoyer un message
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Votre demande est transmise directement au secrétariat APEX.
                </p>
            </div>

            @if (session('success'))
                <div class="mt-5 flex items-start gap-3 rounded-xl border border-emerald-200/90 bg-emerald-50/80 px-4 py-3 text-xs font-medium text-emerald-900" role="status">
                    <i class="fa-solid fa-circle-check mt-0.5 text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Raccourcis de thèmes --}}
            <div class="mt-5">
                <span class="mb-2 block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Motifs fréquents
                </span>
                <div class="flex flex-wrap gap-2">
                    @foreach ([
                        ['label' => 'Inscription & Sessions', 'icon' => 'fa-graduation-cap'],
                        ['label' => 'Paiement & Échéancier', 'icon' => 'fa-wallet'],
                        ['label' => 'Absence ou Retard', 'icon' => 'fa-calendar-xmark'],
                        ['label' => 'Attestation & Documents', 'icon' => 'fa-file-lines'],
                    ] as $topic)
                        <button type="button"
                                @click="selectedTopic = @js($topic['label'])"
                                :class="selectedTopic === @js($topic['label'])
                                    ? 'border-primary bg-primary text-white shadow-2xs'
                                    : 'border-slate-200/80 bg-slate-50/70 text-slate-600 hover:border-slate-300 hover:bg-white hover:text-slate-900'"
                                class="inline-flex items-center gap-2 rounded-xl border px-3 py-1.5 text-xs font-semibold transition-all duration-150 cursor-pointer">
                            <i class="fa-solid {{ $topic['icon'] }} text-[11px]"
                               :class="selectedTopic === @js($topic['label']) ? 'text-white' : 'text-slate-400'"></i>
                            <span>{{ $topic['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('contact.store') }}"
                  method="POST"
                  @submit="submitting = true"
                  class="mt-6 space-y-5">
                @csrf

                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                            <i class="fa-regular fa-user text-slate-400"></i>
                            <span>Nom complet</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ $defaultName }}"
                               placeholder="Jean Dupont"
                               required
                               class="w-full rounded-2xl border border-slate-200/90 bg-slate-50/40 px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10 {{ $errors->has('name') ? 'border-red-400 bg-red-50/20 focus:ring-red-200' : '' }}">
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                            <i class="fa-regular fa-envelope text-slate-400"></i>
                            <span>Adresse email</span>
                        </label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ $defaultEmail }}"
                               placeholder="jean@example.com"
                               required
                               class="w-full rounded-2xl border border-slate-200/90 bg-slate-50/40 px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10 {{ $errors->has('email') ? 'border-red-400 bg-red-50/20 focus:ring-red-200' : '' }}">
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="subject" class="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                        <i class="fa-solid fa-tag text-slate-400"></i>
                        <span>Sujet</span>
                    </label>
                    <input type="text"
                           name="subject"
                           id="subject"
                           x-model="selectedTopic"
                           placeholder="Ex : Demande d'attestation ou question sur ma session..."
                           required
                           class="w-full rounded-2xl border border-slate-200/90 bg-slate-50/40 px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10 {{ $errors->has('subject') ? 'border-red-400 bg-red-50/20 focus:ring-red-200' : '' }}">
                    @error('subject')
                        <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="message" class="mb-2 flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-600">
                        <i class="fa-regular fa-comment-dots text-slate-400"></i>
                        <span>Message</span>
                    </label>
                    <textarea name="message"
                              id="message"
                              rows="5"
                              placeholder="Décrivez votre demande avec précision..."
                              required
                              class="min-h-[130px] w-full resize-y rounded-2xl border border-slate-200/90 bg-slate-50/40 px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary/10 {{ $errors->has('message') ? 'border-red-400 bg-red-50/20 focus:ring-red-200' : '' }}">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-4 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="flex items-center gap-2 text-xs text-slate-400">
                        <i class="fa-solid fa-lock text-slate-400"></i>
                        <span>Échange confidentiel avec l'administration.</span>
                    </p>

                    <button type="submit"
                            :disabled="submitting"
                            :class="submitting ? 'opacity-80 cursor-not-allowed' : 'hover:-translate-y-0.5 hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/25 cursor-pointer'"
                            class="group inline-flex w-full items-center justify-center gap-2.5 rounded-2xl bg-primary px-7 py-3.5 text-sm font-bold text-white shadow-md shadow-primary/20 transition-all duration-200 sm:w-auto">
                        <template x-if="!submitting">
                            <span class="inline-flex items-center gap-2.5">
                                <span>Envoyer le message</span>
                                <i class="fa-solid fa-paper-plane text-xs transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                            </span>
                        </template>

                        <template x-if="submitting">
                            <span class="inline-flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-notch fa-spin text-xs"></i>
                                <span>Envoi en cours...</span>
                            </span>
                        </template>
                    </button>
                </div>
            </form>
        </div>

        {{-- Colonne latérale : Disponibilité en carte + Infos ouvertes --}}
        <aside class="lg:col-span-4 space-y-6">

            {{-- Carte Disponibilité --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <h3 class="font-display text-sm font-bold text-slate-900">
                        Disponibilité du support
                    </h3>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $isOpenNow ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $isOpenNow ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500' }}"></span>
                        <span>{{ $isOpenNow ? 'Ouvert' : 'Fermé' }}</span>
                    </span>
                </div>

                <dl class="mt-3 divide-y divide-slate-100 text-xs">
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Lundi – Vendredi</dt>
                        <dd class="font-bold text-slate-900">08h00 – 18h00</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-500">Samedi</dt>
                        <dd class="font-bold text-slate-900">09h00 – 14h00</dd>
                    </div>
                    <div class="flex items-center justify-between py-2.5">
                        <dt class="text-slate-400">Dimanche</dt>
                        <dd class="font-medium text-slate-400">Fermé</dd>
                    </div>
                </dl>
            </div>

            {{-- Note d'urgence sans carte (bordure gauche secondary) --}}
            <div class="border-l-2 border-secondary/60 pl-4 space-y-1">
                <p class="text-[10px] font-bold uppercase tracking-widest text-secondary">
                    Urgence du jour
                </p>
                <p class="text-xs leading-relaxed text-slate-600">
                    Pour un imprévu sur une séance en cours, écrivez directement sur <a href="https://wa.me/2290153540323" target="_blank" rel="noopener noreferrer" class="font-semibold text-slate-900 underline decoration-secondary/60 underline-offset-2 hover:text-secondary">WhatsApp</a>.
                </p>
            </div>

            {{-- Raccourci Mes cours ouvert (séparé par un filet supérieur) --}}
            @if (\Illuminate\Support\Facades\Route::has('student.courses.index'))
                <div class="border-t border-slate-200/80 pt-5 space-y-2">
                    <p class="font-display text-xs font-bold uppercase tracking-wider text-slate-400">
                        Suivi personnel
                    </p>
                    <p class="text-xs leading-relaxed text-slate-500">
                        Vos notes, présences et reçus de paiement sont accessibles à tout moment dans votre espace cours.
                    </p>
                    <a href="{{ route('student.courses.index') }}"
                       class="group inline-flex items-center gap-2 pt-1 text-xs font-bold text-primary transition hover:text-primary/80">
                        <span>Voir mes cours</span>
                        <i class="fa-solid fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-1"></i>
                    </a>
                </div>
            @endif

        </aside>

    </div>

</div>
@endsection