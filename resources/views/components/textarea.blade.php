@props(['name', 'label', 'rows' => 5, 'placeholder' => '', 'required' => false])

<div>
    <label for="{{ $name }}" class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-500">
        {{ $label }}
    </label>

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge([
            'class' => 'min-h-[120px] w-full resize-y rounded-2xl border border-slate-200/80 bg-white px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 transition-all focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20'
                . ($errors->has($name) ? ' border-red-400 bg-red-50/10 focus:ring-red-200' : '')
        ]) }}
    >{{ old($name) }}</textarea>

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-red-500">{{ $message }}</p>
    @enderror
</div>