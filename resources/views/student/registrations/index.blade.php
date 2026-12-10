@extends('layouts.student')

@section('content')
@use('App\Enums\RegistrationRequestStatus')

@php
    $date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->format('d/m/Y') : '—';
    $totalCount = method_exists($registrations, 'total') ? $registrations->total() : $registrations->count();
@endphp

<div class="space-y-6">

    {{-- En-tête de page --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="mt-0.5 font-display text-2xl font-bold tracking-tight text-primary">
                Mes demandes d'inscription
            </h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Consultez l'état de vos demandes en cours, les sessions visées et les décisions du secrétariat.
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-2.5">
            <span class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm">
                <i class="fa-regular fa-file-lines text-slate-400"></i>
                <span>{{ $totalCount }} {{ \Illuminate\Support\Str::plural('demande', $totalCount) }}</span>
            </span>
        </div>
    </div>

    {{-- Tableau des demandes --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <caption class="sr-only">Historique de vos demandes d'inscription</caption>

                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <th scope="col" class="px-5 py-3.5">Formation</th>
                        <th scope="col" class="px-5 py-3.5">Session</th>
                        <th scope="col" class="px-5 py-3.5">Envoyée le</th>
                        <th scope="col" class="px-5 py-3.5">Statut</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($registrations as $registration)
                        @php
                            $session = $registration->trainingSession;
                        @endphp

                        <tr class="align-top transition-colors hover:bg-slate-50/50">
                            <td class="px-5 py-3.5">
                                <p class="font-display text-sm font-bold text-slate-900">
                                    {{ $session?->training?->title ?? 'Formation supprimée' }}
                                </p>
                            </td>

                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-600">
                                <span class="inline-flex items-center gap-1.5 font-medium">
                                    <i class="fa-regular fa-calendar text-slate-400"></i>
                                    <span>{{ $date($session?->start_date) }}</span>
                                    <span class="text-slate-300">&rarr;</span>
                                    <span>{{ $date($session?->end_date) }}</span>
                                </span>
                            </td>

                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-600">
                                {{ $date($registration->created_at) }}
                            </td>

                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$registration->status"/>

                                @if ($registration->status === RegistrationRequestStatus::REJETEE && $registration->rejection_reason)
                                    <p class="mt-2 max-w-xs border-l-2 border-red-200 pl-2.5 text-[11px] leading-relaxed text-slate-500">
                                        <span class="font-semibold text-slate-700">Motif :</span>
                                        {{ $registration->rejection_reason }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                @if ($registration->status === RegistrationRequestStatus::EN_ATTENTE)
                                    <form method="POST"
                                          action="{{ route('student.registrations.destroy', $registration->id) }}"
                                          onsubmit="return confirm('Annuler cette demande ?')"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50 cursor-pointer">
                                            <span>Annuler</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <div class="mx-auto mb-2.5 flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200/70 bg-slate-50 text-slate-400">
                                    <i class="fa-regular fa-folder-open text-sm"></i>
                                </div>
                                <p class="font-display text-sm font-bold text-slate-800">
                                    Vous n'avez soumis aucune demande pour le moment.
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Vos candidatures aux sessions de formation s'afficheront ici dès leur envoi.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if ($registrations->hasPages())
        <div class="pt-1">
            {{ $registrations->links() }}
        </div>
    @endif

</div>
@endsection