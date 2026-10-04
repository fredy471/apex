@extends('layouts.guest')
@section('content')
<!-- Session Status -->
<x-auth-session-status class="mb-4" :status="session('status')" />


<div class="min-h-[calc(100vh-96px)] flex items-center justify-center bg-slate-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 sm:p-10 rounded-3xl shadow-xl shadow-slate-900/5 border border-slate-100">
        <div class="text-center flex flex-col items-center gap-3">
            <x-application-logo/>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Bon retour parmi nous
            </h2>
            <p class="text-sm text-slate-600">
                Connectez-vous à votre espace pour accéder à vos formations.
            </p>
        </div>

        @if (session('status'))
        <div class="text-sm font-medium text-emerald-600 bg-emerald-50 p-4 rounded-xl border border-emerald-200">
            {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Adresse email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                        class="w-full px-4 py-3.5 rounded-xl border border-slate-200 text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm @error('email') border-red-500 @enderror"
                        placeholder="votre@email.com">
                    @error('email')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-semibold text-slate-700">Mot de passe</label>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-primary hover:text-orange-600 transition-colors">
                            Mot de passe oublié ?
                        </a>
                        @endif
                    </div>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="w-full px-4 py-3.5 rounded-xl border border-slate-200 text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm @error('password') border-red-500 @enderror"
                        placeholder="••••••••">
                    @error('password')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="flex items-center gap-2.5 cursor-pointer">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary/20">
                    <span class="text-sm text-slate-600 select-none">Se souvenir de moi</span>
                </label>
            </div>

            <div>
                <button type="submit"
                    class="w-full inline-flex items-center justify-center py-4 px-6 rounded-xl font-bold text-white bg-primary hover:bg-primary/90 shadow-lg shadow-primary/20 transition-all duration-200 hover:-translate-y-0.5">
                    Se connecter
                </button>
            </div>

            <div class="text-center pt-2">
                <p class="text-sm text-slate-600">
                    Pas encore de compte ?
                    <a href="{{ route('public.formations') }}" class="font-bold text-primary hover:text-orange-600 transition-colors">
                        S'inscire à une formation
                    </a>
                </p>
            </div>
        </form>

    </div>
</div>

@endsection('content')