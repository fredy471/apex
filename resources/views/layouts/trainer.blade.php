@extends('layouts.app')

@section('user-role-label', 'Formateur')

@section('sidebar-navigation')
<a href="{{ route('trainer.dashboard') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('trainer.dashboard') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6" />
    </svg>
    <span class="text-sm">Tableau de bord</span>
</a>

<a href="{{route('trainer.sessions.index')}}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800/60 hover:text-white font-medium transition {{ request()->routeIs('trainer.sessions.*') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
    <span class="text-sm">Mes sessions</span>
</a>

<a href="{{route('profile.edit')}}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800/60 hover:text-white font-medium transition {{ request()->routeIs('profile.edit') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
    <span class="text-sm">Mon profil</span>
</a>


@endsection