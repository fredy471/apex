<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center justify-center rounded-xl border border-transparent bg-[#4662bf] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors duration-150 ease-in-out hover:bg-[#3b53a3] focus:bg-[#3b53a3] active:bg-[#32478c] focus:outline-none focus:ring-2 focus:ring-[#4662bf]/40 focus:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
]) }}>
    {{ $slot }}
</button>