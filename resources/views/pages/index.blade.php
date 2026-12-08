<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Knowledge Base</title>
</head>
<body>
    <main>
        <h1>Knowledge Base</h1>

        <form action="{{ route('pages.index') }}" method="GET">
            <label for="q">Search pages</label>
            <input id="q" name="q" type="search" value="{{ $q }}">
            <button type="submit">Search</button>
        </form>

        @forelse ($pages as $page)
            <article>
                <h2>{{ $page->title }}</h2>
                <p>{{ \Illuminate\Support\Str::limit(strip_tags($page->body), 200) }}</p>
            </article>
        @empty
            <p>No pages found.</p>
        @endforelse
    </main>
</body>
</html>
