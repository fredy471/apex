@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- En-tête -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display font-bold text-primary text-2xl tracking-tight">Créer une formation</h1>
            <p class="text-sm text-slate-500 mt-1">Ajoutez une nouvelle formation au catalogue avec ses détails et ses objectifs.</p>
        </div>
        <a href="{{ route('admin.trainings.index') }}" 
           class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
            Retour
        </a>
    </div>

    <!-- Formulaire -->
    <form action="{{ route('admin.trainings.store') }}" method="POST" enctype="multipart/form-data" 
          x-data="{ objectives: @js(old('objectives', [['title' => '']])) }"
          class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-6 sm:p-8 space-y-6">
        @csrf

        <!-- Erreurs globales -->
        @if ($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs">
                <p class="font-bold mb-1">Veuillez corriger les erreurs ci-dessous :</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Informations générales -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Titre -->
            <div class="sm:col-span-2">
                <x-input name="title" label="Intitulé de la formation" placeholder="Ex: Développement Web Full-Stack" required />
            </div>          
            <!-- Tarif -->
            <div>
                <x-input name="price" type="number" label="Tarif (FCFA)" placeholder="Ex: 150000" required />
            </div>

            <!-- Statut (Select classique car c'est une liste déroulante) -->
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-black mb-2">Statut</label>
                <select name="status" class="w-full px-4 py-3.5 bg-white border border-slate-200/80 rounded-2xl text-sm text-slate-900 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition">
                    <option value="active" @selected(old('status') === 'active')>Active</option>
                    <option value="archived" @selected(old('status') === 'archived')>Archivée</option>
                </select>
                @error('status') <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p> @enderror
            </div>

            <!-- Description (Textarea) -->
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-black mb-2">Description complète</label>
                <textarea name="description" rows="4" required
                          class="w-full px-4 py-3.5 bg-white border border-slate-200/80 rounded-2xl text-sm text-slate-900 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                          placeholder="Détaillez le programme et les prérequis...">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p> @enderror
            </div>

            <!-- Image d'illustration -->
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-black mb-2">Image d'illustration</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-[#4662bf] hover:file:bg-blue-100 transition p-3 border-slate-200 border-2 rounded-full">
                @error('image') <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <hr class="border-slate-100 my-6">

        <!-- Section Dynamique : Objectifs pédagogiques -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-display font-bold text-slate-900 text-sm">Objectifs pédagogiques</h2>
                    <p class="text-[11px] text-slate-400">Listez ce que l'apprenant saura faire à l'issue de la formation.</p>
                </div>
                <button type="button" @click="objectives.push({ title: '' })"
                        class="px-3 py-1.5 bg-blue-50 text-[#4662bf] hover:bg-blue-100 text-xs font-bold rounded-lg transition">
                    + Ajouter un objectif
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(objective, index) in objectives" :key="index">
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="objective.title" :name="`objectives[${index}][title]`" required
                               class="w-full px-4 py-3 bg-white border border-slate-200/80 rounded-xl text-sm text-slate-900 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition"
                               placeholder="Ex: Maîtriser le routing et les contrôleurs Laravel">
                        <button type="button" @click="objectives.length > 1 ? objectives.splice(index, 1) : null"
                                class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                title="Supprimer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- Boutons de soumission -->
        <div class="flex items-center justify-end space-x-3 pt-4">
            <a href="{{ route('admin.trainings.index') }}" 
               class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition">
                Annuler
            </a>
            <button type="submit" 
                    class="px-5 py-2.5 bg-[#4662bf] hover:bg-[#3b52a3] text-white text-xs font-bold rounded-xl shadow-sm transition">
                Enregistrer la formation
            </button>
        </div>
    </form>

</div>
@endsection