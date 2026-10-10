@props(['label' => null, 'name', 'options' => [], 'placeholder' => null])

@php($id = 'field-'.str_replace('.', '-', $name))

<div>
    @if ($label)
        <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    @endif

    <select
        id="{{ $id }}"
        {{ $attributes->class([
            'block w-full rounded-lg border bg-white px-3 py-2 text-base text-slate-900 shadow-xs focus:outline-2 focus:outline-offset-0 sm:text-sm',
            'border-red-400 focus:outline-red-500' => $errors->has($name),
            'border-slate-300 focus:outline-teal-600' => ! $errors->has($name),
        ]) }}
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}">{{ $optionLabel }}</option>
        @endforeach
    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
