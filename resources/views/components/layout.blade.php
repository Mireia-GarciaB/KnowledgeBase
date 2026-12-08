<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Wiki' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200">
    <header class="navbar bg-base-200 shadow gap-2">
        <a href="{{ route('pages.index') }}" class="btn btn-ghost text-xl">Wiki</a>
        <form action="{{ route('pages.index') }}" class="flex-1">
            <input name="q" value="{{ request('q') }}" placeholder="Cerca…"
                   class="input input-bordered w-full">
        </form>
        <a href="{{ route('pages.create') }}" class="btn btn-primary">Crear nova pàgina</a>
    </header>

    <main class="max-w-3xl mx-auto p-6">
        @if (session('status'))
            <div class="alert alert-success mb-4">{{ session('status') }}</div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
