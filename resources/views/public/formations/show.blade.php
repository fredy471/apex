@extends('layouts.guest')

@section('content')
<div class="bg-[#F8FAFC] min-h-screen py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">

        <!-- 1. Fil d'Ariane -->
        <nav class="flex items-center space-x-2 text-xs sm:text-sm text-slate-500 font-sans overflow-x-auto whitespace-nowrap pb-1">
            <a href="{{ url('/') }}" class="hover:text-primary transition shrink-0">Accueil</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('formations.index') }}" class="hover:text-primary transition shrink-0">Nos formations</a>
            <span class="text-slate-300">/</span>
            <span class="text-secondary font-medium truncate max-w-[180px] sm:max-w-xs">{{ $training->title }}</span>
        </nav>

        <!-- 2. En-tête principal (Hero Section) -->
        <div class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">

                <!-- Colonne Gauche : Infos & Titre -->
                <div class="lg:col-span-7 space-y-4 sm:space-y-6">
                    <div>
                        <span class="inline-flex items-center space-x-2 bg-amber-50 text-secondary text-xs font-bold px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full border border-amber-200">
                            Formation Professionnelle & Certifiante
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-display font-bold text-slate-900 tracking-tight leading-tight">
                        {{ $training->title }}
                    </h1>

                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans">
                        {{ $training->description ?? 'Apprenez à concevoir des solutions modernes et performantes avec les technologies les plus recherchées du marché.' }}
                    </p>

                    <!-- Badges Métriques (Durée, Niveau, Places) -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 pt-4 border-t border-slate-100">
                        <!-- Durée -->
                        <div class="flex items-center space-x-3 p-2 rounded-xl sm:p-0 bg-slate-50 sm:bg-transparent border border-slate-100 sm:border-none">
                            <div class="w-10 h-10 rounded-2xl bg-amber-50 flex items-center justify-center text-secondary shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>

                            <div>
                                <p class="text-[10px] sm:text-xs text-slate-400 font-medium uppercase tracking-wider">Durée</p>

                                <p class="text-xs sm:text-sm font-bold text-primary">
                                    @if ($nextSession?->start_date && $nextSession?->end_date)
                                    @php
                                    $start = \Carbon\Carbon::parse($nextSession->start_date)->startOfDay();
                                    $end = \Carbon\Carbon::parse($nextSession->end_date)->startOfDay();

                                    $months = $start->diffInMonths($end);
                                    $endOfMonths = $start->copy()->addMonths($months);
                                    $days = (int) $endOfMonths->diffInDays($end);
                                    @endphp

                                    @if ($months > 0)
                                    {{ $months }} {{ $months > 1 ? 'mois' : 'mois' }}
                                    @if ($days > 0)
                                    et {{ $days }} {{ $days > 1 ? 'jours' : 'jour' }}
                                    @endif
                                    @else
                                    {{ (int) $start->diffInDays($end) }}
                                    {{ $start->diffInDays($end) > 1 ? 'jours' : 'jour' }}
                                    @endif
                                    @else
                                    {{ $training->duration ?? '3 mois' }}
                                    @endif
                                </p>
                            </div>

                        </div>

                        <!-- Niveau -->
                        <div class="flex items-center space-x-3 p-2 rounded-xl sm:p-0 bg-slate-50 sm:bg-transparent border border-slate-100 sm:border-none">
                            <div class="w-10 h-10 rounded-2xl bg-amber-50 flex items-center justify-center text-secondary shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] sm:text-xs text-slate-400 font-medium uppercase tracking-wider">Niveau</p>
                                <p class="text-xs sm:text-sm font-bold text-primary">{{ $training->level ?? 'Tous niveaux' }}</p>
                            </div>
                        </div>

                        <!-- Places Restantes -->
                        <div class="flex items-center space-x-3 p-2 rounded-xl sm:p-0 bg-slate-50 sm:bg-transparent border border-slate-100 sm:border-none">
                            <div class="w-10 h-10 rounded-2xl bg-amber-50 flex items-center justify-center text-secondary shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] sm:text-xs text-slate-400 font-medium uppercase tracking-wider">Places Restantes</p>
                                <p class="text-xs sm:text-sm font-bold text-primary">
                                    @if($nextSession)
                                    {{ $nextSession->remaining_places ?? $nextSession->remaining_spots ?? '12' }} / {{ $nextSession->max_participants }}
                                    @else
                                    Sur réservation
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne Droite : Image de bannière -->
                <div class="lg:col-span-5 order-first lg:order-last">
                    <div class="relative h-48 sm:h-64 lg:h-72 w-full rounded-2xl overflow-hidden border border-slate-200">
                        @if($training->image)
                        <img src="{{ asset('storage/' . $training->image) }}" alt="{{ $training->title }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full bg-gradient-to-br from-primary via-[#24396b] to-secondary/30 flex items-center justify-center p-6 text-center text-white">
                            <span class="font-display font-bold text-xl tracking-wide">Apex Training Studio</span>
                        </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <!-- 3. Contenu Principal (Grille 2 Colonnes) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

            <!-- CONTENU GAUCHE -->
            <div class="lg:col-span-8 space-y-6 sm:space-y-8">

                <!-- Onglets de navigation interne -->
                <div class="bg-white border border-slate-200/80 rounded-2xl p-1.5 sm:p-2 flex space-x-2 overflow-x-auto whitespace-nowrap scrollbar-none">
                    <a href="#presentation" class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-primary text-white shrink-0">Présentation</a>
                    <a href="#objectifs" class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-50 transition shrink-0">Objectifs</a>
                    <a href="#sessions" class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-50 transition shrink-0">Sessions</a>
                    <a href="#trainer" class="px-4 py-2 sm:px-5 sm:py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-50 transition shrink-0">Formateur</a>
                </div>

                <!-- À propos de la formation -->
                <div id="presentation" class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-8 space-y-4">
                    <div class="flex items-center space-x-3 text-primary">
                        <div class="p-2 sm:p-2.5 bg-amber-50 text-secondary rounded-xl shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h2 class="text-lg sm:text-xl font-display font-bold">À propos de la formation</h2>
                    </div>
                    <div class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans space-y-3">
                        {!! nl2br(e($training->description)) !!}
                    </div>
                </div>

                <!-- Objectifs de la formation -->

                @if ($training->objectives->isNotEmpty())
                <div id="objectifs" class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-8 space-y-5">
                    <div class="flex items-center space-x-3 text-primary">
                        <div class="p-2 sm:p-2.5 bg-amber-50 text-secondary rounded-xl shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>

                        <h2 class="text-lg sm:text-xl font-display font-bold">
                            Objectifs de la formation
                        </h2>
                    </div>

                    <div class="space-y-3">
                        @foreach ($training->objectives as $objective)
                        <div class="flex items-start space-x-3">
                            <span class="mt-0.5 shrink-0 w-5 h-5 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs border border-emerald-200">
                                ✓
                            </span>

                            <p class="text-slate-700 text-xs sm:text-sm font-medium leading-relaxed">
                                {{ $objective->title }}
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Sessions Proches -->
                <div id="sessions" class="space-y-5 pt-2">
                    <div class="border-l-4 border-secondary pl-3 sm:pl-4">
                        <h2 class="text-xl sm:text-2xl font-display font-bold text-primary tracking-tight">
                            Sessions disponibles ou Plannifiées
                        </h2>
                        <p class="text-slate-500 text-xs sm:text-sm mt-1">
                            Retrouvez ci-dessous toutes les prochaines sessions planifiées ou ouvertes.
                        </p>
                    </div>

                    @if($training->trainingSessions->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        @foreach($training->trainingSessions as $session)
                        <div class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-6 flex flex-col justify-between space-y-5 hover:border-primary/40 transition">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                                                {{ $session->status->value === 'en_cours' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ ucfirst($session->status->value) }}
                                    </span>
                                </div>

                                <div class="space-y-2 bg-slate-50 p-3.5 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-100">
                                    <div class="flex items-center text-xs sm:text-sm text-slate-700">
                                        <svg class="w-4 h-4 text-secondary mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span><strong>Début :</strong> {{ \Carbon\Carbon::parse($session->start_date)->translatedFormat('d M Y à H:i') }}</span>
                                    </div>
                                    <div class="flex items-center text-xs sm:text-sm text-slate-700">
                                        <svg class="w-4 h-4 text-slate-400 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span><strong>Fin :</strong> {{ \Carbon\Carbon::parse($session->end_date)->translatedFormat('d M Y à H:i') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                @if($session->status->value === 'en_cours')
                                <a href="{{ route('registrations.create', $session) }}"
                                    class="w-full inline-flex items-center justify-center space-x-2 bg-secondary hover:bg-secondary/90 text-white font-display font-bold py-3 px-5 sm:py-3.5 sm:px-6 rounded-xl transition-all transform hover:-translate-y-0.5 text-xs sm:text-sm">
                                    <span>S'inscrire à cette session</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                                @else
                                <button type="button"
                                    disabled
                                    class="w-full inline-flex items-center justify-center space-x-2 bg-slate-300 text-slate-600 font-display font-bold py-3 px-5 sm:py-3.5 sm:px-6 rounded-xl cursor-not-allowed opacity-75 select-none text-xs sm:text-sm">
                                    <span>Bientôt disponible</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-8 sm:p-10 text-center space-y-2">
                        <p class="text-slate-500 font-medium text-sm sm:text-base">Aucune session n'est planifiée pour le moment.</p>
                    </div>
                    @endif
                </div>

                <!-- Section Formateur (Détail Principal) -->

                @if ($nextSession?->trainer)
                <div class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-6 space-y-4" id="trainer">
                    <div class="flex items-center space-x-3 text-primary">
                        <div class="p-2.5 bg-amber-50 text-secondary rounded-xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                </path>
                            </svg>
                        </div>

                        <h3 class="text-base sm:text-lg font-display font-bold">
                            Formateur
                        </h3>
                    </div>

                    <div class="flex items-center space-x-3.5 pt-1">
                        <img
                            src="{{ $nextSession->trainer->avatar_url ?? asset('images/avatar-default.png') }}"
                            alt="{{ $nextSession->trainer->first_name }} {{ $nextSession->trainer->last_name}}"
                            class="w-12 h-12 rounded-full object-cover border-2 border-secondary shrink-0">

                        <div class="overflow-hidden">
                            <h4 class="font-display font-bold text-primary text-sm truncate">
                                {{ $nextSession->trainer->user->first_name }} {{ $nextSession->trainer->user->last_name}}
                            </h4>

                            <p class="text-[11px] text-slate-500 font-medium truncate">
                                {{ $training->title ?? 'Expert Formateur' }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif


            </div>

            <!-- SIDEBAR DROITE -->
            <div class="lg:col-span-4 space-y-5 sm:space-y-6">

                <!-- Bloc Tarif -->
                <div class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-6 space-y-4">
                    <div class="flex items-center space-x-3 text-primary">
                        <div class="p-2.5 bg-amber-50 text-secondary rounded-xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-display font-bold">Tarif</h3>
                    </div>
                    <div>
                        <p class="text-[10px] sm:text-xs text-slate-400 font-medium uppercase tracking-wider">À partir de</p>
                        <p class="text-2xl sm:text-3xl font-display font-bold text-black mt-0.5">
                            {{ $training->price ? number_format($training->price, 0, ',', ' ') . ' FCFA' : 'Sur devis' }}
                        </p>
                    </div>
                </div>

                <!-- Bloc Aide / Support -->
                <div class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-6 space-y-4">
                    <div class="flex items-center space-x-3 text-primary">
                        <div class="p-2.5 bg-amber-50 text-secondary rounded-xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-display font-bold">Vous avez une question ?</h3>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Notre équipe pédagogique est disponible pour vous accompagner dans le choix de votre formation.
                    </p>
                    <a href="{{ route('contact.create') }}" class="w-full inline-flex items-center justify-center py-2.5 sm:py-3 px-4 rounded-xl text-xs sm:text-sm font-bold text-primary border-2 border-primary/20 hover:bg-primary hover:text-white transition-all">
                        Nous contacter
                    </a>
                </div>

                <!-- Bloc Formateur (Aperçu Sidebar) -->
                @if($training->trainer ?? false)
                <div class="bg-white border border-slate-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-6 space-y-4">
                    <div class="flex items-center space-x-3 text-primary">
                        <div class="p-2.5 bg-amber-50 text-secondary rounded-xl shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-display font-bold">Formateur</h3>
                    </div>
                    <div class="flex items-center space-x-3.5 pt-1">
                        <img src="{{ $training->trainer->avatar_url ?? asset('images/avatar-default.png') }}" alt="{{ $training->trainer->name }}" class="w-12 h-12 rounded-full object-cover border-2 border-secondary shrink-0">
                        <div class="overflow-hidden">
                            <h4 class="font-display font-bold text-primary text-sm truncate">{{ $training->trainer->name }}</h4>
                            <p class="text-[11px] text-slate-500 font-medium truncate">{{ $training->trainer->title ?? 'Expert Formateur Web' }}</p>
                        </div>
                    </div>
                </div>
                @endif

            </div>

        </div>

        <!-- 4. Bannière d'appel à l'action bas de page -->
        @foreach($training->trainingSessions as $session)
        @if($session->status->value === 'ouverte')
        <div class="bg-gradient-to-r from-primary via-[#24396b] to-primary rounded-2xl sm:rounded-3xl p-6 sm:p-10 lg:p-12 text-white relative overflow-hidden flex flex-col sm:flex-row items-center justify-between space-y-5 sm:space-y-0">
            <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-secondary/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 space-y-2 max-w-xl text-center sm:text-left">
                <h3 class="text-xl sm:text-2xl lg:text-3xl font-display font-bold tracking-tight">Prêt à développer vos compétences ?</h3>
                <p class="text-white/80 text-xs sm:text-sm">Rejoignez notre prochaine session et donnez un nouvel élan à votre avenir professionnel.</p>
            </div>
            <div class="relative z-10 shrink-0 w-full sm:w-auto">
                <a href="{{ route('registrations.create', $session) }}" class="w-full sm:w-auto inline-flex items-center justify-center bg-secondary hover:bg-secondary/90 text-white font-display font-bold py-3.5 px-6 sm:px-8 rounded-xl transition-all transform hover:-translate-y-0.5 text-xs sm:text-sm">
                    S'inscrire maintenant
                </a>
            </div>
        </div>
        @endif
        @endforeach
    </div>
</div>
@endsection