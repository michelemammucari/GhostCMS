<x-layout :title="'Tag: '.$tag">
    <x-slot:actions><a href="{{ route('tags.index') }}" class="btn btn-quiet">All tags</a></x-slot:actions>
    @if ($posts->isEmpty())
        <x-empty icon="tag" title="No posts with this tag" />
    @else
        <x-post-list :posts="$posts" />
    @endif
</x-layout>
