@extends('layouts.admin')
@section('content')
<div class="space-y-6">

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-primary text-2xl tracking-tight">Gestion des demandes d'inscription</h1>
            <p class="text-sm text-slate-500 mt-1">Consultez, filtrez et gérez l'ensemble des candidatures aux formations en un coup d'œil.</p>
        </div>
    </div>

    <!-- Indicateurs (KPIs) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total des demandes</p>
                    <h3 class="text-2xl font-bold text-black mt-1">{{ $totalRequests }}</h3>
                </div>
                <div class="p-3 bg-slate-50 text-slate-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- En attente -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-amber-500 uppercase tracking-wider">En attente</p>
                    <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingCount }}</h3>
                </div>
                <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Traitées -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-emerald-500 uppercase tracking-wider">Traitées</p>
                    <h3 class="text-2xl font-bold text-emerald-600 mt-1">{{ $processedCount }}</h3>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Rejetées -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-rose-500 uppercase tracking-wider">Rejetées</p>
                    <h3 class="text-2xl font-bold text-rose-600 mt-1">{{ $rejectedCount }}</h3>
                </div>
                <div class="p-3 bg-rose-50 text-rose-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et Recherche -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">

        <!-- Onglets de filtres -->
        <div class="flex items-center space-x-2 w-full md:w-auto overflow-x-auto pb-2 md:pb-0">
            <a href="{{ route('admin.registration-requests.index') }}"
                class="px-4 py-2 text-xs font-bold rounded-xl transition {{ request('status') === null ? 'bg-slate-900 text-white shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Tous
            </a>
            <a href="{{ route('admin.registration-requests.index', ['status' => 'en_attente','search' => request('search')]) }}"
                class="px-4 py-2 text-xs font-bold rounded-xl transition {{ request('status') === 'en_attente' ? 'bg-warning text-white shadow' : 'bg-amber-50 text-warning hover:bg-amber-100' }}">
                En attente
            </a>
            <a href="{{ route('admin.registration-requests.index', ['status' => 'traitee','search' => request('search')]) }}"
                class="px-4 py-2 text-xs font-bold rounded-xl transition {{ request('status') === 'traitee' ? 'bg-success text-white shadow' : 'bg-emerald-50 text-success hover:bg-emerald-100' }}">
                Traitées
            </a>
            <a href="{{ route('admin.registration-requests.index', ['status' => 'rejetee','search' => request('search')]) }}"
                class="px-4 py-2 text-xs font-bold rounded-xl transition {{ request('status') === 'rejetee' ? 'bg-danger text-white shadow' : 'bg-rose-50 text-danger hover:bg-rose-100' }}">
                Rejetées
            </a>
        </div>

        <!-- Barre de recherche (Nom, prénom, email) -->
        <form action="{{ route('admin.registration-requests.index') }}" method="GET" class="w-full md:w-80">
            @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, prénom, email..."
                    class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </form>
    </div>

    <!-- Tableau des demandes -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 border-b border-slate-100 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5 font-semibold">Candidat</th>
                        <th class="py-3 px-5 font-semibold">Formation</th>
                        <th class="py-3 px-5 font-semibold">Date de demande</th>
                        <th class="py-3 px-5 font-semibold">Statut</th>
                        <th class="py-3 px-5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($requests as $registration)
                    <tr class="hover:bg-slate-50/50 transition">
                        <!-- Candidat -->
                        <td class="py-4 px-5 flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-600 text-xs flex-shrink-0">
                                {{ strtoupper(substr($registration->first_name, 0, 1) . substr($registration->last_name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 text-sm">
                                    {{ $registration->first_name }} {{ $registration->last_name }}
                                </p>
                                <p class="text-[11px] text-slate-400">{{ $registration->email }}</p>
                            </div>
                        </td>

                        <!-- Formation -->
                        <td class="py-4 px-5">
                            <span class="font-semibold text-slate-900 block">
                                {{ $registration->trainingSession?->training?->title ?? 'Formation non spécifiée' }}
                            </span>
                            <span class="text-[11px] text-slate-400">
                                Session du {{ optional($registration->trainingSession?->start_date)->format('d/m/Y') ?? 'N/A' }}
                            </span>
                        </td>

                        <!-- Date -->
                        <td class="py-4 px-5 text-slate-500">
                            {{ $registration->created_at->format('d/m/Y à H:i') }}
                            <span class="block text-[10px] text-slate-400">{{ $registration->created_at->diffForHumans() }}</span>
                        </td>

                        <!-- Statut -->
                        <td class="py-4 px-5">
                            <x-status-badge :status="$registration->status" />
                        </td>

                        <!-- Actions directes avec confirmation -->
                        <td class="py-4 px-5 text-right">
                            <div class="flex items-center justify-end space-x-2">

                                @if($registration->status === \App\Enums\RegistrationRequestStatus::EN_ATTENTE)
                                <!-- Approuver avec confirmation -->
                                <form action="{{ route('admin.registration-requests.approve', $registration) }}" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment approuver cette demande d\'inscription ?');">
                                    @csrf
                                    <button type="submit" title="Approuver" class="p-1.5 bg-emerald-50  hover:bg-emerald-100 rounded-lg transition text-success" name="approuver">
                                        Approuver
                                    </button>
                                </form>

                                <!-- Rejeter avec confirmation -->
                                <form action="{{ route('admin.registration-requests.disapprove', $registration) }}" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment rejeter cette demande d\'inscription ?');">
                                    @csrf
                                    <button type="submit" title="Rejeter" class="p-1.5 bg-rose-50 text-sans hover:bg-rose-100 rounded-lg transition text-danger">
                                        Rejeter
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-sm font-medium">Aucune demande d'inscription ne correspond à vos critères.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination avec conservation des filtres et recherche -->
        @if($requests->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $requests->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>
@endsection('content')