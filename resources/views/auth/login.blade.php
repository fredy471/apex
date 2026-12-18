@extends('layouts.guest')
@section('content')

<div class="min-h-[calc(100vh-96px)] flex items-center justify-center bg-slate-50 py-10 px-4 sm:px-6 lg:px-8">

    <!-- Carte principale 2 colonnes -->
    <div class="max-w-5xl w-full bg-white rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-100 overflow-hidden flex flex-col md:flex-row items-stretch">

        <div class="hidden md:flex md:w-1/2 bg-primary p-8 sm:p-12 text-white flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-24 -left-24 w-72 h-72 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-secondary/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 space-y-4">
                <div class="inline-flex items-center space-x-2 bg-white/10 text-white text-xs font-semibold px-3.5 py-1.5 rounded-full border border-white/20">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    <span>Portail Officiel Apex</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-display font-bold tracking-tight">
                    Propulsez votre avenir avec <span class="text-secondary">Apex.</span>
                </h2>
                <p class="text-white/80 text-sm leading-relaxed font-sans">
                    Connectez-vous pour retrouver votre espace de travail, collaborer et piloter vos activités au sein de notre écosystème numérique.
                </p>
            </div>

            <div class="w-full md:w-1/2 p-8 sm:p-12 flex flex-col justify-center">
                <div class="mb-8 text-center md:text-left space-y-2">
                    <div class="flex justify-center md:justify-start mb-4">
                        <x-application-logo theme="dark" />
                    </div>
                    <p class="text-sm text-slate-600 font-sans">
                        Connectez-vous à votre espace pour accéder à vos formations.
                    </p>
                </div>

                @if (session('status'))
                <div class="mb-6 text-sm font-medium text-emerald-700 bg-emerald-50 p-4 rounded-xl border border-emerald-200">
                    {{ session('status') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf


                    <!-- Champ Email via le composant form-input -->
                    <x-input
                        name="email"
                        label="Adresse email"
                        type="email"
                        placeholder="votre@email.com"
                        required
                        autocomplete="email" />

                    <!-- Champ Mot de passe -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                                Mot de passe
                            </label>
                            @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-primary hover:text-secondary transition-colors">
                                Mot de passe oublié ?
                            </a>
                            @endif
                        </div>
                        <x-input
                            name="password"
                            label=""
                            type="password"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                            class="mt-0" />
                    </div>

                    <div class="hidden" aria-hidden="true">
                        <label for="website">Ne pas remplir ce champ</label>

                        <input
                            type="text"
                            name="website"
                            id="website"
                            tabindex="-1"
                            autocomplete="off">
                    </div>

                    <!-- Case à cocher : Se souvenir de moi -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="flex items-center gap-2.5 cursor-pointer">
                            <input id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary/20 cursor-pointer">
                            <span class="text-sm text-slate-600 select-none">Se souvenir de moi</span>
                        </label>
                    </div>
                    <div class="pt-2">
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center py-4 px-6 rounded-xl font-display font-bold text-white bg-primary hover:bg-primary/90 shadow-lg shadow-primary/25 transition-all duration-300 transform hover:-translate-y-0.5 cursor-pointer">
                            Se connecter
                        </button>
                    </div>

                    <div class="text-center pt-3">
                        <p class="text-sm text-slate-600">
                            Pas encore de compte ?
                            <a href="{{ route('formations.index') }}" class="font-semibold text-primary hover:text-secondary transition-colors">
                                S'inscrire à une formation
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <!-- Illustration unDraw -->
            <div class="relative z-10 py-8 flex items-center justify-center">
                <img src="{{ asset('images/illustrations/undraw_login_weas.svg') }}"
                    alt="Connexion Apex"
                    class="w-full max-w-xs sm:max-w-sm h-auto drop-shadow-md">
            </div>
            <div class="relative z-10 text-xs text-white/60 text-center md:text-left">
                © {{ date('Y') }} APEX Platform. Tous droits réservés.
            </div>
        </div>
    </div>
</div>
@endsection