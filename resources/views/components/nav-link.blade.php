@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center cursor-pointer pb-3 border-b-2 border-secondary font-semibold text-black leading-5 focus:outline-none transition duration-150 ease-in-out text-xl tracking-tight mx-4'
    : 'inline-flex items-center cursor-pointer pb-3 hover:border-b-2 border-transparent hover:font-medium text-black leading-5 focus:outline-none transition duration-150 ease-in-out text-xl tracking-tight px-4';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>