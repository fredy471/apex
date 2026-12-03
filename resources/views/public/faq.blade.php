@extends('layouts.guest')

@section('content')
<div class="bg-[#F8FAFC] min-h-screen py-12"
    x-data="{ 
         search: '', 
         selectedCategory: 'all',
         faqs: [
             {
                 question: 'Quelles formations sont proposées par Apex ?',
                 answer: 'Apex propose des formations pratiques en développement web, marketing digital et design graphique, conçues pour répondre aux besoins concrets du marché du travail.',
                 category: 'formations'
             },
             {
                 question: 'Comment s\'inscrire à une formation ?',
                 answer: 'Vous pouvez vous inscrire directement en ligne depuis la page de la formation de votre choix en remplissant le formulaire d\'admission en quelques clics.',
                 category: 'inscriptions'
             },
             {
                 question: 'Quelles sont les conditions d\'admission ?',
                 answer: 'L\'admission se fait sur étude de dossier et de motivation. Aucun diplôme technique spécifique n\'est exigé pour nos programmes d\'initiation, seule la motivation compte.',
                 category: 'inscriptions'
             },
             {
                 question: 'Comment connaître les dates des prochaines sessions ?',
                 answer: 'Les dates des prochaines rentrées et cohorte sont affichées en temps réel sur les cartes de chaque formation ainsi que sur notre page d\'accueil.',
                 category: 'sessions'
             },
             {
                 question: 'Comment savoir si ma demande d\'inscription a été acceptée ?',
                 answer: 'Notre équipe administrative examine votre dossier et vous contacte par email sous 48 heures pour valider votre inscription.',
                 category: 'inscriptions'
             },
             {
                 question: 'Puis-je m\'inscrire à une session déjà complète ?',
                 answer: 'Si une session est complète, vous ne pouvez plus vous inscrire mais les prochaines sessions déjà prograammée sont affichées pour vous permetttre de vous isncrire tot.',
                 category: 'sessions'
             },
             {
                 question: 'Comment contacter l\'administration pour obtenir de l\'aide ?',
                 answer: 'Vous pouvez joindre notre équipe directement via le formulaire de contact en bas de page ou par email à l\'adresse apexformation@gmail.com.',
                 category: 'generalites'
             },
             {
                 question: 'Proposez-vous des facilités de paiement ?',
                 answer: 'Oui, Apex offre la possibilité d\'effectuer des paiements échelonnés pour vous permettre de vous former sereinement à votre rythme.',
                 category: 'paiement'
             }
         ],
         get filteredFaqs() {
             return this.faqs.filter(faq => {
                 const matchesCategory = this.selectedCategory === 'all' || faq.category === this.selectedCategory;
                 const matchesSearch = this.search === '' || 
                     faq.question.toLowerCase().includes(this.search.toLowerCase()) || 
                     faq.answer.toLowerCase().includes(this.search.toLowerCase());
                 return matchesCategory && matchesSearch;
             });
         }
     }">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

        <!-- B. Bannière d'introduction -->
        <div class="space-y-4">
            <!-- Fil d'Ariane -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 font-sans">
                <a href="{{ url('/') }}" class="hover:text-[#172554] transition">Accueil</a>
                <span class="text-slate-300">/</span>
                <span class="text-[#F97316] font-medium">FAQ</span>
            </nav>

            <div class="border-l-4 border-[#F97316] pl-4">
                <h1 class="text-3xl sm:text-4xl font-display font-bold text-[#172554] tracking-tight">
                    Des réponses à vos questions
                </h1>
                <p class="text-slate-600 mt-2 text-base sm:text-lg font-sans max-w-2xl leading-relaxed">
                    Retrouvez ici les informations essentielles sur nos formations, les inscriptions et le déroulement de votre parcours chez Apex.
                </p>
            </div>
        </div>

        <!-- C. Barre de recherche -->
        <div class="relative max-w-xl">
            <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </span>
            <input type="text"
                x-model="search"
                placeholder="Rechercher une question…"
                class="w-full pl-11 pr-4 py-3.5 bg-white border border-slate-200 rounded-2xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#172554] focus:ring-1 focus:ring-[#172554] shadow-sm transition text-sm">
        </div>

        <!-- D. Navigation par catégories (Onglets) -->
        <div class="flex flex-wrap gap-2 border-b border-slate-200/60 pb-4">
            <button @click="selectedCategory = 'all'"
                :class="selectedCategory === 'all' ? 'bg-[#172554] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition cursor-pointer">
                Toutes les questions
            </button>
            <button @click="selectedCategory = 'generalites'"
                :class="selectedCategory === 'generalites' ? 'bg-[#172554] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition cursor-pointer">
                Généralités
            </button>
            <button @click="selectedCategory = 'formations'"
                :class="selectedCategory === 'formations' ? 'bg-[#172554] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition cursor-pointer">
                Formations & programmes
            </button>
            <button @click="selectedCategory = 'inscriptions'"
                :class="selectedCategory === 'inscriptions' ? 'bg-[#172554] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition cursor-pointer">
                Inscriptions & admission
            </button>
            <button @click="selectedCategory = 'sessions'"
                :class="selectedCategory === 'sessions' ? 'bg-[#172554] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition cursor-pointer">
                Sessions & organisation
            </button>
            <button @click="selectedCategory = 'paiement'"
                :class="selectedCategory === 'paiement' ? 'bg-[#172554] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition cursor-pointer">
                Paiement & frais
            </button>
        </div>

        <!-- E. Questions fréquentes (Accordéon) -->
        <div class="space-y-4">
            <template x-if="filteredFaqs.length > 0">
                <div class="space-y-3">
                    <template x-for="(faq, index) in filteredFaqs" :key="index">
                        <div x-data="{ open: false }"
                            class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden transition">

                            <!-- Question (Ligne cliquable) -->
                            <button @click="open = !open"
                                class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 focus:outline-none cursor-pointer group">
                                <span class="font-display font-semibold text-slate-800 text-base group-hover:text-[#172554] transition" x-text="faq.question"></span>
                                <span class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 group-hover:bg-[#172554]/10 group-hover:text-[#172554] transition">
                                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </span>
                            </button>

                            <!-- Réponse -->
                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="px-6 pb-6 pt-0 text-slate-600 text-sm leading-relaxed border-t border-slate-100 mt-1">
                                <p class="pt-4" x-text="faq.answer"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <!-- État vide si aucun résultat -->
            <template x-if="filteredFaqs.length === 0">
                <div class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center space-y-3 shadow-sm">
                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-slate-800 text-lg">Aucune question trouvée</h3>
                    <p class="text-slate-500 text-sm max-w-sm mx-auto">
                        Nous n'avons pas trouvé de résultat correspondant à votre recherche. Essayez d'autres mots-clés ou contactez notre équipe.
                    </p>
                </div>
            </template>
        </div>

        <!-- F. Section d'assistance -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-8 sm:p-12 text-center space-y-6 shadow-sm mt-16">
            <div class="max-w-xl mx-auto space-y-2">
                <h3 class="font-display font-bold text-2xl text-[#172554]">
                    Vous n'avez pas trouvé votre réponse ?
                </h3>
                <p class="text-slate-600 text-sm sm:text-base">
                    Notre équipe est disponible pour vous orienter et répondre à toutes vos interrogations.
                </p>
            </div>
            <div>
                <a href="{{ route('contact.create') }}" class="inline-flex items-center justify-center space-x-2 bg-[#F97316] hover:bg-[#e06510] text-white font-display font-semibold px-8 py-3.5 rounded-full transition-all duration-300 transform hover:-translate-y-0.5">
                    <span>Nous contacter</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection