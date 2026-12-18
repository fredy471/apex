@extends('layouts.guest')

@section('content')
<section class="max-w-screen-2xl mx-auto px-4 lg:px-12 my-24 lg:my-32">

    <div class="max-w-2xl mx-auto text-center mb-16 lg:mb-20">
        <h1 class="text-2xl sm:text-3xl lg:text-[34px] text-slate-900 font-display font-extrabold leading-snug tracking-tight">
            Une question sur nos formations ? Écrivez-nous, nous vous répondrons rapidement.
        </h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start max-w-6xl mx-auto">

        {{-- Colonne Gauche : coordonnées --}}
        <div class="lg:col-span-5 bg-white p-8 sm:p-10 rounded-3xl border border-slate-100 shadow-sm space-y-8">
            <div>
                <h3 class="text-xl font-extrabold text-primary tracking-tight">Nos adresses</h3>
                <p class="text-slate-500 text-sm mt-2 leading-relaxed">
                    Retrouvez nos équipes directement sur notre campus à Akpakpa ou contactez-nous via nos canaux officiels.
                </p>
            </div>

            <div class="space-y-6 pt-2">
                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Localisation</span>
                    <p class="text-slate-800 font-semibold text-sm flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-primary"></i> Akpakpa, Cotonou, Bénin
                    </p>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Téléphone / WhatsApp</span>
                    <a href="https://wa.me/2290153540323" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 text-slate-800 font-semibold text-sm hover:text-primary transition-colors">
                        <i class="fa-brands fa-whatsapp text-primary"></i>
                        <span>+229 01 53 54 03 23</span>
                    </a>
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Email direct</span>
                    <a href="mailto:fredyaurel16@gmail.com"
                        class="inline-flex items-center gap-2 text-slate-800 font-semibold text-sm hover:text-primary transition-colors">
                        <i class="fa-solid fa-envelope text-primary"></i>
                        <span>apexformation@gmail.com</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Colonne Droite : formulaire --}}
        <div class="lg:col-span-7">

            @if (session('success'))
            <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-sm font-medium flex items-center gap-3 shadow-sm" role="status">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Honeypot anti-spam : champ invisible, un vrai visiteur ne le remplit jamais --}}
                <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <x-input name="name" label="Nom complet" placeholder="Jean Dupont" required />
                    <x-input name="email" type="email" label="Adresse email" placeholder="jean@example.com" required />
                    <x-input name="number" type="tel" label="Téléphone" placeholder="0153540323" maxlength="10" required />
                </div>

                <x-input name="object" label="Sujet" placeholder="Objet de votre message" required />

                <x-textarea name="message" label="Message" placeholder="Votre message..." required />

                <div class="pt-4 flex justify-center">
                    <button type="submit" class="w-full sm:w-2/3 py-4 px-8 rounded-2xl font-bold text-white bg-primary hover:bg-primary/90 shadow-lg shadow-primary/25 transition-all duration-200 hover:-translate-y-0.5 text-sm tracking-wide">
                        Envoyer le message
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>
@endsection