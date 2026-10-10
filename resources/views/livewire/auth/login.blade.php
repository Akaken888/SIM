<div>
    <h1 class="mb-1 text-xl font-semibold text-slate-900">Masuk</h1>
    <p class="mb-6 text-sm text-slate-600">Gunakan username (NIS/NIP) atau email Anda.</p>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-teal-50 px-3 py-2 text-sm text-teal-800">{{ session('status') }}</div>
    @endif

    <form wire:submit="login" class="space-y-4">
        <x-input label="Username atau Email" name="username" wire:model="username" autocomplete="username" autofocus required />
        <x-input label="Password" name="password" type="password" wire:model="password" autocomplete="current-password" required />

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" wire:model="remember" class="size-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" wire:navigate class="text-sm font-medium text-teal-700 hover:underline">Lupa password?</a>
        </div>

        <x-button type="submit" class="w-full">Masuk</x-button>
    </form>
</div>
