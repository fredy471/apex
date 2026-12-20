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
                <a href="{{route('formations.index')}}"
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
                <a href="{{route('public.about')}}" class="inline-flex items-center gap-2 font-bold text-primary hover:text-orange-600 transition-colors">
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
            <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-slate-900 tracking-tight leading-tight" data-aos="fade-up">
                Développez vos compétences, <span class="text-primary">préparez votre avenir.</span>
            </h2>

            <p class="text-lg text-slate-600 leading-relaxed font-normal" data-aos="fade-up" data-aos-delay="500">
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
        <div class="mt-16 text-center" data-aos="fade-up">
            <a href="{{ route('formations.index') }}"
                class="inline-flex items-center gap-2 lg:text-2xl text-xl font-bold text-slate-900 transition hover:text-secondary">
                Découvrir toutes les formations
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        @endif
    </section>
</div>

<section class="py-24 bg-background overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 space-y-6">
                <div class="inline-flex items-center space-x-2 text-primary font-semibold text-sm uppercase tracking-wider">
                    <span class="w-6 h-0.5 bg-primary"></span>
                    <span>Pourquoi Apex ?</span>
                </div>
                <h2 class="text-4xl sm:text-5xl font-display font-bold text-foreground tracking-tight leading-tight">
                    Plus qu'une formation, un <span class="text-primary">véritable tremplin.</span>
                </h2>
                <p class="text-muted text-lg leading-relaxed">
                    À APEX, nous ne formons pas seulement des apprenants, nous préparons des professionnels prêts à s'imposer sur le marché du travail grâce à un accompagnement total.
                </p>
                <div class="pt-4">
                    <a href="#formations" class="inline-flex items-center space-x-3 bg-secondary hover:bg-secondary/90 text-white font-medium px-8 py-4 rounded-full transition duration-300 group">
                        <span>Découvrir nos formations</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Atout 1 : Formateurs qualifiés -->
                <div class="bg-surface p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-display font-semibold text-foreground mb-2">Formateurs qualifiés</h3>
                    <p class="text-muted text-sm leading-relaxed">Des experts passionnés du numérique qui partagent leur expérience réelle et vous guident au quotidien.</p>
                </div>

                <!-- Atout 2 : Paiements échelonnés -->
                <div class="bg-surface p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition group" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-display font-semibold text-foreground mb-2">Paiements échelonnés</h3>
                    <p class="text-muted text-sm leading-relaxed">Une flexibilité financière pensée pour vous permettre de vous former sereinement à votre rythme.</p>
                </div>
                <!-- Atout 3 : Un avenir mieux préparé -->
                <div class="bg-surface p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition group" data-aos="fade-up" data-aos-delay="700">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-display font-semibold text-foreground mb-2">Avenir professionnel</h3>
                    <p class="text-muted text-sm leading-relaxed">Des compétences directement recherchées par les entreprises partenaires pour booster votre employabilité.</p>
                </div>

                <!-- Atout 4 : La pratique avant tout -->
                <div class="bg-surface p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition group" data-aos="fade-up" data-aos-delay="900">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-display font-semibold text-foreground mb-2">La pratique avant tout</h3>
                    <p class="text-muted text-sm leading-relaxed">Des projets concrets inspirés du terrain pour apprendre en faisant et coder des applications utiles.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section : Témoignages Interactif (Alpine.js) -->
