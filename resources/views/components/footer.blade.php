<!-- Footer Apex -->
<footer class="bg-slate-900 text-slate-300 font-sans border-t border-slate-800 relative overflow-hidden">

    <!-- Lueur d'arrière-plan très subtile -->
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-12">

            <!-- Colonne 1 : Marque & Présentation (Prend 2 colonnes sur grand écran) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Logo & Nom -->
                <a href="{{ url('/') }}" class="d-flex items-center space-x-6">
                    <x-application-logo theme="light"/>
                   
                </a>

                <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
                    Apex est le centre de formation de référence axé sur la pratique, conçu pour propulser votre carrière dans les métiers du numérique et du développement web.
                </p>

                <!-- Badge de localisation -->
                <div class="inline-flex items-center space-x-2 text-xs text-slate-400 bg-slate-800/80 px-3 py-1.5 rounded-full border border-slate-700/60">
                    <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Akpakpa, Cotonou</span>
                </div>
            </div>

            <!-- Colonne 2 : Navigation Rapide -->
            <div class="space-y-4">
                <h4 class="text-white font-display font-semibold text-sm uppercase tracking-wider">Navigation</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('public.home') }}" class="hover:text-white transition-colors duration-200">Accueil</a></li>
                    <li><a href="{{ route('public.about') }}" class="hover:text-white transition-colors duration-200">À propos</a></li>
                    <li><a href="{{ route('formations.index') }}" class="hover:text-white transition-colors duration-200">Nos formations</a></li>
                    <li><a href="{{ route('public.faq') }}" class="hover:text-white transition-colors duration-200">FAQ</a></li>
                    <li><a href="{{ route('contact.create') }}" class="hover:text-white transition-colors duration-200">Contact</a></li>
                </ul>
            </div>

            <!-- Colonne 3 : Programmes / Formations -->
            <div class="space-y-4">
                <h4 class="text-white font-display font-semibold text-sm uppercase tracking-wider">Formations</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{route('formations.index')}}" class="hover:text-white transition-colors duration-200">Développement Web</a></li>
                    <li><a href="{{route('formations.index')}}" class="hover:text-white transition-colors duration-200">Marketing Digital</a></li>
                    <li><a href="{{route('formations.index')}}" class="hover:text-white transition-colors duration-200">Design Graphique</a></li>
                    <li><a href="{{route('formations.index')}}" class="hover:text-white transition-colors duration-200">Gestion de Projet</a></li>
                </ul>
            </div>

            <!-- Colonne 4 : Contact Direct -->
            <div class="space-y-4">
                <h4 class="text-white font-display font-semibold text-sm uppercase tracking-wider">Contact</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li class="flex items-center space-x-3">
                        <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <a href="mailto:contactapex@gmail.com" class="hover:text-white transition-colors">apexformation@gmail.com</a>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-4 h-4 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span>+229 01 53 54 03 23</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Ligne de séparation basse -->
        <div class="mt-16 pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>© {{ date('Y') }} APEX Platform. Tous droits réservés.</p>
            <div class="flex items-center space-x-6">
                <a href="#" class="hover:text-slate-300 transition-colors">Mentions légales</a>
                <a href="#" class="hover:text-slate-300 transition-colors">Politique de confidentialité</a>
                <a href="#" class="hover:text-slate-300 transition-colors">Conditions d'utilisation</a>
            </div>
        </div>

    </div>
</footer>