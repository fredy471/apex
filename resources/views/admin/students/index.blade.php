@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    {{-- Messages flash --}}
    @if (session('success'))
    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-800">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-medium text-rose-800">
        {{ session('error') }}
    </div>
    @endif

    <!-- En-tête de page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-primary text-2xl tracking-tight">Gestion des étudiants</h1>
            <p class="text-sm text-slate-500 mt-1">
                Recherchez un étudiant, filtrez par formation ou statut, consultez son parcours et gérez ses informations.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            @if (\Illuminate\Support\Facades\Route::has('admin.students.create'))
            <a href="{{ route('admin.students.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#4662bf] hover:bg-[#3b52a3] text-white text-xs font-bold rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Nouvel étudiant</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Barre de recherche & filtres -->
    <form method="GET" action="{{ route('admin.students.index') }}"
        class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            {{-- Recherche rapide --}}
            <div class="md:col-span-5 relative">
                <input type="text"
                    name="search"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Rechercher par nom, prénom ou email..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3.5 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/15 outline-none transition">
            </div>

            {{-- Filtre par formation --}}
            <div class="md:col-span-3">
                <select name="training_id"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs text-slate-700 focus:bg-white focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/15 outline-none transition">
                    <option value="">Toutes les formations</option>
                    @foreach ($trainings ?? [] as $training)
                    <option value="{{ $training->id }}" @selected((string) ($trainingId ?? request('training_id'))===(string) $training->id)>
                        {{ $training->title }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Filtre par statut d'inscription --}}
            <div class="md:col-span-2">
                <select name="status"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs text-slate-700 focus:bg-white focus:border-[#4662bf] focus:ring-2 focus:ring-[#4662bf]/15 outline-none transition">
                    <option value="">Tous statuts</option>
                    <option value="active" @selected(($enrollmentStatus ?? request('status'))==='active' )>Active</option>
                    <option value="completed" @selected(($enrollmentStatus ?? request('status'))==='completed' )>Terminée</option>
                    <option value="cancelled" @selected(($enrollmentStatus ?? request('status'))==='cancelled' )>Annulée</option>
                </select>
            </div>

            {{-- Boutons filtrer / réinitialiser --}}
            <div class="md:col-span-2 flex items-center justify-end gap-2">
                <button type="submit"
                    class="w-full md:w-auto inline-flex items-center justify-center px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                    Filtrer
                </button>
                @if (request()->anyFilled(['search', 'training_id', 'status']))
                <a href="{{ route('admin.students.index') }}"
                    title="Réinitialiser les filtres"
                    class="inline-flex items-center justify-center px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl transition">
                    &times;
                </a>
                @endif
            </div>
        </div>
    </form>

    <!-- Tableau des étudiants -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 border-b border-slate-100 uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-5 font-semibold">Étudiant</th>
                        <th class="py-3 px-5 font-semibold">Formations & parcours</th>
                        <th class="py-3 px-5 font-semibold text-center">Inscriptions</th>
                        <th class="py-3 px-5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $student)
                    @php
                    $user = $student->user;
                    $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''))
                    ?: ($user->name ?? 'Étudiant');

                    $trainings = $student->session
                    ->map(fn ($session) => $session->training)
                    ->filter()
                    ->unique('id');

                    $activeSessionsCount = $student->session
                    ->filter(fn ($session) => ($session->pivot->status ?? null) === 'active')
                    ->count();
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition">
                        <!-- Étudiant -->
                        <td class="py-4 px-5 flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0 border border-slate-200/60 text-slate-700 font-bold text-xs">
                                {{ mb_strtoupper(mb_substr($fullName, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 text-sm">
                                    @if (\Illuminate\Support\Facades\Route::has('admin.students.show'))
                                    <a href="{{ route('admin.students.show', $student) }}" class="hover:text-[#4662bf] transition">
                                        {{ $fullName }}
                                    </a>
                                    @else
                                    {{ $fullName }}
                                    @endif
                                </p>
                                <p class="text-[11px] text-slate-400 line-clamp-1">
                                    {{ $user->email ?? '-' }}
                                </p>
                            </div>
                        </td>

                        <!-- Formations & parcours -->
                        <td class="py-4 px-5">
                            @if($trainings->isEmpty())
                            <span class="text-[11px] text-slate-400 italic">Aucune formation</span>
                            @else
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($trainings as $training)
                                <span class="px-2.5 py-0.5 text-[11px] font-medium rounded-full bg-slate-100 text-slate-700 border border-slate-200/70">
                                    {{ $training->title }}
                                </span>
                                @endforeach
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">
                                {{ $activeSessionsCount }} {{ \Illuminate\Support\Str::plural('session active', $activeSessionsCount) }}
                            </p>
                            @endif
                        </td>

                        <!-- Nombre de formations / inscriptions -->
                        <td class="py-4 px-5 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-[#4662bf] border border-blue-200/70">
                                {{ $student->enrollments_count ?? 0 }}
                            </span>
                        </td>


                        <!-- Actions -->
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end space-x-2">
                                @if (\Illuminate\Support\Facades\Route::has('admin.students.show'))
                                <a href="{{ route('admin.students.show', $student) }}"
                                    title="Consulter le profil"
                                    class="p-1.5 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-lg transition border border-slate-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                @endif

                                @if (\Illuminate\Support\Facades\Route::has('admin.students.edit'))
                                <a href="{{ route('admin.students.edit', $student) }}"
                                    title="Modifier les informations"
                                    class="p-1.5 bg-blue-50 hover:bg-blue-100 text-[#4662bf] rounded-lg transition border border-blue-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <p class="text-sm font-medium">Aucun étudiant trouvé pour ces critères.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($students, 'hasPages') && $students->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/40">
            {{ $students->links() }}
        </div>
        @endif
    </div>

</div>
@endsection