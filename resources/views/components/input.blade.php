@props(['label' => null, 'name', 'type' => 'text', 'hint' => null])

@php($id = 'field-'.str_replace('.', '-', $name))

<div>
    @if ($label)
        <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    @endif

    <input
        id="{{ $id }}"
        type="{{ $type }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
        {{ $attributes->class([
            'block w-full rounded-lg border bg-white px-3 py-2 text-base text-slate-900 shadow-xs placeholder:text-slate-400 focus:outline-2 focus:outline-offset-0 sm:text-sm',
            'border-red-400 focus:outline-red-500' => $errors->has($name),
            'border-slate-300 focus:outline-teal-600' => ! $errors->has($name),
        ]) }}
    >

    @error($name)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @elseif ($hint)
        <p class="mt-1 text-sm text-slate-500">{{ $hint }}</p>
    @enderror
</div>
