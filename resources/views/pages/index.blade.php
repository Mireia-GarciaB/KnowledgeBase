<x-layout title="Pàgines">
    <h1 class="text-2xl font-bold mb-4">
        {{ $q ? "Resultats per «{$q}»" : 'Continguts' }}
    </h1>
    <div class="breadcrumbs text-sm">
        <ul>
            @forelse ($pages as $page)
                <li><a href="{{ route('pages.show', $page) }}">{{ $page->title }}</a></li>
            @empty
                <li class="p-4">
                    No hi ha cap pàgina.
                    <a class="link" href="{{ route('pages.create') }}">Crea la primera</a>.
                </li>
            @endforelse
        </ul>
    </div>
</x-layout>
