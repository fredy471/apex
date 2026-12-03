@extends('layouts.student')

@section('content')

<!-- Banner avec Image de Fond -->
<div class="relative min-h-[420px] overflow-hidden rounded-3xl">
    <!-- Image -->
    <img src="{{ asset('images/formations/digital_marketing.jpg') }}" alt="Bannière Nos Formations"
        class="absolute inset-0 h-full w-full object-cover object-center">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-blue-950/90 via-blue-950/70 to-blue-950/40">
    </div>

    <!-- Contenu -->
    <div class="relative z-10 flex min-h-[420px] items-center">
        <div class="px-8 lg:px-12">
            <span class="inline-flex rounded-full border border-orange-400/30 bg-orange-400/10 px-4 py-1 text-xs font-bold uppercase tracking-widest text-orange-300">
                Nos Formations
            </span>
            <h1 class="mt-6 max-w-3xl text-4xl lg:text-6xl font-bold text-white leading-tight">
                Développez vos compétences
            </h1>
            <p class="mt-4 max-w-2xl text-lg text-slate-200">
                Découvrez nos formations pratiques et préparez-vous aux compétences recherchées sur le marché.
            </p>
        </div>
    </div>

</div>

{{-- Section principale (Filtre + Grille de cartes) --}}
<section class="mx-auto max-w-7xl px-6 lg:px-8 py-12 lg:py-16">

    {{-- Barre de recherche compacte et centrée --}}
    <div class="mx-auto max-w-xl mb-12 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
        <form action="{{ route('student.trainings.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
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
            <a href="{{ route('student.trainings.index') }}" class="flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50 shrink-0">
                Réinitialiser
            </a>
            @endif
        </form>
    </div>

    {{-- Grille des formations --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($trainings as $training)
        <x-training-card :training="$training" />
        @empty
        {{-- État vide si aucune formation n'est enregistrée --}}
        <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-slate-500 text-base font-medium">Aucune session de formation n'est disponible pour le moment.</p>
            <p class="text-slate-400 text-sm mt-1">Revenez un peu plus tard ou contactez-nous directement.</p>
        </div>
        @endforelse
    </div>

</section>

@endsection