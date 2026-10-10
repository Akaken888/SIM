<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' — ' : '' }}{{ $schoolName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-b from-teal-50 to-slate-100 font-sans text-slate-800 antialiased">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="mb-6 flex flex-col items-center text-center">
            @if ($schoolLogoUrl)
                <img src="{{ $schoolLogoUrl }}" alt="Logo {{ $schoolName }}" class="mb-3 size-16 object-contain">
            @endif
            <p class="text-lg font-semibold text-teal-900">{{ $schoolName }}</p>
            <p class="text-sm text-slate-600">Sistem Informasi Manajemen Sekolah</p>
        </div>

        <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
