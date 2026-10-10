{{-- Usage: <x-modal wire:model="showForm" title="...">...</x-modal> --}}
@props(['title', 'maxWidth' => 'max-w-lg'])

<div
    x-data="{ show: $wire.entangle('{{ $attributes->wire('model')->value() }}') }"
    x-show="show"
    x-on:keydown.escape.window="show = false"
    x-cloak
    class="fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-4"
    role="dialog"
    aria-modal="true"
>
    <div x-show="show" x-transition.opacity class="fixed inset-0 bg-slate-900/50" x-on:click="show = false"></div>

    <div
        x-show="show"
        x-transition
        class="relative max-h-[90vh] w-full {{ $maxWidth }} overflow-y-auto rounded-t-2xl bg-white shadow-xl sm:rounded-2xl"
    >
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <h2 class="text-lg font-semibold text-slate-900">{{ $title }}</h2>
            <button type="button" x-on:click="show = false" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100" aria-label="Tutup">
                <x-icon name="x" />
            </button>
        </div>

        <div class="px-5 py-4">
            {{ $slot }}
        </div>
    </div>
</div>