<section class="py-24 bg-surface border-t border-slate-200/60"
    x-data="{ 
             activeSlide: 0, 
             slides: [
                 {
                     quote: 'Grâce à APEX, j\'ai pu acquérir des compétences pratiques en développement web. Les projets concrets m\'ont vraiment aidé à me sentir prêt pour le marché du travail. Aujourd\'hui, je suis en stage dans une entreprise partenaire.',
                     author: 'Moussa A.',
                     role: 'Ancien apprenant • Développement web',
                     rating: 5
                 },
                 {
                     quote: 'Les formateurs sont très disponibles et à l\'écoute. J\'ai beaucoup appris, surtout sur le côté pratique. Apex m\'a donné la confiance et les bases nécessaires pour continuer mon parcours en toute sérénité.',
                     author: 'Aminata S.',
                     role: 'Ancienne apprenante • Marketing digital',
                     rating: 5
                 },
                 {
                     quote: 'Une excellente expérience qui m\'a permis de développer mes compétences et de mieux comprendre le monde du numérique. Merci à toute l\'équipe APEX !',
                     author: 'Fatou D.',
                     role: 'Ancienne apprenante • Design graphique',
                     rating: 5
                 },
                 {
                     quote: 'Le suivi et la pédagogie sont irréprochables. Les sessions en direct et les exercices m\'ont permis de décrocher mon premier poste rapidement.',
                     author: 'Kévin M.',
                     role: 'Ancien apprenant • Développement web',
                     rating: 5
                 }
             ],
             next() {
                 this.activeSlide = (this.activeSlide + 1) % this.slides.length;
             },
             prev() {
                 this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
             }
         }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- En-tête -->
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <div class="inline-flex items-center space-x-2 bg-primary/10 font-semibold text-sm text-black uppercase tracking-wider px-3.5 py-1.5 rounded-full">
                <span>Témoignages</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-display font-bold text-primary tracking-tight">
                Leurs parcours parlent d'eux-mêmes.
            </h2>
            <p class="text-muted text-lg">
                Découvrez les témoignages de nos apprenants, qui ont transformé leur avenir grâce à APEX.
            </p>
        </div>

        <!-- Affichage Responsive : Grille sur Desktop (3 éléments) ou Carrousel glissant/dynamique -->
        <!-- Pour un rendu interactif fluide, on affiche un carrousel centré ou une vue multi-cartes dynamique -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <template x-for="(slide, index) in slides" :key="index">
                <!-- On peut afficher un sous-ensemble ou faire défiler -->
                <div class="bg-background p-8 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col justify-between relative group hover:shadow-md transition duration-300"
                    x-show="index >= activeSlide && index < activeSlide + 3"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform translate-y-4"
                    x-transition:enter-end="opacity-100 transform translate-y-0">
                    <div>
                        <div class="text-secondary text-4xl font-serif font-bold mb-4">“</div>
                        <p class="text-foreground/80 leading-relaxed text-sm mb-6" x-text="slide.quote"></p>
                    </div>
                    <div class="pt-6 border-t border-slate-200/60 flex items-center justify-between">
                        <div>
                            <h4 class="font-display font-bold text-foreground text-base" x-text="slide.author"></h4>
                            <p class="text-muted text-xs" x-text="slide.role"></p>
                        </div>
                        <div class="flex text-amber-500 text-sm space-x-0.5">
                            ★★★★★
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Contrôles du Carrousel (Flèches et Indicateurs) -->
        <div class="flex items-center justify-center space-x-4">
            <!-- Bouton Précédent -->
            <button @click="prev()"
                class="w-10 h-10 rounded-full border border-slate-200 bg-surface flex items-center justify-center text-foreground hover:bg-primary hover:text-white hover:border-primary transition shadow-sm cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>

            <!-- Indicateurs de position (Dots) -->
            <div class="flex space-x-2 items-center">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="activeSlide = index"
                        class="transition-all duration-300 rounded-full"
                        :class="activeSlide === index ? 'w-6 h-2.5 bg-primary' : 'w-2.5 h-2.5 bg-slate-300 hover:bg-slate-400'">
                    </button>
                </template>
            </div>

            <!-- Bouton Suivant -->
            <button @click="next()"
                class="w-10 h-10 rounded-full border border-slate-200 bg-surface flex items-center justify-center text-foreground hover:bg-primary hover:text-white hover:border-primary transition shadow-sm cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>
    </div>
</section>

<!-- Section : Call-to-Action (CTA) Ultra-Créatif & Immersif -->
<section class="py-24 bg-surface relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-primary/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-secondary/10 rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="bg-gradient-to-br from-slate-900 via-primary to-[#2a439e] rounded-3xl p-10 sm:p-16 shadow-2xl border border-white/10 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#ffffff_1px,transparent_1px)] bg-size:[16px_16px] pointer-events-none"></div>
            <div class="max-w-3xl mx-auto space-y-8 relative z-10">
                <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-md text-white px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider border border-white/20 shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    <span>Inscriptions ouvertes pour la prochaine cohorte</span>
                </div>

                <h2 class="text-3xl sm:text-5xl font-display font-bold text-white tracking-tight leading-tight">
                    Votre carrière numérique commence ici. <span class="text-secondary">Passez à l'action.</span>
                </h2>

                <p class="text-slate-300 text-lg sm:text-xl font-sans max-w-2xl mx-auto leading-relaxed">
                    Rejoignez la communauté Apex, bénéficiez d'un accompagnement sur-mesure par des experts et maîtrisez les compétences les plus recherchées du marché.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                    <a href="{{route('formations.index')}}" class="w-full sm:w-auto inline-flex items-center justify-center space-x-3 bg-secondary hover:bg-secondary/90 text-white font-display font-semibold sm:px-8 sm:py-4  px-6 py-4 rounded-full transition-all duration-300 transform hover:-translate-y-0.5">
                        <span>S'inscrire à une session</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                    <a href="#contact" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 bg-white/10 hover:bg-white/20 text-white font-display font-semibold px-8 py-4 rounded-full backdrop-blur-md border border-white/20 transition-all duration-300">
                        <span>Nous contacter</span>
                    </a>
                </div>

                <div class="pt-8 flex flex-wrap items-center justify-center gap-6 text-xs text-slate-300 border-t border-white/10">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Certificat de réussite reconnu</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Stages garantis partenaires</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Paiement échelonné disponible</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection