<x-layout :title="'Edita ' . $page->title">
    <h1 class="text-2xl font-bold mb-4">Edita «{{ $page->title }}»</h1>
    <x-page-form :page="$page" :action="route('pages.update', $page)" method="PUT" />
</x-layout>