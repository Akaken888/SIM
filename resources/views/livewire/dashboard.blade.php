<div>
    <x-page-header
        :title="'Selamat datang, '.auth()->user()->name"
        :description="\App\Support\Format::longDate(now())"
    />

    <x-card class="mb-6 p-5">
        <p class="text-sm text-slate-600">Anda masuk sebagai</p>
        <p class="text-lg font-semibold text-teal-800">{{ auth()->user()->roleLabels() }}</p>
    </x-card>

    @if ($shortcuts->isNotEmpty())
        <h2 class="mb-3 text-sm font-semibold tracking-wide text-slate-500 uppercase">Menu Cepat</h2>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($shortcuts as $shortcut)
                <a
                    href="{{ route($shortcut['route']) }}"
                    wire:navigate
                    wire:key="shortcut-{{ $shortcut['route'] }}"
                    class="flex flex-col items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs transition hover:border-teal-300 hover:shadow-sm"
                >
                    <span class="rounded-lg bg-teal-50 p-2 text-teal-700"><x-icon :name="$shortcut['icon']" class="size-6" /></span>
                    <span class="text-sm font-medium text-slate-800">{{ $shortcut['label'] }}</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
