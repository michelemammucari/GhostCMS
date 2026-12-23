<x-layout :title="'Category: '.$name">
    <x-slot:actions><a href="{{ route('categories.index') }}" class="btn btn-quiet">All categories</a></x-slot:actions>
    @if ($posts->isEmpty())
        <x-empty title="No published posts in this category" />
    @else
        <x-post-list :posts="$posts" />
    @endif
</x-layout>
