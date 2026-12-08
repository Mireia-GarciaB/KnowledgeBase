<x-layout title="PHP Wiki">
    <div class="flex gap-6 w-full self-start">
        <aside class="w-64 shrink-0">
            <h1 class="text-2xl font-bold mb-4">
                {{ $q ? "Resultats per «{$q}»" : 'Continguts' }}
            </h1>

            <ul class="menu bg-base-100 shadow-sm rounded-box w-full">
                @forelse ($pages as $page)
                    <li><a href="{{ route('pages.show', $page) }}">{{ $page->title }}</a></li>
                @empty
                    <li class="p-4">
                        No hi ha cap pàgina.
                        <a class="link" href="{{ route('pages.create') }}">Crea la primera</a>.
                    </li>
                @endforelse
            </ul>
        </aside>

        <main class="flex-1"></main>
    </div>
</x-layout>