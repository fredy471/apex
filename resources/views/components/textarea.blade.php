@props(['name', 'label', 'rows' => 5, 'placeholder' => '', 'required' => false])

<div>
    <label for="{{ $name }}" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
        {{ $label }}
    </label>
    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge([
            'class' => 'w-full px-4 py-3.5 rounded-2xl bg-slate-50/50 border border-slate-200/80 focus:outline-none focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm transition-all resize-none'
                . ($errors->has($name) ? ' border-red-400 bg-red-50/10' : '')
        ]) }}
    >{{ old($name) }}</textarea>
    @error($name)
        <p class="mt-1.5 text-xs text-red-500 font-medium">{{ $message }}</p>
    @enderror
</div>