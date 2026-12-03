@props([
    'name',
    'label',
    'type' => 'text',
    'placeholder' => '',
    'required' => false,
    'value' => null,
])

<div>
    <label for="{{ $name }}"
           class="mb-2 block text-xs font-bold uppercase tracking-wider text-black">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        @if($type !== 'password')
            value="{{ old($name, $value) }}"
        @endif
        @if($required) required @endif
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge([
            'class' => 'm-auto w-full rounded-2xl border border-slate-200/80 bg-white px-4 py-3.5 text-sm text-slate-900 transition-all placeholder-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20'
                . ($errors->has($name) ? ' border-red-400 bg-red-50/10 focus:ring-red-200' : '')
        ]) }}
    >

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-red-500">
            {{ $message }}
        </p>
    @enderror
</div>