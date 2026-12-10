@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <!-- En-tête de page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-primary text-2xl tracking-tight">Catalogue des formations</h1>
            <p class="text-sm text-slate-500 mt-1">Gérez l'ensemble des formations dispensées, leurs détails et leurs objectifs.</p>
        </div>
        <div>
            <a href="{{ route('admin.trainings.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#4662bf] hover:bg-[#3b52a3] text-white text-xs font-bold rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Nouvelle formation</span>
            </a>
        </div>
    </div>

    <!-- Tableau des formations -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 border-b border-slate-100 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5 font-semibold">Formation</th>
                        <th class="py-3 px-5 font-semibold">Tarif</th>
                        <th class="py-3 px-5 font-semibold">Statut</th>
                        <th class="py-3 px-5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($trainings as $training)
                    <tr class="hover:bg-slate-50/50 transition">
                        <!-- Intitulé & Image -->
                        <td class="py-4 px-5 flex items-center space-x-3">
                            <div class="w-10  h-10 rounded-xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200/60">
                                @if($training->image)
                                <img src="{{ Storage::url($training->image) }}" alt="{{ $training->title }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 font-bold text-[10px]">
                                    Apex
                                </div>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 text-sm">
                                    <a href="{{ route('admin.trainings.show', $training) }}"> {{ $training->title }}</a>
                                </p>
                                <p class="text-[11px] text-slate-400 line-clamp-1">
                                    {{ Str::limit($training->description, 50) }}
                                </p>
                            </div>
                        </td>

                        <!-- Tarif -->
                        <td class="py-4 px-5 text-slate-900 font-bold whitespace-nowrap">
                            {{ number_format($training->price, 0, ',', ' ') }} FCFA
                        </td>

                        <!-- Statut -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            <x-status-badge :status="$training->status" />
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end space-x-2">
                                <!-- Voir les détails -->
                                <a href="{{ route('admin.trainings.show', $training) }}" title="Voir" class="p-1.5 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-lg transition border border-slate-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                <!-- Modifier -->
                                <a href="{{ route('admin.trainings.edit', $training) }}" title="Modifier" class="p-1.5 bg-blue-50 hover:bg-blue-100 text-[#4662bf] rounded-lg transition border border-blue-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <!-- Supprimer -->
                                <form action="{{ route('admin.trainings.destroy', $training) }}" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette formation ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Supprimer" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition border border-rose-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                <p class="text-sm font-medium">Aucune formation enregistrée pour le moment.</p>
                                <a href="{{ route('admin.trainings.create') }}" class="text-xs text-[#4662bf] font-bold hover:underline mt-1">Créer votre première formation</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($trainings->hasPages())
    <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/40">
        {{ $trainings->links() }}
    </div>
    @endif

</div>
@endsection