@extends('layouts.guest')

@section('content')
<div class="w-full min-h-screen flex items-center justify-center px-4 py-10">
    <div class="max-w-5xl w-full flex flex-col-reverse md:flex-row items-center justify-center gap-10 md:gap-16">

        <!-- Colonne Texte -->
        <div class="w-full md:w-1/2 text-center md:text-left">
            <h1 class="text-7xl sm:text-8xl font-black text-slate-200 font-display">404</h1>
            <h2 class="text-2xl sm:text-3xl font-bold text-foreground mt-2 font-display">Page introuvable</h2>
            <p class="text-muted mt-4 text-base sm:text-lg leading-relaxed">
                Oups ! La page que vous cherchez n'existe pas, a été déplacée ou vous n'avez pas l'autorisation d'y accéder.
            </p>
            <div class="mt-8 flex justify-center md:justify-start">
                <a href="{{ route('public.home') }}" class="inline-flex items-center justify-center px-6 py-3 bg-primary hover:bg-primary/90 text-white font-medium rounded-full shadow-md shadow-primary/20 transition duration-300">
                    Retour à l'accueil
                </a>
            </div>
        </div>

        <!-- Colonne Illustration -->
        <div class="w-full md:w-1/2 flex justify-center">
            <img src="{{ asset('images/illustrations/undraw_page-not-found_6wni.svg') }}"
                alt="Page introuvable"
                class="w-full max-w-md h-auto">
        </div>

    </div>
</div>
@endsection