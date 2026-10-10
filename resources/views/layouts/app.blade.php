<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — ' : '' }}{{ $schoolName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <div x-data="{ sidebarOpen: false }">
        {{-- Mobile backdrop --}}
        <div x-show="sidebarOpen" x-cloak x-transition.opacity class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" x-on:click="sidebarOpen = false"></div>

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-teal-900 text-teal-50 transition-transform lg:translate-x-0"
            x-bind:class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': ! sidebarOpen }"
        >
            <div class="flex h-16 items-center gap-3 px-5">
                @if ($schoolLogoUrl)
                    <img src="{{ $schoolLogoUrl }}" alt="" class="size-9 rounded-md bg-white object-contain p-0.5">
                @endif
                <span class="line-clamp-2 text-sm leading-tight font-semibold">{{ $schoolName }}</span>
                <button type="button" class="ml-auto rounded-lg p-1 hover:bg-teal-800 lg:hidden" x-on:click="sidebarOpen = false" aria-label="Tutup menu">
                    <x-icon name="x" />
                </button>
            </div>

            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
                @foreach ($navigation as $section)
                    <div>
                        <p class="px-3 pb-2 text-xs font-semibold tracking-wide text-teal-300 uppercase">{{ $section['title'] }}</p>
                        <ul class="space-y-1">
                            @foreach ($section['items'] as $item)
                                @php($isActive = request()->routeIs($item['active']))
                                <li wire:key="nav-{{ $item['route'] }}">
                                    <a
                                        href="{{ route($item['route']) }}"
                                        wire:navigate
                                        @class([
                                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                                            'bg-teal-700 text-white' => $isActive,
                                            'text-teal-100 hover:bg-teal-800 hover:text-white' => ! $isActive,
                                        ])
                                        @if ($isActive) aria-current="page" @endif
                                    >
                                        <x-icon :name="$item['icon']" />
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </aside>

        <div class="lg:pl-64">
            {{-- Top bar --}}
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6">
                <button type="button" class="-ml-1 rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" x-on:click="sidebarOpen = true" aria-label="Buka menu">
                    <x-icon name="menu" class="size-6" />
                </button>

                <span class="truncate text-sm font-semibold text-slate-900 lg:hidden">{{ $schoolName }}</span>

                <div class="ml-auto" x-data="{ open: false }" x-on:click.outside="open = false">
                    <button type="button" class="flex items-center gap-2 rounded-lg p-1.5 text-left hover:bg-slate-100" x-on:click="open = ! open" x-bind:aria-expanded="open">
                        <x-icon name="user" class="size-8 text-slate-400" />
                        <span class="hidden sm:block">
                            <span class="block text-sm font-medium text-slate-900">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-slate-500">{{ auth()->user()->roleLabels() }}</span>
                        </span>
                        <x-icon name="chevron-down" class="size-4 text-slate-400" />
                    </button>

                    <div x-show="open" x-cloak x-transition class="absolute right-4 mt-2 w-56 rounded-xl border border-slate-200 bg-white py-1 shadow-lg sm:right-6">
                        <div class="border-b border-slate-100 px-4 py-2 sm:hidden">
                            <p class="text-sm font-medium text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500">{{ auth()->user()->roleLabels() }}</p>
                        </div>
                        <a href="{{ route('password.change') }}" wire:navigate class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                            <x-icon name="key" class="size-4" /> Ganti Password
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                <x-icon name="logout" class="size-4" /> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Toast notifications: dispatch('notify', message: '...') or session('success') --}}
    <div
        x-data="{ messages: [] }"
        x-init="@if (session('success')) messages.push({ id: Date.now(), text: @js(session('success')) }); setTimeout(() => messages.shift(), 4000) @endif"
        x-on:notify.window="const id = Date.now(); messages.push({ id, text: $event.detail.message }); setTimeout(() => messages = messages.filter(m => m.id !== id), 4000)"
        class="pointer-events-none fixed inset-x-0 bottom-4 z-50 flex flex-col items-center gap-2 px-4 sm:right-4 sm:left-auto sm:items-end"
        aria-live="polite"
    >
        <template x-for="message in messages" :key="message.id">
            <div class="pointer-events-auto flex w-full max-w-sm items-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm text-white shadow-lg">
                <x-icon name="check-circle" class="text-teal-300" />
                <span x-text="message.text"></span>
            </div>
        </template>
    </div>
</body>
</html>
