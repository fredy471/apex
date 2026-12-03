@props(['pendingInscriptions' => collect()])

<div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between">
    <div>
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-2.5">
                <div class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></div>
                <h3 class="font-display font-bold text-slate-900 text-base">Demandes d'inscription</h3>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-slate-400 border-b border-slate-100">
                        <th class="pb-3 font-semibold">Candidat</th>
                        <th class="pb-3 font-semibold">Formation</th>
                        <th class="pb-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pendingInscriptions as $registrationRequest)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="py-3">
                            <div class="flex items-center space-x-2.5">
                                <x-user-avatar :user="$registrationRequest" size="sm" />
                                <div>
                                    <p class="font-bold text-slate-900">
                                        {{ ($registrationRequest->first_name ?? '') . ' ' . ($registrationRequest->last_name ?? '') }}
                                    </p>
                                    <p class="text-[10px] text-slate-400">
                                        {{ $registrationRequest->created_at?->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-slate-600 font-medium">
                            {{ $registrationRequest->trainingSession?->training?->title ?? 'Formation non spécifiée' }}
                        </td>
                        <td class="py-3 text-right">
                            <div class="flex items-center justify-end space-x-1.5">
                                <button type="button" title="Valider" class="p-1 text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                                <button type="button" title="Refuser" class="p-1 text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-4 text-center text-slate-400">Aucune demande en attente</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($pendingInscriptions->isNotEmpty())
    <div class="mt-4 pt-3 border-t border-slate-100">
        <a href="{{ route('admin.registration-requests.index') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-amber-600 hover:text-amber-700 transition-colors group">
            Voir toutes les demandes
            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>
    @endif
</div>