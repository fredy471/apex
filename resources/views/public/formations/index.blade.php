@extends('layouts.guest')

@section('content')

<section class="bg-slate-100 py-12 ">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <nav class="mb-8 flex items-center gap-2 text-sm" aria-label="Breadcrumb">
            <a href="{{ route('public.home') }}" class="flex items-center gap-2 text-slate-500 transition hover:text-blue-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9v10.5h13.5V9M9.75 19.5v-6h4.5v6" />
                </svg>
                <span>Accueil</span>
            </a>

            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
            </svg>

            <span class="font-medium text-slate-700">
                Formations
            </span>
        </nav>

        <div class="max-w-3xl">
            <span class="text-sm font-semibold uppercase tracking-wider text-orange-500">
                Nos formations
            </span>
            <h1 class="mt-2 text-4xl font-bold tracking-tight text-blue-950 sm:text-5xl">
                Développez vos compétences
            </h1>
            <p class="mt-4 text-lg leading-8 text-slate-600">
                Découvrez nos formations pratiques et préparez-vous aux compétences recherchées sur le marché.
            </p>
        </div>
    </div>
</section>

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