@extends('layouts.guest')

@section('content')
    <div class="min-h-[calc(100vh-96px)] flex items-center justify-center bg-slate-50 py-10 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-lg rounded-3xl border border-slate-100 bg-white p-8 shadow-xl shadow-slate-900/5 sm:p-12">
            <div class="mb-8 text-center">
                <div class="mb-5 flex justify-center">
                    <x-application-logo theme="dark" />
                </div>
                <h1 class="font-display text-2xl font-bold tracking-tight text-primary">
                    Choisir un nouveau mot de passe
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Choisissez un mot de passe sécurisé pour retrouver l’accès à votre compte.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <x-input-label for="email" value="Adresse e-mail" />
                    <x-text-input
                        id="email"
                        class="mt-1 block w-full"
                        type="email"
                        name="email"
                        :value="old('email', $request->email)"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Nouveau mot de passe" />
                    <x-text-input
                        id="password"
                        class="mt-1 block w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
                    <x-text-input
                        id="password_confirmation"
                        class="mt-1 block w-full"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <x-primary-button class="w-full justify-center">
                    Réinitialiser le mot de passe
                </x-primary-button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-primary transition-colors hover:text-secondary">
                    Demander un nouveau lien
                </a>
            </div>
        </div>
    </div>
@endsection
