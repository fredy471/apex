@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- Messages flash --}}
    @if (session('success'))
    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-medium text-rose-800">
        {{ session('error') }}
    </div>
    @endif

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-primary text-2xl tracking-tight">Sessions de formations</h1>
            <p class="text-sm text-slate-500 mt-1">
                Liste complète de toutes les sessions planifiées, en cours ou terminées.
            </p>
        </div>

        <a href="{{ route('admin.trainings.index') }}"
            class="inline-flex items-center justify-center px-4 py-2.5 text-xs font-bold rounded-xl bg-white border border-slate-200/80 text-slate-700 hover:bg-slate-50 shadow-sm transition">
            Voir les formations
        </a>
    </div>

    {{-- Liste des sessions --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if ($sessions->isEmpty())
        <div class="text-center py-12 px-4 text-sm text-slate-500">
            Aucune session de formation enregistrée pour le moment.
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-5 font-semibold">Formation</th>
                        <th class="py-3 px-5 font-semibold">Période</th>
                        <th class="py-3 px-5 font-semibold">Formateur</th>
                        <th class="py-3 px-5 font-semibold">Inscrits / Capacité</th>
                        <th class="py-3 px-5 font-semibold">Statut</th>
                        <th class="py-3 px-5 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($sessions as $session)
                    @php
                    $enrolled = $session->enrollments_count ?? 0;
                    $max = $session->max_participants;
                    $remaining = $max !== null ? max($max - $enrolled, 0) : null;
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="py-4 px-5">
                            <div class="font-bold text-slate-900 text-sm">
                                {{ $session->training->title ?? 'Formation' }}
                            </div>
                            @if (!is_null($session->training->price))
                            <div class="text-[11px] text-slate-400">
                                {{ number_format($session->training->price, 0, ',', ' ') }} FCFA
                            </div>
                            @endif
                        </td>

                        <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                            Du {{ \Carbon\Carbon::parse($session->start_date)->format('d/m/Y') }}
                            <span class="text-slate-400">au</span>
                            {{ \Carbon\Carbon::parse($session->end_date)->format('d/m/Y') }}
                        </td>

                        <td class="py-4 px-5 text-slate-700 whitespace-nowrap">
                            {{ $session->trainer?->user ? trim($session->trainer->user->first_name . ' ' . $session->trainer->user->last_name) : 'Non assigné' }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <span class="font-bold text-slate-900">{{ $enrolled }}</span>
                            <span class="text-slate-400">/ {{ $max ?? '∞' }}</span>
                            @if (!is_null($remaining))
                            <span class="ml-1.5 text-[11px] text-slate-400">
                                ({{ $remaining }} {{ \Illuminate\Support\Str::plural('place', $remaining) }} {{ \Illuminate\Support\Str::plural('restante', $remaining) }})
                            </span>
                            @endif
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <x-status-badge :status="$session->status ?? $session->status?->value ?? 'planifiée'"/>
                        </td>
                        
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.training-sessions.show', $session) }}"
                                class="inline-flex items-center justify-center px-3.5 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg transition hover:border-blue-500 hover:text-blue-600">
                                Voir les détails
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($sessions->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/40">
            {{ $sessions->links() }}
        </div>
        @endif
        @endif
    </div>
</div>
@endsection