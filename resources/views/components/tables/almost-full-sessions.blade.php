@props(['sessions' => []])

<div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex flex-col justify-between">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center space-x-2.5">
            <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <h3 class="font-display font-bold text-slate-900 text-base">Sessions presque complètes</h3>
        </div>
        <a href="{{route('admin.training-sessions.index')}}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition">Gestion →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-slate-400 border-b border-slate-100">
                    <th class="pb-3 font-semibold">Formation</th>
                    <th class="pb-3 font-semibold">Remplissage</th>
                    <th class="pb-3 font-semibold text-right">Places rest.</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($sessions as $session)
                @php
                $percentage = min(100, max(0, $session->percentage ?? 0));
                $remaining = max(0, $session->remaining ?? 0);
                $barColor = $remaining <= 2 ? 'bg-rose-500' : ($remaining <=5 ? 'bg-amber-500' : 'bg-blue-500' );
                    $badgeStyle=$remaining <=2 ? 'text-rose-600 border-rose-200' : ($remaining <=5
                    ? ' text-amber-600 border-amber-200' : ' text-blue-600 border-blue-200' );
                    @endphp

                    <tr class="hover:bg-slate-50/50 transition">
                    <td class="py-3 font-bold text-slate-900">
                        <p class="truncate max-w-[120px]">
                            {{ $session->training?->title ?? 'Titre' }}
                        </p>
                        <p class="text-[10px] text-slate-400 font-normal">
                            Début : {{ $session->start_date?->format('d M.') }}
                        </p>
                    </td>

                    <td class="py-3">
                        <div class="w-24 bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="{{ $barColor }} h-2 rounded-full"
                                style="width: {{ $percentage }}%">
                            </div>
                        </div>
                        <span class="text-[10px] text-slate-400 font-medium mt-0.5 inline-block">
                            {{ $percentage }}%
                        </span>
                    </td>

                    <td class="py-3 text-right">
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full border {{ $badgeStyle }}">
                            {{ $remaining }} place(s)
                        </span>
                    </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-4 text-center text-slate-400">
                            Toutes les sessions ont de la place disponible
                        </td>
                    </tr>
                    @endforelse
            </tbody>
        </table>
    </div>
</div>