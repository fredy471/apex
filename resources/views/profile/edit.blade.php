@extends('layouts.student')
@section('content')
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Profile') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>

@role('student')
<section class="mt-6 rounded-lg border border-slate-200 bg-white p-4">
    <h2 class="font-semibold">Fiche étudiant</h2>
    <p class="mt-1 text-sm text-slate-600">Bulletin récapitulant vos formations, vos résultats et votre conduite. Disponible une fois votre inscription entièrement payée.</p>
    <a href="{{ route('student.record.download') }}"
        class="mt-3 inline-block rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
        Télécharger ma fiche
    </a>
</section>
@endrole
@endsection