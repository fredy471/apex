@extends('layouts.guest')
@section('content')

<!-- 1. ÉLÉMENT CRÉATIF INTRODUCTIF : MANIFESTE & STATS DYNAMIQUES -->
<section class="py-20 bg-background relative overflow-hidden">
    <!-- Formes décoratives d'arrière-plan -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- En-tête du Manifeste -->
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <div class="inline-flex items-center space-x-2 text-primary font-semibold text-sm uppercase tracking-wider bg-primary/10 px-4 py-1.5 rounded-full">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <span>Notre Manifeste</span>
            </div>
            <h1 class="text-4xl sm:text-5xl font-display font-bold text-foreground tracking-tight leading-tight">
                Bâtir l'excellence numérique <span class="text-primary">sans compromis.</span>
            </h1>
            <p class="text-muted text-lg leading-relaxed">
                Chez Apex, nous croyons que le talent est universel, mais que les opportunités ne le sont pas. Notre mission est de combler cet écart en offrant une formation d'élite, accessible et résolument ancrée dans les réalités du marché professionnel.
            </p>
        </div>

        <!-- Bandeau des Chiffres Clés Dynamiques (Alpine.js) -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 bg-surface p-8 rounded-3xl border border-slate-200/80 shadow-sm"
            x-data="{
                 stats: [
                     { label: 'Pratique & Projet', target: 100, suffix: '%', current: 0, color: 'text-primary' },
                     { label: 'Apprenants formés', target: 500, suffix: '+', current: 0, color: 'text-secondary' },
                     { label: 'Taux d\'insertion', target: 85, suffix: '%', current: 0, color: 'text-primary' },
                     { label: 'Experts partenaires', target: 15, suffix: '+', current: 0, color: 'text-secondary' }
                 ],
                 init() {
                     this.stats.forEach(stat => {
                         let startTime = null;
                         let duration = 2000; // Durée de l'animation en millisecondes (2s)
                         const step = (timestamp) => {
                             if (!startTime) startTime = timestamp;
                             let progress = Math.min((timestamp - startTime) / duration, 1);
                             // Effet d'accélération progressive (easeOut)
                             let easeProgress = progress * (2 - progress);
                             stat.current = Math.floor(easeProgress * stat.target);
                             
                             if (progress < 1) {
                                 window.requestAnimationFrame(step);
                             } else {
                                 stat.current = stat.target;
                             }
                         };
                         window.requestAnimationFrame(step);
                     });
                 }
             }">

            <template x-for="(stat, index) in stats" :key="index">
                <div class="text-center p-4" :class="index > 0 ? 'border-l border-slate-100' : ''">
                    <div class="text-3xl sm:text-4xl font-display font-bold mb-1" :class="stat.color">
                        <span x-text="stat.current"></span><span x-text="stat.suffix"></span>
                    </div>
                    <p class="text-muted text-sm font-sans" x-text="stat.label"></p>
                </div>
            </template>
        </div>
    </div>
</section>


<!-- SECTION 1 : TEXTE + PHOTO  -->
<section class="py-24 bg-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <!-- Texte à gauche -->
            <div class="lg:col-span-6 space-y-6">
                <h2 class="text-3xl sm:text-4xl font-display font-bold text-foreground tracking-tight mt-2 leading-tight">
                    Né à Akpakpa, tourné vers l'international.
                </h2>
                <p class="text-muted text-base sm:text-lg leading-relaxed">
                    Fondé au cœur d'Akpakpa, Apex est né d'un constat simple : les méthodes d'apprentissage traditionnelles ne répondent plus aux attentes fulgurantes de l'écosystème tech et digital.
                </p>
                <p class="text-muted text-base sm:text-lg leading-relaxed">
                    Nous avons conçu un centre de formation à taille humaine, où chaque étudiant bénéficie d'un suivi rigoureux, de infrastructures modernes et d'un environnement propice à l'émulation collective.
                </p>
            </div>

            <!-- Photo à droite -->
            <div class="lg:col-span-6">
                <div class="relative">
                    <div class="absolute -inset-2 bg-gradient-to-r from-primary to-secondary rounded-3xl blur-lg opacity-20"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-xl border border-slate-200/80 aspect-video lg:aspect-4/3 bg-slate-100">
                        <img src="{{ asset('images/about1.jpg') }}"
                            alt="Espace de formation Apex"
                            class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- SECTION 2 : PHOTO + TEXTE (Notre Pédagogie) -->
<section class="py-24 bg-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <!-- Photo à gauche -->
            <div class="lg:col-span-6 order-2 lg:order-1">
                <div class="relative">
                    <div class="absolute -inset-2 bg-gradient-to-r from-secondary to-primary rounded-3xl blur-lg opacity-20"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-xl border border-slate-200/80 aspect-video lg:aspect-4/3 bg-slate-100">
                        <img src="{{ asset('images/formations/developpement_web.jpg') }}"
                            alt="Pédagogie active et projets concrets"
                            class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Texte à droite -->
            <div class="lg:col-span-6 order-1 lg:order-2 space-y-6">
                <h2 class="text-3xl sm:text-4xl font-display font-bold text-foreground tracking-tight leading-tight">
                    Apprendre en faisant, propulsé par la pratique.
                </h2>
                <p class="text-muted text-base sm:text-lg leading-relaxed">
                    Chez nous, pas de cours magistraux interminables et déconnectés du terrain. Dès le premier jour, vous plongez dans le code, la conception de projets SaaS ou l'analyse de données réelles.
                </p>
                <ul class="space-y-3 text-muted">
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Création d'applications portfolio prêtes pour la production</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Revues de code et corrections personnalisées par des experts</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Immersion dans les standards du milieu professionnel</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!--  SECTION 3 : TEXTE + PHOTO (Notre Vision) -->
<section class="py-24 bg-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <!-- Texte à gauche -->
            <div class="lg:col-span-6 space-y-6">
                <h2 class="text-3xl sm:text-4xl font-display font-bold text-foreground leading-tight tracking-tight">
                    Façonner les leaders du numérique de demain.
                </h2>
                <p class="text-muted text-base sm:text-lg leading-relaxed">
                    Notre ambition ne s'arrête pas à la fin d'une session de formation. Nous tissons un réseau solide d'entreprises partenaires prêtes à accueillir nos meilleurs talents en stage ou en CDI.
                </p>
                <p class="text-muted text-base sm:text-lg leading-relaxed">
                    En combinant flexibilité financière (paiements échelonnés), accompagnement sur-mesure et exigences de pointe, Apex s'impose comme le partenaire incontournable de votre réussite professionnelle.
                </p>
            </div>

            <!-- Photo à droite -->
            <div class="lg:col-span-6">
                <div class="relative">
                    <div class="absolute -inset-2 bg-gradient-to-r from-primary to-secondary rounded-3xl blur-lg opacity-20"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-xl border border-slate-200/80 aspect-video lg:aspect-4/3 bg-slate-100">
                        <img src="{{asset('images/formations/digital_marketing.jpg')}}"
                            alt="Vision et avenir professionnel chez Apex"
                            class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection