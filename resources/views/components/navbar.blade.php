<header
    x-data="{ dropdownOpen: false, mobileOpen: false }"
    @keydown.escape.window="dropdownOpen = false; mobileOpen = false"
    class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 transition-all duration-300 pt-4">
    <div class="max-w-screen-2xl mx-auto px-4 lg:px-12">
        <div class="flex items-center justify-between h-24">

            <x-application-logo />

            <nav class="hidden lg:flex items-center gap-2">
                <x-nav-link :active="request()->routeIs('public.home')" href="{{ route('public.home') }}">Accueil</x-nav-link>
                <x-nav-link :active="request()->routeIs('public.about')" href="{{ route('public.about') }}">A propos</x-nav-link>
                <x-nav-link :active="request()->routeIs('formations.*')" href="{{ route('formations.index') }}">Nos formations</x-nav-link>
                <x-nav-link :active="request()->routeIs('public.faq')" href="{{ route('public.faq') }}">FAQ</x-nav-link>
                <x-nav-link :active="request()->routeIs('contact.*')" href="{{ route('contact.create') }}">Contact</x-nav-link>
            </nav>

            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}"
                    class="hidden sm:inline-flex items-center px-12 py-4 text-base font-bold tracking-weider text-white bg-primary hover:bg-transparent border hover:border-primary hover:text-primary cursor-pointer">
                    Connexion
                </a>

                <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2.5 text-slate-800 hover:bg-slate-100 transition-colors" aria-label="Menu">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menu Mobile --}}
        <div
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="lg:hidden pb-6 border-t border-slate-200 pt-4 bg-white"
            style="display: none;">
            <div class="flex flex-col gap-1">
                <a href="{{route('public.about')}}" class="px-3 py-3 text-base font-medium text-slate-800 hover:bg-slate-50 transition-colors">À propos</a>
                <a href="{{ route('formations.index') }}" class="px-3 py-3 text-base font-medium text-slate-800 hover:bg-slate-50 transition-colors">Nos formations</a>
                <a href="{{ route('public.faq') }}" class="px-3 py-3 text-base font-medium text-slate-800 hover:bg-slate-50 transition-colors">FAQ</a>
                <a href="{{ route('contact.create') }}" class="px-3 py-3 text-base font-medium text-slate-800 hover:bg-slate-50 transition-colors">Contact</a>
                <a href="{{route('login')}}"
                    class=" sm:hidden inline-flex items-center px-12 py-4 text-base font-bold tracking-weider text-white bg-[#375edf] hover:bg-transparent border hover:border-primary hover:text-primary">
                    Connexion
                </a>
            </div>
        </div>
    </div>
</header>