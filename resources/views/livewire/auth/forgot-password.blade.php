<div>
    <h1 class="mb-1 text-xl font-semibold text-slate-900">Lupa Password</h1>

    @if ($submitted)
        <div class="mt-4 space-y-3 rounded-lg bg-teal-50 p-4 text-sm text-teal-900">
            <p>Jika akun Anda memiliki email terdaftar, tautan untuk mengatur ulang password sudah dikirim ke email tersebut.</p>
            <p>Jika akun Anda <strong>tidak memiliki email</strong>, silakan hubungi <strong>Tata Usaha</strong> untuk mendapatkan password sementara.</p>
        </div>
    @else
        <p class="mb-6 text-sm text-slate-600">Masukkan username atau email Anda.</p>

        <form wire:submit="sendResetLink" class="space-y-4">
            <x-input label="Username atau Email" name="username" wire:model="username" autofocus required />
            <x-button type="submit" class="w-full">Kirim Tautan Reset</x-button>
        </form>
    @endif

    <a href="{{ route('login') }}" wire:navigate class="mt-6 block text-center text-sm font-medium text-teal-700 hover:underline">Kembali ke halaman masuk</a>
</div>
