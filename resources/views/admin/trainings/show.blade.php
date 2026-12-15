@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- En-tête : Retour & Actions globales -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.trainings.index') }}"
                    class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="font-display font-bold text-slate-900 text-2xl tracking-tight">{{ $training->title }}</h1>
            </div>
            <p class="text-sm text-slate-500 mt-1">Détails complets de la formation, objectifs et sessions planifiées.</p>
        </div>
    </div>

    <!-- Grille principale -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Colonne de gauche : Infos de la formation (1/3) -->
        <div class="space-y-6">
            <!-- Image d'illustration -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
                <div class="w-full h-48 rounded-xl bg-slate-100 overflow-hidden border border-slate-200/60 mb-4">
                    @if($training->image)
                    <img src="{{ Storage::url($training->image) }}" alt="{{ $training->title }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400 font-bold text-sm">
                        Apex Training
                    </div>
                    @endif
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-400 font-medium">Tarif</span>
                        <span class="font-bold text-slate-900">{{ number_format($training->price, 0, ',', ' ') }} FCFA</span>
                    </div>

                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-400 font-medium">Sessions rattachées</span>
                        <span class="font-bold text-slate-900">{{ $training->trainingSessions->count() }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-slate-400 font-medium">Statut</span>
                        <x-status-badge :status="$training->status" />
                    </div>
                </div>
                <div class="flex items-center gap-3 mt-4">
                    <a href="{{ route('admin.trainings.edit', $training) }}"
                        class="px-4 py-2.5 bg-blue-50 hover:bg-blue-100 text-[#4662bf] text-xs w-full text-center font-bold rounded-xl transition border border-blue-200">
                        Modifier la formation
                    </a>
                </div>
            </div>

            <!-- Description & Objectifs -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                <div>
                    <h3 class="font-display font-bold text-slate-900 text-sm mb-2">Description</h3>
                    <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $training->description }}</p>
                </div>

                @if($training->objectives->isNotEmpty())
                <hr class="border-slate-100 border-2">
                <div>
                    <h3 class="font-display font-bold text-slate-900 text-sm mb-2">Objectifs pédagogiques</h3>
                    <ul class="space-y-2">
                        @foreach($training->objectives as $objective)
                        <li class="flex items-start gap-2 text-sm text-slate-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#4662bf] mt-1.5 flex-shrink-0"></span>
                            <span>{{ $objective->title }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>

        <!-- Colonne de droite : Gestion des Sessions (2/3) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Liste des sessions existantes -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-display font-bold text-slate-900 text-base">Sessions planifiées</h3>
                    <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[11px] font-bold rounded-full">
                        {{ $training->trainingSessions->count() }} session(s)
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($training->trainingSessions as $session)
                    <div x-data role="link" tabindex="0"
                        @click="if (!$event.target.closest('form, button, a')) window.location.href = @js(route('admin.training-sessions.show', $session))"
                        @keydown.enter="window.location.href = @js(route('admin.training-sessions.show', $session))"
                        class="flex flex-col sm:flex-row sm:items-center justify-between p-4 bg-slate-50/70 border border-slate-200/60 rounded-xl gap-4 cursor-pointer hover:bg-slate-100 hover:border-slate-300 transition">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-900 text-xs">
                                    Du {{ \Carbon\Carbon::parse($session->start_date)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($session->end_date)->format('d/m/Y') }}
                                </span>
                                <x-status-badge :status="$session->status" />
                            </div>
                            <p class="text-[11px] text-slate-500">
                                Formateur : <span class="font-medium text-slate-700">{{ $session->trainer?->user ? 
                                $session->trainer->user->first_name . ' ' . $session->trainer->user->last_name : 'Non assigné' }}</span> <br />
                                Places restantes : <span class="font-bold text-[#4662bf]">{{ $session->max_participants - ($session->enrollments_count ?? 0) }} / {{ $session->max_participants }}</span>
                            </p>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <!-- Action Archiver / Modifier statut session -->
                            <a href="{{ route('admin.training-sessions.show', $session) }}"
                                class="px-4 py-2 m-auto flex-1 text-center bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-[11px] font-bold rounded-lg transition hover:border-primary hover:text-primary">
                                Voir les details
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="py-8 text-center text-slate-400 text-xs">
                        Aucune session n'a encore été créée pour cette formation.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Espace de création d'une nouvelle session -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                <h3 class="font-display font-bold text-slate-900 text-base">Créer une nouvelle session</h3>
                <p class="text-xs text-slate-500">Planifiez une nouvelle période pour dispenser cette formation.</p>

                <form action="{{ route('admin.trainings.sessions.store', $training) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Date de début -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-black mb-2">Date de début</label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" min="{{ now()->format('Y-m-d') }}" required
                                class="w-full px-4 py-3 bg-white border border-slate-200/80 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition">
                            @error('start_date') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Date de fin -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-black mb-2">Date de fin</label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}" required
                                class="w-full px-4 py-3 bg-white border border-slate-200/80 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition">
                            @error('end_date') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Capacité (Nombre de places) -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-black mb-2">Capacité (Places max)</label>
                            <input type="number" name="max_participants" value="{{ old('max_participants', 20) }}" required min="1"
                                class="w-full px-4 py-3 bg-white border border-slate-200/80 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition">
                            @error('max_participants') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Formateur -->
                        <div class="min-w-0"
                            x-data="{
         open: false,
         selected: @js((string) old('trainer_id', '')),
         options: @js(
             collect($trainers ?? [])->map(fn ($t) => [
                 'id' => (string) $t->id,
                 'label' => trim(($t->user->first_name ?? 'Nom absent') . ' ' . ($t->user->last_name ?? 'Prénom absent')),
             ])->values()
         ),
         get selectedLabel() {
             if (!this.selected) return 'Sélectionner un formateur';
             const found = this.options.find(o => o.id === this.selected);
             return found ? found.label : 'Sélectionner un formateur';
         }
     }"
                            @keydown.escape.window="open = false">

                            <label class="block text-xs font-bold uppercase tracking-wider text-black mb-2">
                                Formateur assigné
                            </label>

                            <input type="hidden" name="trainer_id" :value="selected">

                            <div class="relative">
                                <button type="button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    class="w-full px-4 py-3 bg-white border border-slate-200/80 rounded-xl text-xs text-left flex items-center justify-between gap-2 focus:outline-none focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/20 transition">
                                    <span class="truncate" :class="selected ? 'text-slate-900 font-medium' : 'text-slate-500'" x-text="selectedLabel"></span>
                                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-150"
                                        :class="open ? 'rotate-180' : ''" aria-hidden="true"></i>
                                </button>

                                <div x-show="open" x-cloak @click.outside="open = false" x-transition.opacity.duration.120ms
                                    class="absolute left-0 right-0 z-30 mt-1.5 max-h-56 overflow-y-auto rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
                                    <button type="button"
                                        @click="selected = ''; open = false"
                                        class="w-full px-4 py-2.5 text-left text-xs transition hover:bg-slate-50"
                                        :class="selected === '' ? 'bg-[#4662bf]/10 text-[#4662bf] font-semibold' : 'text-slate-500'">
                                        Sélectionner un formateur
                                    </button>

                                    <template x-for="opt in options" :key="opt.id">
                                        <button type="button"
                                            @click="selected = opt.id; open = false"
                                            class="w-full px-4 py-2.5 text-left text-xs transition hover:bg-slate-50 truncate"
                                            :class="selected === opt.id ? 'bg-[#4662bf]/10 text-[#4662bf] font-semibold' : 'text-slate-800'"
                                            x-text="opt.label">
                                        </button>
                                    </template>
                                </div>
                            </div>
                            @error('trainer_id') <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="px-5 py-2.5 bg-[#4662bf] hover:bg-[#3b52a3] text-white text-xs font-bold rounded-xl shadow-sm transition">
                            Planifier la session
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection