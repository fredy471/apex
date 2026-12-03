@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <!-- En-tête de page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-primary text-2xl tracking-tight">Formateurs</h1>
            <p class="text-sm text-slate-500 mt-1">
                Gérez l'équipe pédagogique, filtrez par statut ou activité et suivez les sessions animées.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <div class="text-xs font-semibold text-slate-600 bg-white border border-slate-200/80 px-3.5 py-2.5 rounded-xl shadow-sm">
                Total : {{ method_exists($trainers, 'total') ? $trainers->total() : $trainers->count() }}
            </div>

            @if (\Illuminate\Support\Facades\Route::has('admin.trainers.create'))
            <a href="{{ route('admin.trainers.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#4662bf] hover:bg-[#3b52a3] text-white text-xs font-bold rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Nouveau formateur</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Barre de recherche & filtres -->
    <form method="GET" action="{{ route('admin.trainers.index') }}"
        class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            {{-- Recherche --}}
            <div class="md:col-span-5">
                <input type="text"
                    name="search"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Rechercher par nom, email ou spécialité..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/15 outline-none transition">
            </div>

            {{-- Statut utilisateur --}}
            <div class="md:col-span-3">
                @php $currentStatus = $status ?? request('status', 'active'); @endphp
                <select name="status"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs text-slate-700 focus:bg-white focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/15 outline-none transition">
                    <option value="active" @selected($currentStatus==='active' )>Comptes actifs</option>
                    <option value="inactive" @selected($currentStatus==='inactive' )>Comptes inactifs</option>
                    <option value="all" @selected($currentStatus==='all' )>Tous les comptes</option>
                </select>
            </div>

            {{-- Minimum de sessions --}}
            <div class="md:col-span-2">
                @php $currentMinSessions = $minSessions ?? request('min_sessions'); @endphp
                <select name="min_sessions"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs text-slate-700 focus:bg-white focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/15 outline-none transition">
                    <option value="">Toutes sessions</option>
                    <option value="1" @selected((string) $currentMinSessions==='1' )>Au moins 1 session</option>
                    <option value="3" @selected((string) $currentMinSessions==='3' )>3 sessions ou +</option>
                    <option value="5" @selected((string) $currentMinSessions==='5' )>5 sessions ou +</option>
                </select>
            </div>

            {{-- Boutons filtrer / réinitialiser --}}
            <div class="md:col-span-2 flex items-center justify-end gap-2">
                <button type="submit"
                    class="w-full md:w-auto inline-flex items-center justify-center px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                    Filtrer
                </button>
                @if (request()->anyFilled(['search', 'min_sessions']) || (request()->filled('status') && request('status') !== 'active'))
                <a href="{{ route('admin.trainers.index') }}"
                    title="Réinitialiser les filtres"
                    class="inline-flex items-center justify-center px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl transition">
                    &times;
                </a>
                @endif
            </div>
        </div>
    </form>

    <!-- Tableau des formateurs -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 border-b border-slate-100 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5 font-semibold">Formateur</th>
                        <th class="py-3 px-5 font-semibold">Contact</th>
                        <th class="py-3 px-5 font-semibold">Spécialité</th>
                        <th class="py-3 px-5 font-semibold text-center">Sessions animées</th>
                        <th class="py-3 px-5 font-semibold">Statut</th>
                        <th class="py-3 px-5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($trainers as $trainer)
                    @php
                    $user = $trainer->user;
                    $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))
                    ?: ($user->name ?? 'Formateur');
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition">
                        <!-- Identité -->
                        <td class="py-4 px-5 flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0 border border-slate-200/60 text-slate-700 font-bold text-xs">
                                {{ mb_strtoupper(mb_substr($fullName, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 text-sm">
                                    @if (\Illuminate\Support\Facades\Route::has('admin.trainers.show'))
                                    <a href="{{ route('admin.trainers.show', $trainer) }}" class="hover:text-[#4662bf] transition">
                                        {{ $fullName }}
                                    </a>
                                    @else
                                    {{ $fullName }}
                                    @endif
                                </p>
                                <p class="text-[11px] text-slate-400">
                                    Ajouté le {{ $trainer->created_at ? $trainer->created_at->format('d/m/Y') : '-' }}
                                </p>
                            </div>
                        </td>

                        <!-- Contact -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            <p class="text-slate-700 font-medium">{{ $user->email ?? '-' }}</p>
                            @if (!empty($user->phone ?? $trainer->phone))
                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $user->phone ?? $trainer->phone }}</p>
                            @endif
                        </td>

                        <!-- Spécialité -->
                        <td class="py-4 px-5">
                            @if (!empty($trainer->specialty ?? $trainer->speciality ?? $trainer->bio))
                            <span class="px-2.5 py-0.5 text-[11px] font-medium rounded-full bg-slate-100 text-slate-700 border border-slate-200/70">
                                {{ \Illuminate\Support\Str::limit($trainer->specialty ?? $trainer->speciality ?? $trainer->bio, 40) }}
                            </span>
                            @else
                            <span class="text-[11px] text-slate-400 italic">Non renseignée</span>
                            @endif
                        </td>

                        <!-- Nombre de sessions -->
                        <td class="py-4 px-5 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-[#4662bf] border border-blue-200/70">
                                {{ $trainer->sessions_count ?? 0 }}
                            </span>
                        </td>

                        <!-- Statut -->
                        <td class="py-4 px-5 whitespace-nowrap">
                            @if ($user?->is_active)
                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Actif
                            </span>
                            @else
                            <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                Inactif
                            </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end space-x-2">
                                @if (\Illuminate\Support\Facades\Route::has('admin.trainers.show'))
                                <a href="{{ route('admin.trainers.show', $trainer) }}"
                                    title="Voir le profil"
                                    class="p-1.5 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-lg transition border border-slate-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                @endif

                                @if (\Illuminate\Support\Facades\Route::has('admin.trainers.edit'))
                                <a href="{{ route('admin.trainers.edit', $trainer) }}"
                                    title="Modifier"
                                    class="p-1.5 bg-blue-50 hover:bg-blue-100 text-[#4662bf] rounded-lg transition border border-blue-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                @endif

                                @if (\Illuminate\Support\Facades\Route::has('admin.trainers.destroy'))
                                <form action="{{ route('admin.trainers.destroy', $trainer) }}" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment supprimer ce formateur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Supprimer" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition border border-rose-200 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <p class="text-sm font-medium">Aucun formateur trouvé pour ces critères.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

         @if ($trainers->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/40">
            {{ $trainers->links() }}
        </div>
        @endif
    </div>

</div>
@endsection