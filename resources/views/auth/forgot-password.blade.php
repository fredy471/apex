@extends('layouts.guest')

@section('content')
<div class="flex min-h-[calc(100vh-96px)] items-center justify-center bg-slate-50 px-4 py-10 sm:px-6 lg:px-8">
    <div class="w-full max-w-md rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm sm:p-10">
        <div class="mb-7 text-center">
            <div class="mb-5 flex justify-center">
                <x-application-logo theme="dark" />
            </div>

            <span class="inline-flex items-center rounded-full bg-[#4662bf]/10 px-3 py-1 text-xs font-semibold text-[#4662bf]">
                Récupération de compte
            </span>

            <h1 class="font-display mt-3 text-2xl font-bold tracking-tight text-slate-900">
                Mot de passe oublié ?
            </h1>
            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                Saisissez l’adresse e-mail associée à votre compte. Nous vous enverrons un lien pour réinitialiser votre mot de passe.
            </p>
        </div>

        @if (session('status'))
        <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" value="Adresse e-mail" class="text-xs font-semibold uppercase tracking-wide text-slate-600" />
                <x-text-input
                    id="email"
                    class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#4662bf] focus:ring-[#4662bf]"
                    type="email"
                    name="email"
                    :value="old('email')"
                    placeholder="nom@exemple.com"
                    required
                    autofocus
                    autocomplete="email" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <x-primary-button class="w-full justify-center rounded-xl bg-[#4662bf] py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#3b53a3] focus:outline-none focus:ring-2 focus:ring-[#4662bf]/40 focus:ring-offset-2">
                Envoyer le lien de réinitialisation
            </x-primary-button>
        </form>

        <div class="mt-6 border-t border-slate-100 pt-5 text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#4662bf] transition-colors hover:text-[#3b53a3]">
                <span>&larr;</span>
                <span>Retour à la connexion</span>
            </a>
        </div>
    </div>
</div>
@endsection