@props(['training'])

@php
// Récupère la première session disponible (triée par date dans le contrôleur)
$nextSession = $training->trainingSessions->first();
@endphp

<article class="group relative flex h-full flex-col justify-between overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-primary/30">

    <div>
        {{-- Bannière image avec badge flottant --}}
        <div class="relative h-48 w-full overflow-hidden bg-slate-100">
            @if($training->image)
            <img src="{{ asset('formations/' . $training->image) }}"
                alt="{{ $training->title }}"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
            @else
            <div class="flex h-full w-full items-center justify-center bg-primary/5 text-primary">
                <svg class="h-10 w-10 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                </svg>
            </div>
            @endif
        </div>

        {{-- Titre & Description --}}
        <div class="p-6 pb-4">
            <h3 class="text-lg font-extrabold leading-snug text-slate-900 transition-colors group-hover:text-primary line-clamp-1">
                {{ $training->title }}
            </h3>

            <p class="mt-2 text-xs leading-relaxed text-slate-500 line-clamp-2">
                {{ $training->description }}
            </p>
        </div>
    </div>

    <div class="px-6 pb-6 flex flex-col justify-between">
        {{-- Bloc Métadonnées (2 colonnes : Prochaine session & Places)[cite: 1] --}}
        <div class="grid grid-cols-2 gap-2 py-3.5 my-2 border-t border-b border-slate-100 text-xs">
            <div class="flex items-center gap-2.5">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Prochaine session</p>
                    <p class="font-semibold text-slate-700">
                        {{ $nextSession ? \Carbon\Carbon::parse($nextSession->start_date)->translatedFormat('d M. Y') : 'Bientôt' }}
                    </p>
                </div>
            </div>

            {{-- Places restantes[cite: 1] --}}
            <div class="flex items-center gap-2.5 justify-end">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-secondary/10 text-secondary">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-secondary">Places restantes</p>
                    <p class="font-semibold text-secondary">
                        {{ $nextSession ? $nextSession->max_participants . ' places' : 'N/A' }}
                    </p>
                </div>
            </div>

        </div>

        {{-- Pied de carte : Prix et Lien détails[cite: 1] --}}
        <div class="pt-2 flex items-center justify-between gap-4">
            <div>
                <span class="text-lg font-extrabold text-slate-900">
                    {{ number_format($training->price, 0, ',', ' ') }}
                    <span class="text-xs font-semibold text-slate-500">FCFA</span>
                </span>
            </div>
            @if(auth()->check() && auth()->user()->hasRole('student'))
            <a href="{{ route('student.trainings.show', $training) }}"
                class="group/link inline-flex items-center gap-1.5 text-xs font-bold text-primary transition-colors hover:text-primary/80">
                Voir les détails
                <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/link:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                </svg>
            </a>
            @else
            <a href="{{ route('formations.show', $training->id) }}"
                class="group/link inline-flex items-center gap-1.5 text-xs font-bold text-primary transition-colors hover:text-primary/80">
                Voir les détails
                <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover/link:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                </svg>
            </a>
            @endif
        </div>
    </div>

</article>