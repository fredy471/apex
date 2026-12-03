@extends('layouts.app')

@section('user-role-label', 'Administrateur')

@section('sidebar-navigation')

@php
$links = [
[
'label' => 'Dashboard',
'route' => 'admin.dashboard',
'icon' => 'fa-solid fa-house',
'active' => 'admin.dashboard',
],
[
'label' => 'Inscriptions',
'route' => 'admin.registration-requests.index',
'icon' => 'fa-solid fa-clipboard-list',
'active' => 'admin.registration-requests.*',
],
[
'label' => 'Formations',
'route' => 'admin.trainings.index',
'icon' => 'fa-solid fa-graduation-cap',
'active' => 'admin.trainings.*',
],
[
'label' => 'Sessions de formations',
'route' => 'admin.training-sessions.index',
'icon' => 'fa-solid fa-calendar-days',
'active' => 'admin.training-sessions.*',
],
[
'label'=> 'Formateurs',
'route'=> 'admin.trainers.index',
'icon' =>'fa-solid fa-user',
'active' => 'admin.trainers.*',
],
[
'label' => 'Utilisateurs',
'route' => 'admin.students.index',
'icon' => 'fa-solid fa-users',
'active' => 'admin.students.*',
],

];
@endphp

@foreach ($links as $link)
@php
$isActive = request()->routeIs($link['active']);
@endphp

<a href="{{ route($link['route']) }}"
    class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl text-sm font-medium transition-all duration-200 group
        {{ $isActive
            ? 'bg-[#F97316] text-white'
            : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">

    <i class="{{ $link['icon'] }} text-base w-5 text-center transition-transform group-hover:scale-110
            {{ $isActive ? 'text-white' : 'text-slate-300 group-hover:text-[#F97316]' }}">
    </i>

    <span>{{ $link['label'] }}</span>
</a>
@endforeach

@endsection