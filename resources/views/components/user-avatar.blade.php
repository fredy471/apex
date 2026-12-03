@props([
'user' => null,
'size' => 'md', // sizes: sm, md, lg, xl
'class' => ''
])

@php
// Configuration des tailles
$sizeClasses = [
'sm' => 'w-8 h-8 text-xs',
'md' => 'w-10 h-10 text-sm',
'lg' => 'w-12 h-12 text-base',
'xl' => 'w-16 h-16 text-lg',
];

$currentSizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];

// Extraction des initiales
$name = $user->first_name . ' ' . $user->last_name ?? 'Utilisateur';
$initials = collect(explode(' ', $name))
->map(fn($segment) => mb_substr($segment, 0, 1))
->take(2)
->join('');

// Avatar uploadé ?
$avatarUrl = $user && isset($user->avatar) && $user->avatar
? asset('storage/' . $user->avatar)
: null;
@endphp

@if($avatarUrl)
<a href="{{route('profile.edit')}}" class="">
    <img src="{{ $avatarUrl }}"
        alt="{{ $name }}"
        {{ $attributes->merge(['class' => "rounded-full object-cover border border-slate-200 shrink-0 {$currentSizeClass} {$class}"]) }}>
</a>
@else
<a href="{{route('profile.edit')}}" class="">
    <div {{ $attributes->merge(['class' => "rounded-full bg-orange-50 text-[#F97316] font-display font-bold flex items-center justify-center border border-orange-200 select-none shrink-0 {$currentSizeClass} {$class}"]) }}>
        {{ strtoupper($initials) }}
    </div>
</a>
@endif