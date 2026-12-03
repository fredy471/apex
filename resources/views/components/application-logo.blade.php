        @props(['theme' => 'dark'])

        <a href="#" class="flex items-center gap-3 group shrink-0">
            <svg width="36" height="36" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                {{-- Forme principale (Sommet / Apex) reliée à ta classe primary --}}
                <path d="M16 3L28 25H21L16 15L11 25H4L16 3Z" class="fill-primary transition-colors" />

                {{-- Détail géométrique intérieur relié à ta classe secondary --}}
                <path d="M16 9L20.5 17H11.5L16 9Z" class="fill-secondary transition-colors" />
            </svg>

            <span class="font-display font-extrabold text-2xl tracking-tight {{ $theme === 'light' ? 'text-white' : 'text-slate-900' }}">
                APEX
            </span>
        </a>