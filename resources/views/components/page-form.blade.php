@props(['page' => null, 'action', 'method' => 'POST'])

<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="label">Títol</label>
        <input name="title" class="input input-bordered w-full"
               value="{{ old('title', $page?->title ?? request('title')) }}">
        @error('title') <span class="text-error">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="label">Contingut (Markdown, amb [[enllaços]] a altres pàgines)</label>
        <textarea name="body" rows="14"
                  class="textarea textarea-bordered w-full">{{ old('body', $page?->body) }}</textarea>
        @error('body') <span class="text-error">{{ $message }}</span> @enderror
    </div>

    <button class="btn btn-primary">Desa</button>
</form>
