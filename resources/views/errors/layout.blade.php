<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 font-sans text-slate-800 antialiased">
    <div class="max-w-md text-center">
        <p class="text-5xl font-bold text-teal-700">@yield('code')</p>
        <h1 class="mt-4 text-xl font-semibold text-slate-900">@yield('title')</h1>
        <p class="mt-2 text-slate-600">@yield('message')</p>
        <a href="{{ url('/') }}" class="mt-6 inline-flex rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Kembali ke Beranda</a>
    </div>
</body>
</html>
