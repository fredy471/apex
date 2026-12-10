@extends('layouts.app')

@section('user-role-label', 'Étudiant')

@section('sidebar-navigation')
<a href="#"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6" />
    </svg>
    <span class="text-sm">Tableau de bord</span>
</a>

<a href="{{route('student.courses.index')}}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800/60 hover:text-white font-medium transition {{ request()->routeIs('student.courses.*') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
    </svg>
    <span class="text-sm">Mes cours</span>
</a>

<a href="{{ route('student.trainings.index') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('student.trainings.*') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6" />
    </svg>
    <span class="text-sm">Formations</span>
</a>



<a href="{{route('student.registrations.index')}}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800/60 hover:text-white font-medium transition {{ request()->routeIs('student.registrations.*') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
    <span class="text-sm">Mes demandes</span>
</a>

<a href="{{route('student.payments.index')}}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800/60 hover:text-white font-medium transition {{ request()->routeIs('student.payments.*') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
    <span class="text-sm">Mes paiements</span>
</a>

<a href="{{route('student.contact')}}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800/60 hover:text-white font-medium transition {{ request()->routeIs('student.contact') ? 'bg-[#F97316] text-white' : 'hover:bg-slate-800/60 hover:text-white' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
    <span class="text-sm">Support</span>
</a>

<a href="{{ route('profile.edit') }}"
    class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800/60 hover:text-white font-medium transition">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
    </svg>
    <span class="text-sm">Mon profil</span>
</a>
@endsection