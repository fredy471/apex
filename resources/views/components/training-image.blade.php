<div>
    <!-- Happiness is not something readymade. It comes from your own actions. - Dalai Lama -->
</div>
@props([
    'training',
    'imageClass' => 'h-full w-full object-cover',
])

@php($imageUrl = $training->image_url)

@if($imageUrl)
    <img src="{{ $imageUrl }}" alt="{{ $training->title }}" class="{{ $imageClass }}">
@else
    <div role="img" aria-label="Image de formation indisponible" class="flex h-full w-full items-center justify-center bg-primary/5 text-primary">
        <svg class="h-10 w-10 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
            <path d="M6 12v5c3 3 9 3 12 0v-5" />
        </svg>
    </div>
@endif