@extends('layouts.guest')

@section('content')

<!--section hero-->
<section class="relative bg-cover bg-center bg-no-repeat min-h-[calc(100vh-100px)] flex items-center overflow-hidden" style="background-image: url('{{ asset('images/hero.jpg') }}');">

    <div class="absolute inset-0 bg-gradient-to-b from-white/10 via-black/20 to-primary/50 backdrop-blur-[4px]"></div>
    <div class="relative w-full max-w-[1440px] mx-auto px-6 lg:px-12 py-16">
        <div class="max-w-2xl flex flex-col items-start gap-6">
            <h1 class="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.1]">
                Construisez les compétences qui vous définiront demain
            </h1>

            <p class="text-lg text-white font-semibold leading-relaxed font-normal">
                Des formations pratiques et adaptées aux réalités professionnelles pour transformer votre potentiel en compétences concrètes.
            </p>

            {{-- Boutons d'action --}}
            <div class="flex flex-wrap items-center gap-4 pt-4">
                <a href="#formations"
                    class="inline-flex items-center px-8 py-4 text-base font-bold text-white bg-orange-600 hover:bg-orange-700 rounded-sm shadow-lg shadow-orange-600/20 transition-all duration-200 hover:-translate-y-0.5">
                    Découvrez nos formations
                </a>
            </div>

        </div>
    </div>
</section>

{{-- Section À propos --}}
<section class="max-w-screen-2xl mx-auto px-4 lg:px-12 my-24 lg:my-32">
    <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
        <div class="lg:w-1/2 flex flex-col gap-6">
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold text-black tracking-wide uppercase w-fit bg-slate-100">
                À propos de nous
            </span>

            <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-primary tracking-tight">
                Qui sommes-nous ?
            </h2>

            <p class="text-lg text-black leading-relaxed font-sans">
                Apex est un centre de formation situé à Akpakpa. Nous offrons des formations 100% pratiques dans les métiers d'avenir avec des stages garantis à la fin de votre formation.<br> Nous vous proposons des coûts bas par rapport au marché ainsi que des encadreurs professionnels ayant l'expérience du terrain.
            </p>

            <div class="pt-2">
                <a href="#about" class="inline-flex items-center gap-2 font-bold text-primary hover:text-orange-600 transition-colors">
                    En savoir plus
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Bloc Carrousel Stylisé (Alpine.js corrigé) --}}
        <div class="lg:w-1/2 w-full"
            x-data="{ 
                 activeSlide: 0, 
                 slides: [
                     '{{ asset('images/carrousel1.jpg') }}',
                     '{{ asset('images/carrousel2.jpg') }}',
                     '{{ asset('images/carrousel3.jpg') }}'
                 ],
                 init() {
                     setInterval(() => {
                         this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                     }, 4000);
                 }
             }">

            <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-slate-900/10 border border-slate-100 h-[380px] sm:h-[420px] bg-slate-100">

                {{-- Boucle des images avec transition douce --}}
                <template x-for="(slide, index) in slides" :key="index">
                    <div x-show="activeSlide === index"
                        x-transition:enter="transition ease-out duration-700"
                        x-transition:enter-start="opacity-0 scale-105"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-700"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute inset-0 w-full h-full">
                        <img :src="slide" alt="Illustration APEX" class="w-full h-full object-cover">
                    </div>
                </template>

                {{-- Indicateurs (Points de pagination subtils en bas) --}}
                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-10 flex items-center gap-2 bg-slate-950/30 backdrop-blur-md px-3.5 py-2 rounded-full">
                    <template x-for="(_, index) in slides" :key="index">
                        <button @click="activeSlide = index"
                            :class="activeSlide === index ? 'w-6 bg-primary' : 'w-2 bg-white/60 hover:bg-white'"
                            class="h-2 rounded-full transition-all duration-300"
                            :aria-label="'Aller à la diapositive ' + (index + 1)"></button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Formations : En-tête centré & Cartes uniformes -->
<div class="bg-slate-50 py-24">
    <section id="formations" class="max-w-screen-2xl mx-auto px-4 lg:px-12">

        <div class="flex flex-col items-center text-center max-w-3xl mx-auto mb-16 gap-4">
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-primary/10 text-black tracking-wide uppercase">
                Nos formations
            </span>
            <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-900 tracking-tight leading-tight">
                Développez vos compétences, <span class="text-primary">préparez votre avenir.</span>
            </h2>

            <p class="text-lg text-slate-600 leading-relaxed font-normal">
                Découvrez nos programmes de formation et choisissez
                celle qui correspond à vos objectifs professionnels.
            </p>
        </div>

        {{-- Grille des cartes --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse ($trainings as $training)

           <x-training-card :training="$training" />

            @empty

            <div class="col-span-full rounded-3xl border border-dashed border-slate-200 bg-white px-6 py-20 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50 text-slate-400">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                    </svg>
                </div>

                <h3 class="mt-4 text-lg font-extrabold text-slate-900">
                    Aucune formation disponible
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500 leading-relaxed">
                    Aucune formation n'est actuellement enregistrée. Revenez prochainement pour découvrir nos programmes.
                </p>
            </div>
            @endforelse
        </div>

        @if ($trainings->count() > 0)
        <div class="mt-16 text-center">
            <a href="{{ route('formations.index') }}"
                class="inline-flex items-center gap-2 lg:text-2xl text-xl font-bold text-slate-900 transition hover:text-secondary">
                Découvrir toutes les formations
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        @endif
    </section>
</div>

@endsection