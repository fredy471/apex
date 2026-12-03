@props(['inscriptions' => []])

<div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center space-x-2.5">
            <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <h3 class="font-display font-bold text-slate-900 text-base">Dernières inscriptions</h3>
        </div>
        <a href="{{route('admin.registration-requests.index')}}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition">Voir tout →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-slate-400 border-b border-slate-100">
                    <th class="pb-3 font-semibold">Étudiant</th>
                    <th class="pb-3 font-semibold">Formation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($inscriptions as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="py-3 flex items-center space-x-2.5">
                            <x-user-avatar :user="$item->student->user" size="sm" />
                            <div>
                                <p class="font-bold text-slate-900">{{ $item->student?->user?->first_name }} {{ $item->student?->user?->last_name }}</p>
                                <p class="text-[10px] text-slate-400">
                                    {{ isset($item?->created_at) ? $item->created_at->format('d M. Y') : ($item['date'] ?? '') }}
                                </p>
                            </div>
                        </td>
                        <td class="py-3 text-slate-600 font-medium">
                            {{ $item->trainingSession?->training?->title ?? 'Formation' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="py-4 text-center text-slate-400">Aucune inscription récente</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>