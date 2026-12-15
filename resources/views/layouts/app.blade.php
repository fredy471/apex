<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Apex') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="font-sans antialiased bg-[#F8FAFC] text-slate-800">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen">

        <!-- OVERLAY MOBILE -->
        <div x-show="sidebarOpen"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden"></div>

        <!-- 1. SIDEBAR GLOBALE -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0F172A] text-slate-300
           flex flex-col justify-between transition-transform duration-300 ease-in-out lg:translate-x-0
           shrink-0 border-r border-slate-800 overflow-y-auto">

            <div class="p-6 space-y-8">
                <!-- Logo Apex -->
                <x-application-logo class="w-32 h-auto mx-auto" theme="light" />

                <!-- Navigation spécifique injectée par le layout rôle (admin, trainer, student) -->
                <nav class="space-y-1.5">
                    @yield('sidebar-navigation')
                </nav>
            </div>

            <!-- Bouton Déconnexion -->
            <div class="p-6 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 text-slate-400 hover:text-white text-sm font-medium transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- 2. CONTENEUR PRINCIPAL -->
        <div class="min-h-screen flex flex-col min-w-0 lg:ml-64">

            <!-- HEADER -->
            <header class="bg-white border-b border-slate-200 px-4 sm:px-8 py-4 flex items-center justify-between gap-4 sticky top-0 z-30 md:hidden">
                <!-- Bouton Burger (Mobile) -->
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 text-slate-600 rounded-lg lg:hidden hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Notifications & Profil -->
                <div class="flex items-center space-x-4 md:mr-10">
                    <button class="relative p-2 text-slate-500 hover:text-slate-700 rounded-xl hover:bg-slate-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-4 h-4 bg-[#F97316] text-white text-[10px] font-bold rounded-full flex items-center justify-center">2</span>
                    </button>

                    <div class="flex items-center space-x-3 border-l border-slate-200 pl-4">
                        <x-user-avatar :user="Auth::user()" size="md" class="border-slate-200" />
                        <div class="hidden sm:block text-left">
                            <h4 class="text-sm font-bold text-slate-900 leading-tight">{{ Auth::user()->first_name . ' ' . Auth::user()->last_name  ?? 'Utilisateur' }}</h4>
                            <p class="text-xs text-slate-500 font-medium">@yield('user-role-label', 'Membre')</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- CONTENU DE LA PAGE -->
            <main class="p-4 sm:p-8 flex-1 min-w-0">
                @yield('content')
            </main>

        </div>

    </div>
    @if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.Swal.fire({
                // toast: true,
                // position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true
            });
        });
    </script>
    @endif

    @if (session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.Swal.fire({
                icon: 'error',
                title: 'Une erreur est survenue',
                text: @json(session('error')),
                confirmButtonText: 'Compris',
                confirmButtonColor: '#172554'
            });
        });
    </script>
    @endif
    @stack('scripts')
</body>

</html>