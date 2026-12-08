<x-layout :title="$page->title">
    <article class="prose max-w-none bg-base-100 p-6 rounded-box">
        <h1>{{ $page->title }}</h1>
        {!! $page->renderedBody() !!}
    </article>

    <div class="mt-4 flex gap-2">
        <a class="btn" href="{{ route('pages.edit', $page) }}">Edita</a>

        <form method="POST" action="{{ route('pages.destroy', $page) }}"
              onsubmit="return confirm('Segur que vols esborrar-la?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-error">Esborra</button>
        </form>
    </div>

    @if ($page->revisions->isNotEmpty())
        <h2 class="text-xl font-bold mt-8 mb-2">Historial</h2>
        <ul class="list-disc pl-6">
            @foreach ($page->revisions as $revision)
                <li>Versió anterior de {{ $revision->created_at->diffForHumans() }}</li>
            @endforeach
        </ul>
    @endif
</x-layout>