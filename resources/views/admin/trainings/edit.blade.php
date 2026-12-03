@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- En-tête -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.trainings.show', $training) }}"
            class="w-10 h-10 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-primary font-display">Modifier la formation</h1>
            <p class="text-sm text-slate-500">Mettez à jour les informations, le tarif, le visuel et les objectifs pédagogiques.</p>
        </div>
    </div>

    <form action="{{ route('admin.trainings.update', $training) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Colonne de gauche : Contenu & Objectifs (2/3) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Carte Informations de base -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                    <h2 class="text-lg font-semibold text-slate-800 border-b border-slate-100 pb-3">Informations générales</h2>

                    <div>
                        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                            Titre de la formation <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title"
                            value="{{ old('title', $training->title) }}" required
                            class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 text-slate-800">
                        @error('title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" id="description" rows="4" required
                            class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 text-slate-800">{{ old('description', $training->description) }}</textarea>
                        @error('description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Carte Objectifs pédagogiques dynamiques (Alpine.js) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6"
                    x-data="{objectives: {{ Js::from(old('objectives', $training->objectives->map(fn($objective) => [
                             'id' => $objective->id,
                            'title' => $objective->title,
                    ])->toArray() ?: [['id' => null, 'title' => '']])) }},
                    addObjective() {
                    this.objectives.push({ id: null, title: '' });
                    },
                    removeObjective(index) {
                        if (this.objectives.length > 1) {
                            this.objectives.splice(index, 1);
                        }
                    }
                    }">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-800">Objectifs pédagogiques</h2>
                            <p class="text-xs text-slate-500">Compétences clés que les apprenants acquerront.</p>
                        </div>
                        <button type="button" @click="addObjective()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                            <i class="fas fa-plus"></i> Ajouter un objectif
                        </button>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(objective, index) in objectives" :key="index">
                            <div class="flex items-center gap-2">
                                <span class="text-blue-600 text-sm">
                                    <i class="fas fa-circle text-[6px]"></i>
                                </span>
                                <input type="hidden" :name="`objectives[${index}][id]`" x-model="objective.id">
                                <input type="text" :name="`objectives[${index}][title]`" x-model="objective.title"
                                    placeholder="Ex: Maîtriser HTML5, CSS3 et JavaScript..."
                                    class="flex-1 rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 text-sm text-slate-800">

                                <button type="button" @click="removeObjective(index)" x-show="objectives.length > 1" class="p-2 text-slate-400 hover:text-red-500 transition">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                    @error('objectives.*.title')
                    <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Colonne de droite : Visuel, Prix & Statut (1/3) -->
            <div class="space-y-6">

                <!-- Carte Image avec prévisualisation Alpine.js -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6"
                    x-data="{ 
                         previewUrl: '{{ $training->image ? asset('storage/' . $training->image) : '' }}',
                         handleFileChange(event) {
                             const file = event.target.files[0];
                             if (file) {
                                 this.previewUrl = URL.createObjectURL(file);
                             }
                         }
                     }">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500 mb-3">Visuel de la formation</h2>

                    <div class="relative w-full h-44 rounded-xl bg-slate-100 border-2 border-dashed border-slate-200 overflow-hidden flex items-center justify-center mb-3">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="Aperçu" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!previewUrl">
                            <span class="text-slate-400 font-semibold text-sm">Apex Training</span>
                        </template>
                    </div>

                    <label class="block w-full text-center px-4 py-2 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl cursor-pointer transition">
                        <i class="fas fa-camera mr-1.5"></i> Changer l'image
                        <input type="file" name="image" accept="image/*" @change="handleFileChange" class="hidden">
                    </label>
                    @error('image') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Carte Tarif & Statut -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                    <div>
                        <label for="price" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                            Tarif (FCFA) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.01" min="0" name="price" id="price"
                                value="{{ old('price', (int) $training->price) }}" required
                                class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 pr-16 font-semibold text-slate-800">
                        </div>
                        @error('price') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                            Statut
                        </label>
                        <select name="status" id="status"
                            class="w-full rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 text-slate-800">
                            <option value="active" @selected(old('status', $training->status) === 'active')>Active (Visible)</option>
                            <option value="archived" @selected(old('status', $training->status) === 'archived')>Archivée</option>
                        </select>
                        @error('status') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col gap-2.5">
                        <button type="submit"
                            class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-xl shadow-sm transition">
                            Enregistrer les modifications
                        </button>
                        <a href="{{ route('admin.trainings.show', $training) }}"
                            class="w-full py-2.5 px-4 bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-medium text-sm rounded-xl text-center transition">
                            Annuler
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection