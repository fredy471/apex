@extends('layouts.guest')

@section('content')

<!-- Banner avec Image de Fond -->
<div class="relative bg-primary py-16 sm:py-20 overflow-hidden">

    <!-- Image de fond -->
    <img src="{{ asset('images/formations/digital_marketing.jpg') }}"
        alt="Bannière Nos Formations"
        class="absolute inset-0 w-full h-full object-cover object-center opacity-25">

    <!-- Overlay / Gradient optionnel pour améliorer le contraste -->
    <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/30 to-primary-90"></div>

    <!-- Contenu du banner -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Fil d'Ariane (Breadcrumb) -->
        <nav class="flex items-center space-x-2 text-sm text-slate-300 mb-6">
            <a href="{{ url('/') }}" class="hover:text-white transition flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>Accueil</span>
            </a>
            <span class="text-slate-500">/</span>
            <span class="text-secondary font-medium">Formations</span>
        </nav>

        <!-- Titres -->
        <span class="text-secondary font-bold text-xs uppercase tracking-widest bg-secondary/10 px-3 py-1 rounded-full border border-secondary/20">
            Nos Formations
        </span>

        <h1 class="text-3xl sm:text-5xl font-display font-bold text-white mt-4 tracking-tight leading-tight">
            Développez vos compétences
        </h1>

        <p class="text-slate-300 mt-3 text-base sm:text-lg max-w-2xl leading-relaxed">
            Découvrez nos formations pratiques et préparez-vous aux compétences recherchées sur le marché.
        </p>
    </div>
</div>

{{-- Section principale (Filtre + Grille de cartes) --}}
<section class="mx-auto max-w-7xl px-6 lg:px-8 py-12 lg:py-16">

    {{-- Barre de recherche compacte et centrée --}}
    <div class="mx-auto max-w-xl mb-12 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
        <form action="{{ route('formations.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.35-5.65a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>

                <input type="search" name="search" value="{{ request('search') }}" placeholder="Rechercher une formation..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">
            </div>

            {{-- Bouton rechercher --}}
            <button type="submit" class="rounded-xl bg-blue-950 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-900 shrink-0">
                Rechercher
            </button>

            @if(request('search'))
            <a href="{{ route('formations.index') }}" class="flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50 shrink-0">
                Réinitialiser
            </a>
            @endif
        </form>
    </div>

    @if ($isRelatedSearch)
    <p class="mx-auto mb-8 max-w-3xl text-center text-sm text-slate-500" role="status">
        Aucune correspondance exacte dans les titres. Voici les formations les plus liées à votre recherche.
    </p>
    @endif

    {{-- Grille des formations --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($trainings as $training)
        <x-training-card :training="$training" />
        @empty
        {{-- État vide si aucune formation n'est enregistrée --}}
        <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
            @if ($search !== '')
            <p class="text-slate-500 text-base font-medium">Aucune formation ne correspond à ces mots-clés.</p>
            <p class="text-slate-400 text-sm mt-1">Essayez une recherche plus courte ou d’autres termes.</p>
            @else
            <p class="text-slate-500 text-base font-medium">Aucune session de formation n'est disponible pour le moment.</p>
            <p class="text-slate-400 text-sm mt-1">Revenez un peu plus tard ou contactez-nous directement.</p>
            @endif
        </div>
        @endforelse
    </div>

</section>

@endsection